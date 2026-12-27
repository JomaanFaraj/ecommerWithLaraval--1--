<x-customer-layout :title="'طلب ' . $order->number">

    <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('orders.index') }}" class="transition hover:text-brand-600">طلباتي</a>
        <span>/</span>
        <span class="font-semibold text-slate-800" dir="ltr">{{ $order->number }}</span>
    </nav>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">تفاصيل الطلب</h1>
            <p class="mt-1 text-sm text-slate-500">
                تم في {{ $order->created_at->format('Y/m/d H:i') }}
            </p>
        </div>
        <x-order-status :status="$order->status" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- البنود --}}
        <div class="card overflow-hidden lg:col-span-2">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-bold text-slate-900">المنتجات</h2>
            </div>

            <ul class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <li class="flex items-center justify-between gap-4 px-6 py-4">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-900">{{ $item->product_name }}</p>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ number_format((float) $item->price, 2) }} × {{ $item->quantity }}
                            </p>
                        </div>
                        <p class="shrink-0 font-extrabold text-slate-900">
                            {{ App\Support\Money::format($item->lineTotal()) }} </p>
                    </li>
                @endforeach
            </ul>

            <div class="space-y-2 border-t border-slate-100 bg-slate-50 px-6 py-4">
                @if ($order->coupon_code)
                    <div class="flex items-center justify-between text-sm text-emerald-700">
                        <span>كود الخصم <span dir="ltr"
                                class="font-mono font-bold">{{ $order->coupon_code }}</span></span>
                        <span>- {{ App\Support\Money::format($order->discount) }}</span>
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <span class="font-bold text-slate-900">الإجمالي</span>
                    <span class="text-2xl font-extrabold text-brand-600">
                        {{ App\Support\Money::format($order->total) }}
                        <span class="text-sm font-medium text-slate-400">{{ config('app.currency') }}</span>
                    </span>
                </div>
            </div>
        </div>

        {{-- بيانات التوصيل --}}
        <div class="card h-fit space-y-4 p-6">
            <h2 class="font-bold text-slate-900">بيانات التوصيل</h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-400">اسم المستلم</dt>
                    <dd class="font-bold text-slate-800">{{ $order->shipping_name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-400">الهاتف</dt>
                    <dd class="font-bold text-slate-800" dir="ltr">{{ $order->shipping_phone }}</dd>
                </div>
                <div>
                    <dt class="text-slate-400">العنوان</dt>
                    <dd class="whitespace-pre-line font-bold text-slate-800">{{ $order->shipping_address }}</dd>
                </div>
                @if ($order->notes)
                    <div>
                        <dt class="text-slate-400">ملاحظات</dt>
                        <dd class="whitespace-pre-line text-slate-700">{{ $order->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

</x-customer-layout>
