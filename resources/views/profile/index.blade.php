{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-4"><i class="bi bi-person-circle"></i> Личный кабинет</h2>

<div class="row">
    {{-- Левая колонка — данные пользователя --}}
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Мои данные</h5>
            </div>
            <div class="card-body">
                <p><strong>Имя:</strong> {{ auth()->user()->name }}</p>
                <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                <p><strong>Роль:</strong>
                    @if(auth()->user()->isAdmin())
                        <span class="badge bg-danger">Администратор</span>
                    @else
                        <span class="badge bg-secondary">Покупатель</span>
                    @endif
                </p>
                <p><strong>Дата регистрации:</strong>
                    {{ auth()->user()->created_at->format('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Правая колонка — последние заказы --}}
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between">
                <h5 class="mb-0">Последние заказы</h5>
                <a href="{{ route('orders.index') }}" class="text-white small">
                    Все заказы →
                </a>
            </div>
            <div class="card-body p-0">
                @php
                    $orders = auth()->user()->orders()->latest()->take(5)->get();
                @endphp
                @if($orders->isEmpty())
                    <div class="p-3 text-muted">
                        У вас ещё нет заказов.
                        <a href="{{ route('home') }}">Перейти в каталог</a>
                    </div>
                @else
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>№</th>
                                <th>Дата</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d.m.Y') }}</td>
                                    <td class="text-danger fw-bold">
                                        {{ number_format($order->total_price, 2, '.', ' ') }} ₽
                                    </td>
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
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}"
                                           class="btn btn-outline-dark btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection