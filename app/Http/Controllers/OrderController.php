<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * The order service instance.
     */
    protected OrderService $orderService;

    /**
     * Create a new controller instance.
     */
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display a listing of the user's orders.
     */
    public function index(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->orderBy('ordered_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, Order $order): View
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Display order by order number.
     */
    public function showByNumber(Request $request, string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        // Ensure user can only view their own orders
        if ($request->user()->id !== $order->user_id) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel an order.
     */
    public function cancel(Request $request, Order $order)
    {
        // Ensure user can only cancel their own orders
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $this->orderService->cancelOrder($order);
            
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Order cancelled successfully. Your payment will be refunded.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Update order status (for admin use).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
        ]);

        try {
            $this->orderService->updateOrderStatus($order, $request->status);
            
            return redirect()->back()
                ->with('success', 'Order status updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Update payment status (for admin use).
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_method' => 'nullable|in:cod,card,upi,netbanking,wallet',
        ]);

        try {
            $this->orderService->updatePaymentStatus(
                $order, 
                $request->payment_status,
                $request->payment_method
            );
            
            return redirect()->back()
                ->with('success', 'Payment status updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Get order tracking information.
     */
    public function track(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
        ]);

        $order = Order::where('order_number', $request->order_number)->first();

        if (!$order) {
            return redirect()->back()
                ->with('error', 'Order not found');
        }

        // If user is logged in, verify ownership
        if (Auth::check() && $order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('orders.track', compact('order'));
    }

    /**
     * Display order invoice.
     */
    public function invoice(Request $request, Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('orders.invoice', compact('order'));
    }
}
