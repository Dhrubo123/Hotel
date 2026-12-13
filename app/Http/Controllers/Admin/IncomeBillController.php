<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\IncomeBill;
use App\Models\Room;
use Illuminate\Http\Request;

class IncomeBillController extends Controller
{
    public function index()
    {
        $pageTitle = 'Income Bills';
        $buildings = Building::where('status', 1)->get(); // For filters/modals

        // Eager load everything needed for that specific "Resident" string
        $bills = IncomeBill::with(['building', 'floor', 'tenant'])
            ->latest()
            ->paginate(getPaginate());

        return view('admin.hotel.income_bill', compact('buildings', 'pageTitle', 'bills'));
    }
    public function create()
    {
        $pageTitle = 'Create Income Bill';
        $buildings = Building::where('status', 1)->get();

        return view('admin.income_bills.create', compact('pageTitle', 'buildings'));
    }
    public function save(Request $request)
    {
        $request->validate([
            'building_id' => 'required',
            'floor_id'     => 'required',
            'tenant_id'   => 'required',
            'bill_date'   => 'required|date',
            'income_type' => 'required',
            'amount'      => 'required|numeric'
        ]);

        $flat = Room::findOrFail($request->flat_id);

        IncomeBill::create([
            'building_id' => $request->building_id,
            'floor_id'     => $request->flat_id,
            'tenant_id'   => $request->tenant_id,
            'owner_id'    => $flat->owner_id,

            'bill_date'   => $request->bill_date,
            'bill_month'  => date('F', strtotime($request->bill_date)),
            'bill_year'   => date('Y', strtotime($request->bill_date)),

            'income_type' => $request->income_type,
            'amount'      => $request->amount,
            'note'        => $request->note,
            'status'      => 0
        ]);

        $notify[] = ['success', 'Income bill created'];
        return back()->withNotify($notify);
    }
    public function batchProcess()
    {
        $flats = Room::with('tenant')->get();

        foreach ($flats as $flat) {

            if (!$flat->tenant) continue;

            $exists = IncomeBill::where('flat_id', $flat->id)
                ->where('bill_month', now()->format('F'))
                ->where('bill_year', now()->year)
                ->exists();

            if ($exists) continue;

            IncomeBill::create([
                'building_id' => $flat->building_id,
                'floor_id'     => $flat->id,
                'tenant_id'   => $flat->tenant->id,
                'owner_id'    => $flat->owner_id,

                'bill_date'   => now(),
                'bill_month'  => now()->format('F'),
                'bill_year'   => now()->year,

                'income_type' => 'Rent',
                'amount'      => $flat->rent,
                'status'      => 0
            ]);
        }

        return back()->withNotify([['success', 'Batch completed']]);
    }
}
