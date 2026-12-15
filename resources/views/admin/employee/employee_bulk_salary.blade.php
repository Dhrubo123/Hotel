@extends('admin.layouts.app')

@section('panel')
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.employee.salary.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-sm-4">
                    <label for="payroll-month">@lang('Payroll Month')</label>
                    <select id="payroll-month" name="month" class="form-control">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected($month === $m)>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-sm-4">
                    <label for="payroll-year">@lang('Payroll Year')</label>
                    <input id="payroll-year" type="number" class="form-control" name="year" value="{{ $year }}" min="1900" max="9999" required>
                </div>
                <div class="col-sm-4">
                    <button type="submit" class="btn btn--primary w-100">@lang('View Payroll')</button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.employee.salary.save') }}" method="POST">
        @csrf
        <input type="hidden" name="month" value="{{ $month }}">
        <input type="hidden" name="year" value="{{ $year }}">

        @if (!$payroll)
            <div class="card">
                <div class="card-body">
                    <p>@lang('No payroll has been generated for this month.')</p>
                    <button type="submit" name="action" value="generate" class="btn btn--primary">@lang('Generate Draft')</button>
                </div>
            </div>
        @else
            <div class="card mb-4">
                <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
                    <h5 class="mb-0">{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }} @lang('Payroll')</h5>
                    @if ($payroll->approved_at)
                        <span>@lang('Approved') · {{ showDateTime($payroll->approved_at, 'd M Y') }}</span>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-sm btn-outline--primary" href="{{ route('admin.employee.salary.index', ['month' => $month, 'year' => $year, 'download' => 'csv']) }}">
                                @lang('Download CSV')
                            </a>
                            <a class="btn btn-sm btn-outline--primary" href="{{ route('admin.employee.salary.index', ['month' => $month, 'year' => $year, 'download' => 'pdf']) }}">
                                @lang('Download PDF')
                            </a>
                        </div>
                    @else
                        <span>@lang('Draft')</span>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr>
                                <th>@lang('Employee')</th>
                                <th>@lang('Basic Salary')</th>
                                <th>@lang('Allowance')</th>
                                <th>@lang('Deduction')</th>
                                <th>@lang('Net Pay')</th>
                                <th>@lang('Paid')</th>
                                <th>@lang('Balance')</th>
                                @if ($payroll->approved_at)
                                    <th>@lang('Pay Now')</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lines as $line)
                                <tr data-payroll-line data-basic="{{ $line->basic_salary }}" data-paid="{{ $line->paid }}">
                                    <td>
                                        {{ $line->employee_name }}
                                        <small class="d-block text-muted">{{ $line->employee_id_no ?? '#' . $line->employee_id }} · {{ $line->department ?? '—' }}</small>
                                    </td>
                                    <td>{{ number_format($line->basic_salary, 2) }}</td>
                                    <td>
                                        @if ($payroll->approved_at)
                                            {{ number_format($line->allowance, 2) }}
                                        @else
                                            <input type="number" min="0" max="9999999999.99" step="0.01" required
                                                class="form-control" data-adjustment="allowance" aria-label="@lang('Allowance') {{ $line->employee_name }}"
                                                name="adjustments[{{ $line->id }}][allowance]" value="{{ old("adjustments.{$line->id}.allowance", $line->allowance) }}">
                                        @endif
                                    </td>
                                    <td>
                                        @if ($payroll->approved_at)
                                            {{ number_format($line->deduction, 2) }}
                                        @else
                                            <input type="number" min="0" max="9999999999.99" step="0.01" required
                                                class="form-control" data-adjustment="deduction" aria-label="@lang('Deduction') {{ $line->employee_name }}"
                                                name="adjustments[{{ $line->id }}][deduction]" value="{{ old("adjustments.{$line->id}.deduction", $line->deduction) }}">
                                        @endif
                                    </td>
                                    <td data-net>{{ number_format($line->net_pay, 2) }}</td>
                                    <td>{{ number_format($line->paid, 2) }}</td>
                                    <td data-balance>{{ number_format($line->balance, 2) }}</td>
                                    @if ($payroll->approved_at)
                                        <td>
                                            @if ($line->balance > 0)
                                                <input type="number" min="0" max="{{ number_format($line->balance, 2, '.', '') }}" step="0.01"
                                                    class="form-control" aria-label="@lang('Pay now for') {{ $line->employee_name }}"
                                                    name="payments[{{ $line->id }}][paid_amount]" value="{{ old("payments.{$line->id}.paid_amount") }}" placeholder="0.00">
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2 align-items-center justify-content-between">
                    <span>@lang('Currency') {{ gs('cur_text') }}</span>
                    @if (!$payroll->approved_at)
                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="draft" class="btn btn-outline--primary">@lang('Save Draft')</button>
                            <button type="submit" name="action" value="approve" class="btn btn--primary"
                                data-approve-payroll>@lang('Approve Payroll')</button>
                        </div>
                    @endif
                </div>
            </div>

            @if ($payroll->approved_at && $lines->contains(fn ($line) => $line->balance > 0))
                <div class="card">
                    <div class="card-header"><h5 class="mb-0">@lang('Record Payments')</h5></div>
                    <div class="card-body">
                        <input type="hidden" name="batch_token" value="{{ Illuminate\Support\Str::uuid() }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="payroll-payment-date">@lang('Payment Date')</label>
                                <input id="payroll-payment-date" type="date" name="date" class="form-control" value="{{ old('date', now()->toDateString()) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="payroll-method">@lang('Payment Method')</label>
                                <select id="payroll-method" name="payment_method" class="form-control" required>
                                    <option value="Cash" @selected(old('payment_method') === 'Cash')>@lang('Cash')</option>
                                    <option value="Bank" @selected(old('payment_method') === 'Bank')>@lang('Bank')</option>
                                </select>
                            </div>
                            <div id="payroll-bank-fields" class="col-12" hidden>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="payroll-bank">@lang('Bank Account')</label>
                                        <select id="payroll-bank" name="bank_account" class="form-control">
                                            <option value="">@lang('Select Bank Account')</option>
                                            @foreach ($banks as $bank)
                                                <option value="{{ $bank->id }}" @selected(old('bank_account') == $bank->id)>{{ $bank->name }} — {{ $bank->account_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="payroll-cheque">@lang('Cheque Number')</label>
                                        <input id="payroll-cheque" type="text" name="cheque_number" maxlength="255" class="form-control" value="{{ old('cheque_number') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="payroll-cheque-date">@lang('Cheque Date')</label>
                                        <input id="payroll-cheque-date" type="date" name="given_date" class="form-control" value="{{ old('given_date') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" name="action" value="pay" class="btn btn--primary">@lang('Record Payments')</button>
                    </div>
                </div>
            @elseif ($payroll->approved_at)
                <p class="text-end">@lang('All approved amounts are paid.')</p>
            @endif
        @endif
    </form>
@endsection

@push('script')
    <script>
        document.querySelectorAll('[data-payroll-line]').forEach(row => {
            const allowance = row.querySelector('[data-adjustment=allowance]');
            const deduction = row.querySelector('[data-adjustment=deduction]');
            if (!allowance || !deduction) return;

            const money = new Intl.NumberFormat(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const update = () => {
                const cents = value => Math.round((Number(value) || 0) * 100);
                const net = cents(row.dataset.basic) + cents(allowance.value) - cents(deduction.value);
                row.querySelector('[data-net]').textContent = money.format(net / 100);
                row.querySelector('[data-balance]').textContent = money.format((net - cents(row.dataset.paid)) / 100);
            };
            allowance.addEventListener('input', update);
            deduction.addEventListener('input', update);
            update();
        });

        document.querySelector('[data-approve-payroll]')?.addEventListener('click', event => {
            if (!window.confirm(@json(__('Approve and lock all amounts for this payroll month?')))) {
                event.preventDefault();
            }
        });

        const method = document.getElementById('payroll-method');
        if (method) {
            const bankFields = document.getElementById('payroll-bank-fields');
            const bank = document.getElementById('payroll-bank');
            const sync = () => {
                bankFields.hidden = method.value !== 'Bank';
                bank.required = !bankFields.hidden;
            };
            method.addEventListener('change', sync);
            sync();
        }
    </script>
@endpush
