<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tygo\RfqController;

Route::middleware('admin.user')->prefix('tygo/cotizaciones')->name('tygo.rfqs.')->group(function () {
    Route::get('/',[RfqController::class,'index'])->name('index');
    Route::get('/crear',[RfqController::class,'create'])->name('create');
    Route::post('/',[RfqController::class,'store'])->name('store');
    Route::get('/lote/{group}',[RfqController::class,'group'])->whereNumber('group')->name('group');
    Route::get('/{rfq}',[RfqController::class,'show'])->whereNumber('rfq')->name('show');
    Route::get('/{rfq}/pdf',[RfqController::class,'pdf'])->whereNumber('rfq')->name('pdf');
    Route::post('/{rfq}/estado',[RfqController::class,'transition'])->whereNumber('rfq')->name('transition');
});
