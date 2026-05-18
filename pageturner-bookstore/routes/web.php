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
use App\Http\Controllers\BookImportController;
use App\Http\Controllers\BookExportController;
use App\Http\Controllers\OrderExportController;
use App\Http\Controllers\UserImportController;
use App\Http\Controllers\UserExportController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\AIRecommendationController;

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
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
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
});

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

    Route::post('/orders/export', [OrderExportController::class, 'customerExport'])
        ->name('orders.customer.export');

    Route::post('/users/personal-data-export', [UserExportController::class, 'personalDataExport'])
        ->name('users.personal.data.export');

    /*
    |--------------------------------------------------------------------------
    | Lab 8 — AI (session auth + CSRF via web middleware)
    |--------------------------------------------------------------------------
    */

    Route::view('/ai/chat', 'ai.chat')->name('ai.chat');
    Route::view('/ai/recommend', 'ai.recommend')->name('ai.recommend');

    Route::prefix('api/ai')->name('api.ai.')->group(function () {
        Route::post('/conversations', [AiChatController::class, 'start'])->name('conversations.start');
        Route::post('/conversations/{conversation}/messages', [AiChatController::class, 'send'])->name('conversations.send');
        Route::get('/conversations/{conversation}/messages', [AiChatController::class, 'messages'])->name('conversations.messages');
        Route::post('/recommend', [AIRecommendationController::class, 'recommend'])->name('recommend');
    });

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

        Route::post('/books/import', [BookImportController::class, 'import'])
            ->name('books.import');
        Route::get('/books/import/template', [BookImportController::class, 'template'])
            ->name('books.import.template');

        Route::post('/books/export', [BookExportController::class, 'export'])
            ->name('books.export');

        Route::get('/books/export/{logId}/download', [BookExportController::class, 'download'])
            ->name('books.export.download');

        Route::post('/orders/export', [OrderExportController::class, 'adminExport'])
            ->name('orders.export');

        Route::post('/orders/financial-export', [OrderExportController::class, 'financialExport'])
            ->name('orders.financial.export');

        Route::post('/users/import', [UserImportController::class, 'import'])
            ->name('users.import');

        Route::post('/users/export', [UserExportController::class, 'adminExport'])
            ->name('users.export');

        Route::post('/backup/run', [BackupController::class, 'runBackup'])
            ->name('backup.run');

        Route::get('/audits', [AuditController::class, 'index'])
            ->name('audits.index');

        Route::get('/audits/{id}', [AuditController::class, 'show'])
            ->name('audits.show');

        Route::post('/audits/export', [AuditController::class, 'export'])
            ->name('audits.export');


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