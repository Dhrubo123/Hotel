<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Cheque;
use App\Models\Extend;
use App\Models\Partition;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Models\RentPayment;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Models\UnitBooking;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Str;


class BookingController extends Controller
{
    public function todaysBooked()
    {
        $isAvailableOnly = request()->type == 'not_booked';

        $pageTitle = $isAvailableOnly
            ? 'Available Rooms to Book Today'
            : 'Todays Booked Rooms';

        // 1️⃣ Today's booked rooms
        $bookedRooms = BookedRoom::active()
            ->where('booked_for', now()->toDateString())
            ->pluck('room_id')
            ->toArray();

        // 2️⃣ Booked room details (ONLY if not available view)
        $rooms = [];

        if (!$isAvailableOnly) {
            $rooms = BookedRoom::active()
                ->with([
                    'room:id,room_number,room_type_id,flat_name',
                    'room.roomType:id,name',
                    'booking:id,tenant_id,booking_number',
                    'booking.tenant:id,tenant_name',
                    'usedPremiumService.premiumService:id,name'
                ])
                ->where('booked_for', now()->toDateString())
                ->get();
        }

        // 3️⃣ Empty rooms (AVAILABLE ROOMS)
        $emptyRooms = Room::active()
            ->with([
                'building:id,name',
                'partitions:id,room_id,partition_name,rent_rate'
            ])
            ->select('id', 'room_number', 'room_type_id', 'flat_name', 'building_id', 'rent_rate')
            ->whereNotIn('id', $bookedRooms)
            ->get();

        // 4️⃣ Available partitions (ONLY from available rooms)
        $emptyPartitions = Partition::where('status', 1)
            ->whereHas('room', function ($q) use ($bookedRooms) {
                $q->whereNotIn('id', $bookedRooms);
            })
            ->with([
                'room:id,flat_name,building_id',
                'room.building:id,name'
            ])
            ->get();

        return view('admin.booking.todays_booked', compact(
            'pageTitle',
            'rooms',
            'emptyRooms',
            'emptyPartitions'
        ));
    }

    public function activeBookings()
    {
        $pageTitle = 'Active Bookings';
        $banks = Bank::active()->orderBy('name')->get();
        $bookings = $this->bookingData('active');
        return view('admin.booking.list', compact('pageTitle', 'banks', 'bookings'));
    }

    public function checkedOutBookingList()
    {
        $banks = Bank::active()->orderBy('name')->get();
        $pageTitle = 'Checked Out Bookings';
        $bookings = $this->bookingData('checkedOut');
        return view('admin.booking.list', compact('pageTitle', 'banks', 'bookings'));
    }

    public function delayedCheckout()
    {
        $pageTitle = 'Delayed Checkout Bookings';
        $banks = Bank::active()->orderBy('name')->get();
        $bookings = $this->bookingData('delayedCheckOut');
        return view('admin.booking.list', compact('pageTitle', 'banks', 'bookings'));
    }

    public function canceledBookingList()
    {
        $pageTitle = 'Canceled Bookings';
        $banks = Bank::active()->orderBy('name')->get();
        $bookings = $this->bookingData('canceled');

        return view('admin.booking.list', compact('pageTitle', 'banks', 'bookings'));
    }

    public function allBookingList(Request $request)
    {
        $pageTitle = 'All Bookings';
        $banks = Bank::active()->orderBy('name')->get();

        $search = $request->get('search');

        $bookingsQuery = Booking::with(['tenant', 'bookedRooms']);

        if (!empty($search)) {
            $bookingsQuery->where(function ($q) use ($search) {
                $q->where('tenant_id', $search);
            });
        }

        $bookings = $bookingsQuery
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.booking.list', compact('banks', 'pageTitle', 'bookings', 'search'));
    }

    public function todayCheckInBooking()
    {
        $pageTitle = 'Today\'s Check In';
        $banks = Bank::active()->orderBy('name')->get();
        $bookings = $this->bookingData('todayCheckIn');
        return view('admin.booking.list', compact('pageTitle', 'bookings', 'banks'));
    }

    public function todayCheckoutBooking()
    {
        $pageTitle = 'Checkout';
        $bookings = $this->bookingData('todayCheckout');
        $banks = Bank::active()->orderBy('name')->get();
        return view('admin.booking.list', compact('pageTitle', 'banks', 'bookings'));
    }

    public function refundableBooking()
    {
        $pageTitle = 'Refundable Booking';
        $banks = Bank::active()->orderBy('name')->get();
        $bookings = $this->bookingData('refundable');
        return view('admin.booking.list', compact('pageTitle', 'banks', 'bookings'));
    }

