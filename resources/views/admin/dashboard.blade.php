{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Панель управления</h2>

<div class="row g-4">
    {{-- Карточка — количество товаров --}}
    <div class="col-md-3">
        <div class="card bg-dark text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-muted">Товаров</h6>
                    <h2 class="fw-bold">{{ \App\Models\Product::count() }}</h2>
                </div>
                <i class="bi bi-box-seam" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.products.index') }}" class="text-white text-decoration-none small">
                    Управление товарами →
                </a>
            </div>
        </div>
    </div>

    {{-- Карточка — количество заказов --}}
    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Заказов</h6>
                    <h2 class="fw-bold">{{ \App\Models\Order::count() }}</h2>
                </div>
                <i class="bi bi-bag" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.orders.index') }}" class="text-dark text-decoration-none small">
                    Управление заказами →
                </a>
            </div>
        </div>
    </div>

    {{-- Карточка — новые заказы (статус pending) --}}
    <div class="col-md-3">
        <div class="card bg-danger text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Новых заказов</h6>
                    <h2 class="fw-bold">{{ \App\Models\Order::where('status', 'pending')->count() }}</h2>
                </div>
                <i class="bi bi-bell" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.orders.index') }}" class="text-white text-decoration-none small">
                    Просмотреть →
                </a>
            </div>
        </div>
    </div>

    {{-- Карточка — количество категорий --}}
    <div class="col-md-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Категорий</h6>
                    <h2 class="fw-bold">{{ \App\Models\Category::count() }}</h2>
                </div>
                <i class="bi bi-tags" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.categories.index') }}" class="text-white text-decoration-none small">
                    Управление категориями →
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Последние заказы --}}
<div class="card shadow mt-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Последние заказы</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>№</th>
                    <th>Покупатель</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                {{-- Берём последние 5 заказов --}}
                @foreach(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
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
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="btn btn-outline-dark btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection