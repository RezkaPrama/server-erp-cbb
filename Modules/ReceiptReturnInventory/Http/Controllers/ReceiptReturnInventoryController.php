<?php

namespace Modules\ReceiptReturnInventory\Http\Controllers;

use App\Models\Master\Warehouse;
use App\Services\InventoryStockService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\ReceiptReturnInventory\Entities\InventoryReceivingReturn;
use Yajra\DataTables\Facades\DataTables;

class ReceiptReturnInventoryController extends Controller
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
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('returpenerimaan inventory.index'), 403);

        if ($request->ajax()) {

            $data = InventoryReceivingReturn::with(['warehouse'])
                ->select([
                    't_inventory_receiving_return.*',
                ])
                ->orderByRaw('created_at DESC')
                ->get();

            // ->with('supplier')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($receiptReturn) {
                    return $this->getActionButtons($receiptReturn);
                })
                ->addIndexColumn()
                ->editColumn('tgl_terima', function ($row) {
                    return TanggalID($row->tgl_terima);
                })
                ->editColumn('netto_amount', function ($row) {
                    return moneyFormat($row->netto_amount);
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'completed' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">' . $row->status . '</span>';
                })
                ->editColumn('total_pack', function ($row) {
                    return '<span class="badge-light-info">' . $row->total_pack . ' Pack</span>';
                })
                ->rawColumns(['status', 'total_pack', 'action'])
                ->make(true);
        }

        return view('receiptreturninventory::index');
    }

    private function getActionButtons($receiptReturn)
    {
        $actions = '<td class="text-end">';

        $actions .= '
                    <a href="javascript:void(0);" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">  
                    Actions
                        <span class="svg-icon svg-icon-5 m-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span>
                    </a>
                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

        // Tombol Show
        $actions .= '<div class="menu-item px-3">
                        <a href="' . route('receipt-return.show', $receiptReturn->id) . '" class="menu-link px-3">Lihat</a>
                    </div>';
        if (Auth::check() && Auth::user()->can('penerimaan inventory.edit')) {
            $actions .= '<div class="menu-item px-3">
                        <a href="' . route('receipt-return.edit', $receiptReturn->id) . '" class="menu-link px-3">Edit</a>
                    </div>';
        } else {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
        }

        if (Auth::check() && Auth::user()->can('penerimaan inventory.delete')) {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $receiptReturn->id . '" 
                        data-token="' . csrf_token() . '">Delete</a>
                    </div>';
        } else {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
                    </div>';
        }

        $actions .= '</div>';
        $actions .= '</td>';
        return $actions;
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        abort_if(Gate::denies('returpenerimaan inventory.create'), 403);
        $warehouse = Warehouse::all();

        return view('receiptreturninventory::create', compact('warehouse'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        try {
            // Generate faktur number
            $receiptNumber = $request->no_retur_penerimaan;
            DB::beginTransaction();

            $sourceWarehouseId = 15;

            // Create send header
            $send = DB::table('t_inventory_receiving_return')->insert([
                'no_retur_penerimaan' => $receiptNumber,
                'tgl_retur_penerimaan' => $request->tgl_retur_penerimaan,
                'periode' => Carbon::parse($request->tgl_terima)->format('ym'),
                'penerima' => $request->penerima,
                'j_transaksi' => $request->j_transaksi,
                'id_jenis_barang' => $request->jenis_barang,
                'id_warehouse_to' => $request->id_warehouse_to,
                'type' => 'kirim',
                'status' => 'completed',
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
                'total_pack' => $request->total_pack,
                'note' => $request->note,
                'create_by' => auth()->user()->username ?? 'system',
                'created_at' => now(),
            ]);

            $sendId = DB::getPdo()->lastInsertId();
            $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();

            // Create send details
            foreach ($uniqueProducts as $product) {
                DB::table('t_inventory_receiving_return_detail')->insert([
                    'inv_receiving_return_id' => $sendId,
                    'no_retur_penerimaan' => $receiptNumber,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['quantity'],
                    'quantity_pack' => $product['qty'],
                    'price_pack' => $product['price_pack'],
                    'sub_total' => $product['subtotal'],
                    'hpp' => $product['hpp_pcs']
                ]);
            }

            // Prepare products for stock service with correct field names
            $productsForStockUpdate = array_map(function ($product) use ($receiptNumber) {
                return [
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['qty'], // Make sure this matches what updateStock expects
                    'no_retur_penerimaan' => $receiptNumber
                ];
            }, $uniqueProducts);

            // Update stock using service
            $this->stockService->updateStockShipping(
                $sourceWarehouseId,
                $productsForStockUpdate,
                $receiptNumber
            );

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data Retur Penerimaan berhasil disimpan',
                'no_retur_penerimaan' => $receiptNumber
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $receivingReturn = InventoryReceivingReturn::with(['details'])->findOrFail($id);

        return view('receiptreturninventory::show', compact('receivingReturn'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        abort_if(Gate::denies('returpenerimaan inventory.edit'), 403);

        $receivingReturn = InventoryReceivingReturn::with('details')->findOrFail($id);
        $warehouses = Warehouse::all();

        return view('receiptreturninventory::edit', compact('receivingReturn', 'warehouses'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    /**
     * Update the specified receipt return in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            // Get faktur number
            $receiptNumber = $request->no_retur_penerimaan;
            $sourceWarehouseId = 15; 

            DB::beginTransaction();

            // Get current send details to revert stock
            $currentDetails = DB::table('t_inventory_receiving_return_detail')
                ->where('inv_receiving_return_id', $id)
                ->get();


            // Map current details to format needed for stock service
            $currentProducts = $currentDetails->map(function ($item) {
                return [
                    'id_product' => $item->id_product,
                    'barcode' => $item->barcode,
                    'product_name' => $item->product_name,
                    'qty' => $item->quantity_pack
                ];
            })->toArray();

            // Map new products from the request
            $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();

             // Process stock changes in the correct order using the new method
             $this->stockService->processStockUpdateForShipping(
                $sourceWarehouseId,
                $currentProducts,
                $uniqueProducts,
                $receiptNumber
            );

            // Hapus detail lama
            DB::table('t_inventory_receiving_return_detail')->where('inv_receiving_return_id', $id)->delete();

            // Update header
            DB::table('t_inventory_receiving_return')->where('id', $id)->update([
                'no_retur_penerimaan' => $receiptNumber,
                'tgl_retur_penerimaan' => $request->tgl_retur_penerimaan,
                'periode' => Carbon::parse($request->tgl_terima)->format('ym'),
                'penerima' => $request->penerima,
                'j_transaksi' => $request->j_transaksi,
                'id_jenis_barang' => $request->jenis_barang,
                'id_warehouse_to' => $request->id_warehouse_to,
                'type' => 'kirim',
                'status' => 'completed',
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
                'total_pack' => $request->total_pack,
                'note' => $request->note,
                'update_by' => auth()->user()->username ?? 'system',
                'updated_at' => now(),
            ]);

            $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();

            // Create new details
            foreach ($uniqueProducts as $product) {
                DB::table('t_inventory_receiving_return_detail')->insert([
                    'inv_receiving_return_id' => $id,
                    'no_retur_penerimaan' => $receiptNumber,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['quantity'],
                    'quantity_pack' => $product['qty'],
                    'price_pack' => $product['price_pack'],
                    'sub_total' => $product['subtotal'],
                    'hpp' => $product['hpp_pcs']
                    // 'note' => $product['note'] ?? null
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data pengiriman berhasil diperbarui',
                'no_faktur' => $receiptNumber
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    public static function generateNoRetur()
    {
        $year = date('y'); // Ambil dua digit tahun (misal: 25 untuk tahun 2025)
        $month = date('n'); // Ambil angka bulan tanpa leading zero (1-12)

        // Daftar bulan dalam angka ke romawi
        $romanMonths = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];

        $romanMonth = $romanMonths[$month];

        // Ambil nomor urut terbesar berdasarkan format kode baru
        $latest = InventoryReceivingReturn::where('no_retur_penerimaan', 'LIKE', "%/{$romanMonth}/{$year}/RR")
            ->orderByRaw("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_retur_penerimaan, '/', 1), '/', -1) AS UNSIGNED) DESC")
            ->first();

        // Tentukan nomor urut baru
        $newCode = $latest ? intval(explode('/', $latest->no_retur_penerimaan)[0]) + 1 : 1;

        // Format nomor urut menjadi tiga digit (001, 002, dst.)
        $formattedCode = sprintf('%03d', $newCode);

        // Format akhir sesuai contoh: 003/II/25/RR
        $noReturReceipt = "{$formattedCode}/{$romanMonth}/{$year}/RR";

        return response()->json(['no_retur_penerimaan' => $noReturReceipt]);
    }
}
