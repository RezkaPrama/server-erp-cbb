<?php

namespace Modules\ReceiptManualInventory\Http\Controllers;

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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Modules\ReceiptManualInventory\Entities\InventoryReceiving;
use Modules\ReceiptManualInventory\Entities\InventoryReceivingDetails;
use Yajra\DataTables\Facades\DataTables;

class ReceiptManualInventoryController extends Controller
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
        abort_if(Gate::denies('penerimaan inventory.index'), 403);

        if ($request->ajax()) {

            $data = InventoryReceiving::with(['warehouse'])
                ->select([
                    't_inventory_receiving.*',
                ])
                ->orderByRaw('created_at DESC')
                ->get();

            // ->with('supplier')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($receiptManual) {
                    return $this->getActionButtons($receiptManual);
                })
                ->addIndexColumn()
                ->editColumn('tgl_terima', function ($row) {
                    return TanggalID($row->tgl_terima);
                })
                ->editColumn('netto_amount', function ($row) {
                    return moneyFormat($row->netto);
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'completed' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">' . $row->status . '</span>';
                })
                ->editColumn('total_terima', function ($row) {
                    return '<span class="badge-light-info">' . $row->total_terima . ' Pack</span>';
                })
                ->rawColumns(['status', 'total_terima', 'action'])
                ->make(true);
        }

        return view('receiptmanualinventory::index');
    }

    private function getActionButtons($receiptManual)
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
                        <a href="' . route('receipt-manual.show', $receiptManual->id) . '" class="menu-link px-3">Lihat</a>
                    </div>';
        if (Auth::check() && Auth::user()->can('penerimaan inventory.edit')) {
            $actions .= '<div class="menu-item px-3">
                        <a href="' . route('receipt-manual.edit', $receiptManual->id) . '" class="menu-link px-3">Edit</a>
                    </div>';
        } else {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
        }

        if (Auth::check() && Auth::user()->can('penerimaan inventory.delete')) {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $receiptManual->id . '" 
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
        abort_if(Gate::denies('penerimaan inventory.create'), 403);
        $warehouse = Warehouse::all();

        return view('receiptmanualinventory::create', compact('warehouse'));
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
            $receiptNumber = $request->no_penerimaan;
            DB::beginTransaction();

            $sourceWarehouseId = 15;

            // Create send header
            $send = DB::table('t_inventory_receiving')->insert([
                'no_penerimaan' => $receiptNumber,
                'tgl_terima' => $request->tgl_terima,
                'periode' => Carbon::parse($request->tgl_terima)->format('ym'),
                'penyerah' => $request->penyerah,
                'j_transaksi' => $request->j_transaksi,
                'id_jenis_barang' => $request->jenis_barang,
                'id_warehouse_to' => $sourceWarehouseId,
                'type' => 'terima',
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
                'status_payment' => 'Belum Lunas',
                'note' => $request->note,
                'create_by' => auth()->user()->username ?? 'system',
                'created_at' => now(),
            ]);

            $sendId = DB::getPdo()->lastInsertId();
            $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();

            // Create send details
            foreach ($uniqueProducts as $product) {
                DB::table('t_inventory_receiving_detail')->insert([
                    'inv_receiving_id' => $sendId,
                    'no_penerimaan' => $receiptNumber,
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
                    'no_penerimaan' => $receiptNumber
                ];
            }, $uniqueProducts);

            // Update stock using service
            $this->stockService->updateStockReceiving(
                $sourceWarehouseId,
                $productsForStockUpdate,
                $receiptNumber
            );

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data pengiriman berhasil disimpan',
                'no_penerimaan' => $receiptNumber
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function store(Request $request)
    // {
    //     try {
    //         // Generate faktur number
    //         $receiptNumber = $request->no_penerimaan;

    //         DB::beginTransaction();

    //         // Validate stock availability
    //         $sourceWarehouseId = 7;
    //         // $this->stockService->validateStock($sourceWarehouseId, $request->products);

    //         // Create send header
    //         $send = DB::table('t_inventory_receiving')->insert([
    //             'no_penerimaan' => $receiptNumber,
    //             'tgl_terima' => $request->tgl_terima,
    //             'periode' => Carbon::parse($request->tgl_terima)->format('ym'),
    //             // 'idemployee' => $request->idemployee,
    //             'penyerah' => $request->penyerah,
    //             'j_transaksi' => $request->j_transaksi,
    //             'id_jenis_barang' => $request->jenis_barang,
    //             'id_warehouse_from' => $sourceWarehouseId,
    //             // 'no_faktur' => $request->no_faktur,
    //             'type' => 'terima',
    //             'status' => 'completed',
    //             'bruto_amount' => $request->bruto_amount,
    //             'discount_percentage' => $request->discount_percentage,
    //             'discount_amount' => $request->discount_amount,
    //             'discount_percentage_2' => $request->discount_percentage2,
    //             'discount_amount_2' => $request->discount_amount2,
    //             'discount_percentage_3' => $request->discount_percentage3,
    //             'discount_amount_3' => $request->discount_amount3,
    //             'total_discount_amount' => $request->total_discount_amount,
    //             'netto_amount' => $request->netto_amount,
    //             'hpp_amount' => $request->hpp_amount,
    //             'total_pack' => $request->total_pack,
    //             'status_payment' => 'Belum Lunas',
    //             'note' => $request->note,
    //             'create_by' => auth()->user()->username ?? 'system',
    //             'created_at' => now(),
    //         ]);

    //         $sendId = DB::getPdo()->lastInsertId();

    //         $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();
    //         // Create send details
    //         foreach ($uniqueProducts as $product) {
    //             DB::table('t_inventory_receiving_detail')->insert([
    //                 'inv_receiving_id' => $sendId,
    //                 'no_penerimaan' => $receiptNumber,
    //                 'id_product' => $product['id_product'],
    //                 'barcode' => $product['barcode'],
    //                 'product_name' => $product['product_name'],
    //                 'qty' => $product['quantity'],
    //                 'quantity_pack' => $product['qty'],
    //                 'price_pack' => $product['price_pack'],
    //                 'sub_total' => $product['subtotal'],
    //                 'hpp' => $product['hpp_pcs']
    //             ]);
    //         }

    //         // Update stock using service
    //         $productsWithFakturNo = array_map(function ($product) use ($receiptNumber) {
    //             $product['no_penerimaan'] = $receiptNumber;
    //             return $product;
    //         }, $uniqueProducts);

    //         $this->stockService->updateStockReceiving(
    //             $sourceWarehouseId,
    //             $productsWithFakturNo,
    //             $receiptNumber
    //         );

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Data pengiriman berhasil disimpan',
    //             'no_penerimaan' => $receiptNumber
    //         ]);
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $receiving = InventoryReceiving::with(['details'])->findOrFail($id);

        return view('receiptmanualinventory::show', compact('receiving'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        abort_if(Gate::denies('penerimaan inventory.edit'), 403);

        $receiving = InventoryReceiving::with('details')->findOrFail($id);
        $warehouses = Warehouse::all();

        return view('receiptmanualinventory::edit', compact('warehouses', 'receiving'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    // public function update(Request $request, $id)
    // {
    //     try {
    //         // Get faktur number
    //         $receiptNumber = $request->no_penerimaan;

    //         DB::beginTransaction();

    //         // Get current send details to revert stock
    //         $currentDetails = DB::table('t_inventory_receiving_detail')
    //             ->where('inv_receiving_id', $id)
    //             ->get();

    //         $sourceWarehouseId = 7; // Harus sama dengan warehouse asal di data asli

    //         // Revert stock changes (kembalikan stok yang sudah dikurangi)
    //         $revertProducts = $currentDetails->map(function ($item) use ($receiptNumber) {
    //             return [
    //                 'id_product' => $item->id_product,
    //                 'barcode' => $item->barcode,
    //                 'product_name' => $item->product_name,
    //                 'qty' => $item->quantity_pack,
    //                 'no_penerimaan' => $receiptNumber
    //             ];
    //         })->toArray();

    //         $this->stockService->updateStockShipping(
    //             $sourceWarehouseId,
    //             $revertProducts,
    //             $receiptNumber . '-reverted'
    //         );

    //         // Hapus detail lama
    //         DB::table('t_inventory_receiving_detail')->where('inv_receiving_id', $id)->delete();

    //         // Update header
    //         DB::table('t_inventory_receiving')->where('id', $id)->update([
    //             'no_penerimaan' => $receiptNumber,
    //             'tgl_terima' => $request->tgl_terima,
    //             'periode' => Carbon::parse($request->tgl_terima)->format('ym'),
    //             // 'idemployee' => $request->idemployee,
    //             'penyerah' => $request->penyerah,
    //             'j_transaksi' => $request->j_transaksi,
    //             'id_jenis_barang' => $request->jenis_barang,
    //             'id_warehouse_from' => $sourceWarehouseId,
    //             // 'no_faktur' => $request->no_faktur,
    //             'type' => 'terima',
    //             'status' => 'completed',
    //             'bruto_amount' => $request->bruto_amount,
    //             'discount_percentage' => $request->discount_percentage,
    //             'discount_amount' => $request->discount_amount,
    //             'discount_percentage_2' => $request->discount_percentage2,
    //             'discount_amount_2' => $request->discount_amount2,
    //             'discount_percentage_3' => $request->discount_percentage3,
    //             'discount_amount_3' => $request->discount_amount3,
    //             'total_discount_amount' => $request->total_discount_amount,
    //             'netto_amount' => $request->netto_amount,
    //             'hpp_amount' => $request->hpp_amount,
    //             'total_pack' => $request->total_pack,
    //             'note' => $request->note,
    //             'update_by' => auth()->user()->username ?? 'system',
    //             'updated_at' => now(),
    //         ]);

    //         $sendId = DB::getPdo()->lastInsertId();

    //         $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();

    //         // Create new details
    //         foreach ($uniqueProducts as $product) {
    //             DB::table('t_inventory_receiving_detail')->insert([
    //                 'inv_receiving_id' => $sendId,
    //                 'no_penerimaan' => $receiptNumber,
    //                 'id_product' => $product['id_product'],
    //                 'barcode' => $product['barcode'],
    //                 'product_name' => $product['product_name'],
    //                 'qty' => $product['quantity'],
    //                 'quantity_pack' => $product['qty'],
    //                 'price_pack' => $product['price_pack'],
    //                 'sub_total' => $product['subtotal'],
    //                 'hpp' => $product['hpp_pcs']
    //             ]);
    //         }

    //         // Validate stock availability for new products
    //         // $this->stockService->validateStock($sourceWarehouseId, $uniqueProducts);

    //         // Update stock for new products
    //         $productsWithFakturNo = array_map(function ($product) use ($receiptNumber) {
    //             $product['no_penerimaan'] = $receiptNumber;
    //             return $product;
    //         }, $uniqueProducts);

    //         $this->stockService->updateStockReceiving(
    //             $sourceWarehouseId,
    //             $productsWithFakturNo,
    //             $receiptNumber . '-updated'
    //         );

    //         DB::commit();
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Data pengiriman berhasil diperbarui',
    //             'no_penerimaan' => $receiptNumber
    //         ]);
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function update(Request $request, $id)
    {
        try {
            // Get receipt number
            $receiptNumber = $request->no_penerimaan;
            $sourceWarehouseId = 15; 

            DB::beginTransaction();

            // Get current receiving details to revert stock
            $currentDetails = DB::table('t_inventory_receiving_detail')
                ->where('inv_receiving_id', $id)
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
            $this->stockService->processStockUpdateForReceiving(
                $sourceWarehouseId,
                $currentProducts,
                $uniqueProducts,
                $receiptNumber
            );

            // Delete old details
            DB::table('t_inventory_receiving_detail')->where('inv_receiving_id', $id)->delete();

            // Update header
            DB::table('t_inventory_receiving')->where('id', $id)->update([
                'no_penerimaan' => $receiptNumber,
                'tgl_terima' => $request->tgl_terima,
                'periode' => Carbon::parse($request->tgl_terima)->format('ym'),
                // 'idemployee' => $request->idemployee,
                'penyerah' => $request->penyerah,
                'j_transaksi' => $request->j_transaksi,
                'id_jenis_barang' => $request->jenis_barang,
                'id_warehouse_to' => $sourceWarehouseId,
                // 'no_faktur' => $request->no_faktur,
                'type' => 'terima',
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
                'note' => $request->notes,
                'update_by' => auth()->user()->username ?? 'system',
                'updated_at' => now(),
            ]);

            // Create new details
            foreach ($uniqueProducts as $product) {
                DB::table('t_inventory_receiving_detail')->insert([
                    'inv_receiving_id' => $id, // Use existing id, not last insert id
                    'no_penerimaan' => $receiptNumber,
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

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data penerimaan berhasil diperbarui',
                'no_penerimaan' => $receiptNumber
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

    public static function generateFaktur()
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
        $latest = InventoryReceiving::where('no_penerimaan', 'LIKE', "%/{$romanMonth}/{$year}/PL")
            ->orderByRaw("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_penerimaan, '/', 1), '/', -1) AS UNSIGNED) DESC")
            ->first();

        // Tentukan nomor urut baru
        $newCode = $latest ? intval(explode('/', $latest->no_penerimaan)[0]) + 1 : 1;

        // Format nomor urut menjadi tiga digit (001, 002, dst.)
        $formattedCode = sprintf('%03d', $newCode);

        // Format akhir sesuai contoh: 012/II/25/PL
        $noPenerimaan = "{$formattedCode}/{$romanMonth}/{$year}/PL";

        return response()->json(['no_penerimaan' => $noPenerimaan]);
    }
}
