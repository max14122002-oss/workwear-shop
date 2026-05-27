<?php

namespace App\Http\Controllers;

use App\Models\Order;     // Подключаем модель Order
use App\Models\OrderItem; // Подключаем модель OrderItem
use App\Models\CartItem;  // Подключаем модель CartItem
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Метод index() — показывает список заказов пользователя
    public function index()
    {
        // Получаем все заказы текущего пользователя, сортируем по дате (новые первые)
        $orders = Order::where('user_id', auth()->id())
                       ->orderBy('created_at', 'desc')
                       ->get();

        // Передаём данные в шаблон resources/views/orders/index.blade.php
        return view('orders.index', compact('orders'));
    }

    // Метод show() — показывает страницу одного заказа
    public function show(Order $order)
    {
        // Подгружаем позиции заказа с данными о товарах
        $order->load('items.product');

        // Передаём данные в шаблон resources/views/orders/show.blade.php
        return view('orders.show', compact('order'));
    }

    // Метод checkout() — показывает страницу оформления заказа
    public function checkout()
    {
        // Получаем товары из корзины текущего пользователя
        $cartItems = CartItem::where('user_id', auth()->id())
                             ->with('product')
                             ->get();

        // Если корзина пуста — перенаправляем в корзину
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                             ->with('error', 'Ваша корзина пуста!');
        }

        // Считаем итоговую сумму
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Передаём данные в шаблон resources/views/orders/checkout.blade.php
        return view('orders.checkout', compact('cartItems', 'total'));
    }

    // Метод store() — создаёт новый заказ
public function store(Request $request)
{
    // Валидация данных формы
    $request->validate([
        'full_name' => 'required|string|max:255', // ФИО обязательно
        'address'   => 'required|string|max:255', // Адрес обязателен
        'phone'     => 'required|string|max:20',  // Телефон обязателен
        'comment'   => 'nullable|string',          // Комментарий необязателен
    ]);

    // Получаем товары из корзины
    $cartItems = CartItem::where('user_id', auth()->id())
                         ->with('product')
                         ->get();

    // Если корзина пуста — перенаправляем обратно
    if ($cartItems->isEmpty()) {
        return redirect()->route('cart.index')
                         ->with('error', 'Ваша корзина пуста!');
    }

    // Считаем итоговую сумму заказа
    $total = $cartItems->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });

    // Создаём заказ в БД
    $order = Order::create([
        'user_id'     => auth()->id(),
        'full_name'   => $request->full_name,  // ФИО покупателя
        'status'      => 'pending',
        'total_price' => $total,
        'address'     => $request->address,
        'phone'       => $request->phone,
        'comment'     => $request->comment,
    ]);

    // Создаём позиции заказа
    foreach ($cartItems as $cartItem) {
        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $cartItem->product_id,
            'quantity'   => $cartItem->quantity,
            'price'      => $cartItem->product->price,
            'size'       => $cartItem->size,  // Сохраняем размер
        ]);
    }

    // Очищаем корзину
    CartItem::where('user_id', auth()->id())->delete();

    return redirect()->route('orders.show', $order)
                     ->with('success', 'Заказ успешно оформлен!');
}
}