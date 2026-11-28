<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'productCount' => Product::where('is_active', true)->count(),
            'customerCount' => Customer::count(),
            'staffCount' => User::count(),
            'salesCount' => Sale::count(),
            'recentSales' => Sale::with(['product', 'customer', 'staff'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
