<x-customer-layout title="السلة">

    <h1 class="mb-6 text-3xl font-extrabold text-slate-900">سلة التسوق</h1>

    @error('cart')
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
            {{ $message }}
        </div>
    @enderror

    @if ($items->isEmpty())
        <div class="card px-6 py-16 text-center">
            <h2 class="text-lg font-bold text-slate-800">سلتك فارغة</h2>
            <p class="mt-2 text-sm text-slate-500">ابدأ بإضافة منتجات من المتجر.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary mt-5">تصفّح المنتجات</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-3">

            {{-- العناصر --}}
            <div class="space-y-4 lg:col-span-2">
                @foreach ($items as $item)
                    @php
                        $product = $item->product;
                    @endphp

                    <div class="card flex gap-4 p-4">
                        <a href="{{ route('shop.show', $product) }}"
                            class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            @if ($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->path) }}"
                                    alt="{{ $product->name }}" class="h-full w-full object-cover"
                                    onerror="this.hidden = true">
                            @endif
                        </a>

                        <div class="flex min-w-0 flex-1 flex-col gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('shop.show', $product) }}"
                                        class="line-clamp-2 font-bold text-slate-900 transition hover:text-brand-600">
                                        {{ $product->name }}
                                    </a>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ number_format((float) $product->price, 2) }} {{ config('app.currency') }}
                                    </p>
                                </div>

                                <form action="{{ route('cart.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('حذف هذا المنتج من السلة؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="حذف"
                                        class="rounded-lg bg-red-50 p-2 text-red-600 transition hover:bg-red-100">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.9 12.1A2 2 0 0116.1 21H7.9a2 2 0 01-2-1.9L5 7m4 0V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14M10 11v6m4-6v6" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <form action="{{ route('cart.update', $item) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="0"
                                        max="{{ min($product->stock, 99) }}" dir="ltr" class="input w-20 py-2"
                                        aria-label="الكمية">
                                    <button type="submit" class="btn btn-secondary btn-sm">تحديث</button>
                                </form>

                                <p class="font-extrabold text-slate-900">
                                    {{ App\Support\Money::format($item->lineTotal()) }}
                                    <span
                                        class="text-xs font-medium text-slate-400">{{ config('app.currency') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- الملخص --}}
            <div>
                <div class="card sticky top-24 space-y-4 p-6">
                    <h2 class="text-lg font-bold text-slate-900">ملخص الطلب</h2>

                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>عدد القطع</span>
                        <span class="font-bold">{{ $items->sum('quantity') }}</span>
                    </div>

                    {{-- كوبون الخصم --}}
                    @if ($summary['coupon'])
                        <div class="flex items-center justify-between rounded-xl bg-emerald-50 p-3 text-sm">
                            <span class="font-bold text-emerald-700">{{ $summary['coupon']->code }}</span>
                            <form method="POST" action="{{ route('coupon.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs font-bold text-red-600 hover:underline">إزالة</button>
                            </form>
                        </div>
                        <div class="flex justify-between text-sm text-emerald-700">
                            <span>الخصم</span>
                            <span>
                                - {{ App\Support\Money::format($summary['discount']) }}
                                {{ config('app.currency') }}
                            </span>
                        </div>
                    @else
                        <form method="POST" action="{{ route('coupon.store') }}" class="flex gap-2">
                            @csrf
                            <input type="text" name="code" placeholder="كود الخصم" dir="ltr" class="input py-2">
                            <button type="submit" class="btn btn-secondary btn-sm">تطبيق</button>
                        </form>
                        @error('coupon')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    @endif

                    <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                        <span class="font-bold text-slate-900">الإجمالي</span>
                        <span class="text-2xl font-extrabold text-brand-600">
                            {{ App\Support\Money::format($summary['total']) }}
                            <span class="text-sm font-medium text-slate-400">{{ config('app.currency') }}</span>
                        </span>
                    </div>

                    <a href="{{ route('checkout.create') }}" class="btn btn-primary w-full">إتمام الطلب</a>
                    <a href="{{ route('shop.index') }}" class="btn btn-secondary w-full">متابعة التسوق</a>
                </div>
            </div>
        </div>
    @endif

</x-customer-layout>
