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
use Modules\WorkOrders\Http\Controllers\WorkOrdersController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('manufacture')->group(function () {

        Route::get('process/{process}', [WorkOrdersController::class, 'getProcessWorkOrders'])->name('workorders.process');

        // Add this to your routes/web.php or Modules/WorkOrders/Routes/web.php
        Route::get('/work-orders/knitting', [WorkOrdersController::class, 'knittingProcess'])->name('workorders.knitting');
        Route::get('/work-orders/qc', [WorkOrdersController::class, 'qcProcess'])->name('workorders.qc');
        Route::get('/work-orders/sewing', [WorkOrdersController::class, 'sewingProcess'])->name('workorders.sewing');
        Route::get('/work-orders/setting', [WorkOrdersController::class, 'settingProcess'])->name('workorders.setting');
        Route::get('/work-orders/lipatan', [WorkOrdersController::class, 'lipatanProcess'])->name('workorders.lipatan');
        Route::get('/work-orders/packing', [WorkOrdersController::class, 'packingProcess'])->name('workorders.packing');

        Route::get('/qrcode', [WorkOrdersController::class, 'generate'])->name('qrcode.generate');
        Route::get('/qrcode-png', [WorkOrdersController::class, 'generatePng'])->name('qrcode.generate.png');

        // Existing routes...
        Route::get('workorders/{id}/summary', [WorkOrdersController::class, 'getWorkOrderSummary'])
            ->name('workorders.summary');
        Route::post('workorders/{id}/partial-transfer', [WorkOrdersController::class, 'partialTransfer'])
            ->name('workorders.partial-transfer');
        Route::get('workorders/{id}/available-qty/{stage}', [WorkOrdersController::class, 'getAvailableQty'])
            ->name('workorders.available-qty');

        // TAMBAHAN BARU untuk knitting partial flow
        Route::get('workorders/knitting/check-availability', [WorkOrdersController::class, 'checkKnittingAvailability'])
            ->name('workorders.knitting.check-availability');

        // Route untuk update knitting progress
        Route::post('workorders/{id}/update-knitting-progress', [WorkOrdersController::class, 'updateKnittingProgress'])
            ->name('workorders.update-knitting-progress');

        // Route untuk batch operations
        Route::post('workorders/knitting/batch-process', [WorkOrdersController::class, 'batchProcessKnitting'])
            ->name('workorders.knitting.batch-process');

        Route::group(['prefix' => 'reports'], function () {
            Route::get('/knitting', [WorkOrdersController::class, 'knittingReport'])->name('workorders.knitting.report');
            Route::get('/knitting/data', [WorkOrdersController::class, 'knittingReportData'])->name('workorders.knitting.report.data');
            Route::get('/knitting/summary', [WorkOrdersController::class, 'knittingReportSummary'])->name('workorders.knitting.report.summary');
            Route::get('/knitting/export', [WorkOrdersController::class, 'exportKnittingReport'])->name('workorders.knitting.report.export');

            // Tambahkan di routes/web.php
            Route::get('/workorders/knitting/print-form', [WorkOrdersController::class, 'knittingPrintForm'])->name('workorders.knitting.print-form');
            Route::post('/workorders/knitting/print-report', [WorkOrdersController::class, 'printKnittingReportByPIC'])->name('workorders.knitting.print-report');
        });

        Route::get('process/{id}/{process}/form', [WorkOrdersController::class, 'showProcessForm'])->name('workorders.process.form');
        Route::get('process/{id}/{process}/formQc', [WorkOrdersController::class, 'showProcessQcForm'])->name('workorders.process.formQc');
        Route::get('process/{id}/{process}/formSewing', [WorkOrdersController::class, 'showProcessSewingForm'])->name('workorders.process.formSewing');
        Route::get('process/{id}/{process}/formSetting', [WorkOrdersController::class, 'showProcessSettingForm'])->name('workorders.process.formSetting');
        Route::get('process/{id}/{process}/formLipatan', [WorkOrdersController::class, 'showProcessLipatanForm'])->name('workorders.process.formLipatan');
        Route::get('process/{id}/{process}/formPacking', [WorkOrdersController::class, 'showProcessPackingForm'])->name('workorders.process.formPacking');

        Route::put('process/{id}/{process}', [WorkOrdersController::class, 'processWorkOrder'])->name('workorders.process.update');
        Route::put('processQc/{id}/{process}', [WorkOrdersController::class, 'processQcWorkOrder'])->name('workorders.processQc.update');
        Route::put('processSewing/{id}/{process}', [WorkOrdersController::class, 'processSewingWorkOrder'])->name('workorders.processSewing.update');
        Route::put('processSetting/{id}/{process}', [WorkOrdersController::class, 'processSettingWorkOrder'])->name('workorders.processSetting.update');
        Route::put('processLipatan/{id}/{process}', [WorkOrdersController::class, 'processLipatanWorkOrder'])->name('workorders.processLipatan.update');
        Route::put('processPacking/{id}/{process}', [WorkOrdersController::class, 'processPackingWorkOrder'])->name('workorders.processPacking.update');

        Route::post('/workorders/{id}/transfer', [WorkOrdersController::class, 'transferToNextStage'])->name('workorders.transfer');
        Route::post('/workorders/{id}/transferQc', [WorkOrdersController::class, 'transferQcToNextStage'])->name('workorders.transferQc');

        Route::get('work-orders/{id}/preview', [WorkOrdersController::class, 'preview'])->name('work-orders.preview');

        Route::resource('work-orders', 'WorkOrdersController');
        Route::put('workorders/{workOrder}/update-stage', [WorkOrdersController::class, 'updateStage'])->name('workorders.update.stage');
        // Route::post('/work-orders/process', [WorkOrdersController::class, 'processView'])->name('work-orders.process');

        // Route::post('/manufacture/work-orders/{id}/start-process/{process}', [WorkOrdersController::class, 'startProcess'])
        //     ->name('work-orders.start-process');

        // Route::get('/work-orders/qc', [WorkOrdersController::class, 'indexQc'])->name('work-orders.qc.index');
        // Route::get('/work-orders/qc/{id}/edit', [WorkOrdersController::class, 'editQc'])->name('work-orders.qc.edit');
        // Route::put('/work-orders/qc/{id}', [WorkOrdersController::class, 'updateQc'])->name('work-orders.qc.update');

        // Route::post('/work-orders/{id}/start-process/{process}', 'WorkOrdersController@startProcess')->name('work-orders.start-process');
        // Route::post('/manufacture/work-orders/{id}/start-process/{process}', [WorkOrdersController::class, 'startProcess'])->name('work-orders.start-process');
    });
});
