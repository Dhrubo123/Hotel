@php
    // Parse the searched date range from the request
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
    @foreach($rooms->groupBy('building_id') as $buildingRooms)
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-dark text-white">
            <strong>{{ optional($buildingRooms->first()->building)->name }}</strong>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($buildingRooms as $room)

    @php
        // Calculate the difference in days for the contract
        $startDate = \Carbon\Carbon::parse($room->agreement_start_date);
        $endDate = \Carbon\Carbon::parse($room->agreement_end_date);
        $contractDays = $startDate->diffInDays($endDate);
        
        // Prevent division by zero just in case dates are identical or missing
        $contractDays = $contractDays > 0 ? $contractDays : 1; 

        // Calculate Daily Rates for the Full Room
        $dailyRoomRent = $room->rent_rate / $contractDays;
        $dailyRoomService = $room->service_rate / $contractDays;
    @endphp

    {{-- PARTITION LOGIC --}}
    @if($is_partitioned && $room->partitions->count())
        @foreach($room->partitions as $partition)
            @php
                $lastBooking = $partition->booked->last();
                $isOccupied = false;

                // Check if searched dates overlap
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
        @endforeach

    {{-- FULL ROOM LOGIC --}}
    @else
        @php
            $lastBooking = $room->booked->last();
            $isOccupied = false;

            // Check if searched dates overlap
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

    // Initialize Popovers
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

    // Handle Selection Click
    $(document).off('click', '.room-btn.available');
    $(document).on('click', '.room-btn.available', function(){

        $('.room-btn').removeClass('selected');
        $(this).addClass('selected');

        let type = $(this).data('unit_type');
        let id   = $(this).data('unit_id');
       let name = $(this).data('name');

    // Set the text of the target element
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

        // Trigger change to recalculate totals
        $('#rent_rate').trigger('change');
        
        // Ensure the global function is called if it exists
        if(typeof window.calculateTotals === 'function') {
            window.calculateTotals();
        }
    });

})(jQuery);
</script>