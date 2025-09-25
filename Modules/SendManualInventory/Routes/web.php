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
use Modules\SendManualInventory\Http\Controllers\SendManualInventoryController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('inventory')->group(function () {

        Route::resource('send-manual', 'SendManualInventoryController');
        Route::get('/send-manual/print/{id}', [SendManualInventoryController::class, 'printPDF'])->name('admin.send-manual.print');
        Route::get('/send-manual/{id}', [SendManualInventoryController::class, 'show'])->name('admin.send-manual.show');
        Route::post('/send-manual/generate-faktur', [SendManualInventoryController::class, 'generateFaktur'])->name('admin.send-manual.generateFaktur');
    });
});
