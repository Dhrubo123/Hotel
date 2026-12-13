@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1 mb-4">
            <div class="card-body">
                <form action="{{ url()->current() }}" method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Month')</label>
                        <select name="month" class="form-control">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Year')</label>
                        <select name="year" class="form-control">
                            @for($y=date('Y'); $y>=date('Y')-5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn--primary w-100 h-45">
                            <i class="la la-filter"></i> @lang('Show Monthly Earning')
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 text-dark">
                    <i class="la la-money-bill text--success"></i> @lang('Flat-Wise Earnings') 
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                  <table class="table table--light style--two table-hover">
                <thead>
                    <tr>
                       
                        <th>@lang('Flat / Partition')</th>
                        <th class="text-end">@lang('Accrued Income')</th>
                        {{-- <th class="text-end">@lang('Collected (Paid)')</th>
                        <th class="text-end">@lang('Balance Due')</th> --}}
                    </tr>
                </thead>
              <tbody>
    @forelse($flatEarnings as $buildingId => $flats)
        {{-- 1. Building Header --}}
        <tr class="bg--secondary text-white">
            <td colspan="2" class="fw-bold">
                🏢 {{ $flats->first()->first()->building_name }}
            </td>
        </tr>

        @foreach($flats as $flatId => $records)
            {{-- 2. Flat Summary Row --}}
            @php $flatTotal = collect($records)->sum('accrued'); @endphp
            
            <tr class="fw-bold">
                <td>{{ $records[0]->flat_name }}</td>
                <td class="text-end text--primary">{{ showAmount($flatTotal) }}</td>
            </tr>

            {{-- 3. Partition Breakdown --}}
            @foreach($records as $record)
                @if($record->partition_name)
                    <tr class="text-muted">
                        <td style="padding-left: 30px;">↳ {{ $record->partition_name }}</td>
                        <td class="text-end">{{ showAmount($record->accrued) }}</td>
                    </tr>
                @endif
            @endforeach
        @endforeach
    @empty
        <tr><td colspan="2" class="text-center">@lang('No data found.')</td></tr>
    @endforelse
</tbody>

@if($flatEarnings->count() > 0)
<tfoot class="bg--light fw-bold">
    <tr class="table-success">
        <td class="text-end">@lang('Total Income:')</td>
        <td class="text-end fw-black text-lg text--primary">
            {{-- Calculate sum by flattening the grouped collection first --}}
            {{ showAmount($flatEarnings->flatten()->sum('accrued')) }}
        </td>
    </tr>
</tfoot>
@endif
            </table>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
