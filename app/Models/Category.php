<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'parent_id', // ID родительской категории (null = корневая категория)
        'name',      // Название категории
        'slug',      // URL-имя категории
    ];

    // Связь: категория принадлежит родительской категории
    // Вызов: $category->parent — вернёт родительскую категорию
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Связь: категория имеет много дочерних категорий
    // Вызов: $category->children — вернёт все подкатегории
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Связь: категория имеет много товаров
    // Вызов: $category->products — вернёт все товары этой категории
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Scope — только корневые категории (без родителя)
    // Вызов: Category::roots()->get()
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }
}