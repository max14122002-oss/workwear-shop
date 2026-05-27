<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — создаёт таблицу товаров
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();                                // Уникальный ID товара
            $table->string('name');                      // Название товара (например: "Куртка рабочая")
            $table->text('description')->nullable();     // Описание товара, nullable = может быть пустым
            $table->decimal('price', 10, 2);             // Цена товара (10 цифр всего, 2 после запятой, например: 1500.00)
            $table->integer('stock')->default(0);        // Количество на складе, по умолчанию 0
            $table->string('image')->nullable();         // Путь к картинке товара, может быть пустым
            $table->foreignId('category_id')             // ID категории к которой относится товар
                  ->constrained()                        // Создаёт связь с таблицей categories
                  ->onDelete('cascade');                 // Если удалить категорию — товары тоже удалятся
            $table->boolean('is_active')->default(true); // Активен ли товар (true = виден в магазине)
            $table->timestamps();                        // Дата создания и обновления
        });
    }

    // Метод down() — удаляет таблицу при откате
    public function down(): void
    {
        Schema::dropIfExists('products'); // Удаляем таблицу products
    }
};