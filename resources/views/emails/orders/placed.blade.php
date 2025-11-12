<x-mail::message>
# Cảm ơn bạn đã đặt hàng

Xin chào {{ $order->customer_name }},

Đơn hàng của bạn đã được ghi nhận với mã: **{{ $order->order_number }}**.

## Tóm tắt đơn hàng
- Ngày đặt: {{ optional($order->created_at)->format('d/m/Y H:i') }}
- Tổng cộng: {{ number_format($order->grand_total, 0, ',', '.') }} đ
- Trạng thái: {{ $order->status }}
- Thanh toán: {{ $order->payment_status }} ({{ strtoupper($order->payment_method) }})

@component('mail::table')
| Sản phẩm | SL | Đơn giá | Thành tiền |
|:--|:--:|--:|--:|
@foreach($order->items as $it)
| {{ $it->product_name }} ({{ $it->sku }}) | {{ $it->quantity }} | {{ number_format($it->unit_price,0,',','.') }} đ | {{ number_format(($it->line_total ?? $it->unit_price * $it->quantity),0,',','.') }} đ |
@endforeach
@endcomponent

Địa chỉ giao hàng: {{ data_get($order->shipping_address, 'line1') }}, {{ data_get($order->shipping_address, 'ward') }}, {{ data_get($order->shipping_address, 'district') }}, {{ data_get($order->shipping_address, 'province') }}

Cảm ơn bạn đã mua sắm tại {{ config('app.name') }}!
</x-mail::message>
