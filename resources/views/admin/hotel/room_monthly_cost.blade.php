@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1 mb-4">
            <div class="card-body">
                <form action="{{ route('admin.flat.monthly.cost') }}" method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Month')</label>
                        <select name="month" class="form-control">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold text--dark">@lang('Select Year')</label>
                        <select name="year" class="form-control">
                            @for($y=date('Y'); $y>=date('Y')-5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn--primary w-100 h-45">
                            <i class="la la-filter"></i> @lang('Filter Flats')
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <form action="{{ route('admin.flat.monthly.cost.save') }}" method="POST">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">

            <div class="card b-radius--10 box--shadow1 mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two table-hover" id="cost-matrix-table">
                            <thead>
                                <tr>
                                    <th>@lang('Flat/Unit Information')</th>
                                    <th style="width: 15%">@lang('Ejari')</th>
                                    <th style="width: 12%">@lang('Wifi')</th>
                                    <th style="width: 12%">@lang('Gas')</th>
                                    <th style="width: 12%">@lang('DEWA/Elec')</th>
                                    <th style="width: 12%">@lang('Commission')</th>
                                    <th style="width: 12%">@lang('Water')</th>
                                    <th style="width: 14%">@lang('Row Total')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $previously_paid = 0;
                                @endphp
                                @forelse($rooms as $room)
                                    @php 
                                        $cost = $room->monthlyCost;
                                        $ejariVal = isset($room->calculated_rent) ? $room->calculated_rent : ($room->calculated_rent ?? $room->rent_rate);
                                        $wifiVal  = $cost->wifi ?? 0;
                                        $gasVal   = $cost->gas ?? 0;
                                        $elecVal  = $cost->electricity ?? 0;
                                        $commVal  = $cost->commission ?? 0;
                                        $waterVal = $cost->water ?? 0;
                                        
                                        $rowTotal = $ejariVal + $wifiVal + $gasVal + $elecVal + $commVal + $waterVal;
                                        $previously_paid += $wifiVal + $gasVal + $elecVal + $waterVal;
                                    @endphp
                                    <tr class="cost-row">
                                        <td class="fw-bold">
                                            <span class="text--primary text-lg d-block mb-1">{{ $room->flat_name }}( <span style="color: black">{{$room->building->name}}</span> )</span>
                                            <div class="lh-1">
                                                <small class="text-muted d-block"><i class="la la-expand-arrows-alt"></i> Duration: <strong>{{ $room->agreement_days }}</strong> Days</small>
                                                <small class="text-muted d-block"><i class="la la-expand-arrows-alt"></i> Area: <strong>{{ $room->total_area }}</strong> Sqft</small>
                                                <small class="text-muted d-block"><i class="la la-money-bill"></i> Base Rate: <strong>{{ $room->rent_rate }}</strong></small>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="costs[{{ $room->id }}][ejari]" 
                                                   class="form-control form-control-sm cost-input ejari-input" value="{{ number_format((float)$ejariVal, 2, '.', '') }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="costs[{{ $room->id }}][wifi]" 
                                                   class="form-control form-control-sm cost-input wifi-input" value="{{ number_format((float)$wifiVal, 2, '.', '') }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="costs[{{ $room->id }}][gas]" 
                                                   class="form-control form-control-sm cost-input gas-input" value="{{ number_format((float)$gasVal, 2, '.', '') }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="costs[{{ $room->id }}][electricity]" 
                                                   class="form-control form-control-sm cost-input electricity-input" value="{{ number_format((float)$elecVal, 2, '.', '') }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="costs[{{ $room->id }}][commission]" 
                                                   class="form-control form-control-sm cost-input commission-input" value="{{ number_format((float)$commVal, 2, '.', '') }}">
                                        </td>
                                        <td>
                                            <input type="number" step="any" name="costs[{{ $room->id }}][water]" 
                                                   class="form-control form-control-sm cost-input water-input" value="{{ number_format((float)$waterVal, 2, '.', '') }}">
                                        </td>
                                        <td class="text-end align-middle fw-bold row-grand-total text--info text-base">
                                            {{ number_format((float)$rowTotal, 2, '.', '') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center text-muted">@lang('No operational flats located.')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($rooms->count() > 0)
                            <tfoot>
                                <tr class="bg--light fw-bold text-end">
                                    <td class="text-start text--primary"><i class="la la-calculator"></i> @lang('Total Summary')</td>
                                    <td id="total-ejari" class="text-start">0.00</td>
                                    <td id="total-wifi" class="text-start">0.00</td>
                                    <td id="total-gas" class="text-start">0.00</td>
                                    <td id="total-electricity" class="text-start">0.00</td>
                                    <td id="total-commission" class="text-start">0.00</td>
                                    <td id="total-water" class="text-start">0.00</td>
                                    <td id="matrix-grand-total" class="text-end text--success text-lg">0.00</td>
                                </tr>
                                <tr class="bg--warning-light fw-bold text-end table-warning">
                                    <td class="text-start text--warning text-base" colspan="2">
                                        <i class="la la-exclamation-circle"></i> @lang('Total Amount to Be Paid (Utilities Only)')
                                    </td>
                                    <td class="text-end text-lg text--danger fw-black" colspan="6" id="utilities-only-grand-total" style="padding-right: 24px;">
                                        0.00
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            @if($rooms->count() > 0)
            <div class="card b-radius--10 box--shadow1 border--primary mb-4">
                <div class="card-header bg--primary text-white d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 text-white"><i class="la la-credit-card"></i> @lang('Flat Utilities Payment')</h5>
                       <h5 id="previously_paid" class="card-title mb-0 text-white" data-amount="{{ $previously_paid }}">
    @lang('Previously Paid'): {{ number_format($previously_paid, 2) }}
</h5>
                            </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-xl-6 border-end-md">
                            <div class="row">
                                <div class="col-md-12 form-group mb-3">
                                    <label class="fw-bold text--dark"><i class="la la-money-bill-wave text--primary"></i> @lang('Paid Amount')</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg--primary text-white fw-bold">{{ gs('cur_text') }}</span>
                                        <input id="utilities-paid-amount" type="number" step="any" class="form-control form-control-lg fw-bold text-success" 
                                               name="booking_amount" value="0.00" placeholder="0.00"  required>
                                    </div>
                                </div>
                                
                                <div class="col-md-12 form-group mb-0">
                                    <label class="fw-bold text--dark"><i class="la la-exchange-alt text--primary"></i> @lang('Payment Method')</label>
                                    <select name="method" id="payment_method_select" class="form-control form-control-lg" required>
                                        <option value="Cash">💵 @lang('Cash')</option>
                                        <option value="Bank">🏦 @lang('Bank (Cheque/Transfer)')</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6 bg--light p-3 b-radius--5 d-none" id="bank-fields-wrapper">
                            <h6 class="text--primary mb-3 border-bottom pb-2"><i class="la la-university"></i> @lang('Banking Instrument Verification Details')</h6>
                            <div class="row">
                                <div class="col-md-12 form-group mb-3">
                                    <label class="fw-bold text--dark">@lang('Select Bank Account')</label>
                                    <select name="bank_account" class="form-control">
                                        <option value="">-- @lang('Select Active Destination Ledger') --</option>
                                        @foreach($banks as $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->name }} — Account: [{{ $bank->account_number }}]</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="fw-bold text--dark">@lang('Cheque Number')</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="la la-id-card"></i></span>
                                        <input type="text" name="cheque_number" class="form-control bg-white" placeholder="CHQ-X00234">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label class="fw-bold text--dark">@lang('Given Date')</label>
                                    <input type="date" name="given_date" class="form-control bg-white">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg--light text-end d-flex align-items-center">
                    <button type="submit" class="btn btn--primary h-90 px-30 text-base btn-submit-matrix">
                        <i class="la la-check-circle"></i> @lang('Save')
                    </button>
                </div>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
    (function ($) {
        "use strict";

        function calculateMatrixTotals() {
            let columnTotals = { ejari: 0, wifi: 0, gas: 0, electricity: 0, commission: 0, water: 0 };
            let matrixGrandTotal = 0;

            $('.cost-row').each(function () {
                let row = $(this);
                
                let ejari = parseFloat(row.find('.ejari-input').val()) || 0;
                let wifi = parseFloat(row.find('.wifi-input').val()) || 0;
                let gas = parseFloat(row.find('.gas-input').val()) || 0;
                let electricity = parseFloat(row.find('.electricity-input').val()) || 0;
                let commission = parseFloat(row.find('.commission-input').val()) || 0;
                let water = parseFloat(row.find('.water-input').val()) || 0;

                let rowTotal = ejari + wifi + gas + electricity + commission + water;
                row.find('.row-grand-total').text(rowTotal.toFixed(2));

                columnTotals.ejari += ejari;
                columnTotals.wifi += wifi;
                columnTotals.gas += gas;
                columnTotals.electricity += electricity;
                columnTotals.commission += commission;
                columnTotals.water += water;
                
                matrixGrandTotal += rowTotal;
            });

            // Calculate the total excluding Ejari and Commission
            let utilitiesOnlyTotal = columnTotals.wifi + columnTotals.gas + columnTotals.electricity + columnTotals.water;

            // Render calculations to standard column spots
            $('#total-ejari').text(columnTotals.ejari.toFixed(2));
            $('#total-wifi').text(columnTotals.wifi.toFixed(2));
            $('#total-gas').text(columnTotals.gas.toFixed(2));
            $('#total-electricity').text(columnTotals.electricity.toFixed(2));
            $('#total-commission').text(columnTotals.commission.toFixed(2));
            $('#total-water').text(columnTotals.water.toFixed(2));
            $('#matrix-grand-total').text(matrixGrandTotal.toFixed(2));

            // Render the special line total
            $('#utilities-only-grand-total').text(utilitiesOnlyTotal.toFixed(2) + ' ' + @json(gs('cur_text')));
            let previously_paid = parseFloat($('#previously_paid').data('amount')) || 0;
            $('#utilities-paid-amount').val(utilitiesOnlyTotal.toFixed(2) - previously_paid);
        }

        $(document).on('input', '.cost-input', function () {
            calculateMatrixTotals();
        });

        // Autofill helper link action
        $('#autofill-payable-btn').on('click', function() {
            let payableVal = parseFloat($('#utilities-only-grand-total').text()) || 0;
            $('#bulk_paid_pool_field').val(payableVal.toFixed(2));
        });

        // Interactive Toggling System for Payment Method Ledgers
        $('#payment_method_select').on('change', function() {
            let activeSelection = $(this).val();
            let wrapper = $('#bank-fields-wrapper');
            
            if (activeSelection === 'Bank') {
                wrapper.removeClass('d-none').hide().fadeIn(350);
                wrapper.find('select').attr('required', true);
            } else {
                wrapper.fadeOut(250, function() {
                    $(this).addClass('d-none');
                });
                wrapper.find('input, select').attr('required', false).val('');
            }
        }).trigger('change');

        // Initial running calculation pass
        calculateMatrixTotals();
    })(jQuery);
</script>
@endpush