    public function pendingCheckIn()
    {

        $pageTitle         = 'Pending Check-Ins';
        $bookings   = Booking::active()->keyNotGiven()->whereDate('check_in', '<=', now())->with('user')->withCount('activeBookedRooms as total_room')->get();
        $emptyMessage = 'No pending check-in found';
        $alertText = 'The check-in periods for these bookings have passed, but the guests have not arrived yet.';

        return view('admin.booking.pending_checkin_checkout', compact('pageTitle', 'bookings', 'emptyMessage', 'alertText'));
    }

    public function delayedCheckouts()
    {
        $pageTitle    = 'Delayed Checkouts';
        $bookings     = Booking::delayedCheckout()->get();
        $emptyMessage = 'No delayed checkout found';
        $alertText = 'The checkout periods for these bookings have passed, but the guests have not checked out yet.';
        return view('admin.booking.pending_checkin_checkout', compact('pageTitle', 'bookings', 'emptyMessage', 'alertText'));
    }

    public function upcomingCheckIn()
    {

        $pageTitle         = 'Upcoming Check In Bookings';
        $bookings          = Booking::active()->whereDate('check_in', '>', now())->whereDate('check_in', '<=', now()->addDays(gs('upcoming_checkin_days')))->with('user')->withCount('activeBookedRooms as total_room')->orderBy('check_in')->get()->groupBy('check_in');
        $emptyMessage = 'No upcoming check-in found';

        return view('admin.booking.upcoming_checkin_checkout', compact('pageTitle', 'bookings', 'emptyMessage'));
    }

    public function upcomingCheckout()
    {
        $pageTitle       = 'Upcoming Checkout Bookings';
        $bookings        = Booking::active()->whereRaw('DATE(COALESCE(final_check_out, check_out)) > ?', [now()->toDateString()])->whereRaw('DATE(COALESCE(final_check_out, check_out)) <= ?', [now()->addDays(gs('upcoming_checkout_days'))->toDateString()])->with('user')->withCount('activeBookedRooms as total_room')->orderByRaw('COALESCE(final_check_out, check_out)')->get()->groupBy(fn ($booking) => $booking->final_check_out ?: $booking->check_out);
        $emptyMessage    = 'No upcoming checkout found';

        return view('admin.booking.upcoming_checkin_checkout', compact('pageTitle', 'bookings', 'emptyMessage'));
    }

    public function bookingDetails($id)
    {
        $booking = Booking::with([
            'bookedRooms',

            // ACTIVE BOOKED ROOMS
            'activeBookedRooms:id,booking_id,room_id,partition_id,booked_for,fare,status',
            'activeBookedRooms.room:id,room_number,flat_name,building_id',
            'activeBookedRooms.room.building:id,name',
            'activeBookedRooms.partition:id,partition_name',

            // BOOKED ROOMS
            'bookedRooms:id,booking_id,room_id,partition_id,booked_for,fare,status',
            'bookedRooms.room:id,room_number,flat_name,building_id',
            'bookedRooms.room.building:id,name',
            'bookedRooms.partition:id,partition_name',

            'bookedRooms.room.roomType:id,name',

            // SERVICES
            'usedPremiumService.room',
            'usedPremiumService.premiumService',

            // ADMIN
            'createdBy:id,first_name,last_name',

            // PAYMENTS
            'payments'
        ])->findOrFail($id);
        $extensions = Extend::where('booking_id', $id)
            ->orderBy('id', 'asc')->get();
        //dd($extensions);
        $payments = RentPayment::where('booking_id', $id)->get();

        $pageTitle = 'Booking Details';
        $total_days = count($booking->bookedRooms->groupBy('booked_for'));
        // dd($booking);
        return view('admin.booking.details', compact('payments', 'extensions', 'pageTitle', 'booking', 'total_days'));
    }

    public function bookedRooms($id)
    {
        $booking = Booking::findOrFail($id);
        $pageTitle = 'Booked Rooms';
        $bookedRooms = BookedRoom::where('booking_id', $id)->with('booking.user', 'room.roomType')->orderBy('booked_for')->get()->groupBy('booked_for');
        return view('admin.booking.booked_rooms', compact('pageTitle', 'bookedRooms', 'booking'));
    }

    // protected function bookingData($scope)
    // {
    //     dd($scope);
    //     $query = Booking::query();
    //     $request = request();

    //     // 1. Handle Scope Logic with Date Overrides
    //     if ($scope != "ALL") {
    //         // 1. Detect if the user is performing a manual date search
    //         $isManualDateSearch = $request->check_in || $request->check_out;

