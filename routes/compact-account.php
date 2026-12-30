<?php

use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

// Incluir desde routes/web.php, fuera del grupo admin.
Route::middleware('auth')->prefix('mi-cuenta')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');

    Route::get('/perfil', [AccountController::class, 'profile'])->name('profile.edit');
    Route::patch('/perfil', [AccountController::class, 'updateProfile'])->middleware('throttle:10,1')->name('profile.update');

    Route::get('/seguridad', [AccountController::class, 'security'])->name('security');
    Route::put('/seguridad', [AccountController::class, 'updatePassword'])->middleware('throttle:10,1')->name('password.update');

    Route::get('/pedidos', [AccountController::class, 'orders'])->name('orders.index');
    Route::get('/pedidos/{order}', [AccountController::class, 'showOrder'])->where('order', '[0-9]+')->name('orders.show');

    Route::get('/direcciones', [AccountController::class, 'addresses'])->name('addresses.index');
    Route::post('/direcciones', [AccountController::class, 'storeAddress'])->middleware('throttle:20,1')->name('addresses.store');
    Route::get('/direcciones/{address}/editar', [AccountController::class, 'editAddress'])->where('address', '[0-9]+')->name('addresses.edit');
    Route::patch('/direcciones/{address}', [AccountController::class, 'updateAddress'])->where('address', '[0-9]+')->middleware('throttle:20,1')->name('addresses.update');
    Route::delete('/direcciones/{address}', [AccountController::class, 'deleteAddress'])->where('address', '[0-9]+')->middleware('throttle:20,1')->name('addresses.destroy');
});
