<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'name',          // Название товара
        'description',   // Описание товара
        'price',         // Цена товара
        'stock',         // Количество на складе
        'sizes',         // Доступные размеры товара (XS,S,M,L,XL,XXL)
        'image',         // Путь к картинке
        'category_id',   // ID категории
        'is_active',     // Активен ли товар
    ];

    // Связь: товар принадлежит одной категории
    // Вызов: $product->category — вернёт категорию этого товара
    public function category()
    {
        return $this->belongsTo(Category::class); // belongsTo = "принадлежит"
    }

    // Связь: товар может быть в many позициях заказов
    // Вызов: $product->orderItems — вернёт все позиции заказов с этим товаром
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class); // hasMany = "имеет много"
    }

    // Связь: товар может быть в many корзинах
    // Вызов: $product->cartItems — вернёт все записи корзин с этим товаром
    public function cartItems()
    {
        return $this->hasMany(CartItem::class); // hasMany = "имеет много"
    }
}