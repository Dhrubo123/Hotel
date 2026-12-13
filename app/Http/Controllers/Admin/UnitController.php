<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Units / Flats';
        $units = Unit::with(['building', 'floor'])->orderBy('id', 'desc')->paginate(getPaginate());
        $buildings = Building::where('status', 1)->orderBy('name')->get();
        $floors = Floor::where('status', 1)->orderBy('floor_number')->get();
        $emptyMessage = 'No unit found';

        return view('admin.hotel.units', compact('pageTitle', 'units', 'buildings', 'floors', 'emptyMessage'));
    }

    public function save(Request $request, $id = 0)
    {

        $request->validate([
            'building_id'  => 'required|exists:buildings,id',
            'floor_id'     => 'required|exists:floors,id',
            'unit_number'  => 'required|string|max:50|unique:units,unit_number,' . $id . ',id,floor_id,' . $request->floor_id,
            'unit_type'    => 'required|in:studio,apartment,flat,office,shop,duplex,penthouse',
            'size_sqft'    => 'nullable|numeric|min:0',
            'bedrooms'     => 'nullable|integer|min:0',
            'bathrooms'    => 'nullable|integer|min:0',
            'parking_slot' => 'nullable|string|max:100',
            'status'       => 'required|in:available,sold,rented',
            'images.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $floor = Floor::findOrFail($request->floor_id);

        if ($floor->building_id != $request->building_id) {
            $notify[] = ['error', 'Selected floor does not belong to the selected building'];
            return back()->withNotify($notify)->withInput();
        }

        if ($id) {
            $unit = Unit::findOrFail($id);
            $notification = 'Unit updated successfully';
            $images = $unit->images ? json_decode($unit->images, true) : [];
        } else {
            $unit = new Unit();
            $notification = 'Unit added successfully';
            $images = [];
        }

        $unit->building_id  = $request->building_id;
        $unit->floor_id     = $request->floor_id;
        $unit->unit_number  = $request->unit_number;
        $unit->unit_type    = $request->unit_type;
        $unit->size_sqft    = $request->size_sqft;
        $unit->bedrooms     = $request->bedrooms ?? 0;
        $unit->bathrooms    = $request->bathrooms ?? 0;
        $unit->parking_slot = $request->parking_slot;
        $unit->status       = $request->status;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/units'), $imageName);
                $images[] = $imageName;
            }
        }

        $unit->images = !empty($images) ? json_encode($images) : null;
        $unit->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $unit = Unit::findOrFail($id);

        if ($unit->status == 'available') {
            $unit->status = 'sold';
        } elseif ($unit->status == 'sold') {
            $unit->status = 'rented';
        } else {
            $unit->status = 'available';
        }

        $unit->save();

        $notify[] = ['success', 'Unit status updated successfully'];
        return back()->withNotify($notify);
    }

    public function floorsByBuilding($buildingId)
    {
        $floors = Floor::where('building_id', $buildingId)
            ->where('status', 1)
            ->orderBy('floor_number')
            ->get();

        return response()->json($floors);
    }
}
