<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lease;
use App\Models\Room;
use App\Models\Unit;
use App\Models\Tenant;

class LeaseController extends Controller
{
    public function index()
    {
        $pageTitle = 'Lease Agreements';

        $leases = Lease::with(['tenant', 'unit'])
            ->latest()
            ->paginate(getPaginate());

        $tenants = Tenant::where('status', 1)->get();
        $units   = Room::where('status', 1)->get();
        // dd($tenants);

        return view('admin.hotel.leases', compact('pageTitle', 'leases', 'tenants', 'units'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'unit_id'   => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date'  => 'nullable|date|after:start_date',
            'monthly_rent' => 'required|numeric',
            'security_deposit' => 'nullable|numeric',
            'lease_status' => 'required|in:active,expired,terminated',
        ]);

        // Prevent multiple active lease for same unit
        if (!$id) {
            $exists = Lease::where('unit_id', $request->unit_id)
                ->where('lease_status', 'active')
                ->exists();

            if ($exists) {
                return back()->withErrors(['unit_id' => 'Unit already rented']);
            }
        }

        if ($id) {
            $lease = Lease::findOrFail($id);
            $msg = 'Lease updated successfully';
        } else {
            $lease = new Lease();
            $msg = 'Lease created successfully';
        }

        $lease->tenant_id = $request->tenant_id;
        $lease->unit_id   = $request->unit_id;
        $lease->start_date = $request->start_date;
        $lease->end_date   = $request->end_date;
        $lease->monthly_rent = $request->monthly_rent;
        $lease->security_deposit = $request->security_deposit;
        $lease->lease_status = $request->lease_status;

        $lease->save();

        return back()->withNotify([['success', $msg]]);
    }

    public function status($id)
    {
        return Lease::changeStatus($id);
    }
    //     public function status($id)
    // {
    //     $lease = Lease::findOrFail($id);

    //     $lease->lease_status = $lease->lease_status == 'active' ? 'terminated' : 'active';

    //     $lease->save();

    //     return back()->withNotify([['success','Status updated']]);
    // }
}
