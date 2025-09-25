<?php

use App\Http\Controllers\Admin\StockBahanBaku\MasterBenangController;
use App\Http\Controllers\Admin\StockBahanBaku\StockBenangController;
use App\Http\Controllers\Admin\StockBahanBaku\StockHantagController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Mobile\ActiveBillController;
use App\Http\Controllers\Api\Mobile\AuthMobileController;
use App\Http\Controllers\Api\Mobile\PembayaranPiutangController;
use App\Http\Controllers\Api\Mobile\ReturController;
use App\Http\Controllers\Api\Mobile\SalesPOApiController;
use App\Http\Controllers\Api\Mobile\StoreVisitController;
use App\Http\Controllers\Api\PlanManufaktureController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\PurchaseReturnController;
use App\Http\Controllers\Api\ReceiptManualInventoryController;
use App\Http\Controllers\Api\ReceiptOnlineController;
use App\Http\Controllers\Api\ReceiptReturnController;
use App\Http\Controllers\Api\SendManualController;
use App\Http\Controllers\Api\SendOnlineController;
use App\Http\Controllers\Api\SendReturnController;
use App\Http\Controllers\Api\SupplierProductController;
use App\Models\Akunting\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Modules\WorkOrders\Http\Controllers\WorkOrdersController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| API Mobile
|--------------------------------------------------------------------------
*/


// Public routes
Route::post('/login', [AuthMobileController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthMobileController::class, 'logout']);
    Route::post('/refresh', [AuthMobileController::class, 'refresh']);
    Route::get('/user', [AuthMobileController::class, 'user']);

    // Sales PO Routes
    Route::prefix('sales-po')->group(function () {
        // Main CRUD operations
        Route::get('/', [SalesPOApiController::class, 'index']);
        Route::post('/', [SalesPOApiController::class, 'store']);
        Route::get('/{id}', [SalesPOApiController::class, 'show']);
    });

    // Sales PO Routes
    Route::prefix('active-bills')->group(function () {
        // CRM Active Bills routes
        Route::get('/crm-active-bills', [ActiveBillController::class, 'index']);
        Route::get('/crm-active-bills/{id}', [ActiveBillController::class, 'show']);

        Route::get('/customers', [ActiveBillController::class, 'getCustomers']);
        Route::get('/customers/search', [ActiveBillController::class, 'searchCustomers']);
        Route::get('/customers/{kode_pelanggan}/invoices', [ActiveBillController::class, 'getCustomerInvoices']);
        Route::get('/invoices/{no_faktur}', [ActiveBillController::class, 'getInvoiceDetails']);

        // Payment Piutang
        Route::get('/payment-methods', [PembayaranPiutangController::class, 'getPaymentMethods']);
        Route::post('/payments', [PembayaranPiutangController::class, 'store']);
        Route::get('/customers/{kode_pelanggan}/payments', [PembayaranPiutangController::class, 'getPaymentHistory']);
        Route::get('/payments/{no_bayar}', [PembayaranPiutangController::class, 'getPaymentDetail']);
        Route::get('/customers/{kode_pelanggan}/payment-summary', [PembayaranPiutangController::class, 'getCustomerPaymentSummary']);
    });

    // Store Visit Routes
    Route::prefix('store-visit')->group(function () {
        Route::post('/check-in', [StoreVisitController::class, 'checkIn']);
        Route::post('/check-out', [StoreVisitController::class, 'checkOut']);
        Route::get('/history', [StoreVisitController::class, 'getVisitHistory']);
        // Route::get('/check-status', [StoreVisitController::class, 'checkStatus']);

        // Check current status of salesman visits
        Route::get('/check-status', [StoreVisitController::class, 'checkStatus']);

        // Get visit statistics
        Route::get('/statistics', [StoreVisitController::class, 'getStatistics']);

        // Get visit history with pagination
        Route::get('/history', [StoreVisitController::class, 'getHistory']);
    });

    // Routes baru untuk transaksi retur
    Route::prefix('returns')->group(function () {
        Route::get('/', [ReturController::class, 'index']);
        Route::post('/', [ReturController::class, 'store']);
        Route::get('/{id}', [ReturController::class, 'show']);
        Route::patch('/{id}/status', [ReturController::class, 'updateStatus']);
    });

    // Helper routes
    Route::get('/generate-faktur', [SalesPOApiController::class, 'generateFaktur']);
    Route::get('/customer', [SalesPOApiController::class, 'getCustomer']);
    Route::get('/customer/{idcust}', [SalesPOApiController::class, 'getCustomerDetail']);
    Route::get('/customer-receivables', [SalesPOApiController::class, 'getCustomerReceivables']);

    // Reference data
    Route::get('/customers', [SalesPOApiController::class, 'getCustomers']);
    Route::get('/employees', [SalesPOApiController::class, 'getEmployees']);
    Route::get('/products', [SalesPOApiController::class, 'getProducts']);
    Route::get('/jenis-barang', [SalesPOApiController::class, 'getJenisBarang']);

    // Detail Product untuk sales po
    // new version
    Route::get('/getProduct', [SalesPOApiController::class, 'getAvailableProducts']);
    Route::get('/detail/{id}', [SalesPOApiController::class, 'getProductDetail']);
    Route::get('/stock-summary', [SalesPOApiController::class, 'getStockSummary']);
    Route::get('/search-name', [SalesPOApiController::class, 'searchByName']);

    // Get customers list
    Route::get('/customers', [SalesPOApiController::class, 'getCustomers']);

    // Get warehouses list
    Route::get('/warehouses', [SalesPOApiController::class, 'getWarehouses']);

    // Validate stock before creating PO
    Route::post('/validate-stock', [SalesPOApiController::class, 'validateStock']);

    // Create new Sales PO
    Route::post('/create', [SalesPOApiController::class, 'createSalesPo']);

    // Get Sales PO list for current user
    Route::get('/list', [SalesPOApiController::class, 'getSalesPoList']);

    // Get Sales PO detail
    Route::get('/detail/{id}', [SalesPOApiController::class, 'getSalesPoDetail']);

    // Cancel Sales PO
    Route::put('/cancel/{id}', [SalesPOApiController::class, 'cancelSalesPo']);
});

Route::get('stock-benang/latest-stock', [StockBenangController::class, 'getLatestStock']);
Route::get('master-benang/search', [MasterBenangController::class, 'search']);
Route::post('/stock-benang/add-from-odb-retur', [StockBenangController::class, 'addFromOdbRetur']);

Route::get('/api/machines/available', [WorkOrdersController::class, 'getAvailableMachines'])->name('api.machines.available');
Route::get('/warna/autocomplete', [WorkOrdersController::class, 'getWarnaAutocomplete'])->name('api.warna.autocomplete');

Route::prefix('stock-hangtag')->group(function () {
    Route::get('/latest-stock', [StockHantagController::class, 'getLatestStock']);
    Route::get('/summary', [StockHantagController::class, 'getStockSummary']);
});

Route::prefix('v1')->group(function () {

    // Product Search
    Route::get('/products/search', [ProdukController::class, 'search']);
    Route::get('/products/findByBarcode/{barcode}', [ProdukController::class, 'findByBarcode']);
    Route::get('/products/getProducts', [ProdukController::class, 'getProducts']);
    Route::get('/products/getSellProducts', [ProdukController::class, 'getSellProducts']);

    // Purchase
    Route::get('/purchases/{id}/details', [PurchaseController::class, 'getDetails']);

    // Purchase
    Route::get('/purchases-return/{id}/details', [PurchaseReturnController::class, 'getDetails']);

    // penerimaan Manual
    Route::get('/receipt-manual/{id}/details', [ReceiptManualInventoryController::class, 'getDetails']);

    // penerimaan return
    Route::get('/receipt-return/{id}/details', [ReceiptReturnController::class, 'getDetails']);

    // pengiriman Manual
    Route::get('/send-manual/{id}/details', [SendManualController::class, 'getDetails']);

    // pengiriman Online
    Route::get('/send-online/{id}/details', [SendOnlineController::class, 'getDetails']);

    // penerimaan Online
    Route::get('/receipt-online/{id}/details', [ReceiptOnlineController::class, 'getDetails']);

    // pengiriman Manual
    Route::get('/send-return/{id}/details', [SendReturnController::class, 'getDetails']);

    Route::get('/plan-manufacture/{id}/details', [PlanManufaktureController::class, 'getProductionPlanDetails']);

    // Produk by supplier
    // Route::get('suppliers/{supplier}/products', [SupplierProductController::class, 'products']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/accounts/{id}/normal-balance', function ($id) {
    $account = ChartOfAccount::find($id);
    if (!$account) {
        return response()->json(['error' => 'Account not found'], 404);
    }
    return response()->json(['normal_balance' => $account->normal_balance]);
});


Route::post('/get-bom-process', function (Request $request) {
    $name = $request->name;

    // Debug: Pastikan request diterima
    Log::info("Menerima request untuk produk: " . $name);

    $processes = DB::table('m_bom_process')
        ->where('name', 'LIKE', "%$name%")
        ->get();

    $product = DB::table('t_production_plans')
        ->where('name', $name)
        ->first();

    if (!$product) {
        return response()->json(['error' => 'Produk tidak ditemukan'], 404);
    }

    return response()->json([
        'product' => $product,
        'processes' => $processes
    ]);
});
