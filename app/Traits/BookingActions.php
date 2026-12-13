<?php

namespace App\Traits;

use App\Models\Bank;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

trait BookingActions
{
    public function getRooms($request)
    {
        $checkIn  = Carbon::createFromFormat('d/m/Y', trim($request->checkin_date));
        $checkOut = $request->checkout_date
            ? Carbon::createFromFormat('d/m/Y', trim($request->checkout_date))
            : $checkIn;

        $is_partitioned = filter_var($request->is_partitioned, FILTER_VALIDATE_BOOLEAN);

        $query = Room::active()->with([
            'booked' => fn($q) => $q->active(),
            'roomType:id,name,fare',
            'floor',
            'building',
            'partitions' => function ($q) use ($is_partitioned) {
                if ($is_partitioned) {
                    $q->active()->with(['booked' => fn($sq) => $sq->active()]);
                }
            },
        ]);

        if ($request->room_type) {
            $query->where('room_type_id', $request->room_type);
        }

        if ($request->building_id) {
            $query->where('building_id', $request->building_id);
        }

        if ($request->flat_id) {
            $query->where('floor_id', $request->flat_id);
        }

        if ($request->room_id) {
            $query->where('id', $request->room_id);
        }

        $query->where('is_partitioned', $is_partitioned ? 1 : 0);

        if ($is_partitioned) {
            $query->whereHas('partitions', fn($q) => $q->active());
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term, $is_partitioned) {
                $q->where('flat_name', 'like', "%{$term}%");
                if ($is_partitioned) {
                    $q->orWhereHas('partitions', fn($p) => $p->where('partition_name', 'like', "%{$term}%"));
                }
            });
        }

        $query->orderBy('building_id')->orderBy('floor_id')->orderBy('id');

        // Fetch ALL matching rooms (unpaginated) — pagination now happens after flattening below,
        // since "15 per page" must count displayed listings (rooms OR partitions), not Room rows.
        $allRooms = $query->get();

        // Compute availability for every room (and partition) up front, since we don't yet know
        // which ones will fall on the requested page.
        $allRooms->each(function ($room) use ($checkIn, $checkOut) {
            $isBooked = $room->booked()
                ->whereHas('booking', function ($q) use ($checkIn, $checkOut) {
                    $q->where(function ($query) use ($checkIn, $checkOut) {
                        $query->whereBetween('check_in', [$checkIn, $checkOut])
                            ->orWhereBetween('check_out', [$checkIn, $checkOut])
                            ->orWhere(function ($q2) use ($checkIn, $checkOut) {
                                $q2->where('check_in', '<=', $checkIn)
                                    ->where('check_out', '>=', $checkOut);
                            });
                    });
                })
                ->exists();

            $room->is_available = !$isBooked;

            $firstBooked = $room->booked->first();
            $room->booking_info = $firstBooked ? [
                'tenant'     => optional($firstBooked->booking->tenant)->tenant_name,
                'check_in'   => $firstBooked->booking->check_in,
                'check_out'  => $firstBooked->booking->check_out,
                'booking_no' => $firstBooked->booking->booking_number ?? $firstBooked->booking->id,
            ] : null;
        });

        // Build a flat collection of "listing" items — each item is either a full room
        // OR one of its partitions. This is the unit we actually paginate on.
        $listings = collect();

        foreach ($allRooms as $room) {
            if ($is_partitioned && $room->partitions->count()) {
                foreach ($room->partitions as $partition) {
                    $listings->push([
                        'type'      => 'partition',
                        'room'      => $room,
                        'partition' => $partition,
                        'building_id' => $room->building_id,
                        'floor_id'    => $room->floor_id,
                    ]);
                }
            } else {
                $listings->push([
                    'type'      => 'room',
                    'room'      => $room,
                    'partition' => null,
                    'building_id' => $room->building_id,
                    'floor_id'    => $room->floor_id,
                ]);
            }
        }

        // Manual pagination over the flattened listings — 15 per page, matching what's on screen
        $perPage = 16;
        $page    = LengthAwarePaginator::resolveCurrentPage() ?: 1;

        $pagedListings = $listings->slice(($page - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $pagedListings,
            $listings->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Group the current page's listings by building, then floor — same shape the view expects
        $groupedRooms = $pagedListings->groupBy('building_id')
            ->map(fn($building) => $building->groupBy('floor_id'));

        $rooms = $pagedListings;

        $numberOfRooms = $request->rooms ?? 1;

        return view('admin.partials.rooms', compact(
            'checkIn',
            'checkOut',
            'groupedRooms',
            'rooms',
            'is_partitioned',
            'numberOfRooms',
            'paginator'
        ))->render();
    }
    public function getCalendarRooms($request)
    {
        // 1️⃣ Safe date parsing (IMPORTANT FIX)
        $checkIn  = Carbon::createFromFormat('d/m/Y', trim($request->checkin_date));
        $checkOut = $request->checkout_date
            ? Carbon::createFromFormat('d/m/Y', trim($request->checkout_date))
            : $checkIn;

        // 2️⃣ Calculate days
        $totalDays = $checkOut->diffInDays($checkIn) + 1;

        // 3️⃣ Partition flag
        $is_partitioned = filter_var($request->is_partitioned, FILTER_VALIDATE_BOOLEAN);

        // 4️⃣ Query rooms
        $query = Room::active()->with([
            'booked' => fn($q) => $q->active(),
            'roomType:id,name,fare',
            'floor',
            'building',
            'partitions' => function ($q) use ($is_partitioned) {
                if ($is_partitioned) {
                    $q->active()->with(['booked' => fn($sq) => $sq->active()]);
                }
            }
        ]);

        // 5️⃣ Filters
        if ($request->room_type) {
            $query->where('room_type_id', $request->room_type);
        }

        if ($request->building_id) {
            $query->where('building_id', $request->building_id);
        }

        $query->where('is_partitioned', $is_partitioned ? 1 : 0);

        if ($request->flat_id) {
            $query->where('floor_id', $request->flat_id);
        }

        // 6️⃣ Fetch rooms
        $rooms = $query->get()->map(function ($room) use ($checkIn, $checkOut) {

            // Check if room has ANY booking overlapping selected date range
            $isBooked = $room->booked()
                ->whereHas('booking', function ($q) use ($checkIn, $checkOut) {

                    $q->where(function ($query) use ($checkIn, $checkOut) {
                        $query->whereBetween('check_in', [$checkIn, $checkOut])
                            ->orWhereBetween('check_out', [$checkIn, $checkOut])
                            ->orWhere(function ($q2) use ($checkIn, $checkOut) {
                                $q2->where('check_in', '<=', $checkIn)
                                    ->where('check_out', '>=', $checkOut);
                            });
                    });
                })
                ->exists();

            $room->is_available = !$isBooked;

            // attach booking info if exists
            $firstBooked = $room->booked->first();
            $room->booking_info = $firstBooked ? [
                'tenant' => optional($firstBooked->booking->tenant)->tenant_name,
                'check_in' => $firstBooked->booking->check_in,
                'check_out' => $firstBooked->booking->check_out,
                'booking_no' => $firstBooked->booking->booking_number ?? $firstBooked->booking->id,
            ] : null;

            return $room;
        });

        // 7️⃣ Group
        $groupedRooms = $rooms->groupBy('building_id')
            ->map(fn($building) => $building->groupBy('floor_id'));

        // 8️⃣ REMOVE BAD VARIABLES (fix)
        $numberOfRooms = $request->rooms ?? 1;

        return view('admin.partials.room_calendar', compact(
            'checkIn',
            'checkOut',
            'groupedRooms',
            'rooms',
            'is_partitioned',
            'numberOfRooms'
        ))->render();
    }
}
