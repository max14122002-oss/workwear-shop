{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-4"><i class="bi bi-cart"></i> Корзина</h2>

{{-- Если корзина пуста --}}
@if($cartItems->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Ваша корзина пуста.
        <a href="{{ route('home') }}" class="alert-link">Перейти в каталог</a>
    </div>
@else
    <div class="row">
        {{-- Левая колонка — список товаров в корзине --}}
        <div class="col-md-8">
            @foreach($cartItems as $item)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            {{-- Картинка товара --}}
                            <div class="col-md-2">
                                @if($item->product->image)
                                    <img src="{{ Storage::url($item->product->image) }}"
                                         class="img-fluid rounded" alt="{{ $item->product->name }}">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center
                                                justify-content-center" style="height: 60px;">
                                        <i class="bi bi-image text-white"></i>
                                    </div>
                                @endif
                            </div>

                            {{-- Название и цена товара --}}
                            <div class="col-md-4">
                                <h6 class="mb-1">{{ $item->product->name }}</h6>
                                {{-- Показываем размер если он выбран --}}
                                @if($item->size)
                                  <small class="badge bg-secondary">Размер: {{ $item->size }}</small>
                                 @endif
                                <span class="text-danger fw-bold">
                                    {{ number_format($item->product->price, 2, '.', ' ') }} ₽
                                </span>
                            </div>

                            {{-- Форма изменения количества --}}
                            <div class="col-md-3">
                                <form method="POST" action="{{ route('cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH') {{-- Указываем метод PATCH --}}
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="quantity"
                                               value="{{ $item->quantity }}"
                                               min="1" class="form-control">
                                        <button type="submit" class="btn btn-outline-dark">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {{-- Сумма за позицию --}}
                            <div class="col-md-2 text-end fw-bold">
                                {{ number_format($item->product->price * $item->quantity, 2, '.', ' ') }} ₽
                            </div>

                            {{-- Кнопка удалить из корзины --}}
                            <div class="col-md-1 text-end">
                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf
                                    @method('DELETE') {{-- Указываем метод DELETE --}}
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Правая колонка — итого и оформление --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Итого</h5>
                </div>
                <div class="card-body">
                    {{-- Количество товаров --}}
                    <p class="d-flex justify-content-between">
                        <span>Товаров:</span>
                        <span>{{ $cartItems->count() }} шт.</span>
                    </p>
                    <hr>
                    {{-- Итоговая сумма --}}
                    <p class="d-flex justify-content-between fw-bold fs-5">
                        <span>Сумма:</span>
                        <span class="text-danger">
                            {{ number_format($total, 2, '.', ' ') }} ₽
                        </span>
                    </p>
                    {{-- Кнопка оформить заказ --}}
                    <a href="{{ route('checkout') }}" class="btn btn-dark w-100 btn-lg">
                        <i class="bi bi-bag-check"></i> Оформить заказ
                    </a>
                    {{-- Кнопка продолжить покупки --}}
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Продолжить покупки
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection