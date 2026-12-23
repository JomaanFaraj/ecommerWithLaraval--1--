<x-auth-layout title="نسيت كلمة المرور" heading="نسيت كلمة المرور؟"
               subheading="أدخل بريدك وسنرسل لك رابطاً لإعادة تعيينها.">

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="label">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" dir="ltr" autofocus
                   value="{{ old('email') }}"
                   class="input @error('email') input-error @enderror">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full">إرسال رابط إعادة التعيين</button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:underline">العودة لتسجيل الدخول</a>
    </p>

</x-auth-layout>
