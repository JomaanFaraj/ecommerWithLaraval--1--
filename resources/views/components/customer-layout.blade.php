@props(['title' => null])

@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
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

<body class="flex min-h-screen flex-col">

    {{-- ===== Navbar ===== --}}
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8">

            {{-- الشعار --}}
            <a href="{{ route('shop.index') }}" class="shrink-0 text-slate-900">
                <x-application-logo />
            </a>
            {{-- البحث (يظهر على الشاشات المتوسطة فما فوق) --}}
            <form action="{{ route('shop.index') }}" method="GET" class="hidden flex-1 md:block md:max-w-md">
                <div class="relative">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث عن منتج..."
                        class="input py-2 pe-4 ps-11">

                    <button type="submit" aria-label="بحث"
                        class="absolute start-1.5 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-slate-400 transition hover:bg-brand-50 hover:text-brand-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </button>
                </div>
            </form>

            <div class="ms-auto flex items-center gap-2">

                {{-- السلة: تظهر للعميل والزائر فقط --}}
                @unless ($isAdmin)
                    <a href="{{ route('cart.index') }}" class="btn btn-secondary btn-sm relative" aria-label="السلة">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 3h2l2.5 12h10L21 7H6M10 20a1 1 0 100-2 1 1 0 000 2zm7 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>

                        <span class="hidden sm:inline">السلة</span>

                        @if ($cartCount > 0)
                            <span
                                class="absolute -top-2 -end-2 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1 text-[11px] font-bold text-white">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>
                @endunless

                {{-- الحساب (شاشات كبيرة) --}}
                <div class="hidden items-center gap-2 md:flex">
                    @auth
                        <x-notification-bell />

                        @if ($isAdmin)
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                                لوحة الإدارة
                            </a>
                        @else
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                طلباتي
                            </a>
                        @endif

                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2 px-2 text-sm font-bold text-slate-700 hover:text-brand-600">
                            <x-avatar :user="auth()->user()" />
                            {{ auth()->user()->name }}
                        </a>

                        <form method="POST" action="{{ route('logout') }}"
                            onsubmit="sessionStorage.removeItem('hide-verify-banner')"> @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">خروج</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">دخول</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">حساب جديد</a>
                    @endauth
                </div>

                {{-- زر القائمة (جوال) --}}
                <button type="button" @click="open = !open" aria-label="القائمة"
                    class="btn btn-secondary btn-sm md:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- قائمة الجوال --}}
        <div x-show="open" x-cloak x-transition class="border-t border-slate-100 bg-white p-4 md:hidden">
            <form action="{{ route('shop.index') }}" method="GET" class="mb-4">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث عن منتج..."
                    class="input py-2">
            </form>

            <div class="flex flex-col gap-2">
                @auth
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-2 px-2 text-sm font-bold text-slate-700 hover:text-brand-600">
                        <x-avatar :user="auth()->user()" />
                        {{ auth()->user()->name }}
                    </a>

                    <x-notification-bell />

                    @if ($isAdmin)
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                            لوحة الإدارة
                        </a>
                    @else
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            طلباتي
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}"
                        onsubmit="sessionStorage.removeItem('hide-verify-banner')"> @csrf
                        <button type="submit" class="btn btn-secondary w-full">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">دخول</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">حساب جديد</a>
                @endauth
            </div>
        </div>
    </header>
{{-- تنبيه تفعيل البريد (للعميل غير المتحقق فقط) --}}
@auth
    @unless ($isAdmin || auth()->user()->hasVerifiedEmail())
        <div x-data="{ show: !sessionStorage.getItem('hide-verify-banner') }" x-show="show" x-cloak
            class="relative border-b border-amber-200 bg-amber-50 px-10 py-2 text-center text-sm font-semibold text-amber-800">

            فعّل بريدك لتتمكن من إتمام الطلبات.

            <form method="POST" action="{{ route('verification.send') }}" class="inline">
                @csrf
                <button type="submit" class="font-bold underline">إعادة إرسال الرابط</button>
            </form>

            <button type="button" aria-label="إغلاق"
                @click="show = false; sessionStorage.setItem('hide-verify-banner', '1')"
                class="absolute end-3 top-1/2 grid h-6 w-6 -translate-y-1/2 place-items-center rounded-full text-amber-700 transition hover:bg-amber-100">
                ✕
            </button>
        </div>
    @endunless
@endauth
        {{-- ===== المحتوى ===== --}}
        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
            <x-flash />
            {{ $slot }}
        </main>

        {{-- ===== Footer ===== --}}
        <footer class="border-t border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p class="font-bold text-slate-800">{{ config('app.name') }}</p>
                <p>© {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة.</p>
            </div>
        </footer>

    </body>

    </html>
