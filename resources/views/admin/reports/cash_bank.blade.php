@extends('admin.layouts.app')

@section('panel')

<div class="card mb-4">
    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-2">
                    <label>@lang('Type')</label>

                    <select name="type" class="form-control">
                        <option value="">@lang('All')</option>

                        <option value="cash"
                            {{ request('type') == 'cash' ? 'selected' : '' }}>
                            @lang('Cash')
                        </option>

                        <option value="bank"
                            {{ request('type') == 'bank' ? 'selected' : '' }}>
                            @lang('Bank')
                        </option>
                    </select>
                </div>

                <div class="col-md-3" id="bankBox"
     style="{{ request('type') == 'bank' ? '' : 'display:none;' }}">
    <label>@lang('Bank')</label>

    <select name="bank_id"
            class="form-control select2"
            {{ request('type') == 'bank' ? 'required' : '' }}>

        <option value="0">
            @lang('All Banks')
        </option>

        @foreach($banks as $bank)
            <option value="{{ $bank->id }}"
                {{ request('bank_id') == $bank->id ? 'selected' : '' }}>
                {{ $bank->name }}
            </option>
        @endforeach

    </select>
</div>

                <div class="col-md-2">
    <label>@lang('Start Date')</label>

    <input
        type="date"
        name="start_date"
        class="form-control"
        value="{{ request('start_date', date('Y-m-d')) }}">
</div>

<div class="col-md-2">
    <label>@lang('End Date')</label>

    <input
        type="date"
        name="end_date"
        class="form-control"
        value="{{ request('end_date', date('Y-m-d')) }}">
</div>

                <div class="col-md-3">
                    <label>&nbsp;</label>

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn--primary w-200">
                            <i class="las la-search"></i>
                            @lang('Search')
                        </button>

                        <a href="{{ route('admin.report.cash_bank') }}"
                            class="btn btn--dark w-180">
                            <i class="las la-sync"></i>
                        </a>
                        <a href="{{ route('admin.report.cash_bank.pdf',request()->all()) }}" class="btn btn-danger mb-2 w-150">
    Export PDF
</a>

                    </div>
                </div>

            </div>

        </form>

    </div>
</div>


<div class="card shadow-sm border-0">
    <div style="background-color: #d8d5f5" class="card-header text-white">

        <h5 class="mb-0">
            <i class="las la-wallet"></i>
            {{ $pageTitle }}
        </h5>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-striped table-hover mb-0">

                <thead class="bg-info">

                    <tr>
                        <th>@lang('Date')</th>
                        <th>@lang('Transaction')</th>
                        <th>@lang('Type')</th>
                        <th>@lang('Account')</th>
                        <th>@lang('Particulars')</th>
                        <th class="text-end">@lang('Debit')</th>
                        <th class="text-end">@lang('Credit')</th>
                        <th class="text-end">@lang('Balance')</th>
                    </tr>

                </thead>

                <tbody>

                @php

                    $totalDebit = 0;
                    $totalCredit = 0;

                    $runningBalance = $openingBalance;

                @endphp


                {{-- Opening Balance Row --}}

                <tr class="table-warning fw-bold">

                    <td>
                        {{ request('start_date') ?? '-' }}
                    </td>

                    <td colspan="4">
                        @lang('Opening Balance')
                    </td>

                    <td class="text-end">-</td>

                    <td class="text-end">-</td>

                    <td class="text-end text-primary">
                        {{ showAmount($openingBalance) }}
                    </td>

                </tr>


                @forelse($transactions as $transaction)

                    @php

                        $totalDebit += $transaction->debit;
                        $totalCredit += $transaction->credit;

                        $runningBalance += $transaction->debit;
                        $runningBalance -= $transaction->credit;

                    @endphp

                    <tr>

                        <td>
                            {{ showDateTime($transaction->created_at,'d M Y') }}
                        </td>

                        <td>
                            {{ $transaction->trx ?? '-' }}
                        </td>

                        <td>

                            @if($transaction->account_id == NULL)

                                <span class="badge badge--success">
                                    CASH
                                </span>

                            @else

                                <span class="badge badge--info">
                                    BANK
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($transaction->account_id == NULL)

                                <span class="fw-bold text-success">
                                    Cash In Hand
                                </span>

                            @else

                                <span class="fw-bold text-info">
                                    {{ $transaction->bank_name }}
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($transaction->note)

                                {{ $transaction->note }}

                            @else

                                -

                            @endif

                        </td>

                        <td class="text-end">

                            @if($transaction->debit >= 0)

                                <span class="fw-bold text-success">
                                    {{ showAmount($transaction->debit) }}
                                </span>

                            @else

                                -
                            @endif

                        </td>

                        <td class="text-end">

                            @if($transaction->credit > 0)

                                <span class="fw-bold text-danger">
                                    {{ showAmount($transaction->credit) }}
                                </span>

                            @else

                                -
                            @endif

                        </td>

                        <td class="text-end">

                            <span class="fw-bold text-primary">
                                {{ showAmount($runningBalance) }}
                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center py-5">

                            <i class="las la-folder-open fs-1 d-block mb-3"></i>

                            @lang('No Transactions Found')

                        </td>

                    </tr>

                @endforelse

                </tbody>


                <tfoot>

                    <tr class="bg-light fw-bold">

                        <td colspan="5" class="text-end">

                            @lang('Totals')

                        </td>

                        <td class="text-end text-success">

                            {{ showAmount($totalDebit) }}

                        </td>

                        <td class="text-end text-danger">

                            {{ showAmount($totalCredit) }}

                        </td>

                        <td class="text-end text-primary">

                            {{ showAmount(
                                $openingBalance +
                                $totalDebit -
                                $totalCredit
                            ) }}

                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>
@push('script')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const typeSelect = document.querySelector('select[name="type"]');
    const bankBox = document.getElementById('bankBox');

    function toggleBankField() {
        if (typeSelect.value === 'bank') {
            bankBox.style.display = 'block';
            bankBox.querySelector('select').setAttribute('required', 'required');
        } else {
            bankBox.style.display = 'none';
            bankBox.querySelector('select').removeAttribute('required');
            bankBox.querySelector('select').value = '';
        }
    }

    // run on page load
    toggleBankField();

    // run on change
    typeSelect.addEventListener('change', toggleBankField);

});
</script>
@endpush
@endsection