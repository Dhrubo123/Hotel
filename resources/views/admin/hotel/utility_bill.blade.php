@extends('admin.layouts.app')
@section('panel')
    <div class="card b-radius--10 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">
                        <i class="las la-tachometer-alt"></i> @lang('Utility Bills')
                    </h4>
                    <p class="text-muted mb-0">@lang('Create and manage utility bills')</p>
                </div>
                <a href="{{ url()->previous() }}" class="btn btn-outline--dark btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <h4 class="fw-bold"><i class="las la-stopwatch"></i> @lang('Utility Meter Readings')</h4>
        <p class="text-muted">@lang('Update and monitor gas and electricity usage for all residents.')</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card b-radius--10 shadow-sm">
                <div class="card-body p-5">
                    <div class="row g-4 justify-content-center">
                        
                        <div class="col-md-6">
                            <a href="{{ route('admin.hotel.billing.utility') }}" class="text-decoration-none">
                                <div class="card border b-radius--10 h-100 hover-shadow transition-all" style="border: 1px solid #28c76f33 !important;">
                                    <div class="card-body d-flex align-items-center p-3">
                                        <div class="rounded-3 bg--danger d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="las la-fire text-white fs-2"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0 text--success">@lang('Gas Meter Reading')</h5>
                                            <small class="text-muted">@lang('Log monthly gas consumption')</small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a href="{{ route('admin.hotel.billing.utility') }}" class="text-decoration-none">
                                <div class="card border b-radius--10 h-100 hover-shadow transition-all" style="background-color: #f8f9fa;">
                                    <div class="card-body d-flex align-items-center p-3">
                                        <div class="rounded-3 bg--warning d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="las la-bolt text-white fs-2"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0 text-dark">@lang('Electric Meter Reading')</h5>
                                            <small class="text-muted">@lang("Record resident's electricity usage")</small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .hover-shadow:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endpush