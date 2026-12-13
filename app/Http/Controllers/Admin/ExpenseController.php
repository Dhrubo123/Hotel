<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Cheque;
use App\Models\ChequeStatus;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ExpensePayment;
use App\Models\FlatExpenseItem;
use App\Models\FlatExpenseTemplateMaster;
use App\Models\FlatMonthlyItemValue;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{

    public function index(Request $request)
    {
        $pageTitle = 'Expense Logs & Operational Summaries';

        // 1. Default to current month and year if filter parameters are empty
        $month = $request->month ?? date('n');
        $year  = $request->year ?? date('Y');

        // 2. Query matching records falling within the targeted calendar month
        $query = Expense::with('category')
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year);

        // Fetch matching records for the tabular itemized breakdown view
        $expenses = $query->latest('expense_date')->get();

        // 3. Generate Case-Insensitive Title Group Summary Matrix (Utilities vs Salaries vs Misc)
        // We group by transforming the string to uppercase/lowercase via PHP collections to ignore database casing discrepancies
        $groupedSummaries = $expenses->groupBy(function ($item) {
            // Group by the related category name. If no category is assigned, call it 'General'
            return optional($item->category)->name ?? 'General';
        })->map(function ($group, $categoryName) {
            return [
                'display_title' => $categoryName,
                'total_amount'  => $group->sum('amount'),
                'item_count'    => $group->count()
            ];
        });

        $banks = Bank::get();
        $categories = ExpenseCategory::get();

        return view('admin.expense.index', compact(
            'pageTitle',
            'banks',
            'expenses',
            'categories',
            'groupedSummaries',
            'month',
            'year'
        ));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'expense_date'  => 'required|date',
            'expense_category_id'         => 'required|string|max:255',
            'details'       => 'nullable|string',
            'amount'        => 'required|numeric|min:0',
            'method'        => 'required|in:Cash,Bank',
            'bank_account'  => 'required_if:method,Bank|nullable|integer',
            'cheque_number' => 'nullable|string',
            'given_date'    => 'nullable|date',
        ]);

        DB::beginTransaction();
        try {
            // 1. Save or Update the Core Expense Record
            $expense = $id ? Expense::findOrFail($id) : new Expense();
            $expense->expense_date     = $request->expense_date;
            $expense->expense_category_id            = $request->expense_category_id;
            $expense->details          = $request->details;
            $expense->booking_amount   = $request->amount;
            $expense->amount           = $request->amount;
            $expense->payment_method   = $request->method;
            $expense->bank_account_id  = $request->method === 'Bank' ? $request->bank_account : null;
            $expense->cheque_number    = $request->method === 'Bank' ? $request->cheque_number : null;
            $expense->given_date       = $request->method === 'Bank' ? $request->given_date : null;
            $expense->save();

            if ($request->amount > 0) {
                $payment = ExpensePayment::where('expense_id', $expense->id)->first() ?? new ExpensePayment();
                $payment->expense_id       = $expense->id;
                $payment->payment_date    = $request->expense_date;
                $payment->month            = date('n', strtotime($request->expense_date));
                $payment->year            = date('Y', strtotime($request->expense_date));
                $payment->payment_type    = $request->method;
                $payment->payment_account = $request->method === 'Bank' ? $request->bank_account : null;
                $payment->amount          = $request->amount;
                $payment->voucher_no      = $request->voucher_no ?? 'EXP-' . getTrx();
                $payment->note            = $request->note;
                $payment->status            = $request->method === 'Bank' ? 0 : 1;
                $payment->save();
                ///////////////////////////////////////////////////////////////////////////
                //         Account Transactions for Expense(Like Ads,Campaign)           //
                ///////////////////////////////////////////////////////////////////////////
                $transactionCost = AccountTransaction::where('expense_id', $expense->id)
                    ->where('head_type', 'E')
                    ->first() ?? new AccountTransaction();

                $transactionCost->expense_id    = $expense->id;
                $transactionCost->account_id       = null;

                $transactionCost->booking_id       = null;
                $transactionCost->tenant_id        = null;
                $transactionCost->landlord_id      = null;
                $transactionCost->agent_id         = null;

                $transactionCost->room_id          = $expense->room_id ?? null;

                $transactionCost->transaction_date = $expense->given_date ?? date('Y-m-d');
                $transactionCost->created_by       = auth()->guard('admin')->id();

                $transactionCost->debit            = $request->amount;
                $transactionCost->credit           = 0;

                $transactionCost->head_type        = 'E';

                $transactionCost->note             = 'Expense: ' . $request->title;

                $transactionCost->status           = 1;

                $transactionCost->save();

                // =========================================================================
                // ENTRY 2: The Asset Payout Source Row (Hits Cash or Bank Reports)
                // =========================================================================
                $transactionSource = AccountTransaction::where('expense_id', $expense->id)
                    ->where('head_type', 'A')
                    ->first() ?? new AccountTransaction();

                $transactionSource->expense_id     = $expense->id;

                $transactionSource->account_id     = $request->method === 'Cash'
                    ? NULL   // Cash Vault
                    : $expense->bank_account_id;

                $transactionSource->booking_id      = null;
                $transactionSource->tenant_id       = null;
                $transactionSource->landlord_id     = null;
                $transactionSource->agent_id        = null;

                $transactionSource->room_id         = $expense->room_id ?? null;

                $transactionSource->transaction_date = $expense->given_date ?? date('Y-m-d');
                $transactionSource->created_by       = auth()->guard('admin')->id();

                $transactionSource->debit            = 0;
                $transactionSource->credit           = $request->amount;

                $transactionSource->head_type        = 'A';

                $transactionSource->note             = $request->method === 'Cash'
                    ? 'Cash expense payment'
                    : 'Bank expense payment';

                $transactionSource->status           = $request->method === 'Cash' ? 1 : 0;

                $transactionSource->save();

                ///////////////////////////////////////////////////////////////////////////
                //         For Bank Payment Cheque Entry                                 //
                ///////////////////////////////////////////////////////////////////////////
                if ($request->method === 'Bank' && $request->cheque_number) {
                    $cheque = Cheque::where('expense_id', $expense->id)->first() ?? new Cheque();
                    $cheque->expense_id      = $expense->id;
                    $cheque->cheque_number   = $request->cheque_number;
                    $cheque->cheque_date     = $request->given_date;
                    $cheque->amount          = $request->amount;
                    // Explicit type tag to map this as a hotel payout
                    $cheque->type            = 'manager';
                    $cheque->bank_account_id = $request->bank_account;
                    $cheque->status          = $cheque->status ?? 'pending';
                    $cheque->save();

                    // 🔥 FIXED: Only create a new status note if it doesn't already have historical records
                    $statusExists = ChequeStatus::where('cheque_id', $cheque->id)->exists();
                    if (!$statusExists) {
                        ChequeStatus::create([
                            'cheque_id'  => $cheque->id,
                            'status'     => 'pending',
                            'changed_by' => auth()->guard('admin')->id(),
                            'note'       => 'Initial pending registration row compiled.',
                        ]);
                    }
                } else {
                    // If an admin switches an old expense from Bank back to Cash, clean out old residual check links
                    $oldCheque = Cheque::where('expense_id', $expense->id)->first();
                    if ($oldCheque) {
                        ChequeStatus::where('cheque_id', $oldCheque->id)->delete();
                        $oldCheque->delete();
                    }
                }
            }

            DB::commit();
            $notify[] = ['success', 'Expense ledger entry recorded successfully!'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', 'Operational Save Aborted. Error encountered: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }













































    // --- Template Category CRUD ---
    public function templates()
    {
        $pageTitle = "Expense Template Categories";
        $templates = FlatExpenseTemplateMaster::orderBy('name')->get();
        return view('admin.expense.templates', compact('pageTitle', 'templates'));
    }

    public function templateStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:40|unique:flat_expense_template_masters,name,' . $request->id]);

        if ($request->id) {
            $template = FlatExpenseTemplateMaster::findOrFail($request->id);
            $notification = 'Template updated successfully';
        } else {
            $template = new FlatExpenseTemplateMaster();
            $notification = 'Template created successfully';
        }

        $template->name = $request->name;
        $template->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    // --- Specific Expense Items CRUD ---
    public function items()
    {
        $pageTitle = "Expense Items Management";
        $masters = FlatExpenseTemplateMaster::all();
        $items = FlatExpenseItem::with('master')->orderBy('master_id')->get();
        return view('admin.expense.items', compact('pageTitle', 'items', 'masters'));
    }

    public function itemStore(Request $request)
    {
        $request->validate([
            'master_id' => 'required|exists:flat_expense_template_masters,id',
            'name'      => 'required|string|max:40',
        ]);

        if ($request->id) {
            $item = FlatExpenseItem::findOrFail($request->id);
            $notification = 'Item updated successfully';
        } else {
            $item = new FlatExpenseItem();
            $notification = 'Item created successfully';
        }

        $item->master_id = $request->master_id;
        $item->name = $request->name;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }
    public function entry($flat_id)
    {
        $pageTitle = "Flat Expense Entry";
        $flat = Room::findOrFail($flat_id);
        $masters = FlatExpenseTemplateMaster::all();
        return view('admin.expense.entry', compact('pageTitle', 'flat', 'masters'));
    }

    public function getItems($master_id)
    {
        return FlatExpenseItem::where('master_id', $master_id)->where('status', 1)->get();
    }

    public function entryStore(Request $request)
    {
        $request->validate([
            'flat_id' => 'required',
            'template_master_id' => 'required',
            'amounts' => 'required|array',
            'date' => 'required|date'
        ]);

        foreach ($request->amounts as $item_id => $amount) {
            if ($amount > 0) {
                $val = new FlatMonthlyItemValue();
                $val->flat_id = $request->flat_id;
                $val->template_master_id = $request->template_master_id;
                $val->item_id = $item_id;
                $val->amount = $amount;
                $val->date = $request->date;
                $val->save();
            }
        }
        return back()->withNotify([['success', 'Expenses recorded successfully']]);
    }

    public function monthlyReport(Request $request)
    {
        $pageTitle = "Every Monthly Expense Report";
        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');

        // Left Card Data: Itemized list
        $expenses = FlatMonthlyItemValue::with(['flat', 'item'])
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->groupBy('flat_id');

        // Right Card Data: Summary P&L
        $flats = Room::with(['payments' => function ($q) use ($month, $year) {
            $q->whereMonth('created_at', $month)->whereYear('created_at', $year);
        }])->get();

        return view('admin.expense.report', compact('pageTitle', 'expenses', 'flats', 'month', 'year'));
    }
}
