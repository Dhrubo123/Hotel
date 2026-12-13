@extends('admin.layouts.app')
@section('panel')
<div class="row mb-none-30">
    <!-- Left Column: Room Summary -->
    <div class="col-xl-4 col-lg-5 col-md-12 mb-30">
        <div class="card b-radius--10 overflow-hidden box--shadow1">
            <div class="card-body p-0">
                <div class="p-3 bg--white">
                    <div class="text-center mb-3">
                        <div class="avatar avatar--xl mx-auto mb-3">
                            <i class="las la-door-open text--primary" style="font-size: 80px;"></i>
                        </div>
                        <h4 class="mb-0 text-navy uppercase">{{ $user->flat_name }}</h4>
                        <span class="text--small text-muted">@lang('Unit Details')</span>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted small uppercase fw-bold">@lang('Rent Rate')</span>
                            <span class="fw-bold">{{ number_format($user->rent_rate, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted small uppercase fw-bold">@lang('Status')</span>
                            @if($user->is_occupied)
                                <span class="badge badge-pill bg--warning">@lang('Occupied')</span>
                            @else
                                <span class="badge badge-pill bg--success">@lang('Available')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Contract PDF Preview Card -->
        <div class="card b-radius--10 overflow-hidden box--shadow1 mt-30">
            <div class="card-header bg--dark d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0">@lang('Contract Document')</h5>
                @if($user->document)
                    <a href="{{ asset('uploads/rooms/' . $user->document) }}" target="_blank" class="text-white">
                        <i class="las la-external-link-alt"></i>
                    </a>
                @endif
            </div>
            <div class="card-body p-0">
                @if($user->document)
                    <div class="pdf-container" style="height: 450px;">
                        <embed src="{{ asset('uploads/rooms/' . $user->document) }}#toolbar=0&navpanes=0&scrollbar=0" 
                               type="application/pdf" 
                               width="100%" 
                               height="100%" />
                    </div>
                @else
                    <div class="p-5 text-center">
                        <i class="las la-file-pdf text--muted" style="font-size: 50px;"></i>
                        <p class="text-muted mt-2">@lang('No contract uploaded for this room.')</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Personal & Booking History -->
    <div class="col-xl-8 col-lg-7 col-md-12 mb-30">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--dark">
                <h5 class="text-white mb-0">@lang('Room Activity & Stay History')</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Booking No')</th>
                                <th>@lang('Tenant Name')</th>
                                <th>@lang('Check In')</th>
                                <th>@lang('Check Out')</th>
                                <th>@lang('Total Fare')</th>
                                <th>@lang('Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($user->bookings as $booking)
                                <tr>
                                    <td class="fw-bold">#{{ $booking->booking_number }}</td>
                                    <td>{{ $booking->tenant->tenant_name ?? 'N/A' }}</td>
                                    <td>{{ $booking->check_in }}</td>
                                    <td>{{ $booking->final_check_out ?: $booking->check_out }}</td>
                                    <td class="fw-bold text--success">{{ number_format($booking->total_amount, 2) }}</td>
                                    <td>
                                        @php echo $booking->statusBadge; @endphp
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center text-muted">@lang('No booking history found for this room.')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row mt-30">
    <div class="col-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--dark">
                <h5 class="text-white mb-0">@lang('Monthly Financial Search')</h5>
            </div>
            <div class="card-body">
                <form action="" method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold">@lang('Select Month')</label>
                        <select name="month" class="form-control" required>
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ request()->month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">@lang('Select Year')</label>
                        <select name="year" class="form-control" required>
                            @for($y=date('Y'); $y>=date('Y')-5; $y--)
                                <option value="{{ $y }}" {{ request()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn--primary w-100 h-45">
                            <i class="la la-search"></i> @lang('Generate Report')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($reportData)
<div class="row mt-30">
    <div class="col-xl-6 mb-30">
        <div class="card b-radius--10 box--shadow1 h-100">
            <div class="card-header bg--info">
                <h5 class="text-white mb-0">@lang('Room Cost Breakdown') - {{ $reportData['month_name'] }} {{ $year }}</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small uppercase fw-bold">@lang('Room Rent')</span>
                        <span class="fw-bold text--primary">{{ number_format($user->rent_rate, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small uppercase fw-bold">@lang('Service Rate')</span>
                        <span class="fw-bold">{{ number_format($user->service_rate, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between border-top pt-3">
                        <span class="text-muted small uppercase fw-bold">@lang('Ejari')</span>
                        <span class="text--danger">- {{ number_format($reportData['utility']->ejari ?? 0, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small uppercase fw-bold">@lang('Gas')</span>
                        <span class="text--danger">- {{ number_format($reportData['utility']->gas ?? 0, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small uppercase fw-bold">@lang('Wifi')</span>
                        <span class="text--danger">- {{ number_format($reportData['utility']->wifi ?? 0, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small uppercase fw-bold">@lang('Water')</span>
                        <span class="text--danger">- {{ number_format($reportData['utility']->water ?? 0, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small uppercase fw-bold">@lang('Electricity')</span>
                        <span class="text--danger">- {{ number_format($reportData['utility']->electricity ?? 0, 2) }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-xl-6 mb-30">
        <div class="card b-radius--10 box--shadow1 h-100">
            <div class="card-header bg--dark">
                <h5 class="text-white mb-0">@lang('Financial Summary')</h5>
            </div>
            <div class="card-body">
                <div class="widget-two box--shadow2 b-radius--5 bg--white border p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted uppercase small mb-1">@lang('Actual Income (Received)')</p>
                            <h3 class="text--success">{{ number_format($reportData['income'], 2) }}</h3>
                        </div>
                        <i class="las la-wallet text--success" style="font-size: 40px;"></i>
                    </div>
                </div>

                <div class="widget-two box--shadow2 b-radius--5 bg--white border p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted uppercase small mb-1">@lang('Actual Expenses (Paid Out)')</p>
                            <h3 class="text--danger">{{ number_format($reportData['expenses'], 2) }}</h3>
                        </div>
                        <i class="las la-hand-holding-usd text--danger" style="font-size: 40px;"></i>
                    </div>
                </div>

                <div class="widget-two box--shadow2 b-radius--5 {{ $reportData['profit'] >= 0 ? 'bg--success' : 'bg--danger' }} p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white uppercase small mb-1">@lang('Net Profit / Loss')</p>
                            <h2 class="text-white mb-0">{{ number_format($reportData['profit'], 2) }}</h2>
                        </div>
                        <i class="las la-chart-pie text-white" style="font-size: 50px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
