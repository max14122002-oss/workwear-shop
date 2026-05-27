<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Список полей которые можно заполнять через форму
    protected $fillable = [
        'name',      // Имя пользователя
        'email',     // Email пользователя
        'password',  // Пароль (хранится в зашифрованном виде)
        'role',      // Роль пользователя: 'user' или 'admin'
    ];

    // Список полей которые скрыты при преобразовании в JSON
    protected $hidden = [
        'password',        // Пароль никогда не показываем
        'remember_token',  // Токен "запомнить меня" тоже скрываем
    ];

    // Преобразование типов полей
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Дата верификации email как объект даты
            'password' => 'hashed',            // Пароль автоматически хешируется при сохранении
        ];
    }

    // Метод проверки: является ли пользователь администратором
    // Вызов: $user->isAdmin() — вернёт true если пользователь админ
    public function isAdmin(): bool
    {
        return $this->role === 'admin'; // Сравниваем роль с 'admin'
    }

    // Связь: пользователь имеет много заказов
    // Вызов: $user->orders — вернёт все заказы пользователя
    public function orders()
    {
        return $this->hasMany(Order::class); // hasMany = "имеет много"
    }

    // Связь: пользователь имеет много записей в корзине
    // Вызов: $user->cartItems — вернёт все товары в корзине пользователя
    public function cartItems()
    {
        return $this->hasMany(CartItem::class); // hasMany = "имеет много"
    }
}