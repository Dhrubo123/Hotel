<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookedRoom;

class CheckOutController extends Controller
{
    // 🟢 SHOW ACTIVE BOOKINGS
    public function index()
    {
        $pageTitle = "Check Out System";


        $bookings = Booking::with(['tenant', 'bookedRooms.rooms'])
            ->where('status', 1)
            ->latest()
            ->get();
        // dd($bookings->toArray());


        return view('admin.checkout.index', compact(
            'pageTitle',
            'bookings'
        ));
    }

    // 🔴 CHECKOUT ACTION
    public function store($id)
    {
        $booking = Booking::findOrFail($id);

        // ✅ update booking
        $booking->update([
            'status' => 9,
            'checked_out_at' => now()
        ]);

        // ✅ update booked rooms
        BookedRoom::where('booking_id', $booking->id)
            ->update(['status' => 9]);

        return redirect()->back()
            ->with('success', 'Check-out successful!');
    }
}
