<x-auth-layout title="تأكيد البريد" heading="تحقق من بريدك"
               subheading="أرسلنا رابط التأكيد إلى بريدك. اضغطه لتفعيل حسابك وإتمام الطلبات.">

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            تم إرسال رابط تأكيد جديد إلى بريدك.
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-full">إعادة إرسال رابط التأكيد</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary w-full">تسجيل الخروج</button>
        </form>
    </div>

    <p class="mt-6 text-center text-xs text-slate-400">لم يصلك شيء؟ راجع مجلد الرسائل غير المرغوبة (Spam).</p>

</x-auth-layout>
