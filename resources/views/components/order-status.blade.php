@props(['status'])

@php
    $classes = match ($status) {
        \App\Enums\OrderStatus::Pending => 'bg-amber-50 text-amber-700',
        \App\Enums\OrderStatus::Processing => 'bg-blue-50 text-blue-700',
        \App\Enums\OrderStatus::Shipped => 'bg-indigo-50 text-indigo-700',
        \App\Enums\OrderStatus::Delivered => 'bg-emerald-50 text-emerald-700',
        \App\Enums\OrderStatus::Cancelled => 'bg-red-50 text-red-700',
    };
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-bold {{ $classes }}">
    {{ $status->label() }}
</span>
