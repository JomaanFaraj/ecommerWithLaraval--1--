
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // الطلب الذي ينتمي إليه هذا العنصر
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            // المنتج المرتبط بالعنصر (يمكن أن يكون null)
            $table->foreignId('product_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // نسخة من اسم المنتج وقت الشراء
            $table->string('product_name');

            // نسخة من سعر المنتج وقت الشراء
            $table->decimal('price', 10, 2);

            // الكمية المطلوبة
            $table->unsignedInteger('quantity');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
