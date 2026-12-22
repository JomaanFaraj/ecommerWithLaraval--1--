@props(['title' => null])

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
            class="fixed inset-y-0 start-0 z-50 flex w-64 shrink-0 flex-col border-e border-slate-200 bg-white transition-transform duration-300 lg:static lg:translate-x-0">

            <a href="{{ route('admin.dashboard') }}"
                class="flex h-16 items-center gap-3 border-b border-slate-100 px-6 text-lg font-extrabold text-slate-900">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white">
                    {{ mb_substr(config('app.name'), 0, 1) }}
                </span>
                {{ config('app.name') }}
            </a>

            <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                <p class="px-4 pb-2 text-xs font-bold text-slate-400">الإدارة</p>
                <x-admin-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    الرئيسية
                </x-admin-nav-link>
                <x-admin-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 6h7v5H4zM13 6h7v5h-7zM4 13h7v5H4zM13 13h7v5h-7z" />
                    </svg>
                    التصنيفات
                </x-admin-nav-link>

                <x-admin-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    المنتجات
                </x-admin-nav-link>
                <x-admin-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    الطلبات
                </x-admin-nav-link>
            </nav>

            <div class="border-t border-slate-100 p-4">
                <p class="truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-400" dir="ltr">{{ auth()->user()->email }}</p>

                <div class="mt-3 flex gap-2">
                    <a href="{{ route('shop.index') }}" class="btn btn-secondary btn-sm flex-1">المتجر</a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm w-full">خروج</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- المحتوى --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/80 px-4 backdrop-blur lg:hidden">
                <button type="button" @click="open = true" aria-label="فتح القائمة" class="btn btn-secondary btn-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-bold text-slate-800">{{ $title }}</span>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 p-4 sm:p-6 lg:p-8">
                <x-flash />
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
