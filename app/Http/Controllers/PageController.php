<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Метод about() — страница "О нас"
    public function about()
    {
        return view('pages.about');
    }

    // Метод sitemap() — карта сайта
    public function sitemap()
    {
    return view('pages.sitemap');
    }

    // Метод contacts() — страница "Контакты"
    public function contacts()
    {
        return view('pages.contacts');
    }

    // Метод send() — обработка формы обратной связи
    public function send(Request $request)
    {
        // Валидация данных формы
        $request->validate([
            'name'    => 'required|string|max:255', // ФИО обязательно
            'email'   => 'required|email',           // Email обязателен
            'message' => 'required|string',          // Сообщение обязательно
        ]);

        // В реальном проекте здесь была бы отправка email
        // Для курсовой просто показываем сообщение об успехе

        return redirect()->route('contacts')
                         ->with('contact_success',
                                'Ваше сообщение отправлено! Мы свяжемся с вами в ближайшее время.');
    }
}