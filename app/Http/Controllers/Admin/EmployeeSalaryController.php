<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeePayment;
use App\Models\Salary;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmployeeSalaryController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->validate([
            'month' => 'sometimes|integer|between:1,12',
            'year' => 'sometimes|integer|between:1900,9999',
            'download' => 'sometimes|in:csv,pdf',
        ]);
        $month = (int) ($period['month'] ?? now()->month);
        $year = (int) ($period['year'] ?? now()->year);
        $payroll = $this->payroll($month, $year)->first();
        $lines = $payroll ? $this->lines($payroll->id)->orderBy('employee_name')->get() : collect();
        $lines->each(function ($line) {
            $line->net_pay = $this->netPay($line) / 100;
            $line->balance = ($this->netPay($line) - $this->cents($line->paid)) / 100;
        });

        if ($request->input('download') === 'pdf') {
            abort_unless($payroll?->approved_at, 404);

            return Pdf::loadView('admin.employee.payroll_pdf', compact('lines', 'month', 'year'))
                ->setPaper('a4', 'landscape')
                ->download(sprintf('payroll-%04d-%02d.pdf', $year, $month));
        }

        if ($request->input('download') === 'csv') {
            abort_unless($payroll?->approved_at, 404);

            return response()->streamDownload(function () use ($lines, $month, $year) {
                $output = fopen('php://output', 'w');
                fwrite($output, "\xEF\xBB\xBF");
                fputcsv($output, ['Payroll period', 'Employee ID No', 'Employee', 'Department', 'Basic salary', 'Allowances', 'Deductions', 'Net pay', 'Paid', 'Balance'], ',', '"', '');
                foreach ($lines as $line) {
                    fputcsv($output, [
                        sprintf('%04d-%02d', $year, $month),
                        $this->csvText($line->employee_id_no),
                        $this->csvText($line->employee_name),
                        $this->csvText($line->department),
                        $line->basic_salary, $line->allowance, $line->deduction,
                        number_format($line->net_pay, 2, '.', ''), $line->paid,
                        number_format($line->balance, 2, '.', ''),
                    ], ',', '"', '');
                }
                fclose($output);
            }, sprintf('payroll-%04d-%02d.csv', $year, $month), ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $pageTitle = 'Employee Payroll';
        $banks = $payroll?->approved_at ? Bank::orderBy('name')->get() : collect();
        return view('admin.employee.employee_bulk_salary', compact('pageTitle', 'banks', 'lines', 'payroll', 'month', 'year'));
    }

    public function save(Request $request)
    {
        $period = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|between:1900,9999',
            'action' => 'required|in:generate,draft,approve,pay',
        ]);

        $message = match ($period['action']) {
            'generate' => $this->generate($period),
            'draft', 'approve' => $this->review($request, $period),
            'pay' => $this->recordPayments($request, $period),
        };

        return to_route('admin.employee.salary.index', [
            'month' => $period['month'],
            'year' => $period['year'],
        ])->withNotify([['success', $message]]);
    }

    private function generate(array $period): string
    {
        return DB::transaction(function () use ($period) {
            $month = $period['month'];
            $year = $period['year'];
            if (!DB::table('payrolls')->insertOrIgnore([
                'month' => $month, 'year' => $year, 'created_at' => now(), 'updated_at' => now(),
            ])) {
                return 'Payroll already exists for this month';
            }
            $payroll = $this->payroll($month, $year)->first();
            $end = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();
            $previous = EmployeePayment::where('month', $month)->where('year', $year)
                ->whereNotNull('employee_id')->orderByDesc('id')->get()->groupBy('employee_id');

            $employees = Employee::with('department')
                ->where(function ($query) use ($end, $previous) {
                    $query->where('status', 1)->whereDate('date', '<=', $end)
                        ->orWhereIn('id', $previous->keys());
                })->orderBy('id')->get();

            if ($employees->isEmpty()) {
                throw ValidationException::withMessages(['payroll' => 'No eligible employees were found for this month.']);
            }

            $salaryAmounts = Salary::whereIn('employee_id', $employees->modelKeys())
                ->whereNotNull('date')->where('date', '<=', $end)
                ->orderByDesc('date')->orderByDesc('id')->get(['employee_id', 'amount'])
                ->unique('employee_id')->pluck('amount', 'employee_id');

            $rows = $employees->map(function ($employee) use ($payroll, $previous, $salaryAmounts) {
                $payments = $previous->get($employee->id, collect());
                $latest = $payments->first();

                return [
                    'payroll_id' => $payroll->id,
                    'employee_id' => $employee->id,
                    'employee_id_no' => $employee->employee_id_no,
                    'employee_name' => $employee->name,
                    'department' => $employee->department?->name,
                    'basic_salary' => $latest?->amount ?? $salaryAmounts->get($employee->id) ?? $employee->getAttribute('salary'),
                    'allowance' => $latest?->extra_pay ?? 0,
                    'deduction' => $latest?->cut ?? 0,
                    'paid' => $payments->sum('paid_amount'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            });
            foreach ($rows->chunk(250) as $chunk) {
                DB::table('payroll_lines')->insert($chunk->all());
            }

            return 'Payroll draft generated';
        }, 3);
    }

    private function review(Request $request, array $period): string
    {
        $data = $request->validate([
            'adjustments' => 'required|array',
            'adjustments.*' => 'required|array:allowance,deduction',
            'adjustments.*.allowance' => 'required|decimal:0,2|min:0|max:9999999999.99',
            'adjustments.*.deduction' => 'required|decimal:0,2|min:0|max:9999999999.99',
        ]);
        $approve = $period['action'] === 'approve';

        return DB::transaction(function () use ($period, $data, $approve) {
            $payroll = $this->lockPayroll($period);
            if ($payroll->approved_at) {
                if ($approve) {
                    return 'Payroll is already approved';
                }
                throw ValidationException::withMessages(['payroll' => 'Approved payroll cannot be edited.']);
            }

            $lines = $this->lines($payroll->id)->get()->keyBy('id');
            if ($lines->count() !== count($data['adjustments']) || array_diff(array_keys($data['adjustments']), $lines->keys()->all())) {
                throw ValidationException::withMessages(['payroll' => 'The payroll changed or the form was incomplete. Reload the payroll and try again.']);
            }

            foreach ($lines as $line) {
                $adjustments = $data['adjustments'][$line->id];
                $line->allowance = $adjustments['allowance'];
                $line->deduction = $adjustments['deduction'];
                $net = $this->netPay($line);
                if ($net < $this->cents($line->paid)) {
                    throw ValidationException::withMessages([
                        'payroll' => "Net pay for {$line->employee_name} must cover any amount already paid and cannot be negative.",
                    ]);
                }
                $this->lines($payroll->id)->where('id', $line->id)->update($adjustments + ['updated_at' => now()]);

                if ($approve) {
                    $this->postSalaryExpense($payroll, $line, $net);
                }
            }

            if ($approve) {
                DB::table('payrolls')->where('id', $payroll->id)->update([
                    'approved_at' => now(), 'approved_by' => auth()->guard('admin')->id(), 'updated_at' => now(),
                ]);
            }

            return $approve ? 'Payroll approved' : 'Payroll draft saved';
        }, 3);
    }

    private function postSalaryExpense(object $payroll, object $line, int $net): void
    {
        $posted = AccountTransaction::where([
            'employee_id' => $line->employee_id, 'month' => $payroll->month,
            'year' => $payroll->year, 'head_type' => 'E',
        ])->sum(DB::raw('debit - credit'));
        $difference = $net - $this->cents($posted);
        if ($difference === 0) {
            return;
        }

        AccountTransaction::create([
            'employee_id' => $line->employee_id,
            'month' => $payroll->month, 'year' => $payroll->year,
            'transaction_date' => Carbon::create($payroll->year, $payroll->month, 1)->endOfMonth()->toDateString(),
            'head_type' => 'E',
            'created_by' => auth()->guard('admin')->id(),
            'debit' => max(0, $difference) / 100,
            'credit' => max(0, -$difference) / 100,
            'note' => 'Approved payroll',
        ]);
    }

    private function recordPayments(Request $request, array $period): string
    {
        $data = $request->validate([
            'batch_token' => 'required|uuid',
            'date' => 'required|date_format:Y-m-d',
            'payment_method' => 'required|in:Cash,Bank',
            'bank_account' => 'exclude_unless:payment_method,Bank|required|exists:banks,id',
            'cheque_number' => 'exclude_unless:payment_method,Bank|nullable|string|max:255',
            'given_date' => 'exclude_unless:payment_method,Bank|nullable|required_with:cheque_number|date_format:Y-m-d',
            'payments' => 'required|array',
            'payments.*' => 'required|array:paid_amount',
            'payments.*.paid_amount' => 'nullable|decimal:0,2|min:0|max:99999999999.99',
        ]);
        $payments = collect($data['payments'])->filter(fn ($item) => $this->cents($item['paid_amount'] ?? 0) > 0);
        if ($payments->isEmpty()) {
            throw ValidationException::withMessages(['payments' => 'Enter at least one payment amount.']);
        }

        return DB::transaction(function () use ($period, $data, $payments) {
            $payroll = $this->lockPayroll($period);
            if (!$payroll->approved_at) {
                throw ValidationException::withMessages(['payroll' => 'Approve the payroll before recording payments.']);
            }
            $batch = "payroll-{$payroll->id}-{$data['batch_token']}-";
            if (AccountTransaction::where('trxn_id', 'like', $batch . '%')->exists()) {
                return 'This payment batch was already recorded';
            }

            $lines = $this->lines($payroll->id)->whereIn('id', $payments->keys())->get()->keyBy('id');
            foreach ($payments as $lineId => $payment) {
                $line = $lines->get($lineId);
                $amount = $this->cents($payment['paid_amount']);
                if (!$line || $amount > $this->netPay($line) - $this->cents($line->paid)) {
                    throw ValidationException::withMessages(['payments' => 'A payment exceeds the current balance or is outside this payroll. Reload and try again.']);
                }
                $this->postPayment($payroll, $line, $data, $batch, $amount);
            }

            return 'Payroll payments recorded';
        }, 3);
    }

    private function postPayment(object $payroll, object $line, array $data, string $batch, int $amount): void
    {
        $adminId = auth()->guard('admin')->id();
        $value = $amount / 100;
        $note = 'Salary payment via ' . $data['payment_method'];

        AccountTransaction::create([
            'employee_id' => $line->employee_id,
            'month' => $payroll->month, 'year' => $payroll->year,
            'created_by' => $adminId, 'head_type' => 'A',
            'transaction_date' => $data['date'],
            'payment_method' => $data['payment_method'],
            'account_id' => $data['bank_account'] ?? null,
            'cheque_number' => $data['cheque_number'] ?? null,
            'given_date' => $data['given_date'] ?? null,
            'trxn_id' => $batch . $line->id,
            'credit' => $value, 'note' => $note,
        ]);
        EmployeePayment::create([
            'payroll_line_id' => $line->id, 'employee_id' => $line->employee_id, 'created_by' => $adminId,
            'month' => $payroll->month, 'year' => $payroll->year, 'date' => $data['date'],
            'amount' => $line->basic_salary, 'extra_pay' => $line->allowance, 'cut' => $line->deduction,
            'paid_amount' => $value, 'payment_type' => $data['payment_method'],
            'payment_account' => $data['bank_account'] ?? null, 'note' => $note,
        ]);
        $this->lines($payroll->id)->where('id', $line->id)->update([
            'paid' => ($this->cents($line->paid) + $amount) / 100, 'updated_at' => now(),
        ]);
    }

    private function lockPayroll(array $period): object
    {
        $payroll = $this->payroll($period['month'], $period['year'])->lockForUpdate()->first();
        if (!$payroll) {
            throw ValidationException::withMessages(['payroll' => 'Generate a payroll draft for this month first.']);
        }

        return $payroll;
    }

    private function payroll(int $month, int $year): Builder
    {
        return DB::table('payrolls')->where('month', $month)->where('year', $year);
    }

    private function lines(int $payrollId): Builder
    {
        return DB::table('payroll_lines')->where('payroll_id', $payrollId);
    }

    private function netPay(object $line): int
    {
        return $this->cents($line->basic_salary) + $this->cents($line->allowance) - $this->cents($line->deduction);
    }

    private function cents($amount): int
    {
        return (int) round($amount * 100);
    }

    private function csvText(?string $value): string
    {
        $value = $value ?? '';
        return preg_match('/^\s*[=+@-]|^[\t\r\n]/', $value) ? "'" . $value : $value;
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
                    ->whereDate(DB::raw('COALESCE(transaction_date, created_at)'), '<', $request->start_date)
                    ->sum(\DB::raw('debit - credit'));
            }

            // Date Filter
            if ($request->start_date) {
                $query->whereDate(DB::raw('COALESCE(transaction_date, created_at)'), '>=', $request->start_date);
            }

            if ($request->end_date) {
                $query->whereDate(DB::raw('COALESCE(transaction_date, created_at)'), '<=', $request->end_date);
            }

            $ledger = $query->orderByRaw('COALESCE(transaction_date, created_at)')->orderBy('id')->get();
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
                ->whereDate(DB::raw('COALESCE(transaction_date, created_at)'), '<', $request->start_date)
                ->sum(DB::raw('debit - credit'));

            $query->whereDate(DB::raw('COALESCE(transaction_date, created_at)'), '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate(DB::raw('COALESCE(transaction_date, created_at)'), '<=', $request->end_date);
        }

        $ledger = $query->orderByRaw('COALESCE(transaction_date, created_at)')->orderBy('id')->get();

        $pdf = PDF::loadView(
            'admin.employee.ledger_pdf',
            compact('employee', 'ledger', 'companyInfo', 'openingBalance')
        );

        return $pdf->download('employee-ledger.pdf');
    }
}
