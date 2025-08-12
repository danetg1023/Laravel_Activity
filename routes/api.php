<?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
//customers

    Route::get('/customers',[CustomerController::class,'index'])->name('customers.index');
    Route::post('/customers',[CustomerController::class,'store'])->name('customers.store');
    Route::get('/customers/{customerid}',[CustomerController::class,'show'])->name('customers.show');
    Route::patch('/customers/{customerid}',[CustomerController::class,'update'])->name('customers.update');
    Route::delete('/customers/{customerid}',[CustomerController::class,'destroy'])->name('customers.destroy');

//Products

    Route::get('/products',[ProductController::class,'index'])->name('products.index');
    Route::get('/products/{productid}',[ProductController::class,'show'])->name('products.show');
    Route::post('/products',[ProductController::class,'store'])->name('products.store');
    Route::patch('/products/{productid}',[ProductController::class,'update'])->name('products.update');
    Route::delete('/products/{productid}',[ProductController::class,'destroy'])->name('products.destroy');

