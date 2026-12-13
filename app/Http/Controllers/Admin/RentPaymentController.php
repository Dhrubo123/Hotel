<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RentPayment;
use App\Models\Lease;

class RentPaymentController extends Controller
{
    public function index()
    {
        $pageTitle = 'Rent Payments';

        $payments = RentPayment::with(['lease.tenant','lease.unit'])
                        ->latest()
                        ->paginate(getPaginate());

        $leases = Lease::where('lease_status','active')->get();

        return view('admin.hotel.rent_payments', compact('pageTitle','payments','leases'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'lease_id' => 'required|exists:leases,id',
            'payment_month' => 'required|string',
            'amount' => 'required|numeric',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:0,1',
        ]);

        // Prevent duplicate payment for same month
        if (!$id) {
            $exists = RentPayment::where('lease_id', $request->lease_id)
                ->where('payment_month', $request->payment_month)
                ->exists();

            if ($exists) {
                return back()->withErrors(['payment_month' => 'Already paid for this month']);
            }
        }

        if ($id) {
            $payment = RentPayment::findOrFail($id);
            $msg = 'Payment updated successfully';
        } else {
            $payment = new RentPayment();
            $msg = 'Payment added successfully';
        }

        $payment->lease_id = $request->lease_id;
        $payment->payment_month = $request->payment_month;
        $payment->amount = $request->amount;
        $payment->payment_date = $request->payment_date;
        $payment->payment_method = $request->payment_method;
        $payment->transaction_id = $request->transaction_id;
        $payment->status = $request->status;

        $payment->save();

        return back()->withNotify([['success', $msg]]);
    }

    public function status($id)
    {
        return RentPayment::changeStatus($id);
    }
}