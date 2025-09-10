<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if($user->role == 'admin'){
            // Data summary untuk admin
            $data = [
                'totalUsers' => User::count(),
                'totalCategories' => Category::count(),
                'totalSuppliers' => Supplier::count(),
                'totalItems' => Item::count(),
                'totalTransactions' => Transaction::count()
            ];
        } else {
            // Data summary untuk staff
            $data = [
                'totalTransactions' => Transaction::where('user_id', $user->id)->count()
            ];
        }

        return view('dashboard.index', compact('data', 'user'));
    }
}
