@extends('admin.layouts.app')
@section('panel')

{{-- Summary Cards --}}
<div class="row mb-30">
     <div class="card b-radius--10 box--shadow1 mb-4">
            <div class="card-body">
               <form action="{{ route('admin.report.profit_loss') }}" method="GET" class="row align-items-end">
    <div class="col-md-3">
        <label>Building</label>
        <select name="building_id" class="form-control select2">
            <option value="">All Buildings</option>
            @foreach($buildings as $building)
                <option value="{{ $building->id }}" @selected(request('building_id') == $building->id)>
                    {{ $building->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>Room</label>
        <select name="room_id" class="form-control select2">
            <option value="">All Rooms</option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}" @selected(request('room_id') == $room->id)>
                    {{ $room->flat_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>From Date</label>
        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
    </div>

    <div class="col-md-3">
        <label>To Date</label>
        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
    </div>

    <div class="col-md-4">
        <button type="submit" class="btn btn--primary w-100 h-45">
            <i class="la la-filter"></i> @lang('Filter')
        </button>
    </div>
</form>
            </div>
        </div>
    <div class="col-xl-4 col-sm-6 mb-30">
        <div class="widget-two box--shadow2 b-radius--5 bg--white">
            <a href="{{ route('admin.report.flat.earnings') }}" class="d-block">
            <div class="p-3 d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted uppercase small">@lang('Accrued Income')</p>
                    <h3 class="text--primary">{{ showAmount($AccuredIncome) }}</h3>
                </div>
                <i class="las la-file-invoice-dollar" style="font-size: 45px;"></i>
            </div>
            </a>
        </div>
    </div>
    

    <div class="col-xl-4 col-sm-6 mb-30">
        <div class="widget-two box--shadow2 b-radius--5 bg--white">
           
            <div class="p-3 d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted uppercase small">@lang('Total Expenses')</p>
                    <h3 class="text--success">{{ showAmount($totalExpense) }}</h3>
                </div>
                <i class="las la-wallet" style="font-size: 45px;"></i>
            </div>
           
        </div>
    </div>

    <div class="col-xl-4 col-sm-12 mb-30">
        <div class="widget-two box--shadow2 b-radius--5 {{ $profit >= 0 ? 'bg--success' : 'bg--danger' }}">
            <div class="p-3 d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white uppercase small">@lang('Net Profit / Loss')</p>
                    <h2 class="text-white mb-0">{{ showAmount($profit) }}</h2>
                </div>
                <i class="las la-chart-bar text-white" style="font-size: 50px;"></i>
            </div>
        </div>
    </div>
</div>

{{-- Expense Breakdown Table --}}
{{-- Expense Breakdown Cards --}}
<div class="row mt-30">
    <div class="col-lg-12">
        <h5 class="mb-3"><i class="las la-money-check-alt"></i> @lang('Detailed Monthly Expenditure')</h5>
    </div>

    
    <div class="col-xl-2 col-md4 mb-30">
         <a href="{{ route('admin.employee.salary.index') }}" class="d-block">
        <div class="card p-3 b-radius--10 box--shadow1 border-left--danger">
            <p class="text-muted small uppercase">@lang('Rooms Cost')</p>
            <h4 class="text--danger">{{ showAmount($total_room_cost) }}</h4>
        </div>
         </a>
    </div>
    <div class="col-xl-2 col-md-4 mb-30">
         <a href="{{ route('admin.employee.salary.index') }}" class="d-block">
        <div class="card p-3 b-radius--10 box--shadow1 border-left--danger">
            <p class="text-muted small uppercase">@lang('Commission')</p>
            <h4 class="text--danger">{{ showAmount($commissionCost) }}</h4>
        </div>
         </a>
    </div>
    <div class="col-xl-2 col-md-4 mb-30">
         <a href="{{ route('admin.flat.monthly.cost') }}" class="d-block">
        <div class="card p-3 b-radius--10 box--shadow1 border-left--primary">
            <p class="text-muted small uppercase">@lang('Rooms Utility Costs')</p>
            <h4 class="text--primary">{{ showAmount($roomCosts) }}</h4>
        </div>
         </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-30">
         <a href="{{ route('admin.expense.index') }}" class="d-block">
        <div class="card p-3 b-radius--10 box--shadow1 border-left--warning">
            <p class="text-muted small uppercase">@lang('Operational Expenses')</p>
            <h4 class="text--warning">{{ showAmount($otherExpenses) }}</h4>
        </div>
         </a>
    </div>
    <div class="col-xl-3 col-md-6 mb-30">
         <a href="{{ route('admin.employee.salary.index') }}" class="d-block">
        <div class="card p-3 b-radius--10 box--shadow1 border-left--danger">
            <p class="text-muted small uppercase">@lang('Employee Salaries')</p>
            <h4 class="text--danger">{{ showAmount($salaryExpense) }}</h4>
        </div>
         </a>
    </div>

    
</div>

{{-- Total Expenditure Footer Card --}}

@push('script-lib')
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            const start = moment();

            const dateRangeOptions = {
                startDate: start,
                singleDatePicker: true,
                autoUpdateInput: false,
                locale: {
                    format: 'YYYY-DD-MM'
                }
            }

            const changeDatePickerText = (element, startDate, endDate) => {
                $(element).val(startDate.format('YYYY-MM-DD'));
            }

            $('.datePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('.datePicker', start));
            $('.datePicker1').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('.datePicker1', start));



            $('.datePicker').on('apply.daterangepicker', (event, picker) => changeDatePickerText(picker.startDate));
            $('.datePicker1').on('apply.daterangepicker', (event, picker) => changeDatePickerText(picker.startDate));

            if ($('.datePicker').val()) {
                $('.datePicker').data('daterangepicker').setStartDate(new Date($('.datePicker').val()));
            }

            if ($('.datePicker1').val()) {
                $('.datePicker').data('daterangepicker').setStartDate(new Date($('.datePicker1').val()));
            }

        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .delayed-checkout {
            background-color: #ffefd640;
        }

        .table-responsive {
            min-height: 600px;
            background: transparent
        }

        .card {
            box-shadow: none;
        }
    </style>
@endpush
@endsection
