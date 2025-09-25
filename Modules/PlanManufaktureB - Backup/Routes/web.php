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
use Modules\PlanManufaktureB\Http\Controllers\PlanManufaktureBController;

// Add these routes to your routes file
Route::get('/planmanufaktureB/get-plan-details/{id}', [PlanManufaktureBController::class, 'getPlanDetails'])->name('admin.plan.get-plan-details');
Route::post('/planmanufaktureB/generate-extension-code', [PlanManufaktureBController::class, 'generateExtensionCode'])->name('admin.plan.generate-extension-code');
Route::get('/planmanufaktureB/get-existing-plans', [PlanManufaktureBController::class, 'getExistingPlans'])->name('planmanufaktureB.get-existing-plans');

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('manufacture')->group(function () {

        Route::resource('planmanufaktureB', 'PlanManufaktureBController');
        Route::get('/planmanufaktureB/print/{id}', [PlanManufaktureBController::class, 'printPDF'])->name('admin.planmanufaktureB.print');
        Route::get('/planmanufaktureB/get-machine-info/{id}', [PlanManufaktureBController::class, 'getMachineInfo'])->name('admin.planmanufaktureB.getMachineInfo');
        Route::post('/planmanufaktureB/generate-faktur', [PlanManufaktureBController::class, 'generateFaktur'])->name('admin.planmanufaktureB.generateFaktur');

        Route::get('/planmanufaktureB/get-product-acronym/{id}', [PlanManufaktureBController::class, 'getProductAcronym'])->name('admin.planmanufaktureB.getProductAcronym');
        Route::get('/planmanufaktureB/get-all-machines', [PlanManufaktureBController::class, 'getAllMachines'])->name('admin.planmanufaktureB.getAllMachines');
        Route::post('/planmanufaktureB/get-matching-machines', [PlanManufaktureBController::class, 'getMatchingMachines'])->name('admin.planmanufaktureB.getMatchingMachines');

        // Show verification page
        Route::get('/planmanufaktureB/verify/{id}', 'PlanManufaktureBController@showVerification')->name('admin.planmanufaktureB.verify');
        // update mesinB
        Route::post('planmanufaktureB/{id}/update-machine', 'PlanManufaktureBController@updateMachine')->name('admin.planmanufaktureB.update-machine');
        // Approve plan
        Route::post('/planmanufaktureB/approve/{id}', 'PlanManufaktureBController@approve')->name('admin.planmanufaktureB.approve');
        // Reject plan
        Route::post('/planmanufaktureB/reject/{id}', 'PlanManufaktureBController@reject')->name('admin.planmanufaktureB.reject');

        Route::post('/verification/get-bom-details', [PlanManufaktureBController::class, 'getVerificationBomDetails'])->name('planmanufaktureB.verification.get-bom-details');
        Route::post('/verification/get-process', [PlanManufaktureBController::class, 'getVerificationProcess'])->name('planmanufaktureB.verification.get-process');
        Route::post('/verification/get-material', [PlanManufaktureBController::class, 'getVerificationBomMaterial'])->name('planmanufaktureB.verification.get-material');

        // AJAX routes for fetching data
        Route::post('/get-product-details', [PlanManufaktureBController::class, 'getProductDetails'])->name('admin.plan.get-product-details');
        Route::post('/get-bom-details', [PlanManufaktureBController::class, 'getBomDetails'])->name('admin.plan.get-bom-details');
        Route::post('/get-process', [PlanManufaktureBController::class, 'getProcess'])->name('admin.plan.get-process');
        Route::post('/get-bom-material', [PlanManufaktureBController::class, 'getBomMaterial'])->name('admin.plan.get-bom-material');
        Route::post('/get-specifications', [PlanManufaktureBController::class, 'getSpecifications'])->name('admin.plan.specifications');
    });
});
