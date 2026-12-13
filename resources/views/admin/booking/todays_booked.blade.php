@extends('admin.layouts.app')

@section('panel')

@php
    $availableOnly = request()->type == 'not_booked';
@endphp
@if (!$availableOnly)
        <div class="row gy-4">
            @forelse($rooms as $room)
                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <div class="widget-two__icon b-radius--5 bg--dark">
                            {{ $room->room->room_number }}
                        </div>
                        <div class="widget-two__content d-flex align-items-center justify-content-between flex-wrap">
                            @if ($room->booking->tenant_id)
                                <h3>
                                    @can('admin.hotel.tenant.detail')
                                        <a class="f-size--18 text-center text--dark" href="{{ route('admin.users.detail', $room->booking->tenant_id) }}">
                                            {{ __($room->booking->tenant->tenant_name) }}
                                        </a>
                                    @else
                                        <span class="f-size--18 text-center text--dark">{{ __($room->booking->tenant->tenant_name) }}</span>
                                    @endcan
                                </h3>
                            @else
                                <h3 class="f-size--18 text--dark">{{ @$room->booking->tenant->tenant_name }}</h3>
                            @endif
                            <div class="d-flex flex-column fw-bold w-100">
                                <p class="text--muted text--small">@lang('Booking No.'):
                                    @can('admin.booking.all')
                                        <a class="text--small fw-bold" href="{{ route('admin.booking.details', $room->booking->id) }}">{{ $room->booking->booking_number }}</a>
                                    @else
                                        <span class="fw-bold">{{ $room->booking->booking_number }}</span>
                                    @endcan
                                </p>

                                {{-- <p class="text--muted text--small">@lang('Room Type'): {{ __($room->room->roomType->name) }}
                                </p> --}}
                            </div>

                            
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="text--muted">@lang('No Room Booked Yet')</h4>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    @endif

<div class="container-fluid">

    {{-- ================= BOOKED ROOMS ================= --}}
    @if(!$availableOnly)
        <h5 class="mb-3">🏢 Available Rooms</h5>

        <div class="row gy-4">

            @foreach($emptyRooms as $room)

                <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6">

                    <div class="card shadow-sm text-center">

                        <div class="card-header bg-primary text-white">
                            🏢 {{ $room->building->name ?? '-' }}
                        </div>

                        <div class="card-body">

                            <h6 class="fw-bold">
                                🏠 {{ $room->display_name }}
                            </h6>

                            <div class="text-success fw-bold">
                                {{ number_format($room->rent_rate ?? 0, 2) }}
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @endif



    {{-- ================= AVAILABLE PARTITIONS ================= --}}
    @if($emptyPartitions->count())

        <h5 class="mb-3 mt-4">🧩 Available Partitions</h5>

<div class="row gy-4">

@foreach($emptyPartitions as $partition)

    <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6">

        <div class="card shadow-sm text-center">

            <div class="card-header bg-dark text-white">
                🏢 {{ $partition->room->building->name ?? '-' }}
            </div>

            <div class="card-body">

                <small class="text-muted d-block">
                    🏠 {{ $partition->room->display_name ?? '-' }}
                </small>

                <h6 class="fw-bold">
                    {{ $partition->partition_name }}
                </h6>

                <div class="text-success fw-bold">
                    {{ number_format($partition->rent_rate, 2) }}
                </div>

            </div>

        </div>

    </div>

@endforeach

</div>

    @endif


    {{-- ================= EMPTY STATE ================= --}}
    @if($availableOnly && blank($emptyRooms))

        <div class="text-center py-5 text-muted">
            <i class="las la-home la-3x"></i>
            <h5>No room available to book</h5>
        </div>

    @endif

</div>

@endsection