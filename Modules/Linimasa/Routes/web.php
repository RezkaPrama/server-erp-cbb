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
use Modules\Linimasa\Http\Controllers\LinimasaController;
use Modules\Linimasa\Http\Controllers\RekapAbsensiSalesController;
use Modules\Linimasa\Http\Controllers\ReportSalesController;
use Modules\Linimasa\Http\Controllers\TrackingMappingSalesController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('crm')->group(function () {

        Route::get('/linimasa', [LinimasaController::class, 'index'])->name('linimasa.index');
        Route::get('/linimasa/get-sales', [LinimasaController::class, 'getSales'])->name('linimasa.getSales');
        Route::get('/linimasa/get-locations-for-map', [LinimasaController::class, 'getLocationsForMap'])->name('linimasa.getLocationsForMap');
        Route::get('/linimasa/export-excel', [LinimasaController::class, 'exportExcel'])->name('linimasa.exportExcel');

        // Rekap Absensi Sales routes
        Route::get('/rekap-absensi-sales', [RekapAbsensiSalesController::class, 'index'])->name('rekapAbsensiSales.index');
        Route::get('/rekap-absen-sales/get-recap', [RekapAbsensiSalesController::class, 'getRecap'])->name('rekapAbsensiSales.getRecap');
        Route::get('/rekap-absen-sales/get-sales', [RekapAbsensiSalesController::class, 'getSales'])->name('rekapAbsensiSales.getSales');
        Route::get('/rekap-absen-sales/get-data', [RekapAbsensiSalesController::class, 'getData'])->name('rekapAbsensiSales.getData');

        // Report Sales routes
        Route::get('/report-sales', [ReportSalesController::class, 'index'])->name('reportSales.index');
        Route::get('/report-sales/get-sales', [ReportSalesController::class, 'getSales'])->name('reportSales.getSales');
        Route::get('/report-sales/get_locations_for_map', [ReportSalesController::class, 'get_locations_for_map'])->name('reportSales.getLocations');
        Route::get('/report-sales/export-excel', [ReportSalesController::class, 'export_excel'])->name('reportSales.export-excel');

        // Report Sales routes
        Route::get('/tracking-sales', [TrackingMappingSalesController::class, 'index'])->name('trackingSales.index');
        Route::get('/tracking-sales/get-sales', [TrackingMappingSalesController::class, 'getSales'])->name('trackingSales.getSales');
        Route::get('/tracking-sales/get_locations_for_map', [TrackingMappingSalesController::class, 'get_locations_for_map'])->name('trackingSales.getLocations');
        Route::get('/tracking-sales/get-mapping', [TrackingMappingSalesController::class, 'getMapping'])->name('trackingSales.getMapping');
    });
});
