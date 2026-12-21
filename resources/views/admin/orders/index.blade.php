<x-admin-layout title="الطلبات">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">إدارة الطلبات</h1>
        <p class="mt-2 text-sm text-slate-500">تابع الطلبات وحدّث حالتها.</p>
    </div>

    {{-- الفلاتر --}}
    <form method="GET" action="{{ route('admin.orders.index') }}"
          class="card mb-6 grid gap-4 p-4 sm:grid-cols-3 sm:items-end">
        <div class="sm:col-span-2">
            <label for="q" class="label">بحث</label>
            <input type="search" name="q" id="q" value="{{ request('q') }}"
                   placeholder="رقم الطلب أو اسم المستلم أو الهاتف" class="input">
        </div>

        <div>
            <label for="status" class="label">الحالة</label>
            <select name="status" id="status" class="input" onchange="this.form.submit()">
                <option value="">كل الحالات</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s->value }}" @selected($current === $s)>{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 text-start">رقم الطلب</th>
                        <th class="px-6 py-4 text-start">العميل</th>
                        <th class="px-6 py-4 text-start">التاريخ</th>
                        <th class="px-6 py-4 text-start">الإجمالي</th>
                        <th class="px-6 py-4 text-start">الحالة</th>
                        <th class="px-6 py-4 text-center">التفاصيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-6 py-4 font-mono text-sm font-bold text-slate-900" dir="ltr">
                                {{ $order->number }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $order->shipping_name }}</p>
                                <p class="text-xs text-slate-400">{{ $order->items_count }} صنف</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                {{ $order->created_at->format('Y/m/d H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-bold text-slate-900">
                                {{ number_format((float) $order->total, 2) }}
                                <span class="text-xs font-medium text-slate-400">{{ config('app.currency') }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-order-status :status="$order->status" />
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm">عرض</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <h3 class="text-lg font-bold text-slate-800">لا توجد طلبات</h3>
                                <p class="mt-2 text-sm text-slate-500">لا طلبات تطابق الفلاتر الحالية.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">{{ $orders->links() }}</div>
        @endif
    </div>

</x-admin-layout>
