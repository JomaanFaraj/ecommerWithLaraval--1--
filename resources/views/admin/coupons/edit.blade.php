{{-- edit --}}
<x-admin-layout title="تعديل كوبون">
    <h1 class="mb-8 text-3xl font-extrabold text-slate-900">تعديل الكوبون</h1>
    @include('admin.coupons._form', ['coupon' => $coupon])
</x-admin-layout>
