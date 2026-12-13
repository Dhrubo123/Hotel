<div class="mb-3">
    <input type="text" id="roomGlobalSearch" class="form-control"
           placeholder="Search room number / partition name...">
</div>
@php
    $searchStart = null;
    $searchEnd = null;
    if (request()->date) {
        $dates = explode(' - ', request()->date);
        if (count($dates) == 2) {
            try {
                $searchStart = \Carbon\Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                $searchEnd = \Carbon\Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
            } catch (\Exception $e) {
                // Failsafe
            }
        }
    }
@endphp

<div class="booking-container">
    {{-- $groupedRooms now groups flattened LISTINGS (rooms or partitions), not raw Room models --}}
    @foreach($groupedRooms as $buildingId => $floors)
        @php
            $buildingListings = $floors->flatten(1);
            $firstRoom = $buildingListings->first()['room'];
        @endphp
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-dark text-white">
            <strong>{{ optional($firstRoom->building)->name }}</strong>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($buildingListings as $listing)
                    @php
                        $room = $listing['room'];
                        $partition = $listing['partition'];

                        $startDate = \Carbon\Carbon::parse($room->agreement_start_date);
                        $endDate = \Carbon\Carbon::parse($room->agreement_end_date);
                        $contractDays = $startDate->diffInDays($endDate);
                        $contractDays = $contractDays > 0 ? $contractDays : 1;

                        $dailyRoomRent = $room->rent_rate / $contractDays;
                        $dailyRoomService = $room->service_rate / $contractDays;
                    @endphp

                    @if($listing['type'] === 'partition')
                        @php
                            $lastBooking = $partition->booked->last();
                            $isOccupied = false;

                            if ($searchStart && $searchEnd) {
                                $isOccupied = $partition->booked->contains(function($b) use ($searchStart, $searchEnd) {
                                    if (!empty($b->booked_for)) {
                                        $bDate = \Carbon\Carbon::parse($b->booked_for)->startOfDay();
                                        return $bDate->between($searchStart, $searchEnd);
                                    }
                                    return false;
                                });
                            } elseif ($lastBooking && !empty($lastBooking->booked_for)) {
                                $isOccupied = \Carbon\Carbon::parse($lastBooking->booked_for)->startOfDay()->gte(now()->startOfDay());
                            }

                            $availableDate = $lastBooking && !empty($lastBooking->booked_for)
                                ? \Carbon\Carbon::parse($lastBooking->booked_for)->addDay()->format('d M Y')
                                : 'Immediately';
                        @endphp

                        <div class="col-md-6 mb-3">
                            <button type="button"
                                class="btn room-btn w-100 {{ $isOccupied ? 'btn-danger' : 'btn-outline-success available' }}"
                                data-unit_type="partition"
                                data-unit_id="{{ $partition->id }}"
                                data-room_id="{{ $room->id }}"
                                data-building_id="{{ $room->building_id }}"
                                data-rent="{{ $partition->rent_rate }}"
                                data-service="{{ $room->service_rate }}"
                                data-name="{{ $partition->partition_name }}"
                                data-available_date="{{ $availableDate }}"
                                data-status="{{ $isOccupied ? 'Occupied' : 'Available' }}">
                                {{ $room->flat_name }}<br>
                                {{ $partition->partition_name }}<br>
                                <small>{{ $isOccupied ? 'Occupied' : 'Available' }}</small>
                            </button>
                        </div>
                    @else
                        @php
                            $lastBooking = $room->booked->last();
                            $isOccupied = false;

                            if ($searchStart && $searchEnd) {
                                $isOccupied = $room->booked->contains(function($b) use ($searchStart, $searchEnd) {
                                    if (!empty($b->booked_for)) {
                                        $bDate = \Carbon\Carbon::parse($b->booked_for)->startOfDay();
                                        return $bDate->between($searchStart, $searchEnd);
                                    }
                                    return false;
                                });
                            } elseif ($lastBooking && !empty($lastBooking->booked_for)) {
                                $isOccupied = \Carbon\Carbon::parse($lastBooking->booked_for)->startOfDay()->gte(now()->startOfDay());
                            }

                            $availableDate = $lastBooking && !empty($lastBooking->booked_for)
                                ? \Carbon\Carbon::parse($lastBooking->booked_for)->addDay()->format('d M Y')
                                : 'Immediately';
                        @endphp

                        <div class="col-md-6 mb-3">
                            <button type="button"
                                class="btn room-btn w-100 {{ $isOccupied ? 'btn-danger' : 'btn-outline-success available' }}"
                                data-unit_type="room"
                                data-unit_id="{{ $room->id }}"
                                data-building_id="{{ $room->building_id }}"
                                data-rent="{{ round($dailyRoomRent, 2) }}"
                                data-service="{{ round($dailyRoomService, 2) }}"
                                data-name="{{ $room->flat_name }}"
                                data-available_date="{{ $availableDate }}"
                                data-status="{{ $isOccupied ? 'Occupied' : 'Available' }}">
                                {{ $room->flat_name }}<br>
                                <small>{{ $isOccupied ? 'Occupied' : 'Available' }}</small>
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    @endforeach
    @if($paginator->hasPages())
    <div class="card-footer py-4">
        {{ $paginator->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>



<style>
.room-btn{
    height:90px;
    font-weight:700;
}
.room-btn.selected{
    background:#28a745!important;
    color:#fff!important;
}
</style>

<script>
(function($){
    "use strict";

    $('.room-btn').popover({
        trigger: 'focus',
        placement: 'top',
        html: true,
        title: function() {
            return '<strong>' + $(this).data('name') + ' Details</strong>';
        },
        content: function() {
            let rent = $(this).data('rent') || 0;
            let service = $(this).data('service') || 0;
            let status = $(this).data('status');
            let available = $(this).data('available_date');
            let statusColor = status === 'Occupied' ? 'text-danger' : 'text-success';

            return `
                <div style="min-width: 150px;">
                    <strong>Status:</strong> <span class="${statusColor}">${status}</span><br>
                    <strong>Rent Rate:</strong> $${rent}<br>
                    <strong>Service Rate:</strong> $${service}<br>
                    <hr class="my-1">
                    <strong>Available From:</strong> ${available}
                </div>
            `;
        }
    });

    $(document).off('click', '.room-btn.available');
    $(document).on('click', '.room-btn.available', function(){
        $('.room-btn').removeClass('selected');
        $(this).addClass('selected');

        let type = $(this).data('unit_type');
        let id   = $(this).data('unit_id');
        let name = $(this).data('name');

        $('#room_name').text(name);
        $('#rent_rate').val($(this).data('rent'));
        $('#service_rate').val($(this).data('service'));
        $('#building_id_hidden').val($(this).data('building_id'));

        if(type === 'partition'){
            $('#room_id').val($(this).data('room_id'));
            $('#partition_id').val(id);
        } else {
            $('#room_id').val(id);
            $('#partition_id').val('');
        }

        $('#rent_rate').trigger('change');

        if(typeof window.calculateTotals === 'function') {
            window.calculateTotals();
        }
    });

    $(document).off('click', '.bookingInfo .pagination a');
    $(document).on('click', '.bookingInfo .pagination a', function(e){
        e.preventDefault();
        let href = $(this).attr('href');
        if (!href || href === '#') return;

        let page = new URL(href).searchParams.get('page') || 1;
        let form = $('.formRoomSearch');

        $.ajax({
            url: form.attr('action'),
            type: "GET",
            data: form.serialize() + '&page=' + page,
            success: function (res) {
                if (res.html) {
                    $('.bookingInfo').html(res.html);
                }
            },
            error: function (xhr) {
                alert("Room loading failed.");
                console.log(xhr.responseText);
            }
        });
    });

})(jQuery);
</script>