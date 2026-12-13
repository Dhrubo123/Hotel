{{-- =========================================
FILE 1 : resources/views/admin/booking/book.blade.php
========================================= --}}

@extends('admin.layouts.app')

@section('panel')

<div class="row">

    {{-- SEARCH AREA --}}
    <div class="col-lg-12">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Search Available Room</h5></div>
        <div class="card-body">
            <form action="{{ route('admin.room.search') }}" method="GET" class="formRoomSearch">
                <div class="row">

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Building</label>
                            <select name="building_id" id="building_id" class="form-control" required>
                                <option value="">Select Building</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Room Number</label>
                            <select name="room_id" id="room_id_filter" class="form-control">
                                <option value="">All Rooms</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Date Range</label>
                            <input type="text" name="date" class="form-control bookingDatePicker"
                                   placeholder="Select Date" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group pt-4">
                            <label>
                                <input checked type="checkbox" name="is_partitioned" id="is_partitioned" value="1">
                                Partitioned
                            </label>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <div class="form-group pt-4">
                            <button class="btn btn--primary w-100">Search</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

</div>


{{-- RESULT + FORM --}}
<div class="row booking-wrapper d-none">

    {{-- LEFT --}}
    <div class="col-lg-6 mt-3">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Available Rooms</h5></div>
            <div class="card-body bookingInfo"></div>
        </div>
    </div>

    {{-- RIGHT --}}
    <div class="col-lg-6 mt-3">

        <div class="card">
            <div class="card-header align-items-center d-flex justify-content-between"><h5 class="mb-0">Booking Form</h5>
            
            <span>Booked for: <h5 id="room_name"></h5></span>
        </div>

            <div class="card-body">

                <form action="{{ route('admin.room.book') }}"
                      method="POST"
                      class="booking-form" id="bookingForm">

                    @csrf

                    <div class="row">
                                 <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Tenant Type</label>
                                        <select class="form-control" name="guest_type" id="guest_type_select">
                                            <option value="0" selected>Walk-In Tenant</option>
                                            <option value="1">Existing Tenant</option>
                                        </select>
                                    </div>
                                 </div>

                                {{-- Existing Tenant Selection --}}
                                <div class="col-lg-6 tenantDiv d-none">
                                    <div class="form-group">
                                        <label>@lang('Select Tenant')</label>
                                        <select class="form-control" name="tenant_id" id="tenant_id_select">
                                            <option value="">@lang('Select Tenant')</option>
                                            @foreach($tenants as $tenant)
                                                <option value="{{ $tenant->id }}" 
                                                    data-name="{{ $tenant->tenant_name }}"
                                                    data-phone="{{ $tenant->phone }}"
                                                    data-email="{{ $tenant->email }}"
                                                    data-nid="{{ $tenant->nid }}"
                                                    data-address="{{ $tenant->permanent_address }}"
                                                    data-photo="{{ $tenant->photo }}">
                                                    {{ $tenant->tenant_name }} ({{ $tenant->phone }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="walkInDiv row m-0 p-0">
                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>@lang('Name')</label>
                                            <input class="form-control forGuest" name="guest_name" type="text">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>@lang('Email')</label>
                                            <input class="form-control forGuest" name="email" type="email">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>@lang('Phone Number')</label>
                                            <input class="form-control forGuest" name="mobile" type="number">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>@lang('Address')</label>
                                            <input class="form-control forGuest" name="address" type="text">
                                        </div>
                                    </div>

                                    <!--<div class="col-lg-6 guestInputDiv">-->
                                    <!--    <div class="form-group">-->
                                    <!--        <label>@lang('Emirates ID')</label>-->
                                    <!--        <input class="form-control forGuest" name="emirates_id" type="text">-->
                                    <!--    </div>-->
                                    <!--</div>-->

                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>Nationality</label>
                                            <input type="text" name="nationality" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>Emirates ID</label>
                                            <input type="text" name="emirates_id" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 guestInputDiv">
                                        <div class="form-group">
                                            <label>Passport Number</label>
                                            <input type="text" name="passport_number" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>@lang('Tenant Photo')</label>
                                            <input class="form-control forGuest" name="photo" type="file">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 guestInputDiv">
                                        <div class="form-group">
                                            <label>Passport Image</label>
                                            <input type="file" name="passport_image" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>From Date</label>
                                                <input type="text" name="from_date" id="from_date" class="form-control singleDatePicker" placeholder="DD/MM/YYYY" required autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>To Date</label>
                                                <input type="text" name="to_date" id="to_date" class="form-control singleDatePicker" placeholder="DD/MM/YYYY" required autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Total Days</label>
                                                <input required type="text" id="total_days" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Rent Rate / Day</label>
                                                <input required type="text" name="rent_rate" id="rent_rate" class="form-control">
                                            </div>
                                        </div>

                                        {{-- <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Service / Day</label>
                                                <input type="number" name="service_rate" id="service_rate" class="form-control">
                                            </div>
                                        </div> --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Total Rent</label>
                                                <input required type="text" name="rent_total" class="form-control" id="hidden_rent_total">
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Total Service</label>
                                                <input class="form-control" type="number" name="service_total" id="hidden_service_total">
                                            </div>
                                        </div> --}}


                                        {{-- EXTRA FEES --}}
                                        @php
                                        $fields = [
                                            'security_deposit'=>'Security Deposit',
                                            'admin_fees'=>'Admin Fees',
                                            'extra_fees'=>'Extra Fees',
                                            'ejari'=>'Ejari',
                                        ];
                                        @endphp

                                        @foreach($fields as $name=>$label)
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ $label }}</label>
                                                <input type="number" class="form-control extra-field"
                                                    name="{{ $name }}" value="0">
                                            </div>
                                        </div>
                                        @endforeach
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Refund</label>
                                                <input type="number" class="form-control"
                                                    name="refund" value="0">
                                            </div>
                                        </div>
                                         <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Booking Amount</label>
                                                <input type="number" class="form-control"
                                                    name="booking_amount" value="0">
                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>@lang('Payment Method')</label>
                                            <select name="method" class="form-control" required>
                                                <option value="Cash">@lang('Cash')</option>
                                                <option value="Bank">@lang('Bank (Cheque/Transfer)')</option>
                                            </select>
                                        </div>
                                       
                                        <div class="bank-fields d-none">
                                        {{-- <div class="form-group">
                                            <label>@lang('Select Bank Account')</label>
                                            <select name="bank_account" class="form-control">
                                                <option value="">@lang('Select One')</option>
                                                @foreach($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                                                @endforeach
                                            </select>
                                        </div> --}}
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


                                        <div class="col-md-12">
                                            <div class="alert alert-success col-md-12">
                                                Grand Total :<br>
                                                <strong id="grand_total">0</strong>
                                            </div>
                                        </div>

                                        {{-- HIDDEN --}}
                                        <input type="hidden" name="building_id" id="building_id_hidden">
                                        <input type="hidden" name="room_id" id="room_id">
                                        <input type="hidden" name="partition_id" id="partition_id">
                                        <input type="hidden" name="hidden_grand_total" id="hidden_grand_total">

                                        <div class="col-md-12">
                                            <button class="btn btn--primary w-100">
                                                Confirm Booking
                                            </button>
                                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

@endsection



@push('script-lib')
<script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush

@push('style-lib')
<link rel="stylesheet" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush



@push('script')
<script>
    
(function($){
"use strict";


// Trigger calculation ONLY when the right section inputs change
function loadRoomNumbers() {
    let buildingId = $('#building_id').val();
    let isPartitioned = $('#is_partitioned').is(':checked') ? 1 : 0;
    let $roomSelect = $('#room_id_filter');

    $roomSelect.html('<option value="">All Rooms</option>');
    if (!buildingId) return;

    $.ajax({
        url: "{{ route('admin.room.numbers') }}",
        type: "GET",
        data: { building_id: buildingId, is_partitioned: isPartitioned },
        success: function (res) {
            $.each(res.rooms, function (i, room) {
                $roomSelect.append($('<option>', { value: room.id, text: room.flat_name }));
            });
        },
        error: function (xhr) { console.log(xhr.responseText); }
    });
}

$('#building_id, #is_partitioned').on('change', loadRoomNumbers);
// Toggle guest fields
    $('#guest_type_select').on('change', function() {
        if ($(this).val() == '1') {
            // Existing tenant
            $('.walkInDiv').addClass('d-none');
            $('.tenantDiv').removeClass('d-none');
        } else {
            // Walk-in guest
            $('.walkInDiv').removeClass('d-none');
            $('.tenantDiv').addClass('d-none');
        }
    });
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

    // Populate tenant info when selected
    $('#tenant_id_select').on('change', function() {
        let tenant = $(this).find(':selected').data();
        if (!tenant) return;

        // Show walkInDiv read-only with tenant info
        $('.walkInDiv').addClass('d-none');
        // $('.walkInDiv input[name="guest_name"]').val(tenant.name).attr('readonly', true);
        // $('.walkInDiv input[name="mobile"]').val(tenant.phone).attr('readonly', true);
        // $('.walkInDiv input[name="nid"]').val(tenant.nid).attr('readonly', true);
        // $('.walkInDiv input[name="address"]').val(tenant.address).attr('readonly', true);
        // Photo can be optional preview
    });

$('.bookingDatePicker').daterangepicker({
    autoUpdateInput:false,
    format: 'DD/MM/YYYY',
    // minDate:moment()
});

$('.bookingDatePicker').on('apply.daterangepicker', function(ev, picker){

    let from = picker.startDate.format('DD/MM/YYYY');
    let to   = picker.endDate.format('DD/MM/YYYY');

    $('#from_date').val(from);
    // $('#to_date').val(to);

    $(this).val(from + ' - ' + to);
});
function resetBookingForm() {
    // 1. Reset standard form fields (inputs, textareas, selects)
    $('#bookingForm')[0].reset(); 

    // // 2. Reset hidden fields explicitly (native .reset() sometimes misses these depending on how they are populated)
    // $('#building_id_hidden').val('');
    // $('#room_id').val('');
    // $('#partition_id').val('');
    // $('#hidden_rent_total').val('');
    // $('#hidden_service_total').val('');

    // // 3. Reset the Tenant Type view logic back to "Walk-In Tenant" (default state)
    // $('#guest_type_select').val('0').trigger('change'); 

    // // 4. Reset Payment Method back to "Cash" and hide bank fields
    // $('select[name="method"]').val('Cash').trigger('change');

    // // 5. Reset all extra fees back to 0
    // $('.extra-field').val(0);

    // // 6. Reset Grand Total Display
    // $('#grand_total').text('0.00');
    // $('input[name="booking_amount"]').val('0');
}
$('.formRoomSearch').submit(function (e) {
    e.preventDefault();
    resetBookingForm();
    let form = $(this);

    $.ajax({
        url: form.attr('action'),
        type: "GET",
        data: form.serialize(),
        success: function (res) {
            if (res.html) {
                $('.bookingInfo').html(res.html);
            } else {
                $.each(res.error, function (i, v) { notify('error', v); });
                $('.bookingInfo').html('');
            }
            $('.booking-wrapper').removeClass('d-none');
        },
        error: function (xhr) {
            alert("Room loading failed.");
            console.log(xhr.responseText);
        }
    });
});

// AJAX pagination (intercept generated pagination links)
$(document).on('click', '.bookingInfo .pagination a', function (e) {
    e.preventDefault();
    let page = new URL($(this).attr('href')).searchParams.get('page') || 1;
    let form = $('.formRoomSearch');

    $.ajax({
        url: form.attr('action'),
        type: "GET",
        data: form.serialize() + '&page=' + page,
        success: function (res) {
            if (res.html) $('.bookingInfo').html(res.html);
        }
    });
});

// Instant client-side filter for the currently loaded page
$(document).on('keyup', '#roomGlobalSearch', function () {
    let value = $(this).val().toLowerCase();
    $('.room-btn').each(function () {
        let name = ($(this).data('name') || '').toString().toLowerCase();
        $(this).closest('.col-md-6').toggle(name.indexOf(value) > -1);
    });
});
// 1. Initialize the Single Date Pickers for the Booking Form
$('.singleDatePicker').daterangepicker({
    singleDatePicker: true,
    autoUpdateInput: false,
    showDropdowns: true,
    // minDate: moment(), // Prevents past dates
    locale: {
        format: 'DD/MM/YYYY'
    }
});

// ===============================
// GLOBAL FLAG
// ===============================
let manualOverride = false;


// ===============================
// DATE PICKER INIT
// ===============================
$('.singleDatePicker').daterangepicker({
    singleDatePicker: true,
    autoUpdateInput: false,
    showDropdowns: true,
    // minDate: moment(),
    locale: {
        format: 'DD/MM/YYYY'
    }
});


// ===============================
// DATE EVENTS
// ===============================
$('.singleDatePicker').on('apply.daterangepicker', function(ev, picker) {
    $(this).val(picker.startDate.format('DD/MM/YYYY'));

    manualOverride = false; // reset manual mode
    calculateTotals(); 
});

$('.singleDatePicker').on('cancel.daterangepicker', function() {
    $(this).val('');
    manualOverride = false;
    calculateTotals();
});


// ===============================
// PREVENT ENTER SUBMIT
// ===============================
$('.booking-form').on('keydown', 'input, select', function(e) {
    if (e.keyCode == 13) {
        e.preventDefault();
        return false;
    }
});


// ===============================
// AUTO CALC TRIGGERS
// ===============================
$(document).on('keyup change', '#to_date, #rent_rate, #service_rate', function () {
    manualOverride = false;
    calculateTotals();
});


// ===============================
// EXTRA FIELDS (ONLY GRAND UPDATE)
// ===============================
$(document).on('keyup change', '.extra-field', function () {
    calculaterest();
});


// ===============================
// MANUAL EDIT DETECTION
// ===============================
$(document).on('keyup change', '#hidden_rent_total, #hidden_service_total', function () {
    manualOverride = true;
    calculaterest();
});


// ===============================
// MAIN CALCULATION
// ===============================
function calculateTotals() {

    if (manualOverride) return; // ðŸ”´ stop overwrite

    let fromStr = $('#from_date').val();
    let toStr   = $('#to_date').val();

    if(!fromStr || !toStr) return;

    let d1 = moment(fromStr, 'DD/MM/YYYY');
    let d2 = moment(toStr, 'DD/MM/YYYY');

    if(d2.isBefore(d1)) {
        $('#to_date').val(fromStr);
        d2 = moment(fromStr, 'DD/MM/YYYY');
    }

    let diff = d2.diff(d1, 'days') + 1;
    if(diff < 1) diff = 1;

    $('#total_days').val(diff);

    let rent = parseFloat($('#rent_rate').val()) || 0;
    let serv = parseFloat($('#service_rate').val()) || 0;

    let rentTotal = rent * diff;
    let serviceTotal = serv * diff;

    $('#hidden_rent_total').val(rentTotal.toFixed(2));
    $('#hidden_service_total').val(serviceTotal.toFixed(2));

    calculaterest();
}


// ===============================
// GRAND TOTAL CALC
// ===============================
function calculaterest() {

    let rentTotal = parseFloat($('#hidden_rent_total').val()) || 0;
    let serviceTotal = parseFloat($('#hidden_service_total').val()) || 0;

    let extra = 0;
    $('.extra-field').each(function(){
        extra += parseFloat($(this).val()) || 0;
    });

    let grand = rentTotal + serviceTotal + extra;

    $('#hidden_grand_total').val(grand.toFixed(2));
    $('#grand_total').text(grand.toFixed(2));
     refund()
}
$(document).on('keyup change', '#booking_amount', function () {
    manualOverride = true;
    refund();
});
function refund() {
    let booking_amount = parseFloat($('#booking_amount').val()) || 0;

    let grand = parseFloat($('#hidden_grand_total').val()) || 0;
     if(booking_amount > grand)
     {
       $('#refund').val((booking_amount - grand).toFixed(2));
     }
     else{
        $('#refund').val((0).toFixed(2));
     }
}


})(jQuery);
</script>
@endpush