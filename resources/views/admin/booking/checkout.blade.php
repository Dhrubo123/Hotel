@extends('admin.layouts.app')
@section('panel')
    @php
        $totalFare = $booking->bookedRooms->sum('fare');
        $totalTaxCharge = $booking->bookedRooms->sum('tax_charge');
        $canceledFare = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        $due = $booking->booking_fare - $booking->paid_amount;
    @endphp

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
                    <div class="custom-badge position-absolute">
                        @php
                            echo $booking->status_badge;
                        @endphp
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <small class="fw-500">@lang('Booking No.')</small> <br>
                                <span>#{{ $booking->booking_number }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Total Days')</small> <br>
                                <span>{{ $booking->bookedRooms->count() }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Total Charge')</small> <br>
                                <span>{{ showAmount($booking->booking_fare) }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Paid Amount')</small> <br>
                                <span>{{ showAmount($booking->paid_amount) }}</span>
                            </div>

                            <div>
                                @if ($due < 0)
                                    <small class="fw-500">@lang('Refundable') </small> <br>
                                    <span class="text--warning">{{ showAmount(abs($due)) }}</span>
                                @else
                                    <small class="fw-500">@lang('Receivable from User')</small><br>
                                    <span class="@if ($due > 0) text--danger @else text--success @endif"> {{ showAmount(abs($due)) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <div>
                                <small class="fw-500">@lang('Booked At')</small> <br>
                                <small> <em class="text-muted">{{ showDateTime($booking->created_at, 'd M, Y h:i A') }}</em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Check-In')</small> <br>
                                <small><em>{{ showDateTime($booking->check_in, 'd M, Y') }}</em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Checkout')</small> <br>
                                <small><em>{{ showDateTime($booking->final_check_out ?: $booking->check_out, 'd M, Y') }}</em></small>
                            </div>

                               
                                <div>
                                    <small class="fw-900"> <i class="la la-user"></i> @lang('Created By')</small><br>
                                    <a class="fw-bold fw-900 d-block text--primary" href="{{ route('admin.staff.index')}}"> {{ $booking->createdBy->first_name ?? 'N/A' }}</a>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-12">
            <div class="accordion d-flex flex-column gap-4">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="bookedRoomsHeading">
                        <button aria-controls="bookedRooms" aria-expanded="true" class="accordion-button" data-bs-target="#bookedRooms" data-bs-toggle="collapse" type="button">
                            @lang('Booked Rooms')
                        </button>
                    </h2>
                    <div aria-labelledby="bookedRoomsHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="bookedRooms">
                        <div class="accordion-body p-0">
                            <div class="table-responsive--sm">
                                <table class="custom--table table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="text-center">@lang('Booked For')</th>
                                            <th>@lang('Building Name')</th>
                                            <th>@lang('Room No./Partition No.')</th>
                                            <th class="text-end">@lang('Price')</th>
                                        </tr>
                                    </thead>

                                   <tbody>
    @php
        // Consolidate the data for the single row
        $firstRoom = $booking->bookedRooms->first();
        $startDate = $booking->bookedRooms->min('booked_for');
        $endDate   = $booking->bookedRooms->max('booked_for');
    @endphp

    {{-- 1. Main Booking Row --}}
    <tr>
        <td class="text-center">
            {{ showDateTime($startDate, 'd M, Y') }} - {{ showDateTime($endDate, 'd M, Y') }}
        </td>
        <td class="text-center">
            {{ $firstRoom->room->building->name ?? '-' }}
        </td>
        <td>
            @if($firstRoom->partition_id)
                🧩 {{ $firstRoom->room->flat_name ?? $firstRoom->room->room_number }} / {{ $firstRoom->partition->partition_name ?? 'Partition' }}
            @else
                🏠 {{ $firstRoom->room->flat_name ?? $firstRoom->room->room_number }}
            @endif
        </td>
        <td class="text-end">
            {{ showAmount($booking->booking_fare -($booking->security_deposit + $booking->service_cost +$booking->admin_charge + $booking->extra_charge + $booking->ejari ) ) }}
        </td>
    </tr>

    {{-- 2. Breakdown of Extra Fees --}}
     @if($booking->service_cost > 0)
    <tr>
        <td colspan="3" class="text-end text-muted">Service Charge</td>
        <td class="text-end text-muted">+ {{ showAmount($booking->service_cost) }}</td>
    </tr>
    @endif
    @if($booking->security_deposit > 0)
    <tr>
        <td colspan="3" class="text-end text-muted">Security Deposit</td>
        <td class="text-end text-muted">+ {{ showAmount($booking->security_deposit) }}</td>
    </tr>
    @endif

    @if($booking->admin_charge > 0)
    <tr>
        <td colspan="3" class="text-end text-muted">Admin Fees</td>
        <td class="text-end text-muted">+ {{ showAmount($booking->admin_charge) }}</td>
    </tr>
    @endif

    @if($booking->extra_charge > 0)
    <tr>
        <td colspan="3" class="text-end text-muted">Extra Fees</td>
        <td class="text-end text-muted">+ {{ showAmount($booking->extra_charge) }}</td>
    </tr>
    @endif

    @if($booking->ejari > 0)
    <tr>
        <td colspan="3" class="text-end text-muted">Ejari</td>
        <td class="text-end text-muted">+ {{ showAmount($booking->ejari) }}</td>
    </tr>
    @endif

    {{-- 3. Deductions --}}
    @if($booking->booking_amount > 0)
    <tr>
        <td colspan="3" class="text-end text-danger">Advance Booking Amount Paid</td>
        <td class="text-end text-danger">- {{ showAmount($booking->booking_amount) }}</td>
    </tr>
    @endif

    @if($booking->refund > 0)
    <tr>
        <td colspan="3" class="text-end text-danger">Refund / Discount</td>
        <td class="text-end text-danger">- {{ showAmount($booking->refund) }}</td>
    </tr>
    @endif

    {{-- 4. Final Grand Total --}}
    <tr class="table-light">
        <td colspan="3" class="text-end">
            <strong class="text-primary">Grand Total Payable</strong>
        </td>
        <td class="text-end">
            <strong class="text-primary">{{ showAmount($booking->booking_fare) }}</strong>
        </td>
    </tr>
</tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="accordion-item">
                    <h2 class="accordion-header" id="premiumServiceHeading">
                        <button aria-controls="premiumService" aria-expanded="false" class="accordion-button" data-bs-target="#premiumService" data-bs-toggle="collapse" type="button">
                            @lang('Premium Services')
                        </button>
                    </h2>
                    <div aria-labelledby="premiumServiceHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="premiumService">
                        <div class="accordion-body p-0">
                            @if ($booking->usedPremiumService->count())
                                <div class="table-responsive--sm">
                                    <table class="custom--table head--base table table-striped">
                                        <thead>
                                            <tr>
                                                <th>@lang('Date')</th>
                                                <th>@lang('Room No.')</th>
                                                <th>@lang('Service')</th>
                                                <th>@lang('Total')</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($booking->usedPremiumService->groupBy('service_date') as $services)
                                                @foreach ($services as $service)
                                                    <tr>
                                                        @if ($loop->first)
                                                            <td class="bg--date text-center" data-label="@lang('Date')" rowspan="{{ count($services) }}">
                                                                {{ showDateTime($service->service_date, 'd M, Y') }}
                                                            </td>
                                                        @endif

                                                        <td data-label="@lang('Room No.')">
                                                            <span class="fw-bold">{{ __($service->room->room_number) }}</span>
                                                        </td>
                                                        <td data-label="@lang('Service')">
                                                            <span class="fw-bold">
                                                                {{ __($service->premiumService->name) }}
                                                            </span>
                                                            <br>
                                                            {{ showAmount($service->unit_price) }} x {{ $service->qty }}
                                                        </td>
                                                        <td data-label="@lang('Total')">
                                                            <span class="fw-bold text-end">
                                                                {{ showAmount($service->total_amount) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach

                                            <tr>
                                                <td class="text-end" colspan="3">
                                                    <span class="fw-bold">@lang('Total')</span>
                                                </td>
                                                <td class="fw-bold text-end">
                                                    {{ showAmount($booking->service_cost) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center">
                                    <h6 class="p-3">@lang('No extra service used')</h6>
                                </div>
                            @endif
                        </div>
                    </div>
                </div> --}}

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
                    @can(['admin.booking.invoice', 'admin.booking.checkout', 'admin.booking.payment'])
                                <div class="d-flex flex-wrap justify-content-center gap-3">
                                    @can('admin.booking.invoice')
                                        <a class="btn btn-lg btn--info flex-grow-1" href="{{ route('admin.booking.invoice', $booking->id) }}" target="_blank"><i class="las la-print"></i>@lang('Print Invoice')</a>
                                    @endcan

                                    @can('admin.booking.payment')
                                        <a class="btn btn-lg btn--primary flex-grow-1" href="{{ route('admin.booking.payment', $booking->id) }}"><i class="la la-money-bill"></i>@lang('Go To Payment')</a>
                                    @endcan

                                    @can('admin.booking.checkout')
                                        <button class="btn btn-lg btn--dark flex-grow-1 confirmationBtn" data-action="{{ route('admin.booking.checkout', $booking->id) }}" data-question="@lang('Are you sure, you want to check out this booking?')"><i class="las la-sign-out-alt"></i>@lang('Check Out')</button>
                                    @endcan
                                </div>
                            @endcan
                             @can('admin.booking.checkout')
        <x-confirmation-modal />
    @endcan
                </div>
            </div>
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
                color: #5b6e88 !important;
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
