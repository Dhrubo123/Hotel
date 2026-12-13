@extends('admin.layouts.app')

@section('panel')

    @php

        $totalFare = $booking->bookedRooms->sum('fare');

        $totalTaxCharge = $booking->bookedRooms->sum('tax_charge');

        $canceledFare = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');

        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');

        $due = $booking->booking_fare - $booking->paid_amount;

    @endphp


<form action="{{ route('admin.booking.checkout.finalize') }}" method="POST" id="checkoutForm">
    @csrf
    <div class="row gy-4">
        <div class="col-md-4 ">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div>

                            <small class="fw-500"> <i class="las la-user-edit"></i> @lang('Guest Type')</small><br>

                            @if ($booking->tenant_id)

                                <span class="d-bock">@lang('Registered Guest')</span>

                            @else

                                <span class="d-bock">@lang('Walk In Guest')</span>

                            @endif

                        </div>
                        <div>
                            <small class="fw-500"> <i class="la la-user"></i> @lang('Name')</small><br>
                            @if ($booking->tenant_id)
                                <a class="fw-bold d-block text--primary" href="{{ route('admin.users.detail', $booking->tenant_id) }}">{{ $booking->tenant->tenant_name }}</a>
                            @else
                                <span class="d-block">{{ $booking->tenant->tenant_name }}</span>
                            @endif
                        </div>
                        <div>
                            <small class="fw-500"><i class="la la-envelope"></i> @lang('Email')</small><br>
                            @if ($booking->tenant_id)

                                <span class="d-block">{{ $booking->tenant->email }}</span>

                            @else

                                <span class="d-block">{{ $booking->tenant->email }}</span>

                            @endif
                        </div>
                        <div>
                            <small class="fw-500"><i class="la la-mobile"></i> @lang('Mobile')</small>
                            <span class="d-block">
                                @if ($booking->tenant_id)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->tenant->phone) }}"
                                        target="_blank"
                                        class="text-success fw-bold me-3">
                                            <i class="lab la-whatsapp me-1"></i>
                                            WhatsApp
                                        </a>
                                @else
                                    No Phone Available
                                @endif
                            </span>
                        </div>
                        @php
                            $address = $booking->tenant_id ? $booking->tenant->address : @$booking->tenant->address;
                        @endphp
                        <div>
                            <small class="fw-500"><i class="la la-map"></i> @lang('Address')</small> <br>
                            <span>
                                {{ $address ?? __('N/A') }}
                            </span>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card position-relative">
                <div class="card-body">
                    <p>@lang('Booking period'): {{ showDateTime($booking->check_in, 'd M, Y') }} &ndash; {{ showDateTime($booking->final_check_out ?: $booking->check_out, 'd M, Y') }}</p>
                    <div class="table-responsive">
                        <table class="table table--light">
                            <thead>
                                <tr>
                                    <th>@lang('Description')</th>
                                    <th>@lang('Check In')</th>
                                    <th>@lang('Check Out')</th>
                                    <th>@lang('Total Days')</th>
                                    <th class="text-end">@lang('Other')</th>
                                    <th class="text-end">@lang('Rent')</th>
                                    <th class="text-end">@lang('Total')</th>
                                </tr>
                            </thead>
                            <tbody>
                        @php
                            $totalDays = 0;
                            $totalOther = ($booking->security_deposit + $booking->service_cost + $booking->admin_charge);
                            $totalRent = 0;
                            $totalFinal = 0;
                        @endphp

                        {{-- Loop through extensions --}}
                        @foreach($extensions as $key => $ext)
                            @php
                                $days = \Carbon\Carbon::parse($ext->check_in)->diffInDays($ext->check_out) + 1;
                                $rent = $ext->booking_fare;
                                // Only add 'Other' charges to the first row
                                $other = ($key == 0) ? $totalOther : 0;
                                $rowTotal = $rent + $other;
                                
                                // Accumulators
                                $totalDays += $days;
                                $totalRent += $rent;
                                $totalFinal += $rowTotal;
                            @endphp
                            <tr>
                                <td>
                                    @if($key == 0)
                                        <span class="fw-bold text-dark">{{ $booking->building->name }}</span><br>
                                        <small class="text-muted">
                                            {{ $booking->room->flat_name }} {{ $booking->partition_id ? ' / ' . $booking->partition->partition_name : '' }}
                                        </small>
                                    @else
                                        <a target="_blank" class="btn btn-sm btn-outline--primary" href="{{ route('admin.booking.invoice', ['id' => $booking->id, 'extension_id' => $ext->id]) }}"  target="_blank">
                                               Extension #{{$key}}
                                            </a>
                                    @endif
                                </td>
                                <td>{{ showDateTime($ext->check_in, 'd-m-Y') }}</td>
                                <td>{{ showDateTime($ext->check_out, 'd-m-Y') }}</td>
                                <td class="text-center">{{ $days }}</td>
                                <td class="text-end">{{ $other > 0 ? showAmount($other) : '-' }}</td>
                                <td class="text-end">{{ showAmount($rent) }}</td>
                                <td class="text-end fw-bold">{{ showAmount($rowTotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light border-top border-dark">
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">@lang('Grand Total')</td>
                            <td class="text-center">{{ $totalDays }} @lang('Days')</td>
                            <td class="text-end">{{ showAmount($totalOther) }}</td>
                            <td class="text-end">{{ showAmount($totalRent) }}</td>
                            <td class="text-end text-primary">{{ showAmount($totalFinal) }}</td>
                        </tr>
                    </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
       <div class="row g-2"> <div class="col-md-4">
        <div class="card h-100 p-3">
            <div class="form-group mb-3">
                <label class="fw-bold">@lang('Payment Method')</label>
                <select name="method" class="form-control form-control-sm" id="methodSelect" required>
                    <option value="Cash">@lang('Cash')</option>
                    <option value="Bank">@lang('Bank (Cheque/Transfer)')</option>
                </select>
            </div>
            
            <div class="bank-fields d-none">
                <div class="form-group mb-2">
                    <label class="form-label-sm">@lang('Bank Account')</label>
                    <select name="bank_account" class="form-control form-control-sm">
                        <option value="">@lang('Select One')</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }} ({{ $bank->account_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label class="form-label-sm">@lang('Cheque Number')</label>
                    <input type="text" name="cheque_number" class="form-control form-control-sm">
                </div>
                <div class="form-group mb-2">
                    <label class="form-label-sm">@lang('Given Date')</label>
                    <input type="date" name="given_date" class="form-control form-control-sm">
                </div>
            </div>
        </div>
        </div>

    <div class="col-md-8">
    <div class="card h-100 p-3">
        <div class="d-flex flex-column gap-1">
            <div class="d-flex justify-content-between">
                <span class="fw-bold">@lang('Prev. Receivable')</span>
                <strong id="prevReceivableDisplay" class="{{ $prevReceivable > 0 ? 'text--success' : 'text--danger' }}">{{ showAmount($prevReceivable) }}</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="fw-bold">@lang('Security Deposit')</span>
                <strong class="text-danger">- {{ showAmount($securityDeposit) }}</strong>
            </div>
            
            <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">@lang('Other Charges')</label>
                <input type="number" class="form-control form-control-sm w-50 text-end calc-trigger" name="other_charges" value="0" id="otherCharges">
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">@lang('Discount')</label>
                <input type="number" class="form-control form-control-sm w-50 text-end calc-trigger" name="discount" value="0" id="discount">
            </div>
            <input type="hidden" step="any" value="{{$booking->id}}" class="form-control" name="booking_id" required>
                                <input type="hidden" step="any" value="{{$date}}" class="form-control" name="checkout_date" required>

            <div class="d-flex justify-content-between align-items-center">
                <label class="fw-bold mb-0">@lang('Paying Amount')</label>
                <input type="number"  class="form-control form-control-sm w-50 text-end calc-trigger" name="paid_amount" id="paidAmount" required>
                <input type="hidden" class="form-control form-control-sm w-50 text-end" name="net_total" id="net_total">
            </div>

            <hr class="my-1">

            <div class="d-flex justify-content-between">
                <h5 class="mb-0">@lang('Net Total'):</h5>
                <h5 class="mb-0 text-primary" id="netTotal">0.00</h5>
            </div>
            <div class="d-flex justify-content-between">
                <h5 class="mb-0">@lang('Refundable'):</h5>
                <h5 class="mb-0 text-success" id="refundableBalance">0.00</h5>
            </div>
        </div>
    </div>
</div>
</div>
        <hr>
        <div class="col-12">

            <div class="accordion d-flex flex-column gap-4">

              <div class="col-12">
            <div class="accordion d-flex flex-column gap-4">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="bookedRoomsHeading">
                        <button aria-controls="bookedRooms" aria-expanded="true" class="accordion-button" data-bs-target="#bookedRooms" data-bs-toggle="collapse" type="button">
                            @lang('Payment')
                        </button>
                    </h2>
                    <div aria-labelledby="bookedRoomsHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="bookedRooms">
                        <div class="accordion-body p-0">
                            <div class="table-responsive--sm">
                                <table class="custom--table table table-striped">
                                    <thead>
                                        <tr>
                                           <th>@lang('Date')</th>
            <th>@lang('Amount')</th>
            <th>@lang('Method')</th>
                                        </tr>
                                    </thead>

                                   <tbody>
    
                                        @forelse($payments ?? [] as $pay)
                                                    <tr>
                                                        <td>{{ showDateTime($pay->created_at, 'd-m-Y') }}</td>
                                                        <td>{{ showAmount($pay->amount) }}</td>
                                                        <td>{{ $pay->payment_method }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="text-center">@lang('No payment logs found for this booking.')</td>
                                                    </tr>
                                                @endforelse
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

               

                @php

                    $receivedPyaments = $booking->payments->where('type', 'RECEIVED');

                    $returnedPyaments = $booking->payments->where('type', 'RETURNED');

                @endphp

            @if(count($receivedPyaments) > 0)

                <div class="accordion-item">

                    <h2 class="accordion-header" id="paymentReceived">

                        <button aria-controls="paymentsReceived" aria-expanded="false" class="accordion-button" data-bs-target="#paymentsReceived" data-bs-toggle="collapse" type="button">

                            @lang('Payments Recevied')

                        </button>

                    </h2>

                    <div aria-labelledby="paymentReceived" class="accordion-collapse collapse show" data-bs-parent="#s" id="paymentsReceived">

                        <div class="accordion-body p-0">

                            <div class="table-responsive--sm">

                                <table class="custom--table head--base table table-striped">

                                    <thead>

                                        <tr>

                                            <th>@lang('Time')</th>

                                            <th>@lang('Payment Type')</th>

                                            <th>@lang('Amount')</th>

                                        </tr>

                                    </thead>



                                    <tbody>

                                        @foreach ($receivedPyaments as $payment)

                                            <tr>

                                                <td class="text-start">{{ __(showDateTime($payment->created_at, 'd M, Y H:i A')) }}</td>

                                                <td>

                                                    @if ($payment->payment_method == 'Bank')

                                                        @lang('Bank Payment')

                                                    @else

                                                        @lang('Cash Payment')

                                                    @endif

                                                </td>

                                                <td>{{ showAmount($payment->amount) }}

                                            </tr>

                                        @endforeach



                                        <tr>

                                            <td class="text-end fw-bold" colspan="2">

                                                @lang('Total')

                                            </td>

                                            <td class="fw-bold">

                                                {{ showAmount($receivedPyaments->sum('amount')) }}

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>



            @endif



                <div class="accordion-item">

                    <h2 class="accordion-header" id="summaryHeading">

                        <button aria-controls="summaryBody" aria-expanded="false" class="accordion-button" data-bs-target="#summaryBody" data-bs-toggle="collapse" type="button">

                            @lang('Payment Info')

                        </button>

                    </h2>

                    <div aria-labelledby="summaryHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="summaryBody">

                        <div class="accordion-body p-0">

                            <ul class="list-group list-group-flush">



                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>@lang('Total Fare')</span>

                                    <span> +{{ showAmount($booking->booking_fare -($booking->security_deposit + $booking->service_cost +$booking->admin_charge + $booking->extra_charge + $booking->ejari ) ) }}</span>

                                </li>

                                 @if ($totalTaxCharge > 0)

                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>{{ __(gs()->tax_name) }} @lang('Charge') <small>({{ showAmount($booking->taxPercentage(), currencyFormat: false) }}%)</small></span>

                                    <span> +{{ showAmount($totalTaxCharge) }}</span>

                                </li>

                                @endif

                                @if ($canceledFare > 0)

                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>@lang('Canceled Tax')</span>

                                    <span> -{{ showAmount($canceledFare) }}</span>

                                </li>

                                @endif

                               @if ($canceledTaxCharge > 0)

                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>@lang('Canceled') {{ __(gs()->tax_name) }} @lang('Charge')</span>

                                    <span> -{{ showAmount($canceledTaxCharge) }}</span>

                                </li>

                                @endif

                                @if ($booking->service_cost > 0)

                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>@lang('Extra Service Charge')</span>

                                    <span>{{ showAmount($booking->service_cost) }}</span>

                                </li>

                                @endif



                                @if ($booking->extraCharge() > 0)

                                    <li class="d-flex justify-content-between list-group-item align-items-start">

                                        <span>@lang('Extra Charges')</span>

                                        <span> +{{ showAmount($booking->extraCharge()) }}</span>

                                    </li>

                                @endif

                                 @if ($booking->securityDeposit() > 0)

                                    <li class="d-flex justify-content-between list-group-item align-items-start">

                                        <span>@lang('Security Deposit')</span>

                                        <span> +{{ showAmount($booking->securityDeposit()) }}</span>

                                    </li>

                                @endif

                                @if ($booking->adminCharge() > 0)

                                    <li class="d-flex justify-content-between list-group-item align-items-start">

                                        <span>@lang('Admin Charge')</span>

                                        <span> +{{ showAmount($booking->adminCharge()) }}</span>

                                    </li>

                                @endif

                                  @if ($booking->ejari() > 0)

                                    <li class="d-flex justify-content-between list-group-item align-items-start">

                                        <span>@lang('Ejari')</span>

                                        <span> +{{ showAmount($booking->ejari()) }}</span>

                                    </li>

                                @endif



                                @if ($booking->cancellation_fee > 0)

                                    <li class="d-flex justify-content-between list-group-item align-items-start">

                                        <span>@lang('Cancellation Fee')</span>

                                        <span> +{{ showAmount($booking->cancellation_fee) }}</span>

                                    </li>

                                @endif



                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span class="fw-bold">@lang('Total Amount')</span>

                                    <span class="fw-bold"> = {{ showAmount($booking->booking_fare) }}</span>

                                </li>



                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>@lang('Payment Received')</span>

                                    <span>{{ showAmount($receivedPyaments->sum('amount')) }}</span>

                                </li>



                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    <span>@lang('Refunded')</span>

                                    <span>{{ showAmount($returnedPyaments->sum('amount')) }}</span>

                                </li>



                                @php $due = $booking->due(); @endphp



                                <li class="d-flex justify-content-between list-group-item align-items-start">

                                    @if ($due < 0)

                                        <span class="text--warning fw-bold">@lang('Refundable') </span>

                                        <span class="text--warning fw-bold">{{ showAmount(abs($due)) }}</span>

                                    @else

                                        <span class="@if ($due > 0) text--danger @else text--success @endif fw-bold">@lang('Receivable from User')</span>

                                        <span class="@if ($due > 0) text--danger @else text--success @endif fw-bold"> {{ showAmount(abs($due)) }}</span>

                                    @endif

                                </li>



                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>
         <div class="text-end mt-4">
           <button type="button" class="btn btn--success w-100 h-45" id="submitBtn">@lang('Confirm Final Checkout')</button>
        </div>
        @include('admin.booking.partials.modals')
        @endsection
        @can(['admin.booking.details', 'admin.booking.booked.rooms', 'admin.booking.service.details', 'admin.booking.payment', 'admin.booking.key.handover', 'admin.booking.merge', 'admin.booking.cancel', 'admin.booking.extra.charge', 'admin.booking.checkout', 'admin.booking.invoice', 'admin.booking.all'])

            @push('breadcrumb-plugins')

                @can('admin.booking.all')

                    <a class="btn btn-sm btn--primary" href="{{ route('admin.booking.all') }}">

                        <i class="la la-list"></i>@lang('All Bookings')

                    </a>

                @endcan



                



            @endpush

        @endcan
</form>
@push('script')
<script>
   
    'use strict';
     let prevReceivable = parseFloat("{{ $prevReceivable }}") || 0;
        let securityDeposit = parseFloat("{{ $securityDeposit }}") || 0;
    let netTotal = prevReceivable - securityDeposit;
    $('#netTotal').text(netTotal.toFixed(2));
    $('.calc-trigger').on('input', function() {
        // Get base values (parsed as float)
        let prevReceivable = parseFloat("{{ $prevReceivable }}") || 0;
        let securityDeposit = parseFloat("{{ $securityDeposit }}") || 0;
        let otherCharges = parseFloat($('#otherCharges').val()) || 0;
        let discount = parseFloat($('#discount').val()) || 0;
        let payingAmount = parseFloat($('#paidAmount').val()) || 0;

        // 1. Calculate Total Amount Required
        // Net = Receivable - Deposit + Other - Discount
        let netTotal = prevReceivable - securityDeposit + otherCharges - discount;
        
        // 2. Logic: If Paying Amount > Net Total, calculate Refundable
        let refundable = 0;
        if (payingAmount > netTotal && netTotal > 0) {
            refundable = payingAmount - netTotal;
        } else if (netTotal < 0) {
            // If the total itself is negative (the hotel owes the guest), 
            // the whole net amount is essentially refundable
            refundable = Math.abs(netTotal) + payingAmount;
        }

        // 3. Update Displays
        $('#netTotal').text(netTotal.toFixed(2));
        $('input[name="net_total"]').val(netTotal.toFixed(2));
        $('#refundableBalance').text(refundable.toFixed(2));
    });
</script>
<script>
    
(function($){
"use strict";
$('#methodSelect').on('change', function() {
            if($(this).val() == 'Bank') {
                $('.bank-fields').removeClass('d-none');
                $('select[name=bank_account], input[name=cheque_number]').attr('required', true);
            } else {
                $('.bank-fields').addClass('d-none');
                $('select[name=bank_account], input[name=cheque_number]').attr('required', false);
            }
        });
$('.calc-trigger').on('input', function() {
        let prevReceivable = {{ $prevReceivable }};
        let securityDeposit = {{ $securityDeposit }};
        let otherCharges = parseFloat($('#otherCharges').val()) || 0;
        
        // Net Balance = (Previous Receivable - Security Deposit) + Other Charges
        let netBalance = (prevReceivable - securityDeposit) + otherCharges;
        
        $('#netBalance').text(netBalance.toFixed(2));
        
        // Optionally pre-fill the "Booking Amount" field with this value
        $('input[name="booking_amount"]').val(netBalance.toFixed(2));
    });
})(jQuery);
</script>
<script>
    $('#submitBtn').on('click', function(e) {
        let paidAmountVal = $('#paidAmount').val().trim();

        if (paidAmountVal === '') {
            notify('error', 'Paid amount is required.');
            return false;
        }

        let paidAmount = parseFloat(paidAmountVal);

        if (isNaN(paidAmount) || paidAmount < 0) {
            notify('error', 'Please enter a valid paid amount.');
            return false;
        }

        // Get the Net Total value (correct element — was #netBalance, which doesn't exist in the DOM)
        let netTotalText = $('#netTotal').text().replace(/[^0-9.-]+/g, "");
        let netTotal = parseFloat(netTotalText) || 0;

        // Validation Logic:
        // If netTotal is positive (guest owes us), paidAmount must be >= netTotal
        // If netTotal is negative or zero (nothing owed / refund due), paidAmount can be 0 or more
        if (netTotal > 0 && paidAmount < netTotal) {
            notify('error', 'Paid amount cannot be less than the net total amount.');
            return false; // Stop submission
        }

        $('#checkoutForm').submit(); // Submit form if valid
    });
</script>
@endpush
    @push('style')

        <style>

            .custom-badge {

                top: -15px;

                left: calc(50% - 75px)

            }



            .custom-badge .badge {

                width: 150px;

                height: 30px;

                line-height: 24px;

                font-size: 1rem !important;

                font-weight: 500;

            }



            .table-striped>tbody>tr:nth-of-type(odd)>* {

                --bs-table-accent-bg: rgb(255 255 255 / 37%);

            }



            .custom--table thead th {

                background-color: #d9d9d9;

            }



            .custom--table th,

            .custom--table td {

                border: 1px solid #e8e8e8;

            }



            .custom--table {

                border: 1px solid #e8e8e8;

                border-collapse: collapse;

            }



            .custom--table tbody td:first-child {

                text-align: center;

            }



            .custom--table tbody td,

            .custom--table thead th {

                color: #143bc9 !important;

            }



            @media (min-width: 768px) {

                .custom--table tbody td {

                    padding: 0.5rem 1rem !important;

                }



                .custom--table thead th {

                    padding: 1rem !important;

                }

            }



            .accordion-button:focus {

                box-shadow: none;

            }



            .accordion-button:not(.collapsed) {

                color: #fff;

                background-color: #071251;

                font-weight: bold;

            }



            .list-group-item:nth-of-type(odd) {

                background-color: #f9f9f9f2;

            }



            .accordion-button:not(.collapsed)::after {

                filter: brightness(0) invert(1);

            }



            table thead th:first-child {

                border-radius: 0;

            }



            .accordion-item:first-of-type .accordion-button {

                border-radius: unset;

            }



            .accordion-item:has(table) {

                border: 0;

            }

        </style>

    @endpush
