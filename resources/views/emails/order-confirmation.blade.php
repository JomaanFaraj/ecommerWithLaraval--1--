<div dir="rtl" style="font-family: Tahoma, Arial, sans-serif; line-height: 1.8;">
    <h2>شكراً لطلبك من {{ config('app.name') }}</h2>
    <p>مرحباً {{ $order->shipping_name }}، تم استلام طلبك رقم <strong dir="ltr">{{ $order->number }}</strong>.</p>

    <table cellpadding="8" style="border-collapse: collapse; width: 100%;">
        @foreach ($order->items as $item)
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td>{{ $item->product_name }} × {{ $item->quantity }}</td>
                <td>{{ number_format($item->quantity * (float) $item->price, 2) }} {{ config('app.currency') }}</td>
            </tr>
        @endforeach
    </table>

    <p><strong>الإجمالي: {{ number_format((float) $order->total, 2) }} {{ config('app.currency') }}</strong></p>
    <p>الدفع عند الاستلام. سنتواصل معك على {{ $order->shipping_phone }}.</p>
</div>
