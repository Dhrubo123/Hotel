<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Booking;
use App\Models\Room; // Added to fix missing Room Model error
use Carbon\Carbon;   // Added to fix missing Carbon class error
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlatEarningsController extends Controller
{
    /**
     * Display the pro-rata flat-wise dynamic monthly earnings list.
     */
    public function index(Request $request)
    {
        $pageTitle = "Flat Monthly Earnings Report";
        $month = $request->month ?? date('n');
        $year  = $request->year ?? date('Y');

        $monthStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $monthEnd   = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        // 1. Fetch bookings that overlap with the targeted month
        $bookings = Booking::with([
            'room.building',
            'partition',
            'rentPayments' => function ($query) use ($monthStart, $monthEnd) {
                $query->where('status', 1)
                    ->whereBetween('payment_date', [
                        $monthStart->startOfDay()->toDateTimeString(),
                        $monthEnd->endOfDay()->toDateTimeString()
                    ]);
            }
        ])
            ->where('check_in', '<=', $monthEnd->toDateString())
            ->where('check_out', '>=', $monthStart->toDateString())
            ->get();

        // 2. ✅ CALLING YOUR FUNCTION EXPLICITLY HERE
        $monthDays = $this->getDaysInMonth($month, $year);

        $flatEarnings = $bookings->map(function ($booking) use ($monthStart, $monthEnd, $monthDays) {
            $checkIn  = Carbon::parse($booking->check_in)->startOfDay();
            $checkOut = Carbon::parse($booking->check_out)->startOfDay();

            // Calculate booking total days
            $totalBookingDays = $checkIn->diffInDays($checkOut) + 1;
            $dailyRate = $totalBookingDays > 0 ? (float) $booking->booking_fare / $totalBookingDays : 0;

            $effectiveStart = $checkIn->greaterThan($monthStart->startOfDay()) ? $checkIn->startOfDay() : $monthStart->startOfDay();
            $effectiveEnd   = $checkOut->lessThan($monthEnd->startOfDay()) ? $checkOut->startOfDay() : $monthEnd->startOfDay();

            $accrued = 0;
            if ($effectiveStart->lessThanOrEqualTo($effectiveEnd)) {
                // Calculate active days safely
                $activeDaysInMonth = $effectiveStart->diffInDays($effectiveEnd) + 1;

                // ✅ Safety check enforcement against your function parameter rule
                if ($activeDaysInMonth > $monthDays) {
                    $activeDaysInMonth = $monthDays;
                }

                // Calculate pro-rata accrued earnings
                $accrued = $dailyRate * $activeDaysInMonth;
            }

            // Realized Cash Collected in this specific period constraint
            $collected = $booking->rentPayments->sum('amount');

            // 👉 Display logic: Show Partition name if it exists, otherwise show Flat name
            $displayName = $booking->partition_id && $booking->partition
                ? $booking->room->flat_name . '( ' . $booking->partition->partition_name . ' )'
                : ($booking->room->flat_name ?? 'Unknown Flat');

            return (object) [
                'flat_id'        => $booking->room_id,
                'building_id'    => $booking->room->building_id ?? null,
                'building_name'  => $booking->room->building->name ?? 'Unassigned Building',
                // Keep these separate for easier display in Blade
                'flat_name'      => $booking->room->flat_name ?? 'Unknown Flat',
                'partition_name' => $booking->partition->partition_name ?? null,
                'accrued'        => round($accrued, 2),
                'collected'      => round($collected, 2),
                'due'            => round($accrued - $collected, 2)
            ];
        });

        $flatEarnings = $flatEarnings->groupBy(['building_id', 'flat_id']);
        // dd($flatEarnings);
        return view('admin.hotel.flat_monthly_earnings', compact('pageTitle', 'flatEarnings', 'month', 'year'));
    }


    function getDaysInMonth($month, $year)
    {
        $days = [
            1  => 31,
            2  => ($year % 4 == 0 && ($year % 100 != 0 || $year % 400 == 0)) ? 29 : 28,
            3  => 31,
            4  => 30,
            5  => 31,
            6  => 30,
            7  => 31,
            8  => 31,
            9  => 30,
            10 => 31,
            11 => 30,
            12 => 31,
        ];

        return $days[$month];
    }
}
