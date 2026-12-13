@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        
        <div class="card b-radius--10 box--shadow1 mb-4">
            <div class="card-body">
                <form action="{{ route('admin.expense.index') }}" method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Summary Month')</label>
                        <select name="month" class="form-control">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Summary Year')</label>
                        <select name="year" class="form-control">
                            @for($y=date('Y'); $y>=date('Y')-5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn--primary w-100 h-45">
                            <i class="la la-filter"></i> @lang('Filter Operational Expenses')
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($groupedSummaries->count() > 0)
        <div class="row g-3 mb-4">
           <div class="row g-3 mb-4">
    @foreach($groupedSummaries as $summary)
    <div class="col-xl-3 col-sm-6">
        <div class="card b-radius--10 box--shadow1 border-start border--info border-3">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        {{-- Icon Logic --}}
                        <span class="text-muted text-sm d-block text-uppercase fw-bold">
                            @if(strtolower($summary['display_title']) == 'dewa') <i class="la la-bolt"></i> 
                            @elseif(strtolower($summary['display_title']) == 'gas') <i class="la la-fire"></i> 
                            @else <i class="la la-list"></i> @endif
                            {{ $summary['display_title'] }}
                        </span>
                        <h4 class="mb-0 fw-black text--dark mt-1">
                            {{ showAmount($summary['total_amount']) }}
                        </h4>
                    </div>
                    <span class="badge badge--pill bg--info-light text--info fw-bold">{{ $summary['item_count'] }}</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    </div>
            
            <div class="col-xl-3 col-sm-6">
                <div class="card b-radius--10 box--shadow1 border-start border--success border-3 bg--success-light">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text--success text-sm d-block text-uppercase fw-bold">@lang('Total Combined Outflow')</span>
                                <h4 class="mb-0 fw-black text--success mt-1">{{ showAmount($expenses->sum('amount')) }}</h4>
                            </div>
                            <div class="text--success"><i class="la la-calculator la-2x"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 text-dark"><i class="la la-list-alt text--primary"></i> @lang('Itemized Statement Listing for ') {{ date('F, Y', mktime(0, 0, 0, $month, 1, $year)) }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two table-hover">
                        <thead>
                            <tr>
                                <th>@lang('Expense Valuation Date')</th>
                                <th>@lang('Expense Details')</th>
                                <th>@lang('System Category')</th>
                                <th>@lang('Settlement Route')</th>
                                <th>@lang('Paid Outflow Amount')</th>
                                <th>@lang('Details / Internal Notes')</th>
                                <th>@lang('Action Parameters')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenses as $expense)
                            <tr>
                                <td><span class="fw-bold"><i class="la la-calendar"></i> {{ $expense->expense_date }}</span></td>
                                <td><span class="text--dark fw-bold text-base">{{ $expense->details ? ucwords($expense->details) : 'N/A' }}</span></td>
                                <td><span class="badge badge--info">{{ $expense->category->name ?? 'Uncategorized' }}</span></td>
                                <td>
                                    @if($expense->payment_method === 'Cash')
                                        <span class="text--success"><i class="la la-money-bill"></i> @lang('Cash Liquidity')</span>
                                    @else
                                        <span class="text--info" title="Cheque No: {{ $expense->cheque_number }}"><i class="la la-university"></i> @lang('Bank Remittance')</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-lg text--danger">{{ showAmount($expense->amount) }}</td>
                                <td class="text-wrap" style="max-width: 250px;">{{ $expense->details ?? 'N/A' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $expense }}" data-modal_title="Modify Transaction Profile">
                                        <i class="la la-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="100%" class="text-center text-muted p-4">
                                    <i class="la la-folder-open la-3x d-block mb-2"></i>
                                    @lang('No verified entries or operational costs logged within this period block context.')
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dynamic Operational Entry Modification Modal --}}
<div id="cuModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
             <div class="modal-header bg--primary text-white">
                <h5 class="modal-title text-white">Add Expense</h5>
                <button type="button" class="close text-white" data-bs-dismiss="modal"><i class="las la-times"></i></button>
             </div>
            <form action="{{ route('admin.expense.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="fw-bold text-dark">Date</label>
                            <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-6 form-group">
                                <label class="fw-bold text-dark">@lang('Select Expense Type')</label>
                                <select name="expense_category_id" class="form-control bg-white">
                                    <option value="">@lang('Select One')</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                         </div>

                        <div class="col-md-12 form-group">
                            <label class="fw-bold text-dark">Note / Description</label>
                            <textarea name="details" class="form-control" rows="3" placeholder="Enter notes or descriptive details..."></textarea>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h6 class="border-bottom pb-2 text--primary"><i class="la la-credit-card"></i> @lang('Payment Settlement Module')</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="fw-bold text-dark">Paying Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ gs('cur_text') }}</span>
                                <input type="number" step="any" class="form-control fw-bold text-danger" name="amount" id="bookingAmountInput" value="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="fw-bold text-dark">@lang('Payment Method')</label>
                            <select name="method" class="form-control" id="paymentMethodSelect" required>
                                <option value="Cash">💵 @lang('Cash')</option>
                                <option value="Bank">🏦 @lang('Bank (Cheque/Transfer)')</option>
                            </select>
                        </div>
                    </div>

                    <div class="bank-fields d-none bg--light p-3 b-radius--5 mt-2">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="fw-bold text-dark">@lang('Select Bank Account')</label>
                                <select name="bank_account" class="form-control bg-white">
                                    <option value="">@lang('Select One')</option>
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->name }} - {{ $bank->account_number }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="fw-bold text-dark">@lang('Cheque Number')</label>
                                <input type="text" name="cheque_number" class="form-control bg-white" placeholder="@lang('Enter cheque reference code')">
                            </div>
                            <div class="col-md-12 form-group mb-0">
                                <label class="fw-bold text-dark">Given Date</label>
                                <input type="date" name="given_date" class="form-control bg-white">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg--light">
                    <button type="submit" class="btn btn--primary w-100 h-45">@lang('Commit Asset Ledger Entry Changes')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn h-45 px-4" data-resource="" data-modal_title="@lang('Add New Entry File')">
        <i class="las la-plus"></i> @lang('Log Operational Expense')
    </button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        // Toggle sliding visualization logic matching the select element input method
        $('#paymentMethodSelect').on('change', function () {
            let method = $(this).val();
            let wrapper = $('.bank-fields');

            if (method === 'Bank') {
                wrapper.removeClass('d-none').hide().fadeIn(300);
                wrapper.find('select').attr('required', true);
            } else {
                wrapper.fadeOut(200, function() {
                    $(this).addClass('d-none');
                });
                wrapper.find('select, input').removeAttr('required').val('');
            }
        });

        // Intercept action mappings when editing or clearing modal profiles
        $('#cuModal').on('hidden.bs.modal', function () {
            $('.bank-fields').addClass('d-none').find('select, input').removeAttr('required').val('');
        });
    })(jQuery);
</script>
@endpush
