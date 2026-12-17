<x-admin-layout title="إضافة منتج">

    <div class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('admin.products.index') }}" class="transition hover:text-brand-600">المنتجات</a>
        <span>/</span>
        <span class="font-semibold text-brand-600">إضافة منتج</span>
    </div>

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">إضافة منتج جديد</h1>
        <p class="mt-2 text-sm text-slate-500">أدخل بيانات المنتج وارفع صوره.</p>
    </div>

    @include('admin.products._form', ['product' => $product, 'categories' => $categories])

</x-admin-layout>
