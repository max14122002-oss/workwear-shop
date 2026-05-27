<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — добавляет колонку parent_id в таблицу categories
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // parent_id — ID родительской категории
            // nullable — может быть пустым (для категорий верхнего уровня)
            // after('id') — добавляем после колонки id
            $table->foreignId('parent_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('categories') // Ссылается на эту же таблицу
                  ->onDelete('cascade');       // При удалении родителя удаляются дочерние
        });
    }

    // Метод down() — удаляет колонку при откате
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['parent_id']); // Сначала удаляем связь
            $table->dropColumn('parent_id');    // Потом удаляем колонку
        });
    }
};