<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'today_sales' => (float) Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->sum('total'),
            'month_sales' => (float) Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->where('status', '!=', 'cancelled')->sum('total'),
            'total_sales' => (float) Order::where('status', '!=', 'cancelled')->sum('total'),
        ];

        $latestOrders = Order::with('items.product')->latest()->take(7)->get();
        $latestCustomers = Customer::latest()->take(10)->get();

        $chart = Order::where('created_at', '>=', now()->subDays(14)->startOfDay())
            ->where('status', '!=', 'cancelled')
            ->groupBy('d')
            ->orderBy('d')
            ->get([DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total) as sales')]);

        return view('admin.dashboard', compact('stats', 'latestOrders', 'latestCustomers', 'chart'));
    }
}
