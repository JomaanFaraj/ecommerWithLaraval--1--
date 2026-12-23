<x-auth-layout title="تسجيل الدخول" heading="مرحباً بعودتك" subheading="سجّل دخولك لمتابعة طلباتك.">

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5"
          x-data="{ sending: false }" @submit="sending = true">
        @csrf

        <div>
            <label for="email" class="label">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" dir="ltr" autofocus autocomplete="username"
                   value="{{ old('email') }}" placeholder="name@example.com"
                   class="input @error('email') input-error @enderror">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="label">كلمة المرور</label>
            <input type="password" name="password" id="password" dir="ltr" autocomplete="current-password"
                   class="input @error('password') input-error @enderror">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between gap-3">
            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-200">
                تذكّرني
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-bold text-brand-600 hover:underline">
                    نسيت كلمة المرور؟
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-full" :disabled="sending">
            <span x-show="! sending">تسجيل الدخول</span>
            <span x-show="sending" x-cloak>جارٍ الدخول...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        ليس لديك حساب؟
        <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:underline">أنشئ حساباً</a>
    </p>

</x-auth-layout>
