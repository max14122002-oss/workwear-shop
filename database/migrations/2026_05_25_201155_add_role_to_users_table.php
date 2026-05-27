<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Метод up() — добавляет колонку role в таблицу users
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Добавляем колонку role после колонки email
            // По умолчанию все новые пользователи получают роль 'user'
            $table->string('role')->default('user')->after('email');
        });
    }

    // Метод down() — удаляет колонку role при откате миграции
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role'); // Удаляем колонку role
        });
    }
};