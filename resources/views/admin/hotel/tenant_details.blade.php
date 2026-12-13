@extends('admin.layouts.app')
@section('panel')
<div class="row mb-none-30 justify-content-center">
    <!-- Left Column: Tenant Profile -->
    <div class="col-xl-3 col-lg-5 col-md-5 mb-30">
        <div class="card b-radius--10 overflow-hidden box--shadow1">
            <div class="card-body p-0">
                <div class="p-3 bg--white">
                    <div class="text-center mb-3">
                        <div class="avatar avatar--xl mx-auto mb-3">
                            <!-- Tenant Photo Logic -->
                            @if($user->photo)
                                <img src="{{ asset('uploads/tenants/' . $user->photo) }}" alt="@lang('Tenant Photo')" 
                                     style="width: 180px; height: 170px; object-fit: cover; border-radius: 50%; border: 3px solid #003366;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->tenant_name) }}&background=003366&color=fff&size=128" alt="Default Image">
                            @endif
                        </div>
                        <h4 class="mb-0 text-navy uppercase" style="letter-spacing: 1px;">{{ $user->tenant_name }}</h4>
                        <span class="text--small text-muted">@lang('Member since') {{ $user->created_at->format('M Y') }}</span>
                    </div>

                    <div class="border-top pt-3">
                        <p class="text-muted text-center small mb-3 italic">{{ $user->permanent_address ?? 'Address not recorded' }}</p>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted small uppercase fw-bold">@lang('Booking Status')</span>
                            @if($user->bookings->where('status', 1)->count() > 0)
                                <span class="badge badge-pill bg--success">@lang('Stay Active')</span>
                            @else
                                <span class="badge badge-pill bg--secondary">@lang('No Active Stay')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Financial Summary Widget -->
        <div class="card b-radius--10 overflow-hidden box--shadow1 mt-30">
            <div class="card-body bg--dark p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small uppercase mb-0">@lang('Total Contributed')</p>
                        <h3 class="text-white mb-0">{{ number_format($user->payments->sum('amount'), 2) }}</h3>
                    </div>
                    <i class="las la-wallet text-white-50" style="font-size: 40px;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Personal & Booking History -->
    <div class="col-xl-9 col-lg-7 col-md-7 mb-30">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--dark d-flex justify-content-between align-items-center">
                                <h5 class="text-white mb-0">{{ $user->tenant_name ?? 'Tenant' }} @lang("'s Professional Information")</h5>
                <i class="las la-id-badge text-white-50" style="font-size: 24px;"></i>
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
                        <label class="text-muted small uppercase fw-bold">@lang('Contact Number')</label>
                        <div class="d-flex align-items-center">
                            <i class="las la-phone text--primary me-2"></i>
                            <span class="fw-bold">{{ $user->phone ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="col-sm-4 mb-4">
                        <label class="text-muted small uppercase fw-bold">@lang('Emirates ID / Trade License')</label>
                        <div class="d-flex align-items-center">
                            <i class="las la-passport text--primary me-2"></i>
                            <span class="fw-bold text--secondary">{{ $user->emirates_id ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <hr>

                <h6 class="mt-4 mb-3 text-navy uppercase" style="font-size: 13px;">@lang('Booking & Stay History')</h6>
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Booking No')</th>
                                <th>@lang('Room / Unit')</th>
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
                                    <td>
                                            <span class="d-block">{{ $booking->activeBookedRooms[0]->room->flat_name }}</span>
                                    </td>
                                    <td>{{ $booking->check_in }}</td>
                                    <td>{{ $booking->final_check_out ?: $booking->check_out }}</td>
                                    <td class="fw-bold text--success">{{ number_format($booking->total_amount, 2) }}</td>
                                    <td>
                                        @php echo $booking->statusBadge; @endphp
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center text-muted">@lang('This tenant has no booking history.')</td>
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
