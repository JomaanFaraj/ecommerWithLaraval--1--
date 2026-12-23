@props(['title' => null, 'heading' => null, 'subheading' => null])

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' | ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- النموذج --}}
    <main class="flex flex-col justify-center px-6 py-10 sm:px-12 lg:px-16">
        <div class="mx-auto w-full max-w-md">

            <a href="{{ route('shop.index') }}" class="mb-10 inline-block text-slate-900">
                <x-application-logo />
            </a>

            @if ($heading)
                <h1 class="text-3xl font-extrabold text-slate-900">{{ $heading }}</h1>
            @endif
            @if ($subheading)
                <p class="mt-2 text-sm text-slate-500">{{ $subheading }}</p>
            @endif

            <div class="mt-8">
                {{ $slot }}
            </div>
        </div>
    </main>

    {{-- اللوحة الجانبية (شاشات كبيرة فقط) --}}
    <aside class="relative hidden overflow-hidden bg-brand-600 lg:flex lg:flex-col lg:items-center lg:justify-center lg:p-16">
        <div class="absolute -top-24 -start-24 h-72 w-72 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-32 -end-16 h-96 w-96 rounded-full bg-white/10"></div>

        <div class="relative max-w-md text-center text-white">
            <x-application-logo size="lg" class="justify-center" />
            <p class="mt-8 text-2xl font-extrabold leading-relaxed">تسوّق بسهولة، واستلم طلبك بثقة.</p>
            <p class="mt-4 text-brand-100">أنشئ حسابك لتتابع طلباتك وتصلك إشعارات كل تحديث.</p>
        </div>
    </aside>
</div>
</body>
</html>
