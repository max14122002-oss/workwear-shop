{{-- Используем админский layout --}}
@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Изменить статус заказа #{{ $order->id }}</h2>
    {{-- Кнопка назад --}}
    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        {{-- Форма изменения статуса --}}
        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf
            @method('PUT') {{-- Указываем что это PUT запрос --}}

            {{-- Текущая информация о заказе --}}
            <div class="alert alert-light border mb-4">
                <p class="mb-1"><strong>Заказ:</strong> #{{ $order->id }}</p>
                <p class="mb-1"><strong>Покупатель:</strong> {{ $order->user->name }}</p>
                <p class="mb-0"><strong>Сумма:</strong>
                    {{ number_format($order->total_price, 2, '.', ' ') }} ₽
                </p>
            </div>

            {{-- Выбор нового статуса --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Статус заказа *</label>
                <select name="status"
                        class="form-select @error('status') is-invalid @enderror">
                    {{-- Каждый option — это возможный статус --}}
                    <option value="pending"
                            {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>
                        ⏳ Ожидает обработки
                    </option>
                    <option value="processing"
                            {{ old('status', $order->status) === 'processing' ? 'selected' : '' }}>
                        🔄 В обработке
                    </option>
                    <option value="completed"
                            {{ old('status', $order->status) === 'completed' ? 'selected' : '' }}>
                        ✅ Выполнен
                    </option>
                    <option value="cancelled"
                            {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>
                        ❌ Отменён
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Кнопки --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-check-lg"></i> Сохранить статус
                </button>
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="btn btn-outline-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection