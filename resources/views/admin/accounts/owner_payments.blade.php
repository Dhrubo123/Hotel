@extends('admin.layouts.app')

@section('panel')

<div class="row">
    <div class="col-lg-12">

        {{-- FILTER CARD --}}
        <div class="card mb-4">
            <div class="card-body">

                <h5 class="mb-3">@lang('Filters')</h5>

                <form method="GET" class="row g-3">

                    {{-- OWNER FILTER --}}
                    <div class="col-md-4">
                        <label>@lang('Owner')</label>
                        <select name="owner_id" class="form-control select2-basic">
                            <option value="">@lang('All Owners')</option>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}" @selected(request('owner_id') == $owner->id)>
                                    {{ $owner->owner_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- STATUS FILTER --}}
                    <div class="col-md-4">
                        <label>@lang('Payment Status')</label>
                        <select name="status" class="form-control">
                            <option value="">@lang('All')</option>
                            <option value="paid" @selected(request('status')=='paid')>Paid</option>
                            <option value="partial" @selected(request('status')=='partial')>Partial</option>
                            <option value="unpaid" @selected(request('status')=='unpaid')>Unpaid</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn--primary w-100">
                            <i class="la la-filter"></i> @lang('Filter')
                        </button>
                    </div>

                </form>

            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th>@lang('Contract')</th>
                                <th>@lang('Owner')</th>
                                <th>@lang('Room')</th>
                                <th>@lang('Total')</th>
                                <th>@lang('Paid')</th>
                                <th>@lang('Due')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($contracts as $contract)

                                <tr>

                                    {{-- CONTRACT INFO --}}
                                    <td>
                                        <strong>{{ $contract->contract_number }}</strong><br>
                                        <small>
                                            {{ showDateTime($contract->booking_date,'d M Y') }}
                                            -
                                            {{ showDateTime($contract->end_date,'d M Y') }}
                                        </small>
                                    </td>

                                    {{-- OWNER --}}
                                    <td>
                                        {{ $contract->owner->owner_name }}
                                    </td>

                                    {{-- ROOM --}}
                                    <td>
                                        {{ $contract->room->flat_name ?? 'N/A' }}
                                    </td>

                                    {{-- TOTAL --}}
                                    <td>
                                       {{ showAmount($contract->total_amount) }}
                                    </td>

                                    {{-- PAID --}}
                                    <td>
                                      {{ showAmount($contract->paid_amount) }}
                                    </td>

                                    {{-- DUE --}}
                                    <td>
                                        {{ showAmount($contract->due_amount) }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="badge
                                            @if($contract->payment_status == 'paid')
                                                badge--success
                                            @elseif($contract->payment_status == 'partial')
                                                badge--warning
                                            @else
                                                badge--danger
                                            @endif
                                        ">
                                            {{ ucfirst($contract->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        @if($contract->due_amount > 0)
                                            <button class="btn btn-sm btn-outline--success paymentBtn" 
                                                data-id="{{ $contract->id }}"
                                                data-total="{{ $contract->total_amount }}"
                                                data-due="{{ $contract->due_amount }}"
                                                data-number="{{ $contract->contract_number }}"
                                                data-paid="{{ $contract->paid_amount }}">
                                                <i class="las la-money-bill-wave"></i> @lang('Payment')
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.accounts.owner.payment.history', $contract->id) }}"
                                            class="btn btn-sm btn-outline--info">
                                            <i class="las la-history"></i> History
                                        </a>
                                       
                                    </div>
                                </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="100%" class="text-center">
                                        @lang('No records found')
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>
<div id="paymentModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Owner Payment for Contract') <span class="booking-no"></span></h5>
                <button type="button" class="close" data-bs-dismiss="modal"><i class="las la-times"></i></button>
            </div>
            <form action="{{ route('admin.accounts.owner.payment.store') }}" method="POST">
                @csrf
                <input type="hidden" name="booking_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Amount to Pay')</label>
                        <div class="input-group">
                            <input type="number" step="any" name="amount" class="form-control" required>
                            <span class="input-group-text">{{ gs('cur_text') }}</span>
                        </div>
                        <small class="text--info">@lang('Current Due:') <span class="due-val"></span> {{ gs('cur_text') }}</small>
                    </div>

                    <div class="form-group">
                        <label>@lang('Payment Method')</label>
                        <select name="method" class="form-control" required>
                            <option value="Cash">@lang('Cash')</option>
                            <option value="Bank">@lang('Bank (Cheque/Transfer)')</option>
                        </select>
                    </div>

                    <div class="bank-fields d-none">
                         <div class="col-md-12 form-group">
                                            <label>Select Bank Details</label>
                                            <input type="text" name="bank_account" class="form-control">
                                        </div>
                        <div class="form-group">
                            <label>@lang('Cheque Number')</label>
                            <input type="text" name="cheque_number" class="form-control" placeholder="@lang('Enter cheque number')">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Given Date</label>
                            <input type="date" name="given_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Confirm Payment')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('script')
<script>
    (function($){
        "use strict";

        $('select[name=method]').on('change', function() {
    if($(this).val() == 'Bank') {
        $('.bank-fields').removeClass('d-none');
        // Add required attribute to help prevent form submission early
        $('select[name=bank_account], input[name=cheque_number]').attr('required', true);
    } else {
        $('.bank-fields').addClass('d-none');
        // Remove required attribute for Cash payments
        $('select[name=bank_account], input[name=cheque_number]').attr('required', false);
    }
});


        $('.paymentBtn').on('click', function() {
            let modal = $('#paymentModal');
            modal.find('input[name=booking_id]').val($(this).data('id'));
            modal.find('.booking-no').text('#' + $(this).data('number'));
            modal.find('input[name=amount]').val($(this).data('due'));
            modal.find('.due-val').text($(this).data('due'));
            modal.modal('show');
        });

        $('select[name=method]').on('change', function() {
            if($(this).val() == 'Bank') {
                $('.bank-fields').removeClass('d-none');
            } else {
                $('.bank-fields').addClass('d-none');
            }
        });
    })(jQuery);
</script>
@endpush
