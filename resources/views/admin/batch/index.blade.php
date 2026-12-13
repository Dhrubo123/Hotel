@extends('admin.layouts.app')
@section('panel')
    <div class="card b-radius--10 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-dark fw-bold">
                        <i class="las la-sync text--primary"></i> @lang('Batch Process')
                    </h4>
                    <p class="text-muted mb-0">@lang('Batch process your bill generation in bulk')</p>
                </div>
                <a href="{{ url()->previous() }}" class="btn btn-outline--dark btn-sm">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
        </div>
    </div>

    <div class="card b-radius--10 shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0 text--primary"><i class="las la-cog"></i> @lang('Select Batch Operation')</h5>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('admin.hotel.billing.batch') }}" class="text-decoration-none">
                        <div class="card b-radius--10 border p-3 hover-shadow transition">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg--primary-light p-3 rounded">
                                    <i class="las la-file-invoice text--primary fs-2"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-dark">@lang('Utility Bill')</h6>
                                    <small class="text-muted">@lang('Utility bill batch process')</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-4 col-md-6">
                    <a href="#" class="text-decoration-none">
                        <div class="card b-radius--10 border p-3 hover-shadow transition">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg--success-light p-3 rounded">
                                    <i class="las la-money-bill-wave text--success fs-2"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-dark">@lang('Other Income')</h6>
                                    <small class="text-muted">@lang('Other income batch process')</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-4 col-md-6">
                    <a href="#" class="text-decoration-none">
                        <div class="card b-radius--10 border p-3 hover-shadow transition">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg--info-light p-3 rounded">
                                    <i class="las la-hand-holding-usd text--info fs-2"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-dark">@lang('Receive Batch')</h6>
                                    <small class="text-muted">@lang('Receive Batch batch process')</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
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