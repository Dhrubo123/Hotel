<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\IncomeBill;
use App\Models\Tenant;
use Illuminate\Http\Request;

class BatchProcessController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Batch Billing Process';

        // Fetch all buildings for the dropdown filter
        $buildings = Building::active()->get();

        // Initialize tenants query
        $query = Tenant::with('building', 'room');

        // Apply filter if building is selected
        if ($request->building_id) {
            $query->where('building_id', $request->building_id);
        }

        // Only show active tenants for billing
        $tenants = $query->where('status', 1)->get();

        return view('admin.batch.index', compact('pageTitle', 'buildings', 'tenants'));
    }
    public function generateBulk(Request $request)
    {
        $request->validate([
            'building_id' => 'required',
            'month'       => 'required',
            'tenant_ids'  => 'required|array|min:1',
        ]);

        foreach ($request->tenant_ids as $tenantId) {
            // Logic to generate bills for each selected tenant
            $bill = new IncomeBill();
            $bill->tenant_id = $tenantId;
            $bill->building_id = $request->building_id;
            $bill->month = $request->month;
            // ... (remaining fields like amount based on logic)
            $bill->save();
        }

        $notify[] = ['success', 'Bulk bills generated for ' . count($request->tenant_ids) . ' residents'];
        return back()->withNotify($notify);
    }
}
