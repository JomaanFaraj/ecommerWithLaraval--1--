@php
    $isEdit = $product->exists;
@endphp

<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- العمود الرئيسي --}}
        <div class="card space-y-6 p-6 sm:p-8 lg:col-span-2">

            <div>
                <label for="name" class="label">اسم المنتج <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" autofocus value="{{ old('name', $product->name) }}"
                    placeholder="مثال: سماعة بلوتوث لاسلكية" class="input @error('name') input-error @enderror">
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="label">رابط المنتج (Slug)</label>
                <input type="text" name="slug" id="slug" dir="ltr"
                    value="{{ old('slug', $product->slug) }}" placeholder="wireless-headphones"
                    class="input font-mono @error('slug') input-error @enderror">
                @error('slug')
                    <p class="field-error">{{ $message }}</p>
                @enderror
                <p class="field-hint">
                    {{ $isEdit ? 'تغيير الرابط قد يكسر الروابط القديمة للمنتج.' : 'اتركه فارغاً لإنشائه تلقائياً من الاسم.' }}
                </p>
            </div>

            <div>
                <label for="description" class="label">الوصف <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="6" placeholder="اكتب وصفاً واضحاً يوضح مميزات المنتج..."
                    class="input @error('description') input-error @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="price" class="label">السعر <span class="text-red-500">*</span></label>
                    <input type="number" name="price" id="price" step="0.01" min="0" dir="ltr"
                        value="{{ old('price', $product->price) }}" placeholder="0.00"
                        class="input @error('price') input-error @enderror">
                    @error('price')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="label">الكمية في المخزون <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" id="stock" step="1" min="0" dir="ltr"
                        value="{{ old('stock', $product->stock) }}" placeholder="0"
                        class="input @error('stock') input-error @enderror">
                    @error('stock')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- العمود الجانبي --}}
        <div class="space-y-6">

            <div class="card space-y-6 p-6">
                <div>
                    <label for="category_id" class="label">التصنيف <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id"
                        class="input @error('category_id') input-error @enderror">
                        <option value="">اختر التصنيف</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="field-error">{{ $message }}</p>
                    @enderror

                    @if ($categories->isEmpty())
                        <p class="field-hint">
                            لا توجد تصنيفات بعد.
                            <a href="{{ route('admin.categories.create') }}" class="font-bold text-brand-600">أضف
                                تصنيفاً أولاً</a>
                        </p>
                    @endif
                </div>

                <label
                    class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))
                        class="mt-1 h-5 w-5 rounded border-slate-300 text-brand-600 focus:ring-brand-200">
                    <span>
                        <span class="block text-sm font-bold text-slate-800">المنتج فعّال</span>
                        <span class="mt-0.5 block text-xs text-slate-400">عند الإلغاء يُخفى المنتج عن العملاء دون
                            حذفه.</span>
                    </span>
                </label>
                @error('is_active')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- بطاقة الصور --}}
            <div class="card p-6" x-data="{
                files: [],
                max: 5,
                add(event) {
                    const incoming = Array.from(event.target.files);
                    for (const file of incoming) {
                        if (this.files.length >= this.max) break;
                        const exists = this.files.some(f => f.name === file.name && f.size === file.size);
                        if (!exists) this.files.push(file);
                    }
                    this.sync();
                    event.target.value = '';
                },
                remove(index) {
                    this.files.splice(index, 1);
                    this.sync();
                },
                sync() {
                    const dt = new DataTransfer();
                    this.files.forEach(f => dt.items.add(f));
                    this.$refs.final.files = dt.files;
                },
                url(file) {
                    return URL.createObjectURL(file);
                }
            }">

                <label class="label">{{ $isEdit ? 'إضافة صور جديدة' : 'صور المنتج' }}</label>

                {{-- الحقل الحقيقي الذي يُرسل مع الفورم (مخفي) --}}
                <input type="file" name="images[]" multiple x-ref="final" style="display:none">

                {{-- حقل الاختيار الظاهر (لا يُرسل) --}}
                <label for="picker"
                    class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center transition hover:border-brand-500 hover:bg-brand-50">
                    <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm font-bold text-slate-700">اضغط لاختيار الصور</span>
                    <span class="text-xs text-slate-400">يمكنك الإضافة على دفعات</span>
                </label>
                <input type="file" id="picker" multiple accept="image/png,image/jpeg,image/webp"
                    @change="add($event)" style="display:none">

                <p class="field-hint">
                    <span x-text="files.length"></span> / <span x-text="max"></span> صور
                    (JPG أو PNG أو WEBP، بحد أقصى 2 ميجابايت للصورة).
                    @unless ($isEdit)
                        أول صورة تُعتمد كصورة رئيسية.
                    @endunless
                </p>

                @error('images')
                    <p class="field-error">{{ $message }}</p>
                @enderror
                @foreach ($errors->get('images.*') as $messages)
                    @foreach ($messages as $message)
                        <p class="field-error">{{ $message }}</p>
                    @endforeach
                @endforeach

                {{-- المعاينة: 3 صور في كل صف --}}
                <div x-show="files.length" x-cloak style="margin-top:16px;">
                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;">
                        <template x-for="(file, index) in files" :key="file.name + file.size">
                            <div
                                style="position:relative;aspect-ratio:1/1;overflow:hidden;border-radius:14px;border:1px solid #e2e8f0;background:#f8fafc;">
                                <img :src="url(file)" alt=""
                                    style="width:100%;height:100%;object-fit:contain;display:block;">

                                <span x-show="index === 0"
                                    style="position:absolute;bottom:6px;inset-inline-start:6px;background:#4f46e5;color:#fff;font-size:11px;font-weight:700;padding:2px 10px;border-radius:999px;">
                                    رئيسية
                                </span>

                                <button type="button" @click="remove(index)" aria-label="إزالة"
                                    style="position:absolute;top:6px;inset-inline-end:6px;width:26px;height:26px;border-radius:999px;background:#dc2626;color:#fff;font-size:12px;font-weight:700;border:0;cursor:pointer;line-height:26px;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,.3);">
                                    ✕
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- الأزرار --}}
    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row">
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">إلغاء</a>
        <button type="submit" class="btn btn-primary">
            {{ $isEdit ? 'حفظ التعديلات' : 'إنشاء المنتج' }}
        </button>
    </div>
</form>
