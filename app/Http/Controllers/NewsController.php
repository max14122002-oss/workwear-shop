<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // Метод index() — показывает список всех новостей и акций
    public function index(Request $request)
    {
        // Получаем тип из URL: ?type=news или ?type=promo
        $type = $request->get('type', 'news'); // По умолчанию показываем новости

        // Получаем активные новости нужного типа, сортируем по дате публикации
        $news = News::active()
                    ->ofType($type)
                    ->orderBy('published_at', 'desc')
                    ->paginate(6); // По 6 на странице

        // Передаём данные в шаблон
        return view('news.index', compact('news', 'type'));
    }

    // Метод show() — показывает одну новость
    public function show(News $news)
    {
        // Laravel автоматически найдёт новость по ID
        return view('news.show', compact('news'));
    }
}