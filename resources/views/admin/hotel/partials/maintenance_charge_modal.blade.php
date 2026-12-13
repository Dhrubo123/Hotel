<div class="modal fade" id="ChargeModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Charge</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.hotel.maintenance.charge.save') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Unit</label>
                        <select name="unit_id" class="form-control">
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->flat_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="overdue">Overdue</option>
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