@extends('admin.layouts.app')
@section('panel')
    <div class="card b-radius--10 mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-dark fw-bold">
                        <i class="las la-hand-holding-usd text--success"></i> @lang('Payment Received')
                    </h4>
                    <p class="text-muted mb-0">@lang('Track and manage all received payments by month, type, and project location')</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-outline--dark btn-sm">
                        <i class="las la-arrow-left"></i> @lang('Back')
                    </a>
                    <button class="btn btn--success btn-sm cuModalBtn" data-modal_title="@lang('Record Payment Received')">
                        <i class="las la-plus"></i> @lang('Record Payment')
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm w-auto border">
                                <span class="input-group-text bg-white border-0"><i class="las la-search"></i></span>
                                <input type="text" name="search" class="form-control border-0" placeholder="@lang('Search...')">
                                <button class="btn btn--primary" type="button">@lang('Go')</button>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline--secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    @lang('Actions')
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">@lang('Print Report')</a></li>
                                </ul>
                            </div>
                        </div>
                        <select class="form-select form-select-sm w-auto border">
                            <option>@lang('Select Property')</option>
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}">{{ __($building->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Voucher No')</th>
                                    <th>@lang('Resident')</th>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Account')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td class="fw-bold">{{ $payment->voucher_no }}</td>
                                        <td>{{ $payment->tenant->tenant_name }}</td>
                                        <td>{{ showDateTime($payment->received_date, 'd-M-Y') }}</td>
                                        <td>{{ $payment->receipt_account }}</td>
                                        <td class="fw-bold text--success">{{ number_format($payment->amount, 2) }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $payment }}" data-modal_title="@lang('Edit Payment')">
                                                <i class="la la-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">
                                            <div class="py-5">
                                                <img src="{{ asset('assets/images/empty_list.png') }}" alt="No Data" class="mb-3" style="width: 80px; opacity: 0.5;">
                                                <p>@lang('NO DATA FOUND')</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($payments->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($payments) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg--dark">
                    <h5 class="modal-title text-white"></h5>
                    <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.hotel.billing.payment.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="card b-radius--5 border mb-3">
                            <div class="card-body py-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="las la-hand-holding-usd text--success fs-4"></i>
                                    <div>
                                        <h6 class="mb-0">@lang('Payment Received')</h6>
                                        <small class="text-muted">@lang('Record Payment Received')</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="required">@lang('Received Date')</label>
                                <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label>@lang('Month')</label>
                                <input type="text" name="month" class="form-control bg-light" value="{{ date('F') }}" readonly>
                            </div>
                            <div class="col-md-2">
                                <label>@lang('Year')</label>
                                <input type="text" name="year" class="form-control bg-light" value="{{ date('Y') }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="required">@lang('Property')</label>
                                <select name="building_id" class="form-control" required>
                                    <option value="">@lang('Select Property')</option>
                                    @foreach($buildings as $building)
                                        <option value="{{ $building->id }}">{{ __($building->name) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="required">@lang('Payment Type')</label>
                                <select name="payment_type" class="form-control" required>
                                    <option value="Cash Receipt">@lang('Cash Receipt')</option>
                                    <option value="Bank Deposit">@lang('Bank Deposit')</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="required">@lang('Receipt Account')</label>
                                <select name="receipt_account" class="form-control" required>
                                    <option value="Cash in Hand">@lang('Cash in Hand')</option>
                                    <option value="Main Bank Account">@lang('Main Bank Account')</option>
                                </select>
                            </div>

                            <div class="col-md-8">
                                <label class="required">@lang('Resident')</label>
                                <select name="tenant_id" class="form-control select2-basic" required>
                                    <option value="">@lang('Select Resident')</option>
                                    {{-- Populated via JS or passed from controller --}}
                                </select>
                            </div>
                            <div class="col-md-4 text-end">
                                <label class="text-muted">@lang('Outstanding Balance')</label>
                                <div class="h5 text--danger outstanding-balance">0.00</div>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="receipt_mode" id="full" value="full" checked>
                                    <label class="form-check-label" for="full">@lang('Full Receipt')</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="receipt_mode" id="partial" value="partial">
                                    <label class="form-check-label" for="partial">@lang('Partial Receipt')</label>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <label class="required">@lang('Reference Bill')</label>
                                <select name="income_bill_id" class="form-control" required>
                                    <option value="">@lang('Ref. Bill No.')</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>@lang('Voucher No.')</label>
                                <input type="text" name="voucher_no" class="form-control" placeholder="Optional">
                            </div>

                            <div class="col-md-12 text-end mt-4">
                                <div class="d-flex justify-content-end align-items-center gap-3">
                                    <div>
                                        <label class="d-block text-muted mb-0 text-start">@lang('Amount')</label>
                                        <input type="number" step="any" name="amount" class="form-control form-control-lg text-end fw-bold" placeholder="0.00" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="btn btn--success"><i class="las la-save"></i> @lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection