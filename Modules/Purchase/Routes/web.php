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

use App\Models\Master\Supplier;
use Illuminate\Support\Facades\Route;
use Modules\Purchase\Entities\Purchase;
use Modules\Purchase\Http\Controllers\PurchaseController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {

    Route::prefix('manufacture')->group(function () {
        // //Generate PDF
        // Route::get('/purchases/pdf/{id}', function ($id) {
        //     $purchase = Purchase::findOrFail($id);
        //     $supplier = Supplier::findOrFail($purchase->supplier_id);

        //     $pdf = PDF::loadView('purchase::print', [
        //         'purchase' => $purchase,
        //         'supplier' => $supplier,
        //     ])->setPaper('a4');

        //     return $pdf->stream('purchase-' . $purchase->reference . '.pdf');
        // })->name('purchases.pdf');

        //Sales
        Route::resource('purchases', 'PurchaseController');
        Route::resource('purchases-verification', 'PurchaseVerificationController');
        Route::get('/purchases/{purchase_id}', [PurchaseController::class, 'show'])->name('admin.purchases.show');

        //Payments
        Route::get('/purchase-payments/{purchase_id}', 'PurchasePaymentsController@index')->name('purchase-payments.index');
        Route::get('/purchase-payments/{purchase_id}/create', 'PurchasePaymentsController@create')->name('purchase-payments.create');
        Route::post('/purchase-payments/store', 'PurchasePaymentsController@store')->name('purchase-payments.store');
        Route::get('/purchase-payments/{purchase_id}/edit/{purchasePayment}', 'PurchasePaymentsController@edit')->name('purchase-payments.edit');
        Route::patch('/purchase-payments/update/{purchasePayment}', 'PurchasePaymentsController@update')->name('purchase-payments.update');
        Route::delete('/purchase-payments/destroy/{purchasePayment}', 'PurchasePaymentsController@destroy')->name('purchase-payments.destroy');


        // Logistics Verification
        Route::get('/verify/logistics/{id}', 'PurchaseController@showLogisticsVerification')->name('verify.logistics.show');
        Route::post('/verify/logistics/{id}', 'PurchaseController@verifyLogistics')->name('verify.logistics');
        Route::post('/reject/logistics/{id}', 'PurchaseController@rejectLogistics')->name('reject.logistics');
        Route::get('/verify-received/logistics/{id}', 'PurchaseController@showVerifyReceived')->name('verify-received.logistics.show');
        Route::post('/verify/{purchase}/verify-received', [PurchaseController::class, 'verifyReceived'])->name('purchases.verify-received');

        // Production Director Verification
        Route::get('/verify/production/{id}', 'PurchaseController@showProductionVerification')->name('verify.production.show');
        Route::post('/verify/production/{id}', 'PurchaseController@verifyProduction')->name('verify.production');
        Route::post('/reject/production/{id}', 'PurchaseController@rejectProduction')->name('reject.production');

        // Finance Director Verification
        Route::get('/verify/finance/{id}', 'PurchaseController@showFinanceVerification')->name('verify.finance.show');
        Route::post('/verify/finance/{id}', 'PurchaseController@verifyFinance')->name('verify.finance');
        Route::post('/reject/finance/{id}', 'PurchaseController@rejectFinance')->name('reject.finance');
    });
});
