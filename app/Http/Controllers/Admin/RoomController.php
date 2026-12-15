<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Agent;
use App\Models\Building;
use App\Models\Owner;
use App\Models\Room;
use App\Models\RoomCost;
use App\Models\RoomType;
use App\Models\UnitBooking;
use App\Models\UnitOwnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Rooms';
        // $roomTypes = RoomType::get();
        $rooms = Room::with(['building', 'owner', 'costs', 'bookings'])
            ->where('is_partitioned', 0)
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        $owners = Owner::all();
        $agents = Agent::all();
        $buildings = Building::get();
        // dd($rooms);
        return view('admin.hotel.rooms', compact('pageTitle', 'agents', 'rooms', 'buildings', 'owners'));
    }

    public function status($id)
    {
        $room = Room::findOrFail($id);
        $room->status = $room->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $room->save();

        $notify[] = ['success', 'Status updated successfully'];
        return back()->withNotify($notify);
    }

    public function addRoom(Request $request, $id = 0)
    {
        $date = explode(' - ', $request->date);

        $request->merge([
            'checkin_date'  => isset($date[0])
                ? Carbon::createFromFormat('d M Y', trim($date[0]))->format('Y-m-d')
                : null,
            'checkout_date' => isset($date[1])
                ? Carbon::createFromFormat('d M Y', trim($date[1]))->format('Y-m-d')
                : null,
        ]);
        $validator = Validator::make($request->all(), [
            'building_id'   => 'required|exists:buildings,id',
            'agent_id'      => 'nullable',
            'date'          => 'required|string',
            'owner_id'      => 'required|exists:owners,id',
            'flat_name'     => 'required|string|max:50',
            'dewa_premises_number' => 'nullable|string|max:100',
            'checkin_date'  => 'required|date',
            'checkout_date' => 'required|date|after:checkin_date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isPartitioned = $request->has('is_partitioned') ? 1 : 0;
        $date = explode('-', $request->date);




        preg_match('/\d+/', $request->flat_name, $matches);
        $floor = isset($matches[0]) ? ((int)$matches[0] - 1) : null;

        // Use a transaction to ensure data integrity
        return DB::transaction(function () use ($request, $id, $floor, $isPartitioned) {

            if ($id) {
                $room = Room::findOrFail($id);
                $message = 'Room updated successfully';
            } else {
                $room = new Room;
                $existsRoom = Room::where('flat_name', $request->flat_name)
                    ->where('building_id', $request->building_id)
                    ->exists();
                if ($existsRoom) {
                    $notify[] = ['error', "The requested Flat/Unit Already Exists under this Building"];
                    return back()->withNotify($notify);
                }
                $message = 'Room added successfully';
            }

            // Room Property Assignment
            $room->building_id  = $request->building_id;
            $room->agent_id     = $request->agent_id;
            $room->flat_name    = $request->flat_name;
            if ($request->has('dewa_premises_number')) {
                $room->dewa_premises_number = $request->input('dewa_premises_number');
            }
            $room->total_area   = $request->total_area;
            $room->rent_rate    = $request->rent_rate;
            $room->commission = $request->commission;
            // $room->meter_name   = $request->meter_name;
            // $room->general_meter = $request->general_meter;
            // $room->main_meter   = $request->main_meter;
            $room->floor_id     = $floor;
            $room->owner_id     = $request->owner_id;
            // Date formatting for DB (Y-m-d)
            $start = $request->checkin_date;
            $end   = $request->checkout_date;

            $room->agreement_start_date = $start;
            $room->agreement_end_date   = $end;
            $room->is_partitioned       = $isPartitioned;

            // Helper for multiple image uploads
            $path = public_path('uploads/rooms');
            $Fields = ['document'];
            foreach ($Fields as $field) {
                if ($request->hasFile($field)) {
                    // Delete old file if updating
                    if ($id && $room->$field && file_exists($path . '/' . $room->$field)) {
                        unlink($path . '/' . $room->$field);
                    }
                    $img = $request->file($field);
                    $name = time() . '_' . $field . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
                    $img->move($path, $name);
                    $room->$field = $name;
                }
            }
            $room->save();

            // --- UNIT BOOKING (Update or Create) ---
            $unitBooking = UnitBooking::where('room_id', $room->id)->where('building_id', $request->building_id)->first() ?? new UnitBooking();

            $unitBooking->room_id         = $room->id;
            $unitBooking->building_id  = $request->building_id;
            $unitBooking->owner_id        = $request->owner_id;
            $unitBooking->total_amount    = $request->rent_rate;
            $unitBooking->booking_date    = $start;
            $unitBooking->end_date        = $end;

            // Generate a contract number only if it doesn't exist yet
            if (!$unitBooking->contract_number) {
                $unitBooking->contract_number = 'CON-' . strtoupper(Str::random(8));
            }
            $unitBooking->status = 1;
            $unitBooking->save();

            // --- UNIT OWNERSHIP (Update or Create) ---
            $ownership = UnitOwnership::where('building_id', $request->building_id)->where('room_id', $room->id)->first() ?? new UnitOwnership();

            $ownership->owner_id       = $request->owner_id;
            $ownership->room_id        = $room->id;
            $ownership->purchase_date  = $start;
            $ownership->purchase_price = $request->rent_rate;
            $ownership->status         = 1;
            $ownership->save();
            $lanlord_details = Owner::where('id', $request->owner_id)->first();
            $total = $request->service_rate + $request->rent_rate;


            ///////////////////////////////////////////////////////////////////////////
            //         Account Transactions for Commision                            //
            ///////////////////////////////////////////////////////////////////////////
            if ($request->commission > 0 && $request->agent_id) {
                $commissionAcc = AccountTransaction::where('booking_id', $unitBooking->id)
                    ->where('agent_id', $request->agent_id)
                    ->where('head_type', 'AG')
                    ->first() ?? new AccountTransaction();

                $commissionAcc->booking_id       = $unitBooking->id;
                $commissionAcc->agent_id         = $request->agent_id;
                $commissionAcc->room_id          = $room->id;
                $commissionAcc->account_id       = null;
                $commissionAcc->transaction_date = date('Y-m-d');
                $commissionAcc->created_by       = auth()->guard('admin')->id();
                $commissionAcc->debit            = 0;
                $commissionAcc->credit           = $request->commission;
                $commissionAcc->head_type        = 'AG';
                $commissionAcc->note             = "Commission '$request->commission' Payable for Contract {$unitBooking->contract_number}";
                $commissionAcc->status           = 0;
                $commissionAcc->save();
                ############################################################################################################
                $commissionExpense = AccountTransaction::where('booking_id', $unitBooking->id)
                    ->whereNull('agent_id')
                    ->whereNull('tenant_id')
                    ->whereNull('landlord_id')
                    ->where('head_type', 'E')
                    ->first() ?? new AccountTransaction();

                $commissionExpense->booking_id       = $unitBooking->id;
                $commissionExpense->room_id          = $room->id;

                $commissionExpense->agent_id         = null;
                $commissionExpense->tenant_id        = null;
                $commissionExpense->landlord_id      = null;

                $commissionExpense->account_id       = null;

                $commissionExpense->transaction_date = date('Y-m-d');
                $commissionExpense->created_by       = auth()->guard('admin')->id();

                $commissionExpense->debit            = $request->commission;
                $commissionExpense->credit           = 0;

                $commissionExpense->head_type        = 'E';
                $commissionExpense->note             = "Agent Commission Expense '$request->commission' for Contract {$unitBooking->contract_number}";
                $commissionExpense->status           = 0;

                $commissionExpense->save();
            }


            ///////////////////////////////////////////////////////////////////////////
            //         Account Transactions for Landlord                             //
            ///////////////////////////////////////////////////////////////////////////
            $landlordAcc = AccountTransaction::where('booking_id', $unitBooking->id)
                ->where('landlord_id', $request->landlord_id)
                ->where('head_type', 'L')
                ->first() ?? new AccountTransaction();

            $landlordAcc->booking_id       = $unitBooking->id;
            $landlordAcc->landlord_id      = $request->owner_id;
            $landlordAcc->room_id          = $room->id;

            $landlordAcc->account_id       = null;

            $landlordAcc->transaction_date = date('Y-m-d');
            $landlordAcc->created_by       = auth()->guard('admin')->id();

            $landlordAcc->debit            = 0;
            $landlordAcc->credit           = $request->rent_rate;

            $landlordAcc->head_type        = 'L';
            $landlordAcc->note             = "Landlord Payable '.$request->rent_rate.' for Flat {$room->room_number}";
            $landlordAcc->status           = 0;

            $landlordAcc->save();
            $landlordExpense = AccountTransaction::where('booking_id', $unitBooking->id)
                ->whereNull('agent_id')
                ->whereNull('tenant_id')
                ->whereNull('landlord_id')
                ->where('head_type', 'LC')
                ->first() ?? new AccountTransaction();

            $landlordExpense->booking_id       = $unitBooking->id;

            $landlordExpense->room_id          = $room->id;

            $landlordExpense->transaction_date = date('Y-m-d');
            $landlordExpense->created_by       = auth()->guard('admin')->id();

            $landlordExpense->debit            = $request->rent_rate;
            $landlordExpense->credit           = 0;

            $landlordExpense->head_type        = 'LC';
            $landlordExpense->note             = "Landlord Acquisition Cost " . $request->rent_rate;

            $landlordExpense->status           = 0;

            $landlordExpense->save();
            $notify[] = ['success', $message];
            return back()->withNotify($notify);
        });
    }
    // For Tenants
    // public function roomDetails(Request $request, $id)
    // {
    //     $pageTitle = "Room Details";
    //     $user = Room::with(['bookings', 'payments'])->findOrFail($id);
    //     // Filter Logic
    //     $month = $request->month;
    //     $year = $request->year;
    //     $reportData = null;

    //     if ($month && $year) {
    //         // Fetch costs from your new utility table for this specific room/month/year
    //         // Assuming your table is named 'room_costs' or similar
    //         $costs = RoomCost::where('room_id', $id)
    //             ->where('month', $month)
    //             ->where('year', $year)
    //             ->first();

    //         // Calculate Income: Sum of bookings or payments for this month/year
    //         $income = $user->bookings()
    //             ->whereMonth('check_in', $month)
    //             ->whereYear('check_in', $year)
    //             ->sum('total_amount');

    //         $expenses = $costs ? ($costs->ejari + $costs->gas + $costs->wifi + $costs->electricity + $costs->water) : 0;

    //         $reportData = [
    //             'costs' => $costs,
    //             'income' => $income,
    //             'expenses' => $expenses,
    //             'profit' => $income - $expenses,
    //             'month_name' => date("F", mktime(0, 0, 0, $month, 10))
    //         ];
    //     }
    //     return view('admin.hotel.room_details', compact('pageTitle', 'user', 'reportData', 'month', 'year'));
    // }
    public function roomDetails(Request $request, $id)
    {
        $pageTitle = "Room Details";
        $user = Room::with(['bookings'])->findOrFail($id);

        $month = $request->month;
        $year = $request->year;
        $reportData = null;

        if ($month && $year) {
            // 1. ACTUAL INCOME: Money received from tenants (Status 1 = Paid)
            $income = \App\Models\RentPayment::whereHas('booking', function ($q) use ($id) {
                $q->where('room_id', $id);
            })
                ->where('status', 1)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->sum('amount');

            // 2. ACTUAL EXPENSES: Money paid out for this room (Status 1 = Paid)
            $expenses = \App\Models\Payment::whereHas('unit_booking', function ($q) use ($id) {
                $q->where('room_id', $id);
            })
                ->where('status', 1)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->sum('amount');

            // 3. UTILITY COSTS: From your historical room_costs table
            $monthlyCosts = \App\Models\RoomCost::where('room_id', $id)
                ->where('month', $month)
                ->where('year', $year)
                ->first();

            // Calculate total fixed utilities for that month
            $utilityTotal = $monthlyCosts ? ($monthlyCosts->ejari + $monthlyCosts->gas + $monthlyCosts->wifi + $monthlyCosts->water + $monthlyCosts->electricity) : 0;

            $reportData = [
                'income'     => $income,
                'expenses'   => $expenses + $utilityTotal, // Total out-flow
                'utility'    => $monthlyCosts,
                'profit'     => $income - ($expenses + $utilityTotal),
                'month_name' => date("F", mktime(0, 0, 0, $month, 10))
            ];
        }

        return view('admin.hotel.room_details', compact('pageTitle', 'user', 'reportData', 'month', 'year'));
    }
}
