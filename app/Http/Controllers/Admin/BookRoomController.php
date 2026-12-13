<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Mail\BookingConfirmationMail;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Building;
use App\Models\Cheque;
use App\Models\ChequeStatus;
use App\Models\Extend;
use App\Models\Floor;
use App\Models\Partition;
use App\Models\PaymentLog;
use App\Models\RentPayment;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\UnitBooking;
use App\Models\User;
use App\Traits\BookingActions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BookRoomController extends Controller
{
    use BookingActions;

    public function room()
    {
        $pageTitle = 'Book Room';
        $banks = Bank::active()
            ->orderBy('name')
            ->get();
        $roomTypes = RoomType::active()->get(['id', 'name']);
        $tenants = Tenant::get(['id', 'tenant_name', 'phone']);
        $buildings = Building::active()->get(['id', 'name']);
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        return view('admin.booking.book', compact('banks', 'pageTitle', 'roomTypes', 'tenants', 'countries', 'buildings'));
    }

    public function getFlatsByBuilding($building_id)
    {
        $flats = Floor::where('building_id', $building_id)->get();
        return response()->json($flats);
    }

    public function getRoomNumbers(Request $request)
    {
        $isPartitioned = filter_var($request->is_partitioned, FILTER_VALIDATE_BOOLEAN);

        $query = Room::active()
            ->where('building_id', $request->building_id)
            ->where('is_partitioned', $isPartitioned ? 1 : 0);

        // Only rooms that actually have active partitions when partitioned is on
        if ($isPartitioned) {
            $query->whereHas('partitions', fn($q) => $q->active());
        }

        $rooms = $query->orderBy('flat_name')->get(['id', 'flat_name']);

        return response()->json(['rooms' => $rooms]);
    }

    public function searchRoom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $date = explode(' - ', $request->date);
        if (count($date) < 2) {
            return response()->json(['error' => ['Invalid date range format']]);
        }

        $request->merge([
            'checkin_date'  => trim($date[0]),
            'checkout_date' => trim($date[1]),
        ]);

        $validator = Validator::make($request->all(), [
            'checkin_date'  => 'required|date_format:d/m/Y',
            'checkout_date' => 'required|date_format:d/m/Y|after:checkin_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $validator = Validator::make($request->all(), [
            'building_id' => 'nullable|exists:buildings,id',
            'room_id'     => 'nullable|exists:rooms,id',
            'flat_id'     => 'nullable|exists:floors,id',
            'room_type'   => 'nullable|exists:room_types,id',
            'search'      => 'nullable|string|max:100',
            'page'        => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $view = $this->getRooms($request);

        return response()->json(['html' => $view]);
    }


    public function checkAvailability(Request $request)
    {
        // dd($request);
        $booking = Booking::findOrFail($request->booking_id);
        $newCheckout = $request->newDate; // Expected format: Y-m-d

        // Define the range we are checking (from the day AFTER original checkout to the new checkout)
        $startDate = Carbon::parse($booking->final_check_out ?: $booking->check_out)->addDay()->format('Y-m-d');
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
            return response()->json([
                'status' => 'error',
                'message' => 'Room is already booked during this extended period.'
            ]);
        }

        // If no conflict, return rates as you were doing before
        return response()->json([
            'status' => 'success',
            'daily_rate' => $booking->daily_rate,
            'previous_checkout' => $booking->final_check_out ?: $booking->check_out
        ]);
    }
    public function getRoomRent(Request $request)
    {
        $booking = Booking::with('room')->findOrFail($request->booking_id);

        $room_rent = 0;
        $prev_check_out = $booking->final_check_out ?: $booking->check_out;

        // 1. Logic for Partitioned Bookings
        if ($booking->partition_id && $booking->room_id) {
            $partition = Partition::where('id', $booking->partition_id)
                ->where('room_id', $booking->room_id)
                ->first();
            $room_rent = $partition ? $partition->rent_rate : 0;
        }
        // 2. Logic for Full Room Bookings
        else {
            // Use first() to get the single latest record safely
            $latestBooking = UnitBooking::where('room_id', $booking->room_id)
                ->latest()
                ->first();

            if ($latestBooking) {
                $start = \Carbon\Carbon::parse($latestBooking->booking_date);
                $end = \Carbon\Carbon::parse($latestBooking->end_date);
                $days = $start->diffInDays($end) ?: 1;
                $room_rent = $latestBooking->total_amount / $days;
            } else {
                // Fallback: If no history, fetch from room table directly
                $room_rent = $booking->room->rent_rate ?? 0;
            }
        }

        return response()->json([
            'daily_rate' => round($room_rent, 2),
            'previous_checkout' => $prev_check_out
        ]);
    }

    // public function book(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'room_type_id'    => 'required|integer|gt:0',
    //         'guest_type'      => 'required|in:1,0',
    //         'guest_name'      => 'nullable|required_if:guest_type,0',
    //         'email'           => 'required|email',
    //         'mobile'          => 'nullable|required_if:guest_type,0|regex:/^([0-9]*)$/',
    //         'address'         => 'nullable|required_if:guest_type,0|string',
    //         'room'            => 'required|array',
    //         'paid_amount'     => 'nullable|numeric|gte:0'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['error' => $validator->errors()->all()]);
    //     }
    //     $guest = [];

    //     if ($request->guest_type == 1) {
    //         $user = User::where('email', $request->email)->first();
    //         if (!$user) {
    //             return response()->json(['error' => 'No registered guest found with this email']);
    //         }
    //     } else {
    //         $guest['name'] = $request->guest_name;
    //         $guest['email'] = $request->email;
    //         $guest['mobile'] = $request->mobile;
    //         $guest['address'] = $request->address;
    //     }

    //     $bookedRoomData = [];
    //     $totalFare      = 0;
    //     $tax            = gs('tax');

    //     foreach ($request->room as $room) {
    //         $data      = [];
    //         $roomId    = explode('-', $room)[0];
    //         $bookedFor = explode('-', $room)[1];
    //         $isBooked  = BookedRoom::where('room_id', $roomId)->where('booked_for', $bookedFor)->exists();

    //         if ($isBooked) {
    //             return response()->json(['error' => 'Room has been booked']);
    //         }

    //         $room = Room::with('roomType')->find($roomId);

    //         if ($request->room_type_id != @$room->roomType->id) {
    //             return response()->json(['error' => 'Invalid room type selected']);
    //         }

    //         $data['booking_id']       = 0;
    //         $data['room_type_id']  = $room->room_type_id;
    //         $data['room_id']          = $room->id;
    //         $data['booked_for']       = Carbon::parse($bookedFor)->format('Y-m-d');
    //         $data['fare']             = $room->roomType->fare;
    //         $data['tax_charge']       = $room->roomType->fare * $tax / 100;
    //         $data['cancellation_fee'] = $room->roomType->cancellation_fee;
    //         $data['status']           = Status::ROOM_ACTIVE;
    //         $data['created_at']       = now();
    //         $data['updated_at']       = now();

    //         $bookedRoomData[] = $data;

    //         $totalFare += $room->roomType->fare;
    //     }


    //     $taxCharge = $totalFare * $tax / 100;

    //     if ($request->paid_amount && $request->paid_amount > $totalFare + $taxCharge) {
    //         return response()->json(['error' => 'Paying amount can\'t be greater than total amount']);
    //     }

    //     $booking                 = new Booking();
    //     $booking->booking_number = getTrx();
    //     $booking->user_id        = @$user->id ?? 0;
    //     $booking->guest_details  = $guest;
    //     $booking->tax_charge     = $taxCharge;
    //     $booking->booking_fare   = $totalFare;
    //     $booking->paid_amount    = $request->paid_amount ?? 0;
    //     $booking->status         = Status::BOOKING_ACTIVE;
    //     $booking->save();

    //     if ($request->paid_amount) {
    //         $booking->createPaymentLog($booking->paid_amount, 'RECEIVED');
    //     }

    //     $booking->createActionHistory('book_room');

    //     foreach ($bookedRoomData as $key => $bookedRoom) {
    //         $bookedRoomData[$key]['booking_id'] = $booking->id;
    //     }

    //     BookedRoom::insert($bookedRoomData);

    //     $checkIn  = BookedRoom::where('booking_id', $booking->id)->min('booked_for');
    //     $checkout = BookedRoom::where('booking_id', $booking->id)->max('booked_for');

    //     $booking->check_in = $checkIn;
    //     $booking->check_out = Carbon::parse($checkout)->addDay()->toDateString();
    //     $booking->save();

    //     return response()->json(['success' => 'Room booked successfully']);
    // }
    public function book(Request $request)
    {
        //dd($request);
        $validator = Validator::make($request->all(), [
            'room_id'     => 'required|integer|gt:0',
            'building_id' => 'required|integer|gt:0',
            'guest_type'  => 'required|in:1,0',
            'tenant_id'   => 'required_if:guest_type,1',
            'guest_name'  => 'required_if:guest_type,0',
            'mobile'      => 'required_if:guest_type,0',
            'from_date'   => 'required',
            'to_date'     => 'nullable',
            'paid_amount' => 'nullable|numeric|gte:0'
        ]);
        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->all()];
            return back()->withNotify($notify);
            // return response()->json(['error' => $validator->errors()->all()]);
        }
        $guest = [];
        if ($request->guest_type == 1) {
            $user = Tenant::where('id', $request->tenant_id)->first();
            if (!$user) {
                $notify[] = ['error', 'No registered guest found with this email'];
                return back()->withNotify($notify);
            }
        } else {
            $tenant = new Tenant();
            $tenant->email = $request->email;
            $tenant->tenant_name = $request->guest_name;
            $tenant->phone       = $request->mobile;
            $tenant->emirates_id         = $request->emirates_id;
            $tenant->permanent_address = $request->address;
            $tenant->status      = 1;
            // Image upload
            // if ($request->hasFile('photo')) {
            //     $img = $request->file('photo');
            //     $name = time() . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
            //     $img->move(public_path('uploads/tenants'), $name);

            //     $tenant->photo = $name;
            // }
            $path = public_path('uploads/tenants');
            $imageFields = ['photo', 'emirates_image', 'passport_image'];

            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    $img = $request->file($field);
                    $name = time() . '_' . $field . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
                    $img->move($path, $name);
                    $tenant->$field = $name;
                }
            }

            $tenant->save();
            $t_id = $tenant->id;
        }
        $tenant_id = $request->tenant_id ? $request->tenant_id : $t_id;
        $tenant_details = Tenant::where('id', $tenant_id)->first();
        // 2. Setup Date Range
        // Use Carbon::parse() for maximum flexibility in a multi-tenant system
        $start = Carbon::createFromFormat('d/m/Y', $request->from_date)->startOfDay();
        $end   = Carbon::createFromFormat('d/m/Y', $request->to_date)->startOfDay();
        $today = now()->startOfDay();

        // 1. Check if dates are in the past
        // if ($start->lt($today) || $end->lt($today)) {
        //     $notify[] = ['error', 'You cannot select a date before today.'];
        //     return back()->withNotify($notify)->withInput();
        // }

        // 2. Check if end date is before start date (Good safety measure)
        if ($end->lt($start)) {
            $notify[] = ['error', 'Checkout date cannot be before Check-in date.'];
            return back()->withNotify($notify)->withInput();
        }
        // Initialize the date range array
        $dateRange = [];

        // Loop through each date from start to end (inclusive)
        // Use lte (less than or equal to) to include the checkout date if required
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            // Insert the date into the array in 'Y-m-d' format
            $dateRange[] = $date->format('Y-m-d');
        }
        // Check if any day in the range is already booked for this room
        $isBooked = BookedRoom::where('room_id', $request->room_id)
            ->whereIn('booked_for', $dateRange)
            ->when($request->partition_id, function ($query) use ($request) {
                // If partition_id exists, check for that specific partition
                return $query->where('partition_id', $request->partition_id);
            })
            ->exists();

        if ($isBooked) {
            $notify[] = ['error', 'The room is already booked for one or more dates in this range'];
            return back()->withNotify($notify);
            //return response()->json(['error' => 'The room is already booked for one or more dates in this range']);
        }
        // 4. Calculate Costs
        $tax = gs('tax');
        $daysCount = count($dateRange);
        $totalFare = $request->rent_rate * $daysCount;
        $taxCharge = $tax > 0 ? $totalFare * $tax / 100 : 0;

        if ($request->paid_amount && $request->paid_amount > ($totalFare + $taxCharge)) {
            //return response()->json(['error' => 'Paying amount exceeds total amount']);
            $notify[] = ['error', 'Paying amount exceeds total amount'];
            return back()->withNotify($notify);
        }
        $room = Room::with('roomType')->find($request->room_id);
        // 5. Create Booking
        $booking                 = new Booking();
        $booking->booking_number = getTrx();
        $booking->tenant_id        = $tenant_id;
        $booking->room_id        = $request->room_id;
        $booking->building_id        = $request->building_id;
        $booking->partition_id          = $request->partition_id ? $request->partition_id : NULL;
        // $booking->guest_details  = $guest;
        $booking->tax_charge     = 0;


        $securityDeposit = $request->security_deposit ?? 0;
        $adminFees       = $request->admin_fees ?? 0;
        $extraFees       = $request->extra_fees ?? 0;
        $ejari           = $request->ejari ?? 0;
        $refund          = $request->refund ?? 0;

        $booking->admin_charge     = $adminFees;
        $booking->extra_charge     = $extraFees;
        $booking->ejari     = $ejari;
        $booking->refunded_amount     = $refund;
        $booking->security_deposit     = $securityDeposit;

        // 3. Recalculate Totals on the Backend (Security Check)
        $rentTotal = $request->rent_total;       // From hidden input
        $serviceTotal = $request->service_total; // From hidden input
        $booking_amount = $request->booking_amount;
        $calculatedGrandTotal = (
            $rentTotal +
            $securityDeposit +
            $adminFees +
            $serviceTotal +
            $extraFees +
            $ejari
        );
        $booking->booking_fare   = $calculatedGrandTotal;
        $booking->service_cost   = $serviceTotal;
        $booking->paid_amount    = $request->booking_amount ?? 0;
        $booking->check_in       = $start->format('Y-m-d');
        $booking->check_out      = $end->format('Y-m-d');
        $booking->final_check_out = $end->format('Y-m-d');
        $booking->status         = Status::BOOKING_ACTIVE;
        $booking->save();
        $booking_id = $booking->id;

        $extend = new Extend();
        $extend->booking_id   = $booking_id;
        $extend->check_in = $start->format('Y-m-d');
        $extend->check_out    = $end->format('Y-m-d');
        $extend->booking_fare = $rentTotal;
        $extend->status   = 1;
        $extend->created_by   = auth()->guard('admin')->id();
        $extend->save();
        // Insert Data Into Account Transaction for Tenant
        $total = $totalFare + $taxCharge;
        // 1. Debit the Tenant's Ledger (Asset Account - They owe the hotel)
        $acc = new AccountTransaction();
        $acc->cheque_number = NULL;
        $acc->account_id    = NULL; // No bank account linked for an invoice charge row
        $acc->booking_id    = $booking_id ?? NULL;
        $acc->tenant_id     = $tenant_id ?? NULL;
        $acc->landlord_id   = NULL;
        $acc->created_by    = auth()->guard('admin')->id();
        $acc->trxn_id       = NULL;
        $acc->transaction_date = date('Y-m-d');
        $acc->given_date    = NULL;
        $acc->clearing_date = NULL;
        $acc->debit         = $calculatedGrandTotal; // Tenant account increases with a Debit
        $acc->credit        = 0;
        $acc->head_type     = 'AR'; // Asset/Liability: Tracks accounts receivable balance
        $acc->note          = 'Total Invoice Amount ' . $calculatedGrandTotal . ' Generated for Tenant ' . ($tenant_details->tenant_name ?? '');
        $acc->save();

        // 2. Credit Hotel Revenue (Income Head Type)
        $acc = new AccountTransaction();
        $acc->cheque_number = NULL;
        $acc->account_id    = NULL;
        $acc->booking_id    = $booking_id ?? NULL;
        $acc->tenant_id     = NULL; // Kept NULL so it doesn't inflate personal statements
        $acc->landlord_id   = NULL;
        $acc->transaction_date = date('Y-m-d');
        $acc->created_by    = auth()->guard('admin')->id();
        $acc->trxn_id       = NULL;
        $acc->given_date    = NULL;
        $acc->clearing_date = NULL;
        $acc->debit         = 0;
        $acc->credit        = $calculatedGrandTotal;
        $acc->head_type     = 'I'; // 🔥 FIXED: 'I' for Income/Revenue
        $acc->note          = 'Booking Revenue of ' . $calculatedGrandTotal . ' Recognized for Booking ID ' . $booking_id;
        $acc->save();
        // 6. Create Daily Records (BookedRoom)
        $bookedRoomData = [];
        foreach ($dateRange as $dateValue) {
            $bookedRoomData[] = [
                'booking_id'       => $booking_id,
                'room_id'          => $request->room_id,
                'partition_id'          => $request->partition_id,
                'booked_for'       => $dateValue,
                'fare'             => $request->rent_rate,
                // 'tax_charge'       => ($request->rent_rate * $tax / 100),
                'tax_charge'       => 0,
                'status'           => Status::ROOM_ACTIVE,
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
        }
        BookedRoom::insert($bookedRoomData);

        // 7. Logs & History

        if ($request->booking_amount > 0) {

            $booking = Booking::findOrFail($booking_id);

            \DB::transaction(function () use ($request, $booking) {

                $booking_id = $booking->id;
                $amount     = $request->booking_amount;

                // =========================================================
                // 1. PAYMENT LOG (UNCHANGED)
                // =========================================================
                $payment = new RentPayment();
                $payment->booking_id     = $booking_id;
                $payment->amount         = $amount;
                $payment->payment_month  = date('n', strtotime(now()));
                $payment->payment_date   = now();
                $payment->payment_method = $request->method;

                $payment->account_id     = $request->method == 'Cash'
                    ? NULL
                    : $request->bank_account;

                $payment->cheque_number  = $request->cheque_number;
                $payment->transaction_id = $request->method == 'Cash'
                    ? null
                    : 'TRX' . strtoupper(Str::random(10));

                $payment->status         = $request->method == 'Cash' ? 1 : 0;
                $payment->save();


                // =========================================================
                // 2. PAYMENT LOG AUDIT (UNCHANGED)
                // =========================================================
                PaymentLog::create([
                    'booking_id'     => $booking_id,
                    'amount'         => $amount,
                    'type'           => 'RECEIVED',
                    'payment_method' => $request->method,
                    'account_id'     => $request->bank_account ?? null,
                    'tenant_id'      => $booking->tenant_id ?? null,
                    'cheque_number'  => $request->cheque_number ?? null,
                    'admin_id'       => auth()->guard('admin')->id(),
                ]);


                // =========================================================
                // 3. CHEQUE FLOW (UNCHANGED)
                // =========================================================
                if ($request->method != 'Cash') {

                    $cheque = Cheque::create([
                        'booking_id'    => $booking_id,
                        'cheque_number' => $request->cheque_number,
                        'amount'        => $amount,
                        'bank_id'       => $request->bank_account,
                        'given_date'    => $request->given_date ?? now(),
                        'date'          => now(),
                        'type'          => 'tenant',
                        'tenant_id'     => $booking->tenant_id,
                        'status'        => 'pending',
                    ]);

                    ChequeStatus::create([
                        'cheque_id' => $cheque->id,
                        'date'      => now(),
                        'status'    => 'pending'
                    ]);
                }


                // =========================================================
                // 4. LEDGER ENTRIES (FIXED PROPERLY)
                // =========================================================

                // -----------------------------
                // A. Reduce Tenant Receivable
                // -----------------------------
                AccountTransaction::create([
                    'booking_id'       => $booking_id,
                    'tenant_id'        => $booking->tenant_id,
                    'transaction_date' => now(),
                    'created_by'       => auth()->guard('admin')->id(),

                    'debit'            => 0,
                    'credit'           => $amount,

                    'head_type'        => 'AR', // Accounts Receivable

                    'note'             => 'Tenant Payment Adjustment',
                    'status'           => 1,
                ]);


                // -----------------------------
                // B. Cash / Bank Entry
                // -----------------------------
                AccountTransaction::create([
                    'booking_id'       => $booking_id,
                    'tenant_id'        => null,
                    'account_id'       => $request->method == 'Cash'
                        ? NULL
                        : $request->bank_account,

                    'transaction_date' => now(),
                    'created_by'       => auth()->guard('admin')->id(),

                    'debit'            => $amount,
                    'credit'           => 0,

                    'head_type'        => 'A', // Cash/Bank Asset

                    'note'             => $request->method == 'Cash'
                        ? 'Cash Received from Tenant'
                        : 'Bank PaymentReceived',

                    'status'           => 1,
                ]);
            });
        }

        $booking->createActionHistory('book_room', 'Room booked from ' . $request->from_date . ' to ' . $request->to_date);

        // 2. Prepare the success notification
        $notify[] = ['success', 'Booked Room Successfully'];
        $tenant = Tenant::findOrFail($booking->tenant_id);

        $bookingData = [
            'booking_number' => $booking->booking_number,
            'tenant_name'    => $tenant->tenant_name,
            'check_in'       => $booking->check_in,
            'check_out'      => $booking->check_out,
            'room_info'      => $booking->room->flat_name ?? '', // adjust to how you access room/building
            'total_amount'   => $booking->totalAmount, // uses the accessor already in your model
            'date'           => now()->format('d M, Y h:i A'),
        ];

        // Mail::to($tenant->email)->send(new BookingConfirmationMail($bookingData));
        // 3. Redirect back to the main booking list with the notification
        return to_route('admin.booking.all')->withNotify($notify);
        return back()->withNotify($notify);
        return response()->json(['success' => 'Room booked successfully from ' . $start->toFormattedDateString() . ' to ' . $end->toFormattedDateString()]);
    }

    // public function book(Request $request, $id = 0)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'room_id'     => 'required|integer|gt:0',
    //         'building_id' => 'required|integer|gt:0',
    //         'guest_type'  => 'required|in:1,0',
    //         'tenant_id'   => 'required_if:guest_type,1',
    //         'guest_name'  => 'required_if:guest_type,0',
    //         'mobile'      => 'required_if:guest_type,0',
    //         'from_date'   => 'required',
    //         'to_date'     => 'nullable',
    //         'paid_amount' => 'nullable|numeric|gte:0'
    //     ]);

    //     if ($validator->fails()) {
    //         $notify[] = ['error', $validator->errors()->all()];
    //         return back()->withNotify($notify);
    //     }

    //     $guest = [];
    //     if ($request->guest_type == 1) {
    //         $user = Tenant::where('id', $request->tenant_id)->first();
    //         if (!$user) {
    //             $notify[] = ['error', 'No registered guest found with this email'];
    //             return back()->withNotify($notify);
    //         }
    //     } else {
    //         $tenant = new Tenant();
    //         $tenant->tenant_name = $request->guest_name;
    //         $tenant->phone       = $request->mobile;
    //         $tenant->emirates_id = $request->emirates_id;
    //         $tenant->permanent_address = $request->address;
    //         $tenant->status      = 1;

    //         $path = public_path('uploads/tenants');
    //         $imageFields = ['photo', 'emirates_image', 'passport_image'];

    //         foreach ($imageFields as $field) {
    //             if ($request->hasFile($field)) {
    //                 $img = $request->file($field);
    //                 $name = time() . '_' . $field . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
    //                 $img->move($path, $name);
    //                 $tenant->$field = $name;
    //             }
    //         }
    //         $tenant->save();
    //         $t_id = $tenant->id;
    //     }

    //     $tenant_id = $request->tenant_id ? $request->tenant_id : $t_id;
    //     $tenant_details = Tenant::where('id', $tenant_id)->first();

    //     // Setup Date Range
    //     $start = Carbon::createFromFormat('d/m/Y', $request->from_date)->startOfDay();
    //     $end   = Carbon::createFromFormat('d/m/Y', $request->to_date)->startOfDay();
    //     $today = now()->startOfDay();

    //     if ($start->lt($today) || $end->lt($today)) {
    //         $notify[] = ['error', 'You cannot select a date before today.'];
    //         return back()->withNotify($notify)->withInput();
    //     }

    //     if ($end->lt($start)) {
    //         $notify[] = ['error', 'Checkout date cannot be before Check-in date.'];
    //         return back()->withNotify($notify)->withInput();
    //     }

    //     $dateRange = [];
    //     for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
    //         $dateRange[] = $date->format('Y-m-d');
    //     }

    //     // Check if any day in the range is already booked for this room (Skip if updating the same booking)
    //     $baseQuery = BookedRoom::where('room_id', $request->room_id)->whereIn('booked_for', $dateRange);
    //     if ($id) {
    //         $baseQuery->where('booking_id', '!=', $id);
    //     }
    //     $isBooked = $baseQuery->when($request->partition_id, function ($query) use ($request) {
    //         return $query->where('partition_id', $request->partition_id);
    //     })->exists();

    //     if ($isBooked) {
    //         $notify[] = ['error', 'The room is already booked for one or more dates in this range'];
    //         return back()->withNotify($notify);
    //     }

    //     // Calculate Costs
    //     $tax = gs('tax');
    //     $daysCount = count($dateRange);
    //     $totalFare = $request->rent_rate * $daysCount;
    //     $taxCharge = $tax > 0 ? $totalFare * $tax / 100 : 0;

    //     if ($request->paid_amount && $request->paid_amount > ($request->service_rate + $totalFare + $taxCharge)) {
    //         $notify[] = ['error', 'Paying amount exceeds total amount'];
    //         return back()->withNotify($notify);
    //     }

    //     // --- BOOKING (Update or Create) ---
    //     $booking = $id ? Booking::findOrFail($id) : new Booking();

    //     if (!$booking->exists) {
    //         $booking->booking_number = getTrx(); // Only generate Trx if it's new
    //     }

    //     $booking->tenant_id        = $tenant_id;
    //     $booking->room_id          = $request->room_id;
    //     $booking->building_id      = $request->building_id;
    //     $booking->tax_charge       = 0;

    //     $securityDeposit = $request->security_deposit ?? 0;
    //     $adminFees       = $request->admin_fees ?? 0;
    //     $extraFees       = $request->extra_fees ?? 0;
    //     $ejari           = $request->ejari ?? 0;
    //     $refund          = $request->refund ?? 0;

    //     $booking->admin_charge     = $adminFees;
    //     $booking->extra_charge     = $extraFees;
    //     $booking->ejari            = $ejari;
    //     $booking->refund           = $refund;
    //     $booking->security_deposit = $securityDeposit;

    //     $rentTotal = $request->rent_total;
    //     $serviceTotal = $request->service_total;
    //     $booking_amount = $request->booking_amount;
    //     $calculatedGrandTotal = ($rentTotal + $securityDeposit + $adminFees + $serviceTotal + $extraFees + $ejari + $refund);

    //     $booking->booking_fare   = $calculatedGrandTotal;
    //     $booking->service_cost   = $serviceTotal;
    //     $booking->paid_amount    = $request->booking_amount ?? 0;
    //     $booking->check_in       = $start->format('Y-m-d');
    //     $booking->check_out      = $end->format('Y-m-d');
    //     $booking->status         = Status::BOOKING_ACTIVE;
    //     $booking->save();

    //     $booking_id = $booking->id;

    //     // --- 1. ACCOUNT TRANSACTION: Initial Booking Liability (Tenant Debit) ---
    //     $accCharge = AccountTransaction::where('booking_id', $booking_id)
    //         ->whereNotNull('tenant_id')
    //         ->where('credit', 0) // Look specifically for the charge (Credit is 0)
    //         ->first() ?? new AccountTransaction();

    //     $accCharge->cheque_number = NULL;
    //     $accCharge->account_id    = NULL;
    //     $accCharge->booking_id    = $booking_id;
    //     $accCharge->tenant_id     = $tenant_id;
    //     $accCharge->landlord_id   = NULL;
    //     $accCharge->created_by    = auth()->guard('admin')->id();
    //     $accCharge->debit         = $calculatedGrandTotal;
    //     $accCharge->credit        = 0;
    //     $accCharge->head_type     = 'E';
    //     $accCharge->note          = 'Amount ' . $calculatedGrandTotal . ' Debited for Tenant ' . ($tenant_details->tenant_name ?? '');
    //     $accCharge->save();

    //     // --- 6. Create Daily Records (BookedRoom) ---
    //     if ($id) {
    //         // Clear old booked dates if updating to prevent duplicate calendar entries
    //         BookedRoom::where('booking_id', $booking_id)->delete();
    //     }

    //     $bookedRoomData = [];
    //     foreach ($dateRange as $dateValue) {
    //         $bookedRoomData[] = [
    //             'booking_id'       => $booking_id,
    //             'room_id'          => $request->room_id,
    //             'partition_id'     => $request->partition_id,
    //             'booked_for'       => $dateValue,
    //             'fare'             => $request->rent_rate,
    //             'tax_charge'       => 0,
    //             'status'           => Status::ROOM_ACTIVE,
    //             'created_at'       => now(),
    //             'updated_at'       => now(),
    //         ];
    //     }
    //     BookedRoom::insert($bookedRoomData);

    //     // --- 7. Logs & History & Payments ---
    //     if ($request->booking_amount > 0) {
    //         \DB::transaction(function () use ($request, $booking, $booking_id, $tenant_details) {

    //             // RentPayment (Update or Create)
    //             $payment = RentPayment::where('booking_id', $booking_id)->first() ?? new RentPayment();
    //             $payment->booking_id     = $booking_id;
    //             $payment->amount         = $request->booking_amount;
    //             $payment->payment_month  = \Carbon\Carbon::now()->format('F');
    //             $payment->payment_date   = now();
    //             $payment->payment_method = $request->method;
    //             $payment->account_id     = $request->method == 'Cash' ? NULL : $request->bank_account;
    //             $payment->cheque_number  = $request->cheque_number;
    //             $payment->transaction_id = $payment->transaction_id ?? ($request->method == 'Cash' ? NULL : 'TRX' . strtoupper(Str::random(10)));
    //             $payment->status         = $request->method == 'Cash' ? 1 : 0;
    //             $payment->save();

    //             // PaymentLog (Update or Create)
    //             $log = PaymentLog::where('booking_id', $booking_id)->first() ?? new PaymentLog();
    //             $log->booking_id     = $booking_id;
    //             $log->amount         = $request->booking_amount;
    //             $log->type           = 'RECEIVED';
    //             $log->payment_method = $request->method;
    //             $log->account_id     = $request->bank_account ? $request->bank_account : NULL;
    //             $log->tenant_id      = $booking->tenant_id;
    //             $log->cheque_number  = $request->cheque_number ? $request->cheque_number : NULL;
    //             $log->admin_id       = auth()->guard('admin')->id();
    //             $log->save();

    //             // Cheque Logs
    //             if ($request->method != 'Cash') {
    //                 $cheque = Cheque::where('booking_id', $booking_id)->first() ?? new Cheque();
    //                 $cheque->booking_id       = $booking_id;
    //                 $cheque->cheque_number    = $request->cheque_number;
    //                 $cheque->amount           = $request->booking_amount;
    //                 $cheque->bank_id          = $request->bank_account;
    //                 $cheque->given_date       = $request->given_date ? $request->given_date : Carbon::now();
    //                 $cheque->date             = $cheque->date ?? Carbon::now();
    //                 $cheque->type             = 'tenant';
    //                 $cheque->tenant_id        = $booking->tenant_id;
    //                 $cheque->landlord_id      = null;
    //                 $cheque->status           = $cheque->status ?? 'pending';
    //                 $cheque->transaction_type = 'cheque';
    //                 $cheque->save();

    //                 $chequeStatus = ChequeStatus::where('cheque_id', $cheque->id)->first() ?? new ChequeStatus();
    //                 $chequeStatus->cheque_id = $cheque->id;
    //                 $chequeStatus->date      = $chequeStatus->date ?? Carbon::now();
    //                 $chequeStatus->status    = $chequeStatus->status ?? 'pending';
    //                 $chequeStatus->save();
    //             }

    //             if ($request->method == 'Cash') {
    //                 // --- 2. ACCOUNT TRANSACTION: Tenant Payment Credit ---
    //                 $accTenantCredit = AccountTransaction::where('booking_id', $booking_id)
    //                     ->whereNotNull('tenant_id')
    //                     ->where('debit', 0) // Look specifically for the payment (Debit is 0)
    //                     ->first() ?? new AccountTransaction();

    //                 $accTenantCredit->cheque_number = NULL;
    //                 $accTenantCredit->account_id    = NULL;
    //                 $accTenantCredit->booking_id    = $booking_id;
    //                 $accTenantCredit->tenant_id     = $booking->tenant_id;
    //                 $accTenantCredit->landlord_id   = NULL;
    //                 $accTenantCredit->created_by    = auth()->guard('admin')->id();
    //                 $accTenantCredit->debit         = 0;
    //                 $accTenantCredit->credit        = $request->booking_amount;
    //                 $accTenantCredit->head_type     = 'I';
    //                 $accTenantCredit->note          = 'Amount ' . $request->booking_amount . ' Credited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
    //                 $accTenantCredit->save();

    //                 // --- 3. ACCOUNT TRANSACTION: Admin Receive Debit ---
    //                 $accAdminDebit = AccountTransaction::where('booking_id', $booking_id)
    //                     ->whereNull('tenant_id')
    //                     ->whereNull('landlord_id')
    //                     ->first() ?? new AccountTransaction();

    //                 $accAdminDebit->cheque_number = NULL;
    //                 $accAdminDebit->account_id    = NULL;
    //                 $accAdminDebit->booking_id    = $booking_id;
    //                 $accAdminDebit->tenant_id     = NULL;
    //                 $accAdminDebit->landlord_id   = NULL;
    //                 $accAdminDebit->created_by    = auth()->guard('admin')->id();
    //                 $accAdminDebit->debit         = $request->booking_amount;
    //                 $accAdminDebit->credit        = 0;
    //                 $accAdminDebit->head_type     = 'E';
    //                 $accAdminDebit->note          = 'Amount ' . $request->booking_amount . ' Debited through Cash for Booking ' . $booking->booking_number . ' From Tenant ' . ($tenant_details->tenant_name ?? '');
    //                 $accAdminDebit->save();
    //             }
    //         });
    //     }

    //     if (!$id) {
    //         $booking->createActionHistory('book_room', 'Room booked from ' . $request->from_date . ' to ' . $request->to_date);
    //         $notify[] = ['success', 'Booked Room Successfully'];
    //     } else {
    //         $booking->createActionHistory('update_booking', 'Booking updated from ' . $request->from_date . ' to ' . $request->to_date);
    //         $notify[] = ['success', 'Booking Updated Successfully'];
    //     }

    //     return to_route('admin.booking.all')->withNotify($notify);
    // }

    // 1. Generate the Calendar Grid

    public function room_calender()
    {
        $pageTitle = 'Book Room';
        $banks = Bank::active()
            ->orderBy('name')
            ->get();
        $roomTypes = RoomType::active()->get(['id', 'name']);
        $tenants = Tenant::get(['id', 'tenant_name', 'phone']);
        $buildings = Building::active()->get(['id', 'name']);
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));

        return view('admin.booking.book_calender', compact('banks', 'pageTitle', 'roomTypes', 'tenants', 'countries', 'buildings'));
    }

    // public function searchDynamicRoom(Request $request)
    // {
    //     $monthYear = $request->search_month;
    //     $buildingId = $request->building_id;
    //     $isPartitioned = $request->is_partitioned ? 1 : 0;

    //     $startOfMonth = Carbon::parse($monthYear)->startOfMonth();
    //     $daysInMonth = $startOfMonth->daysInMonth;

    //     // Base query for Rooms or Partitions
    //     if ($isPartitioned) {
    //         $baseQuery = Partition::active()->whereHas('room', function ($q) use ($buildingId) {
    //             $q->active()->where('building_id', $buildingId)->where('is_partitioned', 1);
    //         });
    //     } else {
    //         $baseQuery = Room::active()->where('building_id', $buildingId)->where('is_partitioned', 0);
    //     }

    //     $totalUnits = (clone $baseQuery)->count();
    //     $calendarDays = [];

    //     // Loop through the month
    //     for ($i = 1; $i <= $daysInMonth; $i++) {

    //         $currentDate = $startOfMonth->copy()->addDays($i - 1)->format('Y-m-d');
    //         //dd($currentDate);
    //         // Count units that HAVE an overlapping booking on this specific date
    //         $bookedCount = (clone $baseQuery)->whereHas('booked.booking', function ($q) use ($currentDate) {
    //             $q->whereDate('check_in', '<=', $currentDate)
    //                 ->whereDate('check_out', '>=', $currentDate);
    //         })->count();


    //         $availableCount = $totalUnits - $bookedCount;
    //         dd($totalUnits);
    //         $percentAvailable = $totalUnits > 0 ? ($availableCount / $totalUnits) * 100 : 0;

    //         $calendarDays[] = [
    //             'date'              => $currentDate,
    //             'day_number'        => $i,
    //             'available_count'   => $availableCount,
    //             'booked_count'      => $bookedCount,
    //             'available_percent' => $percentAvailable,
    //         ];
    //     }
    //     dd($calendarDays);

    //     return view('admin.partials.calendar_grid', compact('calendarDays', 'buildingId', 'isPartitioned'));
    // }
    public function searchDynamicRoom(Request $request)
    {
        $monthYear = $request->search_month;
        $buildingId = $request->building_id;
        $isPartitioned = filter_var($request->is_partitioned, FILTER_VALIDATE_BOOLEAN);

        $startOfMonth = Carbon::parse($monthYear)->startOfMonth();
        $daysInMonth = $startOfMonth->daysInMonth;

        // Base query: Ensure building_id and partitioning match your DB exactly
        if ($isPartitioned) {
            $baseQuery = Partition::active()->whereHas('room', function ($q) use ($buildingId) {
                $q->where('building_id', $buildingId)->where('is_partitioned', 1);
            });
            // dd($baseQuery->count());
        } else {
            $baseQuery = Room::active()->where('building_id', $buildingId)->where('is_partitioned', 0);
        }

        $totalUnits = (clone $baseQuery)->count();
        // dd($totalUnits);
        $calendarDays = [];

        // If totalUnits is 0, the building setup might be wrong
        if ($totalUnits > 0) {
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $currentDate = $startOfMonth->copy()->addDays($i - 1)->format('Y-m-d');
                // dd($currentDate);
                // Count ONLY active bookings that overlap this specific day
                // $bookedCount = Booking::where('check_in', '<=', $currentDate)
                //     ->whereDate('check_out', '>=', $currentDate)->where('building_id', $buildingId)
                //     ->where('is_partitioned', $isPartitioned)->count();
                $bookedCount = 0;
                if ($isPartitioned) {
                    // SCENARIO: Searching Partitions
                    // We look for Bookings linked to partitions within this building
                    $bookedCount = Booking::whereHas('bookedRooms.partition', function ($q) use ($buildingId) {
                        $q->whereHas('room', function ($sq) use ($buildingId) {
                            $sq->where('building_id', $buildingId)->where('is_partitioned', 1);
                        });
                    })
                        ->where('check_in', '<=', $currentDate)
                        ->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$currentDate])
                        ->where('status', 1) // Only Active bookings
                        ->count();
                } else {
                    // SCENARIO: Searching Full Rooms
                    // We look for Bookings linked to rooms (not specific partitions)
                    $bookedCount = Booking::whereHas('bookedRooms.room', function ($q) use ($buildingId) {
                        $q->where('building_id', $buildingId)->where('is_partitioned', 0);
                    })
                        ->where('check_in', '<=', $currentDate)
                        ->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$currentDate])
                        ->where('status', 1) // Only Active bookings
                        ->count();
                }
                // dd($bookedCount);

                $availableCount = $totalUnits - $bookedCount;
                // dd($availableCount);
                $percentAvailable = ($availableCount / $totalUnits) * 100;

                $calendarDays[] = [
                    'date'              => $currentDate,
                    'day_number'        => $i,
                    'totalUnits'        => $totalUnits,
                    'available_count'   => $availableCount,
                    'booked_count'      => $bookedCount,
                    'available_percent' => $percentAvailable,
                ];
            }
            //dd($calendarDays);
        }

        return view('admin.partials.calendar_grid', compact('calendarDays', 'buildingId', 'isPartitioned', 'totalUnits'));
    }

    // 2. Fetch Available Units (Green Modal)
    public function dayAvailableRooms(Request $request)
    {
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $buildingId = $request->building_id;
        $isPartitioned = $request->is_partitioned ? 1 : 0;

        if ($isPartitioned) {
            $units = Partition::active()->with('room')->whereHas('room', function ($q) use ($buildingId) {
                $q->active()->where('building_id', $buildingId)->where('is_partitioned', 1);
            })->whereDoesntHave('booked.booking', function ($q) use ($date) {
                $q->whereDate('check_in', '<=', $date)->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$date])->where('status', 1);
            })->get();
        } else {
            $units = Room::active()->where('building_id', $buildingId)->where('is_partitioned', 0)
                ->whereDoesntHave('booked.booking', function ($q) use ($date) {
                    $q->whereDate('check_in', '<=', $date)->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$date])->where('status', 1);
                })->get();

            foreach ($units as $unit) {

                $startDate = Carbon::parse($unit->agreement_start_date);
                $endDate   = Carbon::parse($unit->agreement_end_date);

                // total contract days
                $totalDays = max($startDate->diffInDays($endDate) + 1, 1);

                // daily rent
                $unit->rent_rate = ceil($unit->rent_rate / $totalDays);
            }
        }
        // dd($units[0]);

        return view('admin.partials.modal_available', compact('units', 'isPartitioned', 'date'));
    }

    // 3. Fetch Booked Units (Red Modal)
    public function dayBookedRooms(Request $request)
    {
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $buildingId = $request->building_id;
        $isPartitioned = $request->is_partitioned ? 1 : 0;

        if ($isPartitioned) {
            $units = Partition::active()->with(['room', 'booked.booking.tenant'])->whereHas('room', function ($q) use ($buildingId) {
                $q->active()->where('building_id', $buildingId)->where('is_partitioned', 1);
            })->whereHas('booked.booking', function ($q) use ($date) {
                $q->whereDate('check_in', '<=', $date)->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$date])->where('status', 1);
            })->get();
        } else {
            $units = Room::active()->with(['booked.booking.tenant'])->where('building_id', $buildingId)->where('is_partitioned', 0)
                ->whereHas('booked.booking', function ($q) use ($date) {
                    $q->whereDate('check_in', '<=', $date)->whereRaw('COALESCE(final_check_out, check_out) >= ?', [$date])->where('status', 1);
                })->get();
        }

        return view('admin.partials.modal_booked', compact('units', 'isPartitioned', 'date'));
    }
}