    //         // 2. Detect if we are on a "Today" specific page
    //         // Using 'stripos' makes it safer in case of case-sensitivity (e.g., TodaysCheckout)
    //         $isTodayScope = stripos($scope, 'todays') !== false;

    //         if ($isTodayScope && $isManualDateSearch) {
    //             // IMPORTANT: We skip the scope because it contains a hard-coded TODAY date.
    //             // Instead, we only apply the 'status' (usually 1 for active bookings).
    //             // This allows your manual check_out filter below to take over.
    //             $query->where('status', 1);
    //         } else {
    //             // If not searching a specific date, apply the scope as normal
    //             $query->$scope();
    //         }
    //     }
    //     // dd($query->get());
    //     // 2. Search Logic
    //     $query->when($request->search, function ($q, $search) {
    //         $q->where(function ($subQuery) use ($search) {
    //             $subQuery->where('booking_number', 'like', "%$search%")
    //                 ->orWhereHas('tenant', function ($tenant) use ($search) {
    //                     $tenant->where('tenant_name', 'like', "%$search%")
    //                         ->orWhere('email', 'like', "%$search%");
    //                 });
    //         });
    //     });

    //     // 3. Manual Date Filters
    //     $query->when($request->check_in, function ($q, $checkIn) {
    //         $q->whereDate('check_in', $checkIn);
    //     });

    //     $query->when($request->check_out, function ($q, $checkOut) {
    //         $q->whereDate('check_out', $checkOut);
    //     });


    //     // 4. Final Query Execution
    //     return $query->with([
    //         'bookedRooms.room',
    //         'tenant',
    //         'activeBookedRooms',
    //         'activeBookedRooms.room:id,flat_name'
    //     ])
    //         ->withSum('usedPremiumService', 'total_amount')
    //         ->orderBy('check_out', 'asc')
    //         ->paginate(getPaginate());
    // }
    protected function bookingData($scope)
    {
        $query = Booking::query();
        $request = request();
        $from_date = $request->get('check_in');
        $to_date = $request->get('check_out');
        //   dd($scope);
        $today = now()->format('Y-m-d');

        // 1. Core Scope Logic
        if ($scope != "ALL") {
            switch ($scope) {
                case 'refundable':
                    // Fetch data where refund column is greater than 0
                    $query->where('refunded_amount', '>', 0);
                    break;

                case 'todayCheckout':
                    // Fetch only those where checkout falls within the given date range
                    $from_date = $request->get('check_in') ?? null;
                    $to_date   = $request->get('check_out') ?? null;
                    //dd($from_date);
                    if (!empty($from_date) && !empty($to_date)) {
                        $query->whereRaw('DATE(COALESCE(final_check_out, check_out)) >= ?', [$from_date])
                            ->whereRaw('DATE(COALESCE(final_check_out, check_out)) <= ?', [$to_date]);
                    } elseif (!empty($from_date)) {
                        $query->whereRaw('DATE(COALESCE(final_check_out, check_out)) >= ?', [$from_date]);
                    } elseif (!empty($to_date)) {
                        $query->whereRaw('DATE(COALESCE(final_check_out, check_out)) <= ?', [$to_date]);
                    } else {
                        // Fallback to today if neither date is provided
                        $query->whereRaw('DATE(COALESCE(final_check_out, check_out)) = ?', [$today]);
                    }
                    break;

                case 'active':
                    // Active means check_out has not passed today yet
                    // Usually status is also 1 (Checked In) for active bookings
                    $query->whereRaw('DATE(COALESCE(final_check_out, check_out)) >= ?', [$today])
                        ->where('status', 1);
                    break;

                case 'canceled':
                    // Fetch bookings with status 3
                    $query->where('status', 3);
                    break;

                default:
                    // Fallback for any other specific scopes you might have
                    // such as todaysCheckIn, etc.
                    if (method_exists(Booking::class, 'scope' . ucfirst($scope))) {
                        $query->$scope();
                    }
                    break;
            }
        }

        // 4. Final Query Execution with Eager Loading
        return $query->with([
            'bookedRooms.room',
            'tenant',
            'activeBookedRooms',
            'activeBookedRooms.room:id,flat_name' // Updated to flat_name per your request
        ])
            ->withSum('usedPremiumService', 'total_amount')
            ->orderByRaw('COALESCE(final_check_out, check_out) asc')
            ->paginate(getPaginate());
    }
    public function bookingReports()
    {
        $pageTitle = 'Booking Reports Center';

        // Optional: If you want to show real-time counts on the buttons
        $widget['all'] = \App\Models\BookedRoom::count();
        $widget['active'] = \App\Models\BookedRoom::where('status', 1)->count(); // Adjust based on your status logic
        $widget['today_booked'] = \App\Models\BookedRoom::whereDate('created_at', now())->count();

        return view('admin.booking.reports', compact('pageTitle', 'widget'));
    }

