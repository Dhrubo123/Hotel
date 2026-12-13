<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BankController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Banks';
        $banks = Bank::latest()->paginate(getPaginate());

        return view('admin.accounts.banks', compact('pageTitle', 'banks'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name'           => 'required|string|max:255|unique:banks,name,' . $id,
            'account_name'   => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'branch'         => 'nullable|string|max:255',
            'balance'        => 'nullable|numeric|min:0',
            'status'         => 'required|in:0,1',
        ]);

        DB::beginTransaction();

        try {

            // =========================
            // 1. BANK CREATE / UPDATE
            // =========================
            $bank = Bank::find($id) ?? new Bank();
            $isNew = !$bank->exists;

            $oldBalance = $bank->balance ?? 0;

            $bank->name           = $request->name;
            $bank->account_name   = $request->account_name;
            $bank->account_number = $request->account_number;
            $bank->branch         = $request->branch;
            $bank->balance        = $request->balance ?? 0;
            $bank->status         = $request->status;
            $bank->save();
            //dd($bank);

            $newBalance = $bank->balance;
            $diff = $newBalance - $oldBalance;

            // =====================================
            // 2. OPENING BALANCE (updateOrCreate)
            // =====================================
            if ($isNew && $newBalance > 0) {

                AccountTransaction::updateOrCreate(
                    [
                        'account_id' => $bank->id,
                        'head_type'  => 'A',
                        'note'       => 'Opening balance - ' . $bank->name,
                    ],
                    [
                        'cheque_number'    => null,
                        'booking_id'       => null,
                        'tenant_id'        => null,
                        'landlord_id'      => null,
                        'employee_id'      => null,
                        'agent_id'         => null,

                        'transaction_date' => date('Y-m-d'),
                        'created_by'       => auth()->guard('admin')->id(),

                        'debit'            => $newBalance,
                        'credit'           => 0,

                        'status'           => 1,
                    ]
                );
            }

            // =====================================
            // 3. BALANCE ADJUSTMENT (EDIT CASE)
            // =====================================
            if (!$isNew && $diff != 0) {

                AccountTransaction::updateOrCreate(
                    [
                        'account_id' => $bank->id,
                        'head_type'  => 'A',
                        'note'       => 'Bank balance adjustment - ' . $bank->name,
                    ],
                    [
                        'cheque_number'    => null,
                        'booking_id'       => null,
                        'tenant_id'        => null,
                        'landlord_id'      => null,
                        'employee_id'      => null,
                        'agent_id'         => null,

                        'transaction_date' => date('Y-m-d'),
                        'created_by'       => auth()->guard('admin')->id(),

                        'debit'  => $diff > 0 ? $diff : 0,
                        'credit' => $diff < 0 ? abs($diff) : 0,

                        'status' => 1,
                    ]
                );
            }

            DB::commit();

            return back()->with('success', $isNew ? 'Bank created' : 'Bank updated');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function status($id)
    {
        return Bank::changeStatus($id);
    }
    public function bankLedger()
    {
        $pageTitle = 'Bankwise Financial Details';

        // Query to group by account_id, join with banks table, and calculate totals
        $bankDetails = \Illuminate\Support\Facades\DB::table('account_transactions')
            ->join('banks', 'account_transactions.account_id', '=', 'banks.id')
            ->whereNotNull('account_transactions.account_id')
            ->whereNull('account_transactions.tenant_id')   // Exclude tenant-related transactions
            ->whereNull('account_transactions.landlord_id') // Exclude owner-related transactions
            ->select(
                'banks.name as bank_name',
                \Illuminate\Support\Facades\DB::raw('SUM(account_transactions.credit) as total_credit'),
                \Illuminate\Support\Facades\DB::raw('SUM(account_transactions.debit) as total_debit'),
                \Illuminate\Support\Facades\DB::raw('(SUM(account_transactions.credit) - SUM(account_transactions.debit)) as remaining_balance')
            )
            ->groupBy('account_transactions.account_id', 'banks.name')
            ->get();

        return view('admin.accounts.bank_ledger', compact('pageTitle', 'bankDetails'));
    }
}
