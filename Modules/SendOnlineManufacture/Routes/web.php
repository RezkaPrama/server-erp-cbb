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
use Modules\SendOnlineManufacture\Http\Controllers\SendOnlineManufactureController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('manufacture')->group(function () {

        Route::resource('send-online', 'SendOnlineManufactureController');
        Route::post('/send-online/generate-faktur', [SendOnlineManufactureController::class, 'generateFaktur'])->name('admin.send-online.generateFaktur');
        Route::get('/send-online/print/{id}', [SendOnlineManufactureController::class, 'printPDF'])->name('admin.send-online.print');
    });
});