<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .email-wrapper {
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background-color: #e63946;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .email-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        .email-body {
            padding: 30px;
        }
        .order-number {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 25px;
        }
        .order-number span {
            font-weight: bold;
            color: #e63946;
            font-size: 18px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            font-size: 16px;
            color: #333;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }
        .order-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .order-items th {
            text-align: left;
            padding: 10px;
            background-color: #f8f9fa;
            font-size: 12px;
            text-transform: uppercase;
            color: #666;
        }
        .order-items td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
        }
        .order-items .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
        .order-items .product-name {
            font-weight: 500;
        }
        .order-items .product-details {
            font-size: 12px;
            color: #666;
        }
        .order-items .price {
            text-align: right;
            font-weight: 500;
        }
        .totals {
            width: 100%;
            max-width: 300px;
            margin-left: auto;
        }
        .totals table {
            width: 100%;
        }
        .totals td {
            padding: 8px 0;
        }
        .totals .label {
            color: #666;
        }
        .totals .value {
            text-align: right;
            font-weight: 500;
        }
        .totals .total-row td {
            border-top: 2px solid #333;
            padding-top: 12px;
            font-size: 18px;
        }
        .total-row .label, .total-row .value {
            font-weight: bold;
            color: #333;
        }
        .shipping-address {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            line-height: 1.8;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .email-footer a {
            color: #e63946;
            text-decoration: none;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            background-color: #28a745;
            color: white;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="email-wrapper">
            <!-- Header -->
            <div class="email-header">
                <h1>Thank You for Your Order!</h1>
                <p>Your order has been confirmed and is being processed.</p>
            </div>

            <!-- Body -->
            <div class="email-body">
                <!-- Order Number -->
                <div class="order-number">
                    <p style="margin-bottom: 5px; color: #666;">Order Number</p>
                    <span>{{ $order->order_number }}</span>
                </div>

                <!-- Order Status -->
                <div class="section">
                    <span class="status-badge">Order Status: {{ ucfirst($order->status) }}</span>
                </div>

                <!-- Order Items -->
                <div class="section">
                    <h2>Order Items</h2>
                    <table class="order-items">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th class="price">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        @if($item->product_image)
                                        <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="product-image">
                                        @else
                                        <div class="product-image" style="background-color: #eee;"></div>
                                        @endif
                                        <div>
                                            <div class="product-name">{{ $item->product_name }}</div>
                                            @if($item->product_sku)
                                            <div class="product-details">SKU: {{ $item->product_sku }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="price">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Order Totals -->
                <div class="section">
                    <div class="totals">
                        <table>
                            <tr>
                                <td class="label">Subtotal</td>
                                <td class="value">${{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="label">Shipping</td>
                                <td class="value">
                                    @if($order->shipping_cost > 0)
                                        ${{ number_format($order->shipping_cost, 2) }}
                                    @else
                                        <span style="color: #28a745;">Free</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="label">Tax</td>
                                <td class="value">${{ number_format($order->tax_amount, 2) }}</td>
                            </tr>
                            @if($order->discount_amount > 0)
                            <tr>
                                <td class="label">Discount</td>
                                <td class="value" style="color: #28a745;">-${{ number_format($order->discount_amount, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="total-row">
                                <td class="label">Total</td>
                                <td class="value">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Shipping Address -->
                @if($order->shippingAddress)
                <div class="section">
                    <h2>Shipping Address</h2>
                    <div class="shipping-address">
                        {{ $order->shippingAddress->name }}<br>
                        {{ $order->shippingAddress->address_line1 }}<br>
                        @if($order->shippingAddress->address_line2)
                            {{ $order->shippingAddress->address_line2 }}<br>
                        @endif
                        {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}<br>
                        {{ $order->shippingAddress->country }}
                    </div>
                </div>
                @endif

                <!-- Payment Information -->
                <div class="section">
                    <h2>Payment Information</h2>
                    <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <p>Thank you for shopping with <strong>TrendyWear</strong>!</p>
                <p style="margin-top: 10px;">
                    Need help? <a href="{{ route('contact') }}">Contact us</a> | 
                    <a href="{{ route('orders.index') }}">View your orders</a>
                </p>
                <p style="margin-top: 15px; opacity: 0.7;">
                    &copy; {{ date('Y') }} TrendyWear. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
