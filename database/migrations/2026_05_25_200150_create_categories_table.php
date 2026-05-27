<?php

// Подключаем нужные классы Laravel
use Illuminate\Database\Migrations\Migration; // Базовый класс миграции
use Illuminate\Database\Schema\Blueprint;     // Класс для описания колонок таблицы
use Illuminate\Support\Facades\Schema;        // Класс для работы со структурой БД

// Возвращаем анонимный класс миграции
return new class extends Migration
{
    // Метод up() выполняется когда мы запускаем миграцию (php artisan migrate)
    public function up(): void
    {
        // Создаём таблицу 'categories' в базе данных
        Schema::create('categories', function (Blueprint $table) {
            $table->id();              // Колонка id — автоматический уникальный номер (1, 2, 3...)
            $table->string('name');    // Колонка name — название категории (строка, макс 255 символов)
            $table->string('slug')->unique(); // Колонка slug — URL-имя категории (например: "workwear"), unique = не повторяется
            $table->timestamps();      // Колонки created_at и updated_at — дата создания и обновления записи
        });
    }

    // Метод down() выполняется при откате миграции (php artisan migrate:rollback)
    public function down(): void
    {
        Schema::dropIfExists('categories'); // Удаляем таблицу если она существует
    }
};