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
use Modules\PlanManufakture\Http\Controllers\PlanManufaktureController;

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::prefix('manufacture')->group(function () {

        Route::resource('planmanufakture', 'PlanManufaktureController');
        Route::get('/planmanufakture/print/{id}', [PlanManufaktureController::class, 'printPDF'])->name('admin.planmanufakture.print');
        Route::get('/planmanufakture/get-machine-info/{id}', [PlanManufaktureController::class, 'getMachineInfo'])->name('admin.planmanufakture.getMachineInfo');
        Route::post('/planmanufakture/generate-faktur', [PlanManufaktureController::class, 'generateFaktur'])->name('admin.planmanufakture.generateFaktur');
        
        Route::get('/planmanufakture/get-product-acronym/{id}', [PlanManufaktureController::class, 'getProductAcronym'])->name('admin.planmanufakture.getProductAcronym');
        Route::get('/planmanufakture/get-all-machines', [PlanManufaktureController::class, 'getAllMachines'])->name('admin.planmanufakture.getAllMachines');
        Route::post('/planmanufakture/get-matching-machines', [PlanManufaktureController::class, 'getMatchingMachines'])->name('admin.planmanufakture.getMatchingMachines');
        
        // Show verification page
        Route::get('/planmanufakture/verify/{id}', 'PlanManufaktureController@showVerification')->name('admin.planmanufakture.verify');
        // update mesin
        Route::post('planmanufakture/{id}/update-machine', 'PlanManufaktureController@updateMachine')->name('admin.planmanufakture.update-machine');
        // Approve plan
        Route::post('/planmanufakture/approve/{id}', 'PlanManufaktureController@approve')->name('admin.planmanufakture.approve');
        // Reject plan
        Route::post('/planmanufakture/reject/{id}', 'PlanManufaktureController@reject')->name('admin.planmanufakture.reject');

        Route::post('/verification/get-bom-details', [PlanManufaktureController::class, 'getVerificationBomDetails'])->name('planmanufakture.verification.get-bom-details');
        Route::post('/verification/get-process', [PlanManufaktureController::class, 'getVerificationProcess'])->name('planmanufakture.verification.get-process');
        Route::post('/verification/get-material', [PlanManufaktureController::class, 'getVerificationBomMaterial'])->name('planmanufakture.verification.get-material');

        // AJAX routes for fetching data
        Route::post('/get-product-details', [PlanManufaktureController::class, 'getProductDetails'])->name('admin.plan.get-product-details');
        Route::post('/get-bom-details', [PlanManufaktureController::class, 'getBomDetails'])->name('admin.plan.get-bom-details');
        Route::post('/get-process', [PlanManufaktureController::class, 'getProcess'])->name('admin.plan.get-process');
        Route::post('/get-bom-material', [PlanManufaktureController::class, 'getBomMaterial'])->name('admin.plan.get-bom-material');
        Route::post('/get-specifications', [PlanManufaktureController::class, 'getSpecifications'])->name('admin.plan.specifications');
    });
});
