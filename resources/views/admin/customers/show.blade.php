<x-admin-layout title="تفاصيل العميل">

    {{-- Header --}}
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand-600">
                    لوحة التحكم
                </a>
                <span>/</span>
                <a href="{{ route('admin.customers.index') }}" class="transition hover:text-brand-600">
                    العملاء
                </a>
                <span>/</span>
                <span class="text-brand-600">التفاصيل</span>
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                تفاصيل العميل
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                بيانات العميل وسجل طلباته في المتجر.
            </p>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary shrink-0">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 12H5m7 7l-7-7 7-7" />
            </svg>
            العودة للعملاء
        </a>

    </div>

    {{-- Customer Information --}}
    <div class="card mb-8 overflow-hidden">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-900">
                معلومات العميل
            </h2>
        </div>

        <div class="p-6">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                <x-avatar :user="$customer" size="h-20 w-20" />

                <div class="min-w-0">
                    <h3 class="text-xl font-extrabold text-slate-900">
                        {{ $customer->name }}
                    </h3>

                    <p class="mt-1 break-all font-mono text-sm text-slate-500" dir="ltr">
                        {{ $customer->email }}
                    </p>

                    <div class="mt-3">
                        @if ($customer->hasVerifiedEmail())
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                البريد الإلكتروني موثق
                            </span>
                        @else
                            <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                البريد الإلكتروني غير موثق
                            </span>
                        @endif
                    </div>
                </div>

            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">
                        تاريخ التسجيل
                    </p>

                    <p class="mt-2 font-bold text-slate-900">
                        {{ $customer->created_at->format('Y/m/d H:i') }}
                    </p>
                </div>

                <div class="rounded-xl bg-brand-50 p-4">
                    <p class="text-sm text-brand-700">
                        إجمالي الطلبات
                    </p>

                    <p class="mt-2 text-xl font-extrabold text-brand-700">
                        {{ $customer->orders_count }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- Customer Orders --}}
    <div class="card overflow-hidden">

        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    طلبات العميل
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    جميع الطلبات المرتبطة بهذا العميل.
                </p>
            </div>

            <span class="w-fit rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                {{ $customer->orders_count }} طلب
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-start">

                <thead class="bg-slate-50 text-xs font-bold tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 text-start">رقم الطلب</th>
                        <th class="px-6 py-4 text-start">التاريخ</th>
                        <th class="px-6 py-4 text-start">الإجمالي</th>
                        <th class="px-6 py-4 text-start">الحالة</th>
                        <th class="px-6 py-4 text-center">التفاصيل</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($orders as $order)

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
                                <a href="{{ route('admin.orders.show', ['order' => $order->number]) }}"
                                    class="btn btn-secondary btn-sm">
                                    عرض
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <h3 class="text-lg font-bold text-slate-800">
                                    لا توجد طلبات لهذا العميل
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    ستظهر طلبات العميل هنا عند إتمام عمليات الشراء.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($orders->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</x-admin-layout>
