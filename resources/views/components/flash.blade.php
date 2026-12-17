@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-red-200 bg-red-50 text-red-800',
    ];
@endphp

@foreach ($styles as $type => $class)
    @if (session($type))
        <div x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 5000)"
             x-show="show"
             x-transition.opacity
             role="alert"
             class="mb-6 flex items-center justify-between gap-3 rounded-xl border p-4 text-sm font-semibold {{ $class }}">
            <p>{{ session($type) }}</p>
            <button type="button" @click="show = false" aria-label="إغلاق" class="opacity-60 transition hover:opacity-100">✕</button>
        </div>
    @endif
@endforeach
