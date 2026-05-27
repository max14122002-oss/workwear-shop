<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — добавляет колонку full_name в таблицу orders
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // full_name — ФИО покупателя при оформлении заказа
            $table->string('full_name')->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('full_name');
        });
    }
};