<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — создаёт таблицу позиций заказа (каждый товар внутри заказа)
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();                          // Уникальный ID позиции
            $table->foreignId('order_id')          // ID заказа к которому относится позиция
                  ->constrained()                  // Связь с таблицей orders
                  ->onDelete('cascade');           // Если удалить заказ — его позиции тоже удалятся
            $table->foreignId('product_id')        // ID товара в этой позиции
                  ->constrained()                  // Связь с таблицей products
                  ->onDelete('cascade');           // Если удалить товар — позиции тоже удалятся
            $table->integer('quantity');           // Количество единиц товара в позиции (например: 2 куртки)
            $table->decimal('price', 10, 2);       // Цена товара на момент заказа (фиксируем, вдруг цена изменится)
            $table->timestamps();                  // Дата создания и обновления
        });
    }

    // Метод down() — удаляет таблицу при откате
    public function down(): void
    {
        Schema::dropIfExists('order_items'); // Удаляем таблицу order_items
    }
};