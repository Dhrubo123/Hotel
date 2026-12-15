@extends('admin.layouts.app')

@section('panel')

<div class="row">
    <div class="col-lg-12">


    {{-- FILTER SECTION --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET">
                <div class="row">

                    <div class="col-md-3">
                        <select name="employee_id" class="form-control">
                            <option value="">@lang('Select Employee')</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date"
                               name="start_date"
                               value="{{ request('start_date') }}"
                               class="form-control">
                    </div>

                    <div class="col-md-3">
                        <input type="date"
                               name="end_date"
                               value="{{ request('end_date') }}"
                               class="form-control">
                    </div>

                    <div class="col-md-3 gap-2 d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn--primary w-50">
                            <i class="las la-search"></i> @lang('Filter')
                        </button>
                        <a href="{{ route('admin.employee.salary.ledger.pdf', [
                                'employee_id' => request()->employee_id,
                                'start_date'  => request()->start_date,
                                'end_date'    => request()->end_date,
                            ]) }}"
                        class="btn btn--danger">
                            <i class="las la-file-pdf"></i>
                            @lang('Export PDF')
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    @if(request()->employee_id)

        @php
            $closingBalance = $openingBalance;

            foreach($ledger as $entry){
                $closingBalance += ($entry->debit - $entry->credit);
            }
        @endphp

        {{-- SUMMARY CARD --}}
        @if($closingBalance > 0)

            <div class="card mb-3 border-0 shadow-sm bg-danger-soft">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <h5 class="mb-0 text-danger">
                        
                    </h5>

                    
                         <h5 class="mb-0 text-danger">
                        <i class="las la-exclamation-circle"></i>
                        @lang('Salary Due:')
                        <strong>{{ showAmount($closingBalance) }}</strong>
                    </h5>

                </div>
            </div>

        @elseif($closingBalance < 0)

            <div class="card mb-3 border-0 shadow-sm bg-success-soft">
                <div class="card-body">

                    <h5 class="mb-0 text-success">
                        <i class="las la-check-circle"></i>
                        @lang('Employee Advance:')
                        <strong>{{ showAmount(abs($closingBalance)) }}</strong>
                    </h5>

                </div>
            </div>

        @endif

        {{-- LEDGER TABLE --}}
        <div class="card shadow-sm border-0 b-radius--10">
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-striped table-hover mb-0">

                        <thead class="bg-primary text-white">
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Description')</th>
                                <th class="text-end">@lang('Salary Expense')</th>
                                <th class="text-end">@lang('Payment')</th>
                                <th class="text-end">@lang('Balance')</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td colspan="4" class="text-end fw-bold">
                                    @lang('Opening Balance')
                                </td>

                                <td class="text-end fw-bold text-primary">
                                    {{ showAmount($openingBalance) }}
                                </td>
                            </tr>

                            @php
                                $runningBalance = $openingBalance;
                            @endphp

                            @forelse($ledger as $entry)

                                @php
                                    $runningBalance += ($entry->debit - $entry->credit);
                                @endphp

                                <tr>

                                    <td>
                                        {{ showDateTime($entry->transaction_date ?? $entry->created_at, 'd M, Y') }}
                                    </td>

                                    <td>
                                        {!! nl2br(e($entry->note)) !!}
                                    </td>

                                    <td class="text-danger text-end">
                                        {{ $entry->debit > 0 ? showAmount($entry->debit) : '-' }}
                                    </td>

                                    <td class="text-success text-end">
                                        {{ $entry->credit > 0 ? showAmount($entry->credit) : '-' }}
                                    </td>

                                    <td class="text-end fw-bold">

                                        {{ showAmount(abs($runningBalance)) }}

                                        @if($runningBalance > 0)
                                            <small class="text-danger">
                                                (Due)
                                            </small>
                                        @elseif($runningBalance < 0)
                                            <small class="text-success">
                                                (Advance)
                                            </small>
                                        @else
                                            <small class="text-primary">
                                                (Settled)
                                            </small>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center p-4">
                                        @lang('No entries found.')
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        <tfoot class="bg-light">

                            <tr>
                                <td colspan="4" class="text-end fw-bold">
                                    @lang('Closing Balance')
                                </td>

                                <td class="text-end fw-bold">

                                    <span class="{{ $closingBalance > 0 ? 'text-danger' : ($closingBalance < 0 ? 'text-success' : 'text-primary') }}">
                                        {{ showAmount(abs($closingBalance)) }}
                                    </span>

                                    @if($closingBalance > 0)
                                        <small class="text-danger">(Due)</small>
                                    @elseif($closingBalance < 0)
                                        <small class="text-success">(Advance)</small>
                                    @else
                                        <small class="text-primary">(Settled)</small>
                                    @endif

                                </td>
                            </tr>

                        </tfoot>

                    </table>

                </div>

            </div>
        </div>

    @endif

</div>

</div>

@endsection
