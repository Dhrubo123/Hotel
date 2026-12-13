<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Mail\WelcomeMail;
use App\Models\Tenant;
use Illuminate\Support\Facades\Mail;
use App\Notifications\PushUpdate;
use Illuminate\Support\Facades\Notification;

class BuildingsController extends Controller
{
    public function index()
    {
        //dd(file_exists(base_path('firebase-auth.json')));
        //Sending Mail
        //  Mail::to("lawlessboy045@gmail.com")->send(new WelcomeMail());

        // Sending Notification
        // Option A: Find a specific user by ID
        // $tenant = Tenant::find(1);

        // if ($tenant && $tenant->fcm_token) {
        //     // This sends BOTH the Gmail email and the Firebase push notification
        //     $status = $tenant->notify(new PushUpdate());
        // }
        // // if ($status) {
        // //     dd("True");
        // // }

        // //Option B: Send to multiple specific users at once
        // $users = Tenant::whereIn('id', [1, 2, 3])->get();
        // Notification::send($users, new PushUpdate());

        // if ($status) {
        //     dd("True");
        // }
        $pageTitle = 'All Buildings';
        $buildings = Building::orderBy('id')->paginate(getPaginate());

        return view('admin.hotel.buildings', compact('pageTitle', 'buildings'));
    }

    public function save(Request $request, $id = 0)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'address'           => 'required|string|max:255',
            'city'              => 'required|string|max:100',
            'division'          => 'required|string|max:100',
            'zip'               => 'required|string|max:100',
            'country'           => 'required|string|max:100',
            'owner_name'        => 'required|string|max:255',
            'makani_number'     => 'required|string|max:100',
            'plot_no'           => 'required|string|max:100',
            'dm_no'             => 'required|string|max:100',
            // 'area'              => 'nullable|string|max:100',
            // 'developer_name'    => 'nullable|string|max:255',
            // 'construction_year' => 'nullable|integer',
            // 'total_floors'      => 'nullable|integer|min:0',
            // 'total_units'       => 'nullable|integer|min:0',
            // 'total_area'        => 'nullable|numeric|min:0',
            // 'total_land_area'   => 'nullable|numeric|min:0',
            // 'lift_count'        => 'nullable|integer|min:0',
            // 'parking_floors'    => 'nullable|integer|min:0',
            'status'            => 'required|integer|in:0,1',
            // 'images.*'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($id) {
            $building = Building::findOrFail($id);
            $notification = 'Building updated successfully';
            // $images = $building->images ? json_decode($building->images, true) : [];
        } else {
            $building = new Building();
            $building->code = 'BLD-' . strtoupper(Str::random(6));
            $notification = 'Building added successfully';
            // $images = [];
        }

        $building->name              = $request->name;
        $building->address           = $request->address;
        $building->city              = $request->city;
        $building->division          = $request->division;
        $building->zip               = $request->zip;
        $building->country           = $request->country;
        $building->fill(Arr::only($validated, ['owner_name', 'makani_number', 'plot_no', 'dm_no']));
        // $building->area              = $request->area;
        // $building->developer_name    = $request->developer_name;
        // $building->construction_year = $request->construction_year;
        // $building->total_floors      = $request->total_floors;
        // $building->total_units       = $request->total_units;
        // $building->total_area        = $request->total_area;
        // $building->total_land_area   = $request->total_land_area;
        // $building->lift_count        = $request->lift_count;
        // $building->parking_floors    = $request->parking_floors;
        $building->status            = $request->status;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/buildings'), $imageName);
                $images[] = $imageName;
            }
        }

        $building->images = !empty($images) ? json_encode($images) : null;
        $building->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Building::changeStatus($id);
    }
    public function getFloors($buildingId)
    {
        return Floor::where('building_id', $buildingId)->get();
    }
}
