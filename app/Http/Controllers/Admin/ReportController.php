<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Booking;
use App\Models\BookingActionHistory;
use App\Models\Frontend;
use App\Models\NotificationLog;
use App\Models\Owner;
use App\Models\PaymentLog;
use App\Models\Room;
use App\Models\Tenant;
use PDF;
use App\Models\Bank;
use App\Models\Building;
use App\Models\Document;
use App\Models\ExpensePayment;
use App\Models\Investment;
use App\Models\RentPayment;
use App\Models\RoomCost;
use App\Models\UnitBooking;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function loginHistory(Request $request)
    {
        $pageTitle = 'User Login History';
        $loginLogs = UserLogin::orderBy('id', 'desc')->searchable(['user:username'])->dateFilter()->with('user')->paginate(getPaginate());
        return view('admin.reports.logins', compact('pageTitle', 'loginLogs'));
    }

    public function loginIpHistory($ip)
    {
        $pageTitle = 'Login by - ' . $ip;
        $loginLogs = UserLogin::where('user_ip', $ip)->orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        return view('admin.reports.logins', compact('pageTitle', 'loginLogs', 'ip'));
    }

    public function notificationHistory(Request $request)
    {
        $pageTitle = 'Notification History';
        $logs = NotificationLog::orderBy('id', 'desc')->searchable(['user:username'])->dateFilter()->with('user')->paginate(getPaginate());
        return view('admin.reports.notification_history', compact('pageTitle', 'logs'));
    }

    public function emailDetails($id)
    {
        $pageTitle = 'Email Details';
        $email = NotificationLog::findOrFail($id);
        return view('admin.reports.email_details', compact('pageTitle', 'email'));
    }


    public function bookingSituationHistory()
    {
        $pageTitle  = 'Booking Situation Report';
        $remarks    = BookingActionHistory::groupBy('remark')->orderBy('remark')->get('remark');
        $query      = BookingActionHistory::searchable(['booking:booking_number'])->filter(['remark']);
        $bookingLog = $query->with('booking', 'admin')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.reports.booking_actions', compact('pageTitle', 'bookingLog', 'remarks'));
    }

    public function paymentsReceived()
    {
        return $this->getPaymentData('RECEIVED', 'Received Payments History');
    }

    public function paymentReturned()
    {
        return $this->getPaymentData('RETURNED', 'Returned Payments History');
    }

    protected function getPaymentData($type, $pageTitle)
    {
        $paymentLog = PaymentLog::where('type', $type)->searchable(['booking:booking_number', 'booking.user:username'])->with('booking.user', 'admin')->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.reports.payment_history', compact('pageTitle', 'paymentLog', 'pageTitle'));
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
    public function AccuredIncome($month, $year)
    {
        $month = $month ?? date('n');
        $year  = $year ?? date('Y');

        $monthStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $monthEnd   = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $bookings = Booking::with(['room', 'partition'])
            ->where('check_in', '<=', $monthEnd->toDateString())
            ->where('check_out', '>=', $monthStart->toDateString())
            ->get();

        // ✅ your function
        $monthDays = $this->getDaysInMonth($month, $year);

        $totalAccrued = 0;

        foreach ($bookings as $booking) {

            $checkIn  = Carbon::parse($booking->check_in)->startOfDay();
            $checkOut = Carbon::parse($booking->check_out)->startOfDay();

            $totalBookingDays = $checkIn->diffInDays($checkOut) + 1;

            $dailyRate = $totalBookingDays > 0
                ? (float) $booking->booking_fare / $totalBookingDays
                : 0;

            $effectiveStart = $checkIn->greaterThan($monthStart->startOfDay()) ? $checkIn->startOfDay() : $monthStart->startOfDay();
            $effectiveEnd   = $checkOut->lessThan($monthEnd->startOfDay()) ? $checkOut->startOfDay() : $monthEnd->startOfDay();

            if ($effectiveStart->lessThanOrEqualTo($effectiveEnd)) {

                $activeDaysInMonth = $effectiveStart->diffInDays($effectiveEnd) + 1;

                // safety
                if ($activeDaysInMonth > $monthDays) {
                    $activeDaysInMonth = $monthDays;
                }

                // ✅ accumulate properly
                $totalAccrued += ($dailyRate * $activeDaysInMonth);
            }
        }

        return $totalAccrued;
    }
    public function AccuredIncomeByDateRange($fromDate, $toDate, $roomId = null, $buildingId = null)
    {
        $reportStart = $fromDate ? Carbon::parse($fromDate)->startOfDay() : null;
        $reportEnd   = $toDate   ? Carbon::parse($toDate)->startOfDay()   : null;

        $bookingQuery = Booking::with(['room', 'partition']);

        if ($roomId) {
            $bookingQuery->where('room_id', $roomId);
        }

        if ($buildingId) {
            $bookingQuery->where('building_id', $buildingId);
        }

        $bookingQuery
            ->when($reportStart && $reportEnd, function ($q) use ($reportStart, $reportEnd) {
                $q->whereDate('check_in', '<=', $reportEnd->toDateString())
                    ->whereDate('check_out', '>=', $reportStart->toDateString());
            })
            ->when($reportStart && !$reportEnd, function ($q) use ($reportStart) {
                $q->whereDate('check_out', '>=', $reportStart->toDateString());
            })
            ->when($reportEnd && !$reportStart, function ($q) use ($reportEnd) {
                $q->whereDate('check_in', '<=', $reportEnd->toDateString());
            });

        $bookings = $bookingQuery->get();
        //dd($bookings);

        $totalAccrued = 0;

        foreach ($bookings as $booking) {

            $checkIn  = Carbon::parse($booking->check_in)->startOfDay();
            $checkOut = Carbon::parse($booking->check_out)->startOfDay();

            $totalBookingDays = max($checkIn->diffInDays($checkOut) + 1, 1);

            $dailyRate = (float) $booking->booking_fare / $totalBookingDays;

            // Default report range to the booking's own range if from/to not provided
            $effectiveReportStart = $reportStart ?? $checkIn->copy();
            $effectiveReportEnd   = $reportEnd ?? $checkOut->copy();

            $effectiveStart = $checkIn->greaterThan($effectiveReportStart) ? $checkIn : $effectiveReportStart;
            $effectiveEnd   = $checkOut->lessThan($effectiveReportEnd) ? $checkOut : $effectiveReportEnd;

            if ($effectiveStart->lessThanOrEqualTo($effectiveEnd)) {

                $activeDays = $effectiveStart->diffInDays($effectiveEnd) + 1;

                // safety: never count more days than the booking itself spans
                if ($activeDays > $totalBookingDays) {
                    $activeDays = $totalBookingDays;
                }

                $totalAccrued += ($dailyRate * $activeDays);
            }
        }
        //dd($totalAccrued);
        return $totalAccrued;
    }
    public function monthDays($month, $year = null)
    {
        // Default to the current year if none provided
        $year = $year ?? date('Y');

        switch ((int)$month) {
            case 1:  // January
            case 3:  // March
            case 5:  // May
            case 7:  // July
            case 8:  // August
            case 10: // October
            case 12: // December
                return 31;

            case 4:  // April
            case 6:  // June
            case 9:  // September
            case 11: // November
                return 30;

            case 2:  // February
                // Leap year check: divisible by 4, but not 100 unless also divisible by 400
                return (date('L', mktime(0, 0, 0, 1, 1, $year))) ? 29 : 28;

            default:
                return 30; // Fallback
        }
    }

    // All Reports Functions
    public function profitLoss(Request $request)
    {
        $buildings = Building::all();
        $rooms     = Room::all();
        $pageTitle = 'Profit Loss Report';
        $accruedCost = 0;
        $fromDate = $request->from_date
            ? \Carbon\Carbon::parse($request->from_date)->format('Y-m-d')
            : null;

        $toDate = $request->to_date
            ? \Carbon\Carbon::parse($request->to_date)->format('Y-m-d')
            : null;
        $AccuredIncome = $this->AccuredIncomeByDateRange($fromDate, $toDate, $request->room_id, $request->building_id);

        // =========================
        // 1. ACCRUED FLAT COST
        // =========================

        $bookingQuery = UnitBooking::query();

        if ($request->room_id) {
            $bookingQuery->where('room_id', $request->room_id);
        }

        if ($request->building_id) {
            $bookingQuery->where('building_id', $request->building_id);
        }

        // --- Query fix: filter by the actual booking period, not created_at ---
        if (!empty($fromDate) && !empty($toDate)) {

            $bookingQuery->whereDate('booking_date', '<=', $toDate)
                ->whereDate('end_date', '>=', $fromDate);
        } elseif (!empty($fromDate)) {

            $bookingQuery->whereDate('end_date', '>=', $fromDate);
        } elseif (!empty($toDate)) {

            $bookingQuery->whereDate('booking_date', '<=', $toDate);
        }

        $bookings = $bookingQuery->get();

        foreach ($bookings as $booking) {

            $bookingStart = Carbon::parse($booking->booking_date);
            $bookingEnd   = Carbon::parse($booking->end_date);

            // Use normalized $fromDate/$toDate, fall back to booking's own range if missing
            $reportStart = $fromDate ? Carbon::parse($fromDate) : $bookingStart->copy();
            $reportEnd   = $toDate   ? Carbon::parse($toDate)   : $bookingEnd->copy();

            $effectiveStart = $bookingStart->greaterThan($reportStart)
                ? $bookingStart
                : $reportStart;

            $effectiveEnd = $bookingEnd->lessThan($reportEnd)
                ? $bookingEnd
                : $reportEnd;

            // Guard against no real overlap
            if ($effectiveStart->gt($effectiveEnd)) {
                continue;
            }

            $contractDays = max($bookingStart->diffInDays($bookingEnd) + 1, 1);
            $usedDays     = $effectiveStart->diffInDays($effectiveEnd) + 1;

            $dailyCost = $booking->total_amount / $contractDays;

            $accruedCost += ($dailyCost * $usedDays);
        }

        // dd($accruedCost);

        // =========================
        // 3. UTILITY COSTS
        // =========================
        $roomCostQuery = RoomCost::query();

        if ($request->room_id) {
            $roomCostQuery->where('room_id', $request->room_id);
        }

        if ($request->building_id) {
            $roomCostQuery->whereHas('room', function ($q) use ($request) {
                $q->where('building_id', $request->building_id);
            });
        }

        if ($request->from_date) {
            $roomCostQuery->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $roomCostQuery->whereDate('created_at', '<=', $request->to_date);
        }

        $roomCosts = $roomCostQuery->sum(
            DB::raw('(dewa + gas + wifi + water + electricity)')
        );

        // =========================
        // 4. SALARY EXPENSE
        // =========================
        $salaryQuery = DB::table('employee_payments');

        if ($fromDate) {
            $salaryQuery->whereDate(DB::raw('COALESCE(date, created_at)'), '>=', $fromDate);
        }

        if ($toDate) {
            $salaryQuery->whereDate(DB::raw('COALESCE(date, created_at)'), '<=', $toDate);
        }

        $salaryExpense = $salaryQuery->sum('paid_amount');
        // =========================
        // 4. COMMISSION COST
        // =========================
        $commissionCost = 0;

        $commissionBookings = UnitBooking::with('room')
            ->when($request->room_id, fn($q) => $q->where('room_id', $request->room_id))
            ->when($request->building_id, fn($q) => $q->where('building_id', $request->building_id))
            ->when($request->from_date && $request->to_date, function ($q) use ($request) {
                $q->whereDate('booking_date', '<=', $request->to_date)
                    ->whereDate('end_date', '>=', $request->from_date);
            })
            ->when($request->from_date && !$request->to_date, function ($q) use ($request) {
                $q->whereDate('end_date', '>=', $request->from_date);
            })
            ->when($request->to_date && !$request->from_date, function ($q) use ($request) {
                $q->whereDate('booking_date', '<=', $request->to_date);
            })
            ->get();


        foreach ($commissionBookings as $booking) {

            $contractDays = max(
                Carbon::parse($booking->booking_date)
                    ->diffInDays($booking->end_date) + 1,
                1
            );


            $dailyCommission = $booking->room->commission / $contractDays;
            if ($request->from_date && $request->to_date) {
                // Case: Both given
                $reportStart = Carbon::parse($request->from_date);
                $reportEnd   = Carbon::parse($request->to_date);
            } elseif ($request->from_date && !$request->to_date) {
                // Case: Only from_date given -> to_date = today
                $reportStart = Carbon::parse($request->from_date);
                $reportEnd   = Carbon::today();
            } elseif (!$request->from_date && $request->to_date) {
                // Case: Only to_date given -> from_date = 01-01-1970
                $reportStart = Carbon::parse('1970-01-01');
                $reportEnd   = Carbon::parse($request->to_date);
            } else {
                // Case: Nothing given -> total days = 0
                $reportStart = null;
                $reportEnd   = null;
            }

            if ($reportStart && $reportEnd) {
                $effectiveStart = Carbon::parse($booking->booking_date)->max($reportStart);
                $effectiveEnd   = Carbon::parse($booking->end_date)->min($reportEnd);

                $usedDays = $effectiveStart->diffInDays($effectiveEnd) + 1;
            } else {
                $usedDays = $contractDays;
            }

            $commissionCost += $dailyCommission * $usedDays;
        }
        // =========================
        // 5. OTHER EXPENSES
        // =========================
        $otherExpensesQuery = DB::table('expense_payments')
            ->join('expenses', 'expense_payments.expense_id', '=', 'expenses.id');

        if ($fromDate) {
            $otherExpensesQuery->whereDate('expense_payments.created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $otherExpensesQuery->whereDate('expense_payments.created_at', '<=', $toDate);
        }

        $otherExpenses = $otherExpensesQuery->sum('expenses.amount');
        $total_room_cost = $accruedCost;
        // =========================
        // FINAL CALCULATION
        // =========================
        $totalExpense = $salaryExpense + $otherExpenses + $roomCosts + $total_room_cost + $commissionCost;
        $profit       = $AccuredIncome - $totalExpense;

        return view('admin.reports.profit_loss', compact(
            'pageTitle',
            'AccuredIncome',
            'roomCosts',
            'salaryExpense',
            'otherExpenses',
            'totalExpense',
            'total_room_cost',
            'profit',
            'buildings',
            'rooms',
            'commissionCost'
        ))->with([
            'from_date' => $fromDate,
            'to_date'   => $toDate,
        ]);
    }
    public function profitLossPdf()
    {
        $pageTitle = 'Profit Loss Report PDF';

        // Same "Hotel-Only" logic: tenant_id and landlord_id must be null
        $income = \Illuminate\Support\Facades\DB::table('account_transactions')
            ->whereNull('tenant_id')
            ->whereNull('landlord_id')
            ->sum('credit');

        $expense = \Illuminate\Support\Facades\DB::table('account_transactions')
            ->whereNull('tenant_id')
            ->whereNull('landlord_id')
            ->sum('debit');

        $profit = $income - $expense;

        // Fetch Company Info for the professional PDF header
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        $pdf = \PDF::loadView('admin.reports.pdf.profit_loss', compact(
            'pageTitle',
            'income',
            'expense',
            'profit',
            'companyInfo'
        ));

        // Stream directly in the browser for review [cite: 1341]
        return $pdf->stream('profit-loss.pdf');
    }

    public function room_wise_profitLoss(Request $request)
    {
        $pageTitle = 'Room Wise Profit Loss';
        $buildings = Building::all();
        $rooms = Room::all();
        // =========================
        // 1. ACCRUED FLAT COST
        // =========================
        $accruedCost = 0;
        $fromDate = $request->from_date
            ? \Carbon\Carbon::parse($request->from_date)->format('Y-m-d')
            : null;

        $toDate = $request->to_date
            ? \Carbon\Carbon::parse($request->to_date)->format('Y-m-d')
            : null;
        $bookingQuery = UnitBooking::query();

        if ($request->room_id) {
            $bookingQuery->where('room_id', $request->room_id);
        }

        if ($request->building_id) {
            $bookingQuery->where('building_id', $request->building_id);
        }

        // --- Query fix: filter by the actual booking period, not created_at ---
        if (!empty($fromDate) && !empty($toDate)) {

            $bookingQuery->whereDate('booking_date', '<=', $toDate)
                ->whereDate('end_date', '>=', $fromDate);
        } elseif (!empty($fromDate)) {

            $bookingQuery->whereDate('end_date', '>=', $fromDate);
        } elseif (!empty($toDate)) {

            $bookingQuery->whereDate('booking_date', '<=', $toDate);
        }

        $bookings = $bookingQuery->get();

        foreach ($bookings as $booking) {

            $bookingStart = Carbon::parse($booking->booking_date);
            $bookingEnd   = Carbon::parse($booking->end_date);

            // Use normalized $fromDate/$toDate, fall back to booking's own range if missing
            $reportStart = $fromDate ? Carbon::parse($fromDate) : $bookingStart->copy();
            $reportEnd   = $toDate   ? Carbon::parse($toDate)   : $bookingEnd->copy();

            $effectiveStart = $bookingStart->greaterThan($reportStart)
                ? $bookingStart
                : $reportStart;

            $effectiveEnd = $bookingEnd->lessThan($reportEnd)
                ? $bookingEnd
                : $reportEnd;

            // Guard against no real overlap
            if ($effectiveStart->gt($effectiveEnd)) {
                continue;
            }

            $contractDays = max($bookingStart->diffInDays($bookingEnd) + 1, 1);
            $usedDays     = $effectiveStart->diffInDays($effectiveEnd) + 1;

            $dailyCost = $booking->total_amount / $contractDays;

            $accruedCost += ($dailyCost * $usedDays);
        }

        // dd($accruedCost);
        //dd($accruedCost);

        // =========================
        // 2. UTILITY COST
        // =========================
        $roomCostQuery = RoomCost::query();

        if ($request->room_id) {
            $roomCostQuery->where('room_id', $request->room_id);
        }

        if ($request->building_id) {
            $roomCostQuery->whereHas('room', function ($q) use ($request) {
                $q->where('building_id', $request->building_id);
            });
        }

        if ($request->from_date) {
            $roomCostQuery->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $roomCostQuery->whereDate('created_at', '<=', $request->to_date);
        }

        $utilityCost = $roomCostQuery->sum(
            DB::raw('(dewa + gas + wifi + water + electricity)')
        );

        // =========================
        // 3. INVESTMENT COST
        // =========================
        $investmentQuery = Investment::query();

        if ($request->room_id) {
            $investmentQuery->where('room_id', $request->room_id);
        }

        if ($request->building_id) {
            $investmentQuery->where('building_id', $request->building_id);
        }

        $investmentQuery->whereBetween(
            'investment_date',
            [$request->from_date, $request->to_date]
        );

        $investmentCost = $investmentQuery->sum('amount');

        // =========================
        // 4. COMMISSION COST
        // =========================
        $commissionCost = 0;

        $commissionBookings = UnitBooking::with('room')
            ->when($request->room_id, fn($q) => $q->where('room_id', $request->room_id))
            ->when($request->building_id, fn($q) => $q->where('building_id', $request->building_id))
            ->when($request->from_date && $request->to_date, function ($q) use ($request) {
                $q->whereDate('booking_date', '<=', $request->to_date)
                    ->whereDate('end_date', '>=', $request->from_date);
            })
            ->when($request->from_date && !$request->to_date, function ($q) use ($request) {
                $q->whereDate('end_date', '>=', $request->from_date);
            })
            ->when($request->to_date && !$request->from_date, function ($q) use ($request) {
                $q->whereDate('booking_date', '<=', $request->to_date);
            })
            ->get();

        foreach ($commissionBookings as $booking) {

            $contractDays = max(
                Carbon::parse($booking->booking_date)
                    ->diffInDays($booking->end_date) + 1,
                1
            );

            $dailyCommission = $booking->room->commission / $contractDays;

            $reportStart = Carbon::parse($request->from_date);
            $reportEnd   = Carbon::parse($request->to_date);

            $effectiveStart = Carbon::parse($booking->booking_date)->max($reportStart);
            $effectiveEnd   = Carbon::parse($booking->end_date)->min($reportEnd);

            $usedDays = $effectiveStart->diffInDays($effectiveEnd) + 1;

            $commissionCost += $dailyCommission * $usedDays;
        }

        // =========================
        // 5. INCOME (TENANT BOOKINGS)
        // =========================
        $accruedIncome = 0;

        $bookingQuery = Booking::query();

        if ($request->room_id) {
            $bookingQuery->where('room_id', $request->room_id);
        }

        if ($request->building_id) {
            $bookingQuery->where('building_id', $request->building_id);
        }

        $tenantBookings = $bookingQuery
            ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
                $q->whereDate('check_in', '<=', $toDate)
                    ->whereDate('check_out', '>=', $fromDate);
            })
            ->when($fromDate && !$toDate, function ($q) use ($fromDate) {
                $q->whereDate('check_out', '>=', $fromDate);
            })
            ->when($toDate && !$fromDate, function ($q) use ($toDate) {
                $q->whereDate('check_in', '<=', $toDate);
            })
            ->get();
        foreach ($tenantBookings as $booking) {

            $checkIn  = Carbon::parse($booking->check_in);
            $checkOut = Carbon::parse($booking->check_out);

            $contractDays = max($checkIn->diffInDays($checkOut) + 1, 1);

            $reportStart = $fromDate ? Carbon::parse($fromDate) : $checkIn->copy();
            $reportEnd   = $toDate   ? Carbon::parse($toDate)   : $checkOut->copy();

            $effectiveStart = $checkIn->max($reportStart);
            $effectiveEnd   = $checkOut->min($reportEnd);

            if ($effectiveStart->gt($effectiveEnd)) {
                continue;
            }

            $usedDays  = $effectiveStart->diffInDays($effectiveEnd) + 1;
            $dailyRent = $booking->booking_fare / $contractDays;

            $accruedIncome += ($dailyRent * $usedDays);
        }
        // =========================
        // FINAL CALCULATION
        // =========================
        $totalExpense =
            $accruedCost +
            $utilityCost +
            $investmentCost +
            $commissionCost;

        $profit = $accruedIncome - $totalExpense;

        // =========================
        // VIEW
        // =========================
        return view('admin.reports.room_profit_loss', [
            'AccuredIncome'   => $accruedIncome,
            'totalExpense'    => $totalExpense,
            'profit'          => $profit,
            'total_room_cost' => $accruedCost,
            'roomCosts'       => $utilityCost,
            'otherExpenses'   => $investmentCost,
            'salaryExpense'   => $commissionCost,
            'from_date'       => $request->from_date,
            'to_date'         => $request->to_date,
            'buildings'       => $buildings,
            'rooms'           => $rooms,
            'pageTitle'      => $pageTitle
        ]);
    }

    public function documents()
    {
        $pageTitle = 'All Documents';
        $documents = Document::orderBy('id', 'desc')
            ->paginate(getPaginate());
        return view('admin.hotel.documents', compact('pageTitle', 'documents'));
    }

    public function status($id)
    {
        $room = Document::findOrFail($id);
        $room->status = $room->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $room->save();

        $notify[] = ['success', 'Status updated successfully'];
        return back()->withNotify($notify);
    }

    public function addDocument(Request $request, $id = 0)
    {
        $validator = Validator::make($request->all(), [
            'title'   => 'required|string',
            'file'      => 'nullable'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Use a transaction to ensure data integrity
        return DB::transaction(function () use ($request, $id) {

            if ($id) {
                $document = Document::findOrFail($id);
                $message = 'Document updated successfully';
            } else {
                $document = new Document;
                $message = 'Document added successfully';
            }

            // Room Property Assignment
            $document->title  = $request->title;
            // Helper for multiple image uploads
            $path = public_path('uploads/documents');
            if ($request->hasFile('file')) {
                // Delete old file if updating
                if ($id && $document->file && file_exists($path . '/' . $document->file)) {
                    unlink($path . '/' . $document->file);
                }
                $img = $request->file('file');
                $name = time() . '_' . $document->file . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
                $img->move($path, $name);
                $document->file = $name;
            }
            // dd($document);
            $document->save();

            $notify[] = ['success', $message];
            return back()->withNotify($notify);
        });
    }

    public function cashBank(Request $request)
    {
        $pageTitle = 'Cash & Bank Report';

        $banks = Bank::where('status', 1)->get();

        $query = AccountTransaction::query()
            ->leftJoin('banks', 'account_transactions.account_id', '=', 'banks.id')
            // ->where('account_transactions.status', 1)

            ->whereNull('account_transactions.tenant_id')
            ->whereNull('account_transactions.employee_id')
            ->whereNull('account_transactions.landlord_id')
            ->whereNull('account_transactions.agent_id');

        /*
      |--------------------------------------------------------------------------
      | Account Filter
      |--------------------------------------------------------------------------
      */

        if ($request->type == 'cash') {

            $query->where('account_transactions.account_id', NULL);
        } elseif ($request->type == 'bank') {
            if ($request->filled('bank_id')) {
                $query->where('account_transactions.account_id', $request->bank_id);
            } else {
                $query->whereNotNull('account_id')
                    ->where('account_id', '!=', 0);
            }
        }

        /*
      |--------------------------------------------------------------------------
      | Opening Balance Query
      |--------------------------------------------------------------------------
      */

        $openingQuery = clone $query;
        $start_date = $request->start_date ?? date('Y-m-d');
        $openingQuery->whereDate(
            'account_transactions.transaction_date',
            '<',
            $start_date
        );
        // ->where('account_transactions.status', 1);
        // dd($openingQuery->get());

        $openingDebit = $openingQuery->sum('account_transactions.debit');
        $openingCredit = $openingQuery->sum('account_transactions.credit');

        $openingBalance = $openingDebit - $openingCredit;

        /*
      |--------------------------------------------------------------------------
      | Date Filter
        |--------------------------------------------------------------------------
      */

        if ($request->filled('start_date')) {

            $query->whereDate(
                'account_transactions.transaction_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {

            $query->whereDate(
                'account_transactions.transaction_date',
                '<=',
                $request->end_date
            );
        }

        /*
      |--------------------------------------------------------------------------
      | Transactions
      |--------------------------------------------------------------------------
      */

        $transactions = $query
            ->select([
                'account_transactions.*',
                'banks.name as bank_name'
            ])
            ->orderBy('account_transactions.transaction_date')
            ->get();

        return view(
            'admin.reports.cash_bank',
            compact(
                'pageTitle',
                'transactions',
                'banks',
                'openingBalance'
            )
        );
    }
    public function cashBankPdf(Request $request)
    {
        $pageTitle = 'Cash & Bank Report';

        // Company Information
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;





        /*
    |--------------------------------------------------------------------------
    | Base Query
    |--------------------------------------------------------------------------
    */
        $query = AccountTransaction::query()
            ->leftJoin('banks', 'account_transactions.account_id', '=', 'banks.id')
            // ->where('account_transactions.status', 1)

            ->whereNull('account_transactions.tenant_id')
            ->whereNull('account_transactions.employee_id')
            ->whereNull('account_transactions.landlord_id')
            ->whereNull('account_transactions.agent_id');

        /*
    |--------------------------------------------------------------------------
    | Account Filter
    |--------------------------------------------------------------------------
    */

        if ($request->type == 'cash') {

            $query->whereNull('account_transactions.account_id');
        } elseif ($request->type == 'bank') {

            if ($request->filled('bank_id')) {

                $query->where('account_transactions.account_id', $request->bank_id);
            } else {

                $query->whereNotNull('account_transactions.account_id')
                    ->where('account_transactions.account_id', '!=', 0);
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Opening Balance
    |--------------------------------------------------------------------------
    */

        $openingQuery = clone $query;

        $startDate = $request->start_date ?? date('Y-m-d');

        $openingQuery->whereDate(
            'account_transactions.transaction_date',
            '<',
            $startDate
        );

        $openingDebit = $openingQuery->sum('account_transactions.debit');
        $openingCredit = $openingQuery->sum('account_transactions.credit');

        $openingBalance = $openingDebit - $openingCredit;

        /*
    |--------------------------------------------------------------------------
    | Date Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('start_date')) {

            $query->whereDate(
                'account_transactions.transaction_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {

            $query->whereDate(
                'account_transactions.transaction_date',
                '<=',
                $request->end_date
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Transactions
    |--------------------------------------------------------------------------
    */

        $transactions = $query
            ->select([
                'account_transactions.*',
                'banks.name as bank_name',
                DB::raw("
                CASE
                    WHEN account_transactions.account_id IS NULL
                    THEN 'CASH'
                    ELSE 'BANK'
                END as settlement_type
            ")
            ])
            ->orderBy('account_transactions.transaction_date', 'asc')
            ->get();

        $totalDebit = $transactions->sum('debit');
        $totalCredit = $transactions->sum('credit');

        $pdf = PDF::loadView(
            'admin.reports.pdf.cash_bank',
            [
                'pageTitle'      => $pageTitle,
                'companyInfo'    => $companyInfo,
                'transactions'   => $transactions,
                'openingBalance' => $openingBalance,
                'totalDebit'     => $totalDebit,
                'totalCredit'    => $totalCredit,
                'request'        => $request,
            ]
        );

        return $pdf->stream(
            'cash-bank-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }
    public function tenantLedger(Request $request)
    {
        $pageTitle = "Tenant Ledger Report";

        $tenants = Tenant::orderBy('tenant_name')->get();

        $ledger = AccountTransaction::with('tenant')
            ->whereNotNull('tenant_id')
            ->when($request->tenant_id, function ($q) use ($request) {
                $q->where('tenant_id', $request->tenant_id);
            })
            ->orderBy('created_at', 'asc')
            ->get();
        // dd($ledger);

        return view('admin.reports.tenant_ledger', compact(
            'pageTitle',
            'ledger',
            'tenants'
        ));
    }
    public function tenantLedgerPdf(Request $request)
    {
        $pageTitle = 'Tenant Ledger Report';

        // Fetch the ledger data
        $ledger = \App\Models\AccountTransaction::with('tenant')
            ->whereNotNull('tenant_id')
            ->when($request->tenant_id, function ($q) use ($request) {
                $q->where('tenant_id', $request->tenant_id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // 1. Fetch Company Info for the PDF Header
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        // 2. Identify the Tenant (For the PDF Header)
        $tenant = null;
        if ($request->has('tenant_id') && $request->tenant_id) {
            $tenant = \App\Models\Tenant::find($request->tenant_id);
        }

        // 3. Load the PDF
        $pdf = \PDF::loadView(
            'admin.reports.pdf.tenant_ledger',
            compact('pageTitle', 'ledger', 'companyInfo', 'tenant')
        )->setPaper('a4', 'portrait');

        return $pdf->stream('tenant-ledger.pdf');
    }
    public function tenantDue(Request $request)
    {
        $pageTitle  = 'Tenant Due Report';
        $dueExpression = Booking::DUE_EXPRESSION;

        $data = Tenant::query()
            ->join('bookings', 'tenants.id', '=', 'bookings.tenant_id')
            ->whereRaw($dueExpression . ' > 0')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('tenants.tenant_name', 'like', "%{$search}%")
                        ->orWhere('tenants.phone', 'like', "%{$search}%")
                        ->orWhere('tenants.email', 'like', "%{$search}%");
                });
            })
            ->select(
                'tenants.id',
                'tenants.tenant_name',
                'tenants.phone',
                'tenants.email'
            )
            ->selectRaw('COUNT(bookings.id) as due_bookings')
            ->selectRaw('SUM(COALESCE(bookings.booking_fare, 0)) as booking_fare')
            ->selectRaw('SUM(COALESCE(bookings.security_deposit, 0)) as security_deposit')
            ->selectRaw('SUM(COALESCE(bookings.paid_amount, 0)) as paid_amount')
            ->selectRaw('SUM(' . $dueExpression . ') as due_amount')
            ->groupBy('tenants.id', 'tenants.tenant_name', 'tenants.phone', 'tenants.email')
            ->orderByDesc('due_amount')
            ->paginate(getPaginate())
            ->withQueryString();

        $totalDue = Booking::withDue()
            ->selectRaw('SUM(' . $dueExpression . ') as total_due')
            ->first()
            ->total_due ?? 0;

        return view('admin.reports.tenant_due', compact('pageTitle', 'data', 'totalDue'));
    }

    public function tenantDueDetails(Tenant $tenant)
    {
        $pageTitle = 'Due Bookings - ' . $tenant->tenant_name;

        $bookings = Booking::withDue()
            ->where('tenant_id', $tenant->id)
            ->with(['building:id,name', 'room:id,flat_name,room_number', 'partition:id,partition_name'])
            ->selectRaw('bookings.*, ' . Booking::DUE_EXPRESSION . ' as due_amount')
            ->orderByDesc('id')
            ->paginate(getPaginate());

        $totalDue = Booking::withDue()
            ->where('tenant_id', $tenant->id)
            ->selectRaw('SUM(' . Booking::DUE_EXPRESSION . ') as total_due')
            ->first()
            ->total_due ?? 0;

        return view('admin.reports.tenant_due_details', compact('pageTitle', 'tenant', 'bookings', 'totalDue'));
    }
    public function tenantDuePdf()
    {
        $pageTitle  = 'Tenant Due Report';
        $dueExpression = Booking::DUE_EXPRESSION;

        $data = Tenant::query()
            ->join('bookings', 'tenants.id', '=', 'bookings.tenant_id')
            ->whereRaw($dueExpression . ' > 0')
            ->select('tenants.id', 'tenants.tenant_name', 'tenants.phone')
            ->selectRaw('COUNT(bookings.id) as due_bookings')
            ->selectRaw('SUM(COALESCE(bookings.booking_fare, 0)) as booking_fare')
            ->selectRaw('SUM(COALESCE(bookings.security_deposit, 0)) as security_deposit')
            ->selectRaw('SUM(COALESCE(bookings.paid_amount, 0)) as paid_amount')
            ->selectRaw('SUM(' . $dueExpression . ') as due_amount')
            ->groupBy('tenants.id', 'tenants.tenant_name', 'tenants.phone')
            ->orderByDesc('due_amount')
            ->get();

        $contactData = DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        $pdf = \PDF::loadView(
            'admin.reports.pdf.tenant_due',
            compact('pageTitle', 'data', 'companyInfo')
        )->setPaper('a4', 'landscape');

        return $pdf->download('tenant-due.pdf');
    }
    public function ownerLedger(Request $request)
    {
        $pageTitle  = 'Owner Ledger Report';
        $owners = Owner::active()->get();

        $ledger = AccountTransaction::whereNotNull('landlord_id')
            ->when($request->has('owner_ids') && is_array($request->owner_ids), function ($q) use ($request) {
                return $q->whereIn('landlord_id', $request->owner_ids);
            })
            ->orderBy('created_at')
            ->get();

        return view('admin.reports.owner_ledger', compact('pageTitle', 'ledger', 'owners'));
    }

    public function ownerLedgerPdf(Request $request)
    {
        $pageTitle  = 'Owner Ledger Report PDF';

        // 1. Capture the single ID from the GET request URL (?owner_id=5)
        $ownerId = $request->query('owner_id');

        // 2. Filter the ledger using that specific ID
        $ledger = AccountTransaction::whereNotNull('landlord_id')
            ->when($ownerId, function ($q) use ($ownerId) {
                // This triggers if ownerId has a value
                return $q->where('landlord_id', $ownerId);
            })
            ->orderBy('created_at')
            ->get();

        // 3. Fetch Company Info
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        // 4. Identify the Owner (For the PDF Header)
        // If the ownerId exists in the URL, fetch their specific details
        $owner = null;
        if ($ownerId) {
            $owner = \App\Models\Owner::find($ownerId);
        }

        // 5. Load and Stream the PDF
        $pdf = \PDF::loadView('admin.reports.pdf.owner_ledger', compact(
            'pageTitle',
            'ledger',
            'companyInfo',
            'owner'
        ));

        return $pdf->stream('owner-ledger.pdf');
    }
    public function ownerDue()
    {
        $pageTitle  = 'Owner Due Report';
        $data = AccountTransaction::selectRaw("
        landlord_id,
        SUM(debit) as paid_to_owner,
        SUM(credit) as income
      ")
            ->whereNotNull('landlord_id')
            ->groupBy('landlord_id')
            ->get();

        return view('admin.reports.owner_due', compact('pageTitle', 'data'));
    }
    public function ownerDuePdf()
    {
        $pageTitle  = 'Owner Due Report PDF';
        $data = AccountTransaction::selectRaw("
        landlord_id,
        SUM(debit) as paid,
        SUM(credit) as income
    ")
            ->whereNotNull('landlord_id')
            ->groupBy('landlord_id')
            ->get();

        $pdf = \PDF::loadView('admin.reports.pdf.owner_due', compact('pageTitle', 'data'));

        return $pdf->download('owner-due.pdf');
    }
    public function bookingProfit()
    {
        $pageTitle  = 'Profit Report';

        $data = AccountTransaction::selectRaw("
            booking_id,
            SUM(credit) as income,
            SUM(debit) as expense,
            (SUM(credit) - SUM(debit)) as profit
        ")
            ->whereNotNull('booking_id')
            ->whereNull('landlord_id')
            ->groupBy('booking_id')
            // ->havingRaw('SUM(credit) > SUM(debit)') // Only show if earning > purchase
            ->get();

        return view('admin.reports.booking_profit', compact('pageTitle', 'data'));
    }
    public function bookingProfitPdf()
    {
        $pageTitle  = 'Profit Report PDF';
        $data = AccountTransaction::selectRaw("
        booking_id,
        SUM(credit) as income,
        SUM(debit) as expense
    ")
            ->whereNotNull('booking_id')
            ->whereNull('landlord_id')
            ->groupBy('booking_id')
            ->get();

        $pdf = \PDF::loadView('admin.reports.pdf.booking_profit', compact('pageTitle', 'data'));

        return $pdf->download('booking-profit.pdf');
    }
}
