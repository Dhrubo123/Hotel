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
                                    <th>Month</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($payments as $item)
                                    <tr>
                                        <td>{{ $payments->firstItem() + $loop->index }}</td>

                                        <td>{{ $item->lease->tenant->tenant_name ?? '' }}</td>
                                        <td>{{ $item->lease->unit->unit_number ?? '' }}</td>

                                        <td>{{ $item->payment_month }}</td>
                                        <td>{{ $item->amount }}</td>

                                        <td>
                                            @if($item->status)
                                                <span class="badge bg-success">Paid</span>
                                            @else
                                                <span class="badge bg-danger">Pending</span>
                                            @endif
                                        </td>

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
                    {{ paginateLinks($payments) }}
                </div>

            </div>
        </div>
    </div>

    @include('admin.hotel.partials.rent_modal', ['leases' => $leases])
@endsection
@push('script')
    <script>
        (function ($) {
            "use strict";

            $('.cuModalBtn').on('click', function () {

                let data = $(this).data('resource');
                let modal = $('#RentModal');

                modal.find('form')[0].reset();

                if (data) {

                    modal.find('.modal-title').text('Edit Payment');

                    modal.find('[name=lease_id]').val(data.lease_id);
                    modal.find('[name=payment_month]').val(data.payment_month);
                    modal.find('[name=amount]').val(data.amount);
                    modal.find('[name=payment_date]').val(data.payment_date);
                    modal.find('[name=payment_method]').val(data.payment_method);
                    modal.find('[name=transaction_id]').val(data.transaction_id);
                    modal.find('[name=status]').val(data.status);

                    let action = modal.find('form').attr('action');
                    modal.find('form').attr('action', action + '/' + data.id);

                } else {

                    modal.find('.modal-title').text('Add Payment');

                    let action = modal.find('form').attr('action');
                    modal.find('form').attr('action', action.replace(/\/\d+$/, ''));
                }

                modal.modal('show');

            });

        })(jQuery);
    </script>
@endpush