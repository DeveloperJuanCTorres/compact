<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tygo\RfqResponseController;
Route::middleware('admin.user')->prefix('tygo/respuestas-cotizacion')->name('tygo.responses.')->group(function(){
    Route::get('/',[RfqResponseController::class,'index'])->name('index');
    Route::get('/comparar',[RfqResponseController::class,'compare'])->name('compare');
    Route::get('/aprobaciones',[RfqResponseController::class,'awards'])->name('awards');
    Route::get('/solicitud/{rfq}',[RfqResponseController::class,'create'])->whereNumber('rfq')->name('create');
    Route::post('/solicitud/{rfq}',[RfqResponseController::class,'store'])->whereNumber('rfq')->name('store');
    Route::get('/respuesta/{response}',[RfqResponseController::class,'show'])->whereNumber('response')->name('show');
    Route::get('/aprobar/{line}',[RfqResponseController::class,'review'])->whereNumber('line')->name('review');
    Route::post('/aprobar/{line}',[RfqResponseController::class,'approve'])->whereNumber('line')->name('approve');
    Route::post('/aprobaciones/{award}/cerrar',[RfqResponseController::class,'close'])->whereNumber('award')->name('close');
});
