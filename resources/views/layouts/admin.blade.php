<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель — СпецОдежда</title>
    <!-- Подключаем Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Подключаем иконки Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Стили для боковой панели */
        .sidebar {
            min-height: 100vh;        /* На всю высоту экрана */
            background-color: #212529; /* Тёмный фон */
        }
        .sidebar .nav-link {
            color: #adb5bd;           /* Серый цвет ссылок */
        }
        .sidebar .nav-link:hover {
            color: #ffffff;           /* Белый при наведении */
            background-color: #343a40; /* Тёмный фон при наведении */
            border-radius: 5px;
        }
        .sidebar .nav-link.active {
            color: #ffffff;           /* Белый для активной ссылки */
            background-color: #343a40;
            border-radius: 5px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            {{-- Боковая панель --}}
            <div class="col-md-2 px-0 sidebar">
                <div class="p-3">
                    {{-- Логотип админки --}}
                    <a href="{{ route('admin.dashboard') }}"
                       class="text-white text-decoration-none d-block mb-4">
                        <h5><i class="bi bi-gear-fill"></i> Админ-панель</h5>
                    </a>

                    {{-- Меню админки --}}
                    <ul class="nav flex-column">
                        {{-- Дашборд --}}
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.dashboard') }}"
                               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="bi bi-speedometer2"></i> Дашборд
                            </a>
                        </li>
                        {{-- Товары --}}
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.products.index') }}"
                               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                                <i class="bi bi-box-seam"></i> Товары
                            </a>
                        </li>
                        {{-- Категории --}}
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.categories.index') }}"
                               class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                <i class="bi bi-tags"></i> Категории
                            </a>
                        </li>
                        {{-- Новости --}}
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.news.index') }}"
                               class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                                <i class="bi bi-newspaper"></i> Новости
                            </a>
                        </li>
                        {{-- Заказы --}}
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.orders.index') }}"
                               class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                                <i class="bi bi-bag"></i> Заказы
                            </a>
                        </li>
                        <hr class="text-secondary">
                        {{-- Ссылка на сайт --}}
                        <li class="nav-item mb-1">
                            <a href="{{ route('home') }}" class="nav-link">
                                <i class="bi bi-shop"></i> На сайт
                            </a>
                        </li>
                        {{-- Выход --}}
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                                    <i class="bi bi-box-arrow-right"></i> Выйти
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Основной контент --}}
            <div class="col-md-10 p-4">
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
            </div>
        </div>
    </div>

    <!-- Подключаем Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>