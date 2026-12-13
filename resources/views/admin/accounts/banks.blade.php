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
                                <th>SL</th>
                                <th>Name</th>
                                <th>Account Name</th>
                                <th>Account No</th>
                                <th>Branch</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($banks as $bank)
                            <tr>
                                <td>{{ $banks->firstItem() + $loop->index }}</td>
                                <td>{{ $bank->name }}</td>
                                <td>{{ $bank->account_name }}</td>
                                <td>{{ $bank->account_number }}</td>
                                <td>{{ $bank->branch }}</td>
                                <td>{{ number_format($bank->balance, 2) }}</td>
                                <td>@php echo $bank->statusBadge @endphp</td>

                                <td>
                                    <div class="button--group">

                                        {{-- Edit --}}
                                        <button class="btn btn-sm btn-outline--primary cuModalBtn"
                                            data-resource="{{ $bank }}"
                                            data-modal_title="Edit Bank">
                                            <i class="la la-pencil"></i> Edit
                                        </button>

                                        {{-- Status --}}
                                        @if ($bank->status == 0)
                                            <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                data-action="{{ route('admin.bank.status', $bank->id) }}"
                                                data-question="Enable this bank?">
                                                <i class="la la-eye"></i> Enable
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                data-action="{{ route('admin.bank.status', $bank->id) }}"
                                                data-question="Disable this bank?">
                                                <i class="la la-eye-slash"></i> Disable
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="100%" class="text-center text-muted">
                                    No banks found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if ($banks->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($banks) }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="cuModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Bank</h5>
                <button class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.bank.save') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-12 form-group">
                            <label>Bank Name</label>
                            <input class="form-control" name="name" required type="text">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Account Name</label>
                            <input class="form-control" name="account_name" type="text">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Account Number</label>
                            <input class="form-control" name="account_number" type="text">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Branch</label>
                            <input class="form-control" name="branch" type="text">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Balance</label>
                            <input class="form-control" name="balance" type="number">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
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

<x-confirmation-modal />

@endsection


{{-- ADD BUTTON --}}
@push('breadcrumb-plugins')
<button class="btn btn-sm btn-outline--primary cuModalBtn" data-modal_title="Add Bank">
    <i class="las la-plus"></i> Add Bank
</button>
@endpush


@push('script')
<script>
(function ($) {
    "use strict";

    $('#cuModal').on('shown.bs.modal', function () {
        $(document).off('focusin.modal');
    });

})(jQuery);
</script>
@endpush