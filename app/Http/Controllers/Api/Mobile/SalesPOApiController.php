<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Services\InventoryStockService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\SalesOrder\Entities\SalesOrder;

class SalesPOApiController extends Controller
{
    protected $stockService;

    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function __construct(InventoryStockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Get all sales orders
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $query = DB::table('t_crm_sales_order')
                ->select('id', 'code', 'date', 'cust_name', 'status', 'netto_amount', 'total_qty_pack')
                ->orderBy('created_at', 'desc');

            // Add filters if provided
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%$search%")
                        ->orWhere('cust_name', 'like', "%$search%");
                });
            }

            // Pagination
            $perPage = $request->per_page ?? 15;
            $salesOrders = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $salesOrders
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve sales orders: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sales order detail
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $salesOrder = DB::table('t_crm_sales_order')
                ->where('id', $id)
                ->first();

            if (!$salesOrder) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sales order not found'
                ], 404);
            }

            // Get details
            $details = DB::table('t_crm_sales_order_detail')
                ->where('sales_order_id', $id)
                ->get();

            $salesOrder->details = $details;

            return response()->json([
                'success' => true,
                'data' => $salesOrder
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve sales order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new sales order
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|unique:t_crm_sales_order,code'
                // 'date' => 'required|date',
                // 'cust_name' => 'required|string',
                // 'j_transaksi' => 'required|string'
                // 'id_cust' => 'required',
                // 'products' => 'required|array',
                // 'products.*.id_product' => 'required',
                // 'products.*.product_name' => 'required|string',
                // 'products.*.barcode' => 'required|string',
                // 'products.*.quantity' => 'required|numeric',
                // 'products.*.qty' => 'required|numeric',
                // 'products.*.price_pack' => 'required|numeric',
                // 'products.*.subtotal' => 'required|numeric',
                // 'due_date_option' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Begin transaction
            DB::beginTransaction();

            // Default warehouse ID
            $sourceWarehouseId = 15;

            // Validate stock if needed
            // $this->stockService->validateStock($sourceWarehouseId, $request->products);

            // Set default status if not provided
            $status = $request->status ?? 'OnProgress';

            // Create sales order
            $salesOrder = DB::table('t_crm_sales_order')->insertGetId([
                'date' => $request->date,
                'code' => $request->code,
                'periode' => Carbon::parse($request->date)->format('ym'),
                'id_sales_order' => $request->user()->id ?? null,
                'id_customer' => $request->id_cust,
                'cust_name' => $request->cust_name,
                'address_name' => $request->address_name,
                'id_shipping' => $request->id_shipping,
                'address_shipping' => $request->address_shipping,
                'rt_rw' => $request->rt_rw,
                'kel' => $request->kel,
                'kec' => $request->kec,
                'kota_kab' => $request->kota_kab,
                'provinsi' => $request->provinsi,
                'contact_po_name' => $request->contact_po_name,
                'contact_po_no' => $request->contact_po_no,
                'contact_payment_name' => $request->contact_payment_name,
                'contact_payment_no' => $request->contact_payment_no,
                'j_trans' => $request->j_transaksi,
                'total_qty_pack' => $request->total_pack,
                'bruto_amount' => $request->bruto_amount,
                'discount_percentage' => $request->discount_percentage,
                'discount_amount' => $request->discount_amount,
                'discount_percentage_2' => $request->discount_percentage2,
                'discount_amount_2' => $request->discount_amount2,
                'discount_percentage_3' => $request->discount_percentage3,
                'discount_amount_3' => $request->discount_amount3,
                'total_discount_amount' => $request->total_discount_amount,
                'netto_amount' => $request->netto_amount,
                'hpp_amount' => $request->hpp_amount,
                'shipping_amount' => $request->shipping_amount ?? 0,
                'tax_amount' => $request->tax_amount ?? 0,
                'status' => $status,
                'note' => $request->note,
                'due_date_option' => $request->due_date_option,
                'due_date' => $request->due_date,
                'created_by' => $request->user()->username ?? 'api',
                'created_at' => now(),
            ]);

            // Process products
            $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();

            foreach ($uniqueProducts as $product) {
                DB::table('t_crm_sales_order_detail')->insert([
                    'sales_order_id' => $salesOrder,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['quantity'],
                    'quantity_pack' => $product['qty'],
                    'price_pack' => $product['price_pack'],
                    'sub_total' => $product['subtotal'],
                    'hpp' => $product['hpp_pcs'] ?? 0,
                    'note' => $product['note'] ?? null,
                    'created_at' => now(),
                ]);
            }

            // Update stock
            $productsWithFakturNo = array_map(function ($product) use ($request) {
                $product['no_pengiriman'] = $request->code;
                return $product;
            }, $uniqueProducts);

            // $this->stockService->updateStockShipping(
            //     $sourceWarehouseId,
            //     $productsWithFakturNo,
            //     $request->code
            // );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sales order berhasil disimpan',
                'data' => [
                    'id' => $salesOrder,
                    'code' => $request->code
                ]
            ], 201);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sales order: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function store(Request $request)
    // {
    //     try {
    //         // Validation rules
    //         $validator = Validator::make($request->all(), [
    //             'code' => 'required|string|max:50|unique:sales_po,code',
    //             'date' => 'required|date',
    //             'j_transaksi' => 'required|string|in:PUTUS,RETUNABLE,KONSINYASI',
    //             'j_barang' => 'nullable|string',
    //             'id_sales' => 'nullable|string',
    //             'customer_id' => 'nullable|string',
    //             'customer_name' => 'required|string|max:255',
    //             'customer_address' => 'nullable|string',
    //             'rt_rw' => 'nullable|string|max:20',
    //             'kelurahan' => 'nullable|string|max:100',
    //             'kecamatan' => 'nullable|string|max:100',
    //             'kota' => 'nullable|string|max:100',
    //             'provinsi' => 'nullable|string|max:100',
    //             'j_tempo' => 'nullable|string',
    //             'tgl_tempo' => 'nullable|date',
    //             'contact_po_name' => 'nullable|string|max:255',
    //             'contact_po_phone' => 'nullable|string|max:20',
    //             'contact_payment_name' => 'nullable|string|max:255',
    //             'contact_payment_phone' => 'nullable|string|max:20',
    //             'note' => 'nullable|string',
    //             'items' => 'required|array|min:1',
    //             'items.*.product_id' => 'required|string',
    //             'items.*.quantity' => 'required|numeric|min:1',
    //             'items.*.price' => 'required|numeric|min:0',
    //             'items.*.total' => 'required|numeric|min:0',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation error',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         DB::beginTransaction();

    //         // Calculate total amount
    //         $totalAmount = collect($request->items)->sum('total');

    //         // Create sales PO header
    //         $salesPO = DB::table('sales_po')->insertGetId([
    //             'code' => $request->code,
    //             'date' => $request->date,
    //             'j_transaksi' => $request->j_transaksi,
    //             'j_barang' => $request->j_barang,
    //             'id_sales' => $request->id_sales,
    //             'customer_id' => $request->customer_id,
    //             'customer_name' => $request->customer_name,
    //             'customer_address' => $request->customer_address,
    //             'rt_rw' => $request->rt_rw,
    //             'kelurahan' => $request->kelurahan,
    //             'kecamatan' => $request->kecamatan,
    //             'kota' => $request->kota,
    //             'provinsi' => $request->provinsi,
    //             'j_tempo' => $request->j_tempo,
    //             'tgl_tempo' => $request->tgl_tempo,
    //             'contact_po_name' => $request->contact_po_name,
    //             'contact_po_phone' => $request->contact_po_phone,
    //             'contact_payment_name' => $request->contact_payment_name,
    //             'contact_payment_phone' => $request->contact_payment_phone,
    //             'note' => $request->note,
    //             'total_amount' => $totalAmount,
    //             'status' => 'draft', // Default status
    //             'created_by' => auth()->id(),
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         // Create sales PO items
    //         foreach ($request->items as $item) {
    //             DB::table('sales_po_items')->insert([
    //                 'sales_po_id' => $salesPO,
    //                 'product_id' => $item['product_id'],
    //                 'quantity' => $item['quantity'],
    //                 'price' => $item['price'],
    //                 'total' => $item['total'],
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);
    //         }

    //         DB::commit();

    //         // Get the created sales PO with items
    //         $createdSalesPO = DB::table('sales_po')
    //             ->where('id', $salesPO)
    //             ->first();

    //         $items = DB::table('sales_po_items')
    //             ->leftJoin('products', 'sales_po_items.product_id', '=', 'products.id')
    //             ->where('sales_po_items.sales_po_id', $salesPO)
    //             ->select(
    //                 'sales_po_items.*',
    //                 'products.name as product_name',
    //                 'products.code as product_code'
    //             )
    //             ->get();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Sales PO created successfully',
    //             'data' => [
    //                 'id' => $salesPO,
    //                 'sales_po' => $createdSalesPO,
    //                 'items' => $items
    //             ]
    //         ], 201);
    //     } catch (Exception $e) {
    //         DB::rollback();

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to create sales PO',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Generate unique PO code
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateFaktur(Request $request)
    {
        try {
            // Mendapatkan tahun dan bulan saat ini
            $currentYear = date('y'); // 2 digit tahun
            $currentMonth = str_pad(date('m'), 2, '0', STR_PAD_LEFT); // 2 digit bulan

            // Ambil nomor urut terakhir dari database berdasarkan tahun dan bulan saat ini
            $lastFaktur = SalesOrder::where('code', 'LIKE', "CBB/{$currentYear}/{$currentMonth}/%")
                ->orderBy('code', 'DESC')
                ->first();

            $lastNoUrut = 0;
            if ($lastFaktur) {
                $parts = explode('/', $lastFaktur->code);
                $lastNoUrut = (int) $parts[3]; // Ambil nomor urut terakhir
            }

            // Generate nomor urut baru dengan 4 digit
            $newNoUrut = str_pad($lastNoUrut + 1, 4, '0', STR_PAD_LEFT);

            // Format kode faktur baru
            $fakturNumber = "CBB/{$currentYear}/{$currentMonth}/{$newNoUrut}";

            return response()->json([
                'success' => true,
                'code' => $fakturNumber
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate PO code: '
            ], 500);
        }
    }

    /**
     * Get customer receivables
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCustomerReceivables(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'customer_id' => 'required'
            ]);

            $customerId = $request->customer_id;

            // Subquery untuk menghitung total pembayaran untuk tiap piutang
            $totalPayments = DB::table('t_acc_pembayaran_piutang')
                ->select('no_piutang', DB::raw('SUM(total) as total_bayar'))
                ->groupBy('no_piutang');

            // Query utama untuk mendapatkan piutang
            $receivables = DB::table('t_acc_piutang as p')
                ->leftJoin('m_customer as c', 'p.id_cust', '=', 'c.idcust')
                ->leftJoinSub($totalPayments, 'pb', function ($join) {
                    $join->on('p.no_piutang', '=', 'pb.no_piutang');
                })
                ->select(
                    'p.*',
                    'c.nama as namaomer',
                    DB::raw('(p.netto - COALESCE(pb.total_bayar, 0)) as sisa_piutang')
                )
                ->whereRaw('(p.netto - COALESCE(pb.total_bayar, 0)) > 0')
                ->where('p.id_cust', $customerId)
                ->orderBy('p.create_date', 'DESC')
                ->limit(3)
                ->get();

            // Hitung total keseluruhan piutang (tanpa batasan 3 data)
            $totalAllReceivables = DB::table('t_acc_piutang as p')
                ->leftJoinSub($totalPayments, 'pb', function ($join) {
                    $join->on('p.no_piutang', '=', 'pb.no_piutang');
                })
                ->where('p.id_cust', $customerId)
                ->whereRaw('(p.netto - COALESCE(pb.total_bayar, 0)) > 0')
                ->sum(DB::raw('p.netto - COALESCE(pb.total_bayar, 0)'));

            // Hitung jumlah total faktur piutang
            $totalReceivablesCount = DB::table('t_acc_piutang as p')
                ->leftJoinSub($totalPayments, 'pb', function ($join) {
                    $join->on('p.no_piutang', '=', 'pb.no_piutang');
                })
                ->where('p.id_cust', $customerId)
                ->whereRaw('(p.netto - COALESCE(pb.total_bayar, 0)) > 0')
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'receivables' => $receivables,
                    'total_receivables' => $receivables->sum('sisa_piutang'),
                    'total_all_receivables' => $totalAllReceivables,
                    'total_receivables_count' => $totalReceivablesCount
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get customer receivables: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all customers
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    // public function getCustomers(Request $request)
    // {
    //     try {
    //         $query = DB::table('m_customer')
    //             ->select('idcust', 'nama', 'alamat');

    //         if ($request->has('search')) {
    //             $search = $request->search;
    //             $query->where(function ($q) use ($search) {
    //                 $q->where('nama', 'like', "%$search%")
    //                     ->orWhere('idcust', 'like', "%$search%");
    //             });
    //         }

    //         $customers = $query->paginate($request->per_page ?? 15);

    //         return response()->json([
    //             'success' => true,
    //             'data' => $customers
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to get customers: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Get all employees (sales)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEmployees(Request $request)
    {
        try {
            $query = DB::table('users')
                ->select('id', 'name')
                ->where('iddept', 'D-006');

            if ($request->has('search')) {
                $search = $request->search;
                $query->where('name', 'like', "%$search%");
            }

            $employees = $query->paginate($request->per_page ?? 15);

            return response()->json([
                'success' => true,
                'data' => $employees
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get employees: ' . $e->getMessage()
            ], 500);
        }
    }

    // /**
    //  * Get customer information
    //  * 
    //  * @param int $id
    //  * @return \Illuminate\Http\JsonResponse
    //  */
    public function getCustomer(Request $request)
    {
        $id_cust = $request->idcust;
        $customer = DB::table('m_customer')
            ->select(
                '*',
                'd_putus',
                'd_retunable',
                'd_konsinyasi',
                'd_counter',
                'd_cns'
            )
            ->where('idcust', $id_cust)
            ->first();

        if ($customer) {
            // Create discounts array for easier frontend handling
            $discounts = [
                'PUTUS' => $customer->d_putus ?? 0,
                'RETUNABLE' => $customer->d_retunable ?? 0,
                'KONSINYASI' => $customer->d_konsinyasi ?? 0,
                'COUNTER' => $customer->d_counter ?? 0,
                'COUNTER NON SPG' => $customer->d_cns ?? 0
            ];

            return response()->json([
                'success' => true,
                'data' => $customer,
                'discounts' => $discounts
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan!'
            ]);
        }
    }

    /**
     * Get all products
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProducts(Request $request)
    {
        try {
            $query = DB::table('m_product')
                ->select('id', 'barcode', 'name', 'price', 'hpp');

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('barcode', 'like', "%$search%");
                });
            }

            if ($request->has('jenis_barang')) {
                $query->where('id_jenis_barang', $request->jenis_barang);
            }

            $products = $query->paginate($request->per_page ?? 15);

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get products: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getJenisBarang()
    {
        try {
            $goodsTypes = DB::table('m_jenis_barang')
                ->select('id', 'nama_jenis_barang')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $goodsTypes
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get goods types: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available products with real-time stock for mobile app
     */
    public function getAvailableProducts(Request $request)
    {
        try {
            $warehouseId = $request->get('warehouse_id', 15); // Default warehouse
            $search = $request->get('search', '');
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 20);
            $offset = ($page - 1) * $limit;

            // Base query with correct field mappings
            $query = DB::table('t_inventory_stock_current as stock')
                ->join('m_product as product', 'stock.id_product', '=', 'product.id')
                ->select([
                    'product.id as product_id',
                    'product.name as product_name',
                    'product.barcode',
                    'product.image',
                    'product.quantity',
                    // 'product.type',
                    // 'product.description',
                    'product.price_sell as price',
                    'product.cogs as cost_price',
                    // 'product.weight',
                    // 'product.volume',
                    // 'product.color',
                    // 'product.size',
                    // 'product.id_uom as unit_id',
                    'stock.current_quantity_pack',
                    'stock.current_quantity_pcs',
                    // 'stock.bs_a_qty',
                    // 'stock.bs_b_qty',
                    // 'stock.bs_c_qty',
                    // 'stock.majun_gram',
                    'stock.last_updated'
                ])
                // ->where('stock.id_warehouse', $warehouseId);
                ->where('product.status', 'Active');
            // ->where(function($q) {
            //     $q->where('stock.current_quantity_pack', '>', 0)
            //       ->orWhere('stock.current_quantity_pcs', '>', 0);
            // })
            // ->whereNotIn('stock.status', ['inactive', 'deleted']);

            // Add search functionality
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('product.name', 'LIKE', "%{$search}%")
                        ->orWhere('product.barcode', 'LIKE', "%{$search}%")
                        ->orWhere('product.description', 'LIKE', "%{$search}%");
                });
            }

            // Add category filter if provided
            if ($request->has('category') && !empty($request->get('category'))) {
                $query->where('product.id_category', $request->get('category'));
            }

            // Add type filter if provided
            // if ($request->has('type') && !empty($request->get('type'))) {
            //     $query->where('product.type', $request->get('type'));
            // }

            // Get total count for pagination
            $totalCount = $query->count();

            // Get paginated results with ordering
            $products = $query
                ->orderBy('product.name', 'ASC')
                ->offset($offset)
                ->limit($limit)
                ->get();

            // Transform data for mobile app
            $transformedProducts = $products->map(function ($product) {
                return [
                    'id' => $product->product_id,
                    'name' => $product->product_name,
                    'barcode' => $product->barcode,
                    'price' => floatval($product->price),
                    'cost_price' => floatval($product->cost_price),
                    'quantity' => floatval($product->quantity),
                    'pack_quantity' => floatval($product->current_quantity_pack),
                    'pcs_quantity' => floatval($product->current_quantity_pcs),
                    'last_updated' => $product->last_updated,
                    // 'image' => $product->image ? url('storage/' . $product->image) : null,
                    // 'type' => $product->type,
                    // 'description' => $product->description,
                    // 'weight' => floatval($product->weight),
                    // 'volume' => floatval($product->volume),
                    // 'color' => $product->color,
                    // 'size' => $product->size,
                    // 'unit_id' => $product->unit_id,
                    // 'stock' => [
                    //     'pack_quantity' => floatval($product->current_quantity_pack),
                    //     'pcs_quantity' => floatval($product->current_quantity_pcs),
                    //     // 'bs_a_qty' => intval($product->bs_a_qty),
                    //     // 'bs_b_qty' => intval($product->bs_b_qty),
                    //     // 'bs_c_qty' => intval($product->bs_c_qty),
                    //     // 'majun_gram' => floatval($product->majun_gram),
                    //     'last_updated' => $product->last_updated
                    // ]
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Products retrieved successfully',
                'data' => $transformedProducts,
                'pagination' => [
                    'current_page' => intval($page),
                    'per_page' => intval($limit),
                    'total' => $totalCount,
                    'total_pages' => ceil($totalCount / $limit),
                    'has_next_page' => $page < ceil($totalCount / $limit),
                    'has_prev_page' => $page > 1
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get product details with complete stock info
     */
    public function getProductDetail(Request $request, $productId = null)
    {
        try {
            $productId = $productId ?? $request->get('product_id');
            $warehouseId = $request->get('warehouse_id', 15);

            if (!$productId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product ID is required'
                ], 400);
            }

            $product = DB::table('t_inventory_stock_current as stock')
                ->join('m_product as product', 'stock.id_product', '=', 'product.id')
                ->select([
                    'product.id as product_id',
                    'product.name as product_name',
                    'product.barcode',
                    'product.image',
                    'product.type',
                    'product.description',
                    'product.price_sell as price',
                    'product.price_buy as buy_price',
                    'product.cogs as cost_price',
                    'product.margin',
                    'product.discount',
                    'product.weight',
                    'product.volume',
                    'product.color',
                    'product.size',
                    'product.supplier_name',
                    'product.id_uom as unit_id',
                    'product.stock_alert',
                    'stock.current_quantity_pack',
                    'stock.current_quantity_pcs',
                    'stock.bs_a_qty',
                    'stock.bs_b_qty',
                    'stock.bs_c_qty',
                    'stock.majun_gram',
                    'stock.last_updated',
                    'product.created_at',
                    'product.updated_at'
                ])
                ->where('stock.id_warehouse', $warehouseId)
                ->where('product.id', $productId)
                ->where('product.status', 'Active')
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or not available in this warehouse'
                ], 404);
            }

            // Transform data for mobile app
            $transformedProduct = [
                'id' => $product->product_id,
                'name' => $product->product_name,
                'barcode' => $product->barcode,
                'image' => $product->image ? url('storage/' . $product->image) : null,
                'type' => $product->type,
                'description' => $product->description,
                'price' => floatval($product->price),
                'buy_price' => floatval($product->buy_price),
                'cost_price' => floatval($product->cost_price),
                'margin' => floatval($product->margin),
                'discount' => intval($product->discount),
                'weight' => floatval($product->weight),
                'volume' => floatval($product->volume),
                'color' => $product->color,
                'size' => $product->size,
                'supplier_name' => $product->supplier_name,
                'unit_id' => $product->unit_id,
                'stock_alert' => floatval($product->stock_alert),
                'stock' => [
                    'pack_quantity' => floatval($product->current_quantity_pack),
                    'pcs_quantity' => floatval($product->current_quantity_pcs),
                    'bs_a_qty' => intval($product->bs_a_qty),
                    'bs_b_qty' => intval($product->bs_b_qty),
                    'bs_c_qty' => intval($product->bs_c_qty),
                    'majun_gram' => floatval($product->majun_gram),
                    'last_updated' => $product->last_updated,
                    'is_low_stock' => floatval($product->current_quantity_pack) <= floatval($product->stock_alert)
                ],
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at
            ];

            return response()->json([
                'success' => true,
                'message' => 'Product detail retrieved successfully',
                'data' => $transformedProduct
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching product detail',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get product stock summary for specific warehouse
     */
    public function getStockSummary(Request $request)
    {
        try {
            $warehouseId = $request->get('warehouse_id', 15);

            $summary = DB::table('t_inventory_stock_current as stock')
                ->join('m_product as product', 'stock.id_product', '=', 'product.id')
                ->where('stock.id_warehouse', $warehouseId)
                ->where('product.status', 'Active')
                ->selectRaw('
                    COUNT(*) as total_products,
                    SUM(CASE WHEN stock.current_quantity_pack > 0 OR stock.current_quantity_pcs > 0 THEN 1 ELSE 0 END) as available_products,
                    SUM(CASE WHEN stock.current_quantity_pack <= product.stock_alert THEN 1 ELSE 0 END) as low_stock_products,
                    SUM(stock.current_quantity_pack * product.price_sell) as total_inventory_value
                ')
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Stock summary retrieved successfully',
                'data' => [
                    'warehouse_id' => $warehouseId,
                    'total_products' => intval($summary->total_products),
                    'available_products' => intval($summary->available_products),
                    'low_stock_products' => intval($summary->low_stock_products),
                    'total_inventory_value' => floatval($summary->total_inventory_value),
                    'last_updated' => now()
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching stock summary',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search products by name (for quick search functionality)
     */
    public function searchByName(Request $request)
    {
        try {
            $name = $request->get('name');
            $warehouseId = $request->get('warehouse_id', 15);
            $limit = $request->get('limit', 10); // Limit for quick search results

            if (!$name) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product name is required'
                ], 400);
            }

            $products = DB::table('t_inventory_stock_current as stock')
                ->join('m_product as product', 'stock.id_product', '=', 'product.id')
                ->select([
                    'product.id as product_id',
                    'product.name as product_name',
                    'product.barcode',
                    'product.image',
                    'product.type',
                    'product.price_sell as price',
                    'stock.current_quantity_pack',
                    'stock.current_quantity_pcs'
                ])
                // ->where('stock.id_warehouse', $warehouseId)
                ->where('product.name', 'LIKE', "%{$name}%")
                ->where('product.status', 'Active')
                ->where(function ($q) {
                    $q->where('stock.current_quantity_pack', '>', 0)
                        ->orWhere('stock.current_quantity_pcs', '>', 0);
                })
                ->orderBy('product.name', 'ASC')
                ->limit($limit)
                ->get();

            if ($products->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No products found with this name'
                ], 404);
            }

            // Transform data for mobile app
            $transformedProducts = $products->map(function ($product) {
                return [
                    'id' => $product->product_id,
                    'name' => $product->product_name,
                    'barcode' => $product->barcode,
                    'image' => $product->image ? url('storage/' . $product->image) : null,
                    'type' => $product->type,
                    'price' => floatval($product->price),
                    'available_pack' => floatval($product->current_quantity_pack),
                    'available_pcs' => floatval($product->current_quantity_pcs)
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Products found',
                'data' => $transformedProducts,
                'total_found' => $products->count()
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getCustomers(Request $request)
    {
        try {
            $search = $request->get('search', '');
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 20);
            $offset = ($page - 1) * $limit;

            $query = DB::table('m_customer')
                ->select([
                    '*',
                    'd_putus',
                    'd_retunable',
                    'd_konsinyasi',
                    'd_counter',
                    'd_cns'
                ]);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'LIKE', "%{$search}%")
                        ->orWhere('id_cust', 'LIKE', "%{$search}%");
                });
            }

            $totalCount = $query->count();
            $customers = $query->offset($offset)->limit($limit)->get();

            return response()->json([
                'success' => true,
                'data' => $customers,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $totalCount,
                    'total_pages' => ceil($totalCount / $limit)
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching customers: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCustomerDetail(Request $request)
    {
        $id_cust = $request->idcust;
        $customer = DB::table('m_customer')
            ->select(
                '*',
                'd_putus',
                'd_retunable',
                'd_konsinyasi',
                'd_counter',
                'd_cns'
            )
            ->where('idcust', $id_cust)
            ->first();

        if ($customer) {
            // Create discounts array for easier frontend handling
            $discounts = [
                'PUTUS' => $customer->d_putus ?? 0,
                'RETUNABLE' => $customer->d_retunable ?? 0,
                'KONSINYASI' => $customer->d_konsinyasi ?? 0,
                'COUNTER' => $customer->d_counter ?? 0,
                'COUNTER NON SPG' => $customer->d_cns ?? 0
            ];

            return response()->json([
                'success' => true,
                'data' => $customer,
                'discounts' => $discounts
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan!'
            ]);
        }
    }

    /**
     * Get warehouses list
     */
    public function getWarehouses(Request $request)
    {
        try {
            $warehouses = DB::table('m_warehouse')
                ->select([
                    'id_warehouse',
                    'nama_warehouse',
                    'alamat_warehouse',
                    'kota_warehouse',
                    'status_aktif'
                ])
                ->where('status_aktif', 'Active')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $warehouses
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching warehouses: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate stock before creating PO
     */
    public function validateStock(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'warehouse_id' => 'required|integer',
                'products' => 'required|array|min:1',
                'products.*.id_product' => 'required|integer',
                'products.*.qty' => 'required|integer|min:1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $warehouseId = $request->warehouse_id;
            $products = $request->products;

            // Check stock availability
            $stockValidation = [];
            foreach ($products as $product) {
                $currentStock = $this->stockService->getCurrentStock($warehouseId, $product['id_product']);

                $stockValidation[] = [
                    'id_product' => $product['id_product'],
                    'requested_qty' => $product['qty'],
                    'available_stock' => $currentStock,
                    'is_available' => $currentStock >= $product['qty']
                ];
            }

            $allAvailable = collect($stockValidation)->every('is_available');

            return response()->json([
                'success' => true,
                'all_available' => $allAvailable,
                'stock_details' => $stockValidation
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error validating stock: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create Sales PO
     */
    public function createSalesPo(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'tgl_faktur' => 'required|date',
                'id_cust' => 'required|string',
                'id_warehouse_to' => 'required|integer',
                'no_po' => 'nullable|string',
                'products' => 'required|array|min:1',
                'products.*.id_product' => 'required|integer',
                'products.*.barcode' => 'required|string',
                'products.*.product_name' => 'required|string',
                'products.*.qty' => 'required|integer|min:1',
                'products.*.price_pack' => 'required|numeric|min:0',
                'bruto_amount' => 'required|numeric|min:0',
                'discount_percentage' => 'nullable|numeric|min:0|max:100',
                'discount_amount' => 'nullable|numeric|min:0',
                'netto_amount' => 'required|numeric|min:0',
                'note' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Generate faktur number
            $today = Carbon::now();
            $periode = $today->format('ym');
            $lastNumber = DB::table('t_inventory_send')
                ->where('periode', $periode)
                ->where('no_faktur', 'LIKE', "SP{$periode}%")
                ->orderBy('no_faktur', 'desc')
                ->value('no_faktur');

            if ($lastNumber) {
                $lastSequence = intval(substr($lastNumber, -5));
                $newSequence = $lastSequence + 1;
            } else {
                $newSequence = 1;
            }

            $fakturNumber = 'SP' . $periode . str_pad($newSequence, 5, '0', STR_PAD_LEFT);

            DB::beginTransaction();

            // Validate stock availability
            $sourceWarehouseId = 15; // Default source warehouse
            $productsForValidation = array_map(function ($product) {
                return [
                    'id_product' => $product['id_product'],
                    'qty' => $product['qty'],
                    'product_name' => $product['product_name']
                ];
            }, $request->products);

            $this->stockService->validateStock($sourceWarehouseId, $productsForValidation);

            // Calculate totals
            $totalPack = collect($request->products)->sum('qty');
            $hppAmount = collect($request->products)->sum(function ($product) {
                return $product['qty'] * ($product['hpp_pcs'] ?? 0);
            });

            // Create send header
            $sendId = DB::table('t_inventory_send')->insertGetId([
                'no_faktur' => $fakturNumber,
                'tgl_faktur' => $request->tgl_faktur,
                'periode' => $periode,
                'idemployee' => auth()->id(), // Sales ID
                'id_cust' => $request->id_cust,
                'j_transaksi' => 'Sales PO',
                'id_warehouse_from' => $sourceWarehouseId,
                'id_warehouse_to' => $request->id_warehouse_to,
                'no_po' => $request->no_po,
                'type' => 'kirim',
                'status' => 'pending', // Set as pending for sales approval
                'bruto_amount' => $request->bruto_amount,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'discount_amount' => $request->discount_amount ?? 0,
                'total_discount_amount' => $request->discount_amount ?? 0,
                'netto_amount' => $request->netto_amount,
                'hpp_amount' => $hppAmount,
                'total_pack' => $totalPack,
                'status_active' => 'Active',
                'status_payment' => 'Belum Lunas',
                'note' => $request->note,
                'create_by' => auth()->user()->username ?? 'sales',
                'created_at' => now(),
            ]);

            // Create send details
            foreach ($request->products as $product) {
                DB::table('t_inventory_send_detail')->insert([
                    'inv_send_id' => $sendId,
                    'no_faktur' => $fakturNumber,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['qty'],
                    'quantity_pack' => $product['qty'],
                    'price_pack' => $product['price_pack'],
                    'sub_total' => $product['qty'] * $product['price_pack'],
                    'hpp' => $product['hpp_pcs'] ?? 0,
                    'note' => $product['note'] ?? null
                ]);
            }

            // Note: Stock will be updated when PO is approved, not here
            // This allows for review process before stock is actually deducted

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sales PO berhasil dibuat dan menunggu approval',
                'data' => [
                    'no_faktur' => $fakturNumber,
                    'id' => $sendId,
                    'status' => 'pending'
                ]
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error creating Sales PO: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Sales PO list for current user
     */
    public function getSalesPoList(Request $request)
    {
        try {
            $status = $request->get('status', '');
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 20);
            $offset = ($page - 1) * $limit;

            $query = DB::table('t_inventory_send as send')
                ->leftJoin('m_customer as customer', 'send.id_cust', '=', 'customer.id_cust')
                ->leftJoin('m_warehouse as warehouse', 'send.id_warehouse_to', '=', 'warehouse.id_warehouse')
                ->select([
                    'send.id',
                    'send.no_faktur',
                    'send.tgl_faktur',
                    'send.status',
                    'send.netto_amount',
                    'send.total_pack',
                    'send.note',
                    'send.created_at',
                    'customer.nama',
                    'warehouse.nama_warehouse'
                ])
                ->where('send.idemployee', auth()->id())
                ->where('send.j_transaksi', 'Sales PO')
                ->orderBy('send.created_at', 'desc');

            if (!empty($status)) {
                $query->where('send.status', $status);
            }

            $totalCount = $query->count();
            $salesPos = $query->offset($offset)->limit($limit)->get();

            return response()->json([
                'success' => true,
                'data' => $salesPos,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $totalCount,
                    'total_pages' => ceil($totalCount / $limit)
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching Sales PO list: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Sales PO detail
     */
    public function getSalesPoDetail(Request $request, $id)
    {
        try {
            $salesPo = DB::table('t_inventory_send as send')
                ->leftJoin('m_customer as customer', 'send.id_cust', '=', 'customer.id_cust')
                ->leftJoin('m_warehouse as warehouse_to', 'send.id_warehouse_to', '=', 'warehouse_to.id_warehouse')
                ->leftJoin('m_warehouse as warehouse_from', 'send.id_warehouse_from', '=', 'warehouse_from.id_warehouse')
                ->select([
                    'send.*',
                    'customer.nama',
                    'customer.alamat_cust',
                    'customer.telp_cust',
                    'warehouse_to.nama_warehouse as warehouse_to_name',
                    'warehouse_from.nama_warehouse as warehouse_from_name'
                ])
                ->where('send.id', $id)
                ->where('send.idemployee', auth()->id())
                ->first();

            if (!$salesPo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sales PO not found'
                ], 404);
            }

            $products = DB::table('t_inventory_send_detail')
                ->where('inv_send_id', $id)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'header' => $salesPo,
                    'products' => $products
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching Sales PO detail: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel Sales PO (only if status is pending)
     */
    public function cancelSalesPo(Request $request, $id)
    {
        try {
            $salesPo = DB::table('t_inventory_send')
                ->where('id', $id)
                ->where('idemployee', auth()->id())
                ->where('status', 'pending')
                ->first();

            if (!$salesPo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sales PO not found or cannot be cancelled'
                ], 404);
            }

            DB::table('t_inventory_send')
                ->where('id', $id)
                ->update([
                    'status' => 'canceled',
                    'update_by' => auth()->user()->username ?? 'sales',
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Sales PO berhasil dibatalkan'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error cancelling Sales PO: ' . $e->getMessage()
            ], 500);
        }
    }
}
