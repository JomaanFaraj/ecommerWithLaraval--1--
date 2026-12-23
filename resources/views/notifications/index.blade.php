@php $layout = auth()->user()->isAdmin() ? 'admin-layout' : 'customer-layout'; @endphp

<x-dynamic-component :component="$layout" title="الإشعارات">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl font-extrabold text-slate-900">الإشعارات</h1>

        @if (auth()->user()->unreadNotifications()->exists())
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">تعليم الكل كمقروء</button>
            </form>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <div class="card px-6 py-16 text-center">
            <h2 class="text-lg font-bold text-slate-800">لا توجد إشعارات</h2>
            <p class="mt-2 text-sm text-slate-500">ستظهر هنا تحديثات طلباتك.</p>
        </div>
    @else
        <div class="card divide-y divide-slate-100 overflow-hidden">
            @foreach ($notifications as $notification)
                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-start gap-4 px-6 py-4 text-start transition hover:bg-slate-50 {{ $notification->read_at ? '' : 'bg-brand-50/50' }}">
                        <span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full {{ $notification->read_at ? 'bg-slate-200' : 'bg-brand-600' }}"></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-bold text-slate-900">{{ $notification->data['title'] ?? '' }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ $notification->data['message'] ?? '' }}</span>
                        </span>
                        <span class="shrink-0 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                    </button>
                </form>
            @endforeach
        </div>

        @if ($notifications->hasPages())
            <div class="mt-6">{{ $notifications->links() }}</div>
        @endif
    @endif

</x-dynamic-component>
