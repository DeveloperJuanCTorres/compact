<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tygo\StockAlertController;

Route::middleware('admin.user')->get('tygo/alertas-stock',[StockAlertController::class,'index'])->name('tygo.stock.alerts.index');
