<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;

use App\Http\Middleware\AdminMiddleware;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');


/*
|--------------------------------------------------------------------------
| Authenticated + Verified User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | User Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class,'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::prefix('profile')->group(function () {

        Route::get('/', [ProfileController::class,'edit'])
            ->name('profile.edit');

        Route::patch('/', [ProfileController::class,'update'])
            ->name('profile.update');

        Route::delete('/', [ProfileController::class,'destroy'])
            ->name('profile.destroy');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

        Route::post('/toggle-2fa', [ProfileController::class, 'toggleTwoFactor'])
            ->name('profile.toggle-2fa');

    });


    /*
    |--------------------------------------------------------------------------
    | Cart
    |--------------------------------------------------------------------------
    */

    Route::prefix('cart')->name('cart.')->group(function () {

        Route::get('/', [CartController::class,'index'])
            ->name('index');

        Route::post('/add/{book}', [CartController::class,'add'])
            ->name('add');

        Route::post('/update', [CartController::class,'update'])
            ->name('update');

        Route::delete('/remove/{item}', [CartController::class,'remove'])
            ->name('remove');

        Route::post('/checkout', [CartController::class,'checkout'])
            ->name('checkout');

    });


    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */

    Route::prefix('orders')->name('orders.')->group(function () {

        Route::get('/', [OrderController::class,'index'])
            ->name('index');

        Route::post('/', [OrderController::class,'store'])
            ->name('store');

        Route::get('/{order}', [OrderController::class,'show'])
            ->name('show');

        Route::delete('/{order}', [OrderController::class,'destroy'])
            ->name('destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | Reviews
    |--------------------------------------------------------------------------
    */

    Route::post('/books/{book}/reviews',
        [ReviewController::class,'store']
    )->name('reviews.store');

    Route::delete('/reviews/{review}',
        [ReviewController::class,'destroy']
    )->name('reviews.destroy');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard',
            [AdminDashboardController::class,'index']
        )->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Book Management
        |--------------------------------------------------------------------------
        */

        Route::resource('books', BookController::class)
            ->except(['index','show']);


        /*
        |--------------------------------------------------------------------------
        | Category Management
        |--------------------------------------------------------------------------
        */

        Route::resource('categories', CategoryController::class)
            ->except(['index','show']);


        /*
        |--------------------------------------------------------------------------
        | Order Management
        |--------------------------------------------------------------------------
        */

        Route::get('/orders',
            [OrderController::class,'adminIndex']
        )->name('orders.index');

        Route::patch('/orders/{order}',
            [OrderController::class,'update']
        )->name('orders.update');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';