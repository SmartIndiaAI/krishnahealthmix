<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 0; background-color: #fbf9f4; }
        .container { max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 40px; overflow: hidden; border: 1px solid #eee; }
        .header { background-color: #154c2a; color: white; padding: 60px 40px; text-align: center; }
        .failed-header { background-color: #991b1b; }
        .header h1 { margin: 0; font-size: 32px; font-weight: 900; letter-spacing: -1px; }
        .header p { margin: 10px 0 0; opacity: 0.8; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; }
        .content { padding: 40px; line-height: 1.6; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th { text-align: left; padding: 12px; border-bottom: 2px solid #fbf9f4; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #999; }
        .table td { padding: 12px; border-bottom: 1px solid #fbf9f4; font-size: 14px; }
        .total { font-weight: 900; font-size: 20px; color: #154c2a; }
        .failed-total { color: #991b1b; }
        .footer { padding: 40px; text-align: center; background-color: #fbf9f4; font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 2px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $isFailed ? 'failed-header' : '' }}">
            <p>KRISHNA HEALTH MIX SYSTEMS</p>
            <h1>{{ $isFailed ? 'TRANSACTION FAILED' : 'ORDER CONFIRMED' }}</h1>
            <p>ORDER IDENTITY: #{{ $order->id }}</p>
        </div>
        
        <div class="content">
            <p>Hello {{ $order->name }},</p>
            
            @if($isFailed)
                <p>We're writing to inform you that your recent transaction attempt was unsuccessful. If any funds were deducted, they will be automatically reversed via our gateway.</p>
            @else
                <p>Great news! Your investment in health has been confirmed. We're now preparing your premium ancient blend for shipment.</p>
            @endif
            
            <h3 style="margin-top: 40px; font-size: 14px; font-weight: 900; color: #154c2a; text-transform: uppercase; letter-spacing: 1px;">Transaction Overview</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product Unit</th>
                        <th>Qty</th>
                        <th>Yield</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td style="font-weight: 700;">{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ $item->price * $item->quantity }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="margin-top: 30px; text-align: right;">
                <p style="margin: 0; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #999;">Final Commitment</p>
                <h2 class="total {{ $isFailed ? 'failed-total' : '' }}">₹{{ $order->total }}</h2>
            </div>

            @if($isAdmin)
                <div style="margin-top: 50px; padding: 20px; background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 8px;">
                    <p style="margin: 0; font-size: 10px; font-weight: 900; color: #f59e0b; text-transform: uppercase; letter-spacing: 1px;">Admin Directive</p>
                    <p style="margin: 10px 0 0; font-size: 12px;">This is an automated alert for your intelligence logs. Customer details: {{ $order->email }} | {{ $order->phone }}.</p>
                </div>
            @endif
        </div>
        
        <div class="footer">
            &copy; 2026 Krishna Health Mix Wellness Hub
        </div>
    </div>
</body>
</html>
