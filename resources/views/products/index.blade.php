{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<div class="row">
    {{-- Левая колонка — фильтры --}}
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-funnel"></i> Фильтры</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('home') }}">

                    {{-- Многоуровневый фильтр по категории --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Категория</label>

                        {{-- Перебираем корневые категории --}}
                        @foreach($rootCategories as $root)
                            {{-- Корневая категория --}}
                            <div class="mb-1">
                                <a href="{{ route('home', ['category' => $root->id]) }}"
                                   class="text-decoration-none fw-bold
                                   {{ request('category') == $root->id ? 'text-dark' : 'text-secondary' }}">
                                    <i class="bi bi-folder"></i> {{ $root->name }}
                                </a>
                            </div>

                            {{-- Подкатегории --}}
                            @foreach($root->children as $child)
                                <div class="ms-3 mb-1">
                                    <a href="{{ route('home', ['category' => $child->id]) }}"
                                       class="text-decoration-none
                                       {{ request('category') == $child->id ? 'text-dark fw-bold' : 'text-secondary' }}">
                                        <i class="bi bi-chevron-right small"></i> {{ $child->name }}
                                    </a>
                                </div>
                            @endforeach
                        @endforeach

                        {{-- Показать все --}}
                        <div class="mt-2">
                            <a href="{{ route('home') }}"
                               class="text-decoration-none {{ !request('category') ? 'text-dark fw-bold' : 'text-secondary' }}">
                                <i class="bi bi-grid"></i> Все товары
                            </a>
                        </div>
                    </div>

                    <hr>

                    {{-- Фильтр по минимальной цене --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Цена от</label>
                        <input type="number" name="price_min" class="form-control"
                               placeholder="0" value="{{ request('price_min') }}">
                    </div>

                    {{-- Фильтр по максимальной цене --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Цена до</label>
                        <input type="number" name="price_max" class="form-control"
                               placeholder="99999" value="{{ request('price_max') }}">
                    </div>

                    {{-- Сохраняем выбранную категорию при фильтрации по цене --}}
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <button type="submit" class="btn btn-dark w-100 mb-2">
                        Применить
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">
                        Сбросить
                    </a>
                </form>
            </div>
        </div>
    </div>

    {{-- Правая колонка — список товаров --}}
    <div class="col-md-9">
        {{-- Поиск --}}
        <form method="GET" action="{{ route('home') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Поиск товаров..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-search"></i> Найти
                </button>
            </div>
        </form>

        {{-- Если товаров нет --}}
        @if($products->isEmpty())
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Товары не найдены.
            </div>
        @else
            {{-- Сетка товаров --}}
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            {{-- Картинка товара --}}
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                     class="card-img-top" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center"
                                     style="height: 200px;">
                                    <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                {{-- Категория товара --}}
                                <span class="badge bg-secondary mb-2">
                                    {{ $product->category->name }}
                                </span>
                                {{-- Название --}}
                                <h5 class="card-title">{{ $product->name }}</h5>
                                {{-- Цена --}}
                                <p class="card-text text-danger fw-bold fs-5">
                                    {{ number_format($product->price, 2, '.', ' ') }} ₽
                                </p>
                                {{-- Размеры --}}
                                @if($product->sizes)
                                    <p class="card-text small text-muted">
                                        <i class="bi bi-rulers"></i>
                                        Размеры: {{ $product->sizes }}
                                    </p>
                                @endif
                                {{-- Наличие --}}
                                @if($product->stock > 0)
                                    <span class="text-success small">
                                        <i class="bi bi-check-circle"></i> В наличии
                                    </span>
                                @else
                                    <span class="text-danger small">
                                        <i class="bi bi-x-circle"></i> Нет в наличии
                                    </span>
                                @endif
                            </div>

                            <div class="card-footer d-flex gap-2">
                                <a href="{{ route('products.show', $product) }}"
                                   class="btn btn-outline-dark btn-sm flex-fill">
                                    Подробнее
                                </a>
                                @auth
                                    @if($product->stock > 0)
                                        <form method="POST" action="{{ route('cart.add', $product) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-dark btn-sm">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Пагинация --}}
            <div class="mt-4">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection