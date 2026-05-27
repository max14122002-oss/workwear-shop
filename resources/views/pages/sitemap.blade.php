{{-- Используем главный layout --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-4"><i class="bi bi-diagram-3"></i> Карта сайта</h2>

<div class="row g-4">
    {{-- Каталог --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-shop"></i> Каталог</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <a href="{{ route('home') }}" class="text-decoration-none">
                            <i class="bi bi-chevron-right"></i> Все товары
                        </a>
                    </li>
                    {{-- Выводим все категории --}}
                    @foreach(\App\Models\Category::roots()->with('children')->get() as $root)
                        <li class="mb-1 mt-2">
                            <a href="{{ route('home', ['category' => $root->id]) }}"
                               class="text-decoration-none fw-bold">
                                <i class="bi bi-folder"></i> {{ $root->name }}
                            </a>
                        </li>
                        @foreach($root->children as $child)
                            <li class="ms-3 mb-1">
                                <a href="{{ route('home', ['category' => $child->id]) }}"
                                   class="text-decoration-none text-secondary">
                                    <i class="bi bi-chevron-right small"></i> {{ $child->name }}
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Новости и акции --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-newspaper"></i> Новости и акции</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <a href="{{ route('news.index', ['type' => 'news']) }}"
                           class="text-decoration-none">
                            <i class="bi bi-chevron-right"></i> Новости
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('news.index', ['type' => 'promo']) }}"
                           class="text-decoration-none">
                            <i class="bi bi-chevron-right"></i> Акции
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- О компании --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-building"></i> О компании</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <a href="{{ route('about') }}" class="text-decoration-none">
                            <i class="bi bi-chevron-right"></i> О нас
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('contacts') }}" class="text-decoration-none">
                            <i class="bi bi-chevron-right"></i> Контакты
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('sitemap') }}" class="text-decoration-none">
                            <i class="bi bi-chevron-right"></i> Карта сайта
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Личный кабинет --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-person"></i> Личный кабинет</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    @auth
                        <li class="mb-2">
                            <a href="{{ route('profile.index') }}" class="text-decoration-none">
                                <i class="bi bi-chevron-right"></i> Профиль
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('cart.index') }}" class="text-decoration-none">
                                <i class="bi bi-chevron-right"></i> Корзина
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('orders.index') }}" class="text-decoration-none">
                                <i class="bi bi-chevron-right"></i> Мои заказы
                            </a>
                        </li>
                    @else
                        <li class="mb-2">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                <i class="bi bi-chevron-right"></i> Войти
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('register') }}" class="text-decoration-none">
                                <i class="bi bi-chevron-right"></i> Регистрация
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection