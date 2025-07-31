<?php
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function(Request $request) {
        return $request->user(); 
    })->name('user');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::put('category/{category}', [CategoryController::class,'update'])->name('category.update');
    Route::delete('category/{category}', [CategoryController::class,'destroy'])->name('category.delete');
});
Route::get('/categories', [CategoryController::class,'index'])->name('category.index');
Route::get('categories/{category}', [CategoryController::class,'show'])->name('category.show');


