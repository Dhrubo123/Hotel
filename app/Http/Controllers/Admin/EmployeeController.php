<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Salary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class EmployeeController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Employees';
        $employees = Employee::with('department')
            ->latest()
            ->paginate(getPaginate());

        $departments = Department::get();

        return view('admin.employee.index', compact('pageTitle', 'employees', 'departments'));
    }

    public function save(Request $request, $id = 0)
    {
        $validated = $request->validate([
            'department_id' => 'required|integer',
            'name'          => 'required|string|max:255',
            'mobile'        => 'required|string|max:40',
            'salary'        => 'required|numeric|min:0',
            'nationality'   => 'nullable|string|max:100',
            'passport_number' => 'nullable|string|max:100',
            'employee_id_no' => 'nullable|string|max:100',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($id) {
            $employee = Employee::findOrFail($id);
            $message = 'Employee updated successfully';
        } else {
            $employee = new Employee();
            $message = 'Employee added successfully';
        }

        // if ($request->hasFile('image')) {
        //     $employee->image = fileUploader($request->image, getFilePath('employee'), getFileSize('employee'), $employee->image);
        // }
        if ($request->hasFile('image')) {
            // Logic to delete old photo and upload new one
            $path = public_path('uploads/employee');
            if ($id && $employee->image && file_exists($path . '/' . $employee->image)) {
                unlink($path . '/' . $employee->image);
            }
            $img = $request->file('image');
            $name = time() . '_' . uniqid() . '.' . $img->getClientOriginalExtension();
            $img->move($path, $name);
            $employee->image = $name;
        }

        $employee->department_id = $request->department_id;
        $employee->name          = $request->name;
        $employee->mobile        = $request->mobile;
        $employee->date          = $request->date;
        $employee->emirates_id           = $request->emirates_id;
        $employee->salary        = $request->salary;
        $employee->forceFill(Arr::only($validated, ['nationality', 'passport_number', 'employee_id_no']));
        $employee->save();
        $payrollDate = $request->date ? Carbon::parse($request->date) : Carbon::now();

        $salary = new Salary();
        $salary->employee_id = $id ? $id : $employee->id;
        $salary->amount      = $request->salary;
        $salary->month       = $payrollDate->format('n');        // Returns numeric month integer (e.g., 5 for May)
        $salary->year        = $payrollDate->format('Y');
        $salary->date        = Carbon::now();

        $salary->created_by        = auth()->guard('admin')->id();
        $salary->save();


        return back()->withNotify(['success', $message]);
    }
}
