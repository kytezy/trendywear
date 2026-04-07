<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        // Get date ranges
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();
        $last30Days = Carbon::now()->subDays(30);

        // Stats
        $stats = [
            'totalOrders' => Order::count(),
            'totalProducts' => Product::count(),
            'totalUsers' => User::count(),
            'totalCategories' => Category::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'processingOrders' => Order::where('status', 'processing')->count(),
            'completedOrders' => Order::where('status', 'delivered')->count(),
            'totalRevenue' => Order::where('payment_status', 'paid')->sum('total'),
            'todayRevenue' => Order::where('payment_status', 'paid')
                ->whereDate('ordered_at', $today)
                ->sum('total'),
            'weekRevenue' => Order::where('payment_status', 'paid')
                ->where('ordered_at', '>=', $thisWeek)
                ->sum('total'),
            'monthRevenue' => Order::where('payment_status', 'paid')
                ->where('ordered_at', '>=', $thisMonth)
                ->sum('total'),
        ];

        // Recent orders
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Top selling products
        $topProducts = DB::table('order_items')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(price * quantity) as total_revenue'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $product = Product::find($item->product_id);
                $item->product_name = $product ? $product->name : 'Unknown';
                return $item;
            });

        // Monthly revenue for chart (last 12 months)
        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->where('ordered_at', '>=', Carbon::now()->subMonths(12))
            ->select(
                DB::raw('MONTH(ordered_at) as month'),
                DB::raw('YEAR(ordered_at) as year'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as orders_count')
            )
            ->groupBy('month', 'year')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // New users in last 30 days
        $newUsers = User::where('created_at', '>=', $last30Days)->count();

        // Low stock products
        $lowStockProducts = Product::where('stock_quantity', '<=', 10)
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity')
            ->take(5)
            ->get();

        // Out of stock products
        $outOfStockProducts = Product::where('stock_quantity', 0)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'topProducts',
            'monthlyRevenue',
            'ordersByStatus',
            'newUsers',
            'lowStockProducts',
            'outOfStockProducts'
        ));
    }
}
