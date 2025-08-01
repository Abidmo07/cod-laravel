<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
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
});
//categories
Route::get('/categories', [CategoryController::class,'index'])->name('category.index');
Route::get('categories/{category}', [CategoryController::class,'show'])->name('category.show');
//products
Route::get('/products', [ProductController::class,'index'])->name('products.index');
Route::get('/products/{category}', [ProductController::class,'show'])->name('products.show');



