@props(['active' => false])

<a {{ $attributes->class([
    'flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold transition',
    'bg-brand-50 text-brand-700' => $active,
    'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $active,
]) }}>
    {{ $slot }}
</a>
