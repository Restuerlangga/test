<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    CategoryController,
    CartController,
    BookingController,
    ProductController
};
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductExportController;
use App\Http\Controllers\Admin\ProductImportController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\MidtransCallbackController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

/*
|--------------------------------------------------------------------------
| Midtrans (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::post('/midtrans/callback', [MidtransCallbackController::class, 'handle']);
Route::get('/booking/success', [BookingController::class, 'success'])
    ->name('booking.success');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
            
         Route::get('/products/export', [ProductExportController::class, 'export'])
            ->name('admin.products.export');

        Route::post('/products/import', [ProductImportController::class, 'import'])
            ->name('admin.products.import');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan');

       

        
        
    });

    

/*
|--------------------------------------------------------------------------
| USER (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'userIndex'])
        ->name('dashboard');

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::get('/user/products', [UserProductController::class, 'index'])
        ->name('user.products.index');

    Route::get('/user/products/{product}', [UserProductController::class, 'show'])
        ->name('user.products.show');

    Route::get('/booking/{product}', [BookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking', [BookingController::class, 'store'])
        ->name('booking.store');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/my-bookings', [BookingController::class, 'myBookings'])
        ->name('booking.my');

    Route::post('/booking/{booking}/return', [BookingController::class, 'return'])
    ->name('booking.return');

});

require __DIR__.'/auth.php';