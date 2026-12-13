<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RolesController extends Controller
{

    public function index()
    {
        $roles = Role::all();
        $pageTitle = "All Roles";
        return view('admin.roles.index', compact('roles', 'pageTitle'));
    }

    public function add()
    {
        $pageTitle = "Add New Role";
        $permissionGroups = Permission::all()->groupBy('group');
        return view('admin.roles.add', compact('pageTitle', 'permissionGroups'));
    }

    public function edit($id)
    {
        $pageTitle = "Edit Role";
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = $role->permissions()->pluck('permissions.id')->toArray();
        $permissionGroups = Permission::all()->groupBy('group');
        return view('admin.roles.add', compact('pageTitle', 'permissionGroups', 'role', 'permissions'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name'          => 'required|string',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'required|integer',
        ]);

        if (!$id) {
            $role = new Role();
            $notification = 'New role added successfully';
        } else {
            $role = Role::findOrFail($id);
            $notification = 'Role updated successfully';
        }

        $role->name = $request->name;
        $role->save();

        // If permissions is null/empty, sync([]) will remove all existing permissions
        $role->permissions()->sync($request->permissions ?? []);

        $notify[] = ['success', $notification];
        // Use the redirect logic compatible with your system
        return back()->withNotify($notify);
    }
}
