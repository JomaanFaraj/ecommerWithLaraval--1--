<x-customer-layout title="إتمام الطلب">

    <h1 class="mb-6 text-3xl font-extrabold text-slate-900">إتمام الطلب</h1>

    @error('cart')
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
            {{ $message }}
        </div>
    @enderror

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- بيانات التوصيل --}}
        <form action="{{ route('checkout.store') }}" method="POST" class="card space-y-6 p-6 sm:p-8 lg:col-span-2"
            x-data="{ sending: false }" @submit="sending = true">
            @csrf

            <h2 class="text-lg font-bold text-slate-900">بيانات التوصيل</h2>

            <div>
                <label for="shipping_name" class="label">اسم المستلم <span class="text-red-500">*</span></label>
                <input type="text" name="shipping_name" id="shipping_name" autofocus
                    value="{{ old('shipping_name', auth()->user()->name) }}"
                    class="input @error('shipping_name') input-error @enderror">
                @error('shipping_name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="shipping_phone" class="label">رقم الهاتف <span class="text-red-500">*</span></label>
                <input type="tel" name="shipping_phone" id="shipping_phone" dir="ltr"
                    value="{{ old('shipping_phone') }}" placeholder="+967 7xx xxx xxx"
                    class="input @error('shipping_phone') input-error @enderror">
                @error('shipping_phone')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="shipping_address" class="label">العنوان <span class="text-red-500">*</span></label>
                <textarea name="shipping_address" id="shipping_address" rows="3" placeholder="المدينة، الحي، الشارع، أقرب معلم"
                    class="input @error('shipping_address') input-error @enderror">{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="label">ملاحظات (اختياري)</label>
                <textarea name="notes" id="notes" rows="2" class="input @error('notes') input-error @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row">
                <a href="{{ route('cart.index') }}" class="btn btn-secondary">العودة للسلة</a>
                <button type="submit" class="btn btn-primary" :disabled="sending">
                    <span x-show="! sending">تأكيد الطلب</span>
                    <span x-show="sending" x-cloak>جارٍ إرسال الطلب...</span>
                </button>
            </div>
        </form>

        {{-- ملخص الطلب --}}
        <div>
            <div class="card sticky top-24 space-y-4 p-6">
                <h2 class="text-lg font-bold text-slate-900">ملخص الطلب</h2>

                <ul class="divide-y divide-slate-100">
                    @foreach ($items as $item)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <span class="min-w-0 truncate text-slate-700">
                                {{ $item->product->name }}
                                <span class="text-slate-400">× {{ $item->quantity }}</span>
                            </span>
                            <span class="shrink-0 font-bold text-slate-900">
                                {{ App\Support\Money::format($item->lineTotal()) }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="space-y-2 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>المجموع</span>
                        <span>{{ App\Support\Money::format($subtotal) }}</span>
                    </div>

                    @if ($summary['coupon'])
                        <div class="flex justify-between text-emerald-700">
                            <span>الخصم ({{ $summary['coupon']->code }})</span>
                            <span>- {{ App\Support\Money::format($summary['discount']) }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="font-bold text-slate-900">الإجمالي</span>
                    <span class="text-2xl font-extrabold text-brand-600">
                        {{ App\Support\Money::format($summary['total']) }}
                        <span class="text-sm font-medium text-slate-400">{{ config('app.currency') }}</span>
                    </span>
                </div>

                <p class="text-xs text-slate-400">الدفع عند الاستلام. السعر النهائي يُحسب عند تأكيد الطلب.</p>
            </div>
        </div>
    </div>

</x-customer-layout>
