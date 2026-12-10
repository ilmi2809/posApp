<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UomController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS / Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/create', [OrderController::class, 'create'])->middleware('can:order.create')->name('create');
        Route::post('/', [OrderController::class, 'store'])->middleware('can:order.create')->name('store');
        Route::get('/', [OrderController::class, 'index'])->middleware('can:order.view')->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->middleware('can:order.view')->name('show');
        Route::get('/{order}/receipt', [OrderController::class, 'receipt'])->middleware('can:order.view')->name('receipt');
    });

    // Stock Management
    Route::prefix('stocks')->name('stocks.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->middleware('can:stock.view')->name('index');
        Route::get('/{item}/add', [StockController::class, 'createStockIn'])->middleware('can:stock.add')->name('add');
        Route::post('/{item}/add', [StockController::class, 'storeStockIn'])->middleware('can:stock.add')->name('store');
    });

    Route::get('/stock-movements', [StockController::class, 'movements'])
        ->middleware('can:stock.history')
        ->name('stocks.movements');

    // Master Items
    Route::resource('items', ItemController::class)->except(['create', 'show', 'edit'])->middleware('can:item.view')
        ->middlewareFor('store', 'can:item.create')->middlewareFor('update', 'can:item.update')->middlewareFor('destroy', 'can:item.delete');

    // Master UoM
    Route::resource('uoms', UomController::class)->except(['create', 'show', 'edit'])->middleware('can:uom.view')
        ->middlewareFor('store', 'can:uom.create')->middlewareFor('update', 'can:uom.update')->middlewareFor('destroy', 'can:uom.delete');

    // Master Prices
    Route::get('/prices', [PriceController::class, 'index'])->middleware('can:price.view')->name('prices.index');
    Route::put('/prices/{item}', [PriceController::class, 'update'])->middleware('can:price.update')->name('prices.update');

    // Master Payment Methods
    Route::resource('payment-methods', PaymentMethodController::class)->except(['create', 'show', 'edit'])->middleware('can:payment_method.view')
        ->middlewareFor('store', 'can:payment_method.create')->middlewareFor('update', 'can:payment_method.update')->middlewareFor('destroy', 'can:payment_method.delete');

    // Master Users & Roles (Superadmin)
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit'])->middleware('can:user.view')
        ->middlewareFor('store', 'can:user.create')->middlewareFor('update', 'can:user.update')->middlewareFor('destroy', 'can:user.delete');
    Route::resource('roles', RoleController::class)->except(['show'])->middleware('can:role.view')
        ->middlewareFor(['create', 'store'], 'can:role.create')->middlewareFor(['edit', 'update'], 'can:role.update')->middlewareFor('destroy', 'can:role.delete');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->middleware('can:report.sales')->name('sales');
        Route::get('/stock', [ReportController::class, 'stock'])->middleware('can:report.stock')->name('stock');
    });
});
