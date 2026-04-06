<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { color: #154c2a; font-weight: bold; font-size: 24px; }
        .order-info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; }
        .total { font-weight: bold; font-size: 18px; color: #154c2a; }
        .footer { font-size: 12px; color: #999; margin-top: 30px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">KRISHNA HEALTH MIX</div>
            @if($isAdmin)
                <h1>New Order Received!</h1>
            @else
                <h1>Order Confirmed!</h1>
                <p>Hello {{ $order->name }}, thank you for your order.</p>
            @endif
        </div>

        <div class="order-info">
            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p><strong>Status:</strong> Paid</p>
            <p><strong>Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ $item->price }}</td>
                    <td>₹{{ $item->price * $item->quantity }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" align="right" class="total">Total:</td>
                    <td class="total">₹{{ $order->total }}</td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 20px;">
            <h3>Shipping Details:</h3>
            <p>{{ $order->name }}<br>
            {{ $order->address }}<br>
            {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}<br>
            Phone: {{ $order->phone }}</p>
        </div>

        <div class="footer">
            &copy; 2026 Krishna Health Mix. Stay Healthy!
        </div>
    </div>
</body>
</html>
