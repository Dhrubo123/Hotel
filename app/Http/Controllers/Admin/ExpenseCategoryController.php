<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $pageTitle = 'Expense Categories';
        $categories = ExpenseCategory::latest()
            ->paginate(getPaginate());

        return view('admin.expense.categories', compact('pageTitle', 'categories'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        if ($id) {
            $category = ExpenseCategory::findOrFail($id);
            $message = 'Category updated successfully';
        } else {
            $category = new ExpenseCategory();
            $message = 'Category added successfully';
        }

        $category->name = $request->name;
        $category->save();

        return back()->withNotify(['success', $message]);
    }
}
