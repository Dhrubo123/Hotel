@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $item)
                                    <tr>
                                        <td>{{ __($item->name) }}</td>
                                        <td>@php echo $item->statusBadge @endphp</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $item }}">
                                                <i class="la la-pencil"></i> @lang('Edit')
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">@lang('No category found')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Category Modal --}}
    <div id="RequestModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.hotel.maintenance.category.save') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Category Name')</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add Category')">
        <i class="las la-plus"></i> @lang('Add New')
    </button>
@endpush
@push('script')
<script>
    (function ($) {
        "use strict";

        $('.cuModalBtn').on('click', function() {
            let data = $(this).data('resource');
            let modal = $('#RequestModal'); // This ID must match the ID in your Category Modal
            let form = modal.find('form');

            // 1. Reset the form to clear previous inputs
            form[0].reset();

            // 2. Define the Base Action Route (The "Add" route)
            let baseAction = "{{ route('admin.hotel.maintenance.category.save') }}";

            if (data) {
                // --- EDIT MODE ---
                modal.find('.modal-title').text("@lang('Edit Maintenance Category')");
                
                // Populate the name field
                form.find('[name=name]').val(data.name);
                
                // Update form action to include the ID for updating
                form.attr('action', baseAction + '/' + data.id);
            } else {
                // --- ADD MODE ---
                modal.find('.modal-title').text("@lang('Add Maintenance Category')");
                
                // Ensure action is the base route without an ID
                form.attr('action', baseAction);
            }

            modal.modal('show');
        });

    })(jQuery);
</script>
@endpush