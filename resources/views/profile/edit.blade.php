@php $layout = auth()->user()->isAdmin() ? 'admin-layout' : 'customer-layout'; @endphp

<x-dynamic-component :component="$layout" title="الملف الشخصي">
    <h1 class="mb-6 text-3xl font-extrabold text-slate-900">الملف الشخصي</h1>

    <div class="mx-auto max-w-3xl space-y-6">
        <div class="card p-6 sm:p-8">@include('profile.partials.update-profile-information-form')</div>
        <div class="card p-6 sm:p-8">@include('profile.partials.update-password-form')</div>
        @unless (auth()->user()->isAdmin())
            <div class="card border-red-100 p-6 sm:p-8">@include('profile.partials.delete-user-form')</div>
        @endunless
    </div>
</x-dynamic-component>
