<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order; // Подключаем модель Order
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Метод index() — список всех заказов в админке
    public function index()
    {
        // Получаем все заказы с данными о пользователях, сортируем по дате (новые первые)
        $orders = Order::with('user')
                       ->orderBy('created_at', 'desc')
                       ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    // Метод show() — страница одного заказа в админке
    public function show(Order $order)
    {
        // Подгружаем позиции заказа с товарами и данные о пользователе
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    // Метод edit() — форма редактирования статуса заказа
    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    // Метод update() — обновляет статус заказа
    public function update(Request $request, Order $order)
    {
        // Валидация — статус должен быть одним из допустимых значений
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            // pending    = ожидает обработки
            // processing = в обработке
            // completed  = выполнен
            // cancelled  = отменён
        ]);

        // Обновляем статус заказа
        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.show', $order)
                         ->with('success', 'Статус заказа обновлён!');
    }

    // Метод destroy() — удаляет заказ из БД
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Заказ успешно удалён!');
    }

    // Методы create и store не нужны — заказы создаются только пользователями
    public function create()
    {
        return redirect()->route('admin.orders.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.orders.index');
    }
}