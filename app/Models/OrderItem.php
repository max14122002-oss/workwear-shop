<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'order_id',    // ID заказа к которому относится позиция
        'product_id',  // ID товара в этой позиции
        'quantity',    // Количество единиц товара
        'price',       // Цена товара на момент заказа
        'size',      // Выбранный размер товара
    ];

    // Связь: позиция принадлежит одному заказу
    // Вызов: $orderItem->order — вернёт заказ к которому относится позиция
    public function order()
    {
        return $this->belongsTo(Order::class); // belongsTo = "принадлежит"
    }

    // Связь: позиция относится к одному товару
    // Вызов: $orderItem->product — вернёт товар этой позиции
    public function product()
    {
        return $this->belongsTo(Product::class); // belongsTo = "принадлежит"
    }
}