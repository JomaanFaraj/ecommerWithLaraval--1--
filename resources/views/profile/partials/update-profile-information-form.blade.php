<h2 class="text-lg font-bold text-slate-900">معلومات الحساب</h2>
<p class="mt-1 text-sm text-slate-500">حدّث اسمك وبريدك وصورتك.</p>

@if (session('status') === 'profile-updated')
    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-semibold text-emerald-800">
        تم حفظ التغييرات.
    </div>
@endif

{{-- الصورة: الحذف في فورم مستقل خارج فورم الحفظ --}}
@if ($user->avatar)
    <form id="avatar-delete" method="POST" action="{{ route('profile.avatar.destroy') }}">
        @csrf
        @method('DELETE')
    </form>
@endif

<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
    @csrf
    @method('PATCH')

    <div class="flex items-center gap-4" x-data="{ preview: null, name: '' }">

        {{-- الدائرة: المعاينة إن وُجدت، وإلا الصورة الحالية --}}
        <div class="relative">
            <template x-if="preview">
                <img :src="preview" alt=""
                    class="h-20 w-20 rounded-full object-cover ring-4 ring-brand-100">
            </template>
            <div x-show="! preview">
                <x-avatar :user="$user" size="h-20 w-20" />
            </div>
        </div>

        <div>
            <label for="avatar" class="btn btn-secondary btn-sm cursor-pointer">اختيار صورة</label>
            <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp" class="hidden"
                @change="
                   const f = $event.target.files[0];
                   name = f ? f.name : '';
                   preview = f ? URL.createObjectURL(f) : null;
               ">

            @if ($user->avatar)
                <button type="submit" form="avatar-delete" class="btn btn-sm text-red-600 hover:bg-red-50">حذف
                    الصورة</button>
            @endif

            <p x-show="name" x-cloak class="mt-2 text-xs font-semibold text-brand-700">
                تم اختيار: <span x-text="name"></span>، اضغط «حفظ التغييرات» لرفعها.
            </p>

            <p class="field-hint">JPG أو PNG أو WEBP، حتى 2 ميجابايت.</p>
            @error('avatar')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="name" class="label">الاسم</label>
        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" autocomplete="name"
            class="input @error('name') input-error @enderror">
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="label">البريد الإلكتروني</label>
        <input type="email" name="email" id="email" dir="ltr" value="{{ old('email', $user->email) }}"
            autocomplete="username" class="input @error('email') input-error @enderror">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror

        @if (!$user->hasVerifiedEmail())
            <p class="field-hint">بريدك غير مؤكد. استخدم الشريط العلوي لإعادة إرسال الرابط.</p>
        @else
            <p class="field-hint">تغيير البريد يتطلب تأكيده من جديد.</p>
        @endif
    </div>

    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
</form>
