@extends('admin.layouts.app')
@section('panel')
    @php
        $totalFare = $booking->bookedRooms->sum('fare');
        $totalTaxCharge = $booking->bookedRooms->sum('tax_charge');
        $canceledFare = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        $due = $booking->booking_fare -($booking->security_deposit + $booking->service_cost +$booking->admin_charge + $booking->extra_charge + $booking->ejari) - $booking->paid_amount;
    @endphp

    <div class="row gy-4">
        <div class="col-md-3">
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

        <div class="col-md-9">
    <div class="card">
        <div class="card-body">
            <p>@lang('Booking period'): {{ showDateTime($booking->check_in, 'd M, Y') }} &ndash; {{ showDateTime($booking->final_check_out ?: $booking->check_out, 'd M, Y') }}</p>
            <div class="table-responsive">
                <table class="table table--light table-hover">
                    <thead>
                        <tr>
                            <th>@lang('Description')</th>
                            <th>@lang('Check In')</th>
                            <th>@lang('Check Out')</th>
                            <th class="text-center">@lang('Days')</th>
                            <th class="text-end">@lang('Other')</th>
                            <th class="text-end">@lang('Rent')</th>
                            <th class="text-end">@lang('Total')</th>
                            <th class="text-end">@lang('Details')</th>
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
                                {{-- Action column inside the foreach loop --}}
                                    <td>
                                        {{-- New Extension-Specific Invoice Button --}}
                                        @if($key > 0)
                                            <a class="btn btn-sm btn-outline--info" 
                                            href="{{ route('admin.booking.invoice', ['id' => $booking->id, 'extension_id' => $ext->id]) }}" 
                                            target="_blank" title="View Extension Invoice">
                                                View
                                            </a>
                                        @else
                                            {{-- For the original booking (index 0), you might link to the main booking invoice --}}
                                            <a target="_blank" class="btn btn-sm btn-outline--primary" href="{{ route('admin.booking.invoice', $booking->id) }}" target="_blank">
                                                 View
                                            </a>
                                        @endif
                                    </td>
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
          {{-- @if(count($receivedPyaments) > 0)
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

            @endif --}}

                <div class="accordion-item">
                    <h2 class="accordion-header" id="summaryHeading">
                        <button aria-controls="summaryBody" aria-expanded="false" class="accordion-button" data-bs-target="#summaryBody" data-bs-toggle="collapse" type="button">
                            @lang('Payment Summary')
                        </button>
                    </h2>
                    <div aria-labelledby="summaryHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="summaryBody">
                        <div class="accordion-body p-0">
                            <ul class="list-group list-group-flush">

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Total Fare')</span>
                                    <span> +{{ showAmount($booking->booking_fare -($booking->service_cost +$booking->admin_charge + $booking->extra_charge + $booking->ejari ) ) }}</span>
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
                                        <span> -{{ showAmount($booking->securityDeposit()) }}</span>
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
                                    <span class="fw-bold"> = {{ showAmount($booking->booking_fare - $booking->securityDeposit()) }}</span>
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
