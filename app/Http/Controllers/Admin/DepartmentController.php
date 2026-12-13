<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $pageTitle = 'Employee Departments';
        $departments = Department::latest()
            ->paginate(getPaginate());

        return view('admin.employee.departments', compact('pageTitle', 'departments'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        if ($id) {
            $department = Department::findOrFail($id);
            $message = 'Department updated successfully';
        } else {
            $department = new Department();
            $message = 'Department added successfully';
        }

        $department->name = $request->name;
        $department->save();

        return back()->withNotify(['success', $message]);
    }
}
