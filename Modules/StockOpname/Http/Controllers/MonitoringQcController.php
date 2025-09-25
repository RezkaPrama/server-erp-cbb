<?php

namespace Modules\StockOpname\Http\Controllers;

use App\Models\Master\InventoryStockCurrent;
use App\Models\Master\Product;
use App\Models\Master\Warehouse;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\StockOpname\Entities\MonitoringQc;
use Modules\StockOpname\Entities\MonitoringQcDetail;
use Barryvdh\DomPDF\Facade\Pdf;

class MonitoringQcController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        // abort_if(Gate::denies('stockopname manufacture.index'), 403);

        $stockOpnameList = MonitoringQc::with('warehouse')
            // ->whereHas('warehouse', function ($query) {
            //     $query->where('warehouse_produksi', 1);
            // })
            ->where('id_warehouse', 3)
            ->orderBy('created_at', 'desc')
            ->paginate(10);


        return view('stockopname::monitoring-qc.index', compact('stockOpnameList'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        // abort_if(Gate::denies('stockopname manufacture.create'), 403);

        $warehouses = Warehouse::where('id_warehouse', 3)->get();
        $products = Product::where('set_sell', 1)->where('status', 'Active')->get();

        return view('stockopname::monitoring-qc.create', compact('warehouses', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

    public function getStockCurrent(Request $request)
    {
        try {
            $warehouseId = $request->id_warehouse;

            // Validasi input
            if (!$warehouseId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Warehouse tidak ditemukan'
                ]);
            }

            $currentStocks = InventoryStockCurrent::leftJoin('m_product', 't_inventory_stock_current.id_product', '=', 'm_product.id')
                ->where('t_inventory_stock_current.id_warehouse', $warehouseId)
                ->select(
                    't_inventory_stock_current.*',
                    'm_product.name as product_name_from_products',
                    'm_product.barcode'
                )
                ->orderBy('t_inventory_stock_current.product_name', 'asc')
                ->get();

            // Map data dengan fallback logic
            $currentStocks = $currentStocks->map(function ($item) {
                // Prioritas: nama dari products table, jika tidak ada gunakan dari inventory_stock_current
                $item->product_name = $item->product_name_from_products ?? $item->product_name ?? 'Produk tidak ditemukan';
                $item->barcode = $item->barcode ?? '';

                // Hapus field temporary
                unset($item->product_name_from_products);

                return $item;
            });

            return response()->json([
                'success' => true,
                'data' => $currentStocks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    // public function getStockCurrent(Request $request)
    // {
    //     try {
    //         $warehouseId = $request->id_warehouse;

    //         // Validasi input
    //         if (!$warehouseId) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'ID Warehouse tidak ditemukan'
    //             ]);
    //         }

    //         $currentStocks = InventoryStockCurrent::where('id_warehouse', $warehouseId)->get();

    //         // Get product names for each stock item
    //         $currentStocks = $currentStocks->map(function ($item) {
    //             // Mengambil nama produk dari model Product
    //             $product = Product::find($item->id_product);
    //             if ($product) {
    //                 $item->product_name = $product->name;
    //                 $item->barcode = $product->barcode ?? ''; // Jika ada barcode
    //             } else {
    //                 $item->product_name = 'Produk tidak ditemukan';
    //                 $item->barcode = '';
    //             }
    //             return $item;
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'data' => $currentStocks
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error: ' . $e->getMessage()
    //         ]);
    //     }
    // }


    /**
     * Search for a product by barcode or name
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    // public function searchProduct(Request $request)
    // {
    //     $warehouseId = $request->id_warehouse;
    //     $id = $request->id;

    //     // First search in the master product table
    //     $masterProduct = Product::where(function ($query) use ($id) {
    //         $query->where('id', $id);
    //     })
    //         // ->where('status', 'Active')
    //         ->first();

    //     if (!$masterProduct) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Product not found'
    //         ]);
    //     }

    //     // Check if this product exists in the warehouse's current stock
    //     $currentStock = InventoryRawMaterialsStockCurrent::where('id_warehouse', $warehouseId)
    //         ->where('id_product', $masterProduct->id)
    //         ->first();

    //     // If product exists in current stock, return that data
    //     if ($currentStock) {
    //         return response()->json([
    //             'success' => true,
    //             'data' => $currentStock
    //         ]);
    //     }

    //     // If product doesn't exist in current stock, create a new stock entry object
    //     // (Note: This doesn't save to database, just creates an object to return)
    //     $newStockItem = [
    //         'id_product' => $masterProduct->id,
    //         'id_warehouse' => $warehouseId,
    //         'barcode' => $masterProduct->barcode,
    //         'product_name' => $masterProduct->name,
    //         'qty' => 0,
    //         'bs_a_qty' => 0,
    //         'bs_b_qty' => 0,
    //         'bs_c_qty' => 0,
    //         'majun_gram' => 0,
    //         'cones_quantity' => 0,
    //     ];

    //     return response()->json([
    //         'success' => true,
    //         'data' => $newStockItem,
    //         'message' => 'New product added to stock opname'
    //     ]);
    // }

    // public function getProduct()
    // {
    //     $products = Product::where('set_buy', 1)
    //         ->where('status', 'Active')
    //         ->get();

    //     return response()->json($products);
    // }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

    public function store(Request $request)
    {
        // Debug: Log request data
        Log::info('WIP QC Store Request Data:', $request->all());

        $request->validate([
            'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
            'opname_date' => 'required|date',
            'stock_data' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            // Generate monitoring QC number
            $today = Carbon::now()->format('Ymd');
            $countToday = MonitoringQc::whereDate('created_at', Carbon::today())->count() + 1;
            $monitoringNumber = 'WIP-QC-' . $today . '-' . str_pad($countToday, 4, '0', STR_PAD_LEFT);

            // Create monitoring QC header
            $monitoringQc = MonitoringQc::create([
                'no_monitoring' => $monitoringNumber,
                'id_warehouse' => $request->id_warehouse,
                'tanggal_monitoring' => $request->opname_date,
                'status' => 'Draft',
                'created_by' => Auth::user()->name ?? 'System',
            ]);

            Log::info('Monitoring QC Created:', $monitoringQc->toArray());

            // Helper function to get safe float value
            $getSafeFloat = function ($value, $default = 0) {
                if (is_null($value) || $value === '' || $value === 'null') {
                    return (float)$default;
                }
                return (float)$value;
            };

            // Helper function to get safe string value
            $getSafeString = function ($value, $default = '') {
                if (is_null($value) || $value === 'null') {
                    return $default;
                }
                return (string)$value;
            };

            // Process each product
            foreach ($request->stock_data as $index => $stockData) {
                try {
                    Log::info("Processing stock data index {$index}:", $stockData);

                    // Initialize variables with data from form
                    $currentStock = null;
                    $isNewProduct = false;

                    // Check if id_stock exists (existing product) or this is a new product
                    if (isset($stockData['id_stock']) && !empty($stockData['id_stock'])) {
                        // Existing product - get current stock data
                        $currentStock = DB::table('t_inventory_stock_current')
                            ->where('id_stock', $stockData['id_stock'])
                            ->first();

                        if (!$currentStock) {
                            throw new \Exception("Stock data not found for ID: " . $stockData['id_stock']);
                        }
                    } else {
                        // New product - check if exists in current stock
                        $currentStock = DB::table('t_inventory_stock_current')
                            ->where('id_product', $stockData['id_product'])
                            ->where('id_warehouse', $request->id_warehouse)
                            ->first();

                        if (!$currentStock) {
                            // Create new stock entry for new product
                            $newStockId = DB::table('t_inventory_stock_current')->insertGetId([
                                'id_product' => $stockData['id_product'],
                                'id_warehouse' => $request->id_warehouse,
                                'product_name' => $getSafeString($stockData['product_name'] ?? ''),
                                'barcode' => $getSafeString($stockData['barcode'] ?? ''),
                                'saldo_awal_dz' => 0,
                                'saldo_awal_psg' => 0,
                                'masuk_dz' => 0,
                                'masuk_psg' => 0,
                                'proses_bagus_dz' => 0,
                                'proses_bagus_psg' => 0,
                                'proses_sp_dz' => 0,
                                'proses_sp_psg' => 0,
                                'saldo_akhir_dz' => 0,
                                'saldo_akhir_psg' => 0,
                                'bs_dz' => 0,
                                'bs_psg' => 0,
                                'sisa_bagus_dz' => 0,
                                'sisa_bagus_psg' => 0,
                                'wip_status' => '',
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);

                            $currentStock = DB::table('t_inventory_stock_current')
                                ->where('id_stock', $newStockId)
                                ->first();

                            $isNewProduct = true;
                            Log::info("Created new stock entry with ID: {$newStockId}");
                        }
                    }

                    // Get values from form input - FIXED: Use correct field names
                    $saldoAwal = $getSafeFloat($stockData['saldo_awal_dz'] ?? 0);
                    $saldoAwalPsg = $getSafeFloat($stockData['saldo_awal_psg'] ?? 0);
                    $masukDz = $getSafeFloat($stockData['masuk_dz'] ?? 0);
                    $masukPsg = $getSafeFloat($stockData['masuk_psg'] ?? 0);
                    $prosesBagusDz = $getSafeFloat($stockData['proses_bagus_dz'] ?? 0);
                    $prosesBagusPsg = $getSafeFloat($stockData['proses_bagus_psg'] ?? 0);
                    $prosesSpDz = $getSafeFloat($stockData['proses_sp_dz'] ?? 0);
                    $prosesSpPsg = $getSafeFloat($stockData['proses_sp_psg'] ?? 0);
                    $bsDz = $getSafeFloat($stockData['bs_dz'] ?? 0);
                    $bsPsg = $getSafeFloat($stockData['bs_psg'] ?? 0);

                    // Calculate derived values - FIXED: Use correct formula
                    $saldoAkhir = $saldoAwal + $masukDz - $prosesBagusDz - $prosesSpDz;
                    $saldoAkhirPsg = $saldoAwalPsg + $masukPsg - $prosesBagusPsg - $prosesSpPsg;
                    $sisaBagus = $saldoAkhir - $bsDz;
                    $sisaBagusPsg = $saldoAkhirPsg - $bsPsg;

                    // Get other values
                    $wipStatus = $getSafeString($stockData['wip_status'] ?? '');
                    $productName = $getSafeString($stockData['product_name'] ?? $currentStock->product_name ?? '');
                    $barcode = $getSafeString($stockData['barcode'] ?? $currentStock->barcode ?? '');

                    // Log detailed calculations for debugging
                    Log::info("Detailed calculations for stock ID {$currentStock->id_stock}:", [
                        'form_input' => [
                            'saldo_awal_dz' => $stockData['saldo_awal_dz'] ?? 'missing',
                            'saldo_awal_psg' => $stockData['saldo_awal_psg'] ?? 'missing',
                            'masuk_dz' => $stockData['masuk_dz'] ?? 'missing',
                            'masuk_psg' => $stockData['masuk_psg'] ?? 'missing',
                            'proses_bagus_dz' => $stockData['proses_bagus_dz'] ?? 'missing',
                            'proses_bagus_psg' => $stockData['proses_bagus_psg'] ?? 'missing',
                            'proses_sp_dz' => $stockData['proses_sp_dz'] ?? 'missing',
                            'proses_sp_psg' => $stockData['proses_sp_psg'] ?? 'missing',
                            'bs_dz' => $stockData['bs_dz'] ?? 'missing',
                            'bs_psg' => $stockData['bs_psg'] ?? 'missing',
                            'wip_status' => $stockData['wip_status'] ?? 'missing',
                        ],
                        'parsed_values' => [
                            'saldo_awal_dz' => $saldoAwal,
                            'saldo_awal_psg' => $saldoAwalPsg,
                            'masuk_dz' => $masukDz,
                            'masuk_psg' => $masukPsg,
                            'proses_bagus_dz' => $prosesBagusDz,
                            'proses_bagus_psg' => $prosesBagusPsg,
                            'proses_sp_dz' => $prosesSpDz,
                            'proses_sp_psg' => $prosesSpPsg,
                            'bs_dz' => $bsDz,
                            'bs_psg' => $bsPsg,
                            'wip_status' => $wipStatus,
                        ],
                        'calculated_values' => [
                            'saldo_akhir_dz' => $saldoAkhir,
                            'saldo_akhir_psg' => $saldoAkhirPsg,
                            'sisa_bagus_dz' => $sisaBagus,
                            'sisa_bagus_psg' => $sisaBagusPsg,
                        ]
                    ]);

                    // Create monitoring QC detail record
                    $monitoringQcDetail = new MonitoringQcDetail();
                    $monitoringQcDetail->id_opname = $monitoringQc->id_opname;
                    $monitoringQcDetail->id_product = $stockData['id_product'];
                    $monitoringQcDetail->product_name = $productName;
                    $monitoringQcDetail->barcode = $barcode;

                    // Input values from form
                    $monitoringQcDetail->saldo_awal_dz = $saldoAwal;
                    $monitoringQcDetail->saldo_awal_psg = $saldoAwalPsg;
                    $monitoringQcDetail->masuk_dz = $masukDz;
                    $monitoringQcDetail->masuk_psg = $masukPsg;
                    $monitoringQcDetail->proses_bagus_dz = $prosesBagusDz;
                    $monitoringQcDetail->proses_bagus_psg = $prosesBagusPsg;
                    $monitoringQcDetail->proses_sp_dz = $prosesSpDz;
                    $monitoringQcDetail->proses_sp_psg = $prosesSpPsg;
                    $monitoringQcDetail->bs_dz = $bsDz;
                    $monitoringQcDetail->bs_psg = $bsPsg;

                    // Calculated values
                    $monitoringQcDetail->saldo_akhir_dz = $saldoAkhir;
                    $monitoringQcDetail->saldo_akhir_psg = $saldoAkhirPsg;
                    $monitoringQcDetail->sisa_bagus_dz = $sisaBagus;
                    $monitoringQcDetail->sisa_bagus_psg = $sisaBagusPsg;

                    // Additional info
                    $monitoringQcDetail->wip_status = $wipStatus;
                    $monitoringQcDetail->qc_date = $request->opname_date;
                    $monitoringQcDetail->qc_by = Auth::user()->name ?? 'System';

                    $monitoringQcDetail->save();

                    Log::info("MonitoringQcDetail saved with values:", $monitoringQcDetail->toArray());

                    // Update current stock table with new values
                    DB::table('t_inventory_stock_current')
                        ->where('id_stock', $currentStock->id_stock)
                        ->update([
                            'saldo_awal_dz' => $saldoAwal,
                            'saldo_awal_psg' => $saldoAwalPsg,
                            'masuk_dz' => $masukDz,
                            'masuk_psg' => $masukPsg,
                            'proses_bagus_dz' => $prosesBagusDz,
                            'proses_bagus_psg' => $prosesBagusPsg,
                            'proses_sp_dz' => $prosesSpDz,
                            'proses_sp_psg' => $prosesSpPsg,
                            'saldo_akhir_dz' => $saldoAkhir,
                            'saldo_akhir_psg' => $saldoAkhirPsg,
                            'bs_dz' => $bsDz,
                            'bs_psg' => $bsPsg,
                            'sisa_bagus_dz' => $sisaBagus,
                            'sisa_bagus_psg' => $sisaBagusPsg,
                            'wip_status' => $wipStatus,
                            'qc_date' => $request->opname_date,
                            'qc_by' => Auth::user()->name ?? 'System',
                            'last_updated' => now()
                        ]);

                    Log::info("Successfully processed stock ID: {$currentStock->id_stock}");
                } catch (\Exception $e) {
                    Log::error("Error processing stock data index {$index}:", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                        'stock_data' => $stockData
                    ]);
                    throw $e;
                }
            }

            DB::commit();
            Log::info('WIP QC transaction committed successfully');

            return redirect()->route('monitoring-qc-manufacture.index')
                ->with('success', 'Stock Opname WIP QC berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('WIP QC Store Error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return redirect()->back()
                ->with('error', 'Error menyimpan Stock Opname WIP QC: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        // $stockOpname = StockOpname::with(['warehouse', 'details'])->findOrFail($id);

        // return view('stockopname::manufacture.show', compact('stockOpname'));
    }

    // Tambahkan method berikut ke controller Anda

    // Tambahkan method ini ke controller Anda

    // public function edit($id)
    // {
    //     try {
    //         // Get monitoring QC data
    //         $monitoringQc = MonitoringQc::with('details')->findOrFail($id);

    //         // Get warehouses for dropdown
    //         $warehouses = DB::table('m_warehouse')
    //             ->where('status', 'Active')
    //             ->select('id_warehouse', 'code', 'name')
    //             ->get();

    //         // Format monitoring QC data for view
    //         $monitoringQcData = [
    //             'id_opname' => $monitoringQc->id_opname,
    //             'no_monitoring' => $monitoringQc->no_monitoring,
    //             'id_warehouse' => $monitoringQc->id_warehouse,
    //             'tanggal_monitoring' => $monitoringQc->tanggal_monitoring,
    //             'status' => $monitoringQc->status,
    //             'created_by' => $monitoringQc->created_by,
    //             'details' => $monitoringQc->details->map(function ($detail) {
    //                 return [
    //                     'id_detail' => $detail->id_detail,
    //                     'id_product' => $detail->id_product,
    //                     'product_name' => $detail->product_name,
    //                     'barcode' => $detail->barcode,
    //                     'saldo_awal_dz' => $detail->saldo_awal_dz,
    //                     'saldo_awal_psg' => $detail->saldo_awal_psg,
    //                     'masuk_dz' => $detail->masuk_dz,
    //                     'masuk_psg' => $detail->masuk_psg,
    //                     'proses_bagus_dz' => $detail->proses_bagus_dz,
    //                     'proses_bagus_psg' => $detail->proses_bagus_psg,
    //                     'proses_sp_dz' => $detail->proses_sp_dz,
    //                     'proses_sp_psg' => $detail->proses_sp_psg,
    //                     'saldo_akhir_dz' => $detail->saldo_akhir_dz,
    //                     'saldo_akhir_psg' => $detail->saldo_akhir_psg,
    //                     'bs_dz' => $detail->bs_dz,
    //                     'bs_psg' => $detail->bs_psg,
    //                     'sisa_bagus_dz' => $detail->sisa_bagus_dz,
    //                     'sisa_bagus_psg' => $detail->sisa_bagus_psg,
    //                     'wip_status' => $detail->wip_status,
    //                     'qc_date' => $detail->qc_date,
    //                     'qc_by' => $detail->qc_by,
    //                 ];
    //             })
    //         ];

    //         return view('stockopname::monitoring-qc.edit', compact('monitoringQcData', 'warehouses'));
    //     } catch (\Exception $e) {
    //         Log::error('Error loading monitoring QC for edit:', [
    //             'id' => $id,
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         return redirect()->route('monitoring-qc-manufacture.index')
    //             ->with('error', 'Error loading data: ' . $e->getMessage());
    //     }
    // }

    // public function update(Request $request, $id)
    // {
    //     // Debug: Log request data
    //     Log::info('WIP QC Update Request Data:', $request->all());

    //     $request->validate([
    //         'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
    //         'opname_date' => 'required|date',
    //         'stock_data' => 'required|array',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // Get existing monitoring QC
    //         $monitoringQc = MonitoringQc::findOrFail($id);

    //         // Update monitoring QC header
    //         $monitoringQc->update([
    //             'id_warehouse' => $request->id_warehouse,
    //             'tanggal_monitoring' => $request->opname_date,
    //             'updated_by' => Auth::user()->name ?? 'System',
    //         ]);

    //         Log::info('Monitoring QC Updated:', $monitoringQc->toArray());

    //         // Delete existing details
    //         MonitoringQcDetail::where('id_opname', $monitoringQc->id_opname)->delete();

    //         // Helper function to get safe float value
    //         $getSafeFloat = function ($value, $default = 0) {
    //             if (is_null($value) || $value === '' || $value === 'null') {
    //                 return (float)$default;
    //             }
    //             return (float)$value;
    //         };

    //         // Helper function to get safe string value
    //         $getSafeString = function ($value, $default = '') {
    //             if (is_null($value) || $value === 'null') {
    //                 return $default;
    //             }
    //             return (string)$value;
    //         };

    //         // Process each product (same logic as store method)
    //         foreach ($request->stock_data as $index => $stockData) {
    //             try {
    //                 Log::info("Processing stock data index {$index}:", $stockData);

    //                 // Initialize variables with data from form
    //                 $currentStock = null;
    //                 $isNewProduct = false;

    //                 // Check if id_stock exists (existing product) or this is a new product
    //                 if (isset($stockData['id_stock']) && !empty($stockData['id_stock'])) {
    //                     // Existing product - get current stock data
    //                     $currentStock = DB::table('t_inventory_stock_current')
    //                         ->where('id_stock', $stockData['id_stock'])
    //                         ->first();

    //                     if (!$currentStock) {
    //                         throw new \Exception("Stock data not found for ID: " . $stockData['id_stock']);
    //                     }
    //                 } else {
    //                     // New product - check if exists in current stock
    //                     $currentStock = DB::table('t_inventory_stock_current')
    //                         ->where('id_product', $stockData['id_product'])
    //                         ->where('id_warehouse', $request->id_warehouse)
    //                         ->first();

    //                     if (!$currentStock) {
    //                         // Create new stock entry for new product
    //                         $newStockId = DB::table('t_inventory_stock_current')->insertGetId([
    //                             'id_product' => $stockData['id_product'],
    //                             'id_warehouse' => $request->id_warehouse,
    //                             'product_name' => $getSafeString($stockData['product_name'] ?? ''),
    //                             'barcode' => $getSafeString($stockData['barcode'] ?? ''),
    //                             'saldo_awal_dz' => 0,
    //                             'saldo_awal_psg' => 0,
    //                             'masuk_dz' => 0,
    //                             'masuk_psg' => 0,
    //                             'proses_bagus_dz' => 0,
    //                             'proses_bagus_psg' => 0,
    //                             'proses_sp_dz' => 0,
    //                             'proses_sp_psg' => 0,
    //                             'saldo_akhir_dz' => 0,
    //                             'saldo_akhir_psg' => 0,
    //                             'bs_dz' => 0,
    //                             'bs_psg' => 0,
    //                             'sisa_bagus_dz' => 0,
    //                             'sisa_bagus_psg' => 0,
    //                             'wip_status' => '',
    //                             'created_at' => now(),
    //                             'updated_at' => now()
    //                         ]);

    //                         $currentStock = DB::table('t_inventory_stock_current')
    //                             ->where('id_stock', $newStockId)
    //                             ->first();

    //                         $isNewProduct = true;
    //                         Log::info("Created new stock entry with ID: {$newStockId}");
    //                     }
    //                 }

    //                 // Get values from form input
    //                 $saldoAwal = $getSafeFloat($stockData['saldo_awal_dz'] ?? 0);
    //                 $saldoAwalPsg = $getSafeFloat($stockData['saldo_awal_psg'] ?? 0);
    //                 $masukDz = $getSafeFloat($stockData['masuk_dz'] ?? 0);
    //                 $masukPsg = $getSafeFloat($stockData['masuk_psg'] ?? 0);
    //                 $prosesBagusDz = $getSafeFloat($stockData['proses_bagus_dz'] ?? 0);
    //                 $prosesBagusPsg = $getSafeFloat($stockData['proses_bagus_psg'] ?? 0);
    //                 $prosesSpDz = $getSafeFloat($stockData['proses_sp_dz'] ?? 0);
    //                 $prosesSpPsg = $getSafeFloat($stockData['proses_sp_psg'] ?? 0);
    //                 $bsDz = $getSafeFloat($stockData['bs_dz'] ?? 0);
    //                 $bsPsg = $getSafeFloat($stockData['bs_psg'] ?? 0);

    //                 // Calculate derived values
    //                 $saldoAkhir = $saldoAwal + $masukDz - $prosesBagusDz - $prosesSpDz;
    //                 $saldoAkhirPsg = $saldoAwalPsg + $masukPsg - $prosesBagusPsg - $prosesSpPsg;
    //                 $sisaBagus = $saldoAkhir - $bsDz;
    //                 $sisaBagusPsg = $saldoAkhirPsg - $bsPsg;

    //                 // Get other values
    //                 $wipStatus = $getSafeString($stockData['wip_status'] ?? '');
    //                 $productName = $getSafeString($stockData['product_name'] ?? $currentStock->product_name ?? '');
    //                 $barcode = $getSafeString($stockData['barcode'] ?? $currentStock->barcode ?? '');

    //                 // Log detailed calculations for debugging
    //                 Log::info("Detailed calculations for stock ID {$currentStock->id_stock}:", [
    //                     'form_input' => [
    //                         'saldo_awal_dz' => $stockData['saldo_awal_dz'] ?? 'missing',
    //                         'saldo_awal_psg' => $stockData['saldo_awal_psg'] ?? 'missing',
    //                         'masuk_dz' => $stockData['masuk_dz'] ?? 'missing',
    //                         'masuk_psg' => $stockData['masuk_psg'] ?? 'missing',
    //                         'proses_bagus_dz' => $stockData['proses_bagus_dz'] ?? 'missing',
    //                         'proses_bagus_psg' => $stockData['proses_bagus_psg'] ?? 'missing',
    //                         'proses_sp_dz' => $stockData['proses_sp_dz'] ?? 'missing',
    //                         'proses_sp_psg' => $stockData['proses_sp_psg'] ?? 'missing',
    //                         'bs_dz' => $stockData['bs_dz'] ?? 'missing',
    //                         'bs_psg' => $stockData['bs_psg'] ?? 'missing',
    //                         'wip_status' => $stockData['wip_status'] ?? 'missing',
    //                     ],
    //                     'parsed_values' => [
    //                         'saldo_awal_dz' => $saldoAwal,
    //                         'saldo_awal_psg' => $saldoAwalPsg,
    //                         'masuk_dz' => $masukDz,
    //                         'masuk_psg' => $masukPsg,
    //                         'proses_bagus_dz' => $prosesBagusDz,
    //                         'proses_bagus_psg' => $prosesBagusPsg,
    //                         'proses_sp_dz' => $prosesSpDz,
    //                         'proses_sp_psg' => $prosesSpPsg,
    //                         'bs_dz' => $bsDz,
    //                         'bs_psg' => $bsPsg,
    //                         'wip_status' => $wipStatus,
    //                     ],
    //                     'calculated_values' => [
    //                         'saldo_akhir_dz' => $saldoAkhir,
    //                         'saldo_akhir_psg' => $saldoAkhirPsg,
    //                         'sisa_bagus_dz' => $sisaBagus,
    //                         'sisa_bagus_psg' => $sisaBagusPsg,
    //                     ]
    //                 ]);

    //                 // Create new monitoring QC detail record
    //                 $monitoringQcDetail = new MonitoringQcDetail();
    //                 $monitoringQcDetail->id_opname = $monitoringQc->id_opname;
    //                 $monitoringQcDetail->id_product = $stockData['id_product'];
    //                 $monitoringQcDetail->product_name = $productName;
    //                 $monitoringQcDetail->barcode = $barcode;

    //                 // Input values from form
    //                 $monitoringQcDetail->saldo_awal_dz = $saldoAwal;
    //                 $monitoringQcDetail->saldo_awal_psg = $saldoAwalPsg;
    //                 $monitoringQcDetail->masuk_dz = $masukDz;
    //                 $monitoringQcDetail->masuk_psg = $masukPsg;
    //                 $monitoringQcDetail->proses_bagus_dz = $prosesBagusDz;
    //                 $monitoringQcDetail->proses_bagus_psg = $prosesBagusPsg;
    //                 $monitoringQcDetail->proses_sp_dz = $prosesSpDz;
    //                 $monitoringQcDetail->proses_sp_psg = $prosesSpPsg;
    //                 $monitoringQcDetail->bs_dz = $bsDz;
    //                 $monitoringQcDetail->bs_psg = $bsPsg;

    //                 // Calculated values
    //                 $monitoringQcDetail->saldo_akhir_dz = $saldoAkhir;
    //                 $monitoringQcDetail->saldo_akhir_psg = $saldoAkhirPsg;
    //                 $monitoringQcDetail->sisa_bagus_dz = $sisaBagus;
    //                 $monitoringQcDetail->sisa_bagus_psg = $sisaBagusPsg;

    //                 // Additional info
    //                 $monitoringQcDetail->wip_status = $wipStatus;
    //                 $monitoringQcDetail->qc_date = $request->opname_date;
    //                 $monitoringQcDetail->qc_by = Auth::user()->name ?? 'System';

    //                 $monitoringQcDetail->save();

    //                 Log::info("MonitoringQcDetail saved with values:", $monitoringQcDetail->toArray());

    //                 // Update current stock table with new values
    //                 DB::table('t_inventory_stock_current')
    //                     ->where('id_stock', $currentStock->id_stock)
    //                     ->update([
    //                         'saldo_awal_dz' => $saldoAwal,
    //                         'saldo_awal_psg' => $saldoAwalPsg,
    //                         'masuk_dz' => $masukDz,
    //                         'masuk_psg' => $masukPsg,
    //                         'proses_bagus_dz' => $prosesBagusDz,
    //                         'proses_bagus_psg' => $prosesBagusPsg,
    //                         'proses_sp_dz' => $prosesSpDz,
    //                         'proses_sp_psg' => $prosesSpPsg,
    //                         'saldo_akhir_dz' => $saldoAkhir,
    //                         'saldo_akhir_psg' => $saldoAkhirPsg,
    //                         'bs_dz' => $bsDz,
    //                         'bs_psg' => $bsPsg,
    //                         'sisa_bagus_dz' => $sisaBagus,
    //                         'sisa_bagus_psg' => $sisaBagusPsg,
    //                         'wip_status' => $wipStatus,
    //                         'qc_date' => $request->opname_date,
    //                         'qc_by' => Auth::user()->name ?? 'System',
    //                         'last_updated' => now()
    //                     ]);

    //                 Log::info("Successfully processed stock ID: {$currentStock->id_stock}");
    //             } catch (\Exception $e) {
    //                 Log::error("Error processing stock data index {$index}:", [
    //                     'error' => $e->getMessage(),
    //                     'trace' => $e->getTraceAsString(),
    //                     'stock_data' => $stockData
    //                 ]);
    //                 throw $e;
    //             }
    //         }

    //         DB::commit();
    //         Log::info('WIP QC update transaction committed successfully');

    //         return redirect()->route('monitoring-qc-manufacture.index')
    //             ->with('success', 'Stock Opname WIP QC berhasil diupdate.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('WIP QC Update Error:', [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //             'request_data' => $request->all()
    //         ]);

    //         return redirect()->back()
    //             ->with('error', 'Error mengupdate Stock Opname WIP QC: ' . $e->getMessage())
    //             ->withInput();
    //     }
    // }

    public function edit($id)
    {
        try {
            // Ambil data monitoring QC berdasarkan ID
            $monitoringQc = MonitoringQc::with('details')->findOrFail($id);

            // Ambil warehouse
            $warehouses = Warehouse::where('id_warehouse', $monitoringQc->id_warehouse)->get();

            // Ambil products untuk referensi - seperti pada create
            $products = Product::where('set_sell', 1)->where('status', 'Active')->get();

            // Ambil semua warehouse untuk dropdown (jika ingin bisa ganti warehouse)
            $allWarehouses = Warehouse::where('status', 'Active')->get();

            return view('stockopname::monitoring-qc.edit', compact('monitoringQc', 'warehouses', 'products', 'allWarehouses'));
        } catch (\Exception $e) {
            Log::error('Error loading edit page:', [
                'error' => $e->getMessage(),
                'id' => $id
            ]);

            return redirect()->route('monitoring-qc-manufacture.index')
                ->with('error', 'Data tidak ditemukan atau error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        // Debug: Log request data
        Log::info('WIP QC Update Request Data:', $request->all());

        $request->validate([
            'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
            // 'opname_date' => 'required|date',
            // 'stock_data' => 'required|array',
            // 'stock_data.*.id_product' => 'required|exists:m_product,id_product',
            // 'stock_data.*.saldo_awal_dz' => 'nullable|numeric|min:0',
            // 'stock_data.*.masuk_dz' => 'nullable|numeric|min:0',
            // 'stock_data.*.proses_bagus_dz' => 'nullable|numeric|min:0',
            // 'stock_data.*.proses_sp_dz' => 'nullable|numeric|min:0',
            // 'stock_data.*.bs_dz' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Ambil data monitoring QC yang akan diupdate
            $monitoringQc = MonitoringQc::findOrFail($id);

            // Update monitoring QC header
            $monitoringQc->update([
                'id_warehouse' => $request->id_warehouse,
                'tanggal_monitoring' => $request->opname_date,
                'status' => 'Draft',
                'updated_by' => Auth::user()->name ?? 'System',
            ]);

            // Debug: Log monitoring QC update
            Log::info('Monitoring QC Updated:', $monitoringQc->toArray());

            // Hapus detail yang lama
            MonitoringQcDetail::where('id_opname', $monitoringQc->id_opname)->delete();

            // PERUBAHAN: Hapus semua data current stock untuk warehouse terkait
            $deletedCount = DB::table('t_inventory_stock_current')
                ->where('id_warehouse', $request->id_warehouse)
                ->delete();

            Log::info("Deleted {$deletedCount} records from t_inventory_stock_current for warehouse: {$request->id_warehouse}");

            // Prepare bulk insert data untuk current stock
            $currentStockInsertData = [];

            // Process each product
            foreach ($request->stock_data as $index => $stockData) {
                try {
                    // Debug: Log each stock data
                    Log::info("Processing stock data index {$index}:", $stockData);

                    // Convert to float to ensure proper calculation
                    $saldoAwal = (float)($stockData['saldo_awal_dz'] ?? 0);
                    $masukDz = (float)($stockData['masuk_dz'] ?? 0);
                    $prosesBagusDz = (float)($stockData['proses_bagus_dz'] ?? 0);
                    $prosesSpDz = (float)($stockData['proses_sp_dz'] ?? 0);
                    $bsDz = (float)($stockData['bs_dz'] ?? 0);

                    // Calculate saldo akhir: saldo awal + masuk - proses bagus - proses SP
                    $saldoAkhir = $saldoAwal + $masukDz - $prosesBagusDz - $prosesSpDz;

                    // Calculate sisa bagus: saldo akhir - BS
                    $sisaBagus = $saldoAkhir - $bsDz;

                    // Process WIP status
                    $wipStatus = $stockData['wip_status'] ?? '';
                    $productName = $stockData['product_name'] ?? '';
                    $barcode = $stockData['barcode'] ?? '';

                    // Get product info to make sure we have complete data
                    // $product = DB::table('m_product')->where('id', $stockData['id_product'])->first();
                    // if (!$product) {
                    //     throw new \Exception("Product not found for ID: " . $stockData['id_product']);
                    // }

                    // Use product data if not provided in stock data
                    // if (empty($productName)) {
                    //     $productName = $product->name ?? $product->product_name ?? 'Unknown Product';
                    // }
                    // if (empty($barcode)) {
                    //     $barcode = $product->barcode ?? '';
                    // }

                    // Debug: Log calculations
                    Log::info("Calculations for product ID {$stockData['id_product']}:", [
                        'saldo_awal' => $saldoAwal,
                        'masuk_dz' => $masukDz,
                        'proses_bagus_dz' => $prosesBagusDz,
                        'proses_sp_dz' => $prosesSpDz,
                        'bs_dz' => $bsDz,
                        'saldo_akhir' => $saldoAkhir,
                        'sisa_bagus' => $sisaBagus,
                        'wip_status' => $wipStatus,
                        'product_name' => $productName,
                        'barcode' => $barcode
                    ]);

                    // Create monitoring QC detail record
                    $monitoringQcDetail = new MonitoringQcDetail();
                    $monitoringQcDetail->id_opname = $monitoringQc->id_opname;
                    $monitoringQcDetail->id_product = $stockData['id_product'];
                    $monitoringQcDetail->product_name = $productName;
                    $monitoringQcDetail->barcode = $barcode;

                    // Saldo awal (editable)
                    $monitoringQcDetail->saldo_awal_dz = $saldoAwal;
                    $monitoringQcDetail->saldo_awal_psg = (float)($stockData['saldo_awal_psg'] ?? 0);

                    // Masuk
                    $monitoringQcDetail->masuk_dz = $masukDz;
                    $monitoringQcDetail->masuk_psg = (float)($stockData['masuk_psg'] ?? 0);

                    // Proses bagus
                    $monitoringQcDetail->proses_bagus_dz = $prosesBagusDz;
                    $monitoringQcDetail->proses_bagus_psg = (float)($stockData['proses_bagus_psg'] ?? 0);

                    // Proses SP
                    $monitoringQcDetail->proses_sp_dz = $prosesSpDz;
                    $monitoringQcDetail->proses_sp_psg = (float)($stockData['proses_sp_psg'] ?? 0);

                    // Saldo akhir (calculated)
                    $monitoringQcDetail->saldo_akhir_dz = $saldoAkhir;
                    $monitoringQcDetail->saldo_akhir_psg = 0;

                    // BS
                    $monitoringQcDetail->bs_dz = $bsDz;
                    $monitoringQcDetail->bs_psg = 0;

                    // Sisa bagus (calculated)
                    $monitoringQcDetail->sisa_bagus_dz = $sisaBagus;
                    $monitoringQcDetail->sisa_bagus_psg = 0;

                    // WIP status and QC info
                    $monitoringQcDetail->wip_status = $wipStatus;
                    $monitoringQcDetail->qc_date = $request->opname_date;
                    $monitoringQcDetail->qc_by = Auth::user()->name ?? 'System';

                    $monitoringQcDetail->save();

                    // PERUBAHAN: Prepare data untuk bulk insert current stock
                    $currentStockInsertData[] = [
                        'id_warehouse' => $request->id_warehouse,
                        'id_product' => $stockData['id_product'],
                        'product_name' => $productName,
                        'barcode' => $barcode,
                        'saldo_awal_dz' => $saldoAwal,
                        'saldo_awal_psg' => (float)($stockData['saldo_awal_psg'] ?? 0),
                        'masuk_dz' => $masukDz,
                        'masuk_psg' => (float)($stockData['masuk_psg'] ?? 0),
                        'proses_bagus_dz' => $prosesBagusDz,
                        'proses_bagus_psg' => (float)($stockData['proses_bagus_psg'] ?? 0),
                        'proses_sp_dz' => $prosesSpDz,
                        'proses_sp_psg' => (float)($stockData['proses_sp_psg'] ?? 0),
                        'saldo_akhir_dz' => $saldoAkhir,
                        'saldo_akhir_psg' => 0,
                        'bs_dz' => $bsDz,
                        'bs_psg' => 0,
                        'sisa_bagus_dz' => $sisaBagus,
                        'sisa_bagus_psg' => 0,
                        'wip_status' => $wipStatus,
                        'qc_date' => $request->opname_date,
                        'qc_by' => Auth::user()->name ?? 'System',
                        'last_updated' => now(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ];

                    Log::info("Successfully processed product ID: {$stockData['id_product']}");
                } catch (\Exception $e) {
                    Log::error("Error processing stock data index {$index}:", [
                        'error' => $e->getMessage(),
                        'stock_data' => $stockData,
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw $e;
                }
            }

            // PERUBAHAN: Bulk insert semua data current stock sekaligus
            if (!empty($currentStockInsertData)) {
                DB::table('t_inventory_stock_current')->insert($currentStockInsertData);
                Log::info("Successfully inserted " . count($currentStockInsertData) . " records to t_inventory_stock_current");
            }

            DB::commit();
            Log::info('WIP QC update transaction committed successfully');

            return redirect()->route('monitoring-qc-manufacture.index')
                ->with('success', 'Stock Opname WIP QC berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('WIP QC Update Error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return redirect()->back()
                ->with('error', 'Error mengupdate Stock Opname WIP QC: ' . $e->getMessage())
                ->withInput();
        }
    }

    // public function update(Request $request, $id)
    // {
    //     // Debug: Log request data
    //     Log::info('WIP QC Update Request Data:', $request->all());

    //     $request->validate([
    //         'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
    //         // 'opname_date' => 'required|date',
    //         // 'stock_data' => 'required|array',
    //         // 'stock_data.*.id_product' => 'required|exists:m_product,id_product',
    //         // 'stock_data.*.saldo_awal_dz' => 'nullable|numeric|min:0',
    //         // 'stock_data.*.masuk_dz' => 'nullable|numeric|min:0',
    //         // 'stock_data.*.proses_bagus_dz' => 'nullable|numeric|min:0',
    //         // 'stock_data.*.proses_sp_dz' => 'nullable|numeric|min:0',
    //         // 'stock_data.*.bs_dz' => 'nullable|numeric|min:0',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // Ambil data monitoring QC yang akan diupdate
    //         $monitoringQc = MonitoringQc::findOrFail($id);

    //         // Update monitoring QC header
    //         $monitoringQc->update([
    //             'id_warehouse' => $request->id_warehouse,
    //             'tanggal_monitoring' => $request->opname_date,
    //             'status' => 'Draft',
    //             'updated_by' => Auth::user()->name ?? 'System',
    //         ]);

    //         // Debug: Log monitoring QC update
    //         Log::info('Monitoring QC Updated:', $monitoringQc->toArray());

    //         // Hapus detail yang lama
    //         MonitoringQcDetail::where('id_opname', $monitoringQc->id_opname)->delete();

    //         // Process each product
    //         foreach ($request->stock_data as $index => $stockData) {
    //             try {
    //                 // Debug: Log each stock data
    //                 Log::info("Processing stock data index {$index}:", $stockData);

    //                 // Convert to float to ensure proper calculation
    //                 $saldoAwal = (float)($stockData['saldo_awal_dz'] ?? 0);
    //                 $masukDz = (float)($stockData['masuk_dz'] ?? 0);
    //                 $prosesBagusDz = (float)($stockData['proses_bagus_dz'] ?? 0);
    //                 $prosesSpDz = (float)($stockData['proses_sp_dz'] ?? 0);
    //                 $bsDz = (float)($stockData['bs_dz'] ?? 0);

    //                 // Calculate saldo akhir: saldo awal + masuk - proses bagus - proses SP
    //                 $saldoAkhir = $saldoAwal + $masukDz - $prosesBagusDz - $prosesSpDz;

    //                 // Calculate sisa bagus: saldo akhir - BS
    //                 $sisaBagus = $saldoAkhir - $bsDz;

    //                 // Process WIP status
    //                 $wipStatus = $stockData['wip_status'] ?? '';
    //                 $productName = $stockData['product_name'] ?? '';
    //                 $barcode = $stockData['barcode'] ?? '';

    //                 // Get product info to make sure we have complete data
    //                 // $product = DB::table('m_product')->where('id', $stockData['id_product'])->first();
    //                 // if (!$product) {
    //                 //     throw new \Exception("Product not found for ID: " . $stockData['id_product']);
    //                 // }

    //                 // Use product data if not provided in stock data
    //                 // if (empty($productName)) {
    //                 //     $productName = $product->name ?? $product->product_name ?? 'Unknown Product';
    //                 // }
    //                 // if (empty($barcode)) {
    //                 //     $barcode = $product->barcode ?? '';
    //                 // }

    //                 // Debug: Log calculations
    //                 Log::info("Calculations for product ID {$stockData['id_product']}:", [
    //                     'saldo_awal' => $saldoAwal,
    //                     'masuk_dz' => $masukDz,
    //                     'proses_bagus_dz' => $prosesBagusDz,
    //                     'proses_sp_dz' => $prosesSpDz,
    //                     'bs_dz' => $bsDz,
    //                     'saldo_akhir' => $saldoAkhir,
    //                     'sisa_bagus' => $sisaBagus,
    //                     'wip_status' => $wipStatus,
    //                     'product_name' => $productName,
    //                     'barcode' => $barcode
    //                 ]);

    //                 // Create monitoring QC detail record
    //                 $monitoringQcDetail = new MonitoringQcDetail();
    //                 $monitoringQcDetail->id_opname = $monitoringQc->id_opname;
    //                 $monitoringQcDetail->id_product = $stockData['id_product'];
    //                 $monitoringQcDetail->product_name = $productName;
    //                 $monitoringQcDetail->barcode = $barcode;

    //                 // Saldo awal (editable)
    //                 $monitoringQcDetail->saldo_awal_dz = $saldoAwal;
    //                 $monitoringQcDetail->saldo_awal_psg = (float)($stockData['saldo_awal_psg'] ?? 0);

    //                 // Masuk
    //                 $monitoringQcDetail->masuk_dz = $masukDz;
    //                 $monitoringQcDetail->masuk_psg = (float)($stockData['masuk_psg'] ?? 0);

    //                 // Proses bagus
    //                 $monitoringQcDetail->proses_bagus_dz = $prosesBagusDz;
    //                 $monitoringQcDetail->proses_bagus_psg = (float)($stockData['proses_bagus_psg'] ?? 0);

    //                 // Proses SP
    //                 $monitoringQcDetail->proses_sp_dz = $prosesSpDz;
    //                 $monitoringQcDetail->proses_sp_psg = (float)($stockData['proses_sp_psg'] ?? 0);

    //                 // Saldo akhir (calculated)
    //                 $monitoringQcDetail->saldo_akhir_dz = $saldoAkhir;
    //                 $monitoringQcDetail->saldo_akhir_psg = 0;

    //                 // BS
    //                 $monitoringQcDetail->bs_dz = $bsDz;
    //                 $monitoringQcDetail->bs_psg = 0;

    //                 // Sisa bagus (calculated)
    //                 $monitoringQcDetail->sisa_bagus_dz = $sisaBagus;
    //                 $monitoringQcDetail->sisa_bagus_psg = 0;

    //                 // WIP status and QC info
    //                 $monitoringQcDetail->wip_status = $wipStatus;
    //                 $monitoringQcDetail->qc_date = $request->opname_date;
    //                 $monitoringQcDetail->qc_by = Auth::user()->name ?? 'System';

    //                 $monitoringQcDetail->save();

    //                 // Update atau create current stock table with new values
    //                 $currentStock = DB::table('t_inventory_stock_current')
    //                     ->where('id_product', $stockData['id_product'])
    //                     ->where('id_warehouse', $request->id_warehouse)
    //                     ->first();

    //                 if ($currentStock) {
    //                     // Update existing stock
    //                     DB::table('t_inventory_stock_current')
    //                         ->where('id_stock', $currentStock->id_stock)
    //                         ->update([
    //                             'saldo_awal_dz' => $saldoAwal,
    //                             'saldo_awal_psg' => (float)($stockData['saldo_awal_psg'] ?? 0),
    //                             'masuk_dz' => $masukDz,
    //                             'masuk_psg' => (float)($stockData['masuk_psg'] ?? 0),
    //                             'proses_bagus_dz' => $prosesBagusDz,
    //                             'proses_bagus_psg' => (float)($stockData['proses_bagus_psg'] ?? 0),
    //                             'proses_sp_dz' => $prosesSpDz,
    //                             'proses_sp_psg' => (float)($stockData['proses_sp_psg'] ?? 0),
    //                             'saldo_akhir_dz' => $saldoAkhir,
    //                             'saldo_akhir_psg' => 0,
    //                             'bs_dz' => $bsDz,
    //                             'bs_psg' => 0,
    //                             'sisa_bagus_dz' => $sisaBagus,
    //                             'sisa_bagus_psg' => 0,
    //                             'wip_status' => $wipStatus,
    //                             'qc_date' => $request->opname_date,
    //                             'qc_by' => Auth::user()->name ?? 'System',
    //                             'last_updated' => now(),
    //                             'updated_at' => now()
    //                         ]);
    //                 } else {
    //                     // Create new stock record - FIXED: Include required fields
    //                     DB::table('t_inventory_stock_current')->insert([
    //                         // 'id_product' => $stockData['id_product'], // FIXED: Added missing field
    //                         'id_warehouse' => $request->id_warehouse, // FIXED: Added missing field
    //                         // 'product_name' => $productName,
    //                         // 'barcode' => $barcode,
    //                         'saldo_awal_dz' => $saldoAwal,
    //                         'saldo_awal_psg' => (float)($stockData['saldo_awal_psg'] ?? 0),
    //                         'masuk_dz' => $masukDz,
    //                         'masuk_psg' => (float)($stockData['masuk_psg'] ?? 0),
    //                         'proses_bagus_dz' => $prosesBagusDz,
    //                         'proses_bagus_psg' => (float)($stockData['proses_bagus_psg'] ?? 0),
    //                         'proses_sp_dz' => $prosesSpDz,
    //                         'proses_sp_psg' => (float)($stockData['proses_sp_psg'] ?? 0),
    //                         'saldo_akhir_dz' => $saldoAkhir,
    //                         'saldo_akhir_psg' => 0,
    //                         'bs_dz' => $bsDz,
    //                         'bs_psg' => 0,
    //                         'sisa_bagus_dz' => $sisaBagus,
    //                         'sisa_bagus_psg' => 0,
    //                         'wip_status' => $wipStatus,
    //                         'qc_date' => $request->opname_date,
    //                         'qc_by' => Auth::user()->name ?? 'System',
    //                         'last_updated' => now(),
    //                         'created_at' => now(),
    //                         'updated_at' => now()
    //                     ]);
    //                 }

    //                 Log::info("Successfully processed product ID: {$stockData['id_product']}");
    //             } catch (\Exception $e) {
    //                 Log::error("Error processing stock data index {$index}:", [
    //                     'error' => $e->getMessage(),
    //                     'stock_data' => $stockData,
    //                     'trace' => $e->getTraceAsString()
    //                 ]);
    //                 throw $e;
    //             }
    //         }

    //         DB::commit();
    //         Log::info('WIP QC update transaction committed successfully');

    //         return redirect()->route('monitoring-qc-manufacture.index')
    //             ->with('success', 'Stock Opname WIP QC berhasil diupdate.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('WIP QC Update Error:', [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //             'request_data' => $request->all()
    //         ]);

    //         return redirect()->back()
    //             ->with('error', 'Error mengupdate Stock Opname WIP QC: ' . $e->getMessage())
    //             ->withInput();
    //     }
    // }

    public function getStockCurrentForEdit(Request $request)
    {
        try {
            $warehouseId = $request->id_warehouse;
            $monitoringId = $request->monitoring_id;

            if (!$warehouseId || !$monitoringId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Warehouse atau Monitoring ID tidak ditemukan'
                ]);
            }

            // Ambil data dari monitoring QC detail untuk edit
            $monitoringDetails = MonitoringQcDetail::where('id_opname', $monitoringId)->get();

            // Ambil data current stock
            $currentStocks = InventoryStockCurrent::leftJoin('m_product', 't_inventory_stock_current.id_product', '=', 'm_product.id')
                ->where('t_inventory_stock_current.id_warehouse', $warehouseId)
                ->select(
                    't_inventory_stock_current.*',
                    'm_product.name as product_name_from_products',
                    'm_product.barcode'
                )
                ->orderBy('t_inventory_stock_current.product_name', 'asc')
                ->get();

            // Map data dengan detail dari monitoring QC
            $currentStocks = $currentStocks->map(function ($item) use ($monitoringDetails) {
                $item->product_name = $item->product_name_from_products ?? $item->product_name ?? 'Produk tidak ditemukan';
                $item->barcode = $item->barcode ?? '';

                // Cari detail dari monitoring QC jika ada
                $detail = $monitoringDetails->firstWhere('id_product', $item->id_product);
                if ($detail) {
                    $item->masuk_dz = $detail->masuk_dz;
                    $item->masuk_psg = $detail->masuk_psg;
                    $item->proses_bagus_dz = $detail->proses_bagus_dz;
                    $item->proses_bagus_psg = $detail->proses_bagus_psg;
                    $item->proses_sp_dz = $detail->proses_sp_dz;
                    $item->proses_sp_psg = $detail->proses_sp_psg;
                    $item->bs_dz = $detail->bs_dz;
                    $item->bs_psg = $detail->bs_psg;
                    $item->wip_status = $detail->wip_status;
                }

                unset($item->product_name_from_products);
                return $item;
            });

            return response()->json([
                'success' => true,
                'data' => $currentStocks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    // public function complete($id)
    // {
    //     $stockOpname = StockOpname::with('details')->findOrFail($id);
    //     if ($stockOpname->status != 'Draft') {
    //         return redirect()->route('stock-opname-manufacture.index')->with('error', 'Only draft Stock Opname can be completed.');
    //     }

    //     DB::beginTransaction();
    //     try {
    //         // Update stock opname status
    //         $stockOpname->update([
    //             'status' => 'Completed'
    //         ]);

    //         // Process each product from the details
    //         foreach ($stockOpname->details as $detail) {
    //             // Get current stock
    //             $currentStock = DB::table('t_inventory_raw_materials_stock_current')
    //                 ->where('id_warehouse', $stockOpname->id_warehouse)
    //                 ->where('id_product', $detail->id_product)
    //                 ->first();

    //             // Current quantity before change
    //             $oldQuantity = $currentStock ? $currentStock->qty : 0;

    //             // New quantities from form
    //             $newQuantity = $detail->physical_all_pcs; // Assuming this is the total quantity

    //             if ($currentStock) {
    //                 // Update existing stock record
    //                 DB::table('t_inventory_raw_materials_stock_current')
    //                     ->where('id_warehouse', $stockOpname->id_warehouse)
    //                     ->where('id_product', $detail->id_product)
    //                     ->update([
    //                         'qty' => $detail->physical_pack,
    //                         'bs_a_qty' => $detail->bs_a_qty,
    //                         'bs_b_qty' => $detail->bs_b_qty,
    //                         'bs_c_qty' => $detail->bs_c_qty,
    //                         'majun_gram' => $detail->majun_gram,
    //                         'cones_quantity' => $detail->cones_quantity,
    //                         'status' => 'Active',
    //                         'last_updated' => now()
    //                     ]);
    //             } else {
    //                 // Insert new stock record
    //                 DB::table('t_inventory_raw_materials_stock_current')->insert([
    //                     'id_warehouse' => $stockOpname->id_warehouse,
    //                     'id_product' => $detail->id_product,
    //                     'barcode' => $detail->barcode,
    //                     'product_name' => $detail->product_name,
    //                     'qty' => $newQuantity,
    //                     'bs_a_qty' => $detail->bs_a_qty,
    //                     'bs_b_qty' => $detail->bs_b_qty,
    //                     'bs_c_qty' => $detail->bs_c_qty,
    //                     'majun_gram' => $detail->majun_gram,
    //                     'cones_quantity' => $detail->cones_quantity,
    //                     'status' => 'Active',
    //                     'last_updated' => now()
    //                 ]);
    //             }

    //             // Calculate in/out quantities
    //             $inQty = 0;
    //             $outQty = 0;
    //             if ($newQuantity > $oldQuantity) {
    //                 $inQty = $newQuantity - $oldQuantity;
    //             } else if ($oldQuantity > $newQuantity) {
    //                 $outQty = $oldQuantity - $newQuantity;
    //             }

    //             // Create mutation record
    //             DB::table('t_inventory_raw_materials_stock_mutasi')->insert([
    //                 'id_product' => $detail->id_product,
    //                 'barcode' => $detail->barcode,
    //                 'product_name' => $detail->product_name,
    //                 'qty_before' => $oldQuantity,
    //                 'qty' => $newQuantity,
    //                 'in1' => $inQty,
    //                 'out1' => $outQty,
    //                 'saldo' => $newQuantity,
    //                 'trans_type' => 'STOCK_OPNAME',
    //                 'trans_no' => $stockOpname->no_opname,
    //                 'created_by' => Auth::user()->name ?? 'System',
    //                 'create_date' => now(),
    //                 'created_at' => now(),
    //                 'cones_quantity' => $detail->cones_quantity
    //             ]);
    //         }

    //         DB::commit();
    //         return redirect()->route('stock-opname-manufacture.index')->with('success', 'Stock Opname completed successfully.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Error completing Stock Opname: ' . $e->getMessage());
    //     }
    // }

    // public function verify($id)
    // {
    //     $stockOpname = StockOpname::findOrFail($id);

    //     if ($stockOpname->status != 'Completed') {
    //         return redirect()->route('stock-opname.index')->with('error', 'Only completed Stock Opname can be verified.');
    //     }

    //     $stockOpname->update([
    //         'status' => 'Verified'
    //     ]);

    //     return redirect()->route('stock-opname.index')->with('success', 'Stock Opname verified successfully.');
    // }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    // public function destroy($id)
    // {
    //     abort_if(Gate::denies('stockopname manufacture.delete'), 403);

    //     $stockOpname = StockOpname::findOrFail($id);

    //     if ($stockOpname->status != 'Draft') {
    //         return redirect()->route('stock-opname-manufacture.index')->with('error', 'Only draft Stock Opname can be deleted.');
    //     }

    //     DB::beginTransaction();
    //     try {
    //         // Delete details first
    //         StockOpnameDetail::where('id_opname', $stockOpname->id_opname)->delete();

    //         // Delete header
    //         $stockOpname->delete();

    //         DB::commit();
    //         return redirect()->route('stock-opname-manufacture.index')->with('success', 'Stock Opname deleted successfully.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Error deleting Stock Opname: ' . $e->getMessage());
    //     }
    // }

    public function print($id_opname)
    {
        try {
            // Ambil data header monitoring QC
            $monitoring = DB::table('t_mnf_monitoring_qc')
                ->leftJoin('m_warehouse', 't_mnf_monitoring_qc.id_warehouse', '=', 'm_warehouse.id_warehouse')
                ->select(
                    't_mnf_monitoring_qc.*',
                    'm_warehouse.name as warehouse_name'
                )
                ->where('t_mnf_monitoring_qc.id_opname', $id_opname)
                ->first();

            if (!$monitoring) {
                return redirect()->back()->with('error', 'Data monitoring tidak ditemukan.');
            }

            // Ambil data detail monitoring QC
            $details = DB::table('t_mnf_monitoring_qc_detail')
                ->where('id_opname', $id_opname)
                ->orderBy('product_name')
                ->get();

            // Data untuk print
            $data = [
                'monitoring' => $monitoring,
                'details' => $details,
                'print_date' => now()->format('d/m/Y H:i:s'),
                'total_items' => $details->count()
            ];

            return view('stockopname::monitoring-qc.print', $data);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Method untuk export PDF (opsional)
    public function exportPdf($id_opname)
    {
        try {
            $monitoring = DB::table('t_mnf_monitoring_qc')
                ->leftJoin('m_warehouse', 't_mnf_monitoring_qc.id_warehouse', '=', 'm_warehouse.id_warehouse')
                ->select(
                    't_mnf_monitoring_qc.*',
                    'm_warehouse.name as warehouse_name'
                )
                ->where('t_mnf_monitoring_qc.id_opname', $id_opname)
                ->first();

            if (!$monitoring) {
                return redirect()->back()->with('error', 'Data monitoring tidak ditemukan.');
            }

            $details = DB::table('t_mnf_monitoring_qc_detail')
                ->where('id_opname', $id_opname)
                ->orderBy('product_name')
                ->get();

            $data = [
                'monitoring' => $monitoring,
                'details' => $details,
                'print_date' => now()->format('d/m/Y H:i:s'),
                'total_items' => $details->count()
            ];

            $pdf = Pdf::loadView('stockopname::monitoring-qc.print-pdf', $data);
            $pdf->setPaper('A4', 'landscape');

            return $pdf->download('laporan-wip-qc-' . $monitoring->no_monitoring . '.pdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
