<?php

use Illuminate\Support\Facades\Route;
use App\Exports\ProductsExport;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CulqiController;
use App\Http\Controllers\IzipayController;
use App\Http\Controllers\ProductImportController;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes();

require __DIR__.'/compact-account.php';

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/store', [App\Http\Controllers\HomeController::class, 'store'])->name('store');
Route::get('/ofertas', [App\Http\Controllers\HomeController::class, 'ofertas'])->name('ofertas');
Route::get('/product/{product}', [App\Http\Controllers\HomeController::class, 'detail'])->name('product.detail');
Route::get('/buscar', [App\Http\Controllers\HomeController::class, 'buscar'])->name('buscar');
Route::get('/product/{product}', [App\Http\Controllers\HomeController::class, 'detail'])->name('product.detail');
Route::get('/about', [App\Http\Controllers\HomeController::class, 'about'])->name('about');
Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');
Route::get('/libro-reclamaciones', [App\Http\Controllers\HomeController::class, 'reclamaciones'])->name('libro-reclamaciones');

Route::get('/terminos-y-condiciones', [App\Http\Controllers\HomeController::class, 'terminos'])
    ->name('terminos');
Route::get('/politicas-de-cambio-y-devoluciones', [App\Http\Controllers\HomeController::class, 'politicas'])
    ->name('politicas');

Route::post('add', [App\Http\Controllers\CartController::class, 'add'])->name('add');
Route::get('cart', [App\Http\Controllers\CartController::class, 'cart'])->name('cart');
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('cart/clear', [
    App\Http\Controllers\CartController::class,
    'clear'
])->name('clear');
Route::post('cart/removeitem', [App\Http\Controllers\CartController::class, 'removeItem'])->name('removeitem');
Route::get('/checkout', [App\Http\Controllers\HomeController::class, 'checkout'])->name('checkout');

Route::get('/cart/offcanvas', [
    App\Http\Controllers\CartController::class,
    'offcanvas'
])->name('cart.offcanvas');

Route::post('/izipay', [IzipayController::class, 'izipay'])->name('izipay');
Route::post("result", [IzipayController::class, 'result'])->name("result");
Route::post('/ipn/izipay', [IzipayController::class, 'ipn'])->name('ipn.izipay');

Route::post('/culqi/pagar', [CulqiController::class, 'pagar'])->name('culqi.pagar');

// Route::get('/export/products', function () {
//         return Excel::download(new ProductsExport, 'products.xlsx');
//     });

Route::get('/get-subcategories/{categoryId}', [App\Http\Controllers\HomeController::class, 'getSubcategories'])->name('subcategories.byCategory');

Route::get('/products/{product}/color/{color}/images', [App\Http\Controllers\HomeController::class, 'getColorImages']);
// Route::get('/products/{product}/color/{color}/images', [App\Http\Controllers\HomeController::class, 'colorImages']);


Route::post('/contact/send', [App\Http\Controllers\HomeController::class, 'correoContact'])->name('contact.send');
Route::post('/reclamo',[App\Http\Controllers\HomeController::class,'correoReclamo']);




Route::get('products/import', [ProductImportController::class, 'importView'])->name('products.import.view');
Route::post('products/import', [ProductImportController::class, 'import'])->name('products.import');


Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');


Route::group(['prefix' => 'admin'], function () {

    Route::get('/export/products', function () {

        $user = auth()->user();

        abort_unless(
            $user && $user->hasPermission('browse_products'),
            403
        );

        $filename = 'Compact_Productos_' .
            now('America/Lima')->format('Y-m-d_His') .
            '.xlsx';

        return Excel::download(
            new ProductsExport,
            $filename
        );

    })->middleware('admin.user')
      ->name('admin.products.export');

    Voyager::routes();

    require base_path('routes/tygo_imports.php');
    require base_path('routes/tygo_suppliers.php');
    require base_path('routes/tygo_stock_alerts.php');
    require base_path('routes/tygo_rfqs.php');
    require base_path('routes/tygo_rfq_responses.php');

});