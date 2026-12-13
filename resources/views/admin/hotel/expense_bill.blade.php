@extends('admin.layouts.app')
@section('panel')

    <div class="card b-radius--10 mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-dark fw-bold">
                        <i class="las la-wallet text--danger"></i> @lang('Expense Bills')
                    </h4>
                    <p class="text-muted mb-0">@lang('Track and manage all expense bill by month, type, and project location')</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url()->previous() }}" class="btn btn-outline--dark btn-sm">
                        <i class="las la-arrow-left"></i> @lang('Back')
                    </a>
                    @can('admin.expense.bill.save')
                        <button class="btn btn--success btn-sm cuModalBtn" data-modal_title="@lang('Create Expense Bill')">
                            <i class="las la-plus"></i> @lang('Create Bill')
                        </button>
                    @endcan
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
                            <div class="input-group input-group-sm w-auto border">
                                <span class="input-group-text bg-white border-0"><i class="las la-search"></i></span>
                                <input type="text" name="search" class="form-control border-0" placeholder="@lang('Search...')">
                                <button class="btn btn--primary" type="submit">@lang('Go')</button>
                            </div>
                            
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline--secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    @lang('Actions')
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">@lang('Export PDF')</a></li>
                                    <li><a class="dropdown-item" href="#">@lang('Print View')</a></li>
                                </ul>
                            </div>
                        </form>
                        
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm w-auto">
                                <option>@lang('Select Property')</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Expense Description')</th>
                                    <th>@lang('Property / Location')</th>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $item)
                                    <tr>
                                        <td class="fw-bold text-start ps-4">
                                            {{ $item->expense_type }}
                                            <br><small class="text-muted">{{ Str::limit($item->note, 30) }}</small>
                                        </td>
                                        <td>{{ $item->building->name ?? 'N/A' }}</td>
                                        <td>{{ date('d-M-y', strtotime($item->bill_date)) }}</td>
                                        <td class="fw-bold">{{ number_format($item->amount, 2) }}</td>
                                        <td>
                                            @if($item->status == 1)
                                                <span class="text--success"><i class="las la-circle"></i> @lang('Paid')</span>
                                            @else
                                                <span class="text--danger"><i class="las la-circle"></i> @lang('Unpaid')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $item }}" data-modal_title="@lang('Edit Expense')">
                                                <i class="la la-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">
                                            <div class="py-5">
                                                <img src="{{ asset('assets/images/empty_list.png') }}" alt="No Data" class="mb-3" style="width: 100px; opacity: 0.5;">
                                                <p>@lang('NO DATA FOUND')</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($expenses->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($expenses) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection