@props(['user', 'size' => 'h-9 w-9'])

@if ($user->avatarUrl())
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
         {{ $attributes->class([$size, 'rounded-full object-cover']) }}>
@else
    <span {{ $attributes->class([$size, 'grid place-items-center rounded-full bg-brand-100 text-sm font-extrabold text-brand-700']) }}>
        {{ $user->initial() }}
    </span>
@endif
