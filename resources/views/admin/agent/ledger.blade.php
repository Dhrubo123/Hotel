@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        {{-- FILTER SECTION --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-end">
                    <div class="col-md-3 flex-fill">
                        <label class="form-label fw-bold">@lang('Select Agent')</label>
                        <select name="agent_id" class="form-control select2-basic" required>
                            <option value="">@lang('Select One')</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" @selected(request()->agent_id == $agent->id)>
                                    {{ $agent->name }} ({{ $agent->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-fill">
                        <label>@lang('From Date')</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request()->start_date }}">
                    </div>
                    <div class="flex-fill">
                        <label>@lang('To Date')</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request()->end_date }}">
                    </div>
                    <div class="flex-fill d-flex justify-content-between align-items-center">
                        <button class="gap-2 btn btn--primary w-50 h-45"><i class="las la-search"></i> @lang('Filter Ledger')</button>
                        <a href="{{ route('admin.agent.ledger.pdf', [
                                'agent_id' => request()->agent_id,
                                'start_date'  => request()->start_date,
                                'end_date'    => request()->end_date,
                            ]) }}"
                        class="w-40 h-45 btn btn--danger">
                            <i class="las la-file-pdf"></i>
                            @lang('Export PDF')
                        </a>
                    </div>
                </form>
            </div>
        </div>
        @php 
    // Initialize before the table starts
    $runningBalance = $openingBalance ?? 0; 
@endphp

        @if(request()->agent_id)
            {{-- SUMMARY & PAYMENT ACTION --}}
            @if($runningBalance < 0)
                <div class="card mb-3 border-0 shadow-sm bg-danger-soft">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-danger">
                            <i class="las la-exclamation-circle"></i> @lang('You owe this agent:') 
                            <strong>{{ showAmount(abs($runningBalance)) }}</strong>
                        </h5>
                        <button class="btn btn-md btn--danger paymentBtn" 
                                data-id="{{ request()->agent_id }}" 
                                data-due="{{ abs($runningBalance) }}">
                            <i class="las la-money-bill-wave"></i> @lang('Pay Agent Now')
                        </button>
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
                                    <th class="text-end">@lang('Debit')</th>
                                    <th class="text-end">@lang('Credit')</th>
                                    <th class="text-end">@lang('Balance')</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">@lang('Opening Balance')</td>
                                    <td class="text-end fw-bold text-primary">{{ showAmount($openingBalance) }}</td>
                                </tr>
                                @php $runningBalance = $openingBalance; @endphp
                                @forelse($ledger as $entry)
                                    @php $runningBalance += ($entry->credit - $entry->debit); @endphp
                                    <tr>
                                        <td>{{ showDateTime($entry->created_at, 'd M, Y') }}</td>
                                        <td>{!! nl2br(e($entry->note)) !!}</td>
                                        <td class="text-danger text-end">{{ $entry->debit > 0 ? showAmount($entry->debit) : '-' }}</td>
                                        <td class="text-success text-end">{{ $entry->credit > 0 ? showAmount($entry->credit) : '-' }}</td>
                                        <td class="text-end fw-bold">{{ showAmount($runningBalance) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center p-4">@lang('No entries found.')</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="4" class="text-end fw-bold text-dark">@lang('Total Payable/Receivable'):</td>
                                    <td class="text-end fw-bold {{ $runningBalance < 0 ? 'text-danger' : 'text-primary' }}">
                                        {{ showAmount($runningBalance) }}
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