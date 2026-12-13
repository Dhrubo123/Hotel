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
                                    <th>SL.</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('City')</th>
                                    <th>@lang('Division')</th>
                                    <th>@lang('Zip')</th>
                                    <th>@lang('Country')</th>
                                    {{-- <th>Image</th> --}}
                                    <th>@lang('Status')</th>
                                    @can(['admin.building.save', 'admin.building.status'])
                                        <th>@lang('Action')</th>
                                    @endcan
                                </tr>
                            </thead>
                        <tbody>
                            @forelse($buildings as $item)
                                <tr>
                                    <td><span class="me-2">{{ $buildings->firstItem() + $loop->index }}.</span></td>

                                    <td>

                                        {{ $item->name }}
                                    </td>


                                    <td>{{ $item->city }}</td>


                                    <td>{{ $item->division }}</td>

                                    <td>{{ $item->zip }}</td>

                                    <td>{{ $item->country }}</td>

                                    {{-- <td>
                                    @if($item->images)
                                        @foreach(array_slice(json_decode($item->images, true), -3) as $img)
                                            <img src="{{ asset('uploads/buildings/' . $img) }}" width="40" class="me-1">
                                        @endforeach
                                    @endif
                                    </td> --}}

                                    <td>
                                        @php echo $item->statusBadge @endphp
                                    </td>

                                    @can(['admin.building.save', 'admin.building.status'])
                                        <td>
                                            <div class="button--group">

                                                @can('admin.building.save')
                                                    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $item }}"
                                                        data-modal_title="@lang('Update Building')" type="button">

                                                        <i class="la la-pencil"></i>@lang('Edit')
                                                    </button>
                                                @endcan


                                                @can('admin.hotel.building.status')
                                                    @if ($item->status == Status::DISABLE)

                                                        <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                            data-action="{{ route('admin.hotel.building.status', $item->id) }}"
                                                            data-question="@lang('Are you sure to enable this building?')" type="button">

                                                            <i class="la la-eye"></i> @lang('Enable')
                                                        </button>

                                                    @else

                                                        <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                            data-action="{{ route('admin.hotel.building.status', $item->id) }}"
                                                            data-question="@lang('Are you sure to disable this building?')" type="button">

                                                            <i class="la la-eye-slash"></i> @lang('Disable')
                                                        </button>

                                                    @endif
                                                @endcan

                                            </div>
                                        </td>
                                    @endcan

                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">
                                        {{ __($emptyMessage) }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        </table>
                    </div>
                </div>
                @if ($buildings->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($buildings) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @can('admin.hotel.amenity.save')
        {{-- Add METHOD MODAL --}}
        {{-- Add Building MODAL --}}
        <div class="modal fade" id="cuModal" role="dialog" tabindex="-1">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Add Building')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <form action="{{ route('admin.hotel.building.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body">
                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>@lang('Building Name')</label>
                                    <input class="form-control" name="name" required type="text">
                                </div>

                                {{-- <div class="col-md-6 form-group">
                                    <label>@lang('Developer Name')</label>
                                    <input class="form-control" name="developer_name" type="text">
                                </div> --}}

                                <div class="col-md-6 form-group">
                                    <label>@lang('Address')</label>
                                    <input class="form-control" required name="address" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('City')</label>
                                    <input class="form-control" required name="city" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Division')</label>
                                    <input class="form-control" required name="division" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Zip')</label>
                                    <input class="form-control" required name="zip" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Country')</label>
                                    <input class="form-control" required name="country" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="building-owner-name">@lang('Owner Name')</label>
                                    <input class="form-control" id="building-owner-name" name="owner_name" type="text" maxlength="255" data-preserve-text required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="building-makani-number">@lang('Makani Number')</label>
                                    <input class="form-control" id="building-makani-number" name="makani_number" type="text" maxlength="100" data-preserve-text required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="building-plot-no">@lang('Plot No')</label>
                                    <input class="form-control" id="building-plot-no" name="plot_no" type="text" maxlength="100" data-preserve-text required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="building-dm-no">@lang('DM No')</label>
                                    <input class="form-control" id="building-dm-no" name="dm_no" type="text" maxlength="100" data-preserve-text required>
                                </div>

                                {{-- <div class="col-md-6 form-group">
                                    <label>@lang('Area / Zone')</label>
                                    <input class="form-control" name="area" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Construction Year')</label>
                                    <input class="form-control" name="construction_year" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Total Floors')</label>
                                    <input class="form-control" name="total_floors" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Total Units')</label>
                                    <input class="form-control" name="total_units" type="number">
                                </div> --}}

                                {{-- <div class="col-md-6 form-group">
                                    <label>@lang('Total Area')</label>
                                    <input class="form-control" name="total_area" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Total Land Area')</label>
                                    <input class="form-control" name="total_land_area" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Lift Count')</label>
                                    <input class="form-control" name="lift_count" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Parking Floors')</label>
                                    <input class="form-control" name="parking_floors" type="number">
                                </div> --}}

                                <div class="col-md-6 form-group">
                                    <label>@lang('Status')</label>
                                    <select class="form-control" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                                {{-- <div class="col-md-12 form-group">
                                    <label>@lang('Building Images')</label>
                                    <input class="form-control" name="images[]" multiple type="file">
                                </div> --}}

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn--primary w-100">@lang('Submit')</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    @endcan
    @can('admin.hotel.amenity.status')
        <x-confirmation-modal />
    @endcan
@endsection
@can('admin.hotel.amenity.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Building')" type="button">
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
