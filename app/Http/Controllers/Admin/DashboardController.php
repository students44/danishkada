<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'orderCount' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'userCount' => User::count(),
            'recentOrders' => Order::with(['user', 'address'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
