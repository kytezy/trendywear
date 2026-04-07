<?php

namespace App\Services;

use App\Mail\OrderConfirmed;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OrderService
{
    /**
     * Default shipping cost.
     */
    const DEFAULT_SHIPPING_COST = 0; // Free shipping

    /**
     * Tax rate (percentage).
     */
    const TAX_RATE = 8; // 8% tax

    /**
     * Process a new order.
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            // Get cart items
            $cartService = app(CartService::class);
            $cartItems = $cartService->items();

            if (empty($cartItems)) {
                throw new \Exception('Cart is empty');
            }

            // Calculate order totals
            $totals = $this->calculateTotals($cartItems, $data);

            // Create or get shipping address
            $shippingAddress = $this->getOrCreateAddress($data['shipping'], $data['user']->id, 'shipping');

            // Create or get billing address (use shipping if not provided)
            $billingAddress = isset($data['billing']) && !empty($data['billing'])
                ? $this->getOrCreateAddress($data['billing'], $data['user']->id, 'billing')
                : $shippingAddress;

            // Create the order
            $order = Order::create([
                'user_id' => $data['user']->id,
                'shipping_address_id' => $shippingAddress->id,
                'billing_address_id' => $billingAddress->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $data['payment_method'] ?? 'cod',
                'subtotal' => $totals['subtotal'],
                'shipping_cost' => $totals['shipping'],
                'tax_amount' => $totals['tax'],
                'discount_amount' => $totals['discount'],
                'total' => $totals['total'],
                'coupon_code' => $data['coupon_code'] ?? null,
                'notes' => $data['notes'] ?? null,
                'ordered_at' => now(),
            ]);

            // Create order items and deduct stock
            foreach ($cartItems as $item) {
                $this->createOrderItem($order, $item);
                $this->deductProductStock($item['id'], $item['quantity']);
            }

            // Clear the cart after successful order
            $cartService->clear();

            // Send confirmation email
            try {
                Mail::to($data['user']->email)->send(new OrderConfirmed($order));
            } catch (\Exception $e) {
                Log::error('Failed to send order confirmation email: ' . $e->getMessage());
            }

            return $order;
        });
    }

    /**
     * Get or create an address.
     */
    protected function getOrCreateAddress(array $addressData, int $userId, string $type): Address
    {
        // Check if address with same details exists
        $address = Address::where('user_id', $userId)
            ->where('address_type', $type)
            ->where('address_line1', $addressData['address_line1'] ?? $addressData['address'] ?? null)
            ->where('city', $addressData['city'] ?? null)
            ->first();

        if ($address) {
            return $address;
        }

        // Create new address
        return Address::create([
            'user_id' => $userId,
            'name' => $addressData['first_name'] . ' ' . $addressData['last_name'],
            'phone' => $addressData['phone'] ?? null,
            'address_line1' => $addressData['address_line1'] ?? $addressData['address'] ?? null,
            'address_line2' => $addressData['address_line2'] ?? null,
            'city' => $addressData['city'] ?? null,
            'state' => $addressData['state'] ?? null,
            'postal_code' => $addressData['postal_code'] ?? $addressData['zip'] ?? null,
            'country' => $addressData['country'] ?? 'United States',
            'address_type' => $type,
            'is_default' => $type === 'shipping' ? Address::where('user_id', $userId)->count() === 0 : false,
        ]);
    }

    /**
     * Calculate order totals.
     */
    protected function calculateTotals(array $cartItems, array $data): array
    {
        $subtotal = 0;

        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Calculate shipping (free over $100)
        $shipping = $subtotal >= 100 ? self::DEFAULT_SHIPPING_COST : 9.99;

        // Calculate tax
        $tax = round($subtotal * (self::TAX_RATE / 100), 2);

        // Calculate discount (if coupon applied)
        $discount = $this->calculateDiscount($subtotal, $data['coupon_code'] ?? null);

        // Calculate total
        $total = $subtotal + $shipping + $tax - $discount;

        return [
            'subtotal' => round($subtotal, 2),
            'shipping' => round($shipping, 2),
            'tax' => round($tax, 2),
            'discount' => round($discount, 2),
            'total' => round(max($total, 0), 2),
        ];
    }

    /**
     * Calculate discount based on coupon code.
     */
    protected function calculateDiscount(float $subtotal, ?string $couponCode): float
    {
        if (!$couponCode) {
            return 0;
        }

        // Example coupon logic - can be expanded
        $coupons = [
            'WELCOME10' => 10, // 10% off
            'SAVE20' => 20,    // 20% off
            'FLAT50' => 50,   // $50 flat off
        ];

        $couponCode = strtoupper($couponCode);

        if (isset($coupons[$couponCode])) {
            $discount = $coupons[$couponCode];

            // Check if it's percentage or fixed
            if ($discount <= 100) {
                return round($subtotal * ($discount / 100), 2);
            } else {
                return min($discount, $subtotal);
            }
        }

        return 0;
    }

    /**
     * Create an order item.
     */
    protected function createOrderItem(Order $order, array $item): OrderItem
    {
        $product = Product::find($item['id']);
        $price = $item['price'];
        $quantity = $item['quantity'];

        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['id'],
            'product_name' => $item['name'],
            'product_sku' => $product?->sku ?? null,
            'product_image' => $item['image'] ?? null,
            'price' => $price,
            'sale_price' => $product?->sale_price ?? null,
            'quantity' => $quantity,
            'subtotal' => $price * $quantity,
        ]);
    }

    /**
     * Deduct product stock.
     */
    protected function deductProductStock(int $productId, int $quantity): void
    {
        $product = Product::find($productId);

        if (!$product) {
            throw new \Exception("Product not found: {$productId}");
        }

        if ($product->stock_quantity < $quantity) {
            throw new \Exception("Insufficient stock for product: {$product->name}");
        }

        $product->decrement('stock_quantity', $quantity);
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Order $order, string $status): Order
    {
        $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'];

        if (!in_array($status, $validStatuses)) {
            throw new \Exception("Invalid order status: {$status}");
        }

        $updateData = ['status' => $status];

        // Set timestamps based on status
        switch ($status) {
            case 'shipped':
                $updateData['shipped_at'] = now();
                break;
            case 'delivered':
                $updateData['delivered_at'] = now();
                break;
            case 'paid':
                $updateData['payment_status'] = 'paid';
                break;
            case 'cancelled':
                // Restore stock when order is cancelled
                $this->restoreStock($order);
                break;
        }

        $order->update($updateData);

        return $order->fresh();
    }

    /**
     * Update payment status.
     */
    public function updatePaymentStatus(Order $order, string $status, ?string $paymentMethod = null): Order
    {
        $validStatuses = ['pending', 'paid', 'failed', 'refunded'];

        if (!in_array($status, $validStatuses)) {
            throw new \Exception("Invalid payment status: {$status}");
        }

        $updateData = ['payment_status' => $status];

        if ($paymentMethod) {
            $updateData['payment_method'] = $paymentMethod;
        }

        // If payment successful, update order status to processing
        if ($status === 'paid') {
            $updateData['status'] = 'processing';
        }

        $order->update($updateData);

        return $order->fresh();
    }

    /**
     * Cancel an order.
     */
    public function cancelOrder(Order $order): Order
    {
        if (!$order->canBeCancelled()) {
            throw new \Exception('Order cannot be cancelled');
        }

        // Restore stock
        $this->restoreStock($order);

        // Update status
        $order->update([
            'status' => 'cancelled',
            'payment_status' => 'refunded',
        ]);

        return $order->fresh();
    }

    /**
     * Restore product stock when order is cancelled.
     */
    protected function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
        }
    }

    /**
     * Get order by order number.
     */
    public function getOrderByNumber(string $orderNumber): ?Order
    {
        return Order::where('order_number', $orderNumber)->first();
    }

    /**
     * Calculate shipping cost based on cart total.
     */
    public function calculateShipping(float $subtotal): float
    {
        // Free shipping for orders over $100
        if ($subtotal >= 100) {
            return self::DEFAULT_SHIPPING_COST;
        }

        return 9.99; // Standard shipping cost
    }

    /**
     * Calculate tax amount.
     */
    public function calculateTax(float $subtotal): float
    {
        return round($subtotal * (self::TAX_RATE / 100), 2);
    }
}
