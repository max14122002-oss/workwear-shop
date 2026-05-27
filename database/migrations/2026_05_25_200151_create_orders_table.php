<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — создаёт таблицу заказов
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();                                // Уникальный ID заказа
            $table->foreignId('user_id')                 // ID пользователя который сделал заказ
                  ->constrained()                        // Связь с таблицей users
                  ->onDelete('cascade');                 // Если удалить пользователя — его заказы тоже удалятся
            $table->string('status')->default('pending'); // Статус заказа: pending(ожидает), processing(в работе), completed(выполнен), cancelled(отменён)
            $table->decimal('total_price', 10, 2);       // Итоговая сумма заказа
            $table->string('address');                   // Адрес доставки
            $table->string('phone');                     // Телефон покупателя
            $table->text('comment')->nullable();         // Комментарий к заказу, может быть пустым
            $table->timestamps();                        // Дата создания и обновления
        });
    }

    // Метод down() — удаляет таблицу при откате
    public function down(): void
    {
        Schema::dropIfExists('orders'); // Удаляем таблицу orders
    }
};