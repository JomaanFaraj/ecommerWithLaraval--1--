@php
    $isEdit = $category->exists;

    $base = 'w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4';
    $ok = 'border-slate-200 focus:border-indigo-500 focus:ring-indigo-100';
    $bad = 'border-red-400 focus:border-red-500 focus:ring-red-100';
@endphp

<form
    action="{{ $isEdit
        ? route('admin.categories.update', $category)
        : route('admin.categories.store') }}"
    method="POST"
    class="space-y-7"
>
    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    {{-- Category Name --}}
    <div>
        <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
            اسم التصنيف <span class="text-red-500">*</span>
        </label>

        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $category->name) }}"
            placeholder="الهواتف الذكية"
            autofocus
            class="{{ $base }} {{ $errors->has('name') ? $bad : $ok }}"
        >

        @error('name')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs text-slate-400">
            أدخل اسماً واضحاً يسهل على العملاء التعرف عليه.
        </p>
    </div>

    {{-- Category Slug --}}
    <div>
        <label for="slug" class="mb-2 block text-sm font-bold text-slate-700">
            رابط التصنيف (Slug)
        </label>

        <input
            type="text"
            name="slug"
            id="slug"
            value="{{ old('slug', $category->slug) }}"
            placeholder="electronics"
            dir="ltr"
            class="{{ $base }} text-left font-mono {{ $errors->has('slug') ? $bad : $ok }}"
        >

        @error('slug')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs text-slate-400">
            {{ $isEdit
                ? 'تغيير الرابط قد يكسر الروابط القديمة للتصنيف.'
                : 'اتركه فارغاً لإنشائه تلقائياً من الاسم.' }}
        </p>
    </div>

    {{-- Form Actions --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center">
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-6 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50">
            إلغاء
        </a>

        <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-100 transition hover:-translate-y-0.5 hover:bg-indigo-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ $isEdit ? 'حفظ التعديلات' : 'إنشاء التصنيف' }}
        </button>
    </div>
</form>
