<x-customer-layout title="المتجر">

    {{-- شريط الفلترة --}}
    <form action="{{ route('shop.index') }}" method="GET"
          class="card mb-8 grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">

        <div class="lg:col-span-2">
            <label for="q" class="label">بحث</label>
            <input type="search" name="q" id="q" value="{{ request('q') }}"
                   placeholder="اسم المنتج أو وصفه..." class="input">
        </div>

        <div>
            <label for="category" class="label">التصنيف</label>
            <select name="category" id="category" class="input">
                <option value="">كل التصنيفات</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="sort" class="label">الترتيب</label>
            <select name="sort" id="sort" class="input">
                <option value="">الأحدث</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>السعر: من الأقل</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>السعر: من الأعلى</option>
            </select>
        </div>

        <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
            <button type="submit" class="btn btn-primary">تطبيق</button>
            @if (request()->hasAny(['q', 'category', 'sort']))
                <a href="{{ route('shop.index') }}" class="btn btn-secondary">مسح الفلاتر</a>
            @endif
        </div>
    </form>

    {{-- عدد النتائج --}}
    <p class="mb-4 text-sm text-slate-500">
        {{ $products->total() }} منتج
        @if (request('q'))
            لنتائج البحث عن «<span class="font-bold text-slate-800">{{ request('q') }}</span>»
        @endif
    </p>

    {{-- الشبكة --}}
    @if ($products->isEmpty())
        <div class="card px-6 py-16 text-center">
            <h2 class="text-lg font-bold text-slate-800">لا توجد منتجات مطابقة</h2>
            <p class="mt-2 text-sm text-slate-500">جرّب كلمة بحث مختلفة أو امسح الفلاتر.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary mt-5">عرض كل المنتجات</a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        @if ($products->hasPages())
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    @endif

</x-customer-layout>
