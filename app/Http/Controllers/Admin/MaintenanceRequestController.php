<?php

namespace App\Http\Controllers\Admin;

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceCategory;
use Illuminate\Http\Request;
use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Unit;

class MaintenanceRequestController extends Controller
{
    public function categoryIndex()
    {
        $pageTitle  = 'Maintenance Categories';
        $categories = MaintenanceCategory::latest()->paginate(getPaginate());
        return view('admin.hotel.maintenance_categories', compact('pageTitle', 'categories'));
    }

    public function categorySave(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:40',
        ]);

        if ($id) {
            $category = MaintenanceCategory::findOrFail($id);
            $notify   = 'Category updated successfully';
        } else {
            $category = new MaintenanceCategory();
            $notify   = 'Category added successfully';
        }

        $category->name = $request->name;
        $category->save();

        return back()->withNotify([['success', $notify]]);
    }

    public function categoryStatus($id)
    {
        return MaintenanceCategory::changeStatus($id);
    }
    public function index()
    {
        $pageTitle = 'Maintenance Requests';
        $requests = MaintenanceRequest::with(['tenant', 'room', 'category'])->latest()->paginate(getPaginate());
        $tenants = Tenant::active()->get();
        $categories = MaintenanceCategory::active()->get(); // Fetch Categories

        return view('admin.hotel.maintenance_requests', compact('pageTitle', 'requests', 'tenants', 'categories'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'category_id' => 'required|exists:maintenance_categories,id',
            'title'     => 'required|string',
            'priority'  => 'required|in:low,medium,high',
            'status'    => 'required|in:pending,in_progress,completed',
            'images.*'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'completion_images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($id) {
            $data = MaintenanceRequest::findOrFail($id);
            $images = $data->images ? json_decode($data->images, true) : [];
            $msg = 'Request updated successfully';
        } else {
            $data = new MaintenanceRequest();
            $msg = 'Request added successfully';
            $images = [];
        }

        $data->tenant_id = $request->tenant_id;
        $data->category_id = $request->category_id; // Assign category
        $data->title     = $request->title;
        $data->description = $request->description;
        $data->request_date = $request->request_date;
        $data->priority  = $request->priority;
        $data->status    = $request->status;
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/maintenance_requests'), $imageName);
                $images[] = $imageName;
            }
        }

        $data->images = !empty($images) ? json_encode($images) : null;

        if ($request->hasFile('completion_images')) {
            $path = public_path('uploads/completion_maintenance_requests');
            $files = [];

            // If updating, keep old images if you want, or replace them
            // $files = json_decode($data->images, true) ?? []; 

            foreach ($request->file('completion_images') as $file) {
                $name = time() . '_complete_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($path, $name);
                $files[] = $name;
            }

            // Saving to the same 'images' column or a new 'completion_images' column
            $data->completion_images = json_encode($files);
        }

        $data->save();

        return back()->withNotify([['success', $msg]]);
    }

    public function status($id)
    {
        return MaintenanceRequest::changeStatus($id);
    }
}
