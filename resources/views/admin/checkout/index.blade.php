@extends('admin.layouts.app')

@section('panel')

<div class="container">


    @forelse($bookings as $booking)

        <div class="card mb-2">
            <div class="card-body d-flex justify-content-between">

                <div>
                    <strong>
                        {{ optional($booking->bookedRooms->first()->rooms)->room_number ?? 'N/A' }}
                    </strong><br>

                    {{ optional($booking->tenant)->tenant_name ?? 'N/A' }}
                </div>

                <form method="POST" action="{{ route('admin.hotel.checkout.store', $booking->id) }}">
                    @csrf

                    <button class="btn btn-danger">
                        Check Out
                    </button>
                </form>

            </div>
        </div>

    @empty

        <div class="alert alert-warning text-center mt-4">
            🚫 No active bookings available for checkout
        </div>

    @endforelse

</div>

@endsection