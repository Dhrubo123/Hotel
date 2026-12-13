<div class="modal fade" id="RentModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Payment</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.hotel.rent.save') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Lease</label>
                        <select name="lease_id" class="form-control">
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}">
                                    {{ $lease->tenant->tenant_name }} - {{ $lease->unit->unit_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Month</label>
                        <input type="text" name="payment_month" class="form-control" placeholder="2024-01">
                    </div>

                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Payment Date</label>
                        <input type="date" name="payment_date" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Method</label>
                        <input type="text" name="payment_method" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Paid</option>
                            <option value="0">Pending</option>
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