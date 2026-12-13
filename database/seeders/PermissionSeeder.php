<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('permission_role')->truncate();
        DB::table('permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $permissions = [
            // --- System & Dashboard ---
            ['id' => 1, 'name' => 'Dashboard', 'group' => 'AdminController', 'code' => 'admin.dashboard'],
            ['id' => 2, 'name' => 'Notifications', 'group' => 'AdminController', 'code' => 'admin.notifications'],
            ['id' => 3, 'name' => 'Read Notification', 'group' => 'AdminController', 'code' => 'admin.notification.read'],
            ['id' => 4, 'name' => 'Read All Notifications', 'group' => 'AdminController', 'code' => 'admin.notifications.read.all'],
            ['id' => 153, 'name' => 'System Setting', 'group' => 'GeneralSettingController', 'code' => 'admin.setting.system'],
            ['id' => 154, 'name' => 'General Setting', 'group' => 'GeneralSettingController', 'code' => 'admin.setting.general'],
            ['id' => 196, 'name' => 'System Info', 'group' => 'SystemController', 'code' => 'admin.system.info'],

            // --- Manage Staff (Actors) ---
            ['id' => 10, 'name' => 'All Staff', 'group' => 'StaffController', 'code' => 'admin.staff.index'],
            ['id' => 11, 'name' => 'Save Staff', 'group' => 'StaffController', 'code' => 'admin.staff.save'],
            ['id' => 12, 'name' => 'Update Staff Status', 'group' => 'StaffController', 'code' => 'admin.staff.status'],
            ['id' => 14, 'name' => 'Roles', 'group' => 'RolesController', 'code' => 'admin.roles.index'],
            ['id' => 17, 'name' => 'Save Role', 'group' => 'RolesController', 'code' => 'admin.roles.save'],

            // --- Manage Buildings (Property Management) ---
            ['id' => 200, 'name' => 'All Buildings', 'group' => 'BuildingController', 'code' => 'admin.hotel.building.all'],
            ['id' => 201, 'name' => 'Owners', 'group' => 'OwnerController', 'code' => 'admin.hotel.owner.all'],
            ['id' => 202, 'name' => 'Agents', 'group' => 'AgentController', 'code' => 'admin.hotel.agent.all'],
            ['id' => 203, 'name' => 'Tenants', 'group' => 'TenantController', 'code' => 'admin.hotel.tenant.all'],
            ['id' => 204, 'name' => 'Flat/Unit List', 'group' => 'RoomController', 'code' => 'admin.hotel.room.all'],
            ['id' => 205, 'name' => 'Partitions', 'group' => 'PartitionController', 'code' => 'admin.hotel.partition.all'],

            // --- Manage Bookings ---
            ['id' => 210, 'name' => 'Book Room', 'group' => 'BookingController', 'code' => 'admin.booking.room'],
            ['id' => 211, 'name' => 'Booking Reports', 'group' => 'BookingController', 'code' => 'admin.booking.reports'],
            ['id' => 212, 'name' => 'Book Calendar', 'group' => 'BookRoomController', 'code' => 'admin.booking.room_calender'],

            // --- Employees ---
            ['id' => 220, 'name' => 'Departments', 'group' => 'DepartmentController', 'code' => 'admin.employee.department.index'],
            ['id' => 221, 'name' => 'All Employees', 'group' => 'EmployeeController', 'code' => 'admin.employee.index'],

            // --- Expenses ---
            ['id' => 230, 'name' => 'Expense Category', 'group' => 'ExpenseCategoryController', 'code' => 'admin.expense.category.index'],
            ['id' => 231, 'name' => 'Expenses List', 'group' => 'ExpenseController', 'code' => 'admin.expense.index'],

            // --- Maintenance ---
            ['id' => 240, 'name' => 'Maintenance Charges', 'group' => 'MaintenanceController', 'code' => 'admin.hotel.maintenance.charge.all'],
            ['id' => 241, 'name' => 'Maintenance Categories', 'group' => 'MaintenanceController', 'code' => 'admin.hotel.maintenance.category.all'],
            ['id' => 242, 'name' => 'Maintenance Requests', 'group' => 'MaintenanceController', 'code' => 'admin.hotel.maintenance.request.all'],

            // --- Accounts & Banks ---
            ['id' => 250, 'name' => 'Banks', 'group' => 'BankController', 'code' => 'admin.bank.index'],
            ['id' => 251, 'name' => 'Tenant Payments', 'group' => 'AccountController', 'code' => 'admin.accounts.tenant.payments'],
            ['id' => 252, 'name' => 'Owner Payments', 'group' => 'AccountController', 'code' => 'admin.accounts.owner.payments'],
            ['id' => 253, 'name' => 'Tenant Ledger', 'group' => 'AccountController', 'code' => 'admin.accounts.tenant.ledger'],
            ['id' => 254, 'name' => 'Owner Ledger', 'group' => 'AccountController', 'code' => 'admin.accounts.owner.ledger'],
            ['id' => 255, 'name' => 'Cheques', 'group' => 'ChequeController', 'code' => 'admin.cheque.index'],
            // --- Accounts & Banks ---
            ['id' => 256, 'name' => 'Booking Profit Report', 'group' => 'ReportController', 'code' => 'admin.booking.profit'],
            ['id' => 257, 'name' => 'Profit Loss Report', 'group' => 'ReportController', 'code' => 'admin.profit_loss'],
            ['id' => 258, 'name' => 'Cash Bank Report', 'group' => 'ReportController', 'code' => 'admin.cash_bank'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['id' => $permission['id']],
                $permission
            );
        }
    }
}
