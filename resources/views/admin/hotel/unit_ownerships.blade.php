@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Owner</th>
                                    <th>Unit</th>
                                    <th>Purchase Date</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($ownerships as $item)
                                    <tr>
                                        <td>{{ $ownerships->firstItem() + $loop->index }}</td>

                                        <td>{{ $item->owner->owner_name ?? '' }}</td>
                                        <td>{{ $item->room->room_number ?? '' }}</td>

                                        <td>{{ $item->purchase_date }}</td>
                                        <td>{{ $item->purchase_price }}</td>

                                        <td>@php echo $item->statusBadge @endphp</td>

                                        <td>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $item }}"
                                                data-modal_title="Edit Ownership">
                                                Edit
                                            </button>

                                            @if ($item->status)
                                                <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                    data-action="{{ route('admin.hotel.unitOwnership.status', $item->id) }}">
                                                    Disable
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                    data-action="{{ route('admin.hotel.unitOwnership.status', $item->id) }}">
                                                    Enable
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center">No Data Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    {{-- {{ paginateLinks($owners) }} --}}
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="cuModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add Owner</h5>
                    <button class="close" data-bs-dismiss="modal">
                        <i class="las la-times"></i>
                    </button>
                </div>

            <form action="{{ route('admin.hotel.unitOwnership.save') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Owner</label>
                        <select class="form-control" name="owner_id" required>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}">{{ $owner->owner_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <select class="form-control" name="unit_id" required>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->room_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Purchase Date</label>
                        <input type="date" class="form-control" name="purchase_date">
                    </div>

                    <div class="form-group">
                        <label>Purchase Price</label>
                        <input type="number" step="0.01" class="form-control" name="purchase_price">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn--primary w-100">Submit</button>
                </div>
            </form>
            </div>
        </div>
    </div>
    @can('admin.hotel.unitOwnership.status')
        <x-confirmation-modal />
    @endcan
@endsection
@can('admin.hotel.unitOwnership.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Assign Ownership')" type="button">
            <i class="las la-plus"></i>@lang('Assign Ownership')
        </button>
    @endpush
@endcan

@push('style-lib')
    <link href="{{ asset('assets/admin/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/admin/js/fontawesome-iconpicker.js') }}"></script>
@endpush

@push('script')
    <script>
        (function ($) {
            "use strict";

            $('#cuModal').on('shown.bs.modal', function (e) {
                $(document).off('focusin.modal');
            });

            $('.iconPicker').iconpicker().on('iconpickerSelected', function (e) {
                $('.iconPicker').val(`<i class="${e.iconpickerValue}"></i>`);
            });

        })(jQuery);
    </script>
@endpush