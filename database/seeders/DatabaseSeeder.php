<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Метод run() — запускает все seeders по порядку
    public function run(): void
    {
        // Порядок важен! Сначала категории, потом товары
        $this->call([
            AdminSeeder::class,    // Создаём администратора
            CategorySeeder::class, // Создаём категории
            ProductSeeder::class,  // Создаём товары
            NewsSeeder::class, // Новости
        ]);
    }
}