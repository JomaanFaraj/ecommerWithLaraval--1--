<x-auth-layout title="إعادة تعيين كلمة المرور" heading="كلمة مرور جديدة"
               subheading="اختر كلمة مرور قوية لا تقل عن 8 أحرف.">

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="label">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" dir="ltr" autocomplete="username"
                   value="{{ old('email', $request->email) }}"
                   class="input @error('email') input-error @enderror">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="label">كلمة المرور الجديدة</label>
            <input type="password" name="password" id="password" dir="ltr" autofocus autocomplete="new-password"
                   class="input @error('password') input-error @enderror">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" id="password_confirmation" dir="ltr"
                   autocomplete="new-password" class="input">
        </div>

        <button type="submit" class="btn btn-primary w-full">حفظ كلمة المرور</button>
    </form>

</x-auth-layout>
