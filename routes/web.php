<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductPageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;


// Authentication Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'pageLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'webLogin'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'pageRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'webRegister'])
        ->name('register.submit');
});


// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::middleware('role:admin,staff')->group(function () {

        Route::get('/', [DashboardController::class, 'index']);

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Products: View and Create
        Route::get('/products', [ProductPageController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [ProductPageController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductPageController::class, 'store'])
            ->name('products.store');

        // Categories: View and Create
        Route::get('/categories', [CategoryController::class, 'pageIndex'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'pageStore'])
            ->name('categories.store');

        // Suppliers: View and Create
        Route::get('/suppliers', [SupplierController::class, 'pageIndex'])
            ->name('suppliers.index');

        Route::post('/suppliers', [SupplierController::class, 'pageStore'])
            ->name('suppliers.store');

        // Customers: View and Create
        Route::get('/customers', [CustomerController::class, 'pageIndex'])
            ->name('customers.index');

        Route::post('/customers', [CustomerController::class, 'pageStore'])
            ->name('customers.store');

        // Purchases: View and Create
        Route::get('/purchases', [PurchaseController::class, 'pageIndex'])
            ->name('purchases.index');

        Route::post('/purchases', [PurchaseController::class, 'pageStore'])
            ->name('purchases.store');

        // Sales: View and Create
        Route::get('/sales', [SaleController::class, 'pageIndex'])
            ->name('sales.index');

        Route::post('/sales', [SaleController::class, 'pageStore'])
            ->name('sales.store');

        // Reports
        Route::get('/reports', [ReportController::class, 'pageIndex'])
            ->name('reports.index');

        // Logout
        Route::post('/logout', [AuthController::class, 'webLogout'])
            ->name('logout');
    });


    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {

        // Products
        Route::get('/products/{product}/edit', [ProductPageController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductPageController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductPageController::class, 'destroy'])
            ->name('products.destroy');

        // Categories
        Route::put('/categories/{category}', [CategoryController::class, 'pageUpdate'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'pageDestroy'])
            ->name('categories.destroy');

        // Suppliers
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'pageUpdate'])
            ->name('suppliers.update');

        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'pageDestroy'])
            ->name('suppliers.destroy');

        // Customers
        Route::put('/customers/{customer}', [CustomerController::class, 'pageUpdate'])
            ->name('customers.update');

        Route::delete('/customers/{customer}', [CustomerController::class, 'pageDestroy'])
            ->name('customers.destroy');

        // Purchases
        Route::delete('/purchases/{purchase}', [PurchaseController::class, 'pageDestroy'])
            ->name('purchases.destroy');

        // Sales
        Route::delete('/sales/{sale}', [SaleController::class, 'pageDestroy'])
            ->name('sales.destroy');
    });

});
