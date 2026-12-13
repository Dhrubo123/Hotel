@extends('admin.layouts.app')

@section('panel')

<div class="container-fluid">

    @forelse($buildings as $building)

        <div class="card mb-4 shadow-sm border-0">

            <!-- Building Header -->
            <div class="card-header building-header text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $building->name }}</h5>
                <small>Total Floors: {{ $building->floors->count() }}</small>
            </div>

            <div class="card-body">

                @forelse($building->floors as $flat)

                    <!-- Floor Title -->
                    <div class="mb-3">
                        <h6 class="text-dark fw-bold border-bottom pb-1">
                            🏢 Floor: {{ $flat->floor_number }}
                        </h6>
                    </div>

                    <div class="row">

                        @forelse($flat->rooms as $room)

                            @php
                                $isBooked = in_array($room->id, $bookedRoomIds);
                                
                            @endphp

                            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3">

                                @if($isBooked)

                                    <!-- BOOKED -->
                                    <div class="room-box bg-danger text-white text-center p-3 rounded">
                                        <strong>{{ $room->room_number  }}</strong>
                                        <br>
                                        <small>Booked</small>
                                    </div>

                                @else

                                    <!-- AVAILABLE -->
                                    <a href="{{ route('admin.hotel.checkin.create', $room->id) }}" class="text-decoration-none">

                                        <div class="room-box bg-success text-white text-center p-3 rounded hover-shadow">
                                            <strong>{{ $room->room_number  }}</strong>
                                            <br>
                                            <small>Available</small>
                                        </div>

                                    </a>

                                @endif

                            </div>

                        @empty

                            <!-- NO UNITS -->
                            <div class="col-12">
                                <div class="alert alert-warning text-center">
                                    No Rooms/Units Found in this Floor
                                </div>
                            </div>

                        @endforelse

                    </div>

                @empty

                    <!-- NO FLOOR -->
                    <div class="alert alert-info text-center">
                        No Floors Added in this Building Yet
                    </div>

                @endforelse

            </div>
        </div>

    @empty

        <!-- NO BUILDINGS -->
        <div class="alert alert-danger text-center">
            No Buildings Found Yet
        </div>

    @endforelse

</div>

@endsection


@push('style')
<style>
    .building-header {
    background-color: rgb(60 205 158);
    color: #fff;
}
    .room-box {
        transition: 0.3s;
        font-size: 14px;
    }

    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
</style>
@endpush