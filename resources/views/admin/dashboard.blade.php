<x-admin-layout title="لوحة التحكم">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">مرحباً، {{ auth()->user()->name }}</h1>
        <p class="mt-2 text-sm text-slate-500">اختر قسماً للبدء بالإدارة.</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.orders.index') }}" class="card p-6 transition hover:-translate-y-1 hover:shadow-lg">
            <h2 class="font-bold text-slate-900">الطلبات</h2>
            <p class="mt-1 text-sm text-slate-500">متابعة الطلبات وتحديث حالتها.</p>
        </a>
        <a href="{{ route('admin.products.index') }}" class="card p-6 transition hover:-translate-y-1 hover:shadow-lg">
            <h2 class="font-bold text-slate-900">المنتجات</h2>
            <p class="mt-1 text-sm text-slate-500">إضافة المنتجات وتعديلها.</p>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="card p-6 transition hover:-translate-y-1 hover:shadow-lg">
            <h2 class="font-bold text-slate-900">التصنيفات</h2>
            <p class="mt-1 text-sm text-slate-500">تنظيم تصنيفات المتجر.</p>
        </a>
    </div>

</x-admin-layout>
