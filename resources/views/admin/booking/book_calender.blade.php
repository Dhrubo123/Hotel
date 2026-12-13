@extends('admin.layouts.app')

@section('panel')

<div class="row">

    {{-- SEARCH AREA --}}
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Search Availability Calendar</h5></div>

            <div class="card-body">
               <form action="{{ route('admin.room.dynamic.search') }}" method="GET" class="formRoomSearch">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Building</label>
                                <select name="building_id" id="search_building_id" class="form-control" required>
                                    <option value="">Select Building</option>
                                    @foreach($buildings as $building)
                                        <option value="{{ $building->id }}">{{ $building->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- UPDATED TO MONTH PICKER -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Select Month</label>
                                <input type="month" name="search_month" id="search_month" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group pt-4">
                                <label>
                                    <input type="checkbox" name="is_partitioned" id="search_is_partitioned" value="1">
                                    Partitioned
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group pt-4">
                                <button type="submit" class="btn btn--primary w-100">
                                    Load Calendar
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

</div>


{{-- RESULT CALENDAR + BOOKING FORM --}}
<div class="row booking-wrapper d-none">

    {{-- LEFT: CALENDAR AREA --}}
    <div class="col-lg-6 mt-3">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Occupancy Calendar</h5></div>
            <!-- The Controller will inject the calendar grid into here -->
            <div class="card-body bookingInfo"></div>
        </div>
    </div>

    {{-- RIGHT: BOOKING FORM --}}
    <div class="col-lg-6 mt-3">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Booking Form</h5></div>

            <div class="card-body">
                <form action="{{ route('admin.room.book') }}" method="POST" class="booking-form">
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

                        {{-- Walk-in Guest Fields --}}
                        <div class="walkInDiv row m-0 p-0">
                            <div class="col-lg-6 guestInputDiv">
                                <div class="form-group">
                                    <label>@lang('Name')</label>
                                    <input class="form-control forGuest" name="guest_name" type="text">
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
                            <div class="col-lg-6 guestInputDiv">
                                <div class="form-group">
                                    <label>@lang('Emirates ID')</label>
                                    <input class="form-control forGuest" name="nid" type="text">
                                </div>
                            </div>
                            <div class="col-lg-6 guestInputDiv">
                                <div class="form-group">
                                    <label>Nationality</label>
                                    <input type="text" name="nationality" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6 guestInputDiv">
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
                                    <label>Emirates ID Image</label>
                                    <input type="file" name="emirates_image" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 guestInputDiv">
                                <div class="form-group">
                                    <label>Passport Image</label>
                                    <input type="file" name="passport_image" class="form-control">
                                </div>
                            </div>
                        </div>

                        {{-- Dates --}}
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

                        {{-- Rates --}}
                       <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Total Days</label>
                                                <input required type="text" id="total_days" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Rent Rate / Day</label>
                                                <input required type="number" name="rent_rate" id="rent_rate" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Service / Day</label>
                                                <input type="number" name="service_rate" id="service_rate" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Total Rent</label>
                                                <input required type="number" name="rent_total" class="form-control" id="hidden_rent_total">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Total Service</label>
                                                <input class="form-control" type="number" name="service_total" id="hidden_service_total">
                                            </div>
                                        </div>


                                        {{-- EXTRA FEES --}}
                                        @php
                                        $fields = [
                                            'security_deposit'=>'Security Deposit',
                                            'admin_fees'=>'Admin Fees',
                                            'extra_fees'=>'Extra Fees',
                                            'ejari'=>'Ejari'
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
                                        <div class="form-group">
                                            <label>@lang('Select Bank Account')</label>
                                            <select name="bank_account" class="form-control">
                                                <option value="">@lang('Select One')</option>
                                                @foreach($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                                                @endforeach
                                            </select>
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

{{-- ==============================
     MODALS FOR CALENDAR CLICKS
=============================== --}}

<!-- Modal: Available Rooms -->
<div class="modal fade" id="availableRoomsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg--success text-white">
                <h5 class="modal-title">Available Units for <span id="avail-modal-date"></span></h5>
                <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
</button>
            </div>
            <div class="modal-body" id="available-rooms-list">
                <div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Booked Rooms -->
<div class="modal fade" id="bookedRoomsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg--info text-white">
                <h5 class="modal-title">Occupied Units for <span id="booked-modal-date"></span></h5>
               <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
</button>
            </div>
            <div class="modal-body" id="booked-rooms-list">
                <div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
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

@push('style')
<style>
    /* Add any custom styles here if needed. 
       The main calendar styles will be returned from the controller inside room.blade.php */
    .room-btn { height:90px; font-weight:700; }
    .room-btn.selected { background:#28a745!important; color:#fff!important; }
</style>
@endpush

@push('script')
<script>
(function($){
    "use strict";

    // Toggle guest fields
    $('#guest_type_select').on('change', function() {
        if ($(this).val() == '1') {
            $('.walkInDiv').addClass('d-none');
            $('.tenantDiv').removeClass('d-none');
        } else {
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

    // Populate tenant info when selected (Optional, visually read-only)
    $('#tenant_id_select').on('change', function() {
        let tenant = $(this).find(':selected').data();
        if (!tenant) return;
        $('.walkInDiv').addClass('d-none');
    });

    // Handle the primary Search Form (Loads the Calendar)
    $('.formRoomSearch').submit(function(e){
        e.preventDefault();
        let form = $(this);

        $.ajax({
            url: form.attr('action'),
            type: "GET",
            data: form.serialize(),
            success:function(res){
                // Expecting HTML (the calendar grid) back from the controller
                $('.bookingInfo').html(res);
                $('.booking-wrapper').removeClass('d-none');
            },
            error:function(xhr){
                alert("Calendar loading failed.");
                console.log(xhr.responseText);
            }
        });
    });

    // Handle clicks on the Calendar Grid (Delegated to .bookingInfo)
    $(document).on('click', '.day-click', function() {
        let date = $(this).data('date'); // YYYY-MM-DD
        let building = $(this).data('building');
        let partitioned = $(this).data('partitioned');
        let type = $(this).data('type'); // 'available' or 'booked'

        let displayDate = moment(date).format('DD MMM, YYYY');

        if (type === 'available') {
            $('#avail-modal-date').text(displayDate);
            $('#availableRoomsModal').modal('show');
            $('#available-rooms-list').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
            
            // AJAX call to get available rooms for this specific day
            // (You will need to create this route/method)
            $.get("{{ url('admin/room/dynamic/available') }}", {
                date: date, building_id: building, is_partitioned: partitioned
            }, function(data) {
                $('#available-rooms-list').html(data);
                $('[data-toggle="popover"]').popover({ html: true }); // re-init popovers
            });

        } else if (type === 'booked') {
            $('#booked-modal-date').text(displayDate);
            $('#bookedRoomsModal').modal('show');
            $('#booked-rooms-list').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');

            // AJAX call to get booked rooms for this specific day
            // (You will need to create this route/method)
            $.get("{{ url('admin/room/dynamic/booked') }}", {
                date: date, building_id: building, is_partitioned: partitioned
            }, function(data) {
                $('#booked-rooms-list').html(data);
                $('[data-toggle="popover"]').popover({ html: true }); // re-init popovers
            });
        }
    });

    // Handle selecting a room from the Available Modal
    $(document).off('click', '.room-btn.available');
    $(document).on('click', '.room-btn.available', function(){
        
        // Hide the modal
        $('#availableRoomsModal').modal('hide');

        let type = $(this).data('unit_type');
        let id   = $(this).data('unit_id');

        $('#rent_rate').val($(this).data('rent'));
        $('#service_rate').val($(this).data('service'));
        $('#building_id_hidden').val($(this).data('building_id'));

        if(type === 'partition'){
            $('#room_id').val($(this).data('room_id'));
            $('#partition_id').val(id);
        } else {
            $('#room_id').val(id);
            $('#partition_id').val('');
        }

        // Set the "From Date" automatically to the day they clicked
        let clickedDate = $(this).data('search_date'); // We will pass this from the backend
        if(clickedDate) {
            $('#from_date').val(moment(clickedDate).format('DD/MM/YYYY'));
        }

        // Trigger calculation
        $('#rent_rate').trigger('change');
    });

    // 1. Initialize the Single Date Pickers for the Booking Form
$('.singleDatePicker').daterangepicker({
    singleDatePicker: true,
    autoUpdateInput: false,
    showDropdowns: true,
    minDate: moment(), // Prevents past dates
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
    minDate: moment(),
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

    if (manualOverride) return; // 🔴 stop overwrite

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