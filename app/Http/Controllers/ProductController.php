<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Метод index() — показывает каталог товаров с фильтрами
    public function index(Request $request)
    {
        // Получаем только корневые категории с их подкатегориями
        $rootCategories = Category::roots()->with('children')->get();

        // Начинаем строить запрос
        $query = Product::where('is_active', true)->with('category');

        // Фильтр по категории
        if ($request->has('category') && $request->category != '') {
            $category = Category::find($request->category);

            if ($category) {
                // Если выбрана корневая категория — показываем товары всех подкатегорий
                if ($category->children->count() > 0) {
                    $childIds = $category->children->pluck('id')->toArray();
                    $query->whereIn('category_id', $childIds);
                } else {
                    // Если выбрана подкатегория — показываем только её товары
                    $query->where('category_id', $category->id);
                }
            }
        }

        // Фильтр по минимальной цене
        if ($request->has('price_min') && $request->price_min != '') {
            $query->where('price', '>=', $request->price_min);
        }

        // Фильтр по максимальной цене
        if ($request->has('price_max') && $request->price_max != '') {
            $query->where('price', '<=', $request->price_max);
        }

        // Поиск по названию
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Выполняем запрос с пагинацией
        $products = $query->paginate(12);

        return view('products.index', compact('products', 'rootCategories'));
    }

    // Метод show() — показывает страницу одного товара
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}