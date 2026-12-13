@extends('admin.layouts.app')

@section('panel')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 1rem;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between" style="background-color: #ced7e7; color: #fff;">
                
                {{-- Greeting Text --}}
                <div>
                    <h4 class="mb-1 fw-bold">Welcome back, <span class="text-warning">{{ Auth::guard('admin')->user()->first_name . ' ' . Auth::guard('admin')->user()->last_name . '!' }}</span></h4>
                    <p class="mb-0">Here’s a quick overview of your property dashboard today.</p>
                </div>

                {{-- Icon or Illustration --}}
                <div class="d-flex align-items-center justify-content-center" style="font-size: 3rem; opacity: 0.3;">
                    <i class="las la-tachometer-alt"></i>
                </div>
                
            </div>
        </div>
    </div>
</div>



{{-- Total Widgets --}}
<div class="mb-3">
    <div class="section-header bg-dashboard">
        <i class="la la-dashboard"></i> Total Dashboard Overview
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <a href="{{ route('admin.hotel.building.all') }}" class="d-block">
        <x-widget 
            color="danger" 
            icon="la la-city transform-rotate-180"
            style="2"
            title="Total Buildings"
            value="{{ \App\Models\Building::count() }}"
            link="{{ route('admin.hotel.building.all') }}" />
            </a>
    </div>


    <div class="col-md-4">
        <a href="{{ route('admin.hotel.room.all') }}" class="d-block">
        <x-widget 
            color="primary" 
            icon="la la-layer-group"
            style="2"
            title="Total Flats/Units"
            value="{{ \App\Models\Room::count() }}"
            link="{{ route('admin.hotel.room.all') }}" />
             </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('admin.hotel.owner.all') }}" class="d-block">
        <x-widget 
            color="info" 
            icon="la la-user"
            style="2"
            title="Total Owners"
            value="{{ \App\Models\Owner::count() }}"
            link="{{ route('admin.hotel.owner.all') }}" /></a>
    </div>

    <div class="col-md-4 mt-3">
         <a href="{{ route('admin.hotel.tenant.all') }}" class="d-block">
        <x-widget 
            color="warning" 
            icon="la la-users"
            style="2"
            title="Total Tenants"
            value="{{ \App\Models\Tenant::count() }}"
            link="{{ route('admin.hotel.tenant.all') }}" /></a>
    </div>

    <div class="col-md-4 mt-3">
        <a href="{{ route('admin.booking.all') }}" class="d-block">
        <x-widget 
            color="success" 
            icon="la la-calendar-check"
            style="2"
            title="Total Bookings"
            value="{{ \App\Models\Booking::count() }}"
            link="{{ route('admin.booking.all') }}" /></a>
    </div>

    <div class="col-md-4 mt-3">
         <a href="{{ route('admin.booking.all') }}" class="d-block">
        <x-widget 
            color="secondary" 
            icon="la la-calendar-alt"
            style="2"
            title="Check In / Check Out"
            value="{{ $widget['checkedIn'] }} / {{ $widget['checkedOut'] }}" 
            link="{{ route('admin.booking.all') }}" /></a>
    </div>
    <div class="col-md-4 mt-3">
         <a href="{{ route('admin.accounts.tenant.payments') }}" class="d-block">
    <x-widget 
        color="danger" 
        icon="la la-bell"
        style="2"
        title="Rent Alerts"
        value="{{ $widget['pendingRentAlerts']}}" 
        link="{{ route('admin.accounts.tenant.payments') }}" /></a>
    </div>

<div class="col-md-4 mt-3">
    <x-widget 
        color="secondary" 
        icon="la la-tools"
        style="2"
        title="Maintenance Requests"
        value="{{ \App\Models\MaintenanceRequest::where('status','pending')->count() }}" 
        link="{{ route('admin.booking.all') }}" />
</div>

<div class="col-md-4 mt-3">
    <a href="{{ route('admin.cheque.index') }}" class="d-block">
        <x-widget 
            color="warning" 
            icon="la la-clock"
            style="2"
            title="Today Cheques"
            value="{{ $widget['todayCheques'] ?? 0 }}" 
        />
    </a>
</div>

<div class="col-md-4 mt-3">
    <a href="{{ route('admin.cheque.index') }}" class="d-block">
        <x-widget 
            color="danger" 
            icon="la la-exclamation-triangle"
            style="2"
            title="Overdue Cheques"
            value="{{ $widget['overdueCheques'] ?? 0 }}" 
        />
    </a>
</div>

<div class="col-md-4 mt-3">
    <a href="{{ route('admin.cheque.index') }}" class="d-block">
        <x-widget 
            color="info" 
            icon="la la-calendar"
            style="2"
            title="Upcoming Cheques"
            value="{{ $widget['upcomingCheques'] ?? 0 }}" 
        />
    </a>
</div>

<div class="col-md-4 mt-3">
    <a href="{{ route('admin.report.tenant.due') }}" class="d-block">
        <x-widget
            color="danger"
            icon="la la-file-invoice-dollar"
            style="2"
            title="Total Tenant Due"
            value="{{ showAmount($widget['tenant_due'] ?? 0) }}"
        />
    </a>
</div>
</div>
<div class="mb-3 mt-4">
    <div class="section-header bg-finance">
        <i class="la la-wallet"></i> Financial Summary
    </div>
</div>
{{-- Financial Summary --}}
<div class="row mb-4">
    <div class="col-md-3">
        <x-widget 
            color="success" 
            icon="la la-wallet" 
            style="2" 
            title="Cash Amount" 
            value="{{ $widget['cash_amount'] ?? 0 }}" />
    </div>
    <div class="col-md-3">
        <x-widget 
            color="success" 
            icon="la la-wallet" 
            style="2" 
            title="Collections Receivable" 
            value="{{ $widget['collections_receivable'] ?? 0 }}" />
    </div>
    <div class="col-md-3">
        <x-widget 
            color="warning" 
            icon="la la-file-invoice-dollar" 
            style="2" 
          title="Collections Payable" 
            value="{{ $widget['collections_payable'] ?? 0 }}" />
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.bank.ledger') }}" class="d-block">
        <x-widget 
            color="primary" 
            icon="la la-money-bill" 
            style="2" 
            title="Bank Amount" 
            value="{{ $widget['bank_amount'] ?? 0 }}" />
        </a>
    </div>
</div>
<div class="mb-3 mt-4">
    <div class="section-header bg-check">
        <i class="la la-exchange"></i> Check In & Check Out
    </div>
</div>
      <div class="row gy-4">
        
        <div class="col-xxl-6 col-sm-6">
            <x-widget 
                color="success" 
                icon="la la-sign-in" 
                link="admin.booking.room" 
                style="2" 
                cover_cursor="1" 
                overlay_icon="0" 
                title="Check In Module" 
                value="Open" />
        </div>

        <div class="col-xxl-6 col-sm-6">
            <x-widget 
                color="danger" 
                icon="la la-sign-out transform-rotate-180" 
                link="admin.booking.todays.checkout" 
                style="2" 
                cover_cursor="1" 
                overlay_icon="0" 
                title="Check Out Module" 
                value="Close" />
        </div>
        
    </div>
    

    <div class="row mb-none-30 mt-30">
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between">
                        <div class="d-flex justify-content-start align-items-center gap-1">
                            <h5 class="card-title mb-0">@lang('Booking Report')</h5> <span class="text--small fw-bold">(@lang('Excluding Tax'))</span>
                        </div>

                        <div id="bookingDatePicker" class="border p-1 cursor-pointer rounded">
                            <i class="la la-calendar"></i>&nbsp;
                            <span></span> <i class="la la-caret-down"></i>
                        </div>
                    </div>
                    <div id="bookingReportArea"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between">
                        <h5 class="card-title">@lang('Payment Report')</h5>

                        <div id="paymentDatePicker" class="border p-1 cursor-pointer rounded">
                            <i class="la la-calendar"></i>&nbsp;
                            <span></span> <i class="la la-caret-down"></i>
                        </div>
                    </div>

                    <div id="paymentReportArea"></div>
                </div>
            </div>
        </div>
    </div>
{{-- 
    <div class="row mb-none-30 mt-30">
        <div class="col-xxl-3 col-sm-6">
            <x-widget bg="primary" icon="las la-users f-size--56" link="admin.users.all" title="Total Registered Guests" value="{{ $widget['total_users'] }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget bg="success" icon="las la-user-check f-size--56" link="admin.users.active" title="Active Registered Guests" value="{{ $widget['verified_users'] }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget bg="danger" icon="lar la-envelope f-size--56" link="admin.users.email.unverified" title="Email Unverified Guests" value="{{ $widget['email_unverified_users'] }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget bg="red" icon="las la-mobile-alt f-size--56" link="admin.users.mobile.unverified" title="Mobile Unverified Guests" value="{{ $widget['mobile_unverified_users'] }}" />
        </div>
    </div>

    <div class="row mb-none-30 mt-5">
        <div class="col-xl-4 col-lg-6 mb-30">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <h5 class="card-title">@lang('Login By Browser') (@lang('Last 30 days'))</h5>
                    <canvas id="userBrowserChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Login By OS') (@lang('Last 30 days'))</h5>
                    <canvas id="userOsChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Login By Country') (@lang('Last 30 days'))</h5>
                    <canvas id="userCountryChart"></canvas>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@push('script-lib')
    <script src="{{ asset('assets/admin/js/vendor/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vendor/chart.js.2.8.0.js') }}"></script>
    <script src="{{ asset('assets/admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/charts.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/daterangepicker.css') }}">
@endpush

@push('script')
    <script>
        "use strict";

        const start = moment().subtract(14, 'days');
        const end = moment();

        const dateRangeOptions = {
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 15 Days': [moment().subtract(14, 'days'), moment()],
                'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'Last 6 Months': [moment().subtract(6, 'months').startOf('month'), moment().endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
            },
            maxDate: moment()
        }

        const changeDatePickerText = (element, startDate, endDate) => {
            $(element).html(startDate.format('MMMM D, YYYY') + ' - ' + endDate.format('MMMM D, YYYY'));
        }

        let bookingReport = barChart(
            document.querySelector("#bookingReportArea"),
            @json(__(gs('cur_sym'))),
            [{
                name: 'Deposited',
                data: []
            }],
            [],
        );

        let paymentReport = lineChart(
            document.querySelector("#paymentReportArea"),
            [{
                    name: "Plus Transactions",
                    data: []
                },
                {
                    name: "Minus Transactions",
                    data: []
                }
            ],
            []
        );


        const bookingReportChart = (startDate, endDate) => {

            const data = {
                start_date: startDate.format('YYYY-MM-DD'),
                end_date: endDate.format('YYYY-MM-DD')
            }

            const url = @json(route('admin.chart.booking'));

            $.get(url, data,
                function(data, status) {
                    if (status == 'success') {
                        bookingReport.updateSeries(data.data);
                        bookingReport.updateOptions({
                            xaxis: {
                                categories: data.created_on,
                            }
                        });
                    }
                }
            );
        }

        const paymentReportChart = (startDate, endDate) => {

            const data = {
                start_date: startDate.format('YYYY-MM-DD'),
                end_date: endDate.format('YYYY-MM-DD')
            }

            const url = @json(route('admin.chart.payment'));


            $.get(url, data,
                function(data, status) {
                    if (status == 'success') {


                        paymentReport.updateSeries(data.data);
                        paymentReport.updateOptions({
                            xaxis: {
                                categories: data.created_on,
                            }
                        });
                    }
                }
            );
        }



        $('#bookingDatePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('#bookingDatePicker span', start, end));
        $('#paymentDatePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('#paymentDatePicker span', start, end));

        changeDatePickerText('#bookingDatePicker span', start, end);
        changeDatePickerText('#paymentDatePicker span', start, end);

        bookingReportChart(start, end);
        paymentReportChart(start, end);

        $('#bookingDatePicker').on('apply.daterangepicker', (event, picker) => bookingReportChart(picker.startDate, picker.endDate));
        $('#paymentDatePicker').on('apply.daterangepicker', (event, picker) => paymentReportChart(picker.startDate, picker.endDate));

        piChart(
            document.getElementById('userBrowserChart'),
            @json(@$chart['user_browser_counter']->keys()),
            @json(@$chart['user_browser_counter']->flatten())
        );

        piChart(
            document.getElementById('userOsChart'),
            @json(@$chart['user_os_counter']->keys()),
            @json(@$chart['user_os_counter']->flatten())
        );

        piChart(
            document.getElementById('userCountryChart'),
            @json(@$chart['user_country_counter']->keys()),
            @json(@$chart['user_country_counter']->flatten())
        );
    </script>
@endpush
@push('style')
    <style>
        .apexcharts-menu {
            min-width: 120px !important;
        }
        .section-header {
    padding: 12px 18px;
    width: 100%;
    border-radius: 10px;
    color: #fff;
    font-weight: 600;
    margin-bottom: 15px;
    display: inline-block;
}

.bg-dashboard {
    background: linear-gradient(45deg, #4e73df, #224abe);
}

.bg-finance {
    background: linear-gradient(45deg, #1cc88a, #13855c);
}

.bg-check {
    background: linear-gradient(45deg, #f6c23e, #dda20a);
}

.bg-report {
    background: linear-gradient(45deg, #36b9cc, #258391);
}
    </style>
@endpush

