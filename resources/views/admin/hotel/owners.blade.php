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
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Emirates ID</th>
                                    <th>Photo</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($owners as $item)
                                    <tr>
                                        <td>{{ $owners->firstItem() + $loop->index }}</td>

                                        <td>{{ $item->owner_name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->emirates_id }}</td>

                                        <td>
                                            @if($item->photo)
                                                <img src="{{ asset('uploads/owners/' . $item->photo) }}" width="40">
                                            @endif
                                        </td>

                                        <td>@php echo $item->statusBadge @endphp</td>

                                        <td>
                                            <a href="{{ route('admin.hotel.owner.details', $item->id) }}"
                                                class="btn btn-sm btn-outline--info">
                                                <i class="las la-history"></i> Details
                                             </a>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                data-resource="{{ $item }}" data-modal_title="Edit Owner">
                                                Edit
                                            </button>

                                            @if ($item->status)
                                                <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                    data-action="{{ route('admin.hotel.owner.status', $item->id) }}"
                                                    data-question="Disable this owner?">
                                                    Disable
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                    data-action="{{ route('admin.hotel.owner.status', $item->id) }}"
                                                    data-question="Enable this owner?">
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
                    {{ paginateLinks($owners) }}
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

                <form action="{{ route('admin.hotel.owner.save') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" name="owner_name" required>
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input class="form-control" required name="phone">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input class="form-control" name="email">
                        </div>

                        <div class="form-group">
                            <label>Emirates ID</label>
                            <input class="form-control" required name="emirates_id">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea class="form-control" required name="address"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Photo</label>
                            <input class="form-control" name="photo" type="file">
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
    @can('admin.hotel.owner.status')
        <x-confirmation-modal />
    @endcan
@endsection
@can('admin.hotel.owner.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Owner')" type="button">
            <i class="las la-plus"></i>@lang('Add New ')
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