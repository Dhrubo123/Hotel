<div class="table-responsive">
    <table class="table table-bordered">
        <thead style="background-color: #1159a1">
            <tr>
                <th>Unit Name</th>
                <th>Tenant / Guest</th>
                <th>Check-Out Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <!-- FIX: We now loop through $units instead of $bookings -->
            @forelse($units as $unit)
                @php
                    // Find the exact booking that overlaps with the clicked date
                    $activeBookedRelation = $unit->booked->first(function($b) use ($date) {
                        return $b->booking && $b->booking->status == 1 && $b->booking->check_in <= $date && ($b->booking->final_check_out ?: $b->booking->check_out) >= $date;
                    });
                    $booking = $activeBookedRelation ? $activeBookedRelation->booking : null;
                @endphp

                <tr>
                    <td><strong>{{ $isPartitioned ? $unit->partition_name : $unit->flat_name }}</strong></td>
                    
                    <td>
                        {{ optional(optional($booking)->tenant)->tenant_name ?? optional($booking)->guest_name ?? 'N/A' }}
                    </td>
                    
                    <td class="text-danger font-weight-bold">
                        {{ $booking ? \Carbon\Carbon::parse($booking->final_check_out ?: $booking->check_out)->format('d M, Y') : 'N/A' }}
                    </td>
                    
                    <td><span class="badge badge-danger" style="color:rgb(0, 0, 0)">Occupied</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No bookings found for this date.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
