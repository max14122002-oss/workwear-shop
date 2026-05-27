<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — добавляет колонку sizes в таблицу products
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // sizes — доступные размеры товара через запятую
            // Например: "XS,S,M,L,XL,XXL"
            $table->string('sizes')->nullable()->after('stock');
        });
    }

    // Метод down() — удаляет колонку при откате
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('sizes');
        });
    }
};