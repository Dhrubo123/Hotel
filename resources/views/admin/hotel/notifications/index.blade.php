@extends('admin.layouts.app')
@section('panel')
    <div class="card b-radius--10 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-dark fw-bold">
                        <i class="las la-sync text--primary"></i> Notifications
                    </h4>
                    <p class="text-muted mb-0">Manage Notifications</p>
                </div>
                <a href="{{ url()->previous() }}" class="btn btn-outline--dark btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
        </div>
    </div>

    <div class="card b-radius--10 shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0 text--primary"><i class="las la-cog"></i> Manage Notifications</h5>
        </div>
        <div class="card-body">
    <div class="row g-4">
        <div class="col-xl-4 col-md-6">
            <a href="{{ route('admin.hotel.billing.notifications.bill') }}" class="text-decoration-none">
                <div class="card b-radius--10 border p-3 hover-shadow transition">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg--success-light p-3 rounded">
                            <i class="las la-bullhorn text--success fs-2"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">@lang('Bill Notification')</h6>
                            <small class="text-muted">@lang('Send bill batch notification')</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6">
            <a href="{{ route('admin.hotel.billing.notifications.due') }}" class="text-decoration-none">
                <div class="card b-radius--10 border p-3 hover-shadow transition">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg--warning-light p-3 rounded">
                            <i class="las la-envelope-open-text text--warning fs-2"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">@lang('Due Notification')</h6>
                            <small class="text-muted">@lang('View and send due notifications')</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6">
            <a href="{{ route('admin.hotel.billing.notifications.meeting') }}" class="text-decoration-none">
                <div class="card b-radius--10 border p-3 hover-shadow transition">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg--primary-light p-3 rounded">
                            <i class="las la-clock text--primary fs-2"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">@lang('Meeting Reminder')</h6>
                            <small class="text-muted">@lang('Send meeting reminder alerts')</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6">
            <a href="{{ route('admin.hotel.billing.notifications.sms') }}" class="text-decoration-none">
                <div class="card b-radius--10 border p-3 hover-shadow transition">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg--info-light p-3 rounded">
                            <i class="las la-sms text--info fs-2"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">@lang('Custom SMS')</h6>
                            <small class="text-muted">@lang('Send custom SMS notification')</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-4 col-md-6">
            <a href="{{ route('admin.hotel.billing.notifications.whatsapp') }}" class="text-decoration-none">
                <div class="card b-radius--10 border p-3 hover-shadow transition">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg--dark-light p-3 rounded">
                            <i class="lab la-whatsapp text--dark fs-2"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">@lang('WhatsApp Status')</h6>
                            <small class="text-muted">@lang('View delivered message status')</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

@push('style')
<style>
    .transition { transition: all 0.3s ease; }
    .hover-shadow:hover { 
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #7367f0 !important;
    }
    .bg--dark-light { background-color: rgba(52, 58, 64, 0.1); }
</style>
@endpush
    </div>
@endsection

@push('style')
<style>
    .bg--primary-light { background-color: rgba(var(--primary-rgb), 0.1); }
    .bg--success-light { background-color: rgba(var(--success-rgb), 0.1); }
    .bg--info-light { background-color: rgba(var(--info-rgb), 0.1); }
    .hover-shadow:hover { 
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: var(--primary) !important;
    }
    .transition { transition: all 0.3s ease; }
</style>
@endpush