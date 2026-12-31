<?php
use App\Http\Controllers\Tygo\ImportController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin.user')->prefix('tygo/importaciones')->name('tygo.imports.')->group(function () {
    Route::get('/',[ImportController::class,'index'])->name('index');
    Route::post('/validar',[ImportController::class,'preview'])->middleware('throttle:12,1')->name('preview');
    Route::post('/confirmar',[ImportController::class,'confirm'])->middleware('throttle:6,1')->name('confirm');
});
