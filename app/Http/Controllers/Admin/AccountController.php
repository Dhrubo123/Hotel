<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Booking;
use App\Models\Cheque;
use App\Models\ChequeStatus;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Models\RentPayment;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\UnitBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class AccountController extends Controller
{
    public function bookingPayments(Request $request)
    {
        $pageTitle = "Booking Payment Overview";
        $tenants = Tenant::active()->orderBy('tenant_name')->get();
        $banks = Bank::active()->orderBy('name')->get();

        $query = Booking::with(['tenant', 'rentPayments']);

        // --- FILTERS ---
        // 1. Tenant Filter
        if ($request->tenant_id) {
            $query->where('tenant_id', $request->tenant_id);
        }

        // 2. Date Range Filter
        if ($request->start_date && $request->end_date) {
            $start = \Carbon\Carbon::parse($request->start_date)->startOfDay();
            $end = \Carbon\Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }

        // 3. Payment Method Filter (Filters bookings that have at least one payment with this method)
        if ($request->method) {
            $query->whereHas('rentPayments', function ($q) use ($request) {
                $q->where('payment_method', $request->method);
            });
        }

        // 4. Payment Status Filter
        // Note: We use a raw select/having or filter the collection for accuracy
        $bookings = $query->latest()->get()->filter(function ($booking) use ($request) {
            $total = $booking->booking_fare;
            $paid = $booking->paid_amount;

            $booking->total_bill = $total; // Append for display
            $booking->due_amount = $total - $paid;

            // Logic for status tagging
            if ($paid >= $total) {
                $booking->payment_status = 'paid';
            } elseif ($paid > 0 && $paid < $total) {
                $booking->payment_status = 'partial';
            } else {
                $booking->payment_status = 'unpaid';
            }

            // Apply status filter if selected
            if ($request->status) {
                return $booking->payment_status == $request->status;
            }

            return true;
        });
        //dd($bookings);
        return view('admin.accounts.tenant_payments', compact('banks', 'pageTitle', 'bookings', 'tenants'));
    }
    public function storeBookingPayment(Request $request)
    {
        $request->validate([
            'booking_id'    => 'required',
            'amount'        => 'required|numeric|gt:0',
            'method'        => 'required|in:Cash,Bank',
            'payment_month' => 'nullable',

            // Conditional validation: required only if 'method' is 'Bank'
            'bank_account'  => 'required_if:method,Bank',
            'cheque_number' => 'required_if:method,Bank',
        ], [
            // Custom error messages for better user experience
            'bank_account.required_if'  => 'Please select a bank account for bank transactions.',
            'cheque_number.required_if' => 'The cheque number is required for bank payments.',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        \DB::transaction(function () use ($request, $booking) {
            // 1. Create Rent Payment Record
            $payment = new RentPayment();
            $payment->booking_id = $booking->id;
            $payment->amount = $request->amount;
            $payment->payment_month = date('n', strtotime(now()));
            $payment->payment_date = now();
            $payment->payment_method = $request->method;
            $payment->account_id = $request->method == "Cash" ? NULL : $request->bank_account;
            $payment->cheque_number = $request->method == "Cash" ? NULL : $request->cheque_number;
            $payment->transaction_id = $request->method == 'Cash' ? NULL : 'TRX' . strtoupper(Str::random(10));
            $payment->status = $request->method == 'Cash' ? 1 : 0; // Mark as Paid
            $payment->save();


            // 2. Update Booking Paid Amount
            $booking->paid_amount += $request->amount;
            $booking->save();

            // 3. Create Audit Log
            $log = new PaymentLog();
            $log->booking_id = $booking->id;
            $log->amount = $request->amount;
            $log->type = 'RECEIVED';
            $log->payment_method = $request->method;
            $log->account_id = $request->bank_account;
            $log->tenant_id      = $booking->tenant_id;
            $log->cheque_number = $request->method == "Cash" ? NULL : $request->cheque_number;
            $log->admin_id = auth()->guard('admin')->id();
            $log->save();

            /*
            |--------------------------------------------------------------------------
            | 1. CHEQUE MODULE (ONLY TRACKING)
            |--------------------------------------------------------------------------
            */
            if ($request->method != "Cash") {

                /*
                |--------------------------------------------------------------------------
                | 1. CHEQUE MODULE (ONLY TRACKING)
                |--------------------------------------------------------------------------
                */
                $cheque = Cheque::create([
                    'booking_id'       => $booking->id ?? null,
                    'cheque_number'    => $request->cheque_number ?? null,
                    'amount'           => $request->amount,
                    'bank_id'          => $request->bank_account,
                    'given_date'       => $request->given_date ?? Carbon::now(),
                    'date'             => Carbon::now(),
                    'type'             => 'tenant',
                    'tenant_id'        => $booking->tenant_id ?? null,
                    'landlord_id'      => null,
                    'status'           => 'pending',
                    'transaction_type' => 'cheque',
                ]);

                ChequeStatus::create([
                    'cheque_id' => $cheque->id,
                    'date'      => Carbon::now(),
                    'status'    => 'pending'
                ]);
            }
            /*
            |--------------------------------------------------------------------------
            | 2. LEDGER ENTRY - TENANT PAYMENT (COMMON FOR CASH + BANK)
            |--------------------------------------------------------------------------
            */
            if ($request->method == 'Cash') {
                $tenant_details = Tenant::where('id', $booking->tenant_id)->first();

                AccountTransaction::create([
                    'booking_id'       => $booking->id,
                    'tenant_id'        => $booking->tenant_id,

                    'transaction_date' => date('Y-m-d'),
                    'created_by'       => auth()->guard('admin')->id(),

                    'debit'            => 0,
                    'credit'           => $request->amount,

                    'head_type'        => 'A', // Asset (Tenant reduces liability)

                    'note'             => 'Tenant Payment Received for Booking ' . $booking->booking_no,
                ]);

                // ENTRY 2: CASH / BANK INFLOW
                AccountTransaction::create([
                    'booking_id'       => $booking->id,
                    'tenant_id'        => null,

                    'transaction_date' => date('Y-m-d'),
                    'created_by'       => auth()->guard('admin')->id(),

                    'account_id'       => $request->method === 'Cash' ? NULL : $request->bank_account,

                    'debit'            => $request->amount,
                    'credit'           => 0,

                    'head_type'        => 'A', // Cash/Bank Asset

                    'note'             => $request->method === 'Cash'
                        ? 'Cash ' . $request->amount . '  Received from Tenant'
                        : 'Bank Payment ' . $request->amount . ' Received from Tenant',
                ]);
            }
            // Sending Mail
            $tenant = Tenant::findOrFail($booking->tenant_id);

            $paymentData = [
                'amount'         => $request->amount,
                'method'         => $request->method == 'Cash' ? 'Cash' : 'Bank (Cheque/Transfer)',
                'booking_number' => $booking->booking_number,
                'tenant_name'    => $tenant->tenant_name,
                'date'           => now()->format('d M, Y h:i A')
            ];

            // $status = Mail::to($tenant->email)->send(new WelcomeMail($paymentData));
        });
        return back()->withNotify(['success', 'Payment of ' . showAmount($request->amount) . ' received successfully.'])
            ->with('invoice_booking_id', $booking->id);

        return back()->withNotify(['success', 'Payment of ' . showAmount($request->amount) . ' received successfully.']);
    }
    public function ownerPayments(Request $request)
    {
        $pageTitle = "Owner Contract Payments";

        $owners = Owner::active()
            ->orderBy('owner_name')
            ->get();

        $banks = Bank::active()
            ->orderBy('name')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | BASE QUERY
    |--------------------------------------------------------------------------
    */
        $query = UnitBooking::with([
            'owner:id,owner_name',
            'room:id,flat_name'
        ]);

        /*
    |--------------------------------------------------------------------------
    | FILTER: OWNER
    |--------------------------------------------------------------------------
    */
        if ($request->owner_id) {
            $query->where('owner_id', $request->owner_id);
        }

        /*
    |--------------------------------------------------------------------------
    | GET BOOKINGS
    |--------------------------------------------------------------------------
    */
        $contracts = $query->latest()->get();

        /*
    |--------------------------------------------------------------------------
    | MAP CALCULATIONS
    |--------------------------------------------------------------------------
    */
        $contracts = $contracts->map(function ($contract) {

            // TOTAL CONTRACT AMOUNT
            $contract->total_bill = $contract->total_amount;

            /*
        |--------------------------------------------------------------------------
        | PAID AMOUNT (OWNER PAYMENTS ONLY)
        |--------------------------------------------------------------------------
        */
            $paid = Payment::where('owner_id', $contract->owner_id)
                ->where('room_id', $contract->room_id)
                ->sum('amount');

            $contract->paid_amount = $paid;

            /*
        |--------------------------------------------------------------------------
        | DUE AMOUNT
        |--------------------------------------------------------------------------
        */
            $contract->due_amount = $contract->total_amount - $paid;

            /*
        |--------------------------------------------------------------------------
        | PAYMENT STATUS
        |--------------------------------------------------------------------------
        */
            if ($paid >= $contract->total_amount) {
                $contract->payment_status = 'paid';
            } elseif ($paid > 0) {
                $contract->payment_status = 'partial';
            } else {
                $contract->payment_status = 'unpaid';
            }

            return $contract;
        });

        /*
    |--------------------------------------------------------------------------
    | STATUS FILTER (AFTER MAP)
    |--------------------------------------------------------------------------
    */
        if ($request->status) {
            $contracts = $contracts->filter(function ($item) use ($request) {
                return $item->payment_status === $request->status;
            })->values();
        }

        /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */
        // dd($contracts);
        return view('admin.accounts.owner_payments', compact(
            'pageTitle',
            'contracts',
            'owners',
            'banks'
        ));
    }

    public function storeOwnerPayment(Request $request)
    {
        // dd($request);
        $request->validate([
            'booking_id'    => 'required|exists:unit_bookings,id',
            'amount'        => 'required|numeric|gt:0',
            'method'        => 'required|in:Cash,Bank',
            'payment_month' => 'nullable',

            // Conditional validation: required only if 'method' is 'Bank'
            'bank_account'  => 'required_if:method,Bank',
            'cheque_number' => 'required_if:method,Bank',
        ], [
            // Custom error messages for better user experience
            'bank_account.required_if'  => 'Please select a bank account for bank transactions.',
            'cheque_number.required_if' => 'The cheque number is required for bank payments.',
        ]);

        $booking = UnitBooking::findOrFail($request->booking_id);
        //dd($booking);
        \DB::transaction(function () use ($request, $booking) {
            $payment = new Payment();
            $payment->room_id    = $booking->room_id;
            $payment->booking_id = $booking->id;
            $payment->owner_id      = $booking->owner_id; // Using tenant_id column as Owner ID mapping [cite: 2323]
            $payment->amount         = $request->amount;
            $payment->payment_type   = $request->bank_account ? 'Bank' : 'Cash';
            $payment->month          = now()->format('n');
            $payment->year           = now()->format('Y');
            $payment->received_date  = now();
            $payment->cheque_number = $request->cheque_number;
            $payment->status  = ($request->method == 'Bank') ? 0 : 1;
            $payment->voucher_no     = 'VCH-' . strtoupper(Str::random(8));
            $payment->receipt_account = ($request->method == 'Bank') ? $request->bank_account : 'Cash';
            $payment->save();
            // 2. Update Booking Paid Amount
            $booking->paid_amount += $request->amount;
            $booking->save();
            // Track who collected the payment
            $log = new PaymentLog();
            $log->booking_id = $booking->id;
            $log->amount = $request->amount;
            $log->owner_id      = $booking->owner_id;
            $log->type = 'PAID';
            $log->payment_method = $request->method;
            $log->account_id = $request->bank_account;
            $log->cheque_number = $request->cheque_number;
            $log->admin_id = auth()->guard('admin')->id();
            $log->save();
            // Insert Data Into Cheque Module
            if ($request->method != 'Cash') {

                // =========================================================
                // 1. CHEQUE LOG (NO LEDGER IMPACT YET - PENDING)
                // =========================================================
                $cheque = Cheque::create([
                    'booking_id'       => $booking->id ?? null,
                    'cheque_number'    => $request->cheque_number ?? null,
                    'amount'           => $request->amount,
                    'bank_id'          => $request->bank_account,
                    'given_date'       => $request->given_date ?? Carbon::now(),
                    'date'             => Carbon::now(),
                    'type'             => 'landlord',
                    'tenant_id'        => null,
                    'landlord_id'      => $booking->owner_id ?? null,
                    'status'           => 'pending',
                    'transaction_type' => 'cheque',
                ]);

                ChequeStatus::create([
                    'cheque_id' => $cheque->id,
                    'date'      => Carbon::now(),
                    'status'    => 'pending'
                ]);
            }

            if ($request->method == 'Cash') {

                $landlord = Owner::find($booking->owner_id);

                // =========================================================
                // 1. LANDLORD LIABILITY / EXPENSE REDUCTION ENTRY
                // =========================================================
                $acc = new AccountTransaction();
                $acc->booking_id    = $booking->id;
                $acc->landlord_id   = $booking->owner_id;
                $acc->account_id    = null;
                $acc->cheque_number = null;
                $acc->debit         = $request->amount;
                $acc->credit        = 0;
                $acc->head_type     = 'E'; // EXPENSE (Landlord payable reduction)
                $acc->note          = 'Landlord payment of ' . $request->amount .
                    ' for contract ' . $booking->contract_number .
                    ' to ' . ($landlord->owner_name ?? '');
                $acc->created_by    = auth()->guard('admin')->id();
                $acc->transaction_date = date('Y-m-d');
                $acc->status        = 1;
                $acc->save();


                // =========================================================
                // 2. CASH / BANK OUTFLOW ENTRY
                // =========================================================
                $acc = new AccountTransaction();
                $acc->booking_id    = $booking->id;
                $acc->account_id    = NULL; // CASH VAULT
                $acc->landlord_id   = null;
                $acc->tenant_id     = null;
                $acc->cheque_number = null;
                $acc->created_by    = auth()->guard('admin')->id();
                $acc->debit         = 0;
                $acc->credit        = $request->amount;
                $acc->head_type     = 'A'; // CASH ASSET REDUCTION
                $acc->note          = 'Cash paid to landlord ' .
                    ($landlord->owner_name ?? '') .
                    ' for contract ' . $booking->contract_number;
                $acc->transaction_date = date('Y-m-d');
                $acc->status        = 1;
                $acc->save();
            }
        });

        return back()->withNotify(['success', 'Payment recorded and associated with building.']);
    }
    public function tenantPaymentHistory($bookingId)
    {
        $pageTitle = "Tenant Payment History";

        $booking = Booking::with('tenant')->findOrFail($bookingId);

        $payments = RentPayment::where('booking_id', $bookingId)
            ->latest()
            ->get();

        return view('admin.reports.tenant_payment_history', compact(
            'pageTitle',
            'booking',
            'payments'
        ));
    }

    public function tenantPaymentHistoryPdf($bookingId)
    {
        $pageTitle = "Tenant Payment History";

        $booking = Booking::with('tenant')->findOrFail($bookingId);

        $payments = RentPayment::where('booking_id', $bookingId)
            ->latest()
            ->get();
        // 3. Fetch Company Info
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;


        $pdf = Pdf::loadView(
            'admin.reports.pdf.tenant_payment_history',
            compact('pageTitle', 'booking',  'companyInfo', 'payments')
        );

        return $pdf->stream('tenant-payment-history.pdf');
    }
    public function tenantPaymentReceiptPdf($bookingId)
    {

        $pageTitle = "Tenant Payment History";
        // dd($bookingId, Booking::find($bookingId));
        // 1. Eager load everything needed for the design (Tenant, Rooms, Building)
        $payments = RentPayment::where('id', $bookingId)
            ->latest()
            ->get();
        // dd($payments);
        $booking = Booking::with([
            'tenant',
            'activeBookedRooms.room.building',
            'createdBy'
        ])->findOrFail($payments[0]->booking_id);
        //dd($payments);
        // 2. Geet payment history
        $payments = RentPayment::where('id', $bookingId)
            ->latest()
            ->get();
        //  dd($booking);
        // 3. Fetch Company Info
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        // 4. Load View and FORCE A5 Landscape
        $pdf = Pdf::loadView(
            'partials.money_receipt_tenant',
            compact('pageTitle', 'booking', 'companyInfo', 'payments')
        )->setPaper('a5', 'landscape'); // IMPORTANT for the design I gave you

        return $pdf->stream("Receipt_{$booking->booking_number}.pdf");
    }



    public function ownerPaymentHistory($bookingId)
    {
        $pageTitle = "Owner Payment History";

        $booking = UnitBooking::with('owner')->findOrFail($bookingId);

        $payments = Payment::with('bank')->where('booking_id', $bookingId)
            ->latest()
            ->get();

        return view('admin.reports.owner_payment_history', compact(
            'pageTitle',
            'booking',
            'payments'
        ));
    }

    public function ownerPaymentHistoryPdf($bookingId)
    {
        $pageTitle = "Owner Payment History";

        $booking = \App\Models\UnitBooking::with('owner')->findOrFail($bookingId);

        $payments = \App\Models\Payment::where('booking_id', $bookingId)
            ->latest()
            ->get();

        // 1. Fetch Company Info for the PDF Header
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        // 2. Load the PDF
        $pdf = \PDF::loadView(
            'admin.reports.pdf.owner_payment_history',
            compact('pageTitle', 'booking', 'companyInfo', 'payments')
        );

        // 3. Stream to browser (Fixed the typo here)
        return $pdf->stream('owner-payment-history.pdf');
    }

    public function ownerPaymentReceiptPdf($bookingId)
    {
        $pageTitle = "Owner Payment Receipt";
        $payment = Payment::findOrFail($bookingId);
        $payments = Payment::whereKey($payment->id)->get();

        $booking = UnitBooking::with([
            'owner',
            'room.building',
        ])->findOrFail($payment->booking_id);

        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();

        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;

        $pdf = Pdf::loadView(
            'partials.money_receipt_owner',
            compact('pageTitle', 'booking', 'companyInfo', 'payments')
        )->setPaper('a5', 'landscape');

        return $pdf->stream("Owner_Receipt_{$payment->voucher_no}.pdf");
    }

    public function tenantLedger(Request $request)
    {
        $pageTitle = "Tenant Ledger Statement";
        $tenants   = Tenant::active()->orderBy('tenant_name')->get();
        $ledger    = collect([]);

        if ($request->tenant_id) {

            $ledger = AccountTransaction::where('tenant_id', $request->tenant_id)
                ->select(
                    'id',
                    'tenant_id',
                    'given_date',
                    'clearing_date',
                    'payment_method',
                    'cheque_number',
                    'trxn_id',
                    'debit',
                    'credit',
                    'note',
                    'created_at'
                )
                ->orderBy('id', 'asc')

                ->get();
        }
        //dd($ledger);

        return view('admin.accounts.tenant_ledger', compact(
            'pageTitle',
            'ledger',
            'tenants'
        ));
    }

    public function ownerLedger(Request $request)
    {
        $pageTitle = "Owner Ledger Statement";
        $owners    = Owner::active()->orderBy('owner_name')->get();
        $ledger    = collect([]);

        if ($request->owner_id) {

            $ledger = AccountTransaction::where('landlord_id', $request->owner_id)
                ->select(
                    'id',
                    'given_date',
                    'clearing_date',
                    'payment_method',
                    'cheque_number',
                    'trxn_id',
                    'debit',
                    'credit',
                    'note',
                    'created_at'
                )
                ->orderBy('id', 'asc')
                ->get();
        }

        return view('admin.accounts.owner_ledger', compact(
            'pageTitle',
            'ledger',
            'owners'
        ));
    }































    public function tenantPayments(Request $request)
    {
        $pageTitle = "Tenant Rent Payments";
        // Using lease relationship to get tenant details
        $payments = RentPayment::with(['room.tenant', 'room.building'])
            ->when($request->status, function ($q) use ($request) {
                return $q->where('status', $request->status == 'paid' ? 1 : 0);
            })
            ->latest()
            ->paginate(getPaginate());

        return view('admin.accounts.tenant_payments', compact('pageTitle', 'payments'));
    }
    public function receiveRent(Request $request, $id)
    {
        $rent = RentPayment::findOrFail($id);
        $rent->status = 1;
        $rent->payment_date = now();
        $rent->save();

        // Audit Log
        $log = new PaymentLog();
        $log->booking_id = $rent->lease->booking_id; // Relate back to master booking
        $log->amount = $rent->amount;
        $log->type = 'Tenant_Rent_Collection';
        $log->admin_id = auth()->guard('admin')->id(); // TRACK THE COLLECTOR
        $log->save();

        return back()->withNotify(['success', 'Rent collected and logged successfully']);
    }
    public function receiveStore(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'payment_for' => 'required|in:owner,tenant',
            'method' => 'required|in:Cash,Bank',
            'bank_id' => 'required_if:method,Bank'
        ]);

        if ($request->payment_for == 'owner') {
            $payment = Payment::findOrFail($request->id);
            $payment->payment_type = $request->method;
            $payment->receipt_account = ($request->method == 'Cash') ? 'Cash in Hand' : Bank::find($request->bank_id)->name;
            $payment->received_date = now();
            $payment->note = $request->note;
            $payment->save();

            $bookingId = $payment->income_bill_id; // Mapping to your booking link
        } else {
            $payment = RentPayment::findOrFail($request->id);
            $payment->status = 1; // Paid
            $payment->payment_method = $request->method;
            $payment->payment_date = now();
            $payment->transaction_id = 'TRX-' . strtoupper(Str::random(10));
            $payment->save();

            $bookingId = $payment->lease->booking_id;
        }

        // Always log the transaction for accountability
        $log = new PaymentLog();
        $log->booking_id = $bookingId ?? 0;
        $log->amount = $payment->amount;
        $log->type = ($request->payment_for == 'owner') ? 'Owner_Collection' : 'Tenant_Rent';
        $log->admin_id = auth()->guard('admin')->id(); // The admin who handled the cash/bank
        $log->save();

        return back()->withNotify(['success', 'Payment received successfully through ' . $request->method]);
    }
}
