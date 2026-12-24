<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|max:100|unique:categories']));

        return back()->with('success', 'Category added.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate(['name' => "required|max:100|unique:categories,name,{$category->id}"]));

        return back()->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        // Deleted (hidden) products still point to their category
        if ($category->products()->withTrashed()->exists()) {
            return back()->withErrors(['name' => 'This category is used by products.']);
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
