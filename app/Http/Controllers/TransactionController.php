<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('item')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::all();
        return view('transactions.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id'=>'required|exists:items,id',
            'type'=>'required|in:in,out',
            'quantity'=>'required|integer|min:1',
            'date'=>'required|date',
        ]);

        Transaction::create($request->all());

        // Update stock
        $item = Item::find($request->item_id);
        if($request->type=='in'){
            $item->stock += $request->quantity;
        } else {
            $item->stock -= $request->quantity;
        }
        $item->save();

        return redirect()->route('transactions.index')->with('success','Transaction added');
    }

    public function edit(Transaction $transaction)
    {
        if(Auth::user()->role != 'admin') abort(403,'Unauthorized');
        $items = Item::all();
        return view('transactions.edit', compact('transaction','items'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if(Auth::user()->role != 'admin') abort(403,'Unauthorized');

        $request->validate([
            'item_id'=>'required|exists:items,id',
            'type'=>'required|in:in,out',
            'quantity'=>'required|integer|min:1',
            'date'=>'required|date',
        ]);

        $transaction->update($request->all());
        return redirect()->route('transactions.index')->with('success','Transaction updated');
    }

    public function destroy(Transaction $transaction)
    {
        if(Auth::user()->role != 'admin') abort(403,'Unauthorized');
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success','Transaction deleted');
    }
}
