<div dir="rtl" style="font-family: Tahoma, Arial, sans-serif; line-height: 1.9;">
    <h2>أهلاً {{ $user->name }} 👋</h2>
    <p>يسعدنا انضمامك إلى {{ config('app.name') }}. حسابك جاهز، ويمكنك التسوق من الآن.</p>
    <p>
        <a href="{{ route('shop.index') }}"
           style="background:#4f46e5;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;display:inline-block;">
            تصفّح المتجر
        </a>
    </p>
    <p style="color:#64748b;font-size:13px;">
        ستصلك رسالة منفصلة لتأكيد بريدك الإلكتروني، فتأكيده يتيح لك إتمام الطلبات.
    </p>
</div>
