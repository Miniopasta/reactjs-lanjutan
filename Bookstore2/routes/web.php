<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Middleware\RedirectIfAuthenticatedWithRole;

/*
|--------------------------------------------------------------------------
| 🌐 Web Routes — Bookstore (Admin & User)
|--------------------------------------------------------------------------
| Semua route login, register, halaman publik, user area, dan admin dashboard.
|--------------------------------------------------------------------------
*/

/* =========================================================================
| 🏠 ROOT REDIRECT
* =========================================================================*/
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.home');
    }
    return redirect()->route('user.login');
});

/* =========================================================================
| 👤 USER AUTH ROUTES (Prefix "user")
* =========================================================================*/
Route::prefix('user')
    ->controller(UserAuthController::class)
    ->middleware(RedirectIfAuthenticatedWithRole::class)
    ->group(function () {
        // 🔑 Login
        Route::get('/login', 'showLoginForm')->name('user.login');
        Route::post('/login', 'login')->name('user.login.submit');

        // 📝 Register
        Route::get('/register', 'showRegisterForm')->name('user.register');
        Route::post('/register', 'register')->name('user.register.submit');
    });

// 🚪 Logout User
Route::post('/user/logout', [UserAuthController::class, 'logout'])->name('user.logout');

// 🔁 Kompatibilitas lama
Route::redirect('/login', '/user/login');
Route::redirect('/register', '/user/register');

/* =========================================================================
| 🔐 ADMIN AUTH ROUTES
* =========================================================================*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::controller(AdminLoginController::class)->group(function () {
        // 🧭 Login Admin
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login')->name('login.submit');

        // 🧾 Register Admin (aktif hanya jika belum ada admin)
        Route::get('/register', 'showRegisterForm')->name('register');
        Route::post('/register', 'register')->name('register.submit');

        // 🚪 Logout Admin
        Route::post('/logout', 'logout')->name('logout');
    });

    // 🧠 Area Dashboard Admin
    Route::middleware(['auth', 'role:admin'])->group(function () {
        // 🏠 Dashboard
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

        // 📚 Genre Management
        Route::controller(GenreController::class)->group(function () {
            Route::get('/genres', 'index')->name('genres.index');
            Route::post('/genres', 'store')->name('genres.store');
            Route::delete('/genres/{id}', 'destroy')->name('genres.destroy');
            Route::post('/genres/{id}/restore', 'restore')->name('genres.restore');
        });

        // ✍️ Author Management
        Route::controller(AuthorController::class)->group(function () {
            Route::get('/authors', 'index')->name('authors.index');
            Route::get('/authors/create', 'create')->name('authors.create');
            Route::post('/authors', 'store')->name('authors.store');
            Route::get('/authors/{id}/edit', 'edit')->name('authors.edit');
            Route::put('/authors/{id}', 'update')->name('authors.update');
            Route::delete('/authors/{id}', 'destroy')->name('authors.destroy');
            Route::post('/authors/{id}/restore', 'restore')->name('authors.restore');
        });

        // 📖 Book Management
        Route::controller(BookController::class)->group(function () {
            Route::get('/books', 'index')->name('books.index');
            Route::get('/books/create', 'create')->name('books.create');
            Route::post('/books', 'store')->name('books.store');
            Route::get('/books/{id}/edit', 'edit')->name('books.edit');
            Route::put('/books/{id}', 'update')->name('books.update');
            Route::delete('/books/{id}', 'destroy')->name('books.destroy');
            Route::post('/books/{id}/restore', 'restore')->name('books.restore');
        });

        // 🧾 Orders Management
        Route::controller(OrderController::class)->group(function () {
            Route::get('/orders', 'index')->name('orders.index');
            Route::get('/orders/create', 'create')->name('orders.create');
            Route::post('/orders', 'store')->name('orders.store');
            Route::get('/orders/{id}', 'show')->name('orders.show');
        });

        // 📥 Contact Messages
        Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    });
});

/* =========================================================================
| 🌍 PUBLIC PAGES (About & Contact)
* =========================================================================*/
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/* =========================================================================
| 🧑‍💻 USER AREA (Protected by Auth & Role)
* =========================================================================*/
Route::middleware(['auth', 'role:user'])->group(function () {
    // 🏠 User Home
    Route::get('/home', fn() => view('user.home'))->name('user.home');

    // 📚 Books
    Route::get('/books', [BookController::class, 'index'])->name('user.books');

    // 🛒 Cart
    Route::get('/cart', [CartController::class, 'index'])->name('user.cart');
    Route::post('/cart/add/{bookId}', [CartController::class, 'add'])->name('user.cart.add');
    Route::put('/cart/update/{bookId}', [CartController::class, 'update'])->name('user.cart.update');
    Route::delete('/cart/remove/{bookId}', [CartController::class, 'remove'])->name('user.cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('user.cart.clear');

    // ✅ Checkout
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('user.cart.checkout');
    Route::get('/checkout/success', fn() => view('user.checkout-success'))->name('user.checkout.success');
});

/* =========================================================================
| 🚨 FALLBACK ROUTE (Jika URL tidak ditemukan)
* =========================================================================*/
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
