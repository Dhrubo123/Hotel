@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <!-- Added Table Search Header -->
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="card-title mb-0"></h5>
                    <div style="max-width: 300px; width: 100%;">
                        <div class="input-group">
                            <input type="text" id="tableSearch" class="form-control form-control-sm" placeholder="Search with any Parameters">
                            <span class="input-group-text bg--primary text-white py-0 px-2">
                                <i class="las la-search"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <!-- Added id="partitionTable" here -->
                        <table class="table table--light style--two" id="partitionTable">
                            <thead>
                                <tr>
                                    <th>@lang('Parent Unit')</th>
                                    <th>@lang('Partition Name')</th>
                                    <th>@lang('Area')</th>
                                    <th>@lang('Rent Rate')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($partitions as $item)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ __($item->room->building->name) }}</span>
                                            <br>
                                            <span class="small text--primary">{{ __($item->room->flat_name) }}</span>
                                        </td>
                                        <td><span class="text--info fw-bold">{{ __($item->partition_name) }}</span></td>
                                        <td>{{ $item->total_area }} @lang('Sqft')</td>
                                        <td>{{ showAmount($item->rent_rate) }} </td>
                                        <td>@php echo $item->statusBadge @endphp</td>
                                        <td>
                                            <div class="button--group">
                                                <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $item }}" data-modal_title="@lang('Edit Partition')">
                                                    <i class="la la-pencil"></i>@lang('Edit')
                                                </button>
                                                
                                                @if($item->status == 1)
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn" data-action="{{ route('admin.hotel.partition.status', $item->id) }}" data-question="@lang('Are you sure to disable this partition?')">
                                                        <i class="la la-eye-slash"></i>@lang('Disable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--success confirmationBtn" data-action="{{ route('admin.hotel.partition.status', $item->id) }}" data-question="@lang('Are you sure to enable this partition?')">
                                                        <i class="la la-eye"></i>@lang('Enable')
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Added class="no-data-row" here -->
                                    <tr class="no-data-row">
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($partitions->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($partitions) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Partition Modal --}}
    <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.hotel.partition.save') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Parent Flat/Unit')</label>
                            <select name="room_id" class="form-control" required>
                                <option value="" selected disabled>@lang('Select Partitioned Flat')</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}">
                                        {{ __($room->building->name) }} - {{ __($room->flat_name) }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text--info">@lang('Only flats marked as "Partitioned" are listed here.')</small>
                        </div>
                        
                        <div class="form-group">
                            <label>@lang('Partition Name/No.')</label>
                            <input type="text" name="partition_name" class="form-control" placeholder="@lang('e.g. Bed-01 or Room-A')" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Area (Sqft)')</label>
                                    <input type="number" step="any" name="total_area" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Rent Rate')</label>
                                    <div class="input-group">
                                        <input type="number" step="any" name="rent_rate" class="form-control" required>
                                        <span class="input-group-text"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Partition')">
        <i class="las la-plus"></i>@lang('Add New')
    </button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        // cuModal handles both Add and Edit based on data-resource
        $('.cuModalBtn').on('click', function () {
            let data = $(this).data('resource');
            let modal = $('#cuModal');
            let form = modal.find('form');
            form[0].reset();
            
            let baseAction = "{{ route('admin.hotel.partition.save') }}";

            if (data) {
                form.attr('action', baseAction + '/' + data.id);
                form.find('[name=room_id]').val(data.room_id);
                form.find('[name=partition_name]').val(data.partition_name);
                form.find('[name=total_area]').val(data.total_area);
                form.find('[name=rent_rate]').val(data.rent_rate);
                form.find('[name=service_rate]').val(data.service_rate);
            } else {
                form.attr('action', baseAction);
            }
        });

        // --- New jQuery Real-Time Table Search Logic ---
        $('#tableSearch').on('keyup', function () {
            let value = $(this).val().toLowerCase();
            
            $("#partitionTable tbody tr").filter(function () {
                // Safeguard against hiding the default system "No Data" row
                if ($(this).hasClass('no-data-row')) return;
                
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

    })(jQuery);
</script>
@endpush