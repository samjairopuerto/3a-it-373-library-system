<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100|unique:categories,name']);
        Category::create($data);

        return back()->with('success', 'Category added.');
    }

    public function destroy(Category $category)
    {
        // Books keep existing, but refuse so nobody loses their category by accident.
        if ($category->books()->exists()) {
            return back()->with('error', 'Move or remove the books in this category first.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
