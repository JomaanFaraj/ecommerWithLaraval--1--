<x-auth-layout title="إنشاء حساب" heading="أنشئ حسابك" subheading="ثوانٍ قليلة وتبدأ التسوق.">

    <form method="POST" action="{{ route('register') }}" class="space-y-5"
          x-data="{ sending: false }" @submit="sending = true">
        @csrf

        <div>
            <label for="name" class="label">الاسم</label>
            <input type="text" name="name" id="name" autofocus autocomplete="name"
                   value="{{ old('name') }}"
                   class="input @error('name') input-error @enderror">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="label">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" dir="ltr" autocomplete="username"
                   value="{{ old('email') }}" placeholder="name@example.com"
                   class="input @error('email') input-error @enderror">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
            <p class="field-hint">سنرسل رابط تأكيد إلى هذا البريد، فاستخدم بريداً حقيقياً.</p>
        </div>

        <div>
            <label for="password" class="label">كلمة المرور</label>
            <input type="password" name="password" id="password" dir="ltr" autocomplete="new-password"
                   class="input @error('password') input-error @enderror">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" id="password_confirmation" dir="ltr"
                   autocomplete="new-password" class="input">
        </div>

        <button type="submit" class="btn btn-primary w-full" :disabled="sending">
            <span x-show="! sending">إنشاء الحساب</span>
            <span x-show="sending" x-cloak>جارٍ الإنشاء...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        لديك حساب بالفعل؟
        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:underline">سجّل الدخول</a>
    </p>

</x-auth-layout>
