<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }
    .day-cell {
        height: 90px;
        border: 1px solid #ddd;
        border-radius: 6px;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        position: relative;
        background: #dc3545; /* Default Red (0% Available) */
        transition: transform 0.2s;
    }
    .day-cell:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .day-number {
        font-weight: bold;
        padding: 4px 8px;
        z-index: 2;
        background: rgba(255,255,255,0.85);
        border-bottom-right-radius: 6px;
        align-self: flex-start;
        color: #333;
    }
    .split-bar {
        position: absolute;
        top: 0; left: 0; bottom: 0;
        background: #28a745; /* Green */
        z-index: 1;
        border-radius: 5px 0 0 5px;
    }
    .day-stats {
        z-index: 2;
        display:flex; 
        flex-direction: column;
        justify-content: center;
        align-items: center;
        flex-grow: 1;
        font-size: 11px; 
        color: white; 
        text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
        font-weight: 600;
    }
</style>

<div class="calendar-grid">
    @foreach($calendarDays as $day)
        <!-- Data attributes attached to the main cell -->
        <div class="day-cell day-click" 
             data-date="{{ $day['date'] }}" 
             data-building="{{ $buildingId }}"
             data-partitioned="{{ $isPartitioned }}"
             data-type="{{ $day['available_count'] > 0 ? 'available' : 'booked' }}">
             
            <!-- The Magic Split Bar (Width is based on the available percentage) -->
            <div class="split-bar" style="width: {{ $day['available_percent'] }}%;"></div>
            
            <div class="day-number">{{ $day['day_number'] }}</div>
            
            <div class="day-stats">
                <span>{{ $day['available_count'] }} Avail</span>
                <span>{{ $day['booked_count'] }} Booked</span>
            </div>

        </div>
    @endforeach
</div>