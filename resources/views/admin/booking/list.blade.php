@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="show-filter mb-3 text-end">
                <button class="btn btn-outline--primary showFilterBtn btn-sm" type="button"><i class="las la-filter"></i> @lang('Filter')</button>
            </div>
            <div class="card responsive-filter-card mb-4">
                <div class="card-body">
                    <form action="">
                        <div class="d-flex flex-wrap gap-4">

                            <div class="flex-grow-1">
                                <label>@lang('Check In')</label>
                                <input autocomplete="off" class="datePicker form-control" name="check_in" type="text" value="{{ request()->check_in }}">
                            </div>

                            <div class="flex-grow-1">
                                <label>@lang('Checkout')</label>
                                <input autocomplete="off" class="datePicker1 form-control" name="check_out" type="text" value="{{ request()->check_out }}">
                            </div>

                            <div class="flex-grow-1 align-self-end">
                                <button class="btn btn--primary w-100 h-45"><i class="fas fa-filter"></i> @lang('Filter')</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card bg--transparent b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table bg-white">
                            <thead>
                                <tr>
                                    <th>@lang('Booking Number')/@lang('Guest')</th>
                                    <th>@lang('Check In') | @lang('Check Out')</th>
                                    <th>@lang('Total Amount')</th>
                                    <th>@lang('Total Paid')</th>
                                    <th>@lang('Due')</th>
                                    <th>@lang('Status')</th>
                                    

                                    @can(['admin.booking.details', 'admin.booking.booked.rooms', 'admin.booking.service.details', 'admin.booking.payment', 'admin.booking.key.handover', 'admin.booking.merge', 'admin.booking.cancel', 'admin.booking.extra.charge', 'admin.booking.checkout', 'admin.booking.invoice'])
                                        <th>@lang('Action')</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr class="@if ($booking->isDelayed() && !request()->routeIs('admin.booking.checkout.delayed')) delayed-checkout @endif">

                                        <td>
                                            @if ($booking->key_status)
                                                <span class="text--warning ">
                                                    <i class="las la-key f-size--24"></i>
                                                </span>
                                            @endif

                                            <span class="fw-bold">#{{ $booking->booking_number }}</span><br>
                                            <span class="fw-bold .bg-success.bg-gradient text--primary">{{ $booking->building->name }}</span><br>
                                            <span class="fw-bold">{{ $booking->room->flat_name }}</span><br>
                                            <span class="fw-bold">{{ $booking->partition_id ? $booking->partition->partition_name : '' }}</span><br>
                                            <em class="text-muted text--small">{{ showDateTime($booking->created_at, 'd M, Y h:i A') }}</em><br>
                                            @if ($booking->tenant_id)
                                                <span class="small">
                                                    @can('admin.users.detail')
                                                        <a href="{{ route('admin.users.detail', $booking->tenant_id) }}"><span>@</span>{{ $booking->tenant->tenant_name }}</a>
                                                    @else
                                                        {{ $booking->tenant->tenant_name }}
                                                    @endcan
                                                </span>
                                                <br>
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->tenant->phone) }}" 
                                                    target="_blank" 
                                                    class="text-success fw-bold">
                                                        
                                                        <i class="lab la-whatsapp me-1"></i>
                                                        Chat on WhatsApp
                                                    </a>
                                            @else
                                                <span class="small">{{ $booking->tenant->tenant_name }}</span>
                                                <br>
                                                <span class="fw-bold">{{ $booking->tenant->email }}</span>
                                            @endif
                                        </td>

                                        

                                        <td>
                                            {{ showDateTime($booking->check_in, 'd M, Y') }}
                                            <br>
                                            {{ showDateTime($booking->final_check_out ?: $booking->check_out, 'd M, Y') }}
                                        </td>

                                        <td>{{ showAmount($booking->booking_fare) }}</td>

                                        <td>{{ showAmount($booking->paid_amount) }}</td>

                                        @php
                                            $due = $booking->booking_fare - $booking->paid_amount;
                                        @endphp

                                        <td class="@if ($due < 0) text--danger @elseif($due > 0) text--warning @endif">
                                            {{ showAmount($due) }}
                                        </td>

                                        @if (request()->routeIs('admin.booking.all') || request()->routeIs('admin.booking.todays.checkout') || request()->routeIs('admin.booking.active'))
                                            <td>
                                                @php echo $booking->statusBadge; @endphp
                                            </td>
                                        @endif
                                        @can(['admin.booking.details', 'admin.booking.booked.rooms', 'admin.booking.service.details', 'admin.booking.payment', 'admin.booking.key.handover', 'admin.booking.merge', 'admin.booking.cancel', 'admin.booking.extra.charge', 'admin.booking.checkout', 'admin.booking.invoice'])
    <td>
        {{-- Row 1: Primary Management Actions --}}
        <div class="d-flex flex-wrap gap-3 mb-1">
            <a class="btn btn-sm btn-outline--primary" href="{{ route('admin.booking.details', $booking->id) }}">
                <i class="las la-eye"></i> @lang('Details')
            </a>
            
            @can('admin.booking.invoice')
                <a class="btn btn-sm btn-outline--primary" href="{{ route('admin.booking.invoice', $booking->id) }}">
                    <i class="las la-desktop"></i> @lang('Invoice')
                </a>
            @endcan

           @if($booking->status != 9)
            <button class="btn btn-sm btn-outline--success" 
                    onclick="setCheckoutData('{{ route('admin.booking.checkout.submit') }}', '@lang('Checkout')', '{{ $booking->id }}', '{{ $booking->status }}')">
                <i class="las la-sign-out-alt"></i> @lang('Checkout')
            </button>
            @endif
            @if($booking->status == 1)
            <button class="btn btn-sm btn-outline--warning" data-bs-toggle="modal"
                onclick="setExtendData('{{ route('admin.booking.extend.submit') }}', '@lang('Extend Booking')', '{{ $booking->id }}', '{{ $booking->status }}')">
                <i class="las la-calendar-plus"></i> @lang('Extend')
            </button>
             @endif
        </div>

        {{-- Row 2: Logs and History --}}
        <div class="d-flex flex-wrap gap-1">
            <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#logModal" 
                onclick="showLog('{{ route('admin.booking.logs', $booking->id) }}', '@lang('Extension Logs')', 'extensions')">
                <i class="las la-history"></i> @lang('Extention Logs')
            </button>

            <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#logModal" 
                onclick="showLog('{{ route('admin.booking.logs', $booking->id) }}', '@lang('Payment Logs')', 'payments')">
                <i class="las la-money-bill"></i> @lang('Payments Log')
            </button>

            <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#logModal" 
                onclick="showLog('{{ route('admin.booking.logs', $booking->id) }}', '@lang('Audit History')', 'history')">
                <i class="las la-file-alt"></i> @lang('History')
            </button>
        </div>
    </td>
