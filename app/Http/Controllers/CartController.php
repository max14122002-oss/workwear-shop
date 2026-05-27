<?php

namespace App\Http\Controllers;

use App\Models\CartItem;  // Подключаем модель CartItem
use App\Models\Product;   // Подключаем модель Product
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Метод index() — показывает содержимое корзины
    public function index()
    {
        // Получаем все товары в корзине текущего пользователя
        // with('product') — подгружаем данные о товаре для каждой записи
        $cartItems = CartItem::where('user_id', auth()->id())
                             ->with('product')
                             ->get();

        // Считаем итоговую сумму корзины
        // Для каждого товара умножаем цену на количество и суммируем
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Передаём данные в шаблон resources/views/cart/index.blade.php
        return view('cart.index', compact('cartItems', 'total'));
    }

// Метод add() — добавляет товар в корзину
public function add(Request $request, Product $product)
{
    // Валидация размера если у товара есть размеры
    if ($product->sizes) {
        $request->validate([
            'size' => 'required|string', // Размер обязателен если есть размеры
        ]);
    }

    $size = $request->size ?? null; // Получаем выбранный размер

    // Проверяем есть ли уже этот товар с таким же размером в корзине
    $cartItem = CartItem::where('user_id', auth()->id())
                        ->where('product_id', $product->id)
                        ->where('size', $size)
                        ->first();

    if ($cartItem) {
        // Если товар с таким размером уже в корзине — увеличиваем количество
        $cartItem->increment('quantity');
    } else {
        // Создаём новую запись
        CartItem::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'quantity'   => 1,
            'size'       => $size,
        ]);
    }

    return redirect()->back()->with('success', 'Товар добавлен в корзину!');
}

    // Метод update() — изменяет количество товара в корзине
    public function update(Request $request, CartItem $cartItem)
    {
        // Проверяем что quantity — целое число больше 1
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Обновляем количество товара
        $cartItem->update(['quantity' => $request->quantity]);

        // Перенаправляем обратно с сообщением об успехе
        return redirect()->back()->with('success', 'Корзина обновлена!');
    }

    // Метод remove() — удаляет товар из корзины
    public function remove(CartItem $cartItem)
    {
        // Удаляем запись из БД
        $cartItem->delete();

        // Перенаправляем обратно с сообщением об успехе
        return redirect()->back()->with('success', 'Товар удалён из корзины!');
    }
}