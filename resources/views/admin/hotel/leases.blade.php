@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table--light">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Tenant</th>
                                    <th>Unit</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Rent</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($leases as $item)
                                    <tr>
                                        <td>{{ $leases->firstItem() + $loop->index }}</td>

                                        <td>{{ $item->tenant->tenant_name ?? '' }}</td>
                                        <td>{{ $item->unit->unit_number ?? '' }}</td>

                                        <td>{{ $item->start_date }}</td>
                                        <td>{{ $item->end_date }}</td>

                                        <td>{{ $item->monthly_rent }}</td>
                                        <td>{{ ucfirst($item->lease_status) }}</td>

                                        <td>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                data-resource="{{ $item }}">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center">No Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    {{ paginateLinks($leases) }}
                </div>

            </div>
        </div>
    </div>

    {{-- Modal --}}
    @include('admin.hotel.partials.lease_modal', [
        'tenants' => $tenants,
        'units' => $units
    ])
@endsection
@can('admin.hotel.amenity.save')
    @push('breadcrumb-plugins')
        <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Amenity')" type="button">
            <i class="las la-plus"></i>@lang('Add New ')
        </button>
    @endpush
@endcan
@push('script')
    <script>
        (function ($) {
            "use strict";

            $('.cuModalBtn').on('click', function () {

                let data = $(this).data('resource');
                let modal = $('#LeaseModal');

                modal.find('form')[0].reset();

                if (data) {

                    modal.find('.modal-title').text('Edit Lease');

                    modal.find('[name=tenant_id]').val(data.tenant_id);
                    modal.find('[name=unit_id]').val(data.unit_id);

                    modal.find('[name=start_date]').val(data.start_date);
                    modal.find('[name=end_date]').val(data.end_date);

                    modal.find('[name=monthly_rent]').val(data.monthly_rent);
                    modal.find('[name=security_deposit]').val(data.security_deposit);

                    modal.find('[name=lease_status]').val(data.lease_status);

                    let action = modal.find('form').attr('action');
                    modal.find('form').attr('action', action + '/' + data.id);

                } else {

                    modal.find('.modal-title').text('Add Lease');

                    let action = modal.find('form').attr('action');
                    modal.find('form').attr('action', action.replace(/\/\d+$/, ''));
                }

                modal.modal('show');
            });

        })(jQuery);
    </script>
@endpush