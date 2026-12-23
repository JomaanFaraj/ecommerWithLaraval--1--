<h2 class="text-lg font-bold text-red-700">حذف الحساب</h2>
<p class="mt-1 text-sm text-slate-500">
    عند حذف حسابك تُمسح بياناته نهائياً. تأكد قبل المتابعة.
</p>

<div x-data="{ open: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <button type="button" @click="open = true" class="btn btn-danger mt-5">حذف حسابي</button>

    <div x-show="open" x-cloak @keydown.escape.window="open = false"
         class="fixed inset-0 z-50 grid place-items-center bg-slate-900/50 p-4">
        <form method="POST" action="{{ route('profile.destroy') }}" @click.outside="open = false"
              class="card w-full max-w-md space-y-4 p-6">
            @csrf
            @method('DELETE')

            <h3 class="text-lg font-bold text-slate-900">هل أنت متأكد؟</h3>
            <p class="text-sm text-slate-500">أدخل كلمة المرور لتأكيد حذف حسابك نهائياً.</p>

            <div>
                <input type="password" name="password" dir="ltr" placeholder="كلمة المرور"
                       class="input @error('password', 'userDeletion') input-error @enderror">
                @error('password', 'userDeletion') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button type="button" @click="open = false" class="btn btn-secondary">إلغاء</button>
                <button type="submit" class="btn btn-danger">حذف نهائي</button>
            </div>
        </form>
    </div>
</div>
