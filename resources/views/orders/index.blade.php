{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-4"><i class="bi bi-bag"></i> Мои заказы</h2>

{{-- Если заказов нет --}}
@if($orders->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> У вас ещё нет заказов.
        <a href="{{ route('home') }}" class="alert-link">Перейти в каталог</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>№ заказа</th>   {{-- Номер заказа --}}
                    <th>Дата</th>        {{-- Дата создания --}}
                    <th>Сумма</th>       {{-- Итоговая сумма --}}
                    <th>Статус</th>      {{-- Статус заказа --}}
                    <th>Действия</th>    {{-- Кнопки --}}
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        {{-- Номер заказа --}}
                        <td>#{{ $order->id }}</td>

                        {{-- Дата создания в формате дд.мм.гггг --}}
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>

                        {{-- Итоговая сумма --}}
                        <td class="fw-bold text-danger">
                            {{ number_format($order->total_price, 2, '.', ' ') }} ₽
                        </td>

                        {{-- Статус заказа с цветовой индикацией --}}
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

                        {{-- Кнопка просмотра заказа --}}
                        <td>
                            <a href="{{ route('orders.show', $order) }}"
                               class="btn btn-outline-dark btn-sm">
                                <i class="bi bi-eye"></i> Просмотр
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection