<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Shipped</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #333; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .email-wrapper { background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .email-header { background-color: #10b981; color: white; padding: 30px; text-align: center; }
        .email-header h1 { font-size: 24px; margin-bottom: 10px; }
        .email-body { padding: 30px; }
        .tracking-box { background-color: #f0fdf4; border: 1px solid #10b981; padding: 15px; border-radius: 6px; margin-bottom: 25px; }
        .order-items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .order-items th { text-align: left; padding: 10px; background-color: #f8f9fa; font-size: 12px; text-transform: uppercase; color: #666; }
        .order-items td { padding: 12px 10px; border-bottom: 1px solid #eee; }
        .product-image { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; background: #eee; }
        .totals { width: 100%; max-width: 300px; margin-left: auto; }
        .totals td { padding: 6px 0; }
        .totals .label { color: #666; }
        .totals .value { text-align: right; font-weight: 500; }
        .total-row td { border-top: 2px solid #333; padding-top: 12px; font-size: 18px; }
        .shipping-address { background-color: #f8f9fa; padding: 15px; border-radius: 6px; font-size: 14px; }
        .email-footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; background-color: #f43f5e; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container">
        <div class="email-wrapper">
            <div class="email-header">
                <h1>Your Order Has Been Shipped! 📦</h1>
                <p>Your order is on its way to you.</p>
            </div>
            <div class="email-body">
                <p style="margin-bottom: 20px;">Hi {{ $order->user->name }},</p>
                <p style="margin-bottom: 25px;">Great news! Your order has been shipped and is on its way to you.</p>
                
                @if($trackingNumber)
                <div class="tracking-box">
                    <strong>Tracking Number:</strong> {{ $trackingNumber }}
                    @if($carrier)<br><strong>Carrier:</strong> {{ $carrier }}@endif
                </div>
                @endif
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                    <strong>Order:</strong> {{ $order->order_number }}<br>
                    <strong>Shipped Date:</strong> {{ $order->shipped_at->format('M d, Y') }}
                </div>
                
                <h2 style="font-size: 16px; margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 8px;">Items Shipped</h2>
                <table class="order-items">
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th style="text-align:right;">Total</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    @if($item->product && $item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="product-image">
                                    @else
                                    <div class="product-image"></div>
                                    @endif
                                    <span>{{ $item->product_name }}</span>
                                </div>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td style="text-align:right;">${{ number_format($item->quantity * $item->price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="totals">
                    <table>
                        <tr><td class="label">Subtotal</td><td class="value">${{ number_format($order->subtotal, 2) }}</td></tr>
                        @if($order->discount_amount > 0)<tr><td class="label">Discount</td><td class="value" style="color:#10b981;">-${{ number_format($order->discount_amount, 2) }}</td></tr>@endif
                        <tr><td class="label">Shipping</td><td class="value">{{ $order->shipping_cost > 0 ? '$' . number_format($order->shipping_cost, 2) : 'Free' }}</td></tr>
                        <tr><td class="label">Tax</td><td class="value">${{ number_format($order->tax_amount, 2) }}</td></tr>
                        <tr class="total-row"><td class="label">Total</td><td class="value">${{ number_format($order->total, 2) }}</td></tr>
                    </table>
                </div>
                
                @if($order->shippingAddress)
                <div style="margin-top: 25px;">
                    <h2 style="font-size: 16px; margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 8px;">Shipping Address</h2>
                    <div class="shipping-address">
                        {{ $order->shippingAddress->name }}<br>
                        {{ $order->shippingAddress->address_line1 }}<br>
                        @if($order->shippingAddress->address_line2){{ $order->shippingAddress->address_line2 }}<br>@endif
                        {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}
                    </div>
                </div>
                @endif
                
                <div style="text-align: center; margin-top: 30px;">
                    <a href="{{ route('orders.show', $order->id) }}" class="btn">View Order Details</a>
                </div>
            </div>
            <div class="email-footer">
                <p>Thank you for shopping with <strong>TrendyWear</strong>!</p>
                <p style="margin-top:10px;">
                    <a href="{{ route('contact') }}" style="color:#f43f5e;">Contact us</a> | 
                    <a href="{{ route('orders.index') }}" style="color:#f43f5e;">View your orders</a>
                </p>
                <p style="margin-top:15px;opacity:0.7;">&copy; {{ date('Y') }} TrendyWear. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
