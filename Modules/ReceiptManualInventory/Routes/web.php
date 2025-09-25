<?php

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

use Illuminate\Support\Facades\Route;
use Modules\ReceiptManualInventory\Http\Controllers\ReceiptManualInventoryController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('inventory')->group(function () {
        
        Route::resource('receipt-manual', 'ReceiptManualInventoryController');
        Route::post('/receipt-manual/generate-faktur', [ReceiptManualInventoryController::class, 'generateFaktur'])->name('admin.receipt-manual.generateFaktur');
        // Route::get('/receipt-manual/{id}', [ReceiptManualInventoryController::class, 'show'])->name('admin.receipt-manual.show');
        // Route::get('generate-receipt-number', 'ReceiptManualInventoryController@generateReceiptNumber')->name('receipt-manual.generate-number');
    });
});
