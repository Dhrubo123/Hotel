<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class BillingNotificationController extends Controller
{
    public function index()
    {
        $tenants = Tenant::all();
        $general = gs();
        $pageTitle = 'Manage Notifications';
        return view('admin.hotel.notifications.index', compact('general', 'tenants', 'pageTitle'));
    }

    public function billNotification()
    {
        $pageTitle = 'Send Bill Batch Notification';
        // Your logic for fetching tenants with new bills
        return view('admin.hotel.notifications.bill', compact('pageTitle'));
    }

    public function customSms()
    {
        $pageTitle = 'Send Custom SMS';
        return view('admin.hotel.notifications.sms', compact('pageTitle'));
    }

    // Add other methods (dueNotification, meetingReminder, etc.) similarly
}
