@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('SL')</th>
                                <th>@lang('Department Name')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $department)
                            <tr>
                                <td>{{ $departments->firstItem() + $loop->index }}</td>
                                <td><span class="text--info fw-bold">{{ __($department->name) }}</span></td>
                                <td>
                                    <div class="button--group">
                                        <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                            data-resource="{{ $department }}"
                                            data-modal_title="@lang('Edit Department')">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="100%" class="text-center text-muted">@lang('No departments found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($departments->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($departments) }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Department Modal --}}
<div id="cuModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Department')</h5>
                <button type="button" class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.employee.department.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Department Name')</label>
                        <input type="text" name="name" class="form-control" required placeholder="@lang('e.g. Housekeeping, Security, Management')">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Department')">
        <i class="las la-plus"></i> @lang('Add New')
    </button>
@endpush