<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Booking;
use App\Models\Cheque;
use App\Models\ChequeStatus;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Models\RentPayment;
use App\Models\Tenant;
use App\Models\UnitBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChequeController extends Controller
{
    public function index()
    {
        $banks = Bank::latest()->paginate(getPaginate());
        $tenants = Tenant::with([
            'bookings:id,tenant_id,room_id',
            'bookings.room:id,building_id,flat_name,room_number',
            'bookings.room.building:id,name',
        ])->latest()->get();
        $owners = Owner::with(['rooms:id,owner_id,building_id', 'rooms.building:id,name'])
            ->latest()
            ->get();
        $cheques = Cheque::with(['bank', 'tenant', 'owner', 'booking.room.building', 'unitBooking.room.building'])
            ->latest()
            ->paginate(20);
        // dd($cheques);
        // $todayCheques = Cheque::whereDate('pass_date', today())
        //     ->where('status', 'pending')
        //     ->get();

        // $overdueCheques = Cheque::whereDate('pass_date', '<', today())
        //     ->where('status', 'pending')
        //     ->get();

        // $upcomingCheques = Cheque::whereBetween('pass_date', [
        //     today(),
        //     now()->addDays(7)
        // ])
        //     ->where('status', 'pending')
        //     ->get();
        $pageTitle = 'All Cheques';
        return view('admin.accounts.cheques', compact(
            'cheques',
            'banks',
            'owners',
            'tenants',
            'pageTitle',
        ));
    }
    public function save(Request $request, $id = null)
    {
        //dd($request);
        $cheque = $id ? Cheque::findOrFail($id) : new Cheque();

        $request->validate(['type' => 'required|in:tenant,landlord']);
        $isTenant = $request->type === 'tenant';
        $personField = $isTenant ? 'tenant_id' : 'owner_id';
        $referenceField = $isTenant ? 'booking_id' : 'contract_id';
        $selection = $request->validate([
            $personField => $isTenant ? 'required|integer|exists:tenants,id' : 'required|integer|exists:owners,id',
            'cheque_building_id' => 'required|integer',
            'cheque_room_id' => 'required|integer',
            $referenceField => 'required|integer',
        ]);
        $booking = ($isTenant ? Booking::query() : UnitBooking::query())
            ->whereKey($selection[$referenceField])
            ->where($personField, $selection[$personField])
            ->where('room_id', $selection['cheque_room_id'])
            ->whereHas('room.building', fn ($building) => $building->whereKey($selection['cheque_building_id']))
            ->first();
        if (!$booking) {
            $message = $isTenant ? 'Select a booking for the chosen tenant, building and flat/unit.'
                : 'Select a contract for the chosen landlord, building and flat/unit.';
            throw ValidationException::withMessages([$referenceField => $message]);
        }

        // 2. Handle the file upload if a file is present in the request
        if ($request->hasFile('image')) {
            // Ensure you have a 'cheque' path and size defined in your file path helper
            $cheque->image = fileUploader(
                $request->image,
                getFilePath('cheque'),
                getFileSize('cheque'),
                $cheque->image
            );
        }

        // 3. Update or set the attributes
        $cheque->booking_id       = $booking->id;
        $cheque->cheque_number    = $request->cheque_number ?? null;
        $cheque->amount           = $request->amount;
        $cheque->bank_id          = $request->bank_id ?? null;
        $cheque->given_date       = $request->given_date;
        $cheque->date             = $request->given_date;
        $cheque->type             = $request->type; // tenant / landlord
        $cheque->tenant_id        = $isTenant ? $selection[$personField] : null;
        $cheque->landlord_id      = $isTenant ? null : $selection[$personField];
        $cheque->status           = $request->status ?? 'pending';
        $cheque->transaction_type = 'cheque';

        // 4. Save the instance
        $cheque->save();

        // STATUS LOG
        ChequeStatus::create([
            'cheque_id' => $cheque->id,
            'date'      => $request->given_date,
            'status'    => $request->status ?? 'pending',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. ACCOUNT TRANSACTION (ONLY BANK TRANSFER)
        |--------------------------------------------------------------------------
        */
        // if ($isTransfer) {

        //     $acc = new AccountTransaction();
        //     if ($request->type == 'tenant') {
        //         // Tenant Credit
        //             $acc->cheque_number = NULL;
        //             $acc->account_id    = $request->bank_id;
        //             $acc->booking_id    = $request->booking_id ?? NULL;
        //             $acc->tenant_id     = $request->tenant_id ?? NULL;
        //             $acc->landlord_id   = NULL;
        //             $acc->created_by    = auth()->guard('admin')->id();
        //             $acc->trxn_id       = $request->trxn_id ?? NULL;
        //             $acc->given_date    = $request->given_date;
        //             $acc->clearing_date = $request->given_date;
        //             $acc->note = 'Payment Recieved for Booking through Bank Transfer';
        //             // Money IN
        //             $acc->debit = $request->amount;
        //             $acc->credit = 0;
        //             $acc->head_type = 'E'; // Expense

        //             $acc->save();

        //         // Manager Debit
        //         $acc->cheque_number = NULL;
        //         $acc->account_id    = $request->bank_id;
        //         $acc->booking_id    = $request->booking_id ?? NULL;
        //         $acc->tenant_id     = NULL;
        //         $acc->landlord_id   = NULL;
        //         $acc->created_by    = auth()->guard('admin')->id();
        //         $acc->trxn_id       = $request->trxn_id ?? NULL;
        //         $acc->given_date    = $request->given_date;
        //         $acc->clearing_date = $request->given_date;
        //         $acc->note = 'Payment Recieved for Booking through Bank Transfer';
        //         // Money OUT
        //         $acc->debit = 0;
        //         $acc->credit = $request->amount;
        //         $acc->head_type = 'I'; // Income
        //         $acc->save();

        //         // 2. Update Booking Paid Amount
        //         $booking = Booking::findOrFail($request->booking_id);
        //         $booking->paid_amount += $request->amount;
        //         $booking->save();
        //     } else {
        //         // Manager Debit
        //         $acc->cheque_number = NULL;
        //         $acc->account_id    = $request->bank_id;
        //         $acc->booking_id    = $request->booking_id ?? NULL;
        //         $acc->tenant_id     = NULL;
        //         $acc->landlord_id   = NULL;
        //         $acc->created_by    = auth()->guard('admin')->id();
        //         $acc->trxn_id       = $request->trxn_id ?? NULL;
        //         $acc->given_date    = $request->given_date;
        //         $acc->clearing_date = $request->given_date;
        //         $acc->note = 'Payment Recieved for Booking through Bank Transfer';
        //         // Money IN
        //         $acc->debit = $request->amount;
        //         $acc->credit = 0;
        //         $acc->head_type = 'E'; // Expense
        //         $acc->save();

        //         // Landlord Credit
        //         $acc->cheque_number = NULL;
        //         $acc->account_id    = $request->bank_id;
        //         $acc->booking_id    = $request->booking_id ?? NULL;
        //         $acc->tenant_id     = NULL;
        //         $acc->landlord_id   = $request->owner_id ?? NULL;
        //         $acc->created_by    = auth()->guard('admin')->id();
        //         $acc->trxn_id       = $request->trxn_id ?? NULL;
        //         $acc->given_date    = $request->given_date;
        //         $acc->clearing_date = $request->given_date;
        //         $acc->note = 'Payment Recieved for Booking through Bank Transfer';
        //         // Money OUT
        //         $acc->debit = 0;
        //         $acc->credit = $request->amount;
        //         $acc->head_type = 'I'; // Income
        //         $acc->save();
        //         $booking = UnitBooking::findOrFail($request->booking_id);
        //         $booking->paid_amount += $request->amount;
        //         $booking->save();
        //     }
        // }

        /*
        |--------------------------------------------------------------------------
        | 3. PAYMENT ENTRY (TENANT = MONEY IN)
        |--------------------------------------------------------------------------
        */
        if ($request->type == 'tenant') {

            $payment_log = PaymentLog::create([
                'booking_id'       => $booking->id,
                'amount'          => $request->amount,
                'type'            => 'TENANT_PAYMENT',
                'payment_method'  => "Bank",
                'account_id'      => $request->bank_id,
                'cheque_number'   => $request->cheque_number,
                'transaction_id'  => NULL,
                'admin_id'        => auth()->guard('admin')->id(),
            ]);


            $rent_payment = RentPayment::create([
                'booking_id'       => $booking->id,
                'payment_month'   => now()->format('Y-m'),
                'amount'          => $request->amount,
                'payment_date'    => $request->given_date,
                'payment_type'    => "Bank",
                'account_id'      => $request->bank_id,
                'cheque_number'   => $request->cheque_number,
                'transaction_id'  => null,
                'status'          => 1,
            ]);
        } else {

            PaymentLog::create([
                'booking_id'       => $booking->id,
                'amount'          => $request->amount,
                'type'            => 'LANDLORD_PAYMENT',
                'payment_method'    => "Bank",
                'account_id'      => $request->bank_id,
                'cheque_number'   => $request->cheque_number,
                'transaction_id'  => null,
                'admin_id'        => auth()->guard('admin')->id(),
            ]);

            Payment::create([
                'booking_id'       => $booking->id,
                'room_id'          => $booking->room_id,
                'owner_id'        => $request->owner_id,
                'received_date'   => $request->given_date,
                'month'           => now()->format('F'),
                'year'            => now()->year,
                'payment_type'    => "Bank",
                'receipt_account' => $request->bank_id,
                'cheque_number'   => $request->cheque_number,
                'amount'          => $request->amount,
                'voucher_no'      => uniqid('VCH-'),
                'note'            => 'Auto generated payment',
            ]);
        }



        return back()->with('success', 'Insert Data');
    }


    public function status(Request $request, $id)
    {
        // dd($cheque->type);
        //Change Cheque Data
        $cheque = Cheque::findOrFail($id);
        // dd($cheque->type);
        // dd($cheque);
        $cheque->status = $request->status;
        $cheque->save();

        // Change Status in Cheque Status Table
        $c_status = new ChequeStatus();
        $c_status->cheque_id = $cheque->id;
        $c_status->date = $request->date;
        $c_status->status = $request->status;
        $c_status->save();


        if ($request->status == 'cleared') {

            if ($cheque->type == 'tenant') {
                $booking = Booking::where('id', $request->booking_id)->first();
                //-----------------------------------------------------------------
                // CASE 1: TENANT CHEQUE CLEARED (Money enters Hotel Bank Account)
                //-----------------------------------------------------------------

                // Entry A: Debit the Hotel's Bank Account (Increases Bank Asset Report)
                $acc = new AccountTransaction();
                $acc->cheque_number = $cheque->cheque_number;
                $acc->account_id    = $request->bank_id;

                $acc->booking_id    = $cheque->booking_id;
                $acc->tenant_id     = null;
                $acc->landlord_id   = null;

                $acc->debit         = $cheque->amount;
                $acc->credit        = 0;

                $acc->head_type     = 'A'; // BANK ASSET
                $acc->note          = 'Cheque cleared - Bank IN';
                $acc->status        = 1;
                $acc->save();

                // Entry B: Credit the Tenant's Ledger (Reduces the Tenant's outstanding debt)
                $acc = new AccountTransaction();
                $acc->cheque_number = $cheque->cheque_number;
                $acc->booking_id    = $cheque->booking_id;
                $acc->tenant_id     = $booking->tenant_id;

                $acc->debit         = 0;
                $acc->credit        = $cheque->amount;

                $acc->head_type     = 'R'; // RECEIVABLE (IMPORTANT FIX)
                $acc->note          = 'Tenant payment cleared';
                $acc->status        = 1;
                $acc->save();

                // Update the operational rent table status flag
                $rent_payment = RentPayment::where('booking_id', $cheque->booking_id)
                    ->where('cheque_number', $cheque->cheque_number)
                    ->first();
                if ($rent_payment) {
                    $rent_payment->status = 1; // Mark as successfully paid
                    $rent_payment->save();
                }
            } else {
                $booking = UnitBooking::where('id', $request->booking_id)->first();
                //-----------------------------------------------------------------
                // CASE 2: LANDLORD CHEQUE CLEARED (Money leaves Hotel Bank Account)
                //-----------------------------------------------------------------

                // Entry A: Debit Landlord Profile (Reduces the Hotel's debt toward them)
                $acc = new AccountTransaction();
                $acc->cheque_number = $cheque->cheque_number;
                $acc->booking_id    = $cheque->booking_id;
                $acc->landlord_id   = $booking->owner_id;

                $acc->debit         = $cheque->amount;
                $acc->credit        = 0;
                $acc->transaction_date = date('Y-m-d');

                $acc->head_type     = 'P'; // PAYABLE (IMPORTANT FIX)
                $acc->note          = 'Landlord Payment Cleared';
                $acc->status        = 1;
                $acc->save();

                // Entry B: Credit Hotel Bank Account (Decreases Bank Asset Report)
                $acc = new AccountTransaction();
                $acc->cheque_number = $cheque->cheque_number;
                $acc->account_id    = $request->bank_id;

                $acc->debit         = 0;
                $acc->credit        = $cheque->amount;
                $acc->transaction_date = date('Y-m-d');

                $acc->head_type     = 'A'; // BANK
                $acc->note          = 'Bank Payment to Landlord Cleared';
                $acc->status        = 1;
                $acc->save();

                // Update the corporate payout voucher status flag
                $payment = Payment::where('booking_id', $cheque->booking_id)->first();
                if ($payment) {
                    $payment->status = 1; // Cleared
                    $payment->save();
                }
            }
            // Update main tracking registries
            $cheque->status = 'cleared';
            $cheque->save();
            ChequeStatus::create([
                'cheque_id' => $cheque->id,
                'date'      => now(),
                'status'    => 'cleared'
            ]);
        } else {
            $cheque->status = 'bounced';
            $cheque->save();
            ChequeStatus::create([
                'cheque_id' => $cheque->id,
                'date'      => now(),
                'status'    => 'bounced'
            ]);
        }
        return back()->with('success', 'Status updated');
    }
    public function getTenantBookings(Request $request, $tenantId)
    {
        $currentBooking = Cheque::whereKey($request->integer('cheque_id'))
            ->where('type', 'tenant')->where('tenant_id', $tenantId)->value('booking_id');
        $bookings = $this->propertyOptions(Booking::where('tenant_id', $tenantId), $currentBooking, 'booking_number');

        return response()->json(['bookings' => $bookings]);
    }

    private function propertyOptions(Builder $query, ?string $currentBooking, string $numberColumn): Collection
    {
        return $query
            ->whereHas('room.building')
            ->where(function ($query) use ($currentBooking) {
                $query->where('payment_status', 'unpaid');
                if ($currentBooking) {
                    $query->orWhere('id', $currentBooking);
                }
            })
            ->with('room.building')
            ->get(['id', $numberColumn, 'room_id'])
            ->map(fn ($booking) => [
                'id' => $booking->id,
                $numberColumn => $booking->{$numberColumn},
                'room_id' => $booking->room_id,
                'room_name' => $booking->room->flat_name ?: $booking->room->room_number,
                'building_id' => $booking->room->building->id,
                'building_name' => $booking->room->building->name,
            ]);

    }
    public function getBookingDue($id)
    {
        $booking = Booking::findOrFail($id);

        $total =
            $booking->booking_fare +
            $booking->tax_charge +
            $booking->service_cost +
            $booking->extra_charge +
            $booking->cancellation_fee -
            $booking->extra_charge_subtracted;

        $due = $total - $booking->paid_amount;

        return response()->json([
            'due' => $due
        ]);
    }
    public function getOwnerBookings(Request $request, $ownerId)
    {
        $currentContract = Cheque::whereKey($request->integer('cheque_id'))
            ->where('type', 'landlord')->where('landlord_id', $ownerId)->value('booking_id');
        $bookings = $this->propertyOptions(UnitBooking::where('owner_id', $ownerId), $currentContract, 'contract_number');

        return response()->json([
            'bookings' => $bookings
        ]);
    }
    public function getOwnerBookingDue($id)
    {
        $booking = UnitBooking::findOrFail($id);
        $due = $booking->total_amount - $booking->paid_amount;

        return response()->json([
            'due' => $due
        ]);
    }
}
