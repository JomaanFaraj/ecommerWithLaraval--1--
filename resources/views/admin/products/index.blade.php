<x-admin-layout title="المنتجات">

    {{-- Header --}}
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <span>لوحة التحكم</span>
                <span>/</span>
                <span class="text-brand-600">المنتجات</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">إدارة المنتجات</h1>
            <p class="mt-2 text-sm text-slate-500">أضف منتجاتك وتحكم بأسعارها ومخزونها وصورها.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            إضافة منتج جديد
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-900">قائمة المنتجات</h3>
                <p class="mt-1 text-sm text-slate-500">جميع المنتجات المسجلة في المتجر.</p>
            </div>
            <span class="w-fit rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                {{ $products->total() }} منتج
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead class="bg-slate-50 text-xs font-bold tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 text-start">المنتج</th>
                        <th class="px-6 py-4 text-start">التصنيف</th>
                        <th class="px-6 py-4 text-start">السعر</th>
                        <th class="px-6 py-4 text-start">المخزون</th>
                        <th class="px-6 py-4 text-start">الحالة</th>
                        <th class="px-6 py-4 text-center">الإجراءات</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="transition hover:bg-slate-50/80">

                            {{-- المنتج --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                        @if($product->primaryImage)
                                            <img src="{{ asset('storage/' . $product->primaryImage->path) }}"
                                                 alt="{{ $product->name }}"
                                                 class="h-full w-full object-cover"
                                                 onerror="this.hidden = true; this.nextElementSibling.classList.replace('hidden', 'flex')">
                                        @endif
                                        <div class="{{ $product->primaryImage ? 'hidden' : 'flex' }} h-full w-full items-center justify-center text-slate-300">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="max-w-[16rem] truncate font-bold text-slate-900">{{ $product->name }}</p>
                                        <p class="mt-1 font-mono text-xs text-slate-400" dir="ltr">{{ $product->slug }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- التصنيف --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                    {{ $product->category->name }}
                                </span>
                            </td>

                            {{-- السعر --}}
                            <td class="whitespace-nowrap px-6 py-4 font-bold text-slate-900">
                                {{ number_format((float) $product->price, 2) }}
                                <span class="text-xs font-medium text-slate-400">ر.ي</span>
                            </td>

                            {{-- المخزون --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($product->stock === 0)
                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">نفد المخزون</span>
                                @elseif($product->stock <= 5)
                                    <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">{{ $product->stock }} (منخفض)</span>
                                @else
                                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">{{ $product->stock }}</span>
                                @endif
                            </td>

                            {{-- الحالة --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold
                                    {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $product->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $product->is_active ? 'فعّال' : 'مخفي' }}
                                </span>
                            </td>

                            {{-- الإجراءات --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="rounded-lg bg-amber-50 p-2.5 text-amber-600 transition hover:bg-amber-100"
                                       title="تعديل">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.6a2 2 0 112.8 2.8L11.5 15H9v-2.5l9.6-9.6z"/>
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm(@js('هل أنت متأكد من حذف المنتج ' . $product->name . '؟ سيتم حذف صوره أيضاً.'))">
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
                            <td colspan="6" class="px-6 py-16 text-center">
                                <h3 class="text-lg font-bold text-slate-800">لا توجد منتجات حتى الآن</h3>
                                <p class="mt-2 text-sm text-slate-500">ابدأ بإضافة أول منتج لمتجرك.</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-primary mt-5">إضافة أول منتج</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</x-admin-layout>
