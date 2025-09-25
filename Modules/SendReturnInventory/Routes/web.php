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
use Modules\SendReturnInventory\Http\Controllers\SendReturnInventoryController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('inventory')->group(function () {

        Route::resource('send-return', 'SendReturnInventoryController');
        Route::get('/send-return/print/{id}', [SendReturnInventoryController::class, 'printPDF'])->name('admin.send-return.print');
        Route::get('/send-return/{id}', [SendReturnInventoryController::class, 'show'])->name('admin.send-return.show');
        Route::post('/send-return/generate-faktur', [SendReturnInventoryController::class, 'generateFaktur'])->name('admin.send-return.generateFaktur');
    });
});
