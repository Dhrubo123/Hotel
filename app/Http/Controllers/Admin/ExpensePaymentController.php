<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\ExpenseBill;
use App\Models\ExpensePayment;
use Illuminate\Http\Request;

class ExpensePaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'payment_date'    => 'required|date',
            'expense_bill_id' => 'required',
            'payment_type'    => 'required',
            'payment_account' => 'required',
            'amount'          => 'required|numeric|gt:0',
        ]);

        $payment = new ExpensePayment();
        $payment->expense_bill_id = $request->expense_bill_id;
        $payment->payment_date    = $request->payment_date;
        $payment->month           = date('F', strtotime($request->payment_date));
        $payment->year            = date('Y', strtotime($request->payment_date));
        $payment->payment_type    = $request->payment_type;
        $payment->payment_account = $request->payment_account;
        $payment->amount          = $request->amount;
        $payment->voucher_no      = $request->voucher_no ?? 'EXP-' . getTrx();
        $payment->note            = $request->note;
        $payment->save();

        // Update Expense Bill status to Paid
        $bill = ExpenseBill::find($request->expense_bill_id);
        if ($bill) {
            $bill->status = 1;
            $bill->save();
        }

        $notify[] = ['success', 'Expense payment recorded successfully'];
        return back()->withNotify($notify);
    }
    public function index()
    {
        $pageTitle = 'Expense Payments';

        // 1. Fetch all expense payment history with relationships
        $expensePayments = ExpensePayment::with('expenseBill.category')
            ->latest()
            ->paginate(getPaginate());

        // 2. Fetch only Unpaid Expense Bills (status = 0) to populate the Modal dropdown
        // Assuming your ExpenseBill model has a 'status' column where 0 is unpaid
        $unpaidBills = ExpenseBill::where('status', 0)
            ->with('category')
            ->get();

        // 3. Fetch Buildings/Properties for filtering if needed
        $buildings = Building::active()->get();

        return view('admin.expense.payment', compact('pageTitle', 'expensePayments', 'unpaidBills', 'buildings'));
    }
}