@endcan
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
                @if($bookings->hasPages())
    {{ $bookings->links() }}
@endif
            </div>
        </div>
    </div>
    @include('admin.booking.partials.modals')
    <x-confirmation-modal />
    <div class="modal fade" id="logModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="logModalBody">
                <div class="text-center">@lang('Loading data...')</div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" id="checkoutModalForm">
            @csrf
            <input type="hidden" name="booking_id" id="modalBookingId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Select Date')</label>
                        <input type="text" name="date" class="form-control datePicker" required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                </div>
            </div>
        </form>
    </div>
</div>
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="" method="POST" id="bookingModalForm">
            @csrf
            <input type="hidden" name="booking_id" id="modalBookingId">

            <div class="modal-content border-0 shadow-lg">

                <div class="modal-header bg--primary text-white">
                    <h5 class="modal-title text-white" id="modalTitle">
                        <i class="las la-calendar-plus me-2"></i>
                        Extend Booking
                    </h5>

                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <!-- Booking Summary -->
                    <div class="card border-0 bg-light mb-4">
                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">
                                        Previous Checkout
                                    </label>

                                    <div class="fw-bold fs-5 text--danger"
                                        id="prevCheckoutText">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">
                                        Extended Days
                                    </label>

                                    <div class="fw-bold fs-5 text--success"
                                        id="Extended_Days">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="text-muted small mb-1">
                                        Current Booking Price
                                    </label>

                                    <div class="fw-bold fs-5 text--primary"
                                        id="BookingPriceText">
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Extension Date -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">
                            <i class="las la-calendar me-1"></i>
                            Extended Date
                        </label>

                        <input type="date"
                            name="date"
                            class="form-control form-control-lg"
                            id="extendDateInput"
                            required>
                    </div>

                    <!-- Fare & Payment -->
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">
                                    Booking Fare
                                </label>

                                <div class="input-group">
                                    <input type="number"
                                        step="any"
                                        name="amount"
                                        class="form-control form-control-lg"
                                        required>

                                    <span class="input-group-text">
                                        {{ gs('cur_text') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">
                                    Amount to Receive
                                </label>

                                <div class="input-group">
                                    <input type="number"
                                        step="any"
                                        name="paid_amount"
                                        class="form-control form-control-lg">

                                    <span class="input-group-text">
                                        {{ gs('cur_text') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Payment Method -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">
                            Payment Method
                        </label>

                        <select name="method"
                            class="form-control form-control-lg paymentMethod">
                            <option value="Cash">
                                Cash
                            </option>

                            <option value="Bank">
                                Bank (Cheque / Transfer)
                            </option>
                        </select>
                    </div>

                    <!-- Bank Information -->
                    <div class="bank-fields d-none">

                        <div class="card border shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="las la-university me-1"></i>
                                    Bank Information
                                </h6>
                            </div>

                            <div class="card-body">

                                <div class="form-group mb-3">
                                    <label>Bank Details</label>

                                    <input type="text"
                                        name="bank_account"
                                        class="form-control"
                                        placeholder="Enter Bank Details">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Cheque Number</label>

                                    <input type="text"
                                        name="cheque_number"
                                        class="form-control"
                                        placeholder="Enter Cheque Number">
                                </div>

                                <div class="form-group">
                                    <label>Given Date</label>

                                    <input type="date"
                                        name="given_date"
                                        class="form-control">
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                        <i class="las la-times"></i> Close
                    </button>

                    <button type="submit"
                        class="btn btn--primary">
                        <i class="las la-check-circle"></i>
                        Confirm Extension
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>



@endsection

@can('admin.booking.room')
    @push('breadcrumb-plugins')
        <a class="btn btn-sm btn--primary" href="{{ route('admin.booking.room') }}">
            <i class="la la-hand-o-right"></i>@lang('Book New')
        </a>
    @endpush
@endcan

@push('script-lib')
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush

@push('script')
    <script>
        (function($) {
    "use strict";

    // 1. Payment Method Toggle Logic
    $('select[name=method]').on('change', function() {
        if ($(this).val() == 'Bank') {
            $('.bank-fields').removeClass('d-none');
            $('select[name=bank_account], input[name=cheque_number]').attr('required', true);
        } else {
            $('.bank-fields').addClass('d-none');
            $('select[name=bank_account], input[name=cheque_number]').attr('required', false);
        }
    });

    // 2. Initialize DatePickers
    const dateRangeOptions = {
        singleDatePicker: true,
        autoUpdateInput: false,
        locale: { format: 'YYYY-MM-DD' }
    };

    // Corrected helper function
    const changeDatePickerText = (element, startDate) => {
        $(element).val(startDate.format('YYYY-MM-DD'));
    };

    // Initialize all pickers in one go
    $('.datePicker, .datePicker1, .datePicker_extend').daterangepicker(dateRangeOptions, function(start) {
        changeDatePickerText(this.element, start);
    });

    // Handle 'apply' event for all
    $('.datePicker, .datePicker1, .datePicker_extend').on('apply.daterangepicker', function(ev, picker) {
        changeDatePickerText(this, picker.startDate);
    });

    // Pre-fill existing values
    $('.datePicker, .datePicker1').each(function() {
        if ($(this).val()) {
            $(this).data('daterangepicker').setStartDate(new Date($(this).val()));
        }
    });

})(jQuery);
    </script>
    <script>
        function showLog(url, title, type) {
    let modal = $('#logModal');
    modal.find('#logModalTitle').text(title);
    modal.find('#logModalBody').html('<div class="text-center">@lang('Loading...')</div>');
    
    $.ajax({
        url: url,
        type: "GET",
        data: { type: type }, // Pass the type so your controller knows which log to return
        success: function(res) {
            console.log(res);
            modal.find('#logModalBody').html(res.html); // Expecting controller to return a partial view
        },
        error: function() {
            modal.find('#logModalBody').html('<div class="text-danger text-center">@lang('Unable to load logs.')</div>');
        }
    });
}
    function setCheckoutData(action, title, bookingId,status) {
       if (status == 9) {
           alert("This booking is already checked out!");
         }
        else{
        let modal = $('#checkoutModal');
            modal.find('#checkoutModalForm').attr('action', action);
            modal.find('#modalTitle').text(title);
            modal.find('#modalBookingId').val(bookingId);
            modal.modal('show');
        }
        
    }

    function setExtendData(action, title, bookingId,status) {
         $('#extendDateInput').val('');
         $('#Extended_Days').text('');
         $('#prevCheckoutText').text('--');
         if (status == 9) {
           alert("This booking is already checked out!");
         }
         else{
              $.ajax({
            url: "{{ route('admin.room.rent') }}",
            data: { booking_id: bookingId },
            success: function(res) {
                dailyRate = parseFloat(res.daily_rate);
                prevCheckout = res.previous_checkout;
                $('input[name="amount"]').first().val(dailyRate.toFixed(2));
                $('#prevCheckoutText').text(res.previous_checkout);
                $('#BookingPriceText').text(dailyRate);
               }
             });
            let modal = $('#bookingModal');
            modal.find('#bookingModalForm').attr('action', action);
            modal.find('#modalTitle').text(title);
            modal.find('#modalBookingId').val(bookingId);
            modal.modal('show');
         }
        
     }
        // Ensure this is inside your (function($) { "use strict"; })(jQuery); block
$('#extendDateInput').on('change', function() {
        let newDate = $(this).val(); // This will return YYYY-MM-DD
        let prevDateText = $('#prevCheckoutText').text();
        let bookingId = $('input[name="booking_id"]').val();
        $.ajax({
            url: "{{ route('admin.room.availability') }}",
            data: { booking_id: bookingId, newDate: newDate },
            success: function(res) {
                if (res.status === 'error') {
                    // Notify the user
                    notify('error', res.message);
                    // Remove/Clear the date input
                    $('#extendDateInput').val('');
                    return;
                }

                // Proceed with your success logic
                $('#prevCheckoutText').text(res.previous_checkout);
                // ...
             }
                });
        
        console.log("New Date Selected: " + newDate); // Debugging: check console

        if (newDate && prevDateText && prevDateText !== '--') {
            let start = new Date(prevDateText);
            let end = new Date(newDate);
            
            // Calculate difference in days
            let diffTime = end - start;
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            let validDays = diffDays > 0 ? diffDays : 0;
            $('#Extended_Days').text("Extended for "+validDays+" Days");
            
            // Calculate fare
            let calculatedFare = validDays * window.dailyRate;
            
            // Update the amount input
            $('#bookingModalForm').find('input[name="amount"]').first().val(calculatedFare.toFixed(2));
            
            console.log("Days extended: " + validDays + " | Total Fare: " + calculatedFare);
        }
    });
       
</script>
@endpush

@push('style')
    <style>
        .delayed-checkout {
            background-color: #ffefd640;
        }

        .table-responsive {
            min-height: 600px;
            background: transparent
        }

        .card {
            box-shadow: none;
        }
    </style>
@endpush
