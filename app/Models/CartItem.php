<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'user_id',     // ID пользователя которому принадлежит корзина
        'product_id',  // ID товара в корзине
        'quantity',    // Количество единиц товара в корзине
        'size',      // Выбранный размер товара
    ];

    // Связь: запись корзины принадлежит одному пользователю
    // Вызов: $cartItem->user — вернёт пользователя которому принадлежит эта запись
    public function user()
    {
        return $this->belongsTo(User::class); // belongsTo = "принадлежит"
    }

    // Связь: запись корзины относится к одному товару
    // Вызов: $cartItem->product — вернёт товар из этой записи корзины
    public function product()
    {
        return $this->belongsTo(Product::class); // belongsTo = "принадлежит"
    }
}