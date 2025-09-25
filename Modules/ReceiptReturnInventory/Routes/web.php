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
use Modules\ReceiptReturnInventory\Http\Controllers\ReceiptReturnInventoryController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('inventory')->group(function () {
        
        Route::resource('receipt-return', 'ReceiptReturnInventoryController');
        Route::post('/receipt-return/generate-faktur', [ReceiptReturnInventoryController::class, 'generateNoRetur'])->name('admin.receipt-return.generateFaktur');
        // Route::get('/receipt-return/{id}', [ReceiptManualInventoryController::class, 'show'])->name('admin.receipt-return.show');
        // Route::get('generate-receipt-number', 'ReceiptManualInventoryController@generateReceiptNumber')->name('receipt-return.generate-number');
    });
});
