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
                                    <th>@lang('Floor Number')</th>
                                    <th>@lang('Floor Type')</th>
                                    <th>@lang('Total Units')</th>
                                    <th>@lang('Images')</th>
                                    <th>@lang('Status')</th>
                                    @can(['admin.hotel.floor.save', 'admin.hotel.floor.status'])
                                        <th>@lang('Action')</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($floors as $item)
                                    <tr>
                                        <td><span class="me-2">{{ $floors->firstItem() + $loop->index }}.</span></td>

                                        <td>{{ @$item->building->name }}</td>

                                        <td>{{ $item->floor_number }}</td>

                                        <td>{{ ucwords(str_replace('_', ' ', $item->floor_type)) }}</td>

                                        <td>{{ $item->total_units }}</td>

                                        <td>
                                            @if($item->images)
                                                @foreach(array_slice(json_decode($item->images, true), -3) as $img)
                                                    <img src="{{ asset('uploads/floors/' . $img) }}" width="40" class="me-1">
                                                @endforeach
                                            @endif
                                        </td>

                                        <td>
                                            @php echo $item->statusBadge @endphp
                                        </td>

                                        @can(['admin.hotel.floor.save', 'admin.hotel.floor.status'])
                                            <td>
                                                <div class="button--group">

                                                    @can('admin.hotel.floor.save')
                                                        <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                            data-resource="{{ $item }}" data-modal_title="@lang('Update Floor')"
                                                            type="button">
                                                            <i class="la la-pencil"></i>@lang('Edit')
                                                        </button>
                                                    @endcan

                                                    @can('admin.hotel.floor.status')
                                                        @if ($item->status == Status::DISABLE)
                                                            <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                                data-action="{{ route('admin.hotel.floor.status', $item->id) }}"
                                                                data-question="@lang('Are you sure to enable this floor?')" type="button">
                                                                <i class="la la-eye"></i> @lang('Enable')
                                                            </button>
                                                        @else
                                                            <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                                data-action="{{ route('admin.hotel.floor.status', $item->id) }}"
                                                                data-question="@lang('Are you sure to disable this floor?')" type="button">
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

                @if ($floors->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($floors) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @can('admin.hotel.floor.save')
        <div class="modal fade" id="cuModal" role="dialog" tabindex="-1">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Add Floor')</h5>
                        <button class="close" data-bs-dismiss="modal">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <form action="{{ route('admin.hotel.floor.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body">
                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>@lang('Building')</label>
                                    <select name="building_id" class="form-control" required>
                                        <option value="">@lang('Select Building')</option>
                                        @foreach(\App\Models\Building::where('status', 1)->get() as $building)
                                            <option value="{{ $building->id }}">{{ $building->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Floor Number')</label>
                                    <input class="form-control" name="floor_number" required type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Floor Type')</label>
                                    <select class="form-control" name="floor_type" required>
                                        <option value="residential">@lang('Residential')</option>
                                        <option value="commercial">@lang('Commercial')</option>
                                        <option value="parking">@lang('Parking')</option>
                                        <option value="mixed">@lang('Mixed')</option>
                                        <option value="office">@lang('Office')</option>
                                        <option value="service">@lang('Service')</option>
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Total Units')</label>
                                    <input class="form-control" name="total_units" type="number">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>@lang('Status')</label>
                                    <select class="form-control" name="status" required>
                                        <option value="1">@lang('Active')</option>
                                        <option value="0">@lang('Inactive')</option>
                                    </select>
                                </div>

                                <div class="col-md-12 form-group">
                                    <label>@lang('Floor Images')</label>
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

    @can('admin.hotel.floor.status')
        <x-confirmation-modal />
    @endcan
@endsection

@can('admin.hotel.floor.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Floor')" type="button">
            <i class="las la-plus"></i>@lang('Add New')
        </button>
    @endpush
@endcan

@push('script')
    <script>
        (function ($) {
            "use strict";

            $('#cuModal').on('shown.bs.modal', function (e) {
                $(document).off('focusin.modal');
            });

        })(jQuery);
    </script>
@endpush