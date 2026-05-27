<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;              // Подключаем модель User
use Illuminate\Support\Facades\Hash; // Подключаем класс для хеширования пароля

class AdminSeeder extends Seeder
{
    // Метод run() — создаёт администратора в БД
    public function run(): void
    {
        // Создаём пользователя с ролью admin
        User::create([
            'name'     => 'Администратор',        // Имя администратора
            'email'    => 'admin@workwear.com',    // Email для входа
            'password' => Hash::make('admin123'),  // Пароль (хешируем перед сохранением)
            'role'     => 'admin',                 // Устанавливаем роль администратора
        ]);
    }
}