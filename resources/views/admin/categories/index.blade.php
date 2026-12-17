<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                        <span>لوحة التحكم</span>
                        <span>/</span>
                        <span class="text-indigo-600">التصنيفات</span>
                    </div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">إدارة التصنيفات</h1>
                    <p class="mt-2 text-sm text-slate-500">إدارة وتنظيم تصنيفات المنتجات في متجرك.</p>
                </div>

                <a href="{{ route('admin.categories.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    إضافة تصنيف جديد
                </a>
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800" role="alert">
                    <svg class="h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800" role="alert">
                    <svg class="h-6 w-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v4m0 4h.01M10.3 3.9L2.8 17.5A2 2 0 004.5 20h15a2 2 0 001.7-2.5L13.7 3.9a2 2 0 00-3.4 0z"/>
                    </svg>
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Statistics --}}
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">إجمالي التصنيفات</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($categories->total()) }}</h2>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">إجمالي المنتجات</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($totalProducts) }}</h2>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">تصنيفات بدون منتجات</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($emptyCategories) }}</h2>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">قائمة التصنيفات</h3>
                        <p class="mt-1 text-sm text-slate-500">جميع التصنيفات المسجلة في المتجر.</p>
                    </div>
                    <span class="w-fit rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                        {{ $categories->total() }} تصنيف
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-right">
                        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">التصنيف</th>
                                <th class="px-6 py-4">الرابط (Slug)</th>
                                <th class="px-6 py-4">عدد المنتجات</th>
                                <th class="px-6 py-4">تاريخ الإنشاء</th>
                                <th class="px-6 py-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($categories as $category)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-lg font-extrabold text-indigo-600">
                                                {{ mb_substr($category->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $category->name }}</p>
                                                <p class="mt-1 text-xs text-slate-400">ID: {{ $category->id }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span class="rounded-lg bg-slate-100 px-3 py-2 font-mono text-xs text-slate-600">
                                            {{ $category->slug }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                            {{ $category->products_count }} منتج
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-500">
                                        {{ $category->created_at->format('Y/m/d') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               class="rounded-lg bg-amber-50 p-2.5 text-amber-600 transition hover:bg-amber-100"
                                               title="تعديل">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.6a2 2 0 112.8 2.8L11.5 15H9v-2.5l9.6-9.6z"/>
                                                </svg>
                                            </a>

                                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                                  method="POST"
                                                  onsubmit="return confirm(@js('هل أنت متأكد من حذف التصنيف ' . $category->name . '؟'))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg bg-red-50 p-2.5 text-red-600 transition hover:bg-red-100"
                                                        title="حذف">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M19 7l-.9 12.1A2 2 0 0116.1 21H7.9a2 2 0 01-2-1.9L5 7m4 0V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14M10 11v6m4-6v6"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <h3 class="text-lg font-bold text-slate-800">لا توجد تصنيفات حتى الآن</h3>
                                        <p class="mt-2 text-sm text-slate-500">ابدأ بإضافة أول تصنيف لمتجرك.</p>
                                        <a href="{{ route('admin.categories.create') }}"
                                           class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-700">
                                            إضافة أول تصنيف
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                    <div class="border-t border-slate-100 px-6 py-5">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
