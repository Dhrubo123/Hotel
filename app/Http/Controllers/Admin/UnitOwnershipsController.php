<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitOwnership;
use App\Models\Owner;
use App\Models\Room;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitOwnershipsController extends Controller
{
    public function index()
    {
        $pageTitle = 'Unit Ownerships';
        $ownerships = UnitOwnership::with(['owner', 'room'])->paginate(getPaginate()); // ✅ CORRECT

        $owners = Owner::where('status', 1)->get();
        $rooms  = Room::where('status', 1)->get();

        return view('admin.hotel.unit_ownerships', compact('pageTitle', 'ownerships', 'owners', 'rooms'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'owner_id'       => 'required|exists:owners,id',
            'unit_id'        => 'required|exists:rooms,id',
            'purchase_date'  => 'nullable|date',
            'purchase_price' => 'nullable|numeric',
            'status'         => 'required|in:0,1',
        ]);

        if ($id) {
            $data = UnitOwnership::findOrFail($id);
            $notification = 'Ownership updated successfully';
        } else {
            $data = new UnitOwnership();
            $notification = 'Ownership added successfully';
        }

        $data->owner_id       = $request->owner_id;
        $data->room_id        = $request->unit_id;
        $data->purchase_date  = $request->purchase_date;
        $data->purchase_price = $request->purchase_price;
        $data->status         = $request->status;

        $data->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return UnitOwnership::changeStatus($id);
    }
}
