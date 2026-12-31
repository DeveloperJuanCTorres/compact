<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tygo\BusinessApiController;
use App\Http\Middleware\TygoApiAccess;

// routes/api.php already receives /api and the api middleware group.
Route::prefix('tygo/v1')->name('tygo.api.')->group(function () {
    foreach ([
        'estado'=>['status','status.read'],
        'ventas/resumen'=>['sales','ventas.read'],
        'ventas/productos'=>['topProducts','ventas.read'],
        'compras/resumen'=>['purchases','compras.read'],
        'inventario'=>['inventory','stock.read'],
        'proveedores'=>['suppliers','proveedores.read'],
        'cotizaciones/resumen'=>['quotations','cotizaciones.read'],
        'pedidos'=>['orders','pedidos.read'],
        'pedidos/ultimo'=>['latestOrder','pedidos.read'],
        'pedidos/alertas'=>['alerts','pedidos.alertas'],
        'pedidos/{id}'=>['orderById','pedidos.read'],
    ] as $path=>$meta) {
        Route::get($path,[BusinessApiController::class,$meta[0]])
            ->middleware(TygoApiAccess::class.':'.$meta[1])->name($meta[0]);
    }
    Route::post('pedidos/alertas/{id}/confirmar',[BusinessApiController::class,'ack'])
        ->middleware(TygoApiAccess::class.':pedidos.alertas')->name('ack');
});
