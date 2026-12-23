<h2 class="text-lg font-bold text-slate-900">تغيير كلمة المرور</h2>
<p class="mt-1 text-sm text-slate-500">استخدم كلمة مرور طويلة وقوية.</p>

@if (session('status') === 'password-updated')
    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-semibold text-emerald-800">
        تم تغيير كلمة المرور.
    </div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('PUT')

    <div>
        <label for="update_password_current_password" class="label">كلمة المرور الحالية</label>
        <input type="password" name="current_password" id="update_password_current_password" dir="ltr"
               autocomplete="current-password"
               class="input @error('current_password', 'updatePassword') input-error @enderror">
        @error('current_password', 'updatePassword') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="update_password_password" class="label">كلمة المرور الجديدة</label>
        <input type="password" name="password" id="update_password_password" dir="ltr" autocomplete="new-password"
               class="input @error('password', 'updatePassword') input-error @enderror">
        @error('password', 'updatePassword') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="update_password_password_confirmation" class="label">تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation" id="update_password_password_confirmation" dir="ltr"
               autocomplete="new-password" class="input">
    </div>

    <button type="submit" class="btn btn-primary">حفظ</button>
</form>
