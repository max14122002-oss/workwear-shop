{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<div class="row">
    {{-- Левая колонка — картинка товара --}}
    <div class="col-md-5">
        @if($product->image)
            <img src="{{ Storage::url($product->image) }}"
                 class="img-fluid rounded shadow" alt="{{ $product->name }}">
        @else
            <div class="bg-secondary d-flex align-items-center justify-content-center rounded"
                 style="height: 400px;">
                <i class="bi bi-image text-white" style="font-size: 5rem;"></i>
            </div>
        @endif
    </div>

    {{-- Правая колонка — информация о товаре --}}
    <div class="col-md-7">
        {{-- Категория товара --}}
        <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>

        {{-- Название товара --}}
        <h1 class="h2 fw-bold">{{ $product->name }}</h1>

        {{-- Цена товара --}}
        <p class="text-danger fw-bold fs-3">
            {{ number_format($product->price, 2, '.', ' ') }} ₽
        </p>

        {{-- Наличие на складе --}}
        @if($product->stock > 0)
            <p class="text-success">
                <i class="bi bi-check-circle-fill"></i>
                В наличии: {{ $product->stock }} шт.
            </p>
        @else
            <p class="text-danger">
                <i class="bi bi-x-circle-fill"></i> Нет в наличии
            </p>
        @endif

        {{-- Описание товара --}}
        @if($product->description)
            <div class="mb-4">
                <h5>Описание:</h5>
                <p class="text-muted">{{ $product->description }}</p>
            </div>
        @endif

        {{-- Форма добавления в корзину --}}
        @auth
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf

                    {{-- Выбор размера если есть --}}
                    @if($product->sizes)
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-rulers"></i> Выберите размер *
                            </label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(',', $product->sizes) as $size)
                                    <div>
                                        {{-- Каждый размер — радиокнопка --}}
                                        <input type="radio" name="size"
                                               id="size_{{ trim($size) }}"
                                               value="{{ trim($size) }}"
                                               class="btn-check" required>
                                        <label class="btn btn-outline-dark btn-sm"
                                               for="size_{{ trim($size) }}">
                                            {{ trim($size) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            {{-- Показываем ошибку если размер не выбран --}}
                            @error('size')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <button type="submit" class="btn btn-dark btn-lg">
                        <i class="bi bi-cart-plus"></i> Добавить в корзину
                    </button>
                </form>
            @else
                <button class="btn btn-secondary btn-lg" disabled>
                    Нет в наличии
                </button>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-dark btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Войдите чтобы купить
            </a>
        @endauth

        {{-- Кнопка назад --}}
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg ms-2">
            <i class="bi bi-arrow-left"></i> В каталог
        </a>
    </div>
</div>
@endsection