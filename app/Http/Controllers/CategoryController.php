<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        // Admin & Staff bisa akses list
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        if(Auth::user()->role !== 'admin') abort(403,'Unauthorized');
        return view('categories.create');
    }

    public function store(Request $request)
    {
        if(Auth::user()->role !== 'admin') abort(403,'Unauthorized');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create($request->all());
        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        if(Auth::user()->role !== 'admin') abort(403,'Unauthorized');
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        if(Auth::user()->role !== 'admin') abort(403,'Unauthorized');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($request->all());
        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        if(Auth::user()->role !== 'admin') abort(403,'Unauthorized');

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
