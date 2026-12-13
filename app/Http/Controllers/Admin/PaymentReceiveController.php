<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\IncomeBill;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

class PaymentReceiveController extends Controller
{
    public function index()
    {
        $pageTitle = 'Payment Received';
        $buildings = Building::active()->get();

        // Fetch history of received payments
        $payments = Payment::with(['building', 'tenant', 'incomeBill'])
            ->latest()
            ->paginate(getPaginate());

        return view('admin.payment.index', compact('pageTitle', 'buildings', 'payments'));
    }

    // This handles the Modal Submission
    public function store(Request $request)
    {
        $request->validate([
            'received_date'   => 'required|date',
            'building_id'     => 'required',
            'tenant_id'       => 'required',
            'payment_type'    => 'required',
            'receipt_account' => 'required',
            'amount'          => 'required|numeric|gt:0',
            'income_bill_id'  => 'required' // The "Reference Bill" from your modal
        ]);

        $payment = new Payment();
        $payment->building_id     = $request->building_id;
        $payment->tenant_id       = $request->tenant_id;
        $payment->income_bill_id  = $request->income_bill_id;
        $payment->received_date   = $request->received_date;
        $payment->month           = date('F', strtotime($request->received_date));
        $payment->year            = date('Y', strtotime($request->received_date));
        $payment->payment_type    = $request->payment_type;
        $payment->receipt_account = $request->receipt_account;
        $payment->amount          = $request->amount;
        $payment->voucher_no      = $request->voucher_no ?? getTrx(); // Generate if empty
        $payment->save();

        // 🔥 IMPORTANT: Update the Income Bill status to Paid
        $bill = IncomeBill::find($request->income_bill_id);
        if ($bill) {
            $bill->status = 1; // Mark as Paid
            $bill->save();
        }

        $notify[] = ['success', 'Payment recorded and bill updated'];
        return back()->withNotify($notify);
    }
}
