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
                                    <th>Unit</th>
                                    <th>Title</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($charges as $item)
                                    <tr>
                                        <td>{{ $charges->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->room->flat_name ?? '' }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->amount }}</td>
                                        <td>{{ $item->due_date }}</td>
                                        <td>{{ ucfirst($item->status) }}</td>
                                        <td>
                                            <div class="button--group">
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                                data-resource="{{ $item }}" data-modal_title="@lang('Edit Charge')">
                                                Edit
                                            </button>
                                            
                                            </div>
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
                    {{ paginateLinks($charges) }}
                </div>

            </div>
        </div>
    </div>

    {{-- Modal --}}
    @include('admin.hotel.partials.maintenance_charge_modal', [
    'units' => $units
])
        {{-- Confirmation --}}
        <x-confirmation-modal />
        @can('admin.hotel.amenity.save')
            @push('breadcrumb-plugins')
                <button class="btn btn-sm btn-outline--primary cuModalBtn"
                    data-modal_title="@lang('Add New Charge')"
                    type="button">
                    <i class="las la-plus"></i> @lang('Add New Charge')
                </button>
            @endpush
        @endcan

@endsection
   @push('script')
<script>
(function($){
    "use strict";

    $('.cuModalBtn').on('click', function(){

        let data = $(this).data('resource');
        let modal = $('#ChargeModal');

        modal.find('form')[0].reset();

        if(data){
            modal.find('.modal-title').text('Edit Charge');

            modal.find('[name=unit_id]').val(data.unit_id);
            modal.find('[name=title]').val(data.title);
            modal.find('[name=amount]').val(data.amount);
            modal.find('[name=due_date]').val(data.due_date);
            modal.find('[name=status]').val(data.status);

            let action = modal.find('form').attr('action');
            modal.find('form').attr('action', action + '/' + data.id);

        } else {
            modal.find('.modal-title').text('Add Charge');

            let action = modal.find('form').attr('action');
            modal.find('form').attr('action', action.replace(/\/\d+$/, ''));
        }

        modal.modal('show');
    });

})(jQuery);
</script>
@endpush