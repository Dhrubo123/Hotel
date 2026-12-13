<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Partition;
use Illuminate\Http\Request;

class PartitionController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Partitions';

        // Only get partitions with their parent rooms and buildings
        $partitions = Partition::with('room.building')->latest()->paginate(getPaginate());

        // Get only rooms that are marked as 'is_partitioned' for the dropdown
        $rooms = Room::where('is_partitioned', 1)->with('building')->get();

        return view('admin.hotel.partitions', compact('pageTitle', 'partitions', 'rooms'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'partition_name' => 'required|string|max:50',
            'total_area'     => 'required|numeric|min:0',
            'rent_rate'      => 'required|numeric|min:0'
            // 'service_rate'   => 'nullable|numeric|min:0',
        ]);

        // 1. Fetch the parent room's total area
        // (Ensure you have imported your Room model at the top, e.g., use App\Models\Room;)
        $room = Room::findOrFail($request->room_id);
        $roomTotalArea = $room->total_area;

        // 2. Calculate the area already taken by existing partitions in this room
        $existingPartitionsArea = Partition::where('room_id', $request->room_id)
            ->when($id, function ($query) use ($id) {
                // If updating, exclude the current partition's old area from the sum
                return $query->where('id', '!=', $id);
            })
            ->sum('total_area');

        // 3. Check if the requested area exceeds the remaining available area
        $newTotalArea = $existingPartitionsArea + $request->total_area;

        if ($newTotalArea > $roomTotalArea) {
            $availableArea = $roomTotalArea - $existingPartitionsArea;
            $notify[] = ['error', "Area limit exceeded! The room only has {$availableArea} Sqft available space left."];
            return back()->withNotify($notify)->withInput();
        }

        // 4. Save logic
        if ($id) {
            $partition = Partition::findOrFail($id);
            $message   = 'Partition updated successfully';
        } else {
            $partition = new Partition();
            $message   = 'Partition added successfully';
        }

        $partition->room_id        = $request->room_id;
        $partition->partition_name = $request->partition_name;
        $partition->total_area     = $request->total_area;
        $partition->rent_rate      = $request->rent_rate;
        // $partition->service_rate   = $request->service_rate ?? 0;
        $partition->save();

        return back()->withNotify([['success', $message]]);
    }

    public function status($id)
    {
        return Partition::changeStatus($id);
    }
}
