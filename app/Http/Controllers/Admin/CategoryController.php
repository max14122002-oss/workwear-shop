<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category; // Подключаем модель Category
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Для генерации slug

class CategoryController extends Controller
{
    // Метод index() — список всех категорий в админке
    public function index()
    {
        // Получаем все категории, считаем количество товаров в каждой
        $categories = Category::withCount('products')->get();

        return view('admin.categories.index', compact('categories'));
    }

    // Метод create() — форма создания новой категории
    public function create()
    {
        return view('admin.categories.create');
    }

    // Метод store() — сохраняет новую категорию в БД
    public function store(Request $request)
    {
        // Валидация данных формы
        $request->validate([
            'name' => 'required|string|max:255', // Название обязательно
        ]);

        // Создаём категорию в БД
        Category::create([
            'name' => $request->name,
            // Автоматически генерируем slug из названия
            // Например: "Куртки и жилеты" -> "kurtki-i-zhilety"
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Категория успешно создана!');
    }

    // Метод edit() — форма редактирования категории
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Метод update() — обновляет категорию в БД
    public function update(Request $request, Category $category)
    {
        // Валидация данных формы
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Обновляем категорию в БД
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name), // Обновляем slug
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Категория успешно обновлена!');
    }

    // Метод destroy() — удаляет категорию из БД
    public function destroy(Category $category)
    {
        // Удаляем категорию (товары удалятся автоматически через cascade)
        $category->delete();

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Категория успешно удалена!');
    }

    // Метод show() — не используется но требуется для resource
    public function show(Category $category)
    {
        return redirect()->route('admin.categories.index');
    }
}