@extends('admin.layouts.app')
@section('panel')

    <div class="card b-radius--10 mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-dark fw-bold">
                        <i class="las la-file-invoice-dollar text--success"></i> @lang('Income Bills')
                    </h4>
                    <p class="text-muted mb-0">@lang('Track and manage all income bill by month, type, and project location')</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-outline--dark btn-sm">
                        <i class="las la-arrow-left"></i> @lang('Back')
                    </a>
                    @can('admin.income.bill.save')
                        <button class="btn btn--success btn-sm cuModalBtn" data-modal_title="@lang('Create Income Bill')">
                            <i class="las la-plus"></i> @lang('Create Bill')
                        </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="card b-radius--10 mb-4 border--success" style="border-left: 5px solid #28c76f !important;">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg--light p-2 rounded text--success">
                        <i class="las la-sync-alt fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">@lang('Monthly Batch Process')</h6>
                        <small class="text-muted">@lang('Generate all pending bills by batch process in a click! Only once in a month.')</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn--success px-4">
                        <i class="las la-sync"></i> @lang('Batch Process')
                    </button>
                    <button class="btn btn-link text-muted p-0"><i class="las la-times"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <form action="" method="GET" class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm w-auto">
                                <span class="input-group-text bg-white border-end-0"><i class="las la-search"></i></span>
                                <input type="text" name="search" class="form-control border-start-0" placeholder="@lang('Search...')">
                                <button class="btn btn--primary" type="submit">@lang('Go')</button>
                            </div>
                            <div class="d-flex align-items-center gap-2 ms-3">
                                <small>@lang('Rows')</small>
                                <select class="form-select form-select-sm w-auto">
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                        </form>
                        
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm w-auto">
                                <option>@lang('Select Property')</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
    <thead>
        <tr>
            <th>@lang('Resident')</th>
            <th>@lang('Bill Date')</th>
            <th>@lang('Month')</th>
            <th>@lang('Bill Year')</th>
            <th>@lang('Income Type')</th>
            <th>@lang('Amount')</th>
            <th>@lang('Status')</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bills as $item)
            <tr>
                {{-- Combines Room Name - Building - Tenant Name --}}
                <td class="fw-bold">
                    <button class="btn btn-sm text--success p-0 me-2 cuModalBtn" data-resource="{{ $item }}">
                        <i class="las la-edit"></i>
                    </button>
                    {{ $item->flat->name ?? 'N/A' }} - 
                    {{ $item->building->name ?? 'N/A' }} - 
                    {{ $item->tenant->firstname ?? $item->tenant->username ?? 'N/A' }}
                </td>

                <td>{{ date('d-M-y', strtotime($item->bill_date)) }}</td>
                <td>{{ $item->bill_month }}</td>
                <td>{{ $item->bill_year }}</td>
                <td>{{ $item->income_type }}</td>
                <td class="fw-bold">{{ number_format($item->amount, 2) }}</td>
                
                <td>
                    @if($item->status == 0)
                        <span class="text--danger"><i class="las la-circle"></i> @lang('Unpaid')</span>
                    @else
                        <span class="text--success"><i class="las la-circle"></i> @lang('Paid')</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
                    </div>
                </div>
               @if ($bills->hasPages())
    <div class="card-footer py-4">
        {{ paginateLinks($bills) }}
    </div>
@endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection