<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .header { display: flex; justify-content: space-between; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f5f5f5; }
        .totals { width: 40%; float: right; margin-top: 16px; }
        .totals td { border: none; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="title">Invoice</div>
            <div>#{{ $order->order_number }}</div>
            <div>Date: {{ $order->created_at->format('Y-m-d H:i') }}</div>
        </div>
        <div>
            <div><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
            <div><strong>Payment:</strong> {{ ucfirst($order->payment_status) }}</div>
        </div>
    </div>

    <div>
        <strong>Customer</strong><br>
        {{ $order->customer_name }}<br>
        {{ $order->customer_phone }}<br>
        {{ $order->customer_email }}
        @if(is_array($order->shipping_address))
            <br>
            {{ data_get($order->shipping_address, 'line1') }}
            {{ data_get($order->shipping_address, 'ward') }}
            {{ data_get($order->shipping_address, 'district') }}
            {{ data_get($order->shipping_address, 'province') }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>SKU</th>
                <th class="right">Qty</th>
                <th class="right">Unit</th>
                <th class="right">Tax</th>
                <th class="right">Discount</th>
                <th class="right">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->sku }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ number_format($item->tax_total, 2) }}</td>
                    <td class="right">{{ number_format($item->discount_total, 2) }}</td>
                    <td class="right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="right">Subtotal:</td>
            <td class="right">{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="right">Tax:</td>
            <td class="right">{{ number_format($order->tax_total, 2) }}</td>
        </tr>
        <tr>
            <td class="right">Shipping:</td>
            <td class="right">{{ number_format($order->shipping_total, 2) }}</td>
        </tr>
        <tr>
            <td class="right">Discount:</td>
            <td class="right">{{ number_format($order->discount_total, 2) }}</td>
        </tr>
        <tr>
            <td class="right"><strong>Grand Total:</strong></td>
            <td class="right"><strong>{{ number_format($order->grand_total, 2) }}</strong></td>
        </tr>
    </table>
</body>
</html>

