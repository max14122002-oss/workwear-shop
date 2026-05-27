<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'user_id',      // ID пользователя который сделал заказ
        'full_name',    // ФИО покупателя
        'status',       // Статус заказа (pending, processing, completed, cancelled)
        'total_price',  // Итоговая сумма заказа
        'address',      // Адрес доставки
        'phone',        // Телефон покупателя
        'comment',      // Комментарий к заказу
    ];

    // Связь: заказ принадлежит одному пользователю
    // Вызов: $order->user — вернёт пользователя который сделал заказ
    public function user()
    {
        return $this->belongsTo(User::class); // belongsTo = "принадлежит"
    }

    // Связь: заказ имеет много позиций (товаров внутри заказа)
    // Вызов: $order->items — вернёт все товары в этом заказе
    public function items()
    {
        return $this->hasMany(OrderItem::class); // hasMany = "имеет много"
    }
}