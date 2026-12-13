<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\RoomCost;
use App\Models\RoomCostPayment;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Cheque; // Update if model name differs
use App\Models\ChequeStatus; // Update if model name differs
use Carbon\Carbon;
use Symfony\Component\VarDumper\Caster\ConstStub;

class FlatCostController extends Controller
{
    public function monthDays($month, $year = null)
    {
        // Default to the current year if none provided
        $year = $year ?? date('Y');

        switch ((int)$month) {
            case 1:  // January
            case 3:  // March
            case 5:  // May
            case 7:  // July
            case 8:  // August
            case 10: // October
            case 12: // December
                return 31;

            case 4:  // April
            case 6:  // June
            case 9:  // September
            case 11: // November
                return 30;

            case 2:  // February
                // Leap year check: divisible by 4, but not 100 unless also divisible by 400
                return (date('L', mktime(0, 0, 0, 1, 1, $year))) ? 29 : 28;

            default:
                return 30; // Fallback
        }
    }
    public function index(Request $request)
    {
        $banks = Bank::get();
        $pageTitle = "Flat Monthly Cost Entry";

        // Default to current month/year if not searched
        $month = $request->month ?? date('n');
        $year  = $request->year ?? date('Y');

        // 1. Calculate the last day of the selected month and year
        $targetDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        // 2. Filter the Room query itself before getting the data
        $rooms = Room::where('created_at', '<=', $targetDate)
            ->with(['monthlyCost' => function ($query) use ($month, $year) {
                $query->where('month', $month)->where('year', $year);
            }])
            ->get();

        // 3. Loop through rooms, calculate the contract rent properties, and push it directly into the object array
        $rooms->map(function ($room) use ($month, $year) {
            // $month = $request->month ?? date('n');
            // $year  = $request->year ?? date('Y');
            // Ensure both agreement dates exist to avoid null pointer crashes
            if ($room->agreement_start_date && $room->agreement_end_date) {
                $start = Carbon::parse($room->agreement_start_date);
                $end = Carbon::parse($room->agreement_end_date);

                // Calculate total days difference between the agreement dates
                $totalDays = $start->diffInDays($end);
                $calculatedRent = ($room->rent_rate / $totalDays) * $this->monthDays($month, $year);
            } else {
                $totalDays = 0;
                $calculatedRent = $room->rent_rate; // Fallback default
            }
            $calculatedRent = number_format((float)$calculatedRent, 2, '.', '');

            // Push values directly into the existing room schema array attributes
            $room->agreement_days = $totalDays;
            $room->calculated_rent = $calculatedRent;

            // Force injection inside your associated monthly_cost relation object array for easy rendering
            // if ($room->monthlyCost) {
            //     $room->monthlyCost->calculated_rent = $calculatedRent;
            // }

            return $room;
        });

        // Clean dump inspection to verify your array changes are present before rendering
        //dd($rooms);

        return view('admin.hotel.room_monthly_cost', compact('pageTitle', 'banks', 'rooms', 'month', 'year'));
    }


    // public function save(Request $request)
    // {
    //     $request->validate([
    //         'month' => 'required|integer',
    //         'year'  => 'required|integer',
    //         'costs' => 'required|array',
    //     ]);

    //     foreach ($request->costs as $roomId => $data) {
    //         // Get room details for the static columns
    //         $room = Room::find($roomId);

    //         if ($room) {
    //             RoomCost::updateOrCreate(
    //                 [
    //                     'room_id' => $roomId,
    //                     'month'   => $request->month,
    //                     'year'    => $request->year,
    //                 ],
    //                 [
    //                     'total_area'   => $room->total_area, // from rooms table
    //                     'rent_rate'    => $room->rent_rate,  // from rooms table
    //                     'service_rate' => $room->service_rate, // from rooms table
    //                     'ejari'        => $data['ejari'] ?? 0,
    //                     'gas'          => $data['gas'] ?? 0,
    //                     'wifi'         => $data['wifi'] ?? 0,
    //                     'electricity'  => $data['electricity'] ?? 0,
    //                     'water'        => $data['water'] ?? 0,
    //                     'commission'  => $data['commission'] ?? 0,
    //                     'dewa'        => $data['electricity'] ?? 0,
    //                 ]
    //             );
    //         }
    //     }

    //     $notify[] = ['success', 'Monthly costs updated successfully'];
    //     return back()->withNotify($notify);
    // }

    public function save(Request $request)
    {
        //dd($request);
        $request->validate([
            'month'          => 'required|integer',
            'year'           => 'required|integer',
            'costs'          => 'required|array',
            'method'         => 'required|in:Cash,Bank',
            'booking_amount' => 'required|numeric|min:0',
            'bank_account'   => 'required_if:method,Bank|nullable|integer',
            'cheque_number'  => 'nullable|string',
            'given_date'     => 'nullable|date',
        ]);

        $remainingPaymentPool = (float) $request->booking_amount;
        $initialTotalPaid = $remainingPaymentPool;

        // Array to collect all Room IDs processed during the iteration loops
        $processedRoomIds = [];

        DB::beginTransaction();
        try {
            // --- Step 1 & 2: Process Costs and Core Room Allocations ---
            foreach ($request->costs as $roomId => $data) {
                $room = Room::find($roomId);
                if (!$room) continue;

                $processedRoomIds[] = $roomId; // Track room for the transaction record

                $roomCost = RoomCost::updateOrCreate(
                    [
                        'room_id' => $roomId,
                        'month'   => $request->month,
                        'year'    => $request->year,
                    ],
                    [
                        'total_area'   => $room->total_area,
                        'rent_rate'    => $room->rent_rate,
                        'service_rate' => $room->service_rate,
                        'ejari'        => $data['ejari'] ?? 0,
                        'gas'          => $data['gas'] ?? 0,
                        'wifi'         => $data['wifi'] ?? 0,
                        'electricity'  => $data['electricity'] ?? 0,
                        'water'        => $data['water'] ?? 0,
                        'commission'   => $data['commission'] ?? 0,
                        'dewa'         => $data['electricity'] ?? 0,
                    ]
                );
                $currentTotal = (
                    ($data['wifi'] ?? 0) +
                    ($data['gas'] ?? 0) +
                    ($data['electricity'] ?? 0) +
                    ($data['water'] ?? 0)
                );
                $previous = RoomCost::where('room_id', $roomId)
                    ->where('month', $request->month)
                    ->where('year', $request->year)
                    ->first();
                $previousTotal = (
                    ($previous->wifi ?? 0) +
                    ($previous->gas ?? 0) +
                    ($previous->electricity ?? 0) +
                    ($previous->water ?? 0)
                );
                $diff = max(0, $currentTotal - $previousTotal);

                // Sequential Cost Breakdown Knockdown System (FIFO Utilities Only)
                $payableCategories = ['wifi', 'gas', 'electricity', 'water'];
                $paymentBreakdown = ['wifi' => 0, 'gas' => 0, 'electricity' => 0, 'water' => 0];

                foreach ($payableCategories as $category) {
                    if ($remainingPaymentPool <= 0) break;

                    $costOwed = isset($data[$category]) ? (float)$data[$category] : 0.00;
                    if ($costOwed > 0) {
                        if ($remainingPaymentPool >= $costOwed) {
                            $paymentBreakdown[$category] = $costOwed;
                            $remainingPaymentPool -= $costOwed;
                        } else {
                            $paymentBreakdown[$category] = $remainingPaymentPool;
                            $remainingPaymentPool = 0.00;
                        }
                    }
                }

                $roomAllocatedTotal = array_sum($paymentBreakdown);

                // Update or Create the payment entry to prevent duplicate room payment logs
                if ($roomAllocatedTotal > 0) {
                    RoomCostPayment::updateOrCreate(
                        [
                            'room_cost_id' => $roomCost->id,
                            'month'        => $request->month,
                            'year'         => $request->year,
                        ],
                        [
                            'rent_rate'    => $room->rent_rate,
                            'paid_amount'  => $roomAllocatedTotal,
                            'commission'   => 0.00,
                            'ejari'        => 0.00,
                            'wifi'         => $paymentBreakdown['wifi'],
                            'gas'          => $paymentBreakdown['gas'],
                            'electricity'  => $paymentBreakdown['electricity'],
                            'water'        => $paymentBreakdown['water'],
                            'dewa'         => $paymentBreakdown['electricity'],
                        ]
                    );
                }
                $room_wise_other_cost = $paymentBreakdown['wifi'] + $paymentBreakdown['gas'] + $paymentBreakdown['electricity'] + $paymentBreakdown['water'];

                if ($diff > 0) {

                    $roomListString = implode(', ', $processedRoomIds);

                    /*
                    |--------------------------------------------------------------------------
                    | ENTRY 1: EXPENSE (Utility Cost Increase)
                    |--------------------------------------------------------------------------
                    */

                    AccountTransaction::updateOrCreate(
                        [
                            'room_cost_id' => $roomCost->id,
                            'room_id'      => $roomId,
                            'month'        => $request->month,
                            'year'         => $request->year,
                            'head_type'    => 'E',
                        ],
                        [
                            'cheque_number'    => $request->cheque_number ?? null,
                            'account_id'       => $request->method === 'Cash' ? null : $request->bank_account,
                            'booking_id'       => null,
                            'tenant_id'        => null,
                            'landlord_id'      => null,
                            'created_by'       => auth()->guard('admin')->id(),
                            'transaction_date' => date('Y-m-d'),
                            'given_date'       => $request->given_date ?? null,
                            'clearing_date'    => null,

                            'debit'            => $diff,
                            'credit'           => 0,

                            'note'             => 'Room utility expense adjusted for Rooms [' . $roomListString . ']',

                            'status'           => 1,
                        ]
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | ENTRY 2: CASH / BANK (Asset Reduction)
                    |--------------------------------------------------------------------------
                    */

                    AccountTransaction::updateOrCreate(
                        [
                            'room_cost_id' => $roomCost->id,
                            'room_id'      => $roomId,
                            'month'        => $request->month,
                            'year'         => $request->year,
                            'head_type'    => 'A',
                        ],
                        [
                            'cheque_number'    => $request->cheque_number ?? null,
                            'account_id'       => $request->method === 'Cash' ? NULL : $request->bank_account,

                            'booking_id'       => null,
                            'tenant_id'        => null,
                            'landlord_id'      => null,

                            'transaction_date' => date('Y-m-d'),
                            'created_by'       => auth()->guard('admin')->id(),
                            'given_date'       => $request->given_date ?? null,
                            'clearing_date'    => $request->method === 'Cash' ? now() : null,

                            'debit'            => 0,
                            'credit'           => $diff,

                            'note'             => $request->method === 'Cash'
                                ? 'Cash payment for room utilities'
                                : 'Bank payment for room utilities',

                            'status'           => $request->method === 'Cash' ? 1 : 0,
                        ]
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | CHEQUE HANDLING (ONLY FOR BANK)
                    |--------------------------------------------------------------------------
                    */

                    if ($request->method === 'Bank' && $request->cheque_number) {

                        $cheque = Cheque::updateOrCreate(
                            [
                                'month' => $request->month,
                                'year'  => $request->year,
                            ],
                            [
                                'cheque_number'   => $request->cheque_number,
                                'cheque_date'     => $request->given_date,
                                'amount'          => $diff,
                                'bank_account_id' => $request->bank_account,
                            ]
                        );

                        ChequeStatus::create([
                            'cheque_id'  => $cheque->id,
                            'status'     => 'pending',
                            'changed_by' => auth()->guard('admin')->id(),
                            'note'       => 'Room utility bulk update',
                        ]);
                    }
                }
            }
            DB::commit();
            $notify[] = ['success', 'Monthly matrix updated and ledger tracking balances synced successfully!'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', 'Transaction aborted. Error line details: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }
    /**
     * Profit Loss Room/Partition Wise
     */
    /**
     * Profit Loss Room/Partition Wise
     */
    public function roomWiseProfitLoss(Request $request)
    {
        $pageTitle = 'Monthly Flat/Partition Profit & Loss';

        // 1. Get the month from the input (e.g., "2026-05")
        $selectedMonth = $request->month ?? now()->format('Y-m');
        $year  = (int) date('Y', strtotime($selectedMonth));
        $month = (int) date('m', strtotime($selectedMonth));

        // 2. Format it to match your database! 
        // date('F') converts "2026-05" into "May"
        $dbPaymentMonth = date('F', strtotime($selectedMonth));

        $rooms = Room::with([
            'building',
            'roomCosts' => function ($query) use ($year, $month) {
                $query->where('year', $year)
                    ->where('month', $month);
            },
            'bookings' => function ($query) {
                $query->whereIn('bookings.status', [1, 9]);
            },

            // 3. Use the newly formatted string here
            'bookings.rentPayments' => function ($query) use ($dbPaymentMonth) {
                $query->where('payment_month', $dbPaymentMonth);
            }
        ])
            ->when($request->search, function ($query) use ($request) {
                $query->where('rooms.flat_name', 'like', "%$request->search%")
                    ->orWhere('rooms.room_number', 'like', "%$request->search%");
            })
            ->paginate(getPaginate());

        return view('admin.hotel.monthly_profit_loss', compact('pageTitle', 'rooms', 'selectedMonth'));
    }
}
