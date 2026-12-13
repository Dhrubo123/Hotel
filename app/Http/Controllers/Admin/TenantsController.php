<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantsController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Tenants';
        $tenants = Tenant::latest()->paginate(getPaginate());

        return view('admin.hotel.tenants', compact('pageTitle', 'tenants'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'tenant_name'     => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'email'           => 'nullable|email',
            'emirates_id'     => 'required|string|max:255',
            'passport_number' => 'nullable|string',
            'nationality'     => 'nullable|string',
            'permanent_address' => 'required|string',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'emirates_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'passport_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'          => 'required|in:0,1',
        ], [], [
            'emirates_id' => __('Emirates ID / Trade License'),
            'emirates_image' => __('Emirates ID / Trade License Image'),
        ]);

        $tenant = $id ? Tenant::findOrFail($id) : new Tenant();
        $notify = $id ? 'Tenant updated successfully' : 'Tenant added successfully';

        $tenant->tenant_name      = $request->tenant_name;
        $tenant->phone            = $request->phone;
        $tenant->email            = $request->email;
        $tenant->emirates_id      = $request->emirates_id;
        $tenant->passport_number  = $request->passport_number;
        $tenant->nationality      = $request->nationality;
        $tenant->permanent_address = $request->permanent_address;
        $tenant->status           = $request->status;

        // Helper for multiple image uploads
        $path = public_path('uploads/tenants');
        $imageFields = ['photo', 'emirates_image', 'passport_image'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if updating
                if ($id && $tenant->$field && file_exists($path . '/' . $tenant->$field)) {
                    unlink($path . '/' . $tenant->$field);
                }
                $img = $request->file($field);
                $name = time() . '_' . $field . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
                $img->move($path, $name);
                $tenant->$field = $name;
            }
        }

        $tenant->save();
        return back()->withNotify([['success', $notify]]);
    }

    public function status($id)
    {
        return Tenant::changeStatus($id);
    }
    // For Tenants
    public function tenantDetails($id)
    {
        $pageTitle = "Tenant Profile Details";
        $user = Tenant::with(['bookings', 'payments'])->findOrFail($id);
        return view('admin.hotel.tenant_details', compact('pageTitle', 'user'));
    }
}
