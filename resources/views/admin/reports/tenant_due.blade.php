@extends('admin.layouts.app')
@section('panel')

<div class="row gy-3 mb-4">
    <div class="col-md-4">
        <x-widget color="danger" icon="la la-file-invoice-dollar" style="2"
            title="Total Tenant Due" value="{{ showAmount($totalDue) }}" />
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label">Search Tenant</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                    placeholder="Tenant name, phone or email">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn--primary" type="submit"><i class="las la-search"></i> Search</button>
                <a href="{{ route('admin.report.tenant.due') }}" class="btn btn-outline--secondary">Reset</a>
                <a href="{{ route('admin.report.tenant.due.pdf') }}" class="btn btn--danger">PDF</a>
            </div>
        </form>
    </div>
</div>

<div class="card bg--transparent b-radius--10">
    <div class="card-body p-0">
        <div class="table-responsive--md table-responsive">
            <table class="table--light style--two table bg-white">
                <thead>
                    <tr>
                        <th>Tenant</th>
                        <th>Due Bookings</th>
                        <th>Booking Fare</th>
                        <th>Security Deposit</th>
                        <th>Paid Amount</th>
                        <th>Due Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $row->tenant_name }}</span><br>
                                <small>{{ $row->phone ?: $row->email ?: 'N/A' }}</small>
                            </td>
                            <td>{{ $row->due_bookings }}</td>
                            <td>{{ showAmount($row->booking_fare) }}</td>
                            <td>{{ showAmount($row->security_deposit) }}</td>
                            <td>{{ showAmount($row->paid_amount) }}</td>
                            <td class="text--danger fw-bold">{{ showAmount($row->due_amount) }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline--primary"
                                    href="{{ route('admin.report.tenant.due.details', $row->id) }}">
                                    <i class="las la-eye"></i> Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No tenant dues found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if ($data->hasPages())
    <div class="card-footer py-4">{{ paginateLinks($data) }}</div>
@endif

@endsection
