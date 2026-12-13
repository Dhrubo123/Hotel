@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Bank Name</th>
                                <th>Total Credit</th>
                                <th>Total Debit</th>
                                <th>Remaining Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bankDetails as $bank)
                            <tr>
                                <td>{{ $bank->bank_name }}</td>
                                <td class="text-success">{{ number_format($bank->total_credit, 2) }}</td>
                                <td class="text-danger">{{ number_format($bank->total_debit, 2) }}</td>
                                <td class="fw-bold text-primary">{{ number_format($bank->remaining_balance, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />

@endsection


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