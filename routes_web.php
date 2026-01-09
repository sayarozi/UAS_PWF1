<?php

use App\Http\Controllers\IoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// CATATAN: file ini berisi isi yang sebaiknya kamu copy ke routes/web.php

Route::get('/', function () {
    return redirect()->route('sales.create');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);

    Route::get('sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('sales/add', [SaleController::class, 'addItem'])->name('sales.add');
    Route::patch('sales/item/{productId}', [SaleController::class, 'updateQty'])->name('sales.item.update');
    Route::delete('sales/item/{productId}', [SaleController::class, 'removeItem'])->name('sales.item.delete');
    Route::post('sales/clear', [SaleController::class, 'clear'])->name('sales.clear');
    Route::post('sales/checkout', [SaleController::class, 'checkout'])->name('sales.checkout');
    Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('io', [IoController::class, 'index'])->name('io.index');
    Route::get('io/products/export', [IoController::class, 'exportProducts'])->name('io.products.export');
    Route::post('io/products/import', [IoController::class, 'importProducts'])->name('io.products.import');
});
