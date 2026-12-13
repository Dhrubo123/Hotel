@extends('admin.layouts.app')

@section('panel')

<div class="row">

    {{-- FILTER CARD --}}
    <div class="col-lg-12">

        <div class="card mb-4">
            <div class="card-body">

                <form method="GET" class="row align-items-end">

                    <div class="col-md-3">
                        <label class="fw-bold">@lang('Category')</label>

                        <select name="category_id" class="form-control">
                            <option value="">@lang('All')</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="fw-bold">@lang('Type')</label>

                        <select name="is_apartment" class="form-control">
                            <option value="">All</option>
                            <option value="1">Apartment</option>
                            <option value="0">Normal</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>@lang('Start Date')</label>
                        <input type="date" name="start_date" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn--primary w-100">
                            <i class="la la-filter"></i> @lang('Filter Investments')
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- SUMMARY CARDS --}}
    <div class="col-lg-12">

        <div class="row">

            <div class="col-md-4">
                <div class="card border-start border--primary border-3">
                    <div class="card-body">
                        <h6>Total Investment</h6>
                        <h4>{{ number_format($investments->sum('amount'),2) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-start border--success border-3">
                    <div class="card-body">
                        <h6>Apartment Investment</h6>
                        <h4>{{ number_format($investments->where('is_apartment',1)->sum('amount'),2) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-start border--warning border-3">
                    <div class="card-body">
                        <h6>Normal Investment</h6>
                        <h4>{{ number_format($investments->where('is_apartment',0)->sum('amount'),2) }}</h4>
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- TABLE --}}
    <div class="col-lg-12 mt-4">

        <div class="card">

            <div class="card-header bg-white d-flex justify-content-between">
                <h5>Investment List</h5>

                <button class="btn btn--primary cuModalBtn">
                    <i class="la la-plus"></i> Add Investment
                </button>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Payment</th>
                                <th>Amount</th>
                                <th>Details</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($investments as $inv)

                                <tr>

                                    <td>{{ $inv->investment_date }}</td>

                                    <td>
                                        {{ $inv->category->name ?? '-' }}
                                    </td>

                                    <td>
                                        @if($inv->is_apartment)
                                            <span class="badge bg-info">Apartment</span>
                                        @else
                                            <span class="badge bg-dark">Normal</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ ucfirst($inv->payment_method) }}
                                    </td>

                                    <td class="fw-bold text-success">
                                        {{ number_format($inv->amount,2) }}
                                    </td>

                                    <td>
                                        {{ $inv->details }}
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-primary cuModalBtn"
                                            data-resource="{{ $inv }}">
                                            Edit
                                        </button>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="100%" class="text-center p-4">
                                        No Investments Found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- MODAL --}}
@include('admin.investment.modal', ['pageTitle' => $pageTitle])

@endsection