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
use Modules\ReceiptOnlineManufacture\Http\Controllers\ReceiptOnlineManufactureController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('manufacture')->group(function () {

        Route::resource('receipt-online', 'ReceiptOnlineManufactureController');
        Route::post('/receipt-online/generate-faktur', [ReceiptOnlineManufactureController::class, 'generateFaktur'])->name('admin.receipt-online.generateFaktur');
        Route::get('/receipt-online/print/{id}', [ReceiptOnlineManufactureController::class, 'printPDF'])->name('admin.receipt-online.print');
    });
});
