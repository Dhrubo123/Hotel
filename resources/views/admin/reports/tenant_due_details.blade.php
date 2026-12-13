@extends('admin.layouts.app')
@section('panel')

<div class="row gy-3 mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="mb-1">{{ $tenant->tenant_name }}</h5>
                <p class="mb-0 text-muted">
                    {{ $tenant->phone ?: 'No phone' }}
                    @if($tenant->email) &middot; {{ $tenant->email }} @endif
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <x-widget color="danger" icon="la la-file-invoice-dollar" style="2"
            title="Tenant Total Due" value="{{ showAmount($totalDue) }}" />
    </div>
</div>

<div class="mb-3">
    <a href="{{ route('admin.report.tenant.due') }}" class="btn btn-outline--primary btn-sm">
        <i class="las la-arrow-left"></i> Back to Tenant Due Report
    </a>
</div>

<div class="card bg--transparent b-radius--10">
    <div class="card-body p-0">
        <div class="table-responsive--md table-responsive">
            <table class="table--light style--two table bg-white">
                <thead>
                    <tr>
                        <th>Booking</th>
                        <th>Property</th>
                        <th>Stay</th>
                        <th>Booking Fare</th>
                        <th>Security Deposit</th>
                        <th>Paid Amount</th>
                        <th>Due Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <span class="fw-bold">#{{ $booking->booking_number ?: $booking->id }}</span><br>
                                <small>{{ showDateTime($booking->created_at, 'd M, Y') }}</small>
                            </td>
                            <td>
                                {{ $booking->building->name ?? 'N/A' }}<br>
                                <small>
                                    {{ $booking->room->flat_name ?? $booking->room->room_number ?? 'N/A' }}
                                    @if($booking->partition) / {{ $booking->partition->partition_name }} @endif
                                </small>
                            </td>
                            <td>
                                {{ $booking->check_in ? showDateTime($booking->check_in, 'd M, Y') : 'N/A' }}<br>
                                <small>{{ ($booking->final_check_out ?: $booking->check_out) ? showDateTime($booking->final_check_out ?: $booking->check_out, 'd M, Y') : 'N/A' }}</small>
                            </td>
                            <td>{{ showAmount($booking->booking_fare) }}</td>
                            <td>{{ showAmount($booking->security_deposit) }}</td>
                            <td>{{ showAmount($booking->paid_amount) }}</td>
                            <td class="text--danger fw-bold">{{ showAmount($booking->due_amount) }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline--primary"
                                    href="{{ route('admin.booking.details', $booking->id) }}">
                                    <i class="las la-eye"></i> Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No due bookings found for this tenant.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if ($bookings->hasPages())
    <div class="card-footer py-4">{{ paginateLinks($bookings) }}</div>
@endif

@endsection
