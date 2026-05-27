<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — добавляет колонку size в таблицу cart_items
    public function up(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // size — выбранный размер товара (например: M, L, XL или 48, 50)
            $table->string('size')->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn('size');
        });
    }
};