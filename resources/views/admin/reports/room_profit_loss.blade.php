@extends('admin.layouts.app')
@section('panel')

{{-- ================= FILTER ================= --}}
<div class="row mb-30">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-body">
                <form action="{{ route('admin.report.room_profit_loss') }}" method="GET" class="row">

                    <div class="col-md-3">
                        <label>Building</label>
                        <select name="building_id" class="form-control select2">
                            <option value="">All Buildings</option>
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}"
                                    {{ request('building_id') == $building->id ? 'selected' : '' }}>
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
                                <option value="{{ $room->id }}"
                                    {{ request('room_id') == $room->id ? 'selected' : '' }}>
                                    {{ $room->flat_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="from_date" class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="to_date" class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-md-12 mt-3">
                        <button class="btn btn--primary w-100">
                            <i class="la la-filter"></i> Filter Report
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- ================= SUMMARY CARDS ================= --}}
<div class="row mb-30">

    {{-- Income --}}
    <div class="col-xl-4 col-md-6 mb-30">
        <div class="card box--shadow1">
            <div class="p-3">
                <p class="text-muted small">Accrued Income</p>
                <h3 class="text--primary">
                    {{ showAmount($AccuredIncome) }}
                </h3>
            </div>
        </div>
    </div>

    {{-- Expense --}}
    <div class="col-xl-4 col-md-6 mb-30">
        <div class="card box--shadow1">
            <div class="p-3">
                <p class="text-muted small">Total Expense</p>
                <h3 class="text--danger">
                    {{ showAmount($totalExpense) }}
                </h3>
            </div>
        </div>
    </div>

    {{-- Profit --}}
    <div class="col-xl-4 col-md-12 mb-30">
        <div class="card box--shadow1 {{ $profit >= 0 ? 'bg--success' : 'bg--danger' }}">
            <div class="p-3 text-white">
                <p class="small">Net Profit / Loss</p>
                <h2>{{ showAmount($profit) }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- ================= BREAKDOWN ================= --}}
<div class="row">

    <div class="col-lg-12 mb-3">
        <h5>Expense Breakdown</h5>
    </div>

    <div class="col-xl-3 col-md-6 mb-30">
        <div class="card p-3 border-left--danger">
            <p>Flat Cost</p>
            <h4>{{ number_format($total_room_cost, 2) }}</h4>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-30">
        <div class="card p-3 border-left--primary">
            <p>Utility Cost</p>
            <h4>{{ number_format($roomCosts, 2) }}</h4>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-30">
        <div class="card p-3 border-left--warning">
            <p>Investments</p>
            <h4>{{ number_format($otherExpenses, 2) }}</h4>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-30">
        <div class="card p-3 border-left--danger">
            <p>Commission</p>
            <h4>{{ number_format($salaryExpense, 2) }}</h4>
        </div>
    </div>

</div>

@endsection
