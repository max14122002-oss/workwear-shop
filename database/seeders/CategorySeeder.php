<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Корневые категории
        $mens = Category::create([
            'parent_id' => null,
            'name'      => 'Мужская спецодежда',
            'slug'      => 'muzhskaya-spetsodezhda',
        ]);

        $womens = Category::create([
            'parent_id' => null,
            'name'      => 'Женская спецодежда',
            'slug'      => 'zhenskaya-spetsodezhda',
        ]);

        // Подкатегории мужской спецодежды
        Category::create(['parent_id' => $mens->id, 'name' => 'Куртки и жилеты', 'slug' => 'muzhskiye-kurtki']);
        Category::create(['parent_id' => $mens->id, 'name' => 'Брюки и полукомбинезоны', 'slug' => 'muzhskiye-bryuki']);
        Category::create(['parent_id' => $mens->id, 'name' => 'Комбинезоны', 'slug' => 'muzhskiye-kombinezonyi']);
        Category::create(['parent_id' => $mens->id, 'name' => 'Зимняя спецодежда', 'slug' => 'muzhskaya-zimnyaya']);

        // Подкатегории женской спецодежды
        Category::create(['parent_id' => $womens->id, 'name' => 'Куртки и жилеты', 'slug' => 'zhenskiye-kurtki']);
        Category::create(['parent_id' => $womens->id, 'name' => 'Брюки и полукомбинезоны', 'slug' => 'zhenskiye-bryuki']);
        Category::create(['parent_id' => $womens->id, 'name' => 'Комбинезоны', 'slug' => 'zhenskiye-kombinezonyi']);
        Category::create(['parent_id' => $womens->id, 'name' => 'Зимняя спецодежда', 'slug' => 'zhenskaya-zimnyaya']);
    }
}