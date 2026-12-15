@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Mobile | NID</th>
                                <th>Salary</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                            <tr>
                                <td>
                                     @if($employee->image)
                                                <img src="{{ asset('uploads/employee/' . $employee->image) }}" width="40">
                                            @else
                                                <span class="text-muted">No Photo</span>
                                            @endif
                                </td>
                                <td><span class="fw-bold">{{ $employee->department->name }}</span></td>
                                <td>{{ $employee->mobile }} <br> <small>{{ $employee->nid }}</small></td>
                                <td>{{ number_format($employee->salary, 2) }}</td>
                                <td>@php echo $employee->statusBadge @endphp</td>
                                <td>
                                    <div class="button--group">
                                        <button class="btn btn-sm btn-outline--primary cuModalBtn" 
                                            data-resource="{{ $employee }}" 
                                            data-modal_title="Edit Employee">
                                            <i class="la la-pencil"></i> Edit
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="100%" class="text-center">No employees found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Employee Modal --}}
<div id="cuModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Employee</h5>
                <button type="button" class="close" data-bs-dismiss="modal"><i class="las la-times"></i></button>
            </div>
            <form action="{{ route('admin.employee.save') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department_id" class="form-control" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mobile Number</label>
                                <input type="text" name="mobile" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Salary</label>
                                <input type="number" step="any" name="salary" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Emirates ID</label>
                        <input type="text" name="emirates_id" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="employee-nationality">@lang('Nationality')</label>
                            <input type="text" id="employee-nationality" name="nationality" class="form-control" maxlength="100" data-preserve-text>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="employee-passport-number">@lang('Passport Number')</label>
                            <input type="text" id="employee-passport-number" name="passport_number" class="form-control" maxlength="100" data-preserve-text>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="employee-id-no">@lang('Employee ID No')</label>
                        <input type="text" id="employee-id-no" name="employee_id_no" class="form-control" maxlength="100" data-preserve-text>
                    </div>
                    <div class="form-group">
                            <label>Joing Date</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    <div class="form-group">
                        <label>Photo</label>
                        <input type="file" name="image" class="form-control" accept=".png, .jpg, .jpeg">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="Add New Employee">
        <i class="las la-plus"></i> Add New
    </button>
@endpush
