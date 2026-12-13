<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Owners';
        $owners = Owner::orderBy('id', 'desc')->paginate(getPaginate());
        $emptyMessage = 'No owner found';

        return view('admin.hotel.owners', compact('pageTitle', 'owners', 'emptyMessage'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'owner_name' => 'required|string|max:255',
            'phone' => 'required',
            'email' => 'nullable|email',
            'emirates_id' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:0,1'
        ]);

        if ($id) {
            $owner = Owner::findOrFail($id);
            $notification = 'Owner updated successfully';
        } else {
            $owner = new Owner();
            $notification = 'Owner added successfully';
        }

        $owner->owner_name = $request->owner_name;
        $owner->phone = $request->phone;
        $owner->email = $request->email;
        $owner->emirates_id = $request->emirates_id;
        $owner->address = $request->address;
        $owner->status = $request->status;

        if ($request->hasFile('photo')) {
            $imageName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/owners'), $imageName);
            $owner->photo = $imageName;
        }

        $owner->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Owner::changeStatus($id);
    }
    // For Owners
    public function ownerDetails($id)
    {
        $pageTitle = "Owner Profile Details";
        $user = Owner::with([
            'rooms.building', // To show building names
            'rooms.agent'     // To show which agent is managing their units
        ])->findOrFail($id);

        return view('admin.hotel.owner_details', compact('pageTitle', 'user'));
    }
}
