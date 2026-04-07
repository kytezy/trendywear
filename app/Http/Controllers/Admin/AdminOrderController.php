<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request): View
    {
        $query = Order::with('user');

        // Search by order number or customer name/email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('ordered_at', '>=', Carbon::parse($request->date_from));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('ordered_at', '<=', Carbon::parse($request->date_to));
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('ordered_at', 'asc');
                break;
            case 'status':
                $query->orderBy('status', 'asc');
                break;
            case 'total_asc':
                $query->orderBy('total', 'asc');
                break;
            case 'total_desc':
                $query->orderBy('total', 'desc');
                break;
            default:
                $query->orderBy('ordered_at', 'desc');
        }

        $orders = $query->paginate(20)->appends($request->query());

        // Stats for filters
        $statusCounts = Order::select('status', \DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        $paymentStatusCounts = Order::select('payment_status', \DB::raw('COUNT(*) as count'))
            ->groupBy('payment_status')
            ->get()
            ->pluck('count', 'payment_status')
            ->toArray();

        return view('admin.orders.index', compact('orders', 'statusCounts', 'paymentStatusCounts'));
    }

    /**
     * Display order details.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'items.product', 'shippingAddress', 'billingAddress']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        // Validate status transitions
        $allowedTransitions = [
            'pending' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => [],
            'cancelled' => [],
        ];

        if (!in_array($newStatus, $allowedTransitions[$oldStatus])) {
            return back()->with('error', "Cannot change status from {$oldStatus} to {$newStatus}.");
        }

        $order->update(['status' => $newStatus]);

        // Set timestamps based on status
        if ($newStatus === 'shipped' && !$order->shipped_at) {
            $order->update(['shipped_at' => now()]);
        }
        if ($newStatus === 'delivered' && !$order->delivered_at) {
            $order->update(['delivered_at' => now()]);
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Order status updated from {$oldStatus} to {$newStatus}.");
    }

    /**
     * Update payment status.
     */
    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);

        $oldStatus = $order->payment_status;
        $newStatus = $validated['payment_status'];

        $order->update(['payment_status' => $newStatus]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Payment status updated from {$oldStatus} to {$newStatus}.");
    }

    /**
     * Cancel order.
     */
    public function cancel(Order $order): RedirectResponse
    {
        if (!$order->canBeCancelled()) {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order has been cancelled.');
    }

    /**
     * Bulk update order status.
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $count = Order::whereIn('id', $validated['order_ids'])
            ->whereIn('status', ['pending', 'processing'])
            ->update(['status' => $validated['status']]);

        return redirect()->route('admin.orders.index')
            ->with('success', "Updated {$count} orders to {$validated['status']}.");
    }

    /**
     * Get order statistics.
     */
    public function statistics(): View
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();
        $last30Days = Carbon::now()->subDays(30);

        $stats = [
            'todayOrders' => Order::whereDate('ordered_at', $today)->count(),
            'todayRevenue' => Order::where('payment_status', 'paid')
                ->whereDate('ordered_at', $today)
                ->sum('total'),
            'weekOrders' => Order::where('ordered_at', '>=', $thisWeek)->count(),
            'weekRevenue' => Order::where('payment_status', 'paid')
                ->where('ordered_at', '>=', $thisWeek)
                ->sum('total'),
            'monthOrders' => Order::where('ordered_at', '>=', $thisMonth)->count(),
            'monthRevenue' => Order::where('payment_status', 'paid')
                ->where('ordered_at', '>=', $thisMonth)
                ->sum('total'),
            'totalOrders' => Order::count(),
            'totalRevenue' => Order::where('payment_status', 'paid')->sum('total'),
        ];

        // Pending orders
        $pendingOrders = Order::where('status', 'pending')
            ->orderBy('ordered_at')
            ->take(10)
            ->get();

        return view('admin.orders.statistics', compact('stats', 'pendingOrders'));
    }
}
