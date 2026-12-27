@php
    $isEdit = $coupon->exists;
    $currentType = old('type', $coupon->type?->value ?? 'percent');
@endphp

<form action="{{ $isEdit ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}"
      method="POST" class="mx-auto max-w-2xl space-y-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card space-y-6 p-6 sm:p-8" x-data="{ type: '{{ $currentType }}' }">

        <div>
            <label for="code" class="label">الكود <span class="text-red-500">*</span></label>
            <input type="text" name="code" id="code" dir="ltr" autofocus
                   value="{{ old('code', $coupon->code) }}" placeholder="WELCOME10"
                   class="input font-mono uppercase @error('code') input-error @enderror">
            @error('code') <p class="field-error">{{ $message }}</p> @enderror
            <p class="field-hint">حروف إنجليزية وأرقام وشرطات، ويُحفظ بحروف كبيرة.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="type" class="label">نوع الخصم <span class="text-red-500">*</span></label>
                <select name="type" id="type" x-model="type" class="input @error('type') input-error @enderror">
                    @foreach (\App\Enums\CouponType::cases() as $t)
                        <option value="{{ $t->value }}">{{ $t->label() }}</option>
                    @endforeach
                </select>
                @error('type') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="value" class="label">
                    القيمة (<span x-text="type === 'percent' ? '%' : '{{ config('app.currency') }}'"></span>)
                    <span class="text-red-500">*</span>
                </label>
                <input type="number" name="value" id="value" step="0.01" min="0" dir="ltr"
                       value="{{ old('value', $coupon->value) }}"
                       class="input @error('value') input-error @enderror">
                @error('value') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="min_order" class="label">الحد الأدنى للطلب</label>
                <input type="number" name="min_order" id="min_order" step="0.01" min="0" dir="ltr"
                       value="{{ old('min_order', $coupon->min_order) }}" placeholder="بدون حد"
                       class="input @error('min_order') input-error @enderror">
                @error('min_order') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="max_uses" class="label">أقصى عدد استخدامات</label>
                <input type="number" name="max_uses" id="max_uses" min="1" dir="ltr"
                       value="{{ old('max_uses', $coupon->max_uses) }}" placeholder="بلا حد"
                       class="input @error('max_uses') input-error @enderror">
                @error('max_uses') <p class="field-error">{{ $message }}</p> @enderror
                @if ($isEdit)
                    <p class="field-hint">استُخدم {{ $coupon->used_count }} مرة.</p>
                @endif
            </div>
        </div>

        <div>
            <label for="expires_at" class="label">تاريخ الانتهاء</label>
            <input type="datetime-local" name="expires_at" id="expires_at" dir="ltr"
                   value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                   class="input @error('expires_at') input-error @enderror">
            @error('expires_at') <p class="field-error">{{ $message }}</p> @enderror
            <p class="field-hint">اتركه فارغاً ليبقى الكوبون بلا انتهاء.</p>
        </div>

        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active))
                   class="mt-1 h-5 w-5 rounded border-slate-300 text-brand-600 focus:ring-brand-200">
            <span>
                <span class="block text-sm font-bold text-slate-800">الكوبون فعّال</span>
                <span class="mt-0.5 block text-xs text-slate-400">أوقفه بدل حذفه لتبقى إحصاءاته.</span>
            </span>
        </label>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row">
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">إلغاء</a>
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'حفظ التعديلات' : 'إنشاء الكوبون' }}</button>
    </div>
</form>
