<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WilayaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function(Request $request) {
        return $request->user(); 
    })->name('user');
    //categories
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::put('category/{category}', [CategoryController::class,'update'])->name('category.update');
    Route::delete('category/{category}', [CategoryController::class,'destroy'])->name('category.delete');
    //products
      Route::post('/product', [ProductController::class, 'store'])->name('product.store');
      Route::put('/product/{product}', [ProductController::class,'update'])->name('product.update');
      Route::delete('/product/{product}', [ProductController::class,'destroy'])->name('product.destroy');
      //orders
         
      Route::put('/order/{order}', [OrderController::class,'update'])->name('order.update');
      Route::delete('/order/{order}', [OrderController::class,'destroy'])->name('order.destroy');
});
//categories
Route::get('/categories', [CategoryController::class,'index'])->name('category.index');
Route::get('/categories/{category}', [CategoryController::class,'show'])->name('category.show');
//products
Route::get('/products', [ProductController::class,'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class,'show'])->name('products.show');
//orders
Route::get('/orders', [OrderController::class,'index'])->name('orders.index');
Route::get('/orders/{order}', [OrderController::class,'show'])->name('orders.show');
//wilayas
Route::get('/wilayas', [WilayaController::class,'index'])->name('wilaya.index');
 Route::post('/order', [OrderController::class, 'store'])->name('order.store');
