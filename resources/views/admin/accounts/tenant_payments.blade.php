@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        {{-- Filter Card --}}
        <div class="card mb-4">
            <div class="card-body">
                <form action="" method="GET">
                    <div class="d-flex flex-wrap gap-3">
                        <div class="flex-fill">
                            <label>@lang('Tenant')</label>
                            <select name="tenant_id" class="form-control select2-basic">
                                <option value="">@lang('All Tenants')</option>
                                @foreach($tenants as $tenant)
                                    <option value="{{ $tenant->id }}" @selected(request()->tenant_id == $tenant->id)>
                                        {{ $tenant->tenant_name }} ( {{ $tenant->phone }} )
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-fill">
                            <label>@lang('Start Date')</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request()->start_date }}">
                        </div>
                        <div class="flex-fill">
                            <label>@lang('End Date')</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request()->end_date }}">
                        </div>
                        <div class="flex-fill">
                            <label>@lang('Method')</label>
                            <select name="method" class="form-control">
                                <option value="">@lang('Any Method')</option>
                                <option value="Cash" @selected(request()->method == 'Cash')>@lang('Cash')</option>
                                <option value="Bank" @selected(request()->method == 'Bank')>@lang('Bank')</option>
                            </select>
                        </div>
                        <div class="flex-fill">
                            <label>@lang('Status')</label>
                            <select name="status" class="form-control">
                                <option value="">@lang('All Status')</option>
                                <option value="paid" @selected(request()->status == 'paid')>@lang('Full Payment')</option>
                                <option value="unpaid" @selected(request()->status == 'unpaid')>@lang('Unpaid')</option>
                            </select>
                        </div>
                        <div class="flex-fill align-self-end">
                            <button class="btn btn--primary w-100 h-45"><i class="la la-filter"></i> @lang('Filter')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="card b-radius--10">
            <!-- Added Table Search Header -->
            <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0 pt-3 px-3">
                <h5 class="card-title mb-0">@lang('Bookings')</h5>
                <div style="max-width: 300px; width: 100%;">
                    <div class="input-group">
                        <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Search with any Parameters">
                        <span class="input-group-text bg--primary text-white py-0 px-2">
                            <i class="las la-search"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <!-- Added id="bookingTable" here -->
                    <table class="table--light style--two table bg-white" id="bookingTable">
                        <thead>
                            <tr>
                                <th>@lang('Booking No | Tenant')</th>
                                <th>@lang('Total Bill')</th>
                                <th>@lang('Paid')</th>
                                <th>@lang('Due')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="fw-bold">#{{ $booking->booking_number }}</span><br>
                                    <small>{{ $booking->tenant->tenant_name }}</small>
                                </td>
                                <td>{{ showAmount($booking->total_bill) }}</td>
                                <td class="text--success">{{ showAmount($booking->paid_amount) }}</td>
                                <td class="text--danger">{{ showAmount($booking->due_amount) }}</td>
                                <td>
                                    @if($booking->payment_status == 'paid')
                                        <span class="badge badge--success">@lang('Fully Paid')</span>
                                    @elseif($booking->payment_status == 'partial')
                                        <span class="badge badge--warning">@lang('Partial')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('Unpaid')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        @if($booking->due_amount > 0)
                                            <button class="btn btn-sm btn-outline--success paymentBtn" 
                                                data-id="{{ $booking->id }}" 
                                                data-number="{{ $booking->booking_number }}"
                                                data-due="{{ $booking->due_amount }}">
                                                <i class="las la-money-bill-wave"></i> @lang('Receive')
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.booking.details', $booking->id) }}" class="btn btn-sm btn-outline--primary">
                                            <i class="las la-desktop"></i> @lang('Details')
                                        </a>
                                        <a href="{{ route('admin.accounts.tenant.payment.history', $booking->id) }}"
                                            class="btn btn-sm btn-outline--info">
                                            <i class="las la-history"></i> History
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <!-- Added class="no-data-row" here -->
                            <tr class="no-data-row">
                                <td colspan="100%" class="text-center">{{ __($emptyMessage) }}</td>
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
                <h5 class="modal-title">@lang('Receive Payment for') <span class="booking-no"></span></h5>
                <button type="button" class="close" data-bs-dismiss="modal"><i class="las la-times"></i></button>
            </div>
            <form action="{{ route('admin.accounts.booking.payment.store') }}" method="POST">
                @csrf
                <input type="hidden" name="booking_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Amount to Receive')</label>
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

        // Payment logic: show/hide bank fields and toggle requirement parameters
        $('select[name=method]').on('change', function() {
            if($(this).val() == 'Bank') {
                $('.bank-fields').removeClass('d-none');
                $('select[name=bank_account], input[name=cheque_number]').attr('required', true);
            } else {
                $('.bank-fields').addClass('d-none');
                $('select[name=bank_account], input[name=cheque_number]').attr('required', false);
            }
        });
    
        // Populate modal with dynamic contextual item parameters on action trigger
        $('.paymentBtn').on('click', function() {
            let modal = $('#paymentModal');
            modal.find('input[name=booking_id]').val($(this).data('id'));
            modal.find('.booking-no').text('#' + $(this).data('number'));
            modal.find('input[name=amount]').val($(this).data('due'));
            modal.find('.due-val').text($(this).data('due'));
            modal.modal('show');
        });

        // --- New jQuery Real-Time Table Search Logic ---
        $('#tableSearch').on('keyup', function () {
            let value = $(this).val().toLowerCase();
            
            $("#bookingTable tbody tr").filter(function () {
                // Safeguard against hiding the default system "No Data" row
                if ($(this).hasClass('no-data-row')) return;
                
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    })(jQuery);
</script>
@endpush