<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — создаёт таблицу корзины (товары которые пользователь добавил но ещё не купил)
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();                          // Уникальный ID записи в корзине
            $table->foreignId('user_id')           // ID пользователя которому принадлежит корзина
                  ->constrained()                  // Связь с таблицей users
                  ->onDelete('cascade');           // Если удалить пользователя — его корзина тоже удалится
            $table->foreignId('product_id')        // ID товара в корзине
                  ->constrained()                  // Связь с таблицей products
                  ->onDelete('cascade');           // Если удалить товар — он уберётся из всех корзин
            $table->integer('quantity');           // Количество единиц товара в корзине (например: 3 пары перчаток)
            $table->timestamps();                  // Дата создания и обновления
        });
    }

    // Метод down() — удаляет таблицу при откате
    public function down(): void
    {
        Schema::dropIfExists('cart_items'); // Удаляем таблицу cart_items
    }
};