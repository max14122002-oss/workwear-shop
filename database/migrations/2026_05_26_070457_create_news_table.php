<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — создаёт таблицу новостей
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();                                    // Уникальный ID новости
            $table->string('title');                         // Заголовок новости
            $table->text('excerpt');                         // Краткое описание (анонс)
            $table->longText('content');                     // Полный текст новости
            $table->string('image')->nullable();             // Картинка новости
            $table->enum('type', ['news', 'promo']);         // Тип: новость или акция
            $table->boolean('is_active')->default(true);     // Опубликована или нет
            $table->timestamp('published_at')->nullable();   // Дата публикации
            $table->timestamps();                            // Дата создания и обновления
        });
    }

    // Метод down() — удаляет таблицу при откате
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};