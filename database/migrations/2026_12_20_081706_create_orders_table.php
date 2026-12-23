
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // المستخدم صاحب الطلب
            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            // رقم الطلب المقروء والفريد
            $table->string('number')->unique();

            // حالة الطلب
            $table->string('status')->default('pending');

            // إجمالي قيمة الطلب
            $table->decimal('total', 12, 2);

            // بيانات التوصيل
            $table->string('shipping_name');
            $table->string('shipping_phone');
            $table->text('shipping_address');

            // ملاحظات إضافية (اختيارية)
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
