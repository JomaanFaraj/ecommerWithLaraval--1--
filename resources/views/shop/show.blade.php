<x-customer-layout :title="$product->name">

    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('shop.index') }}" class="transition hover:text-brand-600">المتجر</a>
        <span>/</span>
        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
            class="transition hover:text-brand-600">
            {{ $product->category->name }}
        </a>
        <span>/</span>
        <span class="font-semibold text-slate-800">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2">

        {{-- معرض الصور --}}
        @php
            $gallery = $product->images->sortByDesc('is_primary')->values();
        @endphp

        <div x-data="{ current: 0 }">
            <div class="card relative aspect-square overflow-hidden bg-slate-100">
                @forelse ($gallery as $i => $image)
                    <img x-show="current === {{ $i }}" src="{{ asset('storage/' . $image->path) }}"
                        alt="{{ $product->name }}" class="h-full w-full object-contain">
                @empty
                    <div class="grid h-full w-full place-items-center text-sm text-slate-400">لا توجد صورة</div>
                @endforelse
            </div>

            @if ($gallery->count() > 1)
                <div class="mt-3 grid grid-cols-5 gap-2">
                    @foreach ($gallery as $i => $image)
                        <button type="button" @click="current = {{ $i }}"
                            :class="current === {{ $i }} ? 'ring-4 ring-brand-100 border-brand-500' :
                                'border-slate-200'"
                            class="aspect-square overflow-hidden rounded-xl border bg-slate-100">
                            <img src="{{ asset('storage/' . $image->path) }}" alt=""
                                class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- التفاصيل --}}
        <div>
            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                {{ $product->category->name }}
            </span>

            <h1 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $product->name }}</h1>

            <p class="mt-4 text-3xl font-extrabold text-brand-600">
               {{ number_format((float) $product->price, 2) }} <p>ر.ي</p>
                <span class="text-base font-medium text-slate-400">{{ config('app.currency') }}</span>
            </p>
                {{-- السلة --}}
            <div class="mt-4">
                @if ($product->stock === 0)
                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">نفد المخزون</span>
                @elseif ($product->stock <= 5)
                    <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                        متبقي {{ $product->stock }} فقط
                    </span>
                @else
                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">متوفر</span>
                @endif
            </div>

            <div class="mt-6 whitespace-pre-line leading-8 text-slate-600">{{ $product->description }}</div>
            <div class="mt-8">
                @error('cart')
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-semibold text-red-700">
                        {{ $message }}
                    </div>
                @enderror

                @if ($product->stock === 0)
                    <button type="button" class="btn btn-secondary w-full sm:w-auto" disabled>غير متوفر</button>
                @else
                    <form action="{{ route('cart.store', $product) }}" method="POST"
                        class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        @csrf

                        <div class="sm:w-32">
                            <label for="quantity" class="label">الكمية</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1"
                                max="{{ min($product->stock, 99) }}" dir="ltr" class="input">
                        </div>

                        <button type="submit" class="btn btn-primary w-full sm:w-auto">أضف إلى السلة</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- منتجات مشابهة --}}
    @if ($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="mb-6 text-xl font-extrabold text-slate-900">منتجات مشابهة</h2>
            <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif

</x-customer-layout>
