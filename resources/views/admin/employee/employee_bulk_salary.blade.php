@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1 mb-4">
            <div class="card-body">
                <form action="{{ route('admin.employee.salary.index') }}" method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Payroll Month')</label>
                        <select name="month" class="form-control">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Payroll Year')</label>
                        <select name="year" class="form-control">
                            @for($y=date('Y'); $y>=date('Y')-5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn--primary w-100 h-45">
                            <i class="la la-filter"></i> @lang('Filter Payroll Matrix')
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <form action="{{ route('admin.employee.salary.save') }}" method="POST">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">

            <div class="card b-radius--10 box--shadow1 mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two table-hover custom-salary-table">
                            <thead>
                                <tr>
                                    <th>@lang('Employee Details')</th>
                                    <th>@lang('Basic Salary')</th>
                                    <th style="width: 14%;">@lang('Extra Pay (+)')</th>
                                    <th style="width: 14%;">@lang('Cut (-)')</th>
                                    <th>@lang('Previously Paid')</th>
                                    <th>@lang('Total Due')</th>
                                    <th style="width: 16%;">@lang('Paid Amount Now')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $employee)
                                    @php
                                        $basicSalary = $employee->salary ? $employee->salary : 0;
                                        $paymentLog  = $employee->monthlyPayments->first();
                                        
                                        $extraPay = $paymentLog ? $paymentLog->extra_pay : 0;
                                        $cut = $paymentLog ? $paymentLog->cut : 0;
                                        $previouslyPaid = $paymentLog ? $paymentLog->paid_amount : 0;
                                        
                                        $grossTotal = $basicSalary + $extraPay - $cut;
                                        $netDue = $grossTotal - $previouslyPaid;
                                        if($netDue < 0) $netDue = 0;
                                    @endphp
                                    <tr data-employee-id="{{ $employee->id }}">
                                        <td class="fw-bold">
                                            <span class="text--primary text-base d-block mb-1">{{ $employee->name }}</span>
                                            <small class="text-muted"><i class="la la-id-badge"></i> ID: #{{ $employee->id }} | <strong>{{ $employee->designation }}</strong></small>
                                        </td>
                                        <td>
                                            <span class="basic-salary-text fw-bold text--dark">{{ number_format($basicSalary, 2) }}</span>
                                            <input type="hidden" class="basic-salary-val" value="{{ $basicSalary }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="payments[{{ $employee->id }}][extra_pay]" 
                                                   class="form-control form-control-sm extra-pay-input calculation-trigger fw-bold text-success" 
                                                   value="{{ $extraPay }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="payments[{{ $employee->id }}][cut]" 
                                                   class="form-control form-control-sm cut-input calculation-trigger fw-bold text-danger" 
                                                   value="{{ $cut }}">
                                        </td>
                                        <td>
                                            <span class="prev-paid-text text-muted fw-bold">{{ number_format($previouslyPaid, 2) }}</span>
                                            <input type="hidden" class="prev-paid-val" value="{{ $previouslyPaid }}">
                                        </td>
                                        <td>
                                            <span class="net-due-text text--warning fw-bold">{{ number_format($netDue, 2) }}</span>
                                            <input type="hidden" class="net-due-val" value="{{ $netDue }}">
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white text-muted">{{ gs('cur_text') }}</span>
                                                <input type="number" step="any" name="payments[{{ $employee->id }}][paid_amount]" 
                                                       class="form-control form-control-sm paid-amount-input calculation-trigger text-end fw-bold text--primary" 
                                                       max="{{ $netDue }}" value="0" placeholder="0.00">
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center text-muted">@lang('No active employees found for this targeted window period.')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($employees->count() > 0)
                            <tfoot class="bg--light fw-bold text-end">
                                <tr>
                                    <td class="text-start text--primary"><i class="la la-calculator"></i> @lang('Grand Matrix Summary Totals:')</td>
                                    <td id="total-basic-salary" class="text-start">0.00</td>
                                    <td id="total-extra-pay" class="text-start text-success">0.00</td>
                                    <td id="total-cut" class="text-start text-danger">0.00</td>
                                    <td id="total-previously-paid" class="text-start text-muted">0.00</td>
                                    <td id="total-net-due" class="text-start text-warning">0.00</td>
                                    <td id="total-paid-now" class="text-end text-primary text-lg" style="padding-right: 20px;">0.00</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            @if($employees->count() > 0)
            <div class="card b-radius--10 box--shadow1 border--primary mb-4">
                <div class="card-header bg--primary text-white d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 text-white"><i class="la la-money-check-alt"></i> @lang('Payroll Disbursement')</h5>
                    <span class="badge bg-white text--primary fw-bold">@lang('Targeting Period: ') {{ date('F, Y', mktime(0, 0, 0, $month, 1, $year)) }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-xl-6 border-end-md">
                            <div class="form-group mb-0">
                                <label class="fw-bold text--dark"><i class="la la-exchange-alt text--primary"></i> @lang('Payment Method')</label>
                                <select name="payment_method" id="payroll_payment_method_select" class="form-control form-control-lg" required>
                                    <option value="Cash">💵 @lang('Cash')</option>
                                    <option value="Bank">🏦 @lang('Bank')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-xl-6 bg--light p-3 b-radius--5 d-none" id="bank-payroll-fields-wrapper">
                            <h6 class="text--primary mb-3 border-bottom pb-2"><i class="la la-university"></i> @lang('Select Bank')</h6>
                            <div class="row">
                                <div class="col-md-12 form-group mb-3">
                                    <label class="fw-bold text--dark">@lang('Originating Corporate Bank Account')</label>
                                    <select name="bank_account" class="form-control bg-white">
                                        <option value="">-- @lang('Select Source Asset Ledger') --</option>
                                        @foreach($banks as $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->name }} — Acc: [{{ $bank->account_number }}]</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="fw-bold text--dark">@lang('Cheque Number')</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="la la-id-card"></i></span>
                                        <input type="text" name="cheque_number" class="form-control bg-white" placeholder="CHQ-PR-0932">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="fw-bold text--dark">@lang('Date')</label>
                                    <input type="date" name="given_date" class="form-control bg-white">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg--light p-3 text-end">
                    <button type="submit" class="btn btn--primary h-50 px-5 text-base batch-submit-btn">
                        <i class="la la-check-circle"></i> @lang('Submit')
                    </button>
                </div>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
    (function ($) {
        "use strict";

        function calculateMatrixRowAndFooters() {
            let grandBasic = 0, grandExtra = 0, grandCut = 0, grandPrevPaid = 0, grandNetDue = 0, grandPaidNow = 0;

            $('.custom-salary-table tbody tr').each(function () {
                const $row = $(this);
                
                const basicSalary = parseFloat($row.find('.basic-salary-val').val()) || 0;
                const extraPay    = parseFloat($row.find('.extra-pay-input').val()) || 0;
                const cut         = parseFloat($row.find('.cut-input').val()) || 0;
                const prevPaid    = parseFloat($row.find('.prev-paid-val').val()) || 0;
                let paidNow       = parseFloat($row.find('.paid-amount-input').val()) || 0;

                let grossTotal = basicSalary + extraPay - cut;
                let netDue     = grossTotal - prevPaid;
                if (netDue < 0) netDue = 0;

                // Ceiling control limits matching remaining balances
                if (paidNow > netDue) {
                    paidNow = netDue;
                    $row.find('.paid-amount-input').val(netDue.toFixed(2));
                }
                if (paidNow < 0) {
                    paidNow = 0;
                    $row.find('.paid-amount-input').val(0);
                }

                $row.find('.net-due-text').text(netDue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $row.find('.paid-amount-input').attr('max', netDue);

                grandBasic    += basicSalary;
                grandExtra    += extraPay;
                grandCut      += cut;
                grandPrevPaid += prevPaid;
                grandNetDue   += netDue;
                grandPaidNow  += paidNow;
            });

            $('#total-basic-salary').text(grandBasic.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#total-extra-pay').text(grandExtra.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#total-cut').text(grandCut.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#total-previously-paid').text(grandPrevPaid.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#total-net-due').text(grandNetDue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            // Add a currency notation to keep values premium
            $('#total-paid-now').text(grandPaidNow.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ' + @json(gs('cur_text')));
        }

        $(document).on('input change', '.calculation-trigger', function () {
            calculateMatrixRowAndFooters();
        });

        // Sliding Toggler Interface configuration mapping for Bank Accounts
        $('#payroll_payment_method_select').on('change', function() {
            let selectedMode = $(this).val();
            let bankWrapper = $('#bank-payroll-fields-wrapper');

            if (selectedMode === 'Bank') {
                bankWrapper.removeClass('d-none').hide().fadeIn(350);
                bankWrapper.find('select').attr('required', true);
            } else {
                bankWrapper.fadeOut(250, function() {
                    $(this).addClass('d-none');
                });
                bankWrapper.find('input, select').attr('required', false).val('');
            }
        }).trigger('change');

        // Initial running calculation pass
        calculateMatrixRowAndFooters();
    })(jQuery);
</script>
@endpush
