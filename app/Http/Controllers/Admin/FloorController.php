<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use Illuminate\Http\Request;

class FloorController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Floors';
        $floors = Floor::with('building')->orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'No floor found';

        return view('admin.hotel.floors', compact('pageTitle', 'floors', 'emptyMessage'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'building_id'   => 'required|exists:buildings,id',
            'floor_number'  => 'required|integer|min:0|unique:floors,floor_number,' . $id . ',id,building_id,' . $request->building_id,
            'floor_type'    => 'required|in:residential,commercial,parking,mixed,office,service',
            'total_units'   => 'nullable|integer|min:0',
            'status'        => 'required|integer|in:0,1',
            'images.*'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($id) {
            $floor = Floor::findOrFail($id);
            $notification = 'Floor updated successfully';
            $images = $floor->images ? json_decode($floor->images, true) : [];
        } else {
            $floor = new Floor();
            $notification = 'Floor added successfully';
            $images = [];
        }

        $floor->building_id  = $request->building_id;
        $floor->floor_number = $request->floor_number;
        $floor->floor_type   = $request->floor_type;
        $floor->total_units  = $request->total_units ?? 0;
        $floor->status       = $request->status;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/floors'), $imageName);
                $images[] = $imageName;
            }
        }

        $floor->images = !empty($images) ? json_encode($images) : null;
        $floor->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Floor::changeStatus($id);
    }
}