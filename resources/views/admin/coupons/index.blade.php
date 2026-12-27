    <x-admin-layout title="الكوبونات">

    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">كوبونات الخصم</h1>
            <p class="mt-2 text-sm text-slate-500">أنشئ أكواد خصم وتحكم بصلاحيتها واستخدامها.</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">إضافة كوبون</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500">
                    <tr>
                        <th class="px-6 py-4 text-start">الكود</th>
                        <th class="px-6 py-4 text-start">الخصم</th>
                        <th class="px-6 py-4 text-start">الاستخدام</th>
                        <th class="px-6 py-4 text-start">الانتهاء</th>
                        <th class="px-6 py-4 text-start">الحالة</th>
                        <th class="px-6 py-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($coupons as $coupon)
                        @php $expired = $coupon->expires_at && $coupon->expires_at->isPast(); @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-6 py-4 font-mono font-bold text-slate-900" dir="ltr">{{ $coupon->code }}</td>
                            <td class="whitespace-nowrap px-6 py-4 font-bold">
                                @if ($coupon->type === \App\Enums\CouponType::Percent)
                                    {{ rtrim(rtrim($coupon->value, '0'), '.') }}%
                                @else
                                    {{ App\Support\Money::format($coupon->value) }} {{ config('app.currency') }}
                                @endif
                                @if ($coupon->min_order)
                                    <p class="text-xs font-normal text-slate-400">من {{ App\Support\Money::format($coupon->min_order) }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm {{ $expired ? 'text-red-600' : 'text-slate-500' }}">
                                {{ $coupon->expires_at?->format('Y/m/d H:i') ?? 'بلا انتهاء' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($expired)
                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">منتهي</span>
                                @elseif ($coupon->is_active)
                                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">فعّال</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-500">موقوف</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-secondary btn-sm">تعديل</a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                                          onsubmit="return confirm(@js('حذف الكوبون ' . $coupon->code . '؟'))">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-red-600 hover:bg-red-50">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <h3 class="text-lg font-bold text-slate-800">لا توجد كوبونات</h3>
                                <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary mt-5">إضافة أول كوبون</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($coupons->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">{{ $coupons->links() }}</div>
        @endif
    </div>

</x-admin-layout>
