@extends('admin.layouts.app')
@section('panel')
<div class="row mb-none-30 justify-content-center">
    <!-- Left Column: Owner Profile -->
    <div class="col-xl-3 col-lg-5 col-md-5 mb-30">
        <div class="card b-radius--10 overflow-hidden box--shadow1">
            <div class="card-body p-0">
                <div class="p-3 bg--white">
                    <div class="text-center mb-3">
                        <div class="avatar avatar--xl mx-auto mb-3">
                            <!-- Owner Photo Logic -->
                            @if($user->photo)
                                <img src="{{ asset('uploads/owners/' . $user->photo) }}" alt="@lang('Owner Photo')" 
                                     style="width: 180px; height: 170px; object-fit: cover; border-radius: 50%; border: 3px solid #003366;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->owner_name) }}&background=003366&color=fff&size=128" alt="Default Image">
                            @endif
                        </div>
                        <h4 class="mb-0 text-navy uppercase" style="letter-spacing: 1px;">{{ $user->owner_name }}</h4>
                        <span class="text--small text-muted">@lang('Landlord since') {{ $user->created_at->format('M Y') }}</span>
                    </div>

                    <div class="border-top pt-3">
                        <p class="text-muted text-center small mb-3 italic">{{ $user->address ?? 'Address not recorded' }}</p>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted small uppercase fw-bold">@lang('Account Status')</span>
                            @if($user->status)
                                <span class="badge badge-pill bg--success">@lang('Active Landlord')</span>
                            @else
                                <span class="badge badge-pill bg--danger">@lang('Disabled')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Portfolio Statistics Widget -->
        <div class="card b-radius--10 overflow-hidden box--shadow1 mt-30">
            <div class="card-body bg--dark p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small uppercase mb-0">@lang('Portfolio Value')</p>
                        <h3 class="text-white mb-0">{{ number_format($user->rooms->sum('rent_rate'), 2) }}</h3>
                        <small class="text-white-50">@lang('Monthly Potential')</small>
                    </div>
                    <i class="las la-chart-pie text-white-50" style="font-size: 40px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Personal & Portfolio Details -->
    <div class="col-xl-9 col-lg-7 col-md-7 mb-30">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--dark d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0">{{ $user->owner_name ?? 'Owner' }} @lang("'s Professional Information")</h5>
                <i class="las la-user-tie text-white-50" style="font-size: 24px;"></i>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-4 mb-4">
                        <label class="text-muted small uppercase fw-bold">@lang('Email Address')</label>
                        <div class="d-flex align-items-center">
                            <i class="las la-envelope text--primary me-2"></i>
                            <span class="fw-bold">{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="col-sm-4 mb-4">
                        <label class="text-muted small uppercase fw-bold">@lang('Primary Phone')</label>
                        <div class="d-flex align-items-center">
                            <i class="las la-phone text--primary me-2"></i>
                            <span class="fw-bold">{{ $user->phone ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="col-sm-4 mb-4">
                        <label class="text-muted small uppercase fw-bold">@lang('Emirates ID')</label>
                        <div class="d-flex align-items-center">
                            <i class="las la-id-card text--primary me-2"></i>
                            <span class="fw-bold text--secondary">{{ $user->emirates_id ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <hr>

                <h6 class="mt-4 mb-3 text-navy uppercase" style="font-size: 13px;">@lang('Owned Property Portfolio')</h6>
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Unit / Flat')</th>
                                <th>@lang('Building')</th>
                                <th>@lang('Assigned Agent')</th>
                                <th>@lang('Monthly Rent')</th>
                                <th>@lang('Current Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($user->rooms as $room)
                                <tr>
                                    <td class="fw-bold text--primary">{{ $room->flat_name }}</td>
                                    <td>{{ $room->building->name ?? 'N/A' }}</td>
                                    <td>{{ $room->agent->agent_name ?? 'Direct' }}</td>
                                    <td class="fw-bold">{{ number_format($room->rent_rate, 2) }}</td>
                                    <td>
                                        @if($room->is_occupied)
                                            <span class="badge badge-pill bg--warning">@lang('Occupied')</span>
                                        @else
                                            <span class="badge badge-pill bg--success">@lang('Available')</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center text-muted">@lang('This landlord has no units registered in the system.')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection