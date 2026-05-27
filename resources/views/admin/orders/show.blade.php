{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-bag"></i> Заказ #{{ $order->id }}</h2>
    <div class="d-flex gap-2">
        {{-- Кнопка изменить статус --}}
        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Изменить статус
        </a>
        {{-- Кнопка назад --}}
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Назад
        </a>
    </div>
</div>

<div class="row">
    {{-- Левая колонка — информация о заказе --}}
    <div class="col-md-4">
        {{-- Данные заказа --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Данные заказа</h5>
            </div>
            <div class="card-body">
                {{-- Статус --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">Статус:</span>
                    @if($order->status === 'pending')
                        <span class="badge bg-warning text-dark">Ожидает</span>
                    @elseif($order->status === 'processing')
                        <span class="badge bg-info">В обработке</span>
                    @elseif($order->status === 'completed')
                        <span class="badge bg-success">Выполнен</span>
                    @elseif($order->status === 'cancelled')
                        <span class="badge bg-danger">Отменён</span>
                    @endif
                </p>
                {{-- Дата --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">Дата:</span>
                    <span>{{ $order->created_at->format('d.m.Y H:i') }}</span>
                </p>
                {{-- Итоговая сумма --}}
                <p class="d-flex justify-content-between fw-bold fs-5">
                    <span>Итого:</span>
                    <span class="text-danger">
                        {{ number_format($order->total_price, 2, '.', ' ') }} ₽
                    </span>
                </p>
            </div>
        </div>

        {{-- Данные покупателя --}}
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Покупатель</h5>
            </div>
            <div class="card-body">
                {{-- Имя пользователя --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">Имя:</span>
                    <span>{{ $order->user->name }}</span>
                </p>
                {{-- ФИО покупателя --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">ФИО:</span>
                    <span>{{ $order->full_name }}</span>
                </p>
                {{-- Email --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">Email:</span>
                    <span>{{ $order->user->email }}</span>
                </p>
                {{-- Телефон --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">Телефон:</span>
                    <span>{{ $order->phone }}</span>
                </p>
                {{-- Адрес --}}
                <p class="d-flex justify-content-between">
                    <span class="text-muted">Адрес:</span>
                    <span class="text-end">{{ $order->address }}</span>
                </p>
                {{-- Комментарий если есть --}}
                @if($order->comment)
                    <p class="d-flex justify-content-between">
                        <span class="text-muted">Комментарий:</span>
                        <span class="text-end">{{ $order->comment }}</span>
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Правая колонка — список товаров --}}
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Товары в заказе</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Товар</th>
                            <th>Размер</th>
                            <th>Цена</th>
                            <th>Кол-во</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                {{-- Название товара --}}
                                <td>{{ $item->product->name }}</td>
                                {{-- Размер --}}
                                <td>
                                    @if($item->size)
                                        <span class="badge bg-secondary">{{ $item->size }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                {{-- Цена за единицу --}}
                                <td>{{ number_format($item->price, 2, '.', ' ') }} ₽</td>
                                {{-- Количество --}}
                                <td>{{ $item->quantity }} шт.</td>
                                {{-- Сумма за позицию --}}
                                <td class="fw-bold">
                                    {{ number_format($item->price * $item->quantity, 2, '.', ' ') }} ₽
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection