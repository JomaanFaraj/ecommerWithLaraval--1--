@php
    $unread = auth()->user()->unreadNotifications()->count();
    $latest = auth()->user()->notifications()->latest()->limit(6)->get();
@endphp

<div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false" @click.outside="open = false">

    <button type="button" @click="open = !open" aria-label="الإشعارات"
            class="btn btn-secondary btn-sm relative">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>
        </svg>
        الإشعارات

        @if ($unread > 0)
            <span class="absolute -top-2 -end-2 grid h-5 min-w-5 place-items-center rounded-full bg-red-600 px-1 text-[11px] font-bold text-white">
                {{ $unread > 99 ? '99+' : $unread }}
            </span>
        @endif
    </button>

    <div x-show="open" x-cloak x-transition
         class="absolute end-0 z-50 mt-2 w-80 max-w-[90vw] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">

        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <h3 class="text-sm font-bold text-slate-900">الإشعارات</h3>

            @if ($unread > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-brand-600 hover:underline">تعليم الكل كمقروء</button>
                </form>
            @endif
        </div>

        <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
            @forelse ($latest as $notification)
                <li>
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-start gap-3 px-4 py-3 text-start transition hover:bg-slate-50 {{ $notification->read_at ? '' : 'bg-brand-50/50' }}">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-slate-200' : 'bg-brand-600' }}"></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-slate-900">{{ $notification->data['title'] ?? '' }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">{{ $notification->data['message'] ?? '' }}</span>
                                <span class="mt-1 block text-[11px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                            </span>
                        </button>
                    </form>
                </li>
            @empty
                <li class="px-4 py-10 text-center text-sm text-slate-400">لا توجد إشعارات</li>
            @endforelse
        </ul>

        <a href="{{ route('notifications.index') }}"
           class="block border-t border-slate-100 px-4 py-3 text-center text-xs font-bold text-slate-600 transition hover:bg-slate-50">
            عرض كل الإشعارات
        </a>
    </div>
</div>
