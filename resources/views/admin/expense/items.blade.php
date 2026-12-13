@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('S.N.')</th>
                                <th>@lang('Item Name')</th>
                                <th>@lang('Template (Master)')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="fw-bold">{{ $item->name }}</span></td>
                                <td><span class="badge badge--dark">{{ $item->master->name }}</span></td>
                                <td>
                                    @if($item->status == 1)
                                        <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('Disabled')</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn--primary editBtn" 
                                        data-id="{{ $item->id }}" 
                                        data-name="{{ $item->name }}"
                                        data-master="{{ $item->master_id }}"
                                        data-status="{{ $item->status }}">
                                        <i class="la la-pen"></i> @lang('Edit')
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No items found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="itemModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add New Expense Item')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.expense.item.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Select Category (Master)')</label>
                        <select name="master_id" class="form-control" required>
                            <option value="">-- @lang('Select One') --</option>
                            @foreach($masters as $master)
                                <option value="{{ $master->id }}">{{ $master->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Item Name')</label>
                        <input type="text" name="name" class="form-control" placeholder="@lang('e.g. Wifi Bill')" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" 
                               data-bs-toggle="toggle" data-on="@lang('Active')" data-off="@lang('Disabled')" name="status">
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
    <button class="btn btn-sm btn--primary addBtn"><i class="las la-plus"></i> @lang('Add New Item')</button>
@endpush

@push('script')
<script>
    (function($){
        "use strict";

        $('.addBtn').on('click', function() {
            let modal = $('#itemModal');
            modal.find('.modal-title').text("@lang('Add New Expense Item')");
            modal.find('form')[0].reset();
            modal.find('input[name=id]').val('');
            modal.modal('show');
        });

        $('.editBtn').on('click', function() {
            let modal = $('#itemModal');
            modal.find('.modal-title').text("@lang('Edit Expense Item')");
            let data = $(this).data();
            
            modal.find('input[name=id]').val(data.id);
            modal.find('select[name=master_id]').val(data.master);
            modal.find('input[name=name]').val(data.name);
            
            if(data.status == 1){
                modal.find('input[name=status]').bootstrapToggle('on');
            } else {
                modal.find('input[name=status]').bootstrapToggle('off');
            }
            
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush