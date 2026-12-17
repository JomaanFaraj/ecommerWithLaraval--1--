@php
    $isEdit = $category->exists;
@endphp

<form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      method="POST" class="space-y-7">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label for="name" class="label">اسم التصنيف <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" autofocus
               value="{{ old('name', $category->name) }}"
               placeholder="مثال: الهواتف الذكية"
               class="input @error('name') input-error @enderror">
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
        <p class="field-hint">أدخل اسماً واضحاً يسهل على العملاء التعرف عليه.</p>
    </div>

    <div>
        <label for="slug" class="label">رابط التصنيف (Slug)</label>
        <input type="text" name="slug" id="slug" dir="ltr"
               value="{{ old('slug', $category->slug) }}"
               placeholder="electronics"
               class="input font-mono @error('slug') input-error @enderror">
        @error('slug') <p class="field-error">{{ $message }}</p> @enderror
        <p class="field-hint">
            {{ $isEdit ? 'تغيير الرابط قد يكسر الروابط القديمة للتصنيف.' : 'اتركه فارغاً لإنشائه تلقائياً من الاسم.' }}
        </p>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">إلغاء</a>
        <button type="submit" class="btn btn-primary">
            {{ $isEdit ? 'حفظ التعديلات' : 'إنشاء التصنيف' }}
        </button>
    </div>
</form>
