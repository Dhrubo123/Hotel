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
                                    <th>@lang('Building')</th>
                                    <th>@lang('Floor')</th>
                                    <th>@lang('Unit Number')</th>
                                    <th>@lang('Unit Type')</th>
                                    <th>@lang('Size (Sqft)')</th>
                                    <th>@lang('Image')</th>
                                    <th>@lang('Bedrooms')</th>
                                    <th>@lang('Bathrooms')</th>
                                    <th>@lang('Parking Slot')</th>
                                    <th>@lang('Status')</th>
                                    @can(['admin.hotel.unit.save', 'admin.hotel.unit.status'])
                                        <th>@lang('Action')</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($units as $item)
                                    <tr>
                                        <td><span class="me-2">{{ $units->firstItem() + $loop->index }}.</span></td>

                                        <td>{{ @$item->building->name }}</td>
                                        <td>{{ @$item->floor->floor_number }}</td>
                                        <td>{{ $item->unit_number }}</td>
                                        <td>{{ ucwords(str_replace('_', ' ', $item->unit_type)) }}</td>
                                        <td>{{ $item->size_sqft }}</td>
                                        <td>
                                            @if($item->images)
                                                @foreach(array_slice(json_decode($item->images, true), -1) as $img)
                                                    <img src="{{ asset('uploads/units/' . $img) }}" width="40" class="me-1">
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>{{ $item->bedrooms }}</td>
                                        <td>{{ $item->bathrooms }}</td>
                                        <td>{{ $item->parking_slot ?? '--' }}</td>

                                        <td>
                                            @php echo $item->statusBadge @endphp
                                        </td>

                                        @can(['admin.hotel.unit.save', 'admin.hotel.unit.status'])
                                            <td>
                                                <div class="button--group">

                                                    @can('admin.hotel.unit.save')
                                                        <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                            data-resource="{{ $item }}" data-modal_title="@lang('Update Unit')"
                                                            type="button">
                                                            <i class="la la-pencil"></i>@lang('Edit')
                                                        </button>
                                                    @endcan

                                                    @can('admin.hotel.unit.status')
                                                        <button class="btn btn-sm btn-outline--info confirmationBtn"
                                                            data-action="{{ route('admin.hotel.unit.status', $item->id) }}"
                                                            data-question="@lang('Are you sure to change this unit status?')"
                                                            type="button">
                                                            <i class="la la-sync"></i> @lang('Change Status')
                                                        </button>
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

                @if ($units->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($units) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @can('admin.hotel.unit.save')
        <div class="modal fade" id="cuModal" role="dialog" tabindex="-1">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Add Unit')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <form action="{{ route('admin.hotel.unit.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body">
                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>@lang('Building')</label>
                                    <select name="building_id" class="form-control building-select" required>
                                        <option value="">@lang('Select Building')</option>
                                        @foreach($buildings as $building)
                                            <option value="{{ $building->id }}">{{ $building->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Floor')</label>
                                    <select name="floor_id" class="form-control floor-select" required>
                                        <option value="">@lang('Select Floor')</option>
                                        @foreach($floors as $floor)
                                            <option value="{{ $floor->id }}" data-building="{{ $floor->building_id }}">
                                                {{ $floor->floor_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Unit Number')</label>
                                    <input class="form-control" name="unit_number" required type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Unit Type')</label>
                                    <select class="form-control" name="unit_type" required>
                                        <option value="studio">@lang('Studio')</option>
                                        <option value="apartment">@lang('Apartment')</option>
                                        <option value="flat">@lang('Flat')</option>
                                        <option value="office">@lang('Office')</option>
                                        <option value="shop">@lang('Shop')</option>
                                        <option value="duplex">@lang('Duplex')</option>
                                        <option value="penthouse">@lang('Penthouse')</option>
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Size (Sqft)')</label>
                                    <input class="form-control" name="size_sqft" type="number" step="0.01">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Bedrooms')</label>
                                    <input class="form-control" name="bedrooms" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Bathrooms')</label>
                                    <input class="form-control" name="bathrooms" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Parking Slot')</label>
                                    <input class="form-control" name="parking_slot" type="text">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Status')</label>
                                    <select class="form-control" name="status" required>
                                        <option value="available">@lang('Available')</option>
                                        <option value="sold">@lang('Sold')</option>
                                        <option value="rented">@lang('Rented')</option>
                                    </select>
                                </div>
                                <div class="col-md-12 form-group">
                                    <label>@lang('Unit Images')</label>
                                    <input class="form-control" name="images[]" multiple type="file">
                                </div>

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

    @can('admin.hotel.unit.status')
        <x-confirmation-modal />
    @endcan
@endsection

@can('admin.hotel.unit.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Unit')" type="button">
            <i class="las la-plus"></i>@lang('Add New')
        </button>
    @endpush
@endcan

@push('script')
    <script>
        (function ($) {
            "use strict";

            $('#cuModal').on('shown.bs.modal', function () {
                $(document).off('focusin.modal');
            });

            $('.building-select').on('change', function () {
                let buildingId = $(this).val();
                let floorSelect = $('.floor-select');

                floorSelect.find('option').hide();
                floorSelect.find('option:first').show();

                if (buildingId) {
                    floorSelect.find('option[data-building="' + buildingId + '"]').show();
                }

                floorSelect.val('');
            });

        })(jQuery);
    </script>
@endpush