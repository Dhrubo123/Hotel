<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnersController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Owners';
        $owners = Owner::orderBy('id')->paginate(getPaginate());

        return view('admin.hotel.owners', compact('pageTitle', 'owners'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'owner_name' => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'email'      => 'nullable|email|max:255',
            'nid_number' => 'nullable|string|max:50',
            'address'    => 'nullable|string',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'     => 'required|in:0,1',
        ]);

        if ($id) {
            $owner = Owner::findOrFail($id);
            $notification = 'Owner updated successfully';
        } else {
            $owner = new Owner();
            $notification = 'Owner added successfully';
        }

        $owner->owner_name = $request->owner_name;
        $owner->phone      = $request->phone;
        $owner->email      = $request->email;
        $owner->nid_number = $request->nid_number;
        $owner->address    = $request->address;
        $owner->status     = $request->status;

        // Image Upload
        if ($request->hasFile('photo')) {

            // delete old image (optional)
            if ($id && $owner->photo && file_exists(public_path('uploads/owners/' . $owner->photo))) {
                unlink(public_path('uploads/owners/' . $owner->photo));
            }

            $image     = $request->file('photo');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/owners'), $imageName);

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
