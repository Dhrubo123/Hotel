<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentPayment;
use App\Models\AccountTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class AgentPaymentController extends Controller
{
    // List all payments with filtering
    public function index(Request $request)
    {
        $pageTitle = "Agent Payments";
        $agents = Agent::all();

        // Calculate total earned (commission) and paid for each agent
        $agentsData = Agent::withSum(['commission as total_commission'], 'commission') // Adjust 'commission_amount' to your schema
            ->withSum('agentPayments as total_paid', 'amount')
            ->get();

        return view('admin.agent.payment_index', compact('pageTitle', 'agentsData'));
    }

    // Ledger view: Show Debit/Credit history
    public function ledger(Request $request)
    {
        $pageTitle = "Agent Ledger";
        $agents = Agent::all();
        $ledger = collect();
        $openingBalance = 0;

        if ($request->agent_id) {
            $query = AccountTransaction::where('agent_id', $request->agent_id);

            // 1. Calculate Opening Balance (Everything BEFORE start_date)
            if ($request->start_date) {
                $openingBalance = (clone $query)->whereDate('created_at', '<', $request->start_date)
                    ->sum(\DB::raw('debit - credit'));
            }

            // 2. Fetch Ledger Entries (Within range)
            if ($request->start_date) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            $ledger = $query->orderBy('created_at', 'asc')->get();
        }

        return view('admin.agent.ledger', compact('pageTitle', 'ledger', 'agents', 'openingBalance'));
    }

    public function ledgerPdf(Request $request)
    {
        $agents = Agent::all();
        $ledger = collect();
        $openingBalance = 0;
        // dd($request);
        $agent = null;

        if ($request->agent_id) {

            $agent = Agent::find($request->agent_id);

            $query = AccountTransaction::where('agent_id', $request->agent_id);

            // Opening Balance
            if ($request->start_date) {
                $openingBalance = (clone $query)
                    ->whereDate('transaction_date', '<', $request->start_date)
                    ->sum(\DB::raw('debit - credit'));
            }

            // Date range filter
            if ($request->start_date) {
                $query->whereDate('transaction_date', '>=', $request->start_date);
            }

            if ($request->end_date) {
                $query->whereDate('transaction_date', '<=', $request->end_date);
            }

            $ledger = $query->orderBy('transaction_date', 'asc')->get();
        }

        $pdf = PDF::loadView('admin.agent.ledger_pdf', compact(
            'ledger',
            'agents',
            'openingBalance',
            'agent',
            'request'
        ));

        return $pdf->download('agent-ledger.pdf');
    }

    // Store new payment
    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'amount'   => 'required|numeric|gt:0',
            'method'   => 'required|in:Cash,Bank',
            'bank_account' => 'nullable|integer',
        ]);

        DB::transaction(function () use ($request) {

            /*
        |--------------------------------------------------------------------------
        | 1. SAVE AGENT PAYMENT RECORD
        |--------------------------------------------------------------------------
        */
            $payment = new AgentPayment();
            $payment->agent_id         = $request->agent_id;
            $payment->amount           = $request->amount;
            $payment->payment_type     = $request->method;
            $payment->date             = now();
            $payment->created_by       = auth()->guard('admin')->id();
            $payment->save();

            /*
        |--------------------------------------------------------------------------
        | 2. EXPENSE ENTRY (AGENT COMMISSION COST)
        |--------------------------------------------------------------------------
        */
            AccountTransaction::create([
                'agent_id'         => $request->agent_id,
                'transaction_date' => date('Y-m-d'),
                'created_by'       => auth()->guard('admin')->id(),

                'debit'            => $request->amount,
                'credit'           => 0,

                'head_type'        => 'E', // Expense

                'note'             => 'Agent Commission Expense '. $request->amount.' for Booking',
            ]);

            /*
        |--------------------------------------------------------------------------
        | 3. PAYMENT ENTRY (CASH / BANK IMPACT)
        |--------------------------------------------------------------------------
        */
            AccountTransaction::create([
                'agent_id'         => null,
                'transaction_date' => date('Y-m-d'),
                'created_by'       => auth()->guard('admin')->id(),

                'account_id'       => $request->method === 'Cash' ? NULL : $request->bank_account,

                'debit'            => 0,
                'credit'           => $request->amount,

                'head_type'        => 'A', // Asset movement

                'note'             => $request->method === 'Cash'
                    ? 'Cash paid to agent'
                    : 'Bank Transfer to Agent',
            ]);
        });

        return back()->withNotify(['success', 'Agent payment recorded successfully.']);
    }
}
