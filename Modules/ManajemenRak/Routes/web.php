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
use Modules\ManajemenRak\Http\Controllers\RackController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('crm')->group(function () {

        Route::get('rack/all-locations', [RackController::class, 'getAllLocations'])->name('rack.getAllLocations');
        Route::resource('rack', 'RackController');
        Route::get('rack/get-locations-for-map/{id}', [RackController::class, 'getLocationsForMap'])->name('rack.getLocationsForMap');
        Route::get('rack/print-qrcode/{id}', [RackController::class, 'printQrcode'])->name('rack.printQrcode');
        
    });
});
