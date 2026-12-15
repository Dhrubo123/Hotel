<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingActionHistory;
use App\Models\Deposit;
use App\Models\Extend;
use App\Models\PaymentLog;
use App\Models\RentPayment;
use App\Models\UsedPremiumService;
use App\Traits\BookingActions;
use PDF;
use Carbon\Carbon;

class ManageBookingController extends Controller
{
    use BookingActions;

    public function handoverKey($id)
    {
        $booking = Booking::active()->findOrFail($id);

        if ($booking->key_status == Status::ENABLE) {
            $notify[] = ['error', 'Keys have already been given to the guest'];
            return back()->withNotify($notify);
        }

        if (now()->format('Y-m-d') < $booking->check_in) {
            $notify[] = ['error', 'You can\'t handover keys before the check-in date'];
            return back()->withNotify($notify);
        }

        if (now()->format('Y-m-d') >= $booking->check_out) {
            $notify[] = ['error', 'You can\'t handover keys after the check-out date'];
            return back()->withNotify($notify);
        }

        $booking->key_status = Status::ENABLE;
        $booking->checked_in_at = now();
        $booking->save();

        $booking->createActionHistory('key_handover');

        $notify[] = ['success', 'Key handover successfully'];
        return back()->withNotify($notify);
    }

    public function mergeBooking(Request $request, $id)
    {
        $parentBooking = Booking::active()->findOrFail($id);
        $request->merge(['merge_with' => $parentBooking->booking_number]);

        $request->validate([
            'booking_numbers'             => 'required|array',
            'booking_numbers.*'           => 'distinct|exists:bookings,booking_number|different:merge_with',
        ], [
            'booking_numbers.*.distinct' => 'Booking numbers should not be duplicate',
            'booking_numbers.*.different' => 'Booking numbers must be different from the booking number of merging with',
        ]);

        // Check if available to merge
        $check = Booking::whereIn('booking_number', $request->booking_numbers)->where('status', '!=', 1)->first();

        if ($check) {
            $notify[] = ['error', $check->booking_number . ' can\'t be merged. Only active bookings are able to merge.'];
            return back()->withNotify($notify);
        }

        foreach ($request->booking_numbers as $bookingNumber) {
            $booking = Booking::where('booking_number', $bookingNumber)->first();
            $booking->usedPremiumService()->update(['booking_id' => $parentBooking->id]);
            $booking->bookedRooms()->update(['booking_id' => $parentBooking->id]);
            BookingActionHistory::where('booking_id', $booking->id)->delete();
            PaymentLog::where('booking_id', $booking->id)->update(['booking_id' => $parentBooking->id]);
            $keyStatus = $parentBooking->key_status == Status::KEY_GIVEN || $booking->key_status == Status::KEY_GIVEN ? 1 : 0;
            $parentBooking->tax_charge       += $booking->tax_charge;
            $parentBooking->booking_fare     += $booking->booking_fare;
            $parentBooking->service_cost     += $booking->service_cost;
            $parentBooking->extra_charge     += $booking->extra_charge;
            $parentBooking->extra_charge_subtracted  += $booking->extra_charge_subtracted;
            $parentBooking->paid_amount      += $booking->paid_amount;
            $parentBooking->cancellation_fee += $booking->cancellation_fee;
            $parentBooking->key_status        = $keyStatus;
            $parentBooking->save();
            $booking->delete();
        }

        $lastDateBookedRoom  = $parentBooking->activeBookedRooms()->orderBy('booked_for', 'desc')->first();
        $firstDateBookedRoom = $parentBooking->activeBookedRooms()->orderBy('booked_for', 'asc')->first();

        if ($lastDateBookedRoom) {
            $parentBooking->check_out = Carbon::parse($lastDateBookedRoom->booked_for)->addDay()->format('Y-m-d');
        }

        if ($firstDateBookedRoom) {
            $parentBooking->check_in = $firstDateBookedRoom->booked_for;
        }

        $parentBooking->save();

        $detail = implode(', ', $request->booking_numbers) . ' merged with ' . $parentBooking->booking_number;

        $parentBooking->createActionHistory('merged_booking', $detail);
        $notify[] = ['success', 'Bookings merged successfully'];
        return back()->withNotify($notify);
    }

