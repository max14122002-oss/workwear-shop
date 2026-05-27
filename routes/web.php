<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\PageController;


// Главная страница — показывает каталог товаров
Route::get('/', [ProductController::class, 'index'])->name('home');

// Новости и акции
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

// Страницы О нас и Контакты
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [PageController::class, 'send'])->name('contacts.send');

// Карта сайта
Route::get('/sitemap', [PageController::class, 'sitemap'])->name('sitemap');

// Страница одного товара
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Маршруты только для авторизованных пользователей
Route::middleware('auth')->group(function () {

    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');                    // Просмотр корзины
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');             // Добавить товар
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');     // Изменить количество
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');    // Удалить из корзины

    // Заказы
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');               // Список заказов пользователя
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');         // Страница заказа
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');              // Страница оформления заказа
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');          // Создать заказ

    // Личный кабинет
    Route::get('/profile', function () {
        return view('profile.index'); // Страница профиля
    })->name('profile.index');
});

// Маршруты админ-панели — только для администраторов
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Главная страница админки
    Route::get('/', function () {
        return view('admin.dashboard'); // Дашборд админа
    })->name('dashboard');

    // CRUD товаров в админке (index, create, store, edit, update, destroy)
    Route::resource('products', AdminProductController::class);

    // CRUD заказов в админке
    Route::resource('orders', AdminOrderController::class);

    // CRUD категорий в админке
    Route::resource('categories', AdminCategoryController::class);
    
    // CRUD новостей в админке
    Route::resource('news', AdminNewsController::class);
});

// Маршруты авторизации от Breeze (login, register, logout и т.д.)
require __DIR__.'/auth.php';