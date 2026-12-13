<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountTransaction;
use App\Models\Bank;
use App\Models\Building;
use App\Models\Investment;
use App\Models\InvestmentCategory;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvestmentController extends Controller
{
    // 📂 Category View
    public function categoryIndex()
    {
        $pageTitle = "Investment Category";
        $categories = InvestmentCategory::latest()->get();
        return view('admin.investment.categories', compact('pageTitle', 'categories'));
    }

    // 📂 Save Category
    public function categorySave(Request $request)
    {
        InvestmentCategory::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'status' => 1
            ]
        );

        return back()->with('success', 'Saved successfully');
    }

    // 📂 Delete Category
    public function categoryDelete($id)
    {
        InvestmentCategory::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }

    // 💰 Investment View
    public function index()
    {
        $pageTitle = "Investment List";
        $investments = Investment::with('category')->latest()->get();
        $categories = InvestmentCategory::all();
        $banks = Bank::all();
        $buildings = Building::all();

        return view('admin.investment.index', compact(
            'investments',
            'pageTitle',
            'buildings',
            'categories',
            'banks'
        ));
    }
    public function getRooms($building_id)
    {
        $rooms = Room::where('building_id', $building_id)->get();

        return response()->json($rooms);
    }

    // 💰 Save Investment
    public function save(Request $request, $id = null)
    {
        $request->validate([
            'investment_category_id' => ['nullable', 'exists:investment_categories,id'],
            'is_apartment' => ['required', 'boolean'],
            'building_id' => ['nullable', 'required_if:is_apartment,1', 'exists:buildings,id'],
            'room_id' => ['nullable', Rule::exists('rooms', 'id')->where('building_id', $request->building_id)],
            'payment_method' => ['required', Rule::in(['cash', 'bank'])],
            'bank_account_id' => ['nullable', 'required_if:payment_method,bank', 'exists:banks,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'investment_date' => ['required', 'date'],
            'details' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($request, $id) {
        $room = $request->is_apartment ? Room::find($request->room_id) : null;
        $building = $request->is_apartment ? Building::find($request->building_id) : null;
        $location = $building ? ' for Building ' . $building->name . ($room ? ' & Flat - ' . $room->flat_name : '') : '';
        $date = Carbon::parse($request->investment_date);
        $investment = Investment::updateOrCreate(
            ['id' => $id],
            [
                'investment_category_id' => $request->investment_category_id,
                'is_apartment' => $request->is_apartment ?? 0,
                'building_id' => $building?->id,
                'room_id' => $room?->id,
                'payment_method' => $request->payment_method,
                'bank_account_id' => $request->payment_method === 'bank' ? $request->bank_account_id : null,
                'amount' => $request->amount,
                'investment_date' => $request->investment_date,
                'details' => $request->details,
            ]
        );

        ///////////////////////////////////////////////////////////////////////////
        //         Account Transactions for Investment                           //
        ///////////////////////////////////////////////////////////////////////////

        $invTx = AccountTransaction::where('investment_id', $investment->id)
            ->where('head_type', 'I')
            ->first() ?? new AccountTransaction();

        $invTx->investment_id    = $investment->id;
        $invTx->account_id       = null;

        $invTx->transaction_date = $investment->investment_date;
        $invTx->created_by       = auth()->guard('admin')->id();

        $invTx->room_id          = $room?->id;

        $invTx->debit            = $request->amount;
        $invTx->credit           = 0;

        $invTx->head_type        = 'I';
        $invTx->note             = 'Investment Recorded: ' . $request->amount . $location;
        $invTx->month            = $date->month;
        $invTx->year             = $date->year;

        $invTx->status           = 1;

        $invTx->save();

        $sourceTx = AccountTransaction::where('investment_id', $investment->id)
            ->where('head_type', 'A')
            ->first() ?? new AccountTransaction();

        $sourceTx->investment_id = $investment->id;

        $sourceTx->account_id = $request->payment_method === 'cash'
            ? NULL
            : $request->bank_account_id;

        $sourceTx->transaction_date = $investment->investment_date;

        $sourceTx->created_by       = auth()->guard('admin')->id();

        $sourceTx->room_id = $room?->id;

        $sourceTx->debit            = 0;
        $sourceTx->credit           = $request->amount;

        $sourceTx->head_type        = 'A';

        $sourceTx->note             = $request->payment_method === 'cash'
            ? 'Cash investment payout' . $location
            : 'Bank investment transfer' . $location;

        $sourceTx->month = $date->month;
        $sourceTx->year = $date->year;

        $sourceTx->status = 1;

        $sourceTx->save();
        return back()->with('success', 'Investment saved');
        });
    }

    public function delete($id)
    {
        Investment::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
