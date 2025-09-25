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
use Modules\StockOpname\Http\Controllers\MonitoringLipatanController;
use Modules\StockOpname\Http\Controllers\MonitoringPackingController;
use Modules\StockOpname\Http\Controllers\MonitoringQcController;
use Modules\StockOpname\Http\Controllers\MonitoringSettingController;
use Modules\StockOpname\Http\Controllers\MonitoringSewingController;
use Modules\StockOpname\Http\Controllers\StockOpnameController;
use Modules\StockOpname\Http\Controllers\StockOpnameManufactureController;
use Modules\StockOpname\Http\Controllers\StockOpnameOnlineController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('inventory')->group(function () {

        // SO ONLINE
        Route::resource('stock-opname-online', 'StockOpnameOnlineController');

        // Additional Stock Opname Actions
        Route::post('stock-opname-online/get-stock', 'StockOpnameOnlineController@getStockCurrent')->name('stock-opname-online.get-stock');
        Route::put('stock-opname-online/{id}/complete', 'StockOpnameOnlineController@complete')->name('stock-opname-online.complete');
        Route::put('stock-opname-online/{id}/verify', 'StockOpnameOnlineController@verify')->name('stock-opname-online.verify');

        Route::post('/stock-opname-online/search-product', [StockOpnameOnlineController::class, 'searchProduct'])->name('stock-opname-online.search-product');

        // SO CBB
        Route::resource('stock-opname', 'StockOpnameController');

        // Additional Stock Opname Actions
        Route::post('stock-opname/get-stock', 'StockOpnameController@getStockCurrent')->name('stock-opname.get-stock');
        Route::put('stock-opname/{id}/complete', 'StockOpnameController@complete')->name('stock-opname.complete');
        Route::put('stock-opname/{id}/verify', 'StockOpnameController@verify')->name('stock-opname.verify');

        Route::post('/stock-opname/search-product', [StockOpnameController::class, 'searchProduct'])->name('stock-opname.search-product');

        // SO Pabrik
        Route::resource('stock-opname-manufacture', 'StockOpnameManufactureController');
        Route::post('stock-opname-manufacture/get-stock', 'StockOpnameManufactureController@getStockCurrent')->name('stock-opname-manufacture.get-stock');
        Route::post('stock-opname-manufacture/getProduct', [StockOpnameManufactureController::class, 'getProduct'])->name('stock-opname-manufacture.getProduct');
        Route::post('/stock-opname-manufacture/search-product', [StockOpnameManufactureController::class, 'searchProduct'])->name('stock-opname-manufacture.search-product');

        Route::put('stock-opname-manufacture/{id}/complete', 'StockOpnameManufactureController@complete')->name('stock-opname-manufacture.complete');
        Route::put('stock-opname-manufacture/{id}/verify', 'StockOpnameManufactureController@verify')->name('stock-opname-manufacture.verify');

        // SO WIP Pabrik
        Route::resource('monitoring-qc-manufacture', 'MonitoringQcController');
        Route::post('monitoring-qc-manufacture/get-stock', [MonitoringQcController::class, 'getStockCurrent'])->name('monitoring-qc-manufacture.get-stock');
        Route::post('monitoring-qc-manufacture/getProduct', [MonitoringQcController::class, 'getProduct'])->name('monitoring-qc-manufacture.getProduct');
        Route::post('/monitoring-qc-manufacture/search-product', [MonitoringQcController::class, 'searchProduct'])->name('monitoring-qc-manufacture.search-product');

        // Route::get('monitoring-qc-manufacture/{id}/get-data', 'MonitoringQcController@getData')->name('monitoring-qc-manufacture.get-data');
        // Route::post('/reload-stock', [MonitoringQcController::class, 'reloadStock'])->name('monitoring-qc-manufacture.reload-stock');

        Route::put('monitoring-qc-manufacture/{id}/complete', 'MonitoringQcController@complete')->name('monitoring-qc-manufacture.complete');
        Route::put('monitoring-qc-manufacture/{id}/verify', 'MonitoringQcController@verify')->name('monitoring-qc-manufacture.verify');

        Route::get('/monitoring-qc-manufacture/{id}/print', [MonitoringQcController::class, 'print'])->name('monitoring-qc-manufacture.print');

        // Route untuk export PDF (opsional)
        Route::get('/monitoring-qc-manufacture/{id}/export-pdf', [MonitoringQcController::class, 'exportPdf'])->name('monitoring-qc-manufacture.export-pdf');
        
        // SO WIP Sewing Pabrik
        Route::resource('monitoring-sewing-manufacture', 'MonitoringSewingController');
        Route::post('monitoring-sewing-manufacture/get-stock', [MonitoringSewingController::class, 'getStockCurrent'])->name('monitoring-sewing-manufacture.get-stock');
        Route::post('monitoring-sewing-manufacture/getProduct', [MonitoringSewingController::class, 'getProduct'])->name('monitoring-sewing-manufacture.getProduct');
        Route::post('/monitoring-sewing-manufacture/search-product', [MonitoringSewingController::class, 'searchProduct'])->name('monitoring-sewing-manufacture.search-product');
        
        Route::put('monitoring-sewing-manufacture/{id}/complete', 'MonitoringSewingController@complete')->name('monitoring-sewing-manufacture.complete');
        Route::put('monitoring-sewing-manufacture/{id}/verify', 'MonitoringSewingController@verify')->name('monitoring-sewing-manufacture.verify');

        Route::get('/monitoring-sewing-manufacture/{id}/print', [MonitoringSewingController::class, 'print'])->name('monitoring-sewing-manufacture.print');

        // Route untuk export PDF (opsional)
        Route::get('/monitoring-sewing-manufacture/{id}/export-pdf', [MonitoringSewingController::class, 'exportPdf'])->name('monitoring-sewing-manufacture.export-pdf');
       
        // SO WIP Setting Pabrik
        Route::resource('monitoring-setting-manufacture', 'MonitoringSettingController');
        Route::post('monitoring-setting-manufacture/get-stock', [MonitoringSettingController::class, 'getStockCurrent'])->name('monitoring-setting-manufacture.get-stock');
        Route::post('monitoring-setting-manufacture/getProduct', [MonitoringSettingController::class, 'getProduct'])->name('monitoring-setting-manufacture.getProduct');
        Route::post('/monitoring-setting-manufacture/search-product', [MonitoringSettingController::class, 'searchProduct'])->name('monitoring-setting-manufacture.search-product');
        
        Route::put('monitoring-setting-manufacture/{id}/complete', 'MonitoringSettingController@complete')->name('monitoring-setting-manufacture.complete');
        Route::put('monitoring-setting-manufacture/{id}/verify', 'MonitoringSettingController@verify')->name('monitoring-setting-manufacture.verify');

        Route::get('/monitoring-setting-manufacture/{id}/print', [MonitoringSettingController::class, 'print'])->name('monitoring-setting-manufacture.print');

        // Route untuk export PDF (opsional)
        Route::get('/monitoring-setting-manufacture/{id}/export-pdf', [MonitoringSettingController::class, 'exportPdf'])->name('monitoring-setting-manufacture.export-pdf');
        
        // SO WIP Lipatan Pabrik
        Route::resource('monitoring-lipatan-manufacture', 'MonitoringLipatanController');
        Route::post('monitoring-lipatan-manufacture/get-stock', [MonitoringLipatanController::class, 'getStockCurrent'])->name('monitoring-lipatan-manufacture.get-stock');
        Route::post('monitoring-lipatan-manufacture/getProduct', [MonitoringLipatanController::class, 'getProduct'])->name('monitoring-lipatan-manufacture.getProduct');
        Route::post('/monitoring-lipatan-manufacture/search-product', [MonitoringLipatanController::class, 'searchProduct'])->name('monitoring-lipatan-manufacture.search-product');
        
        Route::put('monitoring-lipatan-manufacture/{id}/complete', 'MonitoringLipatanController@complete')->name('monitoring-lipatan-manufacture.complete');
        Route::put('monitoring-lipatan-manufacture/{id}/verify', 'MonitoringLipatanController@verify')->name('monitoring-lipatan-manufacture.verify');

        Route::get('/monitoring-lipatan-manufacture/{id}/print', [MonitoringLipatanController::class, 'print'])->name('monitoring-lipatan-manufacture.print');

        // Route untuk export PDF (opsional)
        Route::get('/monitoring-lipatan-manufacture/{id}/export-pdf', [MonitoringLipatanController::class, 'exportPdf'])->name('monitoring-lipatan-manufacture.export-pdf');
       
        // SO WIP Packing Pabrik
        Route::resource('monitoring-packing-manufacture', 'MonitoringPackingController');
        Route::post('monitoring-packing-manufacture/get-stock', [MonitoringPackingController::class, 'getStockCurrent'])->name('monitoring-packing-manufacture.get-stock');
        Route::post('monitoring-packing-manufacture/getProduct', [MonitoringPackingController::class, 'getProduct'])->name('monitoring-packing-manufacture.getProduct');
        Route::post('/monitoring-packing-manufacture/search-product', [MonitoringPackingController::class, 'searchProduct'])->name('monitoring-packing-manufacture.search-product');
        
        Route::put('monitoring-packing-manufacture/{id}/complete', 'MonitoringPackingController@complete')->name('monitoring-packing-manufacture.complete');
        Route::put('monitoring-packing-manufacture/{id}/verify', 'MonitoringPackingController@verify')->name('monitoring-packing-manufacture.verify');

        Route::get('/monitoring-packing-manufacture/{id}/print', [MonitoringPackingController::class, 'print'])->name('monitoring-packing-manufacture.print');

        // Route untuk export PDF (opsional)
        Route::get('/monitoring-packing-manufacture/{id}/export-pdf', [MonitoringPackingController::class, 'exportPdf'])->name('monitoring-packing-manufacture.export-pdf');
    });
});
