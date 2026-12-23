<x-admin-layout title="العملاء">

    {{-- Header --}}
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand-600">
                    لوحة التحكم
                </a>
                <span>/</span>
                <span class="text-brand-600">العملاء</span>
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                إدارة العملاء
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                استعرض عملاء المتجر وتابع بياناتهم وطلباتهم.
            </p>
        </div>

        <span class="w-fit rounded-full bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">
            {{ $customers->total() }} عميل
        </span>
    </div>

    <div class="card overflow-hidden">

        {{-- Header and Search --}}
        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-6 py-5 lg:flex-row lg:items-center">

            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    قائمة العملاء
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    جميع حسابات العملاء المسجلة في المتجر.
                </p>
            </div>

            <form action="{{ route('admin.customers.index') }}" method="GET"
                class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                <input type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="ابحث بالاسم أو البريد الإلكتروني..."
                    class="input min-w-0 sm:w-72">

                <button type="submit" class="btn btn-primary shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                    بحث
                </button>

                @if (request()->filled('q'))
                    <a href="{{ route('admin.customers.index') }}"
                        class="btn btn-secondary shrink-0">
                        مسح
                    </a>
                @endif

            </form>
        </div>

        {{-- Customers Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-start">

                <thead class="bg-slate-50 text-xs font-bold tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 text-start">العميل</th>
                        <th class="px-6 py-4 text-start">الطلبات</th>
                        <th class="px-6 py-4 text-start">البريد الإلكتروني</th>
                        <th class="px-6 py-4 text-start">تاريخ التسجيل</th>
                        <th class="px-6 py-4 text-center">التفاصيل</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($customers as $customer)

                        <tr class="transition hover:bg-slate-50/80">

                            {{-- العميل --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <x-avatar :user="$customer" size="h-11 w-11" />

                                    <div class="min-w-0">
                                        <p class="max-w-[15rem] truncate font-bold text-slate-900">
                                            {{ $customer->name }}
                                        </p>

                                        <p class="mt-1 max-w-[15rem] truncate font-mono text-xs text-slate-400"
                                            dir="ltr">
                                            {{ $customer->email }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- عدد الطلبات --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700">
                                    {{ $customer->orders_count }} طلب
                                </span>
                            </td>

                            {{-- حالة البريد --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                @if ($customer->hasVerifiedEmail())
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        موثق
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        غير موثق
                                    </span>
                                @endif

                            </td>

                            {{-- تاريخ التسجيل --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                {{ $customer->created_at->format('Y/m/d') }}
                            </td>

                            {{-- التفاصيل --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                <a href="{{ route('admin.customers.show', $customer) }}"
                                    class="btn btn-secondary btn-sm">
                                    عرض التفاصيل
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <h3 class="text-lg font-bold text-slate-800">
                                    @if (request()->filled('q'))
                                        لم يتم العثور على عملاء مطابقين
                                    @else
                                        لا يوجد عملاء حتى الآن
                                    @endif
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    @if (request()->filled('q'))
                                        جرّب البحث باستخدام اسم أو بريد إلكتروني آخر.
                                    @else
                                        سيظهر العملاء هنا عند إنشاء حساباتهم في المتجر.
                                    @endif
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($customers->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</x-admin-layout>
