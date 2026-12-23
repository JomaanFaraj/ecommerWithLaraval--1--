@props(['text' => true, 'size' => 'md'])

@php
    $box = $size === 'lg' ? 'h-14 w-14 rounded-2xl' : 'h-9 w-9 rounded-xl';
    $icon = $size === 'lg' ? 'h-8 w-8' : 'h-5 w-5';
    $label = $size === 'lg' ? 'text-3xl' : 'text-xl';
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-3 font-extrabold']) }}>
    <span class="grid {{ $box }} shrink-0 place-items-center bg-brand-600 text-white shadow-lg shadow-brand-200">
        {{-- حقيبة تسوق --}}
        <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 7h12l1 13H5L6 7z"/>
            <path d="M9 7a3 3 0 016 0"/>
        </svg>
    </span>

    @if ($text)
        <span class="{{ $label }}">{{ config('app.name') }}</span>
    @endif
</span>