    public function paymentView($id)
    {
        $booking           = Booking::with('bookedRooms', 'payments', 'usedPremiumService', 'user')->findOrFail($id);
        $totalFare         = $booking->bookedRooms->sum('fare');
        $totalTaxCharge    = $booking->bookedRooms->sum('tax_charge');
        $canceledFare      = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        $returnedPayments  = $booking->payments->where('type', 'RETURNED');
        $receivedPayments  = $booking->payments->where('type', 'RECEIVED');
        $pageTitle         = "Bill Payment";
        return view('admin.booking.payment', compact('pageTitle', 'booking', 'totalFare', 'totalTaxCharge', 'canceledFare', 'canceledTaxCharge', 'returnedPayments', 'receivedPayments'));
    }

    public function payment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0'
        ]);

        $booking = Booking::findOrFail($id);
        $due     = $booking->total_amount - $booking->paid_amount;

        if ($request->amount > abs($due)) {
            $message = $due <= 0 ? 'Amount can\'t be greater than receivable amount' : 'Amount can\'t be greater than payable amount';
            $notify[] = ['error', $message];
            return back()->withNotify($notify);
        }

        if ($due > 0) {
            return $this->receivePayment($booking, $request->amount);
        }

        return $this->returnPayment($booking, $request->amount);
    }

    public function addExtraCharge(Request $request, $id)
    {
        $this->extraChargeValidation($request);

        $booking = Booking::findOrFail($id);
        $booking->extra_charge += $request->amount;
        $booking->save();
        $reason = showAmount($request->amount) . ' added for ' . $request->reason;

        $booking->createActionHistory('extra_charge_added', $reason);

        $notify[] = ['success', 'Extra charge added successfully'];
        return back()->withNotify($notify);
    }

    public function subtractExtraCharge(Request $request, $id)
    {
        $this->extraChargeValidation($request);

        $booking = Booking::findOrFail($id);

        if ($request->amount + $booking->extra_charge_subtracted > $booking->extra_charge) {
            $notify[] = ['error', 'Subtracted amount should be less than or equal to booking extra charge'];
            return back()->withNotify($notify);
        }

        $booking->extra_charge_subtracted += $request->amount;
        $booking->save();

        $reason = showAmount($request->amount) . ' subtracted for ' . $request->reason;

        $booking->createActionHistory('extra_charge_subtracted', $reason);

        $notify[] = ['success', 'Extra charge subtracted successfully'];
        return back()->withNotify($notify);
    }

    private function extraChargeValidation($request)
    {
        $request->validate([
            'amount' => 'required|numeric|gte:0',
            'reason' => 'required|string|max:255',
        ]);
    }

    public function checkOutPreview($id)
    {
        $booking           = Booking::active()->with('bookedRooms', 'payments', 'usedPremiumService', 'user')->findOrFail($id);
        $totalFare         = $booking->bookedRooms->sum('fare');
        $totalTaxCharge    = $booking->bookedRooms->sum('tax_charge');
        $canceledFare      = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        $returnedPayments  = $booking->payments->where('type', 'RETURNED');
        $receivedPayments  = $booking->payments->where('type', 'RECEIVED');
        $pageTitle = "Check Out Booking";
        return view('admin.booking.check_out', compact('pageTitle', 'booking', 'totalFare', 'totalTaxCharge', 'canceledFare', 'canceledTaxCharge', 'returnedPayments', 'receivedPayments'));
    }
    // public function checkOutPreview($id)
    // {
    //     $booking = Booking::with([
    //         'bookedRooms',

    //         // ACTIVE BOOKED ROOMS
    //         'activeBookedRooms:id,booking_id,room_id,partition_id,booked_for,fare,status',
    //         'activeBookedRooms.room:id,room_number,flat_name,building_id',
    //         'activeBookedRooms.room.building:id,name',
    //         'activeBookedRooms.partition:id,partition_name',

    //         // BOOKED ROOMS
    //         'bookedRooms:id,booking_id,room_id,partition_id,booked_for,fare,status',
    //         'bookedRooms.room:id,room_number,flat_name,building_id',
    //         'bookedRooms.room.building:id,name',
    //         'bookedRooms.partition:id,partition_name',

    //         'bookedRooms.room.roomType:id,name',

    //         // SERVICES
    //         'usedPremiumService.room',
    //         'usedPremiumService.premiumService',

    //         // ADMIN
    //         'createdBy:id,first_name,last_name',

    //         // PAYMENTS
    //         'payments'
    //     ])->findOrFail($id);

    //     $pageTitle = 'Booking Details';
    //     $total_days = count($booking->bookedRooms->groupBy('booked_for'));
    //     return view('admin.booking.checkout', compact('pageTitle', 'booking', 'total_days'));
    // }

    public function checkOut($id)
    {
        $booking = Booking::active()->with('payments')->withSum('usedPremiumService', 'total_amount')->findOrFail($id);

        if ($booking->check_out > now()->toDateString()) {
            $notify[] = ['error', 'Checkout date for this booking is greater than now'];
            return back()->withNotify($notify);
        }

        $due = getAmount($booking->total_amount - $booking->paid_amount);

        if ($due > 0) {
            $notify[] = ['error', 'The guest should pay the payable amount first'];
            return back()->withNotify($notify);
        }

        if ($due < 0) {
            $notify[] = ['error', 'Refund the refundable amount to the guest first'];
            return back()->withNotify($notify);
        }

        $booking->createActionHistory('checked_out');

        $booking->activeBookedRooms()->update(['status' => Status::BOOKING_CHECKOUT]);
        $booking->status = Status::BOOKING_CHECKOUT;
        $booking->checked_out_at = now();

        $booking->save();

        $notify[] = ['success', 'Booking checked out successfully'];
        return redirect()->route('admin.booking.all')->withNotify($notify);
    }

    public function premiumServiceDetail($id)
    {
        $booking = Booking::where('id', $id)->firstOrFail();
        $services = UsedPremiumService::where('booking_id', $id)->with('premiumService', 'room', 'admin')->paginate(getPaginate());
        $pageTitle = 'Service Details - ' . $booking->booking_number;
        return view('admin.booking.service_details', compact('pageTitle', 'services'));
    }

    public function generateInvoice(Request $request, $bookingId)
    {
        $extensionId = $request->get('extension_id');

        // Base load for Tenant & Booking
        $booking = Booking::with([
            'tenant:id,tenant_name,emirates_id,email,phone as mobile',
            'room.building'
        ])->findOrFail($bookingId);

        $data = ['booking' => $booking];

        if ($extensionId) {
            // Fetch specific extension data
            $extension = Extend::findOrFail($extensionId);
            $data['extension'] = $extension;
            $view = 'partials.invoice_extension'; // New view for extensions
        } else {
            // Existing logic for main invoice
            $data['payments'] = RentPayment::where('booking_id', $bookingId)->latest()->get();
            $view = 'partials.invoice';
        }

        $pdf = PDF::loadView($view, $data)
            ->setPaper('a5', 'landscape')
            ->setOption(['tempDir' => public_path(), 'chroot' => public_path(), 'isRemoteEnabled' => true]);

        return $pdf->stream(($extensionId ? 'Extension_' : 'Booking_') . $booking->booking_number . '.pdf');
    }

    protected function receivePayment($booking, $receivingAmount)
    {
        $this->deposit($booking, $receivingAmount);
        $booking->createPaymentLog($receivingAmount, 'RECEIVED');
        $booking->createActionHistory('payment_received');
        $booking->paid_amount += $receivingAmount;
        $booking->save();

        $notify[] = ['success', 'Payment received successfully'];
        return back()->withNotify($notify);
    }

    protected function returnPayment($booking, $receivingAmount)
    {
        $booking->createPaymentLog($receivingAmount, 'RETURNED');
        $booking->createActionHistory('payment_returned');

        $booking->paid_amount -= $receivingAmount;
        $booking->save();

        $notify[] = ['success', 'Payment completed successfully'];
        return back()->withNotify($notify);
    }

    protected function deposit($booking, $payableAmount)
    {
        $data = new Deposit();
        $data->user_id = $booking->tenant_id;
        $data->booking_id = $booking->id;
        $data->admin_id = auth('admin')->id();
        $data->amount = $payableAmount;
        $data->charge = 0;
        $data->final_amo = $payableAmount;
        $data->btc_amo = 0;
        $data->trx = getTrx();
        $data->btc_wallet = "";
        $data->payment_try = 0;
        $data->status = Status::PAYMENT_SUCCESS;
        $data->save();
    }
}
