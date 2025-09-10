<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function index()
    {
        // Admin & Staff bisa lihat daftar
        $items = Item::with(['category','supplier'])->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Unauthorized');
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('items.create', compact('categories','suppliers'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Unauthorized');

        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        Item::create($request->all());
        return redirect()->route('items.index')->with('success','Item created.');
    }

    public function edit(Item $item)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Unauthorized');
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('items.edit', compact('item','categories','suppliers'));
    }

    public function update(Request $request, Item $item)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Unauthorized');

        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        $item->update($request->all());
        return redirect()->route('items.index')->with('success','Item updated.');
    }

    public function destroy(Item $item)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Unauthorized');
        $item->delete();
        return redirect()->route('items.index')->with('success','Item deleted.');
    }
}
