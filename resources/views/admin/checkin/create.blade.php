@extends('admin.layouts.app')

@section('panel')

<div class="container">

    <div class="card shadow-sm">

        <!-- Header -->
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Check In: {{ $room->unit_number }}</h5>

            <!-- Add Tenant Button -->
            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#tenantModal">
                ➕ Add Tenant
            </button>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('admin.hotel.checkin.store') }}">
                @csrf

                <input type="hidden" name="room_id" value="{{ $room->id }}">

                <!-- Tenant Select -->
                <div class="mb-3">
                    <label class="form-label">Select Tenant</label>

                    <select name="tenant_id" class="form-control" required>
                        <option value="">-- Select Tenant --</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}">
                                {{ $tenant->tenant_name }} ({{ $tenant->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dates -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>From Date</label>
                        <input type="date" name="check_in" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>To Date</label>
                        <input type="date" name="check_out" class="form-control">
                    </div>
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" name="booking_fare" class="form-control" placeholder="Enter price">
                </div>

                <!-- Notes -->
                <div class="mb-3">
                    <label>Notes (Optional)</label>
                    <textarea name="guest_details" class="form-control"></textarea>
                </div>

                <button class="btn btn-success w-100">
                    ✅ Confirm Check In
                </button>

            </form>

        </div>
    </div>

</div>


<!-- ================= MODAL: ADD TENANT ================= -->

<div class="modal fade" id="tenantModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="{{ route('admin.hotel.tenant.save') }}">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>Add New Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="tenant_name" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>NID</label>
                        <input type="text" name="nid" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Address</label>
                        <textarea name="permanent_address" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Save Tenant</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection