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
use Modules\MPS\Http\Controllers\MasterProductionScheduleController;
use Modules\MPS\Http\Controllers\MPSController;
use Modules\MPS\Http\Controllers\MpsFatiyaController;
use Modules\MPS\Http\Controllers\MpsHawraController;
use Modules\MPS\Http\Controllers\MpsIsockController;
use Modules\MPS\Http\Controllers\MpsIsockMuslimController;
use Modules\MPS\Http\Controllers\MpsMyfootController;
use Modules\MPS\Http\Controllers\MpsNaylaController;
use Modules\MPS\Http\Controllers\MpsSalmaController;
use Modules\MPS\Http\Controllers\MpsWaltonController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('mps')->group(function () {

        // PARKER
        Route::get('/', [MasterProductionScheduleController::class, 'index'])->name('master-production-schedule.index');
        Route::get('/create', [MasterProductionScheduleController::class, 'create'])->name('master-production-schedule.create');
        Route::post('/', [MasterProductionScheduleController::class, 'store'])->name('master-production-schedule.store');
        Route::get('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'show'])->name('master-production-schedule.show');
        Route::get('/{masterProductionSchedule}/edit', [MasterProductionScheduleController::class, 'edit'])->name('master-production-schedule.edit');
        Route::put('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'update'])->name('master-production-schedule.update');
        Route::delete('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'destroy'])->name('master-production-schedule.destroy');
        Route::post('/{masterProductionSchedule}/recalculate', [MasterProductionScheduleController::class, 'recalculate'])->name('master-production-schedule.recalculate');
        Route::get('/ajax/get-product-data', [MasterProductionScheduleController::class, 'getProductData'])->name('master-production-schedule.get-product-data');
        Route::get('/ajax/get-template-data', [MasterProductionScheduleController::class, 'getTemplateData'])->name('master-production-schedule.get-template-data');
        Route::get('/ajax/calculated-values', 'MasterProductionScheduleController@getCalculatedValues')->name('get-calculated-values');

        Route::get('/{mps}/export-excel', [MasterProductionScheduleController::class, 'exportExcel'])->name('mps.export-excel');
        Route::get('/{mps}/export-all', [MasterProductionScheduleController::class, 'exportAllCategories'])->name('mps.export-all');
    });

    Route::prefix('mps-myfoot')->group(function () {

        // MY FOOT
        Route::get('/', [MpsMyfootController::class, 'index'])->name('mps-myfoot.index');
        Route::get('/create', [MpsMyfootController::class, 'create'])->name('mps-myfoot.create');
        Route::post('/', [MpsMyfootController::class, 'store'])->name('mps-myfoot.store');
        // Route::get('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'show'])->name('master-production-schedule.show');
        // Route::get('/{masterProductionSchedule}/edit', [MasterProductionScheduleController::class, 'edit'])->name('master-production-schedule.edit');
        // Route::put('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'update'])->name('master-production-schedule.update');
        // Route::delete('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'destroy'])->name('master-production-schedule.destroy');
        // Route::post('/{masterProductionSchedule}/recalculate', [MasterProductionScheduleController::class, 'recalculate'])->name('master-production-schedule.recalculate');
        // Route::get('/ajax/get-product-data', [MasterProductionScheduleController::class, 'getProductData'])->name('master-production-schedule.get-product-data');
        // Route::get('/ajax/get-template-data', [MasterProductionScheduleController::class, 'getTemplateData'])->name('master-production-schedule.get-template-data');
        // Route::get('/ajax/calculated-values', 'MasterProductionScheduleController@getCalculatedValues')->name('get-calculated-values');


    });

    Route::prefix('mps-walton')->group(function () {

        // WALTON
        Route::get('/', [MpsWaltonController::class, 'index'])->name('mps-walton.index');
        Route::get('/create', [MpsWaltonController::class, 'create'])->name('mps-walton.create');
        Route::post('/', [MpsWaltonController::class, 'store'])->name('mps-walton.store');
        // Route::get('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'show'])->name('master-production-schedule.show');
        // Route::get('/{masterProductionSchedule}/edit', [MasterProductionScheduleController::class, 'edit'])->name('master-production-schedule.edit');
        // Route::put('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'update'])->name('master-production-schedule.update');
        // Route::delete('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'destroy'])->name('master-production-schedule.destroy');
        // Route::post('/{masterProductionSchedule}/recalculate', [MasterProductionScheduleController::class, 'recalculate'])->name('master-production-schedule.recalculate');
        // Route::get('/ajax/get-product-data', [MasterProductionScheduleController::class, 'getProductData'])->name('master-production-schedule.get-product-data');
        // Route::get('/ajax/get-template-data', [MasterProductionScheduleController::class, 'getTemplateData'])->name('master-production-schedule.get-template-data');
        // Route::get('/ajax/calculated-values', 'MasterProductionScheduleController@getCalculatedValues')->name('get-calculated-values');


    });

    Route::prefix('mps-nayla')->group(function () {

        // NAYLA
        Route::get('/', [MpsNaylaController::class, 'index'])->name('mps-nayla.index');
        Route::get('/create', [MpsNaylaController::class, 'create'])->name('mps-nayla.create');
        Route::post('/', [MpsNaylaController::class, 'store'])->name('mps-nayla.store');
        // Route::get('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'show'])->name('master-production-schedule.show');
        // Route::get('/{masterProductionSchedule}/edit', [MasterProductionScheduleController::class, 'edit'])->name('master-production-schedule.edit');
        // Route::put('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'update'])->name('master-production-schedule.update');
        // Route::delete('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'destroy'])->name('master-production-schedule.destroy');
        // Route::post('/{masterProductionSchedule}/recalculate', [MasterProductionScheduleController::class, 'recalculate'])->name('master-production-schedule.recalculate');
        // Route::get('/ajax/get-product-data', [MasterProductionScheduleController::class, 'getProductData'])->name('master-production-schedule.get-product-data');
        // Route::get('/ajax/get-template-data', [MasterProductionScheduleController::class, 'getTemplateData'])->name('master-production-schedule.get-template-data');
        // Route::get('/ajax/calculated-values', 'MasterProductionScheduleController@getCalculatedValues')->name('get-calculated-values');


    });

    Route::prefix('mps-isock')->group(function () {

        // NAYLA
        Route::get('/', [MpsIsockController::class, 'index'])->name('mps-isock.index');
        Route::get('/create', [MpsIsockController::class, 'create'])->name('mps-isock.create');
        Route::post('/', [MpsIsockController::class, 'store'])->name('mps-isock.store');
        // Route::get('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'show'])->name('master-production-schedule.show');
        // Route::get('/{masterProductionSchedule}/edit', [MasterProductionScheduleController::class, 'edit'])->name('master-production-schedule.edit');
        // Route::put('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'update'])->name('master-production-schedule.update');
        // Route::delete('/{masterProductionSchedule}', [MasterProductionScheduleController::class, 'destroy'])->name('master-production-schedule.destroy');
        // Route::post('/{masterProductionSchedule}/recalculate', [MasterProductionScheduleController::class, 'recalculate'])->name('master-production-schedule.recalculate');
        // Route::get('/ajax/get-product-data', [MasterProductionScheduleController::class, 'getProductData'])->name('master-production-schedule.get-product-data');
        // Route::get('/ajax/get-template-data', [MasterProductionScheduleController::class, 'getTemplateData'])->name('master-production-schedule.get-template-data');
        // Route::get('/ajax/calculated-values', 'MasterProductionScheduleController@getCalculatedValues')->name('get-calculated-values');


    });

    Route::prefix('mps-isock-muslim')->group(function () {

        // IMJ
        Route::get('/', [MpsIsockMuslimController::class, 'index'])->name('mps-isock-muslim.index');
        Route::get('/create', [MpsIsockMuslimController::class, 'create'])->name('mps-isock-muslim.create');
        Route::post('/', [MpsIsockMuslimController::class, 'store'])->name('mps-isock-muslim.store');
    });

    Route::prefix('mps-hawra')->group(function () {

        // HAWRA
        Route::get('/', [MpsHawraController::class, 'index'])->name('mps-hawra.index');
        Route::get('/create', [MpsHawraController::class, 'create'])->name('mps-hawra.create');
        Route::post('/', [MpsHawraController::class, 'store'])->name('mps-hawra.store');
    });

    Route::prefix('mps-fatiya')->group(function () {

        // FATIYA
        Route::get('/', [MpsFatiyaController::class, 'index'])->name('mps-fatiya.index');
        Route::get('/create', [MpsFatiyaController::class, 'create'])->name('mps-fatiya.create');
        Route::post('/', [MpsFatiyaController::class, 'store'])->name('mps-fatiya.store');
    });

    Route::prefix('mps-salma')->group(function () {

        // SALMA
        Route::get('/', [MpsSalmaController::class, 'index'])->name('mps-salma.index');
        Route::get('/create', [MpsSalmaController::class, 'create'])->name('mps-salma.create');
        Route::post('/', [MpsSalmaController::class, 'store'])->name('mps-salma.store');
    });

    Route::prefix('report-mps')->group(function () {

        // REPORT
        Route::get('/', [MPSController::class, 'index'])->name('report-mps.index');
        Route::get('/report', [MpsController::class, 'report'])->name('report-mps.report');
        Route::post('/report-mps/export-excel', [MpsController::class, 'exportExcel'])->name('report-mps.export-excel');

        Route::post('/report-mps/export-pdf', [MpsController::class, 'exportPdf'])->name('report-mps.export-pdf');

        Route::post('/report-mps/update-min-stock', [MpsController::class, 'updateMinStock'])->name('report-mps.updateMinStock');
        // GET untuk PDF (membuka di tab baru)
        // Route::get('/export-pdf', [MpsController::class, 'exportPdf'])->name('report-mps.export-pdf');

        // POST untuk Excel (download file)
        // Route::post('/export-excel', [MpsController::class, 'exportExcel'])->name('report-mps.export-excel');
    });
});
