<x-admin-layout title="تعديل منتج">

    <div class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('admin.products.index') }}" class="transition hover:text-brand-600">المنتجات</a>
        <span>/</span>
        <span class="font-semibold text-brand-600">تعديل منتج</span>
    </div>

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">تعديل المنتج</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $product->name }}</p>
    </div>

    {{-- الصور الحالية (خارج فورم التعديل) --}}
    <div class="card mb-6 p-6 sm:p-8">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">الصور الحالية</h2>
            <span class="text-xs text-slate-400">{{ $product->images->count() }} صورة</span>
        </div>

        @if($product->images->isEmpty())
            <p class="rounded-xl bg-slate-50 p-6 text-center text-sm text-slate-500">
                لا توجد صور لهذا المنتج. أضف صوراً من النموذج بالأسفل.
            </p>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @foreach($product->images as $image)
                    <div class="overflow-hidden rounded-2xl border {{ $image->is_primary ? 'border-brand-500 ring-4 ring-brand-100' : 'border-slate-200' }}">
                        <div class="relative aspect-square bg-slate-100">
                            <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $product->name }}"
                                 class="h-full w-full object-cover"
                                 onerror="this.hidden = true">
                            @if($image->is_primary)
                                <span class="absolute start-2 top-2 rounded-full bg-brand-600 px-2.5 py-1 text-[11px] font-bold text-white">رئيسية</span>
                            @endif
                        </div>

                        <div class="flex gap-2 p-2">
                            @unless($image->is_primary)
                                <form action="{{ route('admin.product-images.primary', $image) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary btn-sm w-full">جعلها رئيسية</button>
                                </form>
                            @endunless

                            <form action="{{ route('admin.product-images.destroy', $image) }}" method="POST"
                                  class="{{ $image->is_primary ? 'flex-1' : '' }}"
                                  onsubmit="return confirm('هل تريد حذف هذه الصورة؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm {{ $image->is_primary ? 'w-full' : '' }}" title="حذف">
                                    {{ $image->is_primary ? 'حذف' : '🗑' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @include('admin.products._form', ['product' => $product, 'categories' => $categories])

</x-admin-layout>
