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
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($requests as $item)
                                    <tr>
                                        <td>{{ $requests->firstItem() + $loop->index }}</td>

                                        <td>{{ $item->tenant->tenant_name ?? '' }}</td>
                                        <td>{{ $item->room->flat_name ?? '' }}</td>

                                        <td>{{ $item->title }}</td>
                                         <td>
                                            @if($item->images)
                                                <div class="image-container">
                                                    @foreach(array_slice(json_decode($item->images, true), -3) as $img)
                                                        <img src="{{ asset('uploads/maintenance_requests/' . $img) }}" 
                                                            width="40" 
                                                            height="40" 
                                                            class="me-1 zoom-img shadow-sm" 
                                                            style="object-fit: cover; border-radius: 4px;">
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ ucfirst($item->priority) }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>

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
                    {{ paginateLinks($requests) }}
                </div>

            </div>
        </div>
    </div>

    @include('admin.hotel.partials.maintenance_request_modal', [
          'tenants' => $tenants,
       ])
    <x-confirmation-modal />
        @can('admin.hotel.amenity.save')
            @push('breadcrumb-plugins')
                <button class="btn btn-sm btn-outline--primary cuModalBtn"
                    data-modal_title="@lang('Add New Request')"
                    type="button">
                    <i class="las la-plus"></i> @lang('Add New Request')
                </button>
            @endpush
        @endcan
@endsection

    @push('style-lib')
       <style>
            .zoom-img {
                transition: transform .3s ease; /* Smooth transition */
                cursor: zoom-in;
                position: relative;
                z-index: 1;
            }

            .zoom-img:hover {
                transform: scale(4); /* Adjust this number to change zoom size (4x) */
                z-index: 999; /* Ensures it pops up over other rows */
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                border: 1px solid #ddd;
            }

            /* Prevent the table cell from expanding when the image zooms */
            .image-container {
                display: flex;
                align-items: center;
            }
        </style>
       <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
    @endpush
     @push('script')
     <script>
                

(function ($) {
    "use strict";


    function toggleCompletionUpload(status, modal) {
        if (status === 'completed') {
            modal.find('.completion-uploads').slideDown();
            modal.find('[name="completion_images[]"]').attr('required', true);
        } else {
            modal.find('.completion-uploads').slideUp();
            modal.find('[name="completion_images[]"]').removeAttr('required');
        }
    }

    $(document).on('change', '.status-select', function() {
        let status = $(this).val();
        let modal = $(this).closest('.modal');
        toggleCompletionUpload(status, modal);
    });
    if ($.isFunction($.fn.popover)) {
        $('.zoom-img').popover({
            trigger: 'hover',
            placement: 'top',
            html: true,
            content: function () {
                return `<img src="${$(this).attr('src')}" style="width: 200px;" />`;
            }
        });
    }

    $('.cuModalBtn').on('click', function(){

        let data = $(this).data('resource');
        let modal = $('#RequestModal');
        let form = modal.find('form');

        form[0].reset();

        // RESET ACTION FIRST (VERY IMPORTANT)
        let baseAction = form.attr('data-base-action') || form.attr('action');

        if (data) {
        console.log(data);

            modal.find('.modal-title').text('Edit Request');

            form.find('[name=tenant_id]').val(data.tenant_id);
            form.find('[name=category_id]').val(data.category_id);
            form.find('[name=title]').val(data.title);
            form.find('[name=description]').val(data.description);
            form.find('[name=request_date]').val(data.request_date);
            form.find('[name=priority]').val(data.priority);
            form.find('[name=status]').val(data.status);

            form.attr('action', baseAction + '/' + data.id);

        } else {

            modal.find('.modal-title').text('Add Request');

            form.attr('action', baseAction.replace(/\/\d+$/, ''));
        }

        modal.modal('show');
    });

})(jQuery);
</script>
@endpush