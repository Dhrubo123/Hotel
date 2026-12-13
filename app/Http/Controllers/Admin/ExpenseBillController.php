<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\ExpenseBill;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ExpenseBillController extends Controller
{
    // Display the Expense Bill Page
    public function expenseIndex()
    {
        $pageTitle = 'Expense Bills';
        $buildings = Building::where('status', 1)->get();
        $vendors = Vendor::where('status', 1)->get();

        $expenses = ExpenseBill::with(['building', 'vendor'])
            ->latest()
            ->paginate(getPaginate());

        return view('admin.hotel.expense_bill', compact('buildings', 'vendors', 'pageTitle', 'expenses'));
    }

    // Store the Expense Bill
    public function expenseStore(Request $request)
    {
        $request->validate([
            'building_id'  => 'required',
            'vendor_id'    => 'required',
            'bill_date'    => 'required|date',
            'expense_type' => 'required',
            'amount'       => 'required|numeric'
        ]);

        ExpenseBill::create([
            'building_id'  => $request->building_id,
            'vendor_id'    => $request->vendor_id,
            'bill_date'    => $request->bill_date,
            'bill_month'   => date('F', strtotime($request->bill_date)),
            'bill_year'    => date('Y', strtotime($request->bill_date)),
            'expense_type' => $request->expense_type,
            'amount'       => $request->amount,
            'note'         => $request->note,
            'status'       => $request->status ?? 0 // 0 for Unpaid
        ]);

        $notify[] = ['success', 'Expense bill recorded successfully'];
        return back()->withNotify($notify);
    }
}
