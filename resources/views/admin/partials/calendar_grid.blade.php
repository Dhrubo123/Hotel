<style>
    .calendar-grid { 
        display: grid; 
        grid-template-columns: repeat(3, 1fr); /* 4 dates per row as requested */
        gap: 10px; 
    }
    .day-cell {
        height: 90px; 
        border: 1px solid #ddd; 
        border-radius: 6px; 
        display: flex; /* Flexbox allows us to split it side-by-side */
        position: relative; 
        transition: transform 0.2s; 
        overflow: hidden; 
        background: #eee;
    }
    .day-cell:hover { 
        transform: scale(1.05); 
        box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
        z-index: 10; 
    }
    .day-number { 
        position: absolute; 
        top: 0; left: 0; 
        font-weight: bold; 
        padding: 2px 6px; 
        z-index: 5; 
        background: rgba(255,255,255,0.9); 
        border-bottom-right-radius: 6px; 
        color: #333; 
        font-size: 12px; 
        pointer-events: none; /* Let clicks pass through to the color below */
    }

    /* The Clickable Halves */
    /* The Clickable Halves */
    .click-zone { 
        height: 100%; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: center; 
        cursor: pointer; 
        color: white; 
        text-shadow: 1px 1px 2px rgba(0,0,0,0.8); 
        font-size: 12px; 
        font-weight: bold; 
        
        /* FIX: Prevents the 1% from disappearing */
        min-width: 45px; 
        flex-grow: 1;
        overflow: ; /* Keeps text from breaking out of bounds */
        white-space: nowrap; /* Prevents text wrapping awkwardly */
    }
    .click-zone:hover { opacity: 0.9; }
    .zone-green { background: #28a745; border-right: 1px solid rgba(255,255,255,0.2); }
    .zone-red { background: #dc3545; }
    /* Greys out the background of the cell */
.day-disabled {
    background-color: #f4f4f4 !important;
    color: #a0a0a0;
}

/* Removes the pointer/hand cursor and prevents clicks */
.zone-disabled {
    cursor: not-allowed !important;
    opacity: 0.6;
    pointer-events: none; /* This prevents the JS click event from firing */
}

/* Optional: Add a subtle diagonal stripe pattern to past dates */
.day-disabled {
    background-image: linear-gradient(45deg, #ffffff 25%, #f4f4f4 25%, #f4f4f4 50%, #ffffff 50%, #ffffff 75%, #f4f4f4 75%, #f4f4f4 100%);
    background-size: 10px 10px;
}
</style>

<div class="calendar-grid">
   @foreach($calendarDays as $day)
    @php
        // Check if the date is earlier than today
        $isPast = \Carbon\Carbon::parse($day['date'])->startOfDay() < now()->startOfDay();
    @endphp

    <div class="day-cell">
        <div class="day-number">{{ $day['day_number'] }}</div>

        @if($day['available_percent'] > 0)
        <div class="click-zone zone-green day-click"
             style="width: {{ $day['available_percent'] }}%;"
             data-date="{{ $day['date'] }}"
             data-building="{{ $buildingId }}"
             data-partitioned="{{ $isPartitioned }}"
             data-type="available"
             title="{{ $isPast ? 'Past Date' : 'Click to view Available' }}">
            
            @if($day['available_percent'] > 0)
                <span style="color:white">{{ $day['available_count'] }} Available</span>
            @endif
        </div>
        @endif

        @if($day['available_percent'] < 100)
        <div class="click-zone zone-red day-click"
             style="width: {{ 100 - $day['available_percent'] }}%;"
             data-date="{{ $day['date'] }}"
             data-building="{{ $buildingId }}"
             data-partitioned="{{ $isPartitioned }}"
             data-type="booked"
             title="{{ $isPast ? 'Past Date' : 'Click to view Booked' }}">
             
             @if(($day['booked_count']) > 0)
                <span style="color:white">&nbsp;{{ $day['booked_count'] }}<br> Booked</span>
             @endif
        </div>
        @endif
    </div>
@endforeach
</div>