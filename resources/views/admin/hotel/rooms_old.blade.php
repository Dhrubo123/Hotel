@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Room Number')</th>
                                    <th>@lang('Type')</th>
                                    <th>@lang('Status')</th>
                                    @can(['admin.hotel.room.status', 'admin.hotel.room.add'])
                                        <th>@lang('Action')</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rooms as $room)
                                    <tr>
                                        <td> {{ $room->room_number }}</td>
                                        <td>{{ __($room->roomType->name) }}</td>
                                        <td> @php echo $room->statusBadge @endphp </td>
                                        @can(['admin.hotel.room.status', 'admin.hotel.room.add'])
                                            <td>
                                                <div class="button--group">
                                                    @can('admin.hotel.room.add')
                                                        <button class="btn btn-sm btn-outline--primary editBtn" data-resource="{{ $room }}"><i class="las la-pencil-alt"></i> @lang('Edit')</button>
                                                    @endcan

                                                    @if ($room->status == Status::ENABLE)
                                                        <button class="btn btn-sm btn-outline--danger confirmationBtn" data-action="{{ route('admin.hotel.room.status', $room->id) }}" data-question="@lang('Are your to disable this room?')" type="button">
                                                            <i class="la la-eye-slash"></i>@lang('Disable')
                                                        </button>
                                                    @else
                                                        <button class="btn btn-sm btn-outline--success confirmationBtn" data-action="{{ route('admin.hotel.room.status', $room->id) }}" data-question="@lang('Are your to enable this room?')" type="button">
                                                            <i class="la la-eye"></i>@lang('Enable')
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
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
                        <h5 class="modal-title">@lang('Add New Room')</h5>
                        <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                            <i class="las la-times"></i>
                        </button>
                    </div>
                    <form action="{{ route('admin.hotel.room.add') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="modal-body">
                            <div class="form-group">
                            <label>Building</label>
                            <select class="form-control" name="building_id" id="building" required>
                                <option value="">Select Building</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Floor</label>
                            <select class="form-control" name="floor_id" id="floor" required>
                                <option value="">Select Floor</option>
                            </select>
                        </div>
                            <div class="form-group">
                                <label>@lang('Room Type')</label>
                                <select class="form-control" name="room_type_id" required>
                                    <option disabled selected value="">@lang('Select One')</option>
                                    @foreach ($roomTypes as $roomType)
                                        <option value="{{ $roomType->id }}">{{ __($roomType->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>@lang('Room Number')</label>

                                <div class="d-flex">
                                    <div class="input-group row gx-0">
                                        <input type="text" class="form-control" name=room_numbers[]" required>
                                    </div>
                                    <button class="btn btn--success input-group-text border-0 addItem flex-shrink-0 ms-4" type="button"><i class="las la-plus me-0"></i></button>
                                </div>
                            </div>

                            <div class="append-item d-none"></div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

    @can('admin.hotel.room.add')
        <div class="modal fade" id="editModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Update Room')</h5>
                        <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                            <i class="las la-times"></i>
                        </button>
                    </div>
                    <form action="" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                            <label>Building</label>
                            <select class="form-control" name="building_id" id="building-select" required>
                                <option value="">Select Building</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Floor</label>
                            <select class="form-control" name="floor_id" id="floor-select" required>
                                <option value="">Select Floor</option>
                            </select>
                        </div>
                            <div class="form-group">
                                <label>@lang('Room Type')</label>
                                <select class="form-control" name="room_type_id" required>
                                    <option disabled selected value="">@lang('Select One')</option>
                                    @foreach ($roomTypes as $roomType)
                                        <option value="{{ $roomType->id }}">{{ __($roomType->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>@lang('Room Number')</label>
                                <input class="form-control" name="room_number" required type="text">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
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

@push('script')
    <script>
      "use strict";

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
    let route = `{{ route('admin.hotel.room.update', '') }}/${resource.id}`;

    modal.find('form').attr('action', route);

    // Set simple fields
    modal.find('[name=room_type_id]').val(resource.room_type_id);
    modal.find('[name=room_number]').val(resource.room_number);

    // Set building FIRST
    modal.find('[name=building_id]').val(resource.building_id);

    // Load floors then set selected floor
    loadFloors(resource.building_id, resource.floor_id);

    modal.modal('show');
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

        // ⭐ THIS IS THE KEY PART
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
@endpush
