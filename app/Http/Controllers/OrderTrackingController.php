<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    /**
     * Display the order tracking form.
     */
    public function show(Request $request): View
    {
        $orderNumber = $request->get('order_number');
        $order = null;
        
        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)->first();
        }

        return view('orders.track', compact('order', 'orderNumber'));
    }

    /**
     * Track an order by order number and email.
     */
    public function track(Request $request): View
    {
        $request->validate([
            'order_number' => 'required|string',
            'email' => 'required|email',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->whereHas('user', function ($query) use ($request) {
                $query->where('email', $request->email);
            })
            ->with(['items.product', 'shippingAddress', 'billingAddress'])
            ->first();

        if (!$order) {
            return view('orders.track', [
                'orderNumber' => $request->order_number,
                'error' => 'Order not found. Please check your order number and email address.',
            ]);
        }

        return view('orders.track', compact('order'));
    }
}
