<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UtilityBill;
use Illuminate\Http\Request;

class UtilityBillController extends Controller
{
    public function index()
    {
        $pageTitle = 'Utility Bills';

        $bills = UtilityBill::with(['building', 'floor', 'tenant'])
            ->latest()
            ->paginate(getPaginate());

        return view('admin.hotel.utility_bill', compact('pageTitle', 'bills'));
    }
    public function save(Request $request)
    {
        $request->validate([
            'building_id'      => 'required',
            'flat_id'          => 'required',
            'tenant_id'        => 'required',
            'type'             => 'required',
            'current_reading'  => 'required|numeric',
            'rate'             => 'required|numeric'
        ]);

        $last = UtilityBill::where('flat_id', $request->flat_id)
            ->where('type', $request->type)
            ->latest()
            ->first();

        $previous = $last->current_reading ?? 0;

        $unit = $request->current_reading - $previous;
        $amount = $unit * $request->rate;

        UtilityBill::create([
            'building_id'      => $request->building_id,
            'floor_id'          => $request->flat_id,
            'tenant_id'        => $request->tenant_id,
            'type'             => $request->type,

            'previous_reading' => $previous,
            'current_reading'  => $request->current_reading,
            'unit_used'        => $unit,

            'rate'             => $request->rate,
            'amount'           => $amount,

            'month'            => now()->format('F'),
            'year'             => now()->year,
            'status'           => 0
        ]);

        return back()->withNotify([['success', 'Utility bill created']]);
    }
    public function create()
    {
        $pageTitle = 'Create Utility Bill';

        $buildings = Building::where('status', 1)->get();

        return view('admin.utility_bills.create', compact('pageTitle', 'buildings'));
    }
}
