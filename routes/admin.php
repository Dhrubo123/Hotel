<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\BatchProcessController;
use App\Http\Controllers\Admin\BillingNotificationController;
use App\Http\Controllers\Admin\ExpenseBillController;
use App\Http\Controllers\Admin\ExpensePaymentController;
use App\Http\Controllers\Admin\IncomeBillController;
use App\Http\Controllers\Admin\PaymentReceiveController;
use App\Http\Controllers\Admin\UtilityBillController;
use App\Http\Controllers\Admin\EmployeeSalaryController;
use Illuminate\Support\Facades\Route;

Route::namespace('Auth')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::controller('LoginController')->group(function () {
            Route::get('/', 'showLoginForm')->name('login');
            Route::post('/', 'login')->name('login');
            Route::get('logout', 'logout')->middleware('admin')->withoutMiddleware('admin.guest')->name('logout');
        });

        // Admin Password Reset
        Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function () {
            Route::get('reset', 'showLinkRequestForm')->name('reset');
            Route::post('reset', 'sendResetCodeEmail');
            Route::get('code-verify', 'codeVerify')->name('code.verify');
            Route::post('verify-code', 'verifyCode')->name('verify.code');
        });

        Route::controller('ResetPasswordController')->group(function () {
            Route::get('password/reset/{token}', 'showResetForm')->name('password.reset.form');
            Route::post('password/reset/change', 'reset')->name('password.change');
        });
    });
});

Route::middleware('admin', 'adminPermission')->group(function () {
    Route::controller('AdminController')->group(function () {
        Route::get('dashboard', 'dashboard')->name('dashboard');
        Route::get('user-manual', 'manual')->name('manual');
        Route::get('chart/booking-report', 'bookingReport')->name('chart.booking');
        Route::get('chart/payment-report', 'paymentReport')->name('chart.payment');
        Route::get('profile', 'profile')->name('profile');
        Route::post('profile', 'profileUpdate')->name('profile.update');
        Route::get('password', 'password')->name('password');
        Route::post('password', 'passwordUpdate')->name('password.update');

        //Notification
        Route::get('notifications', 'notifications')->name('notifications');
        Route::get('notification/read/{id}', 'notificationRead')->name('notification.read');
        Route::get('notifications/read-all', 'readAllNotification')->name('notifications.read.all');
        Route::post('notifications/delete-all', 'deleteAllNotification')->name('notifications.delete.all');
        Route::post('notifications/delete-single/{id}', 'deleteSingleNotification')->name('notifications.delete.single');

        //Report Bugs
        Route::get('request-report', 'requestReport')->name('request.report');
        Route::post('request-report', 'reportSubmit')->name('request.report.submit');

        Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');
    });

    // Manage Staff
    Route::controller('StaffController')->prefix('staff')->name('staff.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::post('save/{id?}', 'save')->name('save');
        Route::post('switch-status/{id}', 'status')->name('status');
        Route::get('login/{id}', 'login')->name('login');
    });

    // Manage Roles
    Route::controller('RolesController')->prefix('roles')->name('roles.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('add', 'add')->name('add');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('save/{id?}', 'save')->name('save');
    });

    // Users Manager
    Route::controller('ManageUsersController')->name('users.')->prefix('users')->group(function () {
        Route::get('/', 'allUsers')->name('all');
        Route::get('active', 'activeUsers')->name('active');
        Route::get('banned', 'bannedUsers')->name('banned');
        Route::get('email-verified', 'emailVerifiedUsers')->name('email.verified');
        Route::get('email-unverified', 'emailUnverifiedUsers')->name('email.unverified');
        Route::get('mobile-unverified', 'mobileUnverifiedUsers')->name('mobile.unverified');
        Route::get('mobile-verified', 'mobileVerifiedUsers')->name('mobile.verified');

        Route::get('detail/{id}', 'detail')->name('detail');
        Route::post('update/{id}', 'update')->name('update');
        Route::get('send-notification/{id}', 'showNotificationSingleForm')->name('notification.single');
        Route::post('send-single-notification/{id}', 'sendNotificationSingle')->name('notification.single.send');
        Route::get('login/{id}', 'login')->name('login');
        Route::post('status/{id}', 'status')->name('status');

        Route::get('send-notification', 'showNotificationAllForm')->name('notification.all');
        Route::post('send-notification', 'sendNotificationAll')->name('notification.all.send');
        Route::get('list', 'list')->name('list');
        Route::get('count-by-segment/{methodName}', 'countBySegment')->name('segment.count');
        Route::get('notification-log/{id}', 'notificationLog')->name('notification.log');
    });



    ////////////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////ANTAR NANDI////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////
    // Employee Management
    Route::prefix('employee')->name('employee.')->group(function () {
        // Departments
        Route::controller('DepartmentController')->prefix('department')->name('department.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/save/{id?}', 'save')->name('save');
        });

        // Employees
        Route::controller('EmployeeController')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/save/{id?}', 'save')->name('save');
            Route::post('/status/{id}', 'status')->name('status');
        });
    });

    Route::prefix('investment')->name('investment.')->group(function () {

        Route::controller('InvestmentController')->group(function () {

            // 📂 Category
            Route::get('/categories', 'categoryIndex')->name('category.index');
            Route::post('/categories/save/{id?}', 'categorySave')->name('category.save');
            Route::post('/categories/delete/{id}', 'categoryDelete')->name('category.delete');

            // 💰 Investments
            Route::get('/', 'index')->name('index');
            Route::post('/save/{id?}', 'save')->name('save');
            Route::post('/delete/{id}', 'delete')->name('delete');

            Route::get('/rooms/{building_id}', 'getRooms')
                ->name('rooms');
        });
    });

    // Expense Management
    Route::prefix('expense')->name('expense.')->group(function () {
        // Expense Categories (DEWA, Rent, etc.)
        Route::controller('ExpenseCategoryController')->prefix('category')->name('category.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/save/{id?}', 'save')->name('save');
        });

        // Main Expenses
        Route::controller('ExpenseController')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/save/{id?}', 'save')->name('save');
            Route::post('/delete/{id}', 'delete')->name('delete');
            // Template & Item CRUD
            Route::get('templates', 'templates')->name('templates');
            Route::post('template/store', 'templateStore')->name('template.store');
            Route::get('items', 'items')->name('items');
            Route::post('item/store', 'itemStore')->name('item.store');

            // Entry Logic
            Route::get('entry/{flat_id}', 'entry')->name('entry');
            Route::get('get-items/{master_id}', 'getItems')->name('get.items');
            Route::post('entry/store', 'entryStore')->name('entry.store');

            // Report Logic
            Route::get('monthly-report', 'monthlyReport')->name('monthly.report');
        });
    });
    Route::controller('FlatCostController')->prefix('flat')->name('flat.')->group(function () {
        // This handles the view and the filter search
        Route::get('/monthly-cost', 'index')->name('monthly.cost');
        // This handles the bulk saving/updating of the costs
        Route::post('/monthly-cost/save', 'save')->name('monthly.cost.save');


        // Profit Loss Room/Partition Wise
        // This handles the view and the filter search
        Route::get('/monthly-profit_loss', 'roomWiseProfitLoss')->name('monthly.profit_loss');
    });
    Route::controller('FlatEarningsController')->prefix('report')->name('report.')->group(function () {
        // This handles the accrual basis earnings calculation view and the search filters
        Route::get('/flat-earnings', 'index')->name('flat.earnings');
    });
    // Employee Bulk Salary Management Routes
    Route::controller('EmployeeSalaryController')->prefix('employee-salary')->name('employee.salary.')->group(function () {
        // This handles rendering the matrix layout and filtration search queries
        Route::get('/payment', 'index')->name('index');
        Route::get('/ledger', 'ledger')->name('ledger');
        Route::get('pdf', 'ledgerPdf')->name('ledger.pdf');

        // This handles database transaction updates and single-batch ledger modifications
        Route::post('/payment/save', 'save')->name('save');
    });
    Route::controller('BankController')->prefix('bank')->name('bank.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/save/{id?}', 'save')->name('save');
        Route::post('/status/{id}', 'status')->name('status');
        Route::get('/ledger', 'bankLedger')->name('ledger');
    });
    Route::controller('ChequeController')->prefix('cheque')->name('cheque.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/save/{id?}', 'save')->name('save');
        Route::post('/status/{id}', 'status')->name('status');
        Route::get('/tenant-bookings/{tenantId}', 'getTenantBookings')->name('tenant.bookings');
        Route::get('/booking-due/{bookingId}', 'getBookingDue')->name('booking.due');

        Route::get('/owner-bookings/{ownerId}', 'getOwnerBookings')->name('owner.bookings');
        Route::get('/owner-booking-due/{bookingId}', 'getOwnerBookingDue')->name('owner.booking.due');
    });
    Route::controller('AgentPaymentController')->prefix('agent')->name('agent.')->group(function () {
        Route::get('/payments', 'index')->name('payment.index');
        Route::post('/payment/store', 'store')->name('payment.store');
        Route::get('/ledger', 'ledger')->name('ledger.index');
        Route::get('/ledger/pdf', 'ledgerPdf')->name('ledger.pdf');
    });

    Route::name('hotel.')->prefix('hotel')->group(function () {

        // Utility Bill Module
        Route::prefix('billing')
            ->name('billing.')
            ->controller(UtilityBillController::class)
            ->group(function () {

                Route::get('/utility', 'index')->name('utility');
                Route::get('/utility/create/{room_id}', 'create')->name('utility.create');
                Route::post('/utility/store', 'store')->name('utility.store');
            });
        Route::prefix('billing')
            ->name('billing.')
            ->controller(IncomeBillController::class)
            ->group(function () {

                Route::get('/income', 'index')->name('income');
                Route::get('/income/create/{room_id}', 'create')->name('income.create');
                Route::post('/income/store', 'store')->name('income.store');
            });
        Route::prefix('billing')
            ->name('billing.')
            ->controller(ExpenseBillController::class)
            ->group(function () {
                // Expense Routes 
                Route::get('/expense', 'expenseIndex')->name('expense'); // View all expenses
                Route::post('/expense/store', 'expenseStore')->name('expense.store'); // Save new expense
            });
        Route::prefix('billing')->name('billing.')->controller(PaymentReceiveController::class)->group(function () {
            Route::get('payment', 'index')->name('payment');
            Route::post('/store', 'store')->name('payment.store');
            // For the AJAX bill search
            Route::get('/unpaid-bills/{tenant_id}', 'getUnpaidBills')->name('getUnpaidBills');
        });
        Route::prefix('billing')->name('billing.')->controller(ExpensePaymentController::class)->group(function () {
            Route::get('expense/payments', 'index')->name('expense.payment');
            Route::post('/payments/store', 'store')->name('expense.payment.store');
            // For AJAX fetching unpaid expense bills
            Route::get('/unpaid-expenses/{category_id}', 'getUnpaidExpenses')->name('getUnpaidExpenses');
        });
        Route::prefix('billing')->name('billing.')->controller(BatchProcessController::class)->group(function () {
            Route::get('batch', 'index')->name('batch');
            Route::post('/generate', 'generateBulk')->name('generate');
        });
        Route::prefix('billing')->name('billing.')->controller(BillingNotificationController::class)->group(function () {
            Route::get('notifications', 'index')->name('notifications'); // Main dashboard view

            // Individual Module Routes
            Route::get('/bill-batch', 'billNotification')->name('notifications.bill');
            Route::get('/due-notice', 'dueNotification')->name('notifications.due');
            Route::get('/meeting-reminder', 'meetingReminder')->name('notifications.meeting');
            Route::get('/custom-sms', 'customSms')->name('notifications.sms');
            Route::get('/whatsapp-status', 'whatsappStatus')->name('notifications.whatsapp');
        });

        // Aminities Module
        Route::controller('AmenitiesController')->name('amenity.')->prefix('amenities')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });


        // Building
        Route::controller('BuildingsController')->name('building.')->prefix('buildings')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
            Route::get('get_floors/{id}', 'getFloors');
        });
        // Floor
        Route::controller('FloorController')->name('floor.')->prefix('floors')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
        // Units / Rooms
        // Route::controller('RoomController')->name('room.')->prefix('rooms')->group(function () {
        //     Route::get('', 'index')->name('all');
        //     Route::post('save/{id?}', 'save')->name('save');
        //     Route::post('status/{id}', 'status')->name('status');
        // });
        // Owners
        Route::controller('OwnersController')->name('owner.')->prefix('owners')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
            Route::get('details/{id}', 'ownerDetails')->name('details');
        });
        // Unit Ownership
        Route::controller('UnitOwnershipsController')->name('unitOwnership.')->prefix('unit_ownerships')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
        // Tenants Module
        Route::controller('TenantsController')->name('tenant.')->prefix('tenants')->group(function () {
            Route::get('detail/{id}', 'detail')->name('detail');
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
            Route::get('details/{id}', 'tenantDetails')->name('details');
        });
        // Agents Module
        Route::controller('AgentsController')->name('agent.')->prefix('agents')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
            Route::get('details/{id}', 'agentDetails')->name('details');
        });
        // Rental Agreement / Lease
        Route::controller('LeaseController')->name('lease.')->prefix('leases')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
        // Rent Payment
        Route::controller('RentPaymentController')->name('rent.')->prefix('rent')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
        // Checkin
        Route::controller('CheckInController')->name('checkin.')->prefix('checkin')->group(function () {
            Route::get('/', 'index')->name('index');        // show all buildings + rooms
            Route::get('/create/{room_id}', 'create')->name('create'); // check-in form
            Route::post('/store', 'store')->name('store');  // save check-in
        });

        // Checkout
        Route::controller('CheckOutController')->name('checkout.')->prefix('checkout')->group(function () {
            Route::get('/', 'index')->name('index');        // show active bookings
            Route::post('/store/{id}', 'store')->name('store'); // checkout action
        });
        //Maintenance Requests Routes
        Route::controller('MaintenanceRequestController')->prefix('maintenance')->name('maintenance.')->group(function () {

            // Category Routes -> Full Name: admin.hotel.maintenance.category.all
            Route::get('categories', 'categoryIndex')->name('category.all');
            Route::post('category/save/{id?}', 'categorySave')->name('category.save');
            Route::post('category/status/{id}', 'categoryStatus')->name('category.status');

            // Request Routes -> Full Name: admin.hotel.maintenance.request.all
            Route::get('requests', 'index')->name('request.all');
            Route::post('request/save/{id?}', 'save')->name('request.save');
            Route::post('request/status/{id}', 'status')->name('request.status');
        });
        // /Maintenance Charges Routes
        Route::controller('MaintenanceChargeController')
            ->name('maintenance.charge.')
            ->prefix('maintenance-charges')
            ->group(function () {

                Route::get('', 'index')->name('all');
                Route::post('save/{id?}', 'save')->name('save');
                Route::post('status/{id}', 'status')->name('status');
            });
        Route::controller('OwnerController')->name('owner.')->prefix('owners')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
        Route::controller('LeaseController')->name('lease.')->prefix('leases')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
        });
        // Utility Module

        ////////////////////////////////////////////////////////////////////////////////////
        /////////////////////////////////ANTAR NANDI////////////////////////////////////////
        ////////////////////////////////////////////////////////////////////////////////////

        //Bed Type
        Route::controller('BedTypeController')->name('bed.')->prefix('bed-list')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('delete/{id}', 'delete')->name('delete');
        });

        //facility
        Route::controller('FacilityController')->name('facility.')->prefix('facilities')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });

        //Room Type
        Route::controller('RoomTypeController')->name('room.type.')->prefix('room-type')->group(function () {
            Route::get('', 'index')->name('all');
            Route::get('create', 'create')->name('create');
            Route::get('edit/{id}', 'edit')->name('edit');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');

            Route::get('check-slug', 'checkSlug')->name('check.slug');
        });

        //Room
        Route::controller('RoomController')->name('room.')->prefix('room')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('add', 'addRoom')->name('add');
            Route::post('update/{id}', 'addRoom')->name('update');
            Route::post('update/status/{id}', 'status')->name('status');
            Route::get('details/{id}', 'roomDetails')->name('details');
        });
        // Partition Module
        Route::controller('PartitionController')->name('partition.')->prefix('partition')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
        //Premium Services
        Route::controller('PremiumServiceController')->name('premium.service.')->prefix('premium-service')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });
    });

    Route::controller('BookRoomController')->group(function () {
        Route::get('book-room', 'room')->name('booking.room');
        Route::get('flats/{building_id}', 'getFlatsByBuilding')->name('get.flats');
        Route::post('room-book', 'book')->name('room.book');
        Route::get('room/search', 'searchRoom')->name('room.search');
        Route::get('room/rent_daily', 'getRoomRent')->name('room.rent');
        Route::get('room/numbers', 'getRoomNumbers')->name('room.numbers');
        Route::get('room/availability', 'checkAvailability')->name('room.availability');

        // 1. The Main Page Load
        Route::get('book-room-calender', 'room_calender')->name('booking.room_calender');

        // 2. The Calendar Grid Search
        Route::get('room/dynamic/search', 'searchDynamicRoom')->name('room.dynamic.search');

        // 3. The Modal Data Routes
        Route::get('room/dynamic/available', 'dayAvailableRooms')->name('room.dynamic.available');
        Route::get('room/dynamic/booked', 'dayBookedRooms')->name('room.dynamic.booked');
    });

    //Manage Reservation
    Route::controller('BookingController')->group(function () {
        Route::name('booking.')->prefix('booking')->group(function () {
            Route::post('booking-merge/{id}', 'mergeBooking')->name('merge');

            Route::get('bill-payment/{id}', 'paymentView')->name('payment');
            Route::post('bill-payment/{id}', 'payment')->name('payment');

            Route::get('booking-checkout/{id}', 'checkOutPreview')->name('checkout');
            Route::post('booking-checkout/{id}', 'checkOut')->name('checkout');

            Route::get('booked-rooms/{id}', 'bookedRooms')->name('booked.rooms');

            Route::get('details/{id}', 'bookingDetails')->name('details');
            Route::get('booking-invoice/{id}', 'generateInvoice')->name('invoice');



            Route::post('key/handover/{id}', 'handoverKey')->name('key.handover');
        });
    });

    Route::name('booking.')->prefix('booking')->group(function () {
        Route::controller(\App\Http\Controllers\Admin\TenancyContractController::class)
            ->prefix('tenancy-contracts')->name('tenancy.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{booking}', 'show')->name('show');
                Route::post('/{booking}/draft', 'saveDraft')->name('draft');
                Route::post('/{booking}/issue', 'issue')->name('issue');
                Route::get('/{booking}/pdf', 'pdf')->name('pdf');
                Route::get('/{booking}/print', 'printCopy')->name('print');
                Route::post('/{booking}/signed', 'uploadSigned')->name('signed.upload');
                Route::get('/{booking}/signed', 'downloadSigned')->name('signed.download');
            });

        Route::controller('BookingController')->group(function () {
            Route::get('reports', 'bookingReports')->name('reports');
            Route::get('all-bookings', 'allBookingList')->name('all');
            Route::get('approved', 'activeBookings')->name('active');
            Route::get('canceled-bookings', 'canceledBookingList')->name('canceled.list');
            Route::get('checked-out-booking', 'checkedOutBookingList')->name('checked.out.list');
            Route::get('todays/booked-room', 'todaysBooked')->name('todays.booked');
            Route::get('todays/check-in', 'todayCheckInBooking')->name('todays.checkin');
            Route::get('todays/checkout', 'todayCheckoutBooking')->name('todays.checkout');
            Route::get('refundable', 'refundableBooking')->name('refundable');
            Route::get('checkout/delayed', 'delayedCheckout')->name('checkout.delayed');
            Route::get('details/{id}', 'bookingDetails')->name('details');
            Route::get('booked-rooms/{id}', 'bookedRooms')->name('booked.rooms');
            // For Final Checkout
            Route::post('checkout/submit', 'submitCheckout')
                ->name('checkout.submit');
            Route::post('checkout/finalize', 'finalizeCheckout')
                ->name('checkout.finalize');
            // For Extend Booking
            Route::post('extend/submit', 'submitExtendBooking')
                ->name('extend.submit');
            Route::get('logs/{id}', 'BookingLogs')->name('logs');
            // Route::get('extensions/{id}', 'extensionLogs')->name('log.extensions');
            // Route::get('payments/{id}', 'paymentLogs')->name('log.payments');
            // Route::get('history/{id}', 'actionHistory')->name('log.history');
        });

        Route::controller('ManageBookingController')->group(function () {
            Route::post('key/handover/{id}', 'handoverKey')->name('key.handover');
            Route::post('booking-merge/{id}', 'mergeBooking')->name('merge');
            Route::get('bill-payment/{id}', 'paymentView')->name('payment');
            Route::post('bill-payment/{id}', 'payment')->name('payment');
            Route::post('add-charge/{id}', 'addExtraCharge')->name('extra.charge.add');
            Route::post('subtract-charge/{id}', 'subtractExtraCharge')->name('extra.charge.subtract');
            Route::get('booking-checkout/{id}', 'checkOutPreview')->name('checkout');
            Route::post('booking-checkout/{id}', 'checkOut')->name('checkout');
            Route::get('premium-service/details/{id}', 'premiumServiceDetail')->name('service.details');
            Route::get('booking-invoice/{id}', 'generateInvoice')->name('invoice');
        });

        Route::controller('CancelBookingController')->group(function () {
            Route::get('cancel/{id}', 'cancelBooking')->name('cancel');
            Route::post('cancel-full/{id}', 'cancelFullBooking')->name('cancel.full');
            Route::post('booked-room/cancel/{id}', 'cancelSingleBookedRoom')->name('booked.room.cancel');
            Route::post('cancel-booking/{id}', 'cancelBookingByDate')->name('booked.day.cancel');
        });
    });

    // Manage booking information
    Route::controller('BookingController')->prefix('booking')->group(function () {
        Route::get('upcoming/check-in', 'upcomingCheckIn')->name('upcoming.booking.checkin');
        Route::get('upcoming/checkout', 'upcomingCheckout')->name('upcoming.booking.checkout');
        Route::get('pending/check-in', 'pendingCheckIn')->name('pending.booking.checkin');
        Route::get('delayed/checkout', 'delayedCheckouts')->name('delayed.booking.checkout');
    });

    // Manage booking premium services
    Route::controller('BookingPremiumServiceController')->prefix('premium-service')->name('premium.service.')->group(function () {
        Route::get('all', 'all')->name('list');
        Route::get('add-new', 'addNew')->name('add');
        Route::post('add', 'addService')->name('save');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    // Manage Booking Request
    Route::controller('ManageBookingRequestController')->prefix('booking')->name('request.booking.')->group(function () {
        Route::get('requests', 'index')->name('all');
        Route::get('request/canceled', 'canceledBookings')->name('canceled');
        Route::get('request/approve/{id}', 'approve')->name('approve');
        Route::post('request/cancel/{id}', 'cancel')->name('cancel');
        Route::post('assign-room', 'assignRoom')->name('assign.room');
    });

    // Subscriber
    Route::controller('SubscriberController')->prefix('subscriber')->name('subscriber.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('send-email', 'sendEmailForm')->name('send.email');
        Route::post('remove/{id}', 'remove')->name('remove');
        Route::post('email-send', 'sendEmail')->name('email.send');
    });
    Route::controller(AccountController::class)->prefix('accounts')->name('accounts.')->group(function () {
        // Payment Tracking
        Route::get('tenant-payments', 'bookingPayments')->name('tenant.payments');
        Route::post('booking-payment/store', 'storeBookingPayment')->name('booking.payment.store');
        // Tenant Payment History
        Route::get('tenant/payment-history/{booking}', 'tenantPaymentHistory')
            ->name('tenant.payment.history');

        Route::get('tenant/payment-receipt/{booking}/pdf', 'tenantPaymentReceiptPdf')
            ->name('tenant.payment.receipt.pdf');

        Route::get('tenant/payment-history/{booking}/pdf', 'tenantPaymentHistoryPdf')
            ->name('tenant.payment.history.pdf');


        // Owner Payment Tracking
        Route::get('owner-payments', 'ownerPayments')->name('owner.payments');
        Route::post('owner-payment/store', 'storeOwnerPayment')->name('owner.payment.store');
        // Owner Payment History
        Route::get('owner/payment-history/{booking}', 'ownerPaymentHistory')
            ->name('owner.payment.history');

        Route::get('owner/payment-receipt/{booking}/pdf', 'ownerPaymentReceiptPdf')
            ->name('owner.payment.receipt.pdf');

        Route::get('owner/payment-history/{booking}/pdf', 'ownerPaymentHistoryPdf')
            ->name('owner.payment.history.pdf');
        // Ledgers (Statements)
        Route::get('tenant-ledger', 'tenantLedger')->name('tenant.ledger');
        Route::get('owner-ledger', 'ownerLedger')->name('owner.ledger');
    });

    // Deposit Gateway
    Route::name('gateway.')->prefix('gateway')->group(function () {
        // Automatic Gateway
        Route::controller('AutomaticGatewayController')->prefix('automatic')->name('automatic.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('edit/{alias}', 'edit')->name('edit');
            Route::post('update/{code}', 'update')->name('update');
            Route::post('remove/{id}', 'remove')->name('remove');
            Route::post('status/{id}', 'status')->name('status');
        });

        // Manual Methods
        Route::controller('ManualGatewayController')->prefix('manual')->name('manual.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('new', 'create')->name('create');
            Route::post('new', 'store')->name('store');
            Route::get('edit/{alias}', 'edit')->name('edit');
            Route::post('update/{id}', 'update')->name('update');
            Route::post('status/{id}', 'status')->name('status');
        });
    });

    // DEPOSIT SYSTEM
    Route::controller('DepositController')->prefix('payment')->name('deposit.')->group(function () {
        Route::get('all/{user_id?}', 'deposit')->name('list');
        Route::get('pending/{user_id?}', 'pending')->name('pending');
        Route::get('rejected/{user_id?}', 'rejected')->name('rejected');
        Route::get('approved/{user_id?}', 'approved')->name('approved');
        Route::get('successful/{user_id?}', 'successful')->name('successful');
        Route::get('initiated/{user_id?}', 'initiated')->name('initiated');
        Route::get('details/{id}', 'details')->name('details');
        Route::post('reject', 'reject')->name('reject');
        Route::post('approve/{id}', 'approve')->name('approve');
    });

    // Report
    Route::controller('ReportController')->prefix('report')->name('report.')->group(function () {
        Route::get('login/history', 'loginHistory')->name('login.history');
        Route::get('login/ipHistory/{ip}', 'loginIpHistory')->name('login.ipHistory');
        Route::get('notification/history', 'notificationHistory')->name('notification.history');
        Route::get('email/detail/{id}', 'emailDetails')->name('email.details');

        Route::get('booking-actions', 'bookingSituationHistory')->name('booking.history');
        Route::get('payments/received/history', 'paymentsReceived')->name('payments.received');
        Route::get('payment/returned/history', 'paymentReturned')->name('payments.returned');
        /*
        |--------------------------------------------------------------------------
        | MAIN REPORTS
        |--------------------------------------------------------------------------
        */
        Route::get('profit-loss', 'profitLoss')->name('profit_loss');
        Route::get('profit-loss/pdf', 'profitLossPdf')->name('profit_loss.pdf');

        Route::get('room_wise_profit_loss', 'room_wise_profitLoss')->name('room_profit_loss');

        Route::get('documents', 'documents')->name('documents');
        Route::post('add', 'addDocument')->name('document.add');
        Route::post('update/{id}', 'addDocument')->name('document.update');
        Route::post('update/status/{id}', 'status')->name('document.status');
        Route::get('details/{id}', 'documentDetails')->name('document.details');

        Route::get('cash-bank', 'cashBank')->name('cash_bank');
        Route::get('cash-bank/pdf', 'cashBankPdf')->name('cash_bank.pdf');

        /*
    |--------------------------------------------------------------------------
    | TENANT REPORTS
    |--------------------------------------------------------------------------
    */
        Route::get('tenant/ledger', 'tenantLedger')->name('tenant.ledger');
        Route::get('tenant/ledger/pdf', 'tenantLedgerPdf')->name('tenant.ledger.pdf');

        Route::get('tenant/due', 'tenantDue')->name('tenant.due');
        Route::get('tenant/due/pdf', 'tenantDuePdf')->name('tenant.due.pdf');
        Route::get('tenant/due/{tenant}', 'tenantDueDetails')->name('tenant.due.details');

        /*
    |--------------------------------------------------------------------------
    | OWNER REPORTS
    |--------------------------------------------------------------------------
    */
        Route::get('owner/ledger', 'ownerLedger')->name('owner.ledger');
        Route::get('owner/ledger/pdf', 'ownerLedgerPdf')->name('owner.ledger.pdf');

        Route::get('owner/due', 'ownerDue')->name('owner.due');
        Route::get('owner/due/pdf', 'ownerDuePdf')->name('owner.due.pdf');

        /*
    |--------------------------------------------------------------------------
    | BOOKING REPORTS
    |--------------------------------------------------------------------------
    */
        Route::get('booking/profit', 'bookingProfit')->name('booking.profit');
        Route::get('booking/profit/pdf', 'bookingProfitPdf')->name('booking.profit.pdf');
    });

    // Admin Support
    Route::controller('SupportTicketController')->prefix('ticket')->name('ticket.')->group(function () {
        Route::get('/', 'tickets')->name('index');
        Route::get('pending', 'pendingTicket')->name('pending');
        Route::get('closed', 'closedTicket')->name('closed');
        Route::get('answered', 'answeredTicket')->name('answered');
        Route::get('view/{id}', 'ticketReply')->name('view');
        Route::post('reply/{id}', 'replyTicket')->name('reply');
        Route::post('close/{id}', 'closeTicket')->name('close');
        Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
        Route::post('delete/{id}', 'ticketDelete')->name('delete');
    });

    // Language Manager
    Route::controller('LanguageController')->prefix('language')->name('language.')->group(function () {
        Route::get('/', 'langManage')->name('manage');
        Route::post('/', 'langStore')->name('manage.store');
        Route::post('delete/{id}', 'langDelete')->name('manage.delete');
        Route::post('update/{id}', 'langUpdate')->name('manage.update');
        Route::get('edit/{id}', 'langEdit')->name('key');
        Route::post('import', 'langImport')->name('import.lang');
        Route::post('store/key/{id}', 'storeLanguageJson')->name('store.key');
        Route::post('delete/key/{id}', 'deleteLanguageJson')->name('delete.key');
        Route::post('update/key/{id}', 'updateLanguageJson')->name('update.key');
        Route::get('get-keys', 'getKeys')->name('get.key');
    });

    Route::controller('GeneralSettingController')->group(function () {

        Route::get('system-setting', 'systemSetting')->name('setting.system');

        // General Setting
        Route::get('general-setting', 'general')->name('setting.general');
        Route::post('general-setting-update', 'generalUpdate')->name('setting.update');

        Route::get('setting/social/credentials', 'socialiteCredentials')->name('setting.socialite.credentials');
        Route::post('setting/social/credentials/update/{key}', 'updateSocialiteCredential')->name('setting.socialite.credentials.update');
        Route::post('setting/social/credentials/status/{key}', 'updateSocialiteCredentialStatus')->name('setting.socialite.credentials.status.update');

        //configuration
        Route::get('setting/system-configuration', 'systemConfiguration')->name('setting.system.configuration');
        Route::post('setting/system-configuration-submit', 'systemConfigurationSubmit')->name('setting.system.configuration.submit');

        // Logo-Icon
        Route::get('setting/logo-icon', 'logoIcon')->name('setting.logo.icon');
        Route::post('setting-update/logo-icon', 'logoIconUpdate')->name('setting.update.logo.icon');

        //Custom CSS
        Route::get('custom-css', 'customCss')->name('setting.custom.css');
        Route::post('custom-css-submit', 'customCssSubmit')->name('setting.custom.css.submit');

        Route::get('sitemap', 'sitemap')->name('setting.sitemap');
        Route::post('sitemap-submit', 'sitemapSubmit')->name('setting.sitemap.submit');

        Route::get('robot', 'robot')->name('setting.robot');
        Route::post('robot-submit', 'robotSubmit')->name('setting.robot.submit');

        //Cookie
        Route::get('cookie', 'cookie')->name('setting.cookie');
        Route::post('cookie-submit', 'cookieSubmit')->name('setting.cookie.submit');

        //maintenance_mode
        Route::get('maintenance-mode', 'maintenanceMode')->name('maintenance.mode');
        Route::post('maintenance-mode-submit', 'maintenanceModeSubmit')->name('maintenance.mode.submit');
    });

    //Notification Setting
    Route::name('setting.notification.')->controller('NotificationController')->prefix('notification')->group(function () {
        //Template Setting
        Route::get('global/email', 'globalEmail')->name('global.email');
        Route::post('global/email/update', 'globalEmailUpdate')->name('global.email.update');

        Route::get('global/sms', 'globalSms')->name('global.sms');
        Route::post('global/sms/update', 'globalSmsUpdate')->name('global.sms.update');

        Route::get('global/push', 'globalPush')->name('global.push');
        Route::post('global/push/update', 'globalPushUpdate')->name('global.push.update');

        Route::get('templates', 'templates')->name('templates');
        Route::get('template/edit/{type}/{id}', 'templateEdit')->name('template.edit');
        Route::post('template/update/{type}/{id}', 'templateUpdate')->name('template.update');

        //Email Setting
        Route::get('email/setting', 'emailSetting')->name('email');
        Route::post('email/setting/update', 'emailSettingUpdate')->name('email.update');
        Route::post('email/test', 'emailTest')->name('email.test');

        //SMS Setting
        Route::get('sms/setting', 'smsSetting')->name('sms');
        Route::post('sms/setting/update', 'smsSettingUpdate')->name('sms.update');
        Route::post('sms/test', 'smsTest')->name('sms.test');

        Route::get('notification/push/setting', 'pushSetting')->name('push');
        Route::post('notification/push/setting/update', 'pushSettingUpdate')->name('push.update');
        Route::post('notification/push/setting/upload', 'pushSettingUpload')->name('push.upload');
        Route::get('notification/push/setting/download', 'pushSettingDownload')->name('push.download');
    });

    // Plugin
    Route::controller('ExtensionController')->prefix('extensions')->name('extensions.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('update/{id}', 'update')->name('update');
        Route::post('status/{id}', 'status')->name('status');
    });

    //System Information
    Route::controller('SystemController')->name('system.')->prefix('system')->group(function () {
        Route::get('info', 'systemInfo')->name('info');
        Route::get('server-info', 'systemServerInfo')->name('server.info');
        Route::get('optimize', 'optimize')->name('optimize');
        Route::get('optimize-clear', 'optimizeClear')->name('optimize.clear');
        Route::get('system-update', 'systemUpdate')->name('update');
        Route::post('system-update', 'systemUpdateProcess')->name('update.process');
        Route::get('system-update/log', 'systemUpdateLog')->name('update.log');
    });

    // SEO
    Route::get('seo', 'FrontendController@seoEdit')->name('seo');

    // Frontend
    Route::name('frontend.')->prefix('frontend')->group(function () {

        Route::controller('FrontendController')->group(function () {
            Route::get('index', 'index')->name('index');
            Route::get('templates', 'templates')->name('templates');
            Route::post('templates', 'templatesActive')->name('templates.active');
            Route::get('frontend-sections/{key?}', 'frontendSections')->name('sections');
            Route::post('frontend-content/{key}', 'frontendContent')->name('sections.content');
            Route::get('frontend-element/{key}/{id?}', 'frontendElement')->name('sections.element');
            Route::get('frontend-slug-check/{key}/{id?}', 'frontendElementSlugCheck')->name('sections.element.slug.check');
            Route::get('frontend-element-seo/{key}/{id}', 'frontendSeo')->name('sections.element.seo');
            Route::post('frontend-element-seo-update/{key}/{id}', 'frontendSeoUpdate')->name('sections.element.seo.update');
            Route::post('remove/{id}', 'remove')->name('remove');
        });

        // Page Builder
        Route::controller('PageBuilderController')->group(function () {
            Route::get('manage-pages', 'managePages')->name('manage.pages');
            Route::get('manage-pages/check-slug/{id?}', 'checkSlug')->name('manage.pages.check.slug');
            Route::post('manage-pages', 'managePagesSave')->name('manage.pages.save');
            Route::post('manage-pages/update', 'managePagesUpdate')->name('manage.pages.update');
            Route::post('manage-pages/delete/{id}', 'managePagesDelete')->name('manage.pages.delete');
            Route::get('manage-section/{id}', 'manageSection')->name('manage.section');
            Route::post('manage-section/{id}', 'manageSectionUpdate')->name('manage.section.update');

            Route::get('manage-seo/{id}', 'manageSeo')->name('manage.pages.seo');
            Route::post('manage-seo/{id}', 'manageSeoStore')->name('manage.pages.seo.store');
        });
    });
});
