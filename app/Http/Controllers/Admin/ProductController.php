<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;  // Подключаем модель Product
use App\Models\Category; // Подключаем модель Category
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Для работы с файлами (картинки)

class ProductController extends Controller
{
    // Метод index() — список всех товаров в админке
    public function index()
    {
        // Получаем все товары с категориями, сортируем по дате создания
        $products = Product::with('category')->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    // Метод create() — форма создания нового товара
    public function create()
    {
        // Получаем все категории для выпадающего списка
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    // Метод store() — сохраняет новый товар в БД
    public function store(Request $request)
    {
        // Валидация данных формы
        $request->validate([
            'name'        => 'required|string|max:255', // Название обязательно
            'description' => 'nullable|string',          // Описание необязательно
            'price'       => 'required|numeric|min:0',  // Цена обязательна и >= 0
            'stock'       => 'required|integer|min:0',  // Количество обязательно и >= 0
            'category_id' => 'required|exists:categories,id', // Категория должна существовать
            'image'       => 'nullable|image|max:2048', // Картинка необязательна, макс 2МБ
            'is_active'   => 'boolean',                  // Активность — булево значение
        ]);

        // Обрабатываем загрузку картинки
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Сохраняем картинку в папку storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Создаём товар в БД
        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'category_id' => $request->category_id,
            'image'       => $imagePath,
            'is_active'   => $request->boolean('is_active'), // boolean() вернёт true/false
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Товар успешно создан!');
    }

    // Метод edit() — форма редактирования товара
    public function edit(Product $product)
    {
        // Получаем все категории для выпадающего списка
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Метод update() — обновляет товар в БД
    public function update(Request $request, Product $product)
    {
        // Валидация данных формы
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
        ]);

        // Обрабатываем загрузку новой картинки
        $imagePath = $product->image; // Оставляем старую картинку по умолчанию
        if ($request->hasFile('image')) {
            // Удаляем старую картинку если она есть
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Сохраняем новую картинку
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Обновляем товар в БД
        $product->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'category_id' => $request->category_id,
            'image'       => $imagePath,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Товар успешно обновлён!');
    }

    // Метод destroy() — удаляет товар из БД
    public function destroy(Product $product)
    {
        // Удаляем картинку товара если она есть
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Удаляем товар из БД
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Товар успешно удалён!');
    }

    // Метод show() — не используется в админке но требуется для resource
    public function show(Product $product)
    {
        return redirect()->route('admin.products.index');
    }
}