<div class="modal fade" id="LeaseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Lease</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.hotel.lease.save') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Tenant</label>
                        <select name="tenant_id" class="form-control" required>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}">{{ $tenant->tenant_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <select name="unit_id" class="form-control" required>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->unit_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Monthly Rent</label>
                        <input type="number" step="0.01" name="monthly_rent" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Security Deposit</label>
                        <input type="number" step="0.01" name="security_deposit" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="lease_status" class="form-control">
                            <option value="active">Active</option>
                            <option value="expired">Expired</option>
                            <option value="terminated">Terminated</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn--primary w-100">Submit</button>
                </div>

            </form>
        </div>
    </div>
</div>