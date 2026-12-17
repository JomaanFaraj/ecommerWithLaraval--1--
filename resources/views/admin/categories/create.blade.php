<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.categories.index') }}" class="transition hover:text-indigo-600">التصنيفات</a>
                <span>/</span>
                <span class="font-semibold text-indigo-600">إضافة تصنيف</span>
            </div>

            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-slate-900">إضافة تصنيف جديد</h1>
                <p class="mt-2 text-sm text-slate-500">أضف تصنيفاً جديداً لتنظيم منتجات متجرك.</p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-l from-indigo-50 to-white px-6 py-6">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M4 6h7v5H4zM13 6h7v5h-7zM4 13h7v5H4zM13 13h7v5h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">معلومات التصنيف</h2>
                            <p class="mt-1 text-sm text-slate-500">أدخل بيانات التصنيف الجديد.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('admin.categories._form', ['category' => $category])
                </div>
            </div>

            <p class="mt-5 text-center text-xs text-slate-400">
                تأكد من صحة البيانات قبل إنشاء التصنيف.
            </p>
        </div>
    </div>
</x-app-layout>
