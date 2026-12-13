@extends('admin.layouts.app')
@section('panel')

<div class="row">
    <div class="col-lg-12">

        {{-- 1. FILTER SECTION --}}
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <form method="GET" class="d-flex flex-wrap gap-3 align-items-end">
                    
                    <div class="flex-fill">
                        <label class="form-label fw-bold">Select Specific Tenant</label>
                        <select name="tenant_id" class="form-control select2-basic" required>
                            <option value="">Select One</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}"
                                    @selected(request()->tenant_id == $tenant->id)>
                                    {{ $tenant->tenant_name }} ( {{ $tenant->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex-fill">
                        <button class="btn btn--primary w-100 h-45">
                            <i class="las la-search"></i> View Statement
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Show Ledger only if a tenant is selected --}}
        @if(request()->tenant_id)
            
            @php
                // Find the selected tenant's details to populate the info card
                $selectedTenant = $tenants->where('id', request()->tenant_id)->first();
            @endphp

            {{-- 2. TENANT INFO & ACTION BUTTON CARD --}}
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    
                    {{-- Left Side: Tenant Details --}}
                    <div class="tenant-details">
                        <h4 class="mb-3 text-primary">
                            <i class="las la-user-circle"></i> Ledger For: {{ $selectedTenant->tenant_name ?? 'N/A' }}
                        </h4>
                        <ul class="list-unstyled mb-0 text-muted">
                            <li class="mb-1">
                                <i class="las la-phone text-success"></i> 
                                <strong>Mobile:</strong> {{ $selectedTenant->phone ?? 'N/A' }}
                            </li>
                            <li class="mb-1">
                                <i class="las la-envelope text-warning"></i> 
                                <strong>Email:</strong> {{ $selectedTenant->email ?? 'N/A' }}
                            </li>
                            <li>
                                <i class="las la-map-marker text-danger"></i> 
                                <strong>Address:</strong> {{ $selectedTenant->address ?? 'N/A' }}
                            </li>
                        </ul>
                    </div>

                    {{-- Right Side: Export Button --}}
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('admin.report.tenant.ledger.pdf', ['tenant_id' => request()->tenant_id]) }}" target="_blank" class="btn btn-danger btn-lg shadow-sm">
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
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th class="text-end">Debit (+)</th>
                                    <th class="text-end">Credit (-)</th>
                                    <th class="text-end">Balance</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $runningBalance = 0; @endphp

                                @forelse($ledger->sortBy('date') as $entry)
                                    @php
                                        $net = $entry->debit - $entry->credit;
                                        $runningBalance += $net;
                                    @endphp

                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ showDateTime($entry->created_at, 'd M, Y') }}</span>
                                        </td>

                                        <td>
                                            <span class="text-dark">
                                                {{-- Using your requested 60-character wordwrap rule --}}
                                                {!! nl2br(e(wordwrap($entry->note, 60, "\n", true))) !!}
                                            </span>
                                        </td>

                                        <td class="text-danger text-end fw-bold">
                                            {{ $entry->debit ? showAmount($entry->debit) : '-' }}
                                        </td>

                                        <td class="text-success text-end fw-bold">
                                            {{ $entry->credit ? showAmount($entry->credit) : '-' }}
                                        </td>

                                        {{-- BALANCE --}}
                                        <td class="text-end fw-bold">
                                            @if($runningBalance > 0)
                                                <span class="text-danger">
                                                    +{{ showAmount($runningBalance) }}
                                                </span>
                                            @elseif($runningBalance < 0)
                                                <span class="text-success">
                                                    -{{ showAmount(abs($runningBalance)) }}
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
                                            No ledger entries found for this tenant.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection