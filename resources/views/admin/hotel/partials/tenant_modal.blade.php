<div class="modal fade" id="TenantModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Tenant</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.hotel.tenant.save') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="modal-body">
        <div class="row">

            <div class="col-md-6 form-group">
                <label>Name</label>
                <input type="text" name="tenant_name" class="form-control" required>
            </div>

            <div class="col-md-6 form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="col-md-6 form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="col-md-6 form-group">
                <label>Nationality</label>
                <input type="text" name="nationality" class="form-control">
            </div>

            <div class="col-md-6 form-group">
                <label for="tenant-identification">@lang('Emirates ID / Trade License')</label>
                <input type="text" id="tenant-identification" name="emirates_id" class="form-control" maxlength="255" required>
            </div>

            <div class="col-md-6 form-group">
                <label>Passport Number</label>
                <input type="text" name="passport_number" class="form-control">
            </div>
            <div class="col-md-6 form-group">
                <label>Tenant Photo</label>
                <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <div class="col-md-6 form-group">
                <label for="tenant-identification-image">@lang('Emirates ID / Trade License Image')</label>
                <input type="file" id="tenant-identification-image" name="emirates_image" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <div class="col-md-6 form-group">
                <label>Passport Image</label>
                <input type="file" name="passport_image" class="form-control" accept=".jpg,.jpeg,.png">
            </div>
            <div class="col-md-6 form-group"> 
                <label>Status</label> 
                <select name="status" class="form-control">
                     <option value="1">Active</option>
                      <option value="0">Inactive</option>
                </select> 
            </div>
            

            <div class="col-md-12 form-group">
                <label>Address</label>
                <textarea name="permanent_address" class="form-control" required></textarea>
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <button class="btn btn--primary w-100">Submit</button>
    </div>
</form>
        </div>
    </div>
</div>
