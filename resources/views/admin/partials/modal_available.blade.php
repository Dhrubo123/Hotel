<div class="row">
    @forelse($units as $unit)
        <div class="col-md-4 mb-3">
            <button type="button" class="btn btn-outline-success room-btn available w-100"
                data-unit_type="{{ $isPartitioned ? 'partition' : 'room' }}"
                data-unit_id="{{ $unit->id }}"
                data-room_id="{{ $isPartitioned ? $unit->room_id : $unit->id }}"
                data-building_id="{{ $isPartitioned ? $unit->room->building_id : $unit->building_id }}"
                data-rent="{{ $unit->rent_rate }}"
                data-service="{{ $isPartitioned ? $unit->room->service_rate : $unit->service_rate }}"
                data-search_date="{{ $date }}">
                
                {{-- FIX: Correct PHP concatenation and relationship access --}}
                {{ $isPartitioned ? $unit->room->flat_name . ' - ' . $unit->partition_name : $unit->flat_name }}<br>
                
                <small>Select to Book</small>
            </button>
        </div>
    @empty
        <div class="col-12 text-center text-muted">
            <p>No available units on this date.</p>
        </div>
    @endforelse
</div>