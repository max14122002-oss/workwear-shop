{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<h2 class="mb-4"><i class="bi bi-bag"></i> Заказы</h2>

<div class="card shadow">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>№</th>
                    <th>Покупатель</th>
                    <th>Телефон</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        {{-- Номер заказа --}}
                        <td>#{{ $order->id }}</td>

                        {{-- Имя покупателя --}}
                        <td>{{ $order->user->name }}</td>

                        {{-- Телефон --}}
                        <td>{{ $order->phone }}</td>

                        {{-- Итоговая сумма --}}
                        <td class="text-danger fw-bold">
                            {{ number_format($order->total_price, 2, '.', ' ') }} ₽
                        </td>

                        {{-- Статус с цветовой индикацией --}}
                        <td>
                            @if($order->status === 'pending')
                                <span class="badge bg-warning text-dark">Ожидает</span>
                            @elseif($order->status === 'processing')
                                <span class="badge bg-info">В обработке</span>
                            @elseif($order->status === 'completed')
                                <span class="badge bg-success">Выполнен</span>
                            @elseif($order->status === 'cancelled')
                                <span class="badge bg-danger">Отменён</span>
                            @endif
                        </td>

                        {{-- Дата создания --}}
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>

                        {{-- Кнопки действий --}}
                        <td>
                            <div class="d-flex gap-1">
                                {{-- Просмотр заказа --}}
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{-- Редактировать статус --}}
                                <a href="{{ route('admin.orders.edit', $order) }}"
                                   class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                {{-- Удалить заказ --}}
                                <form method="POST"
                                      action="{{ route('admin.orders.destroy', $order) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Удалить заказ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- Пагинация --}}
    <div class="card-footer">
        {{ $orders->links() }}
    </div>
</div>
@endsection