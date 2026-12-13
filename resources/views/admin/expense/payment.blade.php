@extends('admin.layouts.app')
@section('panel')
    <div class="card b-radius--10 mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-dark fw-bold">
                        <i class="las la-money-bill-wave text--danger"></i> @lang('Expense Payments')
                    </h4>
                    <p class="text-muted mb-0">@lang('Record and track outgoing payments for bills and utilities')</p>
                </div>
                <button class="btn btn--danger btn-sm cuModalBtn" data-modal_title="@lang('Record Expense Payment')">
                    <i class="las la-plus"></i> @lang('Pay Bill')
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Voucher No')</th>
                                    <th>@lang('Expense Bill')</th>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Paid From')</th>
                                    <th>@lang('Amount')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expensePayments as $payment)
                                    <tr>
                                        <td class="fw-bold">{{ $payment->voucher_no }}</td>
                                        <td>{{ $payment->expenseBill->bill_name }}</td>
                                        <td>{{ showDateTime($payment->payment_date, 'd-M-Y') }}</td>
                                        <td>{{ $payment->payment_account }}</td>
                                        <td class="fw-bold text--danger">{{ number_format($payment->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="100%" class="text-center">@lang('No expense history found')</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg--danger">
                    <h5 class="modal-title text-white"></h5>
                    <button type="button" class="close text-white" data-bs-dismiss="modal"><i class="las la-times"></i></button>
                </div>
                <form action="{{ route('admin.hotel.billing.expense.payment.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="required">@lang('Payment Date')</label>
                                <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="required">@lang('Reference Expense Bill')</label>
                                <select name="expense_bill_id" class="form-control select2-basic" required>
                                    <option value="">@lang('Select Unpaid Expense')</option>
                                    @foreach($unpaidBills as $bill)
                                        <option value="{{ $bill->id }}">{{ $bill->bill_name }} ({{ number_format($bill->amount, 2) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="required">@lang('Payment Type')</label>
                                <select name="payment_type" class="form-control" required>
                                    <option value="Cash">@lang('Cash')</option>
                                    <option value="Online Transfer">@lang('Online Transfer')</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="required">@lang('Paid From (Account)')</label>
                                <select name="payment_account" class="form-control" required>
                                    <option value="Petty Cash">@lang('Petty Cash')</option>
                                    <option value="Main Operating Account">@lang('Main Operating Account')</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="required">@lang('Amount')</label>
                                <input type="number" step="any" name="amount" class="form-control form-control-lg text-end fw-bold text--danger" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--success w-100"><i class="las la-check-circle"></i> @lang('Submit Payment')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection