<?php

use App\Http\Controllers\Admin\Accounting\AccountPayable\DebtPaymentController;
use App\Http\Controllers\Admin\Accounting\AccountPayable\HutangController;
use App\Http\Controllers\Admin\Accounting\AccountPayable\InputHutangController;
use App\Http\Controllers\Admin\Accounting\AccountPayable\InputPembayaranHutangController;
use App\Http\Controllers\Admin\Accounting\AccountPayable\ListPembayaranHutangController;
use App\Http\Controllers\Admin\Accounting\AkunPerkiraan\CoaCategoriController;
use App\Http\Controllers\Admin\Accounting\AkunPerkiraan\CoaController as AkunPerkiraanCoaController;
use App\Http\Controllers\Admin\Accounting\Journal\JournalController;
use App\Http\Controllers\Admin\Crm\Tagihan\ActiveBillsController;
use App\Models\Mesin\m_mc;
use Illuminate\Support\Facades\DB;
use App\Models\TypeMesin\m_mc_line;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Coa\CoaController;
use App\Http\Controllers\Merk\MerkController;
use App\Livewire\Admin\Manufacture\Pembelian;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Produk\ProdukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\BomItems\BomItemsController;
use App\Http\Controllers\Kategori\KategoriController;
use App\Http\Controllers\Suppliers\SuppliersController;
use App\Http\Controllers\TypeMesin\TypeMesinController;
use App\Http\Controllers\Admin\Master\CustomerController;
use App\Http\Controllers\BomHeaders\BomHeadersController;
use App\Http\Controllers\BomProcess\BomProcessController;
use App\Http\Controllers\PlansMesin\PlansMesinController;
use App\Http\Controllers\WorkOrderQC\WorkOrderQCController;
use App\Http\Controllers\Admin\Crm\Tagihan\ListSendController;
use App\Http\Controllers\Admin\Crm\Tagihan\PaymentVerificationController;
use App\Http\Controllers\Admin\Master\BomController;
use App\Http\Controllers\Admin\Master\EmployeeController;
use App\Http\Controllers\Admin\Master\MesinController;
use App\Http\Controllers\Admin\Master\WarehouseController;
use App\Http\Controllers\Admin\StockBahanBaku\StockBanController;
use App\Http\Controllers\Admin\StockBahanBaku\StockBenangController;
use App\Http\Controllers\Admin\StockBahanBaku\StockBenangOdbController;
use App\Http\Controllers\Admin\StockBahanBaku\StockHangerController;
use App\Http\Controllers\Admin\StockBahanBaku\StockHantagController;
use App\Http\Controllers\Admin\StockBahanBaku\StockJarumController;
use App\Http\Controllers\Admin\StockBahanBaku\StockKarungController;
use App\Http\Controllers\Admin\StockBahanBaku\StockPlastikController;
use App\Http\Controllers\Admin\StockBahanBaku\StockSolasiController;
use App\Http\Controllers\Admin\StockBahanBaku\StockStrukController;
use App\Http\Controllers\Admin\StockBahanBaku\SuggestBenangController;
use App\Http\Controllers\Bank\BankController;
use App\Http\Controllers\CoaCategory\CoaCategoryController;
use App\Http\Controllers\Debts\DebtsController;
use App\Http\Controllers\Login\LoginController;
use App\Http\Controllers\MPlanMachine\MPlanMachineController;
use App\Http\Controllers\PembayaranHutang\PembayaranHutangController;
use App\Http\Controllers\PembayaranPiutang\PembayaranPiutangController;
use App\Http\Controllers\PIC\DaftarPICController;
use App\Http\Controllers\Piutang\PiutangController;
use App\Http\Controllers\ProductionPlans\ProductionPlansController;
use App\Http\Controllers\WorkOrderSewing\WorkOrderSewingController;
use App\Http\Controllers\WorkOrderLipatan\WorkOrderLipatanController;
use App\Http\Controllers\WorkOrderPacking\WorkOrderPackingController;
use App\Http\Controllers\WorkOrderSetting\WorkOrderSettingController;
use App\Http\Controllers\ProductionDetails\ProductionDetailsController;
use App\Http\Controllers\QcMonitoring\QcMonitoringController;
use App\Http\Controllers\QrCode\QrCodeController;
use App\Http\Controllers\SettingMonitoring\SettingMonitoringController;
use App\Http\Controllers\SewingMonitoring\SewingMonitoringController;
use App\Http\Controllers\WorkOrderDetails\WorkOrderDetailsController;
use App\Http\Controllers\WorkOrderKnitting\WorkOrderKnittingController;
use App\Http\Controllers\WorkOrders\WorkOrdersController;
use FontLib\Table\Type\name;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Spatie\Permission\Contracts\Role;
use Illuminate\Support\Facades\Mail;
use Modules\PlanManufaktureB\Http\Controllers\PlanManufaktureBController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

// Tambahkan route ini di routes/web.php
Route::get('/refresh-csrf', function () {
    return response()->json([
        'token' => csrf_token(),
        'status' => 'success'
    ]);
})->name('refresh.csrf');

// web.php atau routes untuk testing
Route::get('/test-email', function () {
    try {
        Mail::raw('Test email dari Laravel', function ($message) {
            $message->to('rezkaprama2@gmail.com')
                ->subject('Test Email')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        return 'Email berhasil dikirim!';
    } catch (\Exception $e) {
        return 'Email gagal dikirim: ' . $e->getMessage();
    }
});

// Route untuk debugging email (HAPUS setelah selesai debugging)
Route::get('/debug-email-controller', [PlanManufaktureBController::class, 'testEmailFromController']);
Route::get('/debug-spk-email-template', [PlanManufaktureBController::class, 'testSpkEmailTemplate']);

Route::get('coa/print', [AkunPerkiraanCoaController::class, 'print'])->name('coa.print');
Route::get('/coa/parents-by-category', [AkunPerkiraanCoaController::class, 'getParentsByCategory'])->name('coa.get-parents-by-category');

Route::get('/keep-alive', function () {
    return response()->json(['status' => 'active']);
})->name('keep-alive');

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    // -----------------------------------------------------------------------------------------------------------------------
    // DASHBOARD
    // -----------------------------------------------------------------------------------------------------------------------

    //route dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');

    // -----------------------------------------------------------------------------------------------------------------------
    // END DASHBOARD
    // -----------------------------------------------------------------------------------------------------------------------

    // -----------------------------------------------------------------------------------------------------------------------
    // USER MANAGEMENT
    // -----------------------------------------------------------------------------------------------------------------------
    //permissions
    Route::resource('permission', PermissionController::class, [
        'except' => ['show', 'create', 'edit', 'update', 'delete'],
        'as' => 'admin'
    ]);
    Route::post('/permissions', [PermissionController::class, 'store'])->name('admin.permissions.store');
    Route::put('/permissions/{menuName}', [PermissionController::class, 'update'])->name('admin.permissions.update');

    //roles
    Route::resource('/role', RoleController::class, ['except' => ['show'], 'as' => 'admin']);
    Route::get('/role/{id}', [RoleController::class, 'show'])->name('admin.role.show');

    //users
    Route::resource('/user', UserController::class, ['except' => ['show'], 'as' => 'admin']);
    Route::post('users/pic-penagihan', [UserController::class, 'getPicPenagihan'])->name('users.getPicPenagihan');

    Route::middleware(['guest'])->group(function () {
        Route::controller(LoginController::class)->group(function () {
            Route::get('login', [LoginController::class, 'index'])->name('login.create');
            Route::post('login_proses', [LoginController::class, 'login'])->name('login.proses');
            Route::post('logout', [LoginController::class, 'logout'])->name('logout.proses');
            Route::get('lupa_password', [LoginController::class, 'lupa'])->name('lupa.password');
            Route::post('updatePassword', [LoginController::class, 'updatePassword'])->name('ubah.password');
            Route::get('login_form', [LoginController::class, 'form'])->name('login.ubah');
            Route::post('login_lupa', [LoginController::class, 'lupa'])->name('login.update');
        });
    });
    // -----------------------------------------------------------------------------------------------------------------------
    // END USER MANAGEMENT
    // -----------------------------------------------------------------------------------------------------------------------
    //Produk


    // -----------------------------------------------------------------------------------------------------------------------
    // MANUFAKTURE
    // -----------------------------------------------------------------------------------------------------------------------

    //REKAP QC MONITORING
    Route::prefix('qc-monitoring')->name('qc-monitoring.')->group(function () {
        Route::get('/', [QcMonitoringController::class, 'index'])->name('index');
        Route::get('/create', [QcMonitoringController::class, 'create'])->name('create');
        Route::post('/', [QcMonitoringController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [QcMonitoringController::class, 'edit'])->name('edit');
        Route::put('/{id}', [QcMonitoringController::class, 'update'])->name('update');
        Route::delete('/{id}', [QcMonitoringController::class, 'destroy'])->name('destroy');
        Route::get('/print', [QcMonitoringController::class, 'printReport'])->name('print');
        Route::get('/daily-data', [QcMonitoringController::class, 'getDailyData'])->name('daily-data');
    });

    //REKAP SEWING MONITORING
    Route::prefix('sewing-monitoring')->name('sewing-monitoring.')->group(function () {
        Route::get('/', [SewingMonitoringController::class, 'index'])->name('index');
        Route::get('/create', [SewingMonitoringController::class, 'create'])->name('create');
        Route::post('/', [SewingMonitoringController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [SewingMonitoringController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SewingMonitoringController::class, 'update'])->name('update');
        Route::delete('/{id}', [SewingMonitoringController::class, 'destroy'])->name('destroy');
        // Route::get('/print', [SewingMonitoringController::class, 'printReport'])->name('print');
        Route::get('/print', [SewingMonitoringController::class, 'print'])->name('print');


        // Route::resource('/', SewingMonitoringController::class);
        // Route::get('/print', [SewingMonitoringController::class, 'print'])->name('print');
    });

    Route::prefix('setting-monitoring')->name('setting-monitoring.')->group(function () {
        Route::get('/', [SettingMonitoringController::class, 'index'])->name('index');
        Route::get('/create', [SettingMonitoringController::class, 'create'])->name('create');
        Route::post('/', [SettingMonitoringController::class, 'store'])->name('store');
        Route::get('/{rekapMonitoring}/edit', [SettingMonitoringController::class, 'edit'])->name('edit');
        Route::put('/{rekapMonitoring}', [SettingMonitoringController::class, 'update'])->name('update');
        Route::delete('/{rekapMonitoring}', [SettingMonitoringController::class, 'destroy'])->name('destroy');
        Route::get('/print', [SettingMonitoringController::class, 'print'])->name('print');
    });

    Route::prefix('stock-benang')->name('stock-benang.')->group(function () {
        // Index, Create, Store
        Route::get('/', [StockBenangController::class, 'index'])->name('index');
        Route::get('/create', [StockBenangController::class, 'create'])->name('create');
        Route::post('/', [StockBenangController::class, 'store'])->name('store');
        Route::put('/update-min-stock/{id}', [StockBenangController::class, 'updateMinStock'])->name('update-min-stock');

        Route::post('/admin/stock-benang/add-from-odb-retur', [StockBenangController::class, 'addFromOdbRetur'])->name('stock-benang.add-from-odb-retur');

        // Show, Edit, Update, Delete
        Route::get('/{id}', [StockBenangController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockBenangController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockBenangController::class, 'update'])->name('update');
        Route::delete('/{id}', [StockBenangController::class, 'destroy'])->name('destroy');

        // Additional routes
        Route::patch('/{id}/finalize', [StockBenangController::class, 'finalize'])->name('finalize');
        Route::get('/{id}/print', [StockBenangController::class, 'print'])->name('print');
        Route::get('/{id}/export', [StockBenangController::class, 'export'])->name('export');
    });

    Route::prefix('stock-benang-odb')->name('stock-benang-odb.')->group(function () {
        // Index, Create, Store
        Route::get('/', [StockBenangOdbController::class, 'index'])->name('index');
        Route::get('/create', [StockBenangOdbController::class, 'create'])->name('create');
        Route::post('/', [StockBenangOdbController::class, 'store'])->name('store');
        Route::put('/update-min-stock/{id}', [StockBenangOdbController::class, 'updateMinStock'])->name('update-min-stock');

        // Show, Edit, Update, Delete
        Route::get('/{id}', [StockBenangOdbController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockBenangOdbController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockBenangOdbController::class, 'update'])->name('update');
        Route::delete('/{id}', [StockBenangOdbController::class, 'destroy'])->name('destroy');

        // Additional routes
        Route::patch('/{id}/finalize', [StockBenangOdbController::class, 'finalize'])->name('finalize');
        Route::get('/{id}/print', [StockBenangOdbController::class, 'print'])->name('print');
        Route::get('/{id}/export', [StockBenangOdbController::class, 'export'])->name('export');
    });

    Route::prefix('stock-hanger')->name('stock-hanger.')->group(function () {
        Route::get('/', [StockHangerController::class, 'index'])->name('index');
        Route::get('/create', [StockHangerController::class, 'create'])->name('create');
        Route::post('/', [StockHangerController::class, 'store'])->name('store');
        Route::get('/{id}', [StockHangerController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockHangerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockHangerController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockHangerController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockHangerController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockHangerController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-hangtag')->name('stock-hangtag.')->group(function () {
        Route::get('/', [StockHantagController::class, 'index'])->name('index');
        Route::get('/create', [StockHantagController::class, 'create'])->name('create');
        Route::post('/', [StockHantagController::class, 'store'])->name('store');
        Route::get('/{id}', [StockHantagController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockHantagController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockHantagController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockHantagController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockHantagController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockHantagController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-ban')->name('stock-ban.')->group(function () {
        Route::get('/', [StockBanController::class, 'index'])->name('index');
        Route::get('/create', [StockBanController::class, 'create'])->name('create');
        Route::post('/', [StockBanController::class, 'store'])->name('store');
        Route::get('/{id}', [StockBanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockBanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockBanController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockBanController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockBanController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockBanController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-karung')->name('stock-karung.')->group(function () {
        Route::get('/', [StockKarungController::class, 'index'])->name('index');
        Route::get('/create', [StockKarungController::class, 'create'])->name('create');
        Route::post('/', [StockKarungController::class, 'store'])->name('store');
        Route::get('/{id}', [StockKarungController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockKarungController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockKarungController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockKarungController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockKarungController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockKarungController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-solasi')->name('stock-solasi.')->group(function () {
        Route::get('/', [StockSolasiController::class, 'index'])->name('index');
        Route::get('/create', [StockSolasiController::class, 'create'])->name('create');
        Route::post('/', [StockSolasiController::class, 'store'])->name('store');
        Route::get('/{id}', [StockSolasiController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockSolasiController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockSolasiController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockSolasiController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockSolasiController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockSolasiController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-struk')->name('stock-struk.')->group(function () {
        Route::get('/', [StockStrukController::class, 'index'])->name('index');
        Route::get('/create', [StockStrukController::class, 'create'])->name('create');
        Route::post('/', [StockStrukController::class, 'store'])->name('store');
        Route::get('/{id}', [StockStrukController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockStrukController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockStrukController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockStrukController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockStrukController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockStrukController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-plastik')->name('stock-plastik.')->group(function () {
        Route::get('/', [StockPlastikController::class, 'index'])->name('index');
        Route::get('/create', [StockPlastikController::class, 'create'])->name('create');
        Route::post('/', [StockPlastikController::class, 'store'])->name('store');
        Route::get('/{id}', [StockPlastikController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockPlastikController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockPlastikController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockPlastikController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockPlastikController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockPlastikController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('stock-jarum')->name('stock-jarum.')->group(function () {
        Route::get('/', [StockJarumController::class, 'index'])->name('index');
        Route::get('/create', [StockJarumController::class, 'create'])->name('create');
        Route::post('/', [StockJarumController::class, 'store'])->name('store');
        Route::get('/{id}', [StockJarumController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockJarumController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockJarumController::class, 'update'])->name('update');
        Route::patch('/{id}/finalize', [StockJarumController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}', [StockJarumController::class, 'destroy'])->name('destroy');
        Route::put('/update-min-stock/{id}', [StockJarumController::class, 'updateMinStock'])->name('update-min-stock');
    });

    Route::prefix('suggest-benang')->name('suggest-benang.')->group(function () {
        Route::get('/', [SuggestBenangController::class, 'index'])->name('index');
        Route::get('/suggestions', [SuggestBenangController::class, 'getAllSuggestions'])->name('suggestions');
        Route::get('/suggest-artikel/{benangId}', [SuggestBenangController::class, 'suggestArtikel'])->name('suggest-artikel');
        Route::get('/debug-template/{table?}', [SuggestBenangController::class, 'debugTemplate']);
        Route::get('/test-matching', [SuggestBenangController::class, 'testMatching']);
    });

    // END MANUFAKTURE
    // -----------------------------------------------------------------------------------------------------------------------
    // -----------------------------------------------------------------------------------------------------------------------
    Route::controller(ProdukController::class)->group(function () {
        Route::get('/produk_create', [ProdukController::class, 'index'])->name('produk.create');
        Route::get('/produk_show', [ProdukController::class, 'show'])->name('produk.detail');
        Route::post('/produk_save', [ProdukController::class, 'store'])->name('produk.simpan');
        Route::get('/produk_edit/{id_product}', [ProdukController::class, 'edit'])->name('produk.edit');
        Route::post('/produk_update/{id_product}', [ProdukController::class, 'update'])->name('produk.ubah');
        Route::get('/produk_delete/{id_product}', [ProdukController::class, 'destroy'])->name('produk.hapus');
        Route::get('/produk_cari', [ProdukController::class, 'cari'])->name('produk.pencarian');
        Route::get('/getProductData/{productId}', [ProdukController::class, 'getProductData']);
    });
    //

    //Kategori
    Route::controller(KategoriController::class)->group(function () {
        Route::get('/kategori_create', [KategoriController::class, 'index'])->name('kategori.create');
        Route::get('/kategori_show', [KategoriController::class, 'show'])->name('kategori.detail');
        Route::post('/kategori_save', [KategoriController::class, 'store'])->name('kategori.simpan');
        Route::get('/kategori_edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
        Route::post('/kategori_update/{id}', [KategoriController::class, 'update'])->name('kategori.ubah');
        Route::get('/kategori_delete/{id}', [KategoriController::class, 'destroy'])->name('kategori.hapus');
    });
    //

    //Merk
    Route::controller(MerkController::class)->group(function () {
        Route::get('/merk_create', [MerkController::class, 'index'])->name('merk.create');
        Route::get('/merk_show', [MerkController::class, 'show'])->name('merk.detail');
        Route::post('/merk_save', [MerkController::class, 'store'])->name('merk.simpan');
        Route::get('/merk_edit/{id}', [MerkController::class, 'edit'])->name('merk.edit');
        Route::post('/merk_update/{id}', [MerkController::class, 'update'])->name('merk.ubah');
        Route::get('/merk_delete/{id}', [MerkController::class, 'destroy'])->name('merk.hapus');
    });

    //Coa
    Route::controller(CoaController::class)->group(function () {
        // Route::get('/coa_create', [CoaController::class, 'index'])->name('coa.create');
        Route::get('/coa_show', [CoaController::class, 'show'])->name('coa.detail');
        Route::post('/coa_save', [CoaController::class, 'store'])->name('coa.simpan');
        // Route::get('/coa_edit/{id_coa}', [CoaController::class, 'edit'])->name('coa.edit');
        Route::post('/coa_update/{id_coa}', [CoaController::class, 'update'])->name('coa.ubah');
        Route::get('/coa_delete/{id_coa}', [CoaController::class, 'destroy'])->name('coa.hapus');
    });


    //Coa Category
    Route::controller(CoaCategoryController::class)->group(function () {
        Route::get('/coacategory_create', [CoaCategoryController::class, 'index'])->name('coacategory.create');
        Route::get('/coacategory_show', [CoaCategoryController::class, 'show'])->name('coacategory.detail');
        Route::post('/coacategory_save', [CoaCategoryController::class, 'store'])->name('coacategory.simpan');
        Route::get('/coacategory_edit/{id_coa_category}', [CoaCategoryController::class, 'edit'])->name('coacategory.edit');
        Route::post('/coacategory_update/{id_coa_category}', [CoaCategoryController::class, 'update'])->name('coacategory.ubah');
        Route::get('/coacategory_delete/{id_coa_category}', [CoaCategoryController::class, 'destroy'])->name('coacategory.hapus');
    });

    //Suppliers
    Route::controller(SuppliersController::class)->group(function () {
        Route::get('/suppliers_create', [SuppliersController::class, 'index'])->name('suppliers.create');
        Route::get('/suppliers_show', [SuppliersController::class, 'show'])->name('suppliers.detail');
        Route::post('/suppliers_save', [SuppliersController::class, 'store'])->name('suppliers.simpan');
        Route::get('/suppliers_edit/{id}', [SuppliersController::class, 'edit'])->name('suppliers.edit');
        Route::post('/suppliers_update/{id}', [SuppliersController::class, 'update'])->name('suppliers.ubah');
        Route::get('/suppliers_delete/{id}', [SuppliersController::class, 'destroy'])->name('suppliers.hapus');
    });

    //Production
    Route::controller(ProductionPlansController::class)->group(function () {
        Route::get('/production_create', [ProductionPlansController::class, 'index'])->name('production.create');
        Route::get('/production_show', [ProductionPlansController::class, 'show'])->name('production.detail');
        Route::post('/production_save', [ProductionPlansController::class, 'store'])->name('production.simpan');
        Route::get('/production_materials', [ProductionPlansController::class, 'materials'])->name('production.materials');
        Route::get('/production_table', [ProductionPlansController::class, 'table'])->name('production.table');
        Route::get('/production_js', [ProductionPlansController::class, 'javascript'])->name('production.js');
        Route::get('/production_css', [ProductionPlansController::class, 'style'])->name('production.css');
        Route::get('/production_mesin', [ProductionPlansController::class, 'mesin'])->name('production.mesin');
        Route::get('/production-data/{name}', [ProductionPlansController::class, 'getProductData']);
        Route::get('/production_workorder', [ProductionPlansController::class, 'workOrder'])->name('production.workorder');
        Route::get('/production_spesifikasi', [ProductionPlansController::class, 'spesifikasi'])->name('production.spesifikasi');
        Route::get('/production_bahanbaku', [ProductionPlansController::class, 'bahanBaku'])->name('production.bahanbaku');
        Route::post('/production_notes', [ProductionPlansController::class, 'notes'])->name('production.notes');
        Route::post('/production_input', [ProductionPlansController::class, 'inputProduction'])->name('production.input');
        Route::post('/get-bom-details', [ProductionPlansController::class, 'getBomDetails']);
        Route::get('/getBomProcess/{id}', [ProductionPlansController::class, 'getBomProcess']);
        Route::get('/getBomItems/{id}', [ProductionPlansController::class, 'getBomItems']);
        Route::get('/getData', [ProductionPlansController::class, 'getData']);

        Route::get('/get-product-details', [ProductionPlansController::class, 'getProductDetails'])->name('getProductDetails');
        Route::get('/get-product-data/{id}', [ProductionPlansController::class, 'getProductData']);
    });

    Route::controller(ProductionDetailsController::class)->group(function () {
        Route::get('/details_create', [ProductionDetailsController::class, 'index'])->name('details.create');
        Route::post('/details_save', [ProductionDetailsController::class, 'store'])->name('details.simpan');
    });


    Route::controller(WorkOrdersController::class)->group(function () {
        Route::get('/work-orders', [WorkOrdersController::class, 'index'])->name('workOrders.index');
        Route::get('/workorders_show', [WorkOrdersController::class, 'show'])->name('workorders.detail');
        Route::post('/workorders_save', [WorkOrdersController::class, 'store'])->name('workorders.simpan');
        Route::get('/work-order/{id}', [WorkOrdersController::class, 'tampil'])->name('workOrder.show');
        Route::get('/workorder_hitung', [WorkOrdersController::class, 'hitung'])->name('workdorder.jumlah');
        Route::post('/work-orders/update-totals', [WorkOrdersController::class, 'updateTotals'])->name('work_orders.update_totals');
    });

    Route::controller(WorkOrderKnittingController::class)->group(function () {
        Route::post('/knitting_input', [WorkOrderKnittingController::class, 'inputPerencanaan'])->name('knitting.input');
        Route::get('/knitting_perencanaan/{id}', [WorkOrderKnittingController::class, 'editPerencanaan'])->name('knitting.perencanaan');
        Route::get('/knitting_create', [WorkOrderKnittingController::class, 'index'])->name('knitting.create');
        Route::get('/knitting_tambah', [WorkOrderKnittingController::class, 'tambahPerencanaan'])->name('knitting.tambah');
        Route::get('/knitting_sisa', [WorkOrderKnittingController::class, 'sisa'])->name('knitting.hasil');
        Route::get('/knitting_show', [WorkOrderKnittingController::class, 'show'])->name('knitting.detail');
        Route::post('/knitting_store', [WorkOrderKnittingController::class, 'store'])->name('knitting.simpan');
        Route::get('/knitting_update/{id}', [WorkOrderKnittingController::class, 'updateKnitting'])->name('update.knitting');
        Route::post('/knitting_update/{id}', [WorkOrderKnittingController::class, 'updateKnittingStatus'])->name('knitting.ubah');
        Route::get('/knitting_edit/{id}', [WorkOrderKnittingController::class, 'edit'])->name('knitting.edit');
        Route::get('/knitting/ubah/{id}', [WorkOrderKnittingController::class, 'ubah'])->name('knitting.show');
        Route::get('workorders_barcode', [WorkOrdersController::class, 'qrCode'])->name('workorders.barcode');
        Route::get('/knitting/getAdditionalMachines', [WorkOrderKnittingController::class, 'getAdditionalMachines'])->name('knitting.getAdditionalMachines');
        // Route::get('/workorder/qrcode/{code}', [WorkOrdersController::class, 'generateQrCode'])->name('workorder.qrcode');
        Route::get('/qrcode/{code}', function ($code) {
            return response(QrCode::format('png')->size(200)->generate($code))
                ->header('Content-Type', 'image/png');
        })->name('workorder.qrcode');
        Route::get('/knitting_sisa', [WorkOrderKnittingController::class, 'sisa'])->name('knitting.sisa');
        Route::get('/hitung-selisih', [WorkOrderKnittingController::class, 'hitungSelisih']);
        Route::get('/hitung_pengurangan', [WorkOrderKnittingController::class, 'hitung'])->name('knitting.hitung');
        Route::get('/knitting_machine', [WorkOrderKnittingController::class, 'machine'])->name('knitting.machine');
        Route::get('/knitting_size/{id}', [WorkOrderKnittingController::class, 'size'])->name('knitting.ukuran');
        Route::get('/knitting_perencanaanKnitting', [WorkOrderKnittingController::class, 'perencanaanKnitting'])->name('knitting.size');
        Route::get('/knitting_namaProduk', [WorkOrderKnittingController::class, 'namaProduk'])->name('knitting.produk');
        Route::get('/knitting_perbaharui/{id}', [WorkOrderKnittingController::class, 'perbaharui'])->name('knitting.perbaharui');
        Route::get('/admin/knitting/get-perencanaan', [WorkOrderKnittingController::class, 'getPerencanaan'])->name('knitting.getPerencanaan');
        Route::post('/knitting_proses', [WorkOrderKnittingController::class, 'prosesPerbaharui'])->name('knitting.proses');
        Route::get('/knitting_view/{id}', [WorkOrderKnittingController::class, 'view'])->name('knitting.view');
    });

    Route::controller(WorkOrderDetailsController::class)->group(function () {
        Route::get('workorderdetails_create', [WorkOrderDetailsController::class, 'index'])->name('workorderdetails.create');
        Route::post('workrorderdetails_save', [WorkOrderDetailsController::class, 'store'])->name('workorderdetails.save');
        Route::get('workorderdetails_show', [WorkOrderDetailsController::class, 'detail'])->name('workorderdetails.detail');
        Route::get('workorderdetails_edit/{id}', [WorkOrderDetailsController::class, 'edit'])->name('workorderdetails.edit');
        Route::post('workorderdetails_update/{id}', [WorkOrderDetailsController::class, 'update'])->name('workorderdetails.ubah');
        Route::get('workorderdetails_delete/{id}', [WorkOrderDetailsController::class, 'destroy'])->name('workorderdetails.hapus');
    });

    Route::controller(WorkOrderQCController::class)->group(function () {
        Route::post('/qc_input', [WorkOrderQCController::class, 'inputPerencanaan'])->name('qc.input');
        Route::get('/qc_perencanaan/{id}', [WorkOrderQCController::class, 'editPerencanaan'])->name('qc.perencanaan');
        Route::get('/qc_show', [WorkOrderQCController::class, 'show'])->name('qc.detail');
        Route::get('/qc_edit/{id}', [WorkOrderQCController::class, 'edit'])->name('qc.edit');
        Route::post('/qc_store', [WorkOrderQCController::class, 'store'])->name('qc.simpan');
        Route::get('/update-knitting/{id}', [WorkOrderQcController::class, 'updateKnittingStatus'])->name('update.knittingStatus');
        Route::post('/qc_update/{id}', [WorkOrderQCController::class, 'updateQcStatus'])->name('qc.ubah');
        Route::get('/qc_ukuran/{id}', [WorkOrderQCController::class, 'size'])->name('qc.ukuran');
        Route::get('/qc_perbaharui/{id}', [WorkOrderQCController::class, 'perbaharui'])->name('qc.perbaharui');
        Route::post('/qc_proses', [WorkOrderQCController::class, 'prosesPerbaharui'])->name('qc.proses');
        Route::get('/qc_view/{id}', [WorkOrderQCController::class, 'view'])->name('qc.view');
        Route::get('/qc/getAdditionalMachines', [WorkOrderQCController::class, 'getAdditionalMachines'])->name('qc.getAdditionalMachines');
        Route::get('/admin/qc/get-perencanaan', [WorkOrderQCController::class, 'getPerencanaan'])->name('qc.getPerencanaan');
    });

    Route::controller(WorkOrderSewingController::class)->group(function () {
        Route::post('/sewing_input', [WorkOrderSewingController::class, 'inputPerencanaan'])->name('sewing.input');
        Route::get('/sewing_perencanaan/{id}', [WorkOrderSewingController::class, 'editPerencanaan'])->name('sewing.perencanaan');
        Route::get('/sewing_show', [WorkOrderSewingController::class, 'show'])->name('sewing.detail');
        Route::get('/sewing_edit/{id}', [WorkOrderSewingController::class, 'edit'])->name('sewing.edit');
        Route::post('/sewing/store', [WorkOrderSewingController::class, 'store'])->name('sewing.simpan');
        Route::get('/update-sewing/{id}', [WorkOrderSewingController::class, 'updateQcStatus'])->name('update.sewing');
        Route::get('/sewing_perencanaan/{id}', [WorkOrderSewingController::class, 'editPerencanaan'])->name('sewing.perencanaan');
        Route::get('/sewing_perbaharui/{id}', [WorkOrderSewingController::class, 'perbaharui'])->name('sewing.perbaharui');
        Route::post('/sewing_proses', [WorkOrderSewingController::class, 'prosesPerbaharui'])->name('sewing.proses');
        Route::get('/sewing_view/{id}', [WorkOrderSewingController::class, 'view'])->name('sewing.view');
        Route::get('/sewing/getAdditionalMachines', [WorkOrderSewingController::class, 'getAdditionalMachines'])->name('sewing.getAdditionalMachines');
        Route::get('/admin/sewing/get-perencanaan', [WorkOrderSewingController::class, 'getPerencanaan'])->name('sewing.getPerencanaan');
    });

    Route::controller(WorkOrderSettingController::class)->group(function () {
        Route::post('/setting_input', [WorkOrderSettingController::class, 'inputPerencanaan'])->name('setting.input');
        Route::get('/setting_perencanaan/{id}', [WorkOrderSettingController::class, 'editPerencanaan'])->name('setting.perencanaan');
        Route::get('/setting_show', [WorkOrderSettingController::class, 'show'])->name('setting.detail');
        Route::get('/setting_edit/{id}', [WorkOrderSettingController::class, 'edit'])->name('setting.edit');
        Route::post('/setting/store', [WorkOrderSettingController::class, 'store'])->name('setting.simpan');
        Route::get('/update-sewing/{id}', [WorkOrderSettingController::class, 'updateSewingStatus'])->name('update.sewing');
        Route::get('/setting_perbaharui/{id}', [WorkOrderSettingController::class, 'perbaharui'])->name('setting.perbaharui');
        Route::post('/setting_proses', [WorkOrderSettingController::class, 'prosesPerbaharui'])->name('setting.proses');
        Route::get('/setting_view/{id}', [WorkOrderSettingController::class, 'view'])->name('setting.view');
        Route::get('/setting/getAdditionalMachines', [WorkOrderSettingController::class, 'getAdditionalMachines'])->name('setting.getAdditionalMachines');
        Route::get('/admin/setting/get-perencanaan', [WorkOrderSettingController::class, 'getPerencanaan'])->name('setting.getPerencanaan');
    });

    Route::controller(WorkOrderLipatanController::class)->group(function () {
        Route::post('/lipatan_input', [WorkOrderLipatanController::class, 'inputPerencanaan'])->name('lipatan.input');
        Route::get('/lipatan_perencanaan/{id}', [WorkOrderLipatanController::class, 'editPerencanaan'])->name('lipatan.perencanaan');
        Route::get('/lipatan_show', [WorkOrderLipatanController::class, 'show'])->name('lipatan.detail');
        Route::get('/lipatan_edit/{id}', [WorkOrderLipatanController::class, 'edit'])->name('lipatan.edit');
        Route::post('/lipatan/store', [WorkOrderLipatanController::class, 'store'])->name('lipatan.simpan');
        Route::get('/update-setting/{id}', [WorkOrderLipatanController::class, 'updateSettingStatus'])->name('update.setting');
        Route::get('/lipatan_perbaharui/{id}', [WorkOrderLipatanController::class, 'perbaharui'])->name('lipatan.perbaharui');
        Route::post('/lipatan_proses', [WorkOrderLipatanController::class, 'prosesPerbaharui'])->name('lipatan.proses');
        Route::get('/lipatan_view/{id}', [WorkOrderLipatanController::class, 'view'])->name('lipatan.view');
        Route::get('/lipatan/getAdditionalMachines', [WorkOrderLipatanController::class, 'getAdditionalMachines'])->name('lipatan.getAdditionalMachines');
        Route::get('/admin/lipatan/get-perencanaan', [WorkOrderLipatanController::class, 'getPerencanaan'])->name('lipatan.getPerencanaan');
    });

    Route::controller(WorkOrderPackingController::class)->group(function () {
        Route::post('/packing_input', [WorkOrderPackingController::class, 'inputPerencanaan'])->name('packing.input');
        Route::get('/packing_perencanaan/{id}', [WorkOrderPackingController::class, 'editPerencanaan'])->name('packing.perencanaan');
        Route::get('/packing_show', [WorkOrderPackingController::class, 'show'])->name('packing.detail');
        Route::get('/packing_edit/{id}', [WorkOrderPackingController::class, 'edit'])->name('packing.edit');
        Route::post('/packing/store', [WorkOrderPackingController::class, 'store'])->name('packing.simpan');
        Route::get('/update-lipatan/{id}', [WorkOrderPackingController::class, 'updateLipatanStatus'])->name('update.lipatan');
        Route::get('/packing_perbaharui/{id}', [WorkOrderPackingController::class, 'perbaharui'])->name('packing.perbaharui');
        Route::post('/packing_proses', [WorkOrderPackingController::class, 'prosesPerbaharui'])->name('packing.proses');
        Route::get('/packing_view/{id}', [WorkOrderPackingController::class, 'view'])->name('packing.view');
        Route::get('/packing/getAdditionalMachines', [WorkOrderPackingController::class, 'getAdditionalMachines'])->name('packing.getAdditionalMachines');
        Route::get('/admin/packing/get-perencanaan', [WorkOrderPackingController::class, 'getPerencanaan'])->name('packing.getPerencanaan');
    });

    Route::controller(DaftarPICController::class)->group(function () {
        Route::get('pic', [DaftarPICController::class, 'index'])->name('pic.index');
        Route::get('pic_show', [DaftarPICController::class, 'show'])->name('pic.detail');
    });

    Route::controller(DebtsController::class)->group(function () {
        Route::get('debts_show', [DebtsController::class, 'show'])->name('debts.detail');
    });

    Route::controller(PiutangController::class)->group(function () {
        Route::get('piutang_show', [PiutangController::class, 'show'])->name('piutang.detail');
    });

    Route::controller(PembayaranHutangController::class)->group(function () {
        Route::get('pembayaranhutang_index', [PembayaranHutangController::class, 'index'])->name('pembayaranhutang.index');
        Route::get('pembayaranhutang_create', [PembayaranHutangController::class, 'create'])->name('pembayaranhutang.create');
        Route::post('pembayaranhutang_save', [PembayaranHutangController::class, 'store'])->name('pembayaranhutang.simpan');
        Route::get('pembayaranhutang_show', [PembayaranHutangController::class, 'show'])->name('pembayaranhutang.detail');
        Route::get('pembayaranhutang_edit/{id}', [PembayaranHutangController::class, 'edit'])->name('pembayaranhutang.edit');
        Route::get('pembayaranhutang_tampil/{id}', [PembayaranHutangController::class, 'tampil'])->name('pembayaranhutang.tampil');
        Route::post('pembayaranhutang_update/{id}', [PembayaranHutangController::class, 'update'])->name('pembayaranhutang.ubah');
        Route::delete('pembayaranhutang_delete/{id}', [PembayaranHutangController::class, 'destroy'])->name('pembayaranhutang.hapus');
        Route::post('pembayaranhutang_export', [PembayaranHutangController::class, 'export'])->name('pembayaranhutang.export');
        Route::post('pembayaranhutang_search', [PembayaranHutangController::class, 'searchPiutangs'])->name('pembayaranhutang.piutangs');
    });

    Route::controller(PembayaranPiutangController::class)->group(function () {
        Route::get('pembayaranpiutang_index', [PembayaranPiutangController::class, 'index'])->name('pembayaranpiutang.index');
        Route::post('pembayaranpiutang_save', [PembayaranPiutangController::class, 'store'])->name('pembayaranpiutang.simpan');
        Route::get('pembayaranpiutang_show', [PembayaranPiutangController::class, 'show'])->name('pembayaranpiutang.detail');
        Route::get('pembayaranpiutang_edit/{id}', [PembayaranPiutangController::class, 'edit'])->name('pembayaranpiutang.edit');
        Route::get('pembayaranpiutang_tampil/{id}', [PembayaranPiutangController::class, 'tampil'])->name('pembayaranpiutang.lihat');
        Route::post('pembayaranpiutang_update/{id}', [PembayaranPiutangController::class, 'update'])->name('pembayaranpiutang.ubah');
        Route::get('pembayaranpiutang_delete/{id}', [PembayaranPiutangController::class, 'destroy'])->name('pembayaranpiutang.hapus');
        Route::get('pembayaranpiutang_dataPiutang', [PembayaranPiutangController::class, 'dataPiutang'])->name('pembayaranpiutang.datapiutang');
        Route::get('pembayaranpiutang_getPiutang', [PembayaranPiutangController::class, 'getPiutang'])->name('pembayaranpiutang.getpiutang');
        // Route::get('/pembayaranpiutang/getdata', [App\Http\Controllers\PembayaranPiutangController::class, 'getData'])->name('pembayaranpiutang.getdata');

    });


    Route::controller(BankController::class)->group(function () {
        Route::get('bank_create', [BankController::class, 'index'])->name('bank.create');
        Route::get('bank_show', [BankController::class, 'show'])->name('bank.detail');
        Route::post('bank_save', [BankController::class, 'store'])->name('bank.simpan');
        Route::get('bank_edit/{id}', [BankController::class, 'edit'])->name('bank.edit');
        Route::get('bank_tampil/{id}', [BankController::class, 'tampil'])->name('bank.lihat');
        Route::post('bank_update/{id}', [BankController::class, 'update'])->name('bank.ubah');
        Route::delete('bank_delete/{id}', [BankController::class, 'destroy'])->name('bank.hapus');
    });

    Route::controller(MPlanMachineController::class)->group(function () {
        Route::get('/planmachine_create', [MPlanMachineController::class, 'index'])->name('planmachine.create');
        Route::post('/plan-machine-assignments/update', [MPlanMachineController::class, 'update'])->name('plan_machine_assignments.update');
    });

    Route::controller(BomItemsController::class)->group(function () {
        Route::get('items_create', [BomItemsController::class, 'index'])->name('items.create');
        Route::get('/get-bom-items/{productId}', [BomItemsController::class, 'getBomItems']);
    });

    Route::controller(BomProcessController::class)->group(function () {
        Route::get('process_create', [BomProcessController::class, 'index'])->name('process.create');
        Route::post('/get-bom-process', [BomProcessController::class, 'getBomProcess']);
    });

    Route::controller(BomHeadersController::class)->group(function () {
        Route::get('headers_create', [BomHeadersController::class, 'index'])->name('headers.create');
    });

    //Route::controller(QrCodeController::class)->group(function(){
    //  Route::get('/qrcode/{id}', [QrCodeController::class, 'generateQrCode']);
    //});
    // CRM

    // -----------------------------------------------------------------------------------------------------------------------
    //TAGIHAN LIST SEND
    Route::resource('/listSend', ListSendController::class, ['except' => ['show'], 'as' => 'admin']);
    Route::get('listSend-data', [ListSendController::class, 'getData'])->name('admin.listSend.data');

    //ACTIVE BILLS
    Route::resource('/activeBills', ActiveBillsController::class);
    // Route::resource('active-bills', 'ActiveBillsController');
    // Route::get('activeBills-data', [ActiveBillsController::class, 'getData'])->name('admin.activeBills.data');

    // New routes for hierarchical filtering
    Route::post('/branches/by-regional', [ActiveBillsController::class, 'getBranchesByRegional'])->name('admin.branches.byRegional');
    Route::post('/rayons/by-branch', [ActiveBillsController::class, 'getRayonsByBranch'])->name('admin.rayons.byBranch');

    // Alternative route if using regional name
    Route::post('/branches/by-regional-name', [ActiveBillsController::class, 'getBranchesByRegionalName'])->name('admin.branches.byRegionalName');

    //VERIFIKASI PAYMENT PIUTANG
    // Route::prefix('payment/verification')->name('payment.verification.')->middleware(['auth'])->group(function () {
    // Route::get('/', [PaymentVerificationController::class, 'index'])->name('index');        
    // Route::get('/data', [PaymentVerificationController::class, 'data'])->name('data');        
    // Route::get('/create', [PaymentVerificationController::class, 'create'])->name('create');        
    // Route::post('/store', [PaymentVerificationController::class, 'store'])->name('store');        
    // Route::get('/{id}', [PaymentVerificationController::class, 'show'])->name('show');        
    // Route::get('/{id}/edit', [PaymentVerificationController::class, 'edit'])->name('edit');        
    // Route::put('/{id}', [PaymentVerificationController::class, 'update'])->name('update');        
    // Route::delete('/{id}', [PaymentVerificationController::class, 'destroy'])->name('destroy');        
    // Route::post('/{id}/verify', [PaymentVerificationController::class, 'verify'])->name('verify');        
    // Route::post('/{id}/reject', [PaymentVerificationController::class, 'reject'])->name('reject');
    // });
    // Route::resource('/payment-verification', PaymentVerificationController::class);
    Route::resource('/payment-verification', PaymentVerificationController::class);
    // Route::get('/payment-verification/{id}', [PaymentVerificationController::class, 'show'])->name('payment-verification.show');
    Route::post('payment-verification/{id}/verify', [PaymentVerificationController::class, 'verify'])->name('payment-verification.verify');
    Route::post('payment-verification/{id}/reject', [PaymentVerificationController::class, 'reject'])->name('payment-verification.reject');
    Route::post('payment-verification//{id}/update-total', [PaymentVerificationController::class, 'updateTotal'])->name('payment-verification.updateTotal');

    // Route::get('/payment-verification/{id}', [PaymentVerificationController::class, 'getPaymentDetails'])->name('payment-verification.getPaymentDetails');
    Route::get('/payment-verification/details/{noBayar}', [PaymentVerificationController::class, 'getPaymentDetails'])->name('payment-verification.getPaymentDetails')->where('noBayar', '.*');
    // -----------------------------------------------------------------------------------------------------------------------
    // END CRM
    // -----------------------------------------------------------------------------------------------------------------------


    // -----------------------------------------------------------------------------------------------------------------------
    // MASTER
    // -----------------------------------------------------------------------------------------------------------------------

    //customer
    Route::resource('/customer', CustomerController::class, ['except' => ['show'], 'as' => 'admin']);
    Route::get('customers-data', [CustomerController::class, 'getData'])->name('admin.customer.data');
    Route::post('/get-customer-detail', [CustomerController::class, 'getCustomerDetail'])->name('admin.customers.get');

    // BOM
    Route::get('/bills-of-materials', [BomController::class, 'index'])->name('admin.bom.index');
    Route::post('/bills-of-materials/import', [BomController::class, 'import'])->name('admin.bom.import');
    Route::get('bom-data', [BomController::class, 'getData'])->name('admin.bom.data');

    Route::get('/bills-of-materials/template/download', [BomController::class, 'downloadTemplate'])->name('admin.bom.download');

    // Pegawai
    Route::resource('/employees', EmployeeController::class, ['as' => 'admin']);
    Route::get('employees-data', [EmployeeController::class, 'getData'])->name('admin.employees.data');
    Route::get('employees-search', [EmployeeController::class, 'search'])->name('admin.employees.search');

    // Gudang
    Route::resource('/warehouse', WarehouseController::class, ['as' => 'admin']);
    Route::get('warehouse-data', [WarehouseController::class, 'getData'])->name('admin.warehouse.data');

    // Mesin
    Route::resource('/mesin', MesinController::class, ['as' => 'admin']);
    Route::post('/mesin/add-type', [MesinController::class, 'addTypeMc'])->name('admin.machines.addType');
    // Route::get('warehouse-data', [WarehouseController::class, 'getData'])->name('admin.warehouse.data');
    // -----------------------------------------------------------------------------------------------------------------------
    // END MASTER
    // -----------------------------------------------------------------------------------------------------------------------

    // -----------------------------------------------------------------------------------------------------------------------
    // AKUNTING
    // -----------------------------------------------------------------------------------------------------------------------
    Route::prefix('accounting')->group(function () {

        // General Ledger
        Route::resource('journals', JournalController::class);
        Route::put('journals/{id}/post', [JournalController::class, 'post'])->name('journals.post');
        Route::put('journals/{id}/void', [JournalController::class, 'void'])->name('journals.void');

        Route::resource('coa', AkunPerkiraanCoaController::class);
        Route::post('/coa/generate-code', [AkunPerkiraanCoaController::class, 'generateCode'])->name('coa.generate-code');
        Route::post('/coa/category/store-ajax', [AkunPerkiraanCoaController::class, 'storeCategoryAjax'])->name('coa.category.store-ajax');
        // Route::resource('coa-category', CoaCategoriController::class);

        Route::post('/admin/accounting/coa/check-code', [AkunPerkiraanCoaController::class, 'checkCodeExists'])->name('coa.check-code');
        Route::post('/admin/accounting/coa/generate-parent-code', [AkunPerkiraanCoaController::class, 'generateParentCode'])->name('coa.generate-parent-code');
        Route::post('/admin/accounting/coa/store-parent-ajax', [AkunPerkiraanCoaController::class, 'storeParentAjax'])->name('coa.parent.store-ajax');
        // General Ledger

        // Account Payable
        // Daftar Hutang
        Route::resource('daftar-hutang', HutangController::class);

        // Debt routes
        // Route::resource('debts', HutangController::class);
        // Route::get('daftar-hutang/{id}/payment', [HutangController::class, 'payment'])->name('debts.payment');
        // Route::post('daftar-hutang/{id}/process-payment', [DebtPaymentController::class, 'processPayment'])->name('debts.process-payment');

        Route::get('debt-payments/{id}/payment', [DebtPaymentController::class, 'payment'])->name('debt-payments.payment');
        Route::post('debt-payments/{id}/process-payment', [DebtPaymentController::class, 'processPayment'])->name('debt-payments.process-payment');

        Route::get('debt-payments', [DebtPaymentController::class, 'index'])->name('debt-payments.index');
        Route::get('debt-payments/{id}', [DebtPaymentController::class, 'show'])->name('debt-payments.show');
        Route::get('debts/{id}/process-payment', [DebtPaymentController::class, 'showPaymentForm'])->name('debts.process-payment-view');

        // Payment history routes
        Route::get('payment-history/{debt}', [DebtPaymentController::class, 'paymentHistory'])->name('payment-history');
        Route::get('payment-history-data/{debt}', [DebtPaymentController::class, 'paymentHistoryData'])->name('payment-history-data');
        Route::get('debt-payment-history/{debt}/export-pdf', [DebtPaymentController::class, 'exportPdf'])->name('debt-payment-history.export-pdf');

        Route::get('/debt-payments-summary', [DebtPaymentController::class, 'summary'])->name('debt-payments.summary');
        Route::get('/debt-payments-overdueDebts', [DebtPaymentController::class, 'overdueDebts'])->name('debt-payments.overdueDebts');


        Route::get('debt/aging', [DebtPaymentController::class, 'agingReport'])->name('admin.accounting.debt.aging');
        // Route::get('daftar-hutang/aging', [DebtPaymentController::class, 'agingReport'])->name('debts.aging');

        Route::resource('input-hutang', InputHutangController::class);

        Route::get('form-debt-payments/payment', [InputPembayaranHutangController::class, 'payment'])->name('form-debt-payments.payment');
        Route::post('form-debt-payments/process-payment', [InputPembayaranHutangController::class, 'processPayment'])->name('form-debt-payments.process-payment');
        // Route ajax untuk detail hutang
        Route::get('form-debt-payments/get-details', [InputPembayaranHutangController::class, 'getDebtDetails'])->name('form-debt-payments.get-details');

        Route::get('/debt-payments-list', [ListPembayaranHutangController::class, 'index'])->name('list-bayar-hutang.index');
        Route::get('/debt-payments-list/print', [ListPembayaranHutangController::class, 'print'])->name('list-bayar-hutang.print');
        Route::get('/debt-payments-list/export', [ListPembayaranHutangController::class, 'export'])->name('list-bayar-hutang.export');
        // If you have a separate payment controller
        // Route::resource('debt-payments', DebtPaymentController::class);
        // Account Payable
    });

    // -----------------------------------------------------------------------------------------------------------------------
    // END AKUNTING
    // -----------------------------------------------------------------------------------------------------------------------

});
