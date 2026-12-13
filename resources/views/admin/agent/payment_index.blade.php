@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">@lang('Agent Payments')</h5>
                <div class="table-responsive">
                    <table class="table--light table" id="agentTable">
    <thead>
        <tr>
            <th>@lang('Agent Name')</th>
            <th>@lang('Total Commission')</th>
            <th>@lang('Total Paid')</th>
            <th>@lang('Due Amount')</th>
            <th>@lang('Action')</th>
        </tr>
    </thead>
    <tbody>
        @foreach($agentsData as $agent)
        <tr>
            <td>{{ $agent->name }}</td>
            <td>{{ showAmount($agent->total_commission) }}</td>
            <td>{{ showAmount($agent->total_paid) }}</td>
            <td class="text--danger">{{ showAmount($agent->total_commission - $agent->total_paid) }}</td>
            <td>
                    <button class="btn btn-sm btn-outline--success paymentBtn" 
                            data-id="{{ $agent->id }}" 
                            data-due="{{ $agent->total_commission - $agent->total_paid }}">
                        <i class="las la-money-bill-wave"></i> @lang('Pay Now')
                    </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="paymentModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Pay Commission to Agent')</h5>
                <button type="button" class="close" data-bs-dismiss="modal"><i class="las la-times"></i></button>
            </div>
            <form action="{{ route('admin.agent.payment.store') }}" method="POST">
                @csrf
                <input type="hidden" name="agent_id">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>@lang('Amount to Pay')</label>
                        <div class="input-group">
                            <input type="number" step="any" name="amount" class="form-control" required>
                            <span class="input-group-text">{{ gs('cur_text') }}</span>
                        </div>
                        <small class="text--info">@lang('Total Due:') <span class="due-val"></span> {{ gs('cur_text') }}</small>
                    </div>

                    <div class="form-group mb-3">
                        <label>@lang('Payment Method')</label>
                        <select name="method" class="form-control" id="methodSelect" required>
                            <option value="Cash">@lang('Cash')</option>
                            <option value="Bank">@lang('Bank (Cheque/Transfer)')</option>
                        </select>
                    </div>

                    <div class="bank-fields d-none">
                        <div class="form-group mb-2">
                            <label>@lang('Bank Details')</label>
                            <input type="text" name="bank_account" class="form-control" placeholder="Account Name / Number">
                        </div>
                        <div class="form-group mb-2">
                            <label>@lang('Cheque Number')</label>
                            <input type="text" name="cheque_number" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label>@lang('Given Date')</label>
                            <input type="date" name="given_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Confirm Payment')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('script')
<script>
    (function($){
        "use strict";
$('.paymentBtn').on('click', function() {
    let modal = $('#paymentModal');
    modal.find('input[name=agent_id]').val($(this).data('id')); // Ensure input name matches migration
    modal.find('input[name=amount]').val($(this).data('due'));
    modal.find('.due-val').text($(this).data('due'));
    modal.modal('show');
});

// Reuse your bank-field toggle logic for this modal
$('select[name=method]').on('change', function() {
    if($(this).val() == 'Bank') {
        $('.bank-fields').removeClass('d-none');
    } else {
        $('.bank-fields').addClass('d-none');
    }
});
         })(jQuery);
</script>
@endpush
@endsection