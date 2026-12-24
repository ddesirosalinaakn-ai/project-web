<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])->sum('total'),
            'online_orders' => Order::where('type', 'online')->count(),
            'offline_orders' => Order::where('type', 'offline')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->limit(6)->get();
        $lowStock = Product::where('stock', '<', 5)->orderBy('stock')->get();
        $topProducts = Product::orderByDesc('sold')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock', 'topProducts'));
    }
}
