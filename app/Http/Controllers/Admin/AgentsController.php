<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentsController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Agents';
        $agents = Agent::latest()->paginate(getPaginate());

        return view('admin.hotel.agents', compact('pageTitle', 'agents'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'phone'             => 'nullable|string|max:20',
            'emirates_id'       => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'photo'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status'            => 'required|in:0,1',
        ]);

        if ($id) {
            $agent = Agent::findOrFail($id);
            $notify = 'Agent updated successfully';
        } else {
            $agent = new Agent();
            $notify = 'Agent added successfully';
        }

        $agent->name              = $request->name;
        $agent->phone             = $request->phone;
        $agent->emirates_id               = $request->emirates_id;
        $agent->permanent_address = $request->permanent_address;
        $agent->status            = $request->status;

        if ($request->hasFile('photo')) {
            // Logic to delete old photo and upload new one
            $path = public_path('uploads/agents');
            if ($id && $agent->photo && file_exists($path . '/' . $agent->photo)) {
                unlink($path . '/' . $agent->photo);
            }
            $img = $request->file('photo');
            $name = time() . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
            $img->move($path, $name);
            $agent->photo = $name;
        }

        $agent->save();
        return back()->withNotify([['success', $notify]]);
    }

    public function status($id)
    {
        return Agent::changeStatus($id);
    }
    // For Agents
    public function agentDetails($id)
    {
        $pageTitle = "Agent Profile Details";
        $user = Agent::with([
            'rooms.building', // To show building names
            'rooms.owner'    // To show landlord names for the units
        ])->findOrFail($id);

        return view('admin.hotel.agent_details', compact('pageTitle', 'user'));
    }
}
