<x-admin-layout :title="'طلب ' . $order->number">

    <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('admin.orders.index') }}" class="transition hover:text-brand-600">الطلبات</a>
        <span>/</span>
        <span class="font-semibold text-slate-800" dir="ltr">{{ $order->number }}</span>
    </nav>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">تفاصيل الطلب</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $order->created_at->format('Y/m/d H:i') }}</p>
        </div>
        <x-order-status :status="$order->status" />
    </div>

    @error('status')
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
            {{ $message }}
        </div>
    @enderror

    <div class="grid gap-6 lg:grid-cols-3">

        <div class="space-y-6 lg:col-span-2">
            {{-- البنود --}}
            <div class="card overflow-hidden">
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
                                    @if (! $item->product_id)
                                        <span class="ms-2 rounded-full bg-slate-100 px-2 py-0.5 text-xs">منتج محذوف</span>
                                    @endif
                                </p>
                            </div>
                            <p class="shrink-0 font-extrabold text-slate-900">
                                {{ number_format($item->quantity * (float) $item->price, 2) }}
                            </p>
                        </li>
                    @endforeach
                </ul>
                <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <span class="font-bold text-slate-900">الإجمالي</span>
                    <span class="text-2xl font-extrabold text-brand-600">
                        {{ number_format((float) $order->total, 2) }}
                        <span class="text-sm font-medium text-slate-400">{{ config('app.currency') }}</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="space-y-6">

            {{-- تغيير الحالة --}}
            <div class="card space-y-4 p-6">
                <h2 class="font-bold text-slate-900">تحديث الحالة</h2>

                @php $next = $order->status->allowedTransitions(); @endphp

                @if (empty($next))
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                        هذه حالة نهائية ولا يمكن تغييرها.
                    </p>
                @else
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3"
                          x-data="{ status: '{{ $next[0]->value }}' }">
                        @csrf
                        @method('PATCH')

                        <select name="status" x-model="status" class="input">
                            @foreach ($next as $s)
                                <option value="{{ $s->value }}">{{ $s->label() }}</option>
                            @endforeach
                        </select>

                        <p x-show="status === 'cancelled'" x-cloak class="text-xs font-semibold text-amber-700">
                            سيُرجَع مخزون المنتجات تلقائياً ولا يمكن التراجع عن الإلغاء.
                        </p>

                        <button type="submit" class="btn btn-primary w-full"
                                @click="if (status === 'cancelled' && ! confirm('تأكيد إلغاء الطلب؟')) $event.preventDefault()">
                            حفظ الحالة
                        </button>
                    </form>
                @endif
            </div>

            {{-- بيانات العميل --}}
            <div class="card space-y-4 p-6">
                <h2 class="font-bold text-slate-900">بيانات التوصيل</h2>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-400">الحساب</dt>
                        <dd class="font-bold text-slate-800">{{ $order->user->name }}</dd>
                    </div>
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
    </div>

</x-admin-layout>
