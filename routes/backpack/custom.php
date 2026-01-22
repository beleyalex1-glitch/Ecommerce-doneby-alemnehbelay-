<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OrderController;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\Base.
// Routes you generate using Backpack\Generators will be placed here.
Route::group([
    'prefix'     => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace'  => 'App\Http\Controllers\Admin',
], function () { // custom admin routes

    // Category CRUD (already exists)
    Route::crud('category', 'CategoryCrudController');

    // Orders routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');          // /admin/orders
        Route::get('/pending', [OrderController::class, 'pendingOrders'])->name('pending'); // /admin/orders/pending
        Route::get('/{id}', [OrderController::class, 'show'])->name('show');       // /admin/orders/{id}
        Route::put('/{id}/status', [OrderController::class, 'updateStatus'])->name('update-status'); // /admin/orders/{id}/status
    });

}); // end of custom admin routes
