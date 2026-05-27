{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-4"><i class="bi bi-bag-check"></i> Оформление заказа</h2>

<div class="row">
    {{-- Левая колонка — форма оформления заказа --}}
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Данные доставки</h5>
            </div>
            <div class="card-body">
                {{-- Форма отправляется методом POST --}}
                <form method="POST" action="{{ route('checkout.store') }}">
                    @csrf {{-- Защита от CSRF атак --}}

                    {{-- Поле ФИО --}}
                     <div class="mb-3">
                       <label class="form-label fw-bold">ФИО *</label>
                       <input type="text" name="full_name" class="form-control
                            @error('full_name') is-invalid @enderror"
                            placeholder="Иванов Иван Иванович"
                            value="{{ old('full_name', auth()->user()->name) }}">
                          @error('full_name')
                             <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                         </div>

                    {{-- Поле адреса доставки --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Адрес доставки *</label>
                        <input type="text" name="address" class="form-control
                               @error('address') is-invalid @enderror"
                               placeholder="Город, улица, дом, квартира"
                               value="{{ old('address') }}"> {{-- old() сохраняет введённое значение при ошибке --}}
                        {{-- Показываем ошибку валидации --}}
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Поле телефона --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Телефон *</label>
                        <input type="text" name="phone" class="form-control
                               @error('phone') is-invalid @enderror"
                               placeholder="+7 (999) 999-99-99"
                               value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Поле комментария --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Комментарий к заказу</label>
                        <textarea name="comment" class="form-control" rows="3"
                                  placeholder="Дополнительные пожелания...">{{ old('comment') }}</textarea>
                    </div>

                    {{-- Кнопка оформить заказ --}}
                    <button type="submit" class="btn btn-dark btn-lg w-100">
                        <i class="bi bi-check-circle"></i> Подтвердить заказ
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Правая колонка — список товаров и итого --}}
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Ваш заказ</h5>
            </div>
            <div class="card-body">
                {{-- Список товаров из корзины --}}
                @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            {{-- Название товара --}}
                            <span>{{ $item->product->name }}</span>
                            {{-- Количество --}}
                            <small class="text-muted d-block">{{ $item->quantity }} шт.</small>
                        </div>
                        {{-- Сумма за позицию --}}
                        <span class="fw-bold">
                            {{ number_format($item->product->price * $item->quantity, 2, '.', ' ') }} ₽
                        </span>
                    </div>
                    <hr class="my-2">
                @endforeach

                {{-- Итоговая сумма --}}
                <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                    <span>Итого:</span>
                    <span class="text-danger">
                        {{ number_format($total, 2, '.', ' ') }} ₽
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection