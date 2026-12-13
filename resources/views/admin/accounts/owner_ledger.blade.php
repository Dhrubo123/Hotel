@extends('admin.layouts.app')
@section('panel')

<div class="row">
    <div class="col-lg-12">

        {{-- 1. FILTER SECTION --}}
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <form action="" method="GET" class="d-flex flex-wrap gap-3 align-items-end">
                    
                    <div class="flex-fill">
                        <label class="form-label fw-bold">@lang('Select Specific Owner')</label>
                        <select name="owner_id" class="form-control select2-basic" required>
                            <option value="">@lang('Select One')</option>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}"
                                    @selected(request()->owner_id == $owner->id)>
                                    {{ $owner->owner_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex-fill">
                        <button class="btn btn--primary w-100 h-45">
                            <i class="las la-search"></i> @lang('View Statement')
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Show Ledger only if an owner is selected --}}
        @if(request()->owner_id)
            
            @php
                // Find the selected owner's details to populate the info card
                $selectedOwner = $owners->where('id', request()->owner_id)->first();
            @endphp

            {{-- 2. OWNER INFO & ACTION BUTTON CARD --}}
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    
                    {{-- Left Side: Owner Details --}}
                    <div class="owner-details">
                        <h4 class="mb-3 text-primary">
                            <i class="las la-user-tie"></i> Ledger For: {{ $selectedOwner->owner_name ?? 'N/A' }}
                        </h4>
                        <ul class="list-unstyled mb-0 text-muted">
                            <li class="mb-1">
                                <i class="las la-phone text-success"></i> 
                                <strong>Mobile:</strong> {{ $selectedOwner->phone ?? 'N/A' }}
                            </li>
                            <li class="mb-1">
                                <i class="las la-envelope text-warning"></i> 
                                <strong>Email:</strong> {{ $selectedOwner->email ?? 'N/A' }}
                            </li>
                            <li>
                                <i class="las la-map-marker text-danger"></i> 
                                <strong>Address:</strong> {{ $selectedOwner->address ?? 'N/A' }}
                            </li>
                        </ul>
                    </div>

                    {{-- Right Side: Export Button --}}
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('admin.report.owner.ledger.pdf', ['owner_id' => request()->owner_id]) }}" target="_blank" class="btn btn-danger btn-lg shadow-sm">
                            <i class="las la-file-pdf"></i> Export PDF
                        </a>
                    </div>
                    
                </div>
            </div>

            {{-- 3. LEDGER TABLE --}}
            <div class="card shadow-sm border-0 b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">

                            <thead class="bg-primary">
                                <tr>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Description | Ref')</th>
                                    <th class="text-end">@lang('Debit (-)')</th>
                                    <th class="text-end">@lang('Credit (+)')</th>
                                    <th class="text-end">@lang('Balance')</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $balance = 0;
                                    $totalDebit = 0;
                                    $totalCredit = 0;
                                @endphp

                                @forelse($ledger as $item)
                                    @php
                                        $totalDebit += $item->debit;
                                        $totalCredit += $item->credit;

                                        // Manager debit, Owner credit
                                        $balance = $totalCredit - $totalDebit;
                                    @endphp

                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ showDateTime($item->created_at, 'd M, Y') }}</span>
                                        </td>

                                        <td>
                                            <span class="text-dark">
                                                {!! nl2br(e(wordwrap($item->note, 60, "\n", true))) !!}
                                            </span>
                                        </td>

                                        <td class="text-danger text-end fw-bold">
                                            {{ $item->debit > 0 ? showAmount($item->debit) : '-' }}
                                        </td>

                                        <td class="text-success text-end fw-bold">
                                            {{ $item->credit > 0 ? showAmount($item->credit) : '-' }}
                                        </td>

                                        {{-- BALANCE --}}
                                        <td class="text-end fw-bold">
                                            @if($balance > 0)
                                                <span class="text-danger">
                                                    {{ showAmount($balance) }}
                                                    <br><small class="text-muted">(@lang('Need to Pay'))</small>
                                                </span>
                                            @elseif($balance < 0)
                                                <span class="text-success">
                                                    {{ showAmount(abs($balance)) }}
                                                    <br><small class="text-muted">(@lang('Advance Paid'))</small>
                                                </span>
                                            @else
                                                <span class="text-muted">0.00</span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center p-4 text-muted">
                                            <i class="las la-folder-open fs-1"></i><br>
                                            @lang('No transactions found for this owner.')
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            @if($ledger->count() > 0)
                            <tfoot class="bg-light">
                                <tr class="fw-bold fs-5">
                                    <td colspan="2" class="text-end">
                                        @lang('Grand Total:')
                                    </td>

                                    <td class="text-end text-danger">
                                        {{ showAmount($totalDebit) }}
                                    </td>

                                    <td class="text-end text-success">
                                        {{ showAmount($totalCredit) }}
                                    </td>

                                    <td class="text-end">
                                        @if($balance > 0)
                                            <span class="text-danger">
                                                {{ showAmount($balance) }}
                                            </span>
                                        @elseif($balance < 0)
                                            <span class="text-success">
                                                {{ showAmount(abs($balance)) }}
                                            </span>
                                        @else
                                            <span>0.00</span>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                            @endif

                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection