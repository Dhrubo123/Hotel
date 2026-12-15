@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table table-responsive-sm">
                            <thead>
                                <tr>
                                    <th style="width:4%">SL</th>
                                    <th style="width:12%">Flat Type</th>
                                    <th style="width:20%">Building / Flat</th>
                                    <th style="width:10%">Area</th>
                                    <th style="width:10%">Rent</th>
                                    {{-- <th style="width:10%">Service</th> --}}
                                    <th style="width:16%">Owner</th>
                                    <th style="width:8%">Status</th>
                                    <th style="width:10%">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($rooms as $key => $room)
                                <tr>

                                    {{-- SL --}}
                                    <td>{{ ++$key }}</td>

                                    {{-- Flat Type --}}
                                    <td style="font-size:12px;">
                                        <span style="
                                            {{ $room->is_partitioned
                                                ? 'color:red;font-weight:bold;'
                                                : 'color:green;font-weight:bold;' }}">
                                            {{ $room->is_partitioned ? 'Partitioned' : 'General' }}
                                        </span>
                                    </td>

                                    {{-- Building / Flat --}}
                                    <td>
                                        <strong>{{ $room->building->name ?? '-' }}</strong><br>
                                        <small>{{ $room->flat_name ?? '-' }}</small>
                                    </td>

                                    {{-- Area --}}
                                    <td>
                                        {{ number_format($room->total_area ?? 0) }} sqft
                                    </td>

                                    {{-- Rent --}}
                                    <td>
                                        {{ number_format($room->rent_rate ?? 0, 2) }}
                                    </td>

                                    {{-- Service --}}
                                    {{-- <td>
                                        {{ number_format($room->service_rate ?? 0, 2) }}
                                    </td> --}}

                                    {{-- Owner --}}
                                    <td>
                                        {{ Str::limit($room->owner->owner_name ?? 'No Owner', 18) }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        {!! $room->statusBadge ?? '' !!}
                                    </td>

                                    {{-- Action --}}
                                    @can(['admin.hotel.room.status', 'admin.hotel.room.add'])
                                    <td>
                                        <div class="button--group d-flex flex-column gap-1">
                                                <a href="{{ route('admin.hotel.room.details', $room->id) }}"
                                                                        class="btn btn-sm btn-outline--info">
                                                                        <i class="las la-history"></i> Details
                                                                    </a>
                                            @can('admin.hotel.room.add')
                                            <button
                                                class="btn btn-sm btn-outline--primary editBtn"
                                                data-resource="{{ $room }}"><i class="la la-pencil"></i>@lang('Edit')
                                        
                                            </button>
                                            @endcan

                                            @if ($room->status == Status::ENABLE)
                                            <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                data-action="{{ route('admin.hotel.room.status', $room->id) }}"
                                                data-question="Disable this unit?"
                                                
                                                type="button"><i class="la la-eye-slash"></i>@lang('Disable')
                                        
                                            </button>
                                            @else
                                            <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                data-action="{{ route('admin.hotel.room.status', $room->id) }}"
                                                data-question="Enable this unit?"
                                                type="button"><i class="la la-eye"></i>@lang('Enable')
                                            </button>
                                            @endif

                                        </div>
                                    </td>
                                    @endcan

                                </tr>

                                @empty
                                <tr>
                                    <td colspan="100%" class="text-center">
                                        {{ __($emptyMessage) }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($rooms->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($rooms) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

   @can('admin.hotel.room.add')
        <div class="modal fade" id="addModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Add New Flat/Unit')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                     <form action="{{ route('admin.hotel.room.add') }}" enctype="multipart/form-data" method="POST">
                        @csrf

                        <div class="modal-body">

                            <!-- Building + Flat -->
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Building<span class="text-danger">*</span></label>
                                    <select required class="form-control" name="building_id" >
                                        <option value="">Select Building</option>
                                        @foreach($buildings as $building)
                                            <option  value="{{ $building->id }}">{{ $building->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>Flat Name<span class="text-danger">*</span></label>
                                    <input type="text" name="flat_name" required class="form-control" placeholder="1A / GF">
                                </div>
                                <div class="col-12 form-group mt-2">
                                    <label for="add-dewa-premises-number">@lang('DEWA Premises Number')</label>
                                    <input type="text" id="add-dewa-premises-number" name="dewa_premises_number" class="form-control" maxlength="100">
                                </div>
                                <div class="row mt-2">
                                        <div class="col-md-12">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_partitioned" id="is_partitioned" value="1">
                                                <label class="form-check-label fw-bold" for="is_partitioned">
                                                    @lang('Is this unit Shared?')
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <div class="form-group flex-fill">
                                    <label>@lang('Contract Duration')</label>
                                    <input autocomplete="off" class="bookingDatePicker form-control bg--white" name="date" placeholder="@lang('Select Date')" required type="text">
                                </div>
                                <div class="form-group flex-fill">
                                    <label>@lang('Contract Document') (PDF Only)</label>
                                    <input type="file" name="document" class="form-control" accept=".pdf">
                                    <div id="existingDocument" class="mt-2"></div>
                                </div>
                            </div>

                        

                            <div class="append-item d-none"></div>

                            <!-- ACCORDION -->
                            <div class="accordion mt-3">

                                <!-- Commercial -->
                                <div class="accordion-item">
                                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#com1">
                                       Property Details With Owner
                                    </button>

                                    <div id="com1" class="collapse show">
                                        <div class="p-2">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label>Total Area<span class="text-danger">*</span></label>
                                                    <input required type="number" name="total_area" class="form-control">
                                                </div>

                                                <div class="col-md-6">
                                                    <label>Rent Rate(Total)<span class="text-danger">*</span></label>
                                                    <input required type="number" name="rent_rate" class="form-control">
                                                </div>
                                            </div>
                                            <div class="row">
    <div class="col-md-6">
        <label>Monthly Rent</label>
        <input readonly type="number" step="any" name="monthly_rent" class="form-control monthly-rent">
    </div>

    <div class="col-md-6">
        <label>Daily Tenant Rent Rate</label>
        <input readonly type="number" step="any" name="daily_rent" class="form-control daily-rent">
    </div>
</div>

                                            {{-- <div class="row mt-2">
                                                <div class="col-md-4">
                                                    <label>Meter Name</label>
                                                    <input type="text" name="meter_name" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>General Meter</label>
                                                    <input type="text" name="general_meter" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Main Meter</label>
                                                    <input type="text" name="main_meter" class="form-control">
                                                </div>
                                            </div> --}}

                                        </div>
                                    </div>
                                </div>

                                <!-- Owner -->
                                <div class="accordion-item mt-2">
                                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#own1">
                                        Property Owner
                                    </button>

                                    <div id="own1" class="collapse">
                                        <div class="p-2">
                                            <label>Owner<span class="text-danger">*</span></label>
                                            <select required name="owner_id" class="form-control">
                                                <option value="">Select Owner</option>
                                                @foreach($owners as $own)
                                                    <option value="{{ $own->id }}">{{ $own->owner_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="p-2">
                                            <label>Reference</label>
                                            <select name="agent_id" class="form-control">
                                                <option value="">Select Agent</option>
                                                @foreach($agents as $agent)
                                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                               <div class="p-2">
                                                   <label>Reference</label>
                                                    <label>Commission</label>
                                                    <input type="text" name="commission" class="form-control">
                                                </div>
                                    </div>
                                </div>

                            </div>
                             <div class="append-item d-none"></div>

                            {{-- <!-- ACCORDION -->
                            <div class="accordion mt-3">

                                <!-- Commercial -->
                                <div class="accordion-item">
                                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#com3">
                                        Room Cost
                                    </button>

                                    <div id="com3" class="collapse show">
                                        <div class="p-2">

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Ejari<span class="text-danger">*</span></label>
                                                    <input required type="number" name="ejari" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Wifi<span class="text-danger">*</span></label>
                                                    <input required type="number" name="wifi" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Gas<span class="text-danger">*</span></label>
                                                    <input type="number" name="gas" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-4">
                                                    <label>Electricity<span class="text-danger">*</span></label>
                                                    <input type="text" name="electricity" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Water<span class="text-danger">*</span></label>
                                                    <input type="text" name="water" class="form-control">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div> --}}

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn--primary w-100">@lang('Submit')</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    @endcan

    @can('admin.hotel.room.add')
        <div class="modal fade" id="editModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5>@lang('Update Room')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body">

                            <!-- Building + Flat -->
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Building<span class="text-danger">*</span></label>
                                    <select class="form-control" name="building_id" id="building-select">
                                        @foreach($buildings as $building)
                                            <option value="{{ $building->id }}">{{ $building->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                 <div class="col-md-6">
                                    <label>Flat Name<span class="text-danger">*</span></label>
                                    <input type="text" name="flat_name" required class="form-control" placeholder="1A / GF">
                                </div>
                                <div class="col-12 form-group mt-2">
                                    <label for="edit-dewa-premises-number">@lang('DEWA Premises Number')</label>
                                    <input type="text" id="edit-dewa-premises-number" name="dewa_premises_number" class="form-control" maxlength="100">
                                </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_partitioned" id="is_partitioned" value="1">
                                                <label class="form-check-label fw-bold" for="is_partitioned">
                                                    @lang('Is this unit Shared?')
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <div class="form-group flex-fill">
                                    <label>@lang('Contract Duration')</label>
                                    <input autocomplete="off" class="bookingDatePicker form-control bg--white" name="date" placeholder="@lang('Select Date')" required type="text">
                                </div>
                                <div class="form-group flex-fill">
                                    <label>@lang('Contract Document') (PDF Only)</label>
                                    <input type="file" name="document" class="form-control" accept=".pdf">
                                     <div id="editFilePreview" class="mt-2"></div>
                                </div>
                                
                            </div>

                            <!-- Accordion -->
                            <div class="accordion mt-3">

                                <div class="accordion-item">
                                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#com2">
                                        Property Details With Owner
                                    </button>

                                     <div id="com2" class="collapse show">
                                        <div class="p-2">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label>Total Area<span class="text-danger">*</span></label>
                                                    <input required type="number" name="total_area" class="form-control">
                                                </div>

                                                <div class="col-md-6">
                                                    <label>Rent Rate<span class="text-danger">*</span></label>
                                                    <input required type="number" name="rent_rate" class="form-control">
                                                </div>

                                                
                                            </div>
                                            <div class="row">
    <div class="col-md-6">
        <label>Monthly Rent</label>
        <input readonly type="number" step="any" name="monthly_rent" class="form-control monthly-rent">
    </div>

    <div class="col-md-6">
        <label>Daily Tenant Rent Rate</label>
        <input readonly type="number" step="any" name="daily_rent" class="form-control daily-rent">
    </div>
</div>

                                            {{-- <div class="row mt-2">
                                                <div class="col-md-4">
                                                    <label>Meter Name</label>
                                                    <input type="text" name="meter_name" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>General Meter</label>
                                                    <input type="text" name="general_meter" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Main Meter</label>
                                                    <input type="text" name="main_meter" class="form-control">
                                                </div>
                                            </div> --}}

                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mt-2">
                                   <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#own2">
                                        Property Owner
                                    </button>

                                    <div id="own2" class="collapse">
                                        <div class="p-2">
                                             <label>Owner<span class="text-danger">*</span></label>
                                            <select name="owner_id" class="form-control">
                                                @foreach($owners as $own)
                                                    <option value="{{ $own->id }}">{{ $own->owner_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="p-2">
                                             <label>Reference</label>
                                            <select name="agent_id" class="form-control">
                                                @foreach($agents as $agent)
                                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                             <div class="p-2">
                                    
                                                    <label>Commission</label>
                                                    <input type="number" name="commission" class="form-control">
                                                </div>
                                    </div>
                                </div>

                            </div>
                            <div class="append-item d-none"></div>

                            <!-- ACCORDION -->
                            {{-- <div class="accordion mt-3">

                                <!-- Commercial -->
                                <div class="accordion-item">
                                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#com3">
                                        Room Cost
                                    </button>

                                    <div id="com3" class="collapse show">
                                        <div class="p-2">

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Ejari<span class="text-danger">*</span></label>
                                                    <input required type="number" name="ejari" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Wifi<span class="text-danger">*</span></label>
                                                    <input required type="number" name="wifi" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Gas<span class="text-danger">*</span></label>
                                                    <input type="number" name="gas" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-4">
                                                    <label>Electricity<span class="text-danger">*</span></label>
                                                    <input type="text" name="electricity" class="form-control">
                                                </div>

                                                <div class="col-md-4">
                                                    <label>Water<span class="text-danger">*</span></label>
                                                    <input type="text" name="water" class="form-control">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div> --}}

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn--primary w-100">@lang('Update')</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endcan

    @can('admin.hotel.room.status')
        <x-confirmation-modal />
    @endcan
   @endsection

    @push('breadcrumb-plugins')
        <button class="btn btn-outline--primary" data-bs-target="#addModal" data-bs-toggle="modal"><i class="las la-plus"></i> @lang('Add New')</button>
        <x-search-form filter='yes' />
    @endpush
@push('script-lib')
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush
@push('script')
    <script>
      "use strict";
        // Default the view to "Today", but allow navigation to the past
const start = moment(); 
const end = moment().add(1, 'days');

const dateRangeOptions = {
    // minDate: start, // <-- Keep this commented out or deleted to allow past dates
    startDate: start,
    endDate: end,
    showDropdowns: true, // Crucial for "Existing Tenants" to jump months/years quickly
    autoUpdateInput: false, 
    ranges: {
        'Next 1 Year':  [moment(), moment().add(365, 'days')],
        'Next 6 Months':  [moment(), moment().add(180, 'days')],
        'Next 30 Days': [moment(), moment().add(30, 'days')],
        'Next 7 Days': [moment(), moment().add(7, 'days')],
    },
    locale: {
    format: 'DD MMM YYYY',   // 17 May 2026
    cancelLabel: 'Clear'
}
};

const changeDatePickerText = (element, startDate, endDate) => {
    let from = startDate.format('DD MMM YYYY');
let to = endDate.format('DD MMM YYYY');
    
    $('#from_date').val(from);
    $('#to_date').val(to);
    
    $(element).val(
    startDate.format('DD MMM YYYY') + ' - ' + endDate.format('DD MMM YYYY')
);
};

// Initialize
$('.bookingDatePicker').daterangepicker(dateRangeOptions);

// Handle selection
$('.bookingDatePicker').on('apply.daterangepicker', (event, picker) => {
    changeDatePickerText(event.target, picker.startDate, picker.endDate);
});

// Handle Clear
$('.bookingDatePicker').on('cancel.daterangepicker', (event, picker) => {
    $(event.target).val('');
    $('#from_date').val('');
    $('#to_date').val('');
});
/* =========================
   ADD ROOM: BUILDING -> FLOOR
========================= */
$('#building').on('change', function () {

    let building_id = $(this).val();

    let floorSelect = $('#floor');

    floorSelect.html('<option>Loading...</option>');

    $.get('buildings/get_floors/' + building_id, function (data) {

        floorSelect.html('<option value="">Select Floor</option>');

        data.forEach(function (floor) {
            floorSelect.append(
                `<option value="${floor.id}">
                    ${floor.floor_number} - ${floor.floor_type} (${floor.total_units} Units)
                </option>`
            );
        });

    });
});


/* =========================
   EDIT MODAL OPEN
========================= */
$('.editBtn').on('click', function () {

    let modal = $('#editModal');
    let resource = $(this).data('resource');
    // console.log(resource.document);
   if (resource.agreement_start_date && resource.agreement_end_date) {

    const formatToPicker = (dateStr) => {
        return moment(dateStr, 'YYYY-MM-DD').format('DD MMM YYYY');
    };

    let startDate = formatToPicker(resource.agreement_start_date);
    let endDate = formatToPicker(resource.agreement_end_date);

    let dateRange = `${startDate} - ${endDate}`;

    modal.find('[name=date]').val(dateRange);

    // OPTIONAL (recommended for daterangepicker sync)
    let picker = modal.find('[name=date]').data('daterangepicker');
    if (picker) {
        picker.setStartDate(moment(resource.agreement_start_date));
        picker.setEndDate(moment(resource.agreement_end_date));
    }
   }

    let route = `{{ route('admin.hotel.room.update', '') }}/${resource.id}`;
    modal.find('form').attr('action', route);
    // modal.find('[name=document]').val(resource.document);
    // ===== BASIC FIELDS =====
    modal.find('[name=room_type_id]').val(resource.room_type_id);
    modal.find('[name=room_number]').val(resource.room_number);

    // NEW FIELD
    modal.find('[name=flat_name]').val(resource.flat_name);
    modal.find('[name=dewa_premises_number]').val(resource.dewa_premises_number ?? '');
//     if (resource.document) {
//     let fileUrl = `{{ asset('uploads/rooms') }}/${resource.document}`;

//     $('#existingFile').html(`
//         <div>
//             <strong>Current File:</strong><br>
//             <a href="${fileUrl}" target="_blank" class="text-primary">
//                 ${resource.document}
//             </a>
//         </div>
//     `);
// } else {
//     $('#existingFile').html('<span class="text-muted">No file uploaded</span>');
// }
 let fileHtml = '';

    if (resource.document) {
        fileHtml = `
            <a href="{{ asset('uploads/rooms') }}/${resource.document}"
               target="_blank"
               class="d-flex align-items-center gap-2 p-2 border rounded bg-light text-decoration-none">

                <i class="las la-file-pdf text-danger" style="font-size:18px;"></i>

                <div>
                    <div style="font-size:13px;font-weight:600;">
                        View Existing File
                    </div>
                    <small class="text-muted">Click to open</small>
                </div>

            </a>
        `;
    } else {
        fileHtml = `<span class="text-muted">No file uploaded</span>`;
    }

    modal.find('#editFilePreview').html(fileHtml);

    // ===== BUILDING & FLOOR =====
    modal.find('[name=building_id]').val(resource.building_id);

    // Load floors dynamically
    // loadFloors(resource.building_id, resource.floor_id);

    // ===== COMMERCIAL SPACE =====
    modal.find('[name=total_area]').val(resource.total_area);
    modal.find('[name=rent_rate]').val(resource.rent_rate);
    modal.find('[name=service_rate]').val(resource.service_rate);

    // ===== METER INFO =====
    modal.find('[name=meter_name]').val(resource.meter_name);
    modal.find('[name=general_meter]').val(resource.general_meter);
    modal.find('[name=main_meter]').val(resource.main_meter);

    // ===== OWNER =====
    modal.find('[name=owner_id]').val(resource.owner_id);
    modal.find('[name=agent_id]').val(resource.agent_id);
    modal.find('[name=commission]').val(resource.commission);
    // alert(resource.is_partitioned);
     // Handle Checkbox Population
        if (resource.is_partitioned === 1) {
            // alert("is_partitioned");
            modal.find('[name=is_partitioned]').prop('checked', true);
            modal.modal('show');
        } else {
                modal.modal('show');
        }
});


/* =========================
   LOAD FLOORS FUNCTION
========================= */
function loadFloors(building_id, selected_floor = null) {

    let floorSelect = $('#floor-select');

    floorSelect.html('<option>Loading...</option>');

    $.get('/buildings/get_floors/' + building_id, function (data) {

        floorSelect.html('<option value="">Select Floor</option>');

        data.forEach(function (floor) {
            floorSelect.append(`
                <option value="${floor.id}">
                    ${floor.floor_number} - ${floor.floor_type}
                </option>
            `);
        });

        // тнР THIS IS THE KEY PART
        if (selected_floor) {
            floorSelect.val(selected_floor);
        }
    });
}


/* =========================
   EDIT: BUILDING CHANGE
========================= */
$('#editModal').on('change', '#building-select', function () {

    let building_id = $(this).val();

    loadFloors(building_id);

});


/* =========================
   ADD MULTIPLE ROOMS
========================= */
$(document).on('click', '.addItem', function () {

    let modal = $(this).closest('.modal');
    let div = modal.find('.append-item');

    div.append(`
        <div class="form-group">
            <div class="d-flex">
                <div class="input-group row gx-0">
                    <input type="text" class="form-control" name="room_numbers[]" required>
                </div>
                <button type="button" class="btn btn--danger input-group-text border-0 removeRoomBtn ms-4">
                    <i class="las la-times me-0"></i>
                </button>
            </div>
        </div>
    `);

    div.removeClass('d-none');
});


/* =========================
   REMOVE ROOM INPUT
========================= */
$(document).on('click', '.removeRoomBtn', function () {
    $(this).closest('.form-group').remove();
});


/* =========================
   FIX MODAL FOCUS ISSUE
========================= */
$('#addModal, #editModal').on('shown.bs.modal', function () {
    $(document).off('focusin.modal');
});


/* =========================
   RESET ADD MODAL
========================= */
$('#addModal').on('hidden.bs.modal', function () {
    $(this).find('.append-item').html('');
});
    </script>
    <script>
  $(document).ready(function () {

    // Main calculation function
    function calculateRentRates(modal) {
        let dateRangeStr = modal.find('input[name="date"]').val();
        let totalRent = parseFloat(modal.find('input[name="rent_rate"]').val()) || 0;

        if (dateRangeStr && totalRent > 0) {
            let dates = dateRangeStr.split('-'); 
            
            if (dates.length >= 2) {
                let startDate = new Date(dates[0].trim());
                let endDate = new Date(dates[dates.length - 1].trim());

                if (!isNaN(startDate.getTime()) && !isNaN(endDate.getTime())) {
                    let timeDiff = endDate.getTime() - startDate.getTime();
                    let totalDays = (timeDiff / (1000 * 3600 * 24)); 
                    totalDays = totalDays > 0 ? totalDays : 1; 

                    let dailyRate = totalRent / totalDays;
                    let monthlyRate = dailyRate * 30; // standardizing 30-day month logic

                    modal.find('.daily-rent').val(dailyRate.toFixed(2));
                    modal.find('.monthly-rent').val(monthlyRate.toFixed(2));
                }
            }
        } else {
            modal.find('.daily-rent').val('');
            modal.find('.monthly-rent').val('');
        }
    }

    // ==========================================
    // ADD MODAL EVENTS
    // ==========================================
    $('#addModal').on('change input', 'input[name="date"], input[name="rent_rate"]', function () {
        calculateRentRates($('#addModal'));
    });


    // ==========================================
    // EDIT MODAL EVENTS
    // ==========================================
    
    // 1. Calculate in real-time when inputs change while editing
    $('#editModal').on('change input', 'input[name="date"], input[name="rent_rate"]', function () {
        calculateRentRates($('#editModal'));
    });

    // 2. Auto-calculate immediately as soon as the Edit Modal opens on screen
    $('#editModal').on('shown.bs.modal', function () {
        calculateRentRates($(this));
    });

});
</script>
@endpush
