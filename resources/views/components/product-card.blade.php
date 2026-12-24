@props(['product'])

@php
    $outOfStock = $product->stock === 0;
@endphp

<a href="{{ route('shop.show', $product) }}"
   class="card group flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">

    <div class="relative aspect-square overflow-hidden bg-slate-100">
        @if ($product->primaryImage)
            <img src="{{ asset('storage/' . $product->primaryImage->path) }}"
                 alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                 onerror="this.hidden = true">
        @endif

        @if ($outOfStock)
            <span class="absolute start-3 top-3 rounded-full bg-red-600 px-3 py-1 text-xs font-bold text-white">نفد المخزون</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-1 p-4">
        <span class="text-xs font-bold text-brand-600">{{ $product->category->name }}</span>
        <h3 class="line-clamp-2 font-bold text-slate-900">{{ $product->name }} </h3>

        <p class="mt-auto pt-2 text-lg font-extrabold text-slate-900">
            {{ number_format((float) $product->price, 2) }} 
            <span class="text-xs font-medium text-slate-400">{{ config('app.currency') }}</span>
        </p>
    </div>
</a>
