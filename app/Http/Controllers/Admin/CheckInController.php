<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckInController extends Controller
{
    // 🟢 LIST ACTIVE BOOKINGS
    public function index()
    {
        $pageTitle = "Check In System";

        $buildings = Building::with(['floors.rooms'])->get();

        $bookedRoomIds = BookedRoom::where('status', 1)
            ->pluck('room_id')
            ->toArray();
        // dd($buildings);
        return view('admin.checkin.index', compact(
            'pageTitle',
            'buildings',
            'bookedRoomIds'
        ));
    }

    // 🟢 SHOW CHECK-IN FORM
    public function create($room_id)
    {
        $pageTitle = "Check In";

        $room = Room::findOrFail($room_id);

        $tenants = Tenant::where('status', 1)->get();

        return view('admin.checkin.create', compact(
            'pageTitle',
            'room',
            'tenants'
        ));
    }

    // 🟢 STORE CHECK-IN
    public function store(Request $request)
    {
        // ✅ 1. VALIDATION
        $request->validate([
            'room_id'     => 'required|exists:rooms,id', // ✅ FIXED
            'tenant_id'     => 'required|exists:tenants,id',
            'check_in'    => 'required|date',
            'check_out'   => 'nullable|date|after_or_equal:check_in',
            'booking_fare' => 'nullable|numeric'
        ]);

        // ✅ 2. CHECK IF ROOM ALREADY BOOKED
        $alreadyBooked = BookedRoom::where('room_id', $request->room_id)
            ->where('status', 1)
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'Room already booked!');
        }

        // ✅ 3. CREATE BOOKING
        $booking = Booking::create([
            'booking_number' => 'BK-' . strtoupper(Str::random(6)),
            'tenant_id'        => $request->tenant_id,
            'check_in'       => $request->check_in,
            'check_out'      => $request->check_out,
            'guest_details'  => $request->guest_details,
            'booking_fare'   => $request->booking_fare ?? 0,
            'status'         => 1,
            'checked_in_at'  => now(),
        ]);

        // ✅ 4. INSERT INTO BOOKED ROOMS
        BookedRoom::create([
            'booking_id'   => $booking->id,
            'room_id'      => $request->room_id, // ✅ clean now
            'room_type_id' => 0,
            'booked_for'   => $request->check_in,
            'fare'         => $request->booking_fare ?? 0,
            'status'       => 1
        ]);

        // ✅ 5. SUCCESS
        return redirect()->route('admin.hotel.checkin.index')
            ->with('success', 'Check-in successful!');
    }
}
