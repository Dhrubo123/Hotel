<div class="modal fade" id="RequestModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Request</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.hotel.maintenance.request.save') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Tenant</label>
                        <select name="tenant_id" class="form-control" required>
                            @foreach($tenants as $t)
                                <option value="{{ $t->id }}">{{ $t->tenant_name }} ({{ $t->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Maintenance Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">@lang('Select One')</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-12 form-group">
                        <label>Complaint Image</label>
                        <input class="form-control" name="images[]" multiple type="file">
                     </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" required name="request_date" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Priority</label>
                        <select name="priority" class="form-control" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="form-group completion-uploads" style="display: none;">
                        <label class="fw-bold">Repair Completion Images <span class="text-danger">*</span></label>
                        <input type="file" name="completion_images[]" class="form-control" multiple accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Upload photos showing the finished repair work.</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn--primary w-100">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>