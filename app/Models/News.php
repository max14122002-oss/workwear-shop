<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'title',         // Заголовок новости
        'excerpt',       // Краткое описание
        'content',       // Полный текст
        'image',         // Путь к картинке
        'type',          // Тип: news или promo
        'is_active',     // Опубликована или нет
        'published_at',  // Дата публикации
    ];

    // Автоматически преобразуем поле published_at в объект даты
    protected $casts = [
        'published_at' => 'datetime',
        'is_active'    => 'boolean',
    ];

    // Scope — фильтр для получения только активных новостей
    // Вызов: News::active()->get()
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope — фильтр только новостей
    // Вызов: News::ofType('news')->get()
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}