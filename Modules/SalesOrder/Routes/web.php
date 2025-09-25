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
use Modules\SalesOrder\Http\Controllers\SalesOrderController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

    Route::prefix('crm')->group(function () {

        //Sales
        Route::resource('sales-order', 'SalesOrderController');
        Route::post('/sales-order/generate-faktur', [SalesOrderController::class, 'generateFaktur'])->name('admin.sales-order.generateFaktur');
        Route::post('/sales-order/get-customer-receivables', [SalesOrderController::class, 'getCustomerReceivables'])->name('admin.sales-order.getCustomerReceivables');
        Route::get('/sales-order/all-receivables/{customerId}', [SalesOrderController::class, 'allReceivables'])->name('admin.sales-order.allReceivables');
        Route::post('/sales-order/get-customer-invoice-notes', [SalesOrderController::class, 'getCustomerInvoiceNotes'])->name('admin.sales-order.getCustomerInvoiceNotes');

        
        // // Logistics Verification
        // Route::get('/verify/logistics/{id}', 'PurchaseController@showLogisticsVerification')->name('verify.logistics.show');
        // Route::post('/verify/logistics/{id}', 'PurchaseController@verifyLogistics')->name('verify.logistics');
        // Route::post('/reject/logistics/{id}', 'PurchaseController@rejectLogistics')->name('reject.logistics');
        // Route::get('/verify-received/logistics/{id}', 'PurchaseController@showVerifyReceived')->name('verify-received.logistics.show');
        // Route::post('/verify/{purchase}/verify-received', [PurchaseController::class, 'verifyReceived'])->name('purchases.verify-received');

        // // Production Director Verification
        // Route::get('/verify/production/{id}', 'PurchaseController@showProductionVerification')->name('verify.production.show');
        // Route::post('/verify/production/{id}', 'PurchaseController@verifyProduction')->name('verify.production');
        // Route::post('/reject/production/{id}', 'PurchaseController@rejectProduction')->name('reject.production');

        // // Finance Director Verification
        // Route::get('/verify/finance/{id}', 'PurchaseController@showFinanceVerification')->name('verify.finance.show');
        // Route::post('/verify/finance/{id}', 'PurchaseController@verifyFinance')->name('verify.finance');
        // Route::post('/reject/finance/{id}', 'PurchaseController@rejectFinance')->name('reject.finance');
    });
});
