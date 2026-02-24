<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [  // sesuai Blade file
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::count(),
            'totalTransactions' => StockTransaction::count(),
            'latestTransactions' => StockTransaction::latest()->take(5)->get(),
        ]);
    }
}

