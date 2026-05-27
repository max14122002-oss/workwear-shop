<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class NewsController extends Controller
{
    // Метод index() — список всех новостей в админке
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.news.index', compact('news'));
    }

    // Метод create() — форма создания новости
    public function create()
    {
        return view('admin.news.create');
    }

    // Метод store() — сохраняет новость в БД
    public function store(Request $request)
    {
        // Валидация данных
        $request->validate([
            'title'        => 'required|string|max:255', // Заголовок обязателен
            'excerpt'      => 'required|string',          // Анонс обязателен
            'content'      => 'required|string',          // Текст обязателен
            'type'         => 'required|in:news,promo',   // Тип должен быть news или promo
            'image'        => 'nullable|image|max:2048',  // Картинка необязательна
            'is_active'    => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // Обрабатываем загрузку картинки
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news', 'public');
        }

        // Создаём новость в БД
        News::create([
            'title'        => $request->title,
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'type'         => $request->type,
            'image'        => $imagePath,
            'is_active'    => $request->boolean('is_active'),
            // Если дата не указана — используем текущую дату
            'published_at' => $request->published_at ?? Carbon::now(),
        ]);

        return redirect()->route('admin.news.index')
                         ->with('success', 'Новость успешно создана!');
    }

    // Метод edit() — форма редактирования новости
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    // Метод update() — обновляет новость в БД
    public function update(Request $request, News $news)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'required|string',
            'content'      => 'required|string',
            'type'         => 'required|in:news,promo',
            'image'        => 'nullable|image|max:2048',
            'is_active'    => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // Обрабатываем загрузку новой картинки
        $imagePath = $news->image;
        if ($request->hasFile('image')) {
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $imagePath = $request->file('image')->store('news', 'public');
        }

        // Обновляем новость в БД
        $news->update([
            'title'        => $request->title,
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'type'         => $request->type,
            'image'        => $imagePath,
            'is_active'    => $request->boolean('is_active'),
            'published_at' => $request->published_at ?? $news->published_at,
        ]);

        return redirect()->route('admin.news.index')
                         ->with('success', 'Новость успешно обновлена!');
    }

    // Метод destroy() — удаляет новость
    public function destroy(News $news)
    {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        $news->delete();

        return redirect()->route('admin.news.index')
                         ->with('success', 'Новость успешно удалена!');
    }

    // Метод show() — не используется но требуется для resource
    public function show(News $news)
    {
        return redirect()->route('admin.news.index');
    }
}