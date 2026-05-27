<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    // Метод handle() — проверяет является ли пользователь администратором
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем: авторизован ли пользователь И является ли он администратором
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            // Если нет — перенаправляем на главную страницу с сообщением об ошибке
            return redirect('/')->with('error', 'У вас нет доступа к этой странице.');
        }

        // Если пользователь администратор — пропускаем запрос дальше
        return $next($request);
    }
}