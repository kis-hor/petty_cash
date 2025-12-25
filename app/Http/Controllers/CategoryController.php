<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // List all categories for logged-in company
    public function index()
    {
        $company_id = Auth::user()->company_id;

        $categories = Category::where('company_id', $company_id)
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    // Show form to create a new category
    public function create()
    {
        return view('categories.create');
    }

    // Store new category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:debit,credit,both',
        ]);

        $company_id = Auth::user()->company_id;

        Category::create([
            'company_id' => $company_id,
            'name' => $request->name,
            'type' => $request->type,
            'is_active' => 1,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }

    // Show form to edit a category
    public function edit(Category $category)
    {
        $this->authorizeCompany($category);
        return view('categories.edit', compact('category'));
    }

    // Update a category
    public function update(Request $request, Category $category)
    {
        $this->authorizeCompany($category);

        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:debit,credit,both',
        ]);

        $category->update([
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    // Soft delete a category
    public function destroy(Category $category)
    {
        $this->authorizeCompany($category);
        $category->is_active = 0;
        $category->save();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    // Ensure category belongs to logged-in company
    private function authorizeCompany(Category $category)
    {
        if ($category->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