    public function submitCheckout(Request $request)
    {
        // dd($request);
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'date'       => 'required|date'
        ]);
        $booking = Booking::with(['building', 'room', 'partition'])->findOrFail($request->booking_id);
        $extensions = Extend::where('booking_id', $request->booking_id)
            ->orderBy('id', 'desc')->get();
        // Redirect to the summary page with the selected date
        //dd($extensions);
        $banks = Bank::active()
            ->orderBy('name')
            ->get();
        $prevReceivable = $booking->booking_fare - $booking->paid_amount;
        $securityDeposit = $booking->security_deposit;
        return view('admin.booking.checkout_booking', [
            'id'   => $request->booking_id,
            'date' => $request->date,
            'booking' => $booking,
            'extensions' => $extensions,
            'banks' => $banks,
            'prevReceivable' => $prevReceivable,
            'securityDeposit' => $securityDeposit,
            'pageTitle' => 'Booking CheckOut Details'
        ]);
    }

    public function finalizeCheckout(Request $request)
    {
        // dd($request);
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'checkout_date' => 'required|date'
        ]);
        $booking = Booking::findOrFail($request->booking_id);
        // Update status to 'Checked Out'
        $booking->status = 9;
        $booking->booking_fare += $request->other_charges;
        $booking->extra_charge += $request->other_charges;
        $booking->refunded_amount = $request->paid_amount > $request->net_total ? $request->paid_amount - $request->net_total : 0;
        $booking->discount = $request->discount ? $request->discount : 0;
        $booking->paid_amount += $request->paid_amount;
        $booking->check_out = $request->checkout_date;
        $booking->save();

        $booking_id = $request->booking_id;

        if ($request->paid_amount > 0 && ($request->paid_amount > $request->net_total)) {
            $booking = Booking::findOrFail($booking_id);

            \DB::transaction(function () use ($request, $booking) {
                $booking_id = $booking->id;

                // 1. Create Rent Payment Log Record
                $payment = new RentPayment();
                $payment->booking_id     = $booking_id;
                $payment->amount         = $request->net_total;
                $payment->payment_month  = \Carbon\Carbon::now()->format('F');
                $payment->payment_date   = now();
                $payment->payment_method = $request->method;
                $payment->account_id     = $request->method == 'Cash' ? NULL : $request->bank_account;
                $payment->cheque_number  = $request->cheque_number;
                $payment->transaction_id = $request->method == 'Cash' ? NULL : 'TRX' . strtoupper(Str::random(10));
                $payment->status         = $request->method == 'Cash' ? 1 : 0;
                $payment->save();

                // 2. Create Audit Log
                $log = new PaymentLog();
                $log->booking_id     = $booking_id;
                $log->amount         = $request->net_total;
                $log->type           = 'RECEIVED';
                $log->payment_method = $request->method;
                $log->account_id     = $request->bank_account ?? NULL;
                $log->tenant_id      = $booking->tenant_id ?? NULL;
                $log->cheque_number  = $request->cheque_number ?? NULL;
                $log->admin_id       = auth()->guard('admin')->id();
                $log->save();

                if ($request->other_charges > 0) {
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = $booking->tenant_id;
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = $request->other_charges;
                    $acc->credit        =  0; // Credits reduce an asset receivable balance
                    $acc->head_type     = 'A'; // Asset adjustment row
                    $acc->note          = 'Amount ' . $request->paid_amount . ' Credited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
                    $acc->save();

                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id ?? NULL;
                    $acc->tenant_id     = NULL; // Kept NULL so it doesn't inflate personal statements
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = 0;
                    $acc->credit        = $request->other_charges;
                    $acc->head_type     = 'I'; // 🔥 FIXED: 'I' for Income/Revenue
                    $acc->note          = 'Other Chaarges of ' . $request->other_charges . ' for Booking ID ' . $booking_id;
                    $acc->save();
                }

                // 3. Route Non-Cash Payment into Cheque Modules (Awaiting clearance form)
                if ($request->method != 'Cash') {
                    $cheque = Cheque::create([
                        'booking_id'       => $booking_id,
                        'cheque_number'    => $request->cheque_number ?? null,
                        'amount'           => $request->paid_amount - $request->net_total,
                        'bank_id'          => $request->bank_account,
                        'given_date'       => $request->given_date ?? \Carbon\Carbon::now(),
                        'date'             => \Carbon\Carbon::now(),
                        'type'             => 'tenant',
                        'tenant_id'        => $booking->tenant_id ?? null,
                        'landlord_id'      => null,
                        'status'           => 'pending',
                        'transaction_type' => 'cheque',
                    ]);

                    Cheque::create([
                        'cheque_id' => $cheque->id,
                        'date'      => \Carbon\Carbon::now(),
                        'status'    => 'pending'
                    ]);
                }

                // 4. Route Cash Payments Immediately into Ledger Ecosystem
                if ($request->method == 'Cash') {
                    $tenant_details = Tenant::find($booking->tenant_id);

                    // Credit Tenant (Reduces what the tenant owes the hotel)
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = NULL;
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = 0;
                    $acc->credit        = $request->paid_amount - $request->net_total;; // Credits reduce an asset receivable balance
                    $acc->head_type     = 'A'; // Asset adjustment row
                    $acc->note          = 'Amount ' . $request->paid_amount . ' Credited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
                    $acc->save();

                    // Debit Cash Account (Increases your Cash on Hand Report!)
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;

                    // 🔥 CRUCIAL FIXED: You must provide a valid integer indicator for Cash (e.g., 1) 
                    // so this appears inside your Cash Statement reports.
                    $acc->account_id    = 1;

                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = $booking->tenant_id ?? null;
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->given_date    = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->clearing_date = NULL;
                    $acc->debit         = $request->paid_amount - $request->net_total;; // Assets increase with Debits
                    $acc->credit        = 0;
                    $acc->head_type     = 'A'; // Cash on hand is an Asset account
                    $acc->note          = 'Cash Collection of ' . $request->paid_amount . ' added to vault for Booking ' . $booking->booking_number;
                    $acc->save();
                }
            });
        } else {
            $booking = Booking::findOrFail($booking_id);

            \DB::transaction(function () use ($request, $booking) {
                $booking_id = $booking->id;

                // 1. Create Rent Payment Log Record
                $payment = new RentPayment();
                $payment->booking_id     = $booking_id;
                $payment->amount         = $request->paid_amount;
                $payment->payment_month  = \Carbon\Carbon::now()->format('F');
                $payment->payment_date   = now();
                $payment->payment_method = $request->method;
                $payment->account_id     = $request->method == 'Cash' ? NULL : $request->bank_account;
                $payment->cheque_number  = $request->cheque_number;
                $payment->transaction_id = $request->method == 'Cash' ? NULL : 'TRX' . strtoupper(Str::random(10));
                $payment->status         = $request->method == 'Cash' ? 1 : 0;
                $payment->save();

                // 2. Create Audit Log
                $log = new PaymentLog();
                $log->booking_id     = $booking_id;
                $log->amount         = $request->paid_amount;
                $log->type           = 'RECEIVED';
                $log->payment_method = $request->method;
                $log->account_id     = $request->bank_account ?? NULL;
                $log->tenant_id      = $booking->tenant_id ?? NULL;
                $log->cheque_number  = $request->cheque_number ?? NULL;
                $log->admin_id       = auth()->guard('admin')->id();
                $log->save();

                if ($request->other_charges > 0) {
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = $booking->tenant_id;
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = $request->other_charges;
                    $acc->credit        =  0; // Credits reduce an asset receivable balance
                    $acc->head_type     = 'A'; // Asset adjustment row
                    $acc->note          = 'Amount ' . $request->paid_amount . ' Credited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
                    $acc->save();

                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id ?? NULL;
                    $acc->tenant_id     = NULL; // Kept NULL so it doesn't inflate personal statements
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->given_date    = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->clearing_date = NULL;
                    $acc->debit         = 0;
                    $acc->credit        = $request->other_charges;
                    $acc->head_type     = 'I'; // 🔥 FIXED: 'I' for Income/Revenue
                    $acc->note          = 'Other Chaarges of ' . $request->other_charges . ' for Booking ID ' . $booking_id;
                    $acc->save();
                }

                // 3. Route Non-Cash Payment into Cheque Modules (Awaiting clearance form)
                if ($request->method != 'Cash') {
                    $cheque = Cheque::create([
                        'booking_id'       => $booking_id,
                        'cheque_number'    => $request->cheque_number ?? null,
                        'amount'           => $request->paid_amount,
                        'bank_id'          => $request->bank_account,
                        'given_date'       => $request->given_date ?? \Carbon\Carbon::now(),
                        'date'             => \Carbon\Carbon::now(),
                        'type'             => 'tenant',
                        'tenant_id'        => $booking->tenant_id ?? null,
                        'landlord_id'      => null,
                        'status'           => 'pending',
                        'transaction_type' => 'cheque',
                    ]);

                    Cheque::create([
                        'cheque_id' => $cheque->id,
                        'date'      => \Carbon\Carbon::now(),
                        'status'    => 'pending'
                    ]);
                }

                // 4. Route Cash Payments Immediately into Ledger Ecosystem
                if ($request->method == 'Cash') {
                    $tenant_details = Tenant::find($booking->tenant_id);

                    // Credit Tenant (Reduces what the tenant owes the hotel)
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = $booking->tenant_id;
                    $acc->landlord_id   = NULL;
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = 0;
                    $acc->credit        = $request->paid_amount; // Credits reduce an asset receivable balance
                    $acc->head_type     = 'A'; // Asset adjustment row
                    $acc->note          = 'Amount ' . $request->paid_amount . ' Credited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
                    $acc->save();

                    // Debit Cash Account (Increases your Cash on Hand Report!)
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;

                    // 🔥 CRUCIAL FIXED: You must provide a valid integer indicator for Cash (e.g., 1) 
                    // so this appears inside your Cash Statement reports.
                    $acc->account_id    = 1;

                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = NULL;
                    $acc->landlord_id   = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = $request->paid_amount; // Assets increase with Debits
                    $acc->credit        = 0;
                    $acc->head_type     = 'A'; // Cash on hand is an Asset account
                    $acc->note          = 'Cash Collection of ' . $request->paid_amount . ' added to vault for Booking ' . $booking->booking_number;
                    $acc->save();
                }
            });
        }


        // Release Room & Audit
        $booking->activeBookedRooms()->update(['status' => 0]);
        $booking->createActionHistory('checkout', 'Guest checked out on ' . $request->checkout_date);

        $notify[] = ['success', 'Booking checked out successfully'];
        return to_route('admin.booking.invoice', $booking_id)->withNotify($notify);
    }
    public function submitExtendBooking(Request $request)
    {
        $booking = Booking::findOrFail($request->booking_id);
        $newCheckout = $request->date; // Expected format: Y-m-d

        // Define the range we are checking (from the day AFTER original checkout to the new checkout)
        $currentCheckout = $booking->final_check_out ?: $booking->check_out;
        $request->validate(['date' => ['required', 'date', 'after:' . $currentCheckout]]);
        $startDate = Carbon::parse($currentCheckout)->addDay()->format('Y-m-d');
        $endDate = $newCheckout;

        // Build the query
        $conflict = Booking::where('id', '!=', $booking->id) // Ignore current booking
            ->where('status', 1) // Only check active bookings
            ->where(function ($query) use ($booking) {
                $query->where('room_id', $booking->room_id);
                if ($booking->partition_id) {
                    $query->where('partition_id', $booking->partition_id);
                }
            })
            ->where(function ($query) use ($startDate, $endDate) {
                // Check for date overlap:
                // A booking conflicts if it starts before the requested end date 
                // AND ends after the requested start date
                $query->where('check_in', '<=', $endDate)
                    ->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$startDate]);
            })
            ->exists();

        if ($conflict) {
            $notify[] = ['error', 'Cant Book This Room ! The Room has been booked for ' . Carbon::parse($booking->check_out)->addDay(1)->toDateString()
                . ' to ' . $request->date];
            return back()->withNotify($notify);
        }
        // Extend Data Insert
        $booking = Booking::findOrFail($request->booking_id);
        $extend = new Extend();
        $extend->booking_id   = $request->booking_id;
        $extend->check_in = Carbon::parse($currentCheckout)->addDay()->toDateString();
        $extend->check_out    = $request->date;
        $extend->booking_fare = $request->amount;
        $extend->status   = 1;
        $extend->created_by   = auth()->guard('admin')->id();
        $extend->save();
        // /dd($request);
        $booking = Booking::findOrFail($request->booking_id);
        $booking->final_check_out = $request->date;
        $booking->paid_amount += $request->paid_amount;
        $booking->booking_fare += $request->amount;
        $booking->save();
        $booking_id = $booking->id;


        // Account Transaction Entry
        // 1. Debit the Tenant's Ledger (Asset Account - They owe the hotel)
        $acc = new AccountTransaction();
        $acc->cheque_number = NULL;
        $acc->account_id    = NULL; // No bank account linked for an invoice charge row
        $acc->booking_id    = $booking_id ?? NULL;
        $acc->tenant_id     = $booking->tenant_id ?? NULL;
        $acc->landlord_id   = NULL;
        $acc->created_by    = auth()->guard('admin')->id();
        $acc->trxn_id       = NULL;
        $acc->transaction_date = date('Y-m-d');
        $acc->given_date    = NULL;
        $acc->clearing_date = NULL;
        $acc->debit         = $request->amount;
        $acc->credit        = 0;
        $acc->head_type     = 'A'; // Asset/Liability: Tracks accounts receivable balance
        $acc->note          = 'Total invoice amount ' . $request->amount . ' generated for Tenant ' . ($tenant_details->tenant_name ?? '');
        $acc->save();
        // 2. Credit Hotel Revenue (Income Head Type)
        $acc = new AccountTransaction();
        $acc->cheque_number = NULL;
        $acc->account_id    = NULL;
        $acc->booking_id    = $booking_id ?? NULL;
        $acc->tenant_id     = NULL; // Kept NULL so it doesn't inflate personal statements
        $acc->landlord_id   = NULL;
        $acc->created_by    = auth()->guard('admin')->id();
        $acc->trxn_id       = NULL;
        $acc->transaction_date = date('Y-m-d');
        $acc->given_date    = NULL;
        $acc->clearing_date = NULL;
        $acc->debit         = 0;
        $acc->credit        = $request->amount;
        $acc->head_type     = 'I'; // 🔥 FIXED: 'I' for Income/Revenue
        $acc->note          = 'Booking Extend of ' . $request->amount . ' recognized for Booking ID ' . $booking_id;
        $acc->save();

        $checkIn = Carbon::parse($extend->check_in);
        $checkOut = Carbon::parse($request->date);

        $dateRange = CarbonPeriod::create($checkIn, $checkOut);

        $bookedRoomData = [];

        foreach ($dateRange as $dateValue) {
            $bookedRoomData[] = [
                'booking_id'   => $booking_id,
                'room_id'      => $booking->room_id,
                'partition_id' => $booking->partition_id,
                'booked_for'   => $dateValue->format('Y-m-d'),
                'fare'         => $request->amount,
                'tax_charge'   => 0,
                'status'       => Status::ROOM_ACTIVE,
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }

        BookedRoom::insert($bookedRoomData);
        if ($request->paid_amount > 0) {
            $booking = Booking::findOrFail($booking_id);

            \DB::transaction(function () use ($request, $booking) {
                $booking_id = $booking->id;

                // 1. Create Rent Payment Log Record
                $payment = new RentPayment();
                $payment->booking_id     = $booking_id;
                $payment->amount         = $request->paid_amount;
                $payment->payment_month  = \Carbon\Carbon::now()->format('F');
                $payment->payment_date   = now();
                $payment->payment_method = $request->method;
                $payment->account_id     = $request->method == 'Cash' ? NULL : $request->bank_account;
                $payment->cheque_number  = $request->cheque_number;
                $payment->transaction_id = $request->method == 'Cash' ? NULL : 'TRX' . strtoupper(Str::random(10));
                $payment->status         = $request->method == 'Cash' ? 1 : 0;
                $payment->save();

                // 2. Create Audit Log
                $log = new PaymentLog();
                $log->booking_id     = $booking_id;
                $log->amount         = $request->paid_amount;
                $log->type           = 'RECEIVED';
                $log->payment_method = $request->method;
                $log->account_id     = $request->bank_account ?? NULL;
                $log->tenant_id      = $booking->tenant_id ?? NULL;
                $log->cheque_number  = $request->cheque_number ?? NULL;
                $log->admin_id       = auth()->guard('admin')->id();
                $log->save();

                // 3. Route Non-Cash Payment into Cheque Modules (Awaiting clearance form)
                if ($request->method != 'Cash') {
                    $cheque = Cheque::create([
                        'booking_id'       => $booking_id,
                        'cheque_number'    => $request->cheque_number ?? null,
                        'amount'           => $request->paid_amount,
                        'bank_id'          => $request->bank_account,
                        'given_date'       => $request->given_date ?? \Carbon\Carbon::now(),
                        'date'             => \Carbon\Carbon::now(),
                        'type'             => 'tenant',
                        'tenant_id'        => $booking->tenant_id ?? null,
                        'landlord_id'      => null,
                        'status'           => 'pending',
                        'transaction_type' => 'cheque',
                    ]);

                    Cheque::create([
                        'cheque_id' => $cheque->id,
                        'date'      => \Carbon\Carbon::now(),
                        'status'    => 'pending'
                    ]);
                }

                // 4. Route Cash Payments Immediately into Ledger Ecosystem
                if ($request->method == 'Cash') {
                    $tenant_details = Tenant::find($booking->tenant_id);

                    // Credit Tenant (Reduces what the tenant owes the hotel)
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;
                    $acc->account_id    = NULL;
                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = $booking->tenant_id;
                    $acc->landlord_id   = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = 0;
                    $acc->credit        = $request->paid_amount; // Credits reduce an asset receivable balance
                    $acc->head_type     = 'A'; // Asset adjustment row
                    $acc->note          = 'Amount ' . $request->paid_amount . ' Credited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
                    $acc->save();

                    // Debit Cash Account (Increases your Cash on Hand Report!)
                    $acc = new AccountTransaction();
                    $acc->cheque_number = NULL;

                    // 🔥 CRUCIAL FIXED: You must provide a valid integer indicator for Cash (e.g., 1) 
                    // so this appears inside your Cash Statement reports.
                    $acc->account_id    = 1;

                    $acc->booking_id    = $booking_id;
                    $acc->tenant_id     = NULL;
                    $acc->landlord_id   = NULL;
                    $acc->transaction_date = date('Y-m-d');
                    $acc->created_by    = auth()->guard('admin')->id();
                    $acc->trxn_id       = NULL;
                    $acc->given_date    = NULL;
                    $acc->clearing_date = NULL;
                    $acc->debit         = $request->paid_amount; // Assets increase with Debits
                    $acc->credit        = 0;
                    $acc->head_type     = 'A'; // Cash on hand is an Asset account
                    $acc->note          = 'Cash Collection of ' . $request->paid_amount . ' added to vault for Booking ' . $booking->booking_number;
                    $acc->save();
                }
            });
        }

        $booking->createActionHistory('book_room', 'Room booked from ' . $extend->check_in . ' to ' . $extend->check_out);

        $notify[] = ['success', 'Booking Extended Successfully from ' . $extend->check_in . ' to ' . $extend->check_out];
        return to_route('admin.booking.all')->withNotify($notify);
    }
    public function BookingLogs(Request $request, $id)
    {
        // Determine which view to return based on the 'type' passed via AJAX
        switch ($request->type) {
            case 'extensions':
                $extensions = Extend::where('booking_id', $id)
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->slice(1); // Removes the first element from the collection
                // dd($extensions);
                $html = view('admin.booking.partials.extension_log', compact('extensions'))->render();
                break;
            case 'payments':
                $payments = RentPayment::where('booking_id', $id)->get();

                $html = view('admin.booking.partials.payment_log', compact('payments'))->render();
                break;
            case 'history':
                // 1. Eager load only what is needed
                $booking = Booking::with(['ExtendBooking', 'payments'])->findOrFail($id);

                // 2. Initialize the collection
                $history = collect();

                // 3. Add Extensions (All of them, no slicing)
                foreach ($booking->ExtendBooking ?? [] as $key => $ext) {
                    if ($key == 0) {
                        $history->push((object)[
                            'details' => 'Booking Created from: ' . showDateTime($ext->check_in, 'd-m-Y') . ' to ' . showDateTime($ext->check_out, 'd-m-Y'),
                            'created_at' => $ext->created_at,
                            'type' => 'extension'
                        ]);
                    } else {
                        $history->push((object)[
                            'details' => 'Extended: ' . showDateTime($ext->check_in, 'd-m-Y') . ' to ' . showDateTime($ext->check_out, 'd-m-Y'),
                            'created_at' => $ext->created_at,
                            'type' => 'extension'
                        ]);
                    }
                }

                // 4. Add Payments
                foreach ($booking->payments ?? [] as $pay) {
                    $history->push((object)[
                        'details' => 'Payment Received: ' . showAmount($pay->amount) . ' via ' . $pay->payment_method,
                        'created_at' => $pay->created_at,
                        'type' => 'payment'
                    ]);
                }

                // 5. Sort chronologically (Newest first)
                $history = $history->sortBy('created_at');

                $html = view('admin.booking.partials.history_log', compact('history'))->render();
                break;
            default:
                $html = '<div class="text-center">@lang("Invalid log type.")</div>';
        }

        return response()->json(['html' => $html]);
    }
    // public function extensionLogs($id)
    // {
    //     $booking = Booking::with('ExtendBooking')->findOrFail($id);
    //     return response()->json(['html' => view('admin.booking.partials.extension_log', compact('booking'))->render()]);
    // }

    // public function paymentLogs($id)
    // {
    //     $booking = Booking::with('payments')->findOrFail($id);
    //     return response()->json(['html' => view('admin.booking.partials.payment_log', compact('booking'))->render()]);
    // }

    // public function actionHistory($id)
    // {
    //     $booking = Booking::with('actionHistory')->findOrFail($id);
    //     return response()->json(['html' => view('admin.booking.partials.history_log', compact('booking'))->render()]);
    // }
}
