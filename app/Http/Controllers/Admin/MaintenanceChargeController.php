<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MaintenanceCharge;
use App\Models\Room;
use App\Models\Unit;

class MaintenanceChargeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Maintenance Charges';

        $charges = MaintenanceCharge::with('room')
            ->latest()
            ->paginate(getPaginate());

        $units = Room::where('status', '!=', 'sold')->get();

        return view('admin.hotel.maintenance_charges', compact('pageTitle', 'charges', 'units'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'unit_id' => 'required|exists:rooms,id',
            'title'   => 'required|string',
            'amount'  => 'required|numeric',
            'due_date' => 'nullable|date',
            'status'  => 'required|in:pending,paid,overdue',
        ]);

        if ($id) {
            $charge = MaintenanceCharge::findOrFail($id);
            $msg = 'Charge updated successfully';
        } else {
            $charge = new MaintenanceCharge();
            $msg = 'Charge created successfully';
        }

        $charge->room_id = $request->unit_id;
        $charge->title   = $request->title;
        $charge->amount  = $request->amount;
        $charge->due_date = $request->due_date;
        $charge->status  = $request->status;

        $charge->save();

        return back()->withNotify([['success', $msg]]);
    }

    public function status($id)
    {
        return MaintenanceCharge::changeStatus($id);
    }
}
