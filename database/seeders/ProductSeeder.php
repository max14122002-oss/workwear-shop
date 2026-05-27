<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Получаем ID подкатегорий по slug
        $mKurtki      = Category::where('slug', 'muzhskiye-kurtki')->first()->id;
        $mBryuki      = Category::where('slug', 'muzhskiye-bryuki')->first()->id;
        $mKombi       = Category::where('slug', 'muzhskiye-kombinezonyi')->first()->id;
        $mZima        = Category::where('slug', 'muzhskaya-zimnyaya')->first()->id;
        $zKurtki      = Category::where('slug', 'zhenskiye-kurtki')->first()->id;
        $zBryuki      = Category::where('slug', 'zhenskiye-bryuki')->first()->id;
        $zKombi       = Category::where('slug', 'zhenskiye-kombinezonyi')->first()->id;
        $zZima        = Category::where('slug', 'zhenskaya-zimnyaya')->first()->id;

        $products = [
            // Мужские куртки и жилеты
            [
                'name'        => 'Куртка рабочая мужская утеплённая',
                'description' => 'Тёплая рабочая куртка для мужчин. Водоотталкивающая ткань, светоотражающие элементы.',
                'price'       => 3500.00,
                'stock'       => 50,
                'sizes'       => 'S,M,L,XL,XXL',
                'image'       => null,
                'category_id' => $mKurtki,
                'is_active'   => true,
            ],
            [
                'name'        => 'Жилет сигнальный мужской',
                'description' => 'Сигнальный жилет для работы на дороге и стройке. Соответствует ГОСТ.',
                'price'       => 450.00,
                'stock'       => 100,
                'sizes'       => 'M,L,XL,XXL',
                'image'       => null,
                'category_id' => $mKurtki,
                'is_active'   => true,
            ],
            // Мужские брюки
            [
                'name'        => 'Брюки рабочие мужские летние',
                'description' => 'Лёгкие рабочие брюки из прочной ткани. Множество карманов.',
                'price'       => 1800.00,
                'stock'       => 60,
                'sizes'       => '46,48,50,52,54,56',
                'image'       => null,
                'category_id' => $mBryuki,
                'is_active'   => true,
            ],
            [
                'name'        => 'Полукомбинезон мужской рабочий',
                'description' => 'Прочный полукомбинезон для строительных работ.',
                'price'       => 2200.00,
                'stock'       => 40,
                'sizes'       => '48,50,52,54,56',
                'image'       => null,
                'category_id' => $mBryuki,
                'is_active'   => true,
            ],
            // Мужские комбинезоны
            [
                'name'        => 'Комбинезон рабочий мужской',
                'description' => 'Прочный рабочий комбинезон для различных видов работ.',
                'price'       => 3200.00,
                'stock'       => 35,
                'sizes'       => '48,50,52,54',
                'image'       => null,
                'category_id' => $mKombi,
                'is_active'   => true,
            ],
            // Мужская зимняя спецодежда
            [
                'name'        => 'Костюм зимний мужской рабочий',
                'description' => 'Тёплый зимний костюм для работы при температуре до -40°C.',
                'price'       => 5500.00,
                'stock'       => 25,
                'sizes'       => 'M,L,XL,XXL',
                'image'       => null,
                'category_id' => $mZima,
                'is_active'   => true,
            ],
            // Женские куртки и жилеты
            [
                'name'        => 'Куртка рабочая женская',
                'description' => 'Рабочая куртка для женщин. Удобный крой, яркие цвета.',
                'price'       => 3000.00,
                'stock'       => 40,
                'sizes'       => 'XS,S,M,L,XL',
                'image'       => null,
                'category_id' => $zKurtki,
                'is_active'   => true,
            ],
            [
                'name'        => 'Жилет сигнальный женский',
                'description' => 'Сигнальный жилет приталенного кроя для женщин.',
                'price'       => 400.00,
                'stock'       => 80,
                'sizes'       => 'XS,S,M,L',
                'image'       => null,
                'category_id' => $zKurtki,
                'is_active'   => true,
            ],
            // Женские брюки
            [
                'name'        => 'Брюки рабочие женские',
                'description' => 'Удобные рабочие брюки для женщин с множеством карманов.',
                'price'       => 1600.00,
                'stock'       => 50,
                'sizes'       => '42,44,46,48,50',
                'image'       => null,
                'category_id' => $zBryuki,
                'is_active'   => true,
            ],
            // Женские комбинезоны
            [
                'name'        => 'Комбинезон рабочий женский',
                'description' => 'Удобный рабочий комбинезон приталенного кроя.',
                'price'       => 2800.00,
                'stock'       => 30,
                'sizes'       => '42,44,46,48',
                'image'       => null,
                'category_id' => $zKombi,
                'is_active'   => true,
            ],
            // Женская зимняя спецодежда
            [
                'name'        => 'Костюм зимний женский рабочий',
                'description' => 'Тёплый зимний костюм для женщин для работы на улице.',
                'price'       => 5000.00,
                'stock'       => 20,
                'sizes'       => 'XS,S,M,L,XL',
                'image'       => null,
                'category_id' => $zZima,
                'is_active'   => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}