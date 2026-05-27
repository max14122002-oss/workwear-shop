<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Интернет-магазин спецодежды</title>
    <!-- Подключаем Bootstrap 5 для стилей -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Подключаем иконки Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Навигационная панель -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <!-- Логотип / название магазина -->
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-shield-check"></i> СпецОдежда
            </a>

            <!-- Кнопка для мобильного меню -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Левая часть меню -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Каталог</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('news.index') }}">Новости и акции</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link" href="{{ route('about') }}">О нас</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link" href="{{ route('contacts') }}">Контакты</a>
                     </li>
                </ul>

                <!-- Правая часть меню -->
                <ul class="navbar-nav">
                    @auth
                        {{-- Показываем если пользователь авторизован --}}
                        <!-- Корзина с количеством товаров -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart"></i> Корзина
                            </a>
                        </li>
                        <!-- Мои заказы -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">Мои заказы</a>
                        </li>
                        <!-- Если администратор — показываем ссылку на админку -->
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link text-warning" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-gear"></i> Админка
                                </a>
                            </li>
                        @endif
                        <!-- Выпадающее меню пользователя -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Выйти</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        {{-- Показываем если пользователь не авторизован --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Войти</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Основной контент страницы -->
    <main class="container my-4">
        {{-- Сообщения об успехе --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Сообщения об ошибке --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Сюда вставляется контент каждой страницы --}}
        @yield('content')
    </main>

    <!-- Подвал сайта -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} СпецОдежда. Все права защищены.</p>
            <p class="mb-0 mt-2">
              <a href="{{ route('sitemap') }}" class="text-white text-decoration-none small">
                    Карта сайта
                </a>
              </p>
        </div>
    </footer>

    <!-- Подключаем Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>