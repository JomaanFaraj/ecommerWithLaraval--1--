@props(['title' => null])
@php
    $pendingOrders = \App\Models\Order::where('status', \App\Enums\OrderStatus::Pending)->count();
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' | ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div x-data="{ open: false }" @keydown.escape.window="open = false" class="min-h-screen lg:flex">

        {{-- خلفية معتمة على الجوال --}}
        <div x-show="open" x-cloak x-transition.opacity @click="open = false"
            class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

        {{-- القائمة الجانبية --}}
        <aside :class="open ? 'translate-x-0' : 'translate-x-full'"
            class="fixed inset-y-0 start-0 z-50 flex w-64 shrink-0 flex-col border-e border-slate-200 bg-white transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">

            <a href="{{ route('admin.dashboard') }}"
                class="flex h-16 shrink-0 items-center border-b border-slate-100 px-6 text-slate-900">
                <x-application-logo />
            </a>

            <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                <p class="px-4 pb-2 text-xs font-bold text-slate-400">الرئيسية</p>

                <x-admin-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10" />
                    </svg>
                    لوحة التحكم
                </x-admin-nav-link>

                <p class="px-4 pb-2 pt-4 text-xs font-bold text-slate-400">المبيعات</p>
                <x-admin-nav-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.*')">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M10 11a4 4 0 100-8 4 4 0 000 8zm10-4a4 4 0 11-2 3.87" />
                    </svg>

                    العملاء

                </x-admin-nav-link>
                <x-admin-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span class="flex-1">الطلبات</span>
                    @if ($pendingOrders > 0)
                        <span
                            class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $pendingOrders }}</span>
                    @endif
                </x-admin-nav-link>
                <x-admin-nav-link :href="route('admin.coupons.index')" :active="request()->routeIs('admin.coupons.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M7 7h.01M3 12V5a2 2 0 012-2h7l9 9-9 9-9-9zm0 0" />
                    </svg>
                    الكوبونات
                </x-admin-nav-link>

                <p class="px-4 pb-2 pt-4 text-xs font-bold text-slate-400">الكتالوج</p>

                <x-admin-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    المنتجات
                </x-admin-nav-link>

                <x-admin-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 6h7v5H4zM13 6h7v5h-7zM4 13h7v5H4zM13 13h7v5h-7z" />
                    </svg>
                    التصنيفات
                </x-admin-nav-link>
            </nav>

            {{-- المستخدم (أسفل القائمة) --}}
            <div class="shrink-0 border-t border-slate-100 p-4">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                    <x-avatar :user="auth()->user()" />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-400" dir="ltr">{{ auth()->user()->email }}</p>
                    </div>
                </a>
            </div>
        </aside>

        {{-- المحتوى --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/80 px-4 backdrop-blur sm:px-6">
                <button type="button" @click="open = true" aria-label="فتح القائمة"
                    class="btn btn-secondary btn-sm lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <span class="font-bold text-slate-800">{{ $title }}</span>

                <div class="ms-auto flex items-center gap-2">
                    <x-notification-bell />

                    {{-- قائمة الحساب --}}
                    <div x-data="{ menu: false }" class="relative" @click.outside="menu = false"
                        @keydown.escape.window="menu = false">
                        <button type="button" @click="menu = !menu"
                            class="flex items-center gap-2 rounded-full p-1 transition hover:bg-slate-100">
                            <x-avatar :user="auth()->user()" size="h-9 w-9" />
                            <span
                                class="hidden text-sm font-bold text-slate-700 sm:inline">{{ auth()->user()->name }}</span>
                            <svg class="hidden h-4 w-4 text-slate-400 sm:block" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="menu" x-cloak x-transition
                            class="absolute end-0 z-50 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white py-1 shadow-xl">
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="truncate text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-slate-400" dir="ltr">{{ auth()->user()->email }}
                                </p>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                                class="block px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">الملف
                                الشخصي</a>
                            <a href="{{ route('shop.index') }}"
                                class="block px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">عرض
                                المتجر</a>

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">
                                @csrf
                                <button type="submit"
                                    class="block w-full px-4 py-2.5 text-start text-sm font-semibold text-red-600 transition hover:bg-red-50">تسجيل
                                    الخروج</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 p-4 sm:p-6 lg:p-8">
                <x-flash />
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
