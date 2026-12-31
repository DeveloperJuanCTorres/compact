<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tygo\SupplierController;

Route::middleware('admin.user')->prefix('tygo/proveedores')->name('tygo.suppliers.')->group(function () {
    Route::get('/',[SupplierController::class,'index'])->name('index');
    Route::get('/crear',[SupplierController::class,'create'])->name('create');
    Route::post('/',[SupplierController::class,'store'])->name('store');
    Route::get('/{supplier}',[SupplierController::class,'show'])->whereNumber('supplier')->name('show');
    Route::put('/{supplier}',[SupplierController::class,'update'])->whereNumber('supplier')->name('update');
    Route::post('/{supplier}/productos',[SupplierController::class,'attach'])->whereNumber('supplier')->name('products.store');
    Route::put('/{supplier}/productos/{link}',[SupplierController::class,'updateProduct'])->whereNumber('supplier')->whereNumber('link')->name('products.update');
});
