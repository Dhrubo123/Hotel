<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\CurlRequest;
use App\Models\AdminNotification;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Floor;
use App\Models\PaymentLog;
use App\Models\Room;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\BookingRequest;
use App\Models\Cheque;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{

    public function manual()
    {
        $pageTitle = 'User Manual';
        $manualPath = base_path('documentation/USER_MANUAL.md');

        abort_unless(is_file($manualPath), 404);

        $manual = Str::markdown(file_get_contents($manualPath), [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('admin.manual', compact('pageTitle', 'manual'));
    }

    public function dashboard()
    {
        $pageTitle                          = 'Dashboard';
        $todaysBookedRoomIds                = BookedRoom::active()->where('booked_for', todaysDate())->pluck('room_id')->toArray();

        $widget['today_booked']             = count($todaysBookedRoomIds);
        $widget['today_available']          = Room::active()->whereNotIn('id', $todaysBookedRoomIds)->count();
        $widget['total']                    = Booking::count();
        $widget['building']                 = Building::count();
        $widget['flats']                     = Floor::count();
        $widget['room']                    = Room::count();
        $widget['bookings']                    = Booking::count();

        $widget['active']                   = Booking::active()->count();
        $widget['pending_checkin']          = Booking::active()->KeyNotGiven()->whereDate('check_in', '<=', now())->count();
        $widget['delayed_checkout']         = Booking::delayedCheckout()->count();
        $widget['upcoming_checkin']         = Booking::active()->whereDate('check_in', '>', now())->whereDate('check_in', '<=', now()->addDays(gs('upcoming_checkin_days')))->count();
        $widget['upcoming_checkout']        = Booking::active()->whereRaw('DATE(COALESCE(final_check_out, check_out)) > ?', [now()->toDateString()])->whereRaw('DATE(COALESCE(final_check_out, check_out)) <= ?', [now()->addDays(gs('upcoming_checkout_days'))->toDateString()])->count();

        $widget['total_users']              = User::count();
        $widget['verified_users']           = User::active()->count();
        $widget['email_unverified_users']   = User::emailUnverified()->count();
        $widget['mobile_unverified_users']  = User::mobileUnverified()->count();

        // Total Owners & Tenants
        $widget['owners'] = Owner::count();
        $widget['tenants'] = Tenant::count();

        // Booking Requests (future frontend)
        $widget['booking_requests'] = BookingRequest::count();

        // Occupied Rooms (currently checked-in but not checked-out)
        $widget['occupied_rooms'] = Booking::whereNotNull('checked_in_at')
            ->whereNull('checked_out_at')
            ->count();

        // Pending Payment (paid < total booking cost)
        $widget['pending_payment'] = Booking::whereColumn('paid_amount', '<', 'booking_fare')->count();

        // Temporary (hardcoded for now)
        $widget['bank_cheque'] = 10;
        $widget['withdrawn_cheque'] = 5;
        $widget['pendingRentAlerts'] = Booking::whereRaw("
            (
                booking_fare
            )
            -
            (
                paid_amount 
            ) > 0
        ")->count();
        $widget['todayCheques'] = Cheque::whereDate('date', today())
            ->where('status', 'pending')
            ->get()->count();
        $widget['overdueCheques'] = Cheque::whereDate('date', '<', today())
            ->where('status', 'pending')
            ->get()->count();;
        $widget['upcomingCheques'] = Cheque::whereBetween('date', [
            today(),
            now()->addDays(7)
        ])
            ->where('status', 'pending')
            ->get()->count();;

        $widget['tenant_due'] = Booking::withDue()
            ->selectRaw('SUM(' . Booking::DUE_EXPRESSION . ') as total_due')
            ->first()
            ->total_due ?? 0;

        $userLoginData                     = UserLogin::where('created_at', '>=', now()->subDays(30))->get(['browser', 'os', 'country']);
        $chart['user_browser_counter']     = $userLoginData->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_os_counter']          = $userLoginData->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_country_counter']     = $userLoginData->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(5);
        // 1. Calculate Dynamic Cash Amount
        $tenantCashCollected = \Illuminate\Support\Facades\DB::table('rent_payments')
            ->where('payment_method', 'Cash')
            ->sum('amount');

        $ownerCashPaid = \Illuminate\Support\Facades\DB::table('payments')
            ->where('payment_type', 'Cash')
            ->sum('amount');

        $widget['cash_amount'] = $tenantCashCollected - $ownerCashPaid;
        $widget['bank_amount'] = \Illuminate\Support\Facades\DB::table('account_transactions')
            ->whereNotNull('account_id')
            ->whereNull('tenant_id')
            ->whereNull('landlord_id')
            ->selectRaw('SUM(debit) - SUM(credit) as total_balance')
            ->value('total_balance') ?? 0;

        // 2. Calculate Dynamic Collections Receivable (Tenants)
        // Formula: sum(booking_fare) - sum(paid_amount) from bookings table
        $totalBookingFare = \Illuminate\Support\Facades\DB::table('bookings')->sum('booking_fare');

        $totalServiceCost = \Illuminate\Support\Facades\DB::table('bookings')->sum('service_cost');
        $totalTenantPaid = \Illuminate\Support\Facades\DB::table('bookings')
            ->leftJoin('cheques', 'bookings.id', '=', 'cheques.booking_id')
            ->where(function ($query) {
                // Condition 1: No cheque exists (not mandatory)
                $query->whereNull('cheques.booking_id')
                    // Condition 2: OR cheque exists and its status is cleared
                    ->orWhere('cheques.status', 'cleared');
            })
            ->sum('bookings.paid_amount'); // Explicitly prefix with 'bookings.' to avoid ambiguity

        $widget['collections_receivable'] = ($totalBookingFare + $totalServiceCost) - $totalTenantPaid;


        // 3. Calculate Dynamic Collections Payable (Owners)
        // Formula: sum(total_amount) - sum(paid_amount) from unit_bookings table
        $totalUnitAmount = \Illuminate\Support\Facades\DB::table('unit_bookings')->sum('total_amount');
        $totalBookingCommission = \Illuminate\Support\Facades\DB::table('rooms')->sum('commission');
        $totalOwnerPaid = \Illuminate\Support\Facades\DB::table('unit_bookings')->sum('paid_amount');
        $today = date('Y-m-d');

        $checkedIn = Booking::whereDate('check_in', '<=', $today)->count();

        $checkedOut = Booking::whereDate('check_out', '<=', $today)->count();
        $widget['checkedOut'] = $checkedOut;
        $widget['checkedIn'] = $checkedIn;
        $widget['collections_payable'] = ($totalUnitAmount + $totalBookingCommission) - $totalOwnerPaid;
        return view('admin.dashboard', compact('pageTitle', 'widget', 'chart'));
    }




    public function bookingReport(Request $request)
    {

        $diffInDays = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date));

        $groupBy = $diffInDays > 30 ? 'months' : 'days';
        $format = $diffInDays > 30 ? '%M-%Y'  : '%d-%M-%Y';

        if ($groupBy == 'days') {
            $dates = $this->getAllDates($request->start_date, $request->end_date);
        } else {
            $dates = $this->getAllMonths($request->start_date, $request->end_date);
        }
        $bookings = BookedRoom::whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->whereIn('status', [Status::ROOM_ACTIVE, Status::ROOM_CHECKOUT])
            ->selectRaw("SUM( CASE WHEN status IN(1,9) THEN fare END) as amount")
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();

        $data = [];

        foreach ($dates as $date) {
            $data[] = [
                'created_on' => $date,
                'bookingAmounts' => getAmount($bookings->where('created_on', $date)->first()?->amount ?? 0)
            ];
        }

        $data = collect($data);
        $report['created_on']   = $data->pluck('created_on');
        $report['data']     = [
            [
                'name' => 'Booking Amount',
                'data' => $data->pluck('bookingAmounts')
            ]
        ];

        return response()->json($report);
    }

    public function paymentReport(Request $request)
    {

        $diffInDays = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date));

        $groupBy = $diffInDays > 30 ? 'months' : 'days';
        $format = $diffInDays > 30 ? '%M-%Y'  : '%d-%M-%Y';

        if ($groupBy == 'days') {
            $dates = $this->getAllDates($request->start_date, $request->end_date);
        } else {
            $dates = $this->getAllMonths($request->start_date, $request->end_date);
        }

        $plusTransactions = PaymentLog::where('type', 'RECEIVED')
            ->whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();

        $minusTransactions = PaymentLog::where('type', 'RETURNED')
            ->whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();


        $data = [];

        foreach ($dates as $date) {
            $data[] = [
                'created_on' => $date,
                'credits' => getAmount($plusTransactions->where('created_on', $date)->first()?->amount ?? 0),
                'debits' => getAmount($minusTransactions->where('created_on', $date)->first()?->amount ?? 0)
            ];
        }

        $data = collect($data);
        $report['created_on']   = $data->pluck('created_on');
        $report['data']     = [
            [
                'name' => 'Received Amount',
                'data' => $data->pluck('credits')
            ],
            [
                'name' => 'Returned Amount',
                'data' => $data->pluck('debits')
            ]
        ];

        return response()->json($report);
    }


    private function getAllDates($startDate, $endDate)
    {
        $dates = [];
        $currentDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);

        while ($currentDate <= $endDate) {
            $dates[] = $currentDate->format('d-F-Y');
            $currentDate->modify('+1 day');
        }

        return $dates;
    }

    private function  getAllMonths($startDate, $endDate)
    {
        if ($endDate > now()) {
            $endDate = now()->format('Y-m-d');
        }

        $startDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);

        $months = [];

        while ($startDate <= $endDate) {
            $months[] = $startDate->format('F-Y');
            $startDate->modify('+1 month');
        }

        return $months;
    }


    public function profile()
    {
        $pageTitle = 'Profile';
        $admin = auth('admin')->user();
        // dd($admin);
        return view('admin.profile', compact('pageTitle', 'admin'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email'      => 'required|email',
            'image'      => ['nullable', 'image', new \App\Rules\FileTypeValidate(['jpg', 'jpeg', 'png'])]
        ]);

        $user = auth('admin')->user();

        if ($request->hasFile('image')) {
            try {
                $old = $user->image;

                // 1. Get the path ('assets/admin/images/profile')
                $relativePath = getFilePath('adminProfile');

                // 2. THE FIX: Explicitly tell Laravel to go inside the 'public' folder first
                $destinationPath = base_path('public/' . ltrim($relativePath, '/'));

                // 3. Create the folder inside public/ if it doesn't exist
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0775, true);
                }

                // 4. Delete the old image
                if ($old && file_exists($destinationPath . '/' . $old)) {
                    unlink($destinationPath . '/' . $old);
                }

                // 5. Move the file
                $image = $request->file('image');
                $filename = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $filename);

                // 6. Save to database
                $user->image = $filename;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload your image: ' . $exp->getMessage()];
                return back()->withNotify($notify);
            }
        }

        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->email      = $request->email;
        $user->save();

        $notify[] = ['success', 'Profile updated successfully'];
        return to_route('admin.profile')->withNotify($notify);
    }

    public function password()
    {
        $pageTitle = 'Password Setting';
        $admin = auth('admin')->user();
        return view('admin.password', compact('pageTitle', 'admin'));
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = auth('admin')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password doesn\'t match!!'];
            return back()->withNotify($notify);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        $notify[] = ['success', 'Password changed successfully.'];
        return to_route('admin.password')->withNotify($notify);
    }

    public function notifications()
    {
        $notifications = AdminNotification::orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        $hasUnread = AdminNotification::where('is_read', Status::NO)->exists();
        $hasNotification = AdminNotification::exists();
        $pageTitle = 'Notifications';
        return view('admin.notifications', compact('pageTitle', 'notifications', 'hasUnread', 'hasNotification'));
    }


    public function notificationRead($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->is_read = Status::YES;
        $notification->save();
        $url = $notification->click_url;
        if ($url == '#') {
            $url = url()->previous();
        }
        return redirect($url);
    }

    public function requestReport()
    {
        $pageTitle = 'Your Listed Report & Request';
        $arr['app_name'] = systemDetails()['name'];
        $arr['app_url'] = env('APP_URL');
        $arr['purchase_code'] = env('PURCHASECODE');
        $url = "https://license.viserlab.com/issue/get?" . http_build_query($arr);
        $response = CurlRequest::curlContent($url);
        $response = json_decode($response);
        if (!$response || !@$response->status || !@$response->message) {
            return to_route('admin.dashboard')->withErrors('Something went wrong');
        }
        if ($response->status == 'error') {
            return to_route('admin.dashboard')->withErrors($response->message);
        }
        $reports = $response->message[0];
        return view('admin.reports', compact('reports', 'pageTitle'));
    }

    public function reportSubmit(Request $request)
    {
        $request->validate([
            'type' => 'required|in:bug,feature',
            'message' => 'required',
        ]);
        $url = 'https://license.viserlab.com/issue/add';

        $arr['app_name'] = systemDetails()['name'];
        $arr['app_url'] = env('APP_URL');
        $arr['purchase_code'] = env('PURCHASECODE');
        $arr['req_type'] = $request->type;
        $arr['message'] = $request->message;
        $response = CurlRequest::curlPostContent($url, $arr);
        $response = json_decode($response);
        if (!$response || !@$response->status || !@$response->message) {
            return to_route('admin.dashboard')->withErrors('Something went wrong');
        }
        if ($response->status == 'error') {
            return back()->withErrors($response->message);
        }
        $notify[] = ['success', $response->message];
        return back()->withNotify($notify);
    }

    public function readAllNotification()
    {
        AdminNotification::where('is_read', Status::NO)->update([
            'is_read' => Status::YES
        ]);
        $notify[] = ['success', 'Notifications read successfully'];
        return back()->withNotify($notify);
    }

    public function deleteAllNotification()
    {
        AdminNotification::truncate();
        $notify[] = ['success', 'Notifications deleted successfully'];
        return back()->withNotify($notify);
    }

    public function deleteSingleNotification($id)
    {
        AdminNotification::where('id', $id)->delete();
        $notify[] = ['success', 'Notification deleted successfully'];
        return back()->withNotify($notify);
    }

    public function downloadAttachment($fileHash)
    {
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $title = slug(gs('site_name')) . '- attachments.' . $extension;
        try {
            $mimetype = mime_content_type($filePath);
        } catch (\Exception $e) {
            $notify[] = ['error', 'File does not exists'];
            return back()->withNotify($notify);
        }
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }
}
