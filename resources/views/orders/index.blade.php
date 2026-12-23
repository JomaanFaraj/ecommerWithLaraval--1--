<x-customer-layout title="طلباتي">

    {{-- العنوان ورابط العودة للمتجر --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">
                طلباتي
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                تابع طلباتك وحالة كل طلب.
            </p>
        </div>

        <a href="{{ route('shop.index') }}" class="btn btn-primary shrink-0">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M3 9l9-6 9 6v11a1 1 0 01-1 1h-5v-6h-6v6H4a1 1 0 01-1-1V9z" />
            </svg>

            مواصلة التسوق
        </a>

    </div>

    @if ($orders->isEmpty())

        <div class="card px-6 py-16 text-center">

            <h2 class="text-lg font-bold text-slate-800">
                لا توجد طلبات بعد
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                عند إتمام أول طلب سيظهر هنا.
            </p>

            <a href="{{ route('shop.index') }}" class="btn btn-primary mt-5">
                تصفّح المنتجات
            </a>

        </div>
    @else
        <div class="card overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full text-start">

                    <thead class="bg-slate-50 text-xs font-bold text-slate-500">
                        <tr>
                            <th class="px-6 py-4 text-start">رقم الطلب</th>
                            <th class="px-6 py-4 text-start">التاريخ</th>
                            <th class="px-6 py-4 text-start">الإجمالي</th>
                            <th class="px-6 py-4 text-start">الحالة</th>
                            <th class="px-6 py-4 text-center">التفاصيل</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-slate-50/80">

                                <td class="whitespace-nowrap px-6 py-4 font-mono text-sm font-bold text-slate-900"
                                    dir="ltr">
                                    {{ $order->number }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    {{ $order->created_at->format('Y/m/d H:i') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-bold text-slate-900">
                                    {{ number_format((float) $order->total, 2) }}

                                    <span class="text-xs font-medium text-slate-400">
                                        {{ config('app.currency') }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <x-order-status :status="$order->status" />
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">
                                        عرض
                                    </a>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            @if ($orders->hasPages())
                <div class="border-t border-slate-100 px-6 py-5">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>

    @endif

</x-customer-layout>
