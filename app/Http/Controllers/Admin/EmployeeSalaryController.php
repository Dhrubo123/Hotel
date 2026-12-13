<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Cheque;
use App\Models\ChequeStatus;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeePayment;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class EmployeeSalaryController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = "Employee Salary Payment";
        $banks = Bank::get();
        // Default to current month/year if not filtered
        $month = $request->month ?? date('n');
        $year  = $request->year ?? date('Y');

        $targetDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        // Load employees active before or during the targeted payroll month
        $employees = Employee::where('created_at', '<=', $targetDate)
            ->with([
                'salary', // Basic salary profile relationship
                'monthlyPayments' => function ($query) use ($month, $year) {
                    $query->where('month', $month)->where('year', $year);
                }
            ])->get();

        return view('admin.employee.employee_bulk_salary', compact('pageTitle', 'banks', 'employees', 'month', 'year'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'month'          => 'required|integer|between:1,12', // Changed to required since it's used for tracking
            'year'           => 'required|integer',             // Changed to required since it's used for tracking
            'payment_method' => 'required|string|in:Cash,Bank',
            'payments'       => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->payments as $employeeId => $data) {
                // Fetch employee basic info
                $employee = Employee::with('salary')->find($employeeId);
                if (!$employee) {
                    continue;
                }

                $basicSalary = $employee->salary ? $employee->salary : 0; // Assuming salary relation has an 'amount'
                $extraPay    = isset($data['extra_pay']) ? floatval($data['extra_pay']) : 0;
                $cut         = isset($data['cut']) ? floatval($data['cut']) : 0;
                $newPaid     = isset($data['paid_amount']) ? floatval($data['paid_amount']) : 0;

                // Calculate historical payment data for security checks
                $historicalPayments = EmployeePayment::where('employee_id', $employeeId)
                    ->where('month', $request->month)
                    ->where('year', $request->year)
                    ->first();

                $previousPaidTotal = $historicalPayments ? ($historicalPayments->paid_amount - ($historicalPayments->current_batch_paid_placeholder ?? 0)) : 0;
                $totalGrossPayable = $basicSalary + $extraPay - $cut;
                $netDueRemaining   = $totalGrossPayable - $previousPaidTotal;

                // Cumulative update or creation process
                $paymentRecord = EmployeePayment::where([
                    'employee_id' => $employeeId,
                    'month'       => $request->month,
                    'year'        => $request->year
                ])->first() ?? new EmployeePayment();

                $payrollDate = $request->date ? Carbon::parse($request->date) : Carbon::now();

                $paymentRecord->employee_id     = $employeeId;
                $paymentRecord->created_by      = auth()->guard('admin')->id() ?? null;
                $paymentRecord->date            = Carbon::now()->toDateString();
                $paymentRecord->month           = $payrollDate->format('n');
                $paymentRecord->year            = $payrollDate->format('Y');
                $paymentRecord->amount          = $basicSalary;
                $paymentRecord->extra_pay       = $extraPay;
                $paymentRecord->payment_type    = $request->payment_method;
                $paymentRecord->payment_account = $request->payment_method === 'Bank' ? $request->bank_account : null;
                $paymentRecord->cut             = $cut;
                $paymentRecord->paid_amount     = ($paymentRecord->paid_amount ?? 0) + $newPaid;
                $paymentRecord->note            = "Paid via " . ucfirst($request->payment_method);
                $paymentRecord->save();

                // Cheque Entry (Fixed: changed $request->method to $request->payment_method)
                if ($request->payment_method === 'Bank' && $request->cheque_number) {
                    $cheque = new Cheque();
                    $cheque->cheque_number   = $request->cheque_number;
                    $cheque->cheque_date     = $request->given_date;
                    $cheque->amount          = $newPaid; // Use newPaid amount instead of full basic salary for accurate bank tracking
                    $cheque->bank_account_id = $request->bank_account;
                    $cheque->month           = $request->month;
                    $cheque->year            = $request->year;
                    $cheque->save();

                    ChequeStatus::create([
                        'cheque_id'   => $cheque->id,
                        'status'      => 'pending',
                        'changed_by'  => auth()->guard('admin')->id() ?? null,
                        'note'        => 'Salary cheque issued for ' . $employee->name,
                    ]);
                }

                // Employee Entry (Expense side)
                AccountTransaction::updateOrCreate(
                    [
                        'employee_id' => $employeeId,
                        'month'       => $request->month,
                        'year'        => $request->year,
                        'head_type'   => 'E',
                    ],
                    [
                        'transaction_date' => date('Y-m-d'),
                        'created_by'       => auth()->guard('admin')->id(),
                        'debit'            => $totalGrossPayable,
                        'credit'           => 0,
                        'note'             => 'Salary Expense for ' . $employee->name,
                    ]
                );

                // My Entry (Asset / Payment side) 
                // FIXED: employee_id is now tracked uniquely per loop item so it won't overwrite previous loops
                AccountTransaction::updateOrCreate(
                    [
                        'employee_id' => $employeeId,
                        'month'       => $request->month,
                        'year'        => $request->year,
                        'head_type'   => 'A',
                    ],
                    [
                        'transaction_date' => date('Y-m-d'),
                        'created_by'       => auth()->guard('admin')->id(),
                        'account_id'       => $request->payment_method === 'Cash' ? null : $request->bank_account,
                        'debit'            => 0,
                        'credit'           => $newPaid,
                        'note'             => 'Salary Payment via ' . $request->payment_method . ' for ' . $employee->name,
                    ]
                );
            }
        });

        $notify[] = ['success', 'Employee batch payments processed successfully'];
        return back()->withNotify($notify);
    }
    public function ledger(Request $request)
    {
        $pageTitle = "Employee Ledger";
        $employees = Employee::all();
        $ledger = collect();
        $openingBalance = 0;

        if ($request->employee_id) {

            $query = AccountTransaction::where('employee_id', $request->employee_id);

            // Opening Balance
            if ($request->start_date) {
                $openingBalance = (clone $query)
                    ->whereDate('created_at', '<', $request->start_date)
                    ->sum(\DB::raw('debit - credit'));
            }

            // Date Filter
            if ($request->start_date) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->end_date) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            $ledger = $query->orderBy('created_at', 'asc')->get();
        }

        return view(
            'admin.employee.ledger',
            compact(
                'pageTitle',
                'ledger',
                'employees',
                'openingBalance'
            )
        );
    }
    public function ledgerPdf(Request $request)
    {
        //   dd($request);
        $employee = Employee::findOrFail($request->employee_id);

        $query = AccountTransaction::where('employee_id', $employee->id);

        $openingBalance = 0;
        $contactData = \Illuminate\Support\Facades\DB::table('frontends')
            ->where('data_keys', 'contact_us.content')
            ->first();
        $companyInfo = $contactData ? json_decode($contactData->data_values) : null;
        if ($request->start_date) {
            $openingBalance = (clone $query)
                ->whereDate('transaction_date', '<', $request->start_date)
                ->sum(DB::raw('debit - credit'));

            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $ledger = $query->orderBy('transaction_date')->get();

        $pdf = PDF::loadView(
            'admin.employee.ledger_pdf',
            compact('employee', 'ledger', 'companyInfo', 'openingBalance')
        );

        return $pdf->download('employee-ledger.pdf');
    }
}
