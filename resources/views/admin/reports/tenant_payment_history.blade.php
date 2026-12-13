@extends('admin.layouts.app')
@section('panel')

{{-- Tenant Information & Action Button Card --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
        
        {{-- Left Side: Tenant Details --}}
        <div class="tenant-details">
            <h4 class="mb-3 text-primary">
                <i class="las la-user-circle"></i> Payment History of {{ $booking->tenant->tenant_name ?? 'N/A' }}
            </h4>
            <ul class="list-unstyled mb-0 text-muted">
                <li class="mb-1">
                    <i class="las la-phone text-success"></i> 
                    <strong>Mobile:</strong> {{ $booking->tenant->phone ?? 'N/A' }}
                </li>
                <li class="mb-1">
                    <i class="las la-envelope text-warning"></i> 
                    <strong>Email:</strong> {{ $booking->tenant->email ?? 'N/A' }}
                </li>
                <li>
                    <i class="las la-map-marker text-danger"></i> 
                    <strong>Address:</strong> {{ $booking->tenant->address ?? 'N/A' }}
                </li>
            </ul>
        </div>

        {{-- Right Side: Export Button --}}
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.accounts.tenant.payment.history.pdf', $booking->id) }}" target="_blank" class="btn btn-danger btn-lg shadow-sm">
                <i class="las la-file-pdf"></i> Export PDF
            </a>
        </div>
        
    </div>
</div>

{{-- Payment History Table Card --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="bg-primary">
                    <tr>
                        <th>Date</th>
                        <th>Month</th>
                        <th>Method</th>
                        <th>Cheque No.</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Receipt</th>
                    </tr>
                </thead>

                <tbody>
                    @php $total = 0; @endphp

                    @forelse($payments as $pay)
                        @php $total += $pay->amount; @endphp
                        <tr>
                            <td>
                                <span class="fw-bold">{{ showDateTime($pay->payment_date, 'd M, Y') }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ is_numeric($pay->payment_month) ? \Carbon\Carbon::create()->month((int) $pay->payment_month)->format('F') : $pay->payment_month }}
                                </span>
                            </td>
                            <td>
                                {{ ucfirst($pay->payment_method) }}
                            </td>
                            <td>
                                {{ $pay->cheque_number ?? '-' }}
                            </td>
                            <td class="text-end text-success fw-bold">
                                {{ showAmount($pay->amount) }}
                            </td>
                            <td><a href="{{ route('admin.accounts.tenant.payment.receipt.pdf', $pay->id) }}" target="_blank" class="btn btn-secondary btn-lg shadow-sm">
                                <i class="las la-file-pdf"></i> Receipt
                            </a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-muted">
                                <i class="las la-folder-open fs-1"></i><br>
                                No payment history found for this tenant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($payments->count() > 0)
                <tfoot class="bg-light">
                    <tr>
                        <th colspan="4" class="text-end fs-5">Grand Total:</th>
                        <th class="text-end text-success fs-5">{{ showAmount($total) }}</th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

@endsection