<?php

namespace Modules\SendOnlineManufacture\Http\Controllers;

use App\Models\Master\Customer;
use App\Models\Master\Employee;
use App\Models\Master\JenisBarang;
use App\Models\Master\Warehouse;
use App\Services\InventoryStockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\SendManualInventory\Entities\InventorySend;
use Modules\SendOnlineManufacture\Entities\ManufactureSendOnline;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class SendOnlineManufactureController extends Controller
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
        abort_if(Gate::denies('pengiriman online.index'), 403);

        if ($request->ajax()) {
            $data = ManufactureSendOnline::with(['employee', 'jenisBarang', 'warehouse'])
                ->select([
                    't_manufacture_send_online.*',
                ])
                ->when(request('search.value'), function ($query, $searchValue) {
                    $query->where(function ($q) use ($searchValue) {
                        $q->whereHas('employee', function ($q) use ($searchValue) {
                            $q->where('nama', 'like', "%{$searchValue}%");
                        })

                            ->orWhere('no_faktur', 'like', "%{$searchValue}%")
                        ;
                    });
                });

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return $this->getActionButtons($row);
                })
                ->addColumn('warehouse_name', function ($row) {
                    return '<span class="badge-light-success">' . $row->warehouse->name . ' </span>';
                })
                ->addColumn('nama_jenis_barang', function ($row) {
                    return $row->jenisBarang ? $row->jenisBarang->nama_jenis_barang : 'N/A';
                })
                ->editColumn('j_transaksi', function ($row) {
                    return '<span class="badge-light-primary">' . $row->j_transaksi . '</span>';
                })
                ->editColumn('j_barang', function ($row) {
                    return '<span class="badge-light-danger">' . $row->j_barang . '</span>';
                })
                ->editColumn('total_pack', function ($row) {
                    return '<span class="badge-light-success">' . $row->total_pack . ' Ls</span>';
                })
                ->editColumn('tgl_faktur', function ($row) {
                    return TanggalID($row->tgl_faktur);
                })
                ->editColumn('bruto_amount', function ($row) {
                    return moneyFormat($row->bruto_amount);
                })
                ->editColumn('discount_amount', function ($row) {
                    return moneyFormat($row->discount_amount);
                })
                ->editColumn('discount_amount_2', function ($row) {
                    return moneyFormat($row->discount_amount_2);
                })
                ->editColumn('discount_amount_3', function ($row) {
                    return moneyFormat($row->discount_amount_3);
                })
                ->editColumn('total_discount_amount', function ($row) {
                    return moneyFormat($row->total_discount_amount);
                })
                ->editColumn('netto_amount', function ($row) {
                    return moneyFormat($row->netto_amount);
                })
                ->editColumn('hpp_amount', function ($row) {
                    return moneyFormat($row->hpp_amount);
                })
                ->editColumn('shipping_amount', function ($row) {
                    return moneyFormat($row->shipping_amount);
                })

                ->editColumn('status_faktur', function ($row) {
                    $statusClass = $row->status_faktur == 'BERLAKU' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">BERLAKU</span>';
                })
                ->editColumn('status_active', function ($row) {
                    $statusClass = $row->status_active == 'Active' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">Active</span>';
                })
                ->rawColumns([
                    'action',
                    'employee_name',
                    'j_transaksi',
                    'warehouse_name',
                    'j_barang',
                    'total_pasang',
                    'status_faktur',
                    'status_active',
                    'total_pack'
                ])
                ->make(true);
        }


        return view('sendonlinemanufacture::index');
    }

    private function getActionButtons($data)
    {
        $buttons = '<td class="text-end">';

        // Tombol dropdown untuk Action
        $buttons .= '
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
        $buttons .= '<div class="menu-item px-3">
            <a href="' . route('send-online.show', $data->id) . '" class="menu-link px-3">Lihat</a>
        </div>';

        // Tombol Print
        $buttons .= '<div class="menu-item px-3">
            <a href="' . route('admin.send-online.print', $data->id) . '" class="menu-link px-3">Print</a>
        </div>';

        // Tombol Edit
        if (Auth::check() && Auth::user()->can('pengiriman online.edit')) {
            $buttons .= '<div class="menu-item px-3">
                <a href="' . route('send-online.edit', $data->id) . '" class="menu-link px-3">Edit</a>
            </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
                <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
            </div>';
        }

        // Tombol Delete
        if (Auth::check() && Auth::user()->can('pengiriman online.delete')) {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
        </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
        </div>';
        }

        $buttons .= '</div>';
        $buttons .= '</td>';

        return $buttons;
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        abort_if(Gate::denies('pengiriman online.create'), 403);

        $j_barang = JenisBarang::all();

        // $employee = Employee::all();
        $employee = Employee::where('iddept', 'D-007')->get();

        $customer = Customer::where('cust_online', 1)->get();
        $warehouses = Warehouse::where('warehouse_produksi', 2)->get();

        return view('sendonlinemanufacture::create', compact('j_barang', 'employee', 'customer', 'warehouses'));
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
            $fakturNumber = $request->no_faktur;

            DB::beginTransaction();

            // Validate stock availability
            $sourceWarehouseId = $request->id_warehouse;
            $this->stockService->validateStock($sourceWarehouseId, $request->products);

            // Create send header
            $send = DB::table('t_manufacture_send_online')->insert([
                'no_faktur' => $fakturNumber,
                'tgl_faktur' => $request->tgl_faktur,
                'periode' => Carbon::parse($request->tgl_faktur)->format('ym'),
                'idemployee' => $request->idemployee,
                'id_cust' => $request->id_cust,

                'cust_name' => $request->cust_name,
                'cust_phone' => $request->cust_phone,
                'cust_address' => $request->address_name,
                'cust_rt_rw' => $request->rt_rw,
                'cust_kel' => $request->kel,
                'cust_kec' => $request->kec,
                'cust_kota_kab' => $request->kota_kab,
                'cust_kota_provinsi' => $request->provinsi,

                'j_transaksi' => $request->j_transaksi,
                'id_jenis_barang' => $request->jenis_barang,
                'id_warehouse_from' => $sourceWarehouseId,
                //  'id_warehouse_to' => $request->id_warehouse_to,
                'no_po' => $request->no_po,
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
                'status_active' => 'Active',
                'status_payment' => 'Belum Lunas',
                'note' => $request->note,
                'create_by' => auth()->user()->username ?? 'system',
                'created_at' => now(),
            ]);

            $sendId = DB::getPdo()->lastInsertId();

            $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();
            // Create send details
            foreach ($uniqueProducts as $product) {
                DB::table('t_manufacture_send_online_detail')->insert([
                    'inv_send_id' => $sendId,
                    'no_faktur' => $fakturNumber,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['quantity'],
                    'quantity_pack' => $product['qty'],
                    'price_pack' => $product['price_pack'],
                    // 'price_pcs' => $product['price_pcs'],
                    'sub_total' => $product['subtotal'],
                    'hpp' => $product['hpp_pcs'],
                    'note' => $product['note'] ?? null
                ]);
            }

            // Update stock using service
            $productsWithFakturNo = array_map(function ($product) use ($fakturNumber) {
                $product['no_pengiriman'] = $fakturNumber;
                return $product;
            }, $uniqueProducts);

            $this->stockService->updateStockShipping(
                $sourceWarehouseId,
                $productsWithFakturNo,
                $fakturNumber
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data pengiriman berhasil disimpan',
                'no_faktur' => $fakturNumber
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
        $sendOnline = ManufactureSendOnline::with(['details', 'customer', 'employee', 'jenisBarang'])->findOrFail($id);

        return view('sendonlinemanufacture::show', compact('sendOnline'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        abort_if(Gate::denies('pengiriman online.edit'), 403);

        $j_barang = JenisBarang::all();
        $employee = Employee::where('iddept', 'D-007')->get();
        $customer = Customer::all();
        $warehouses = Warehouse::where('warehouse_produksi', 2)->get();

        $send = ManufactureSendOnline::with('details')->findOrFail($id);

        return view('sendonlinemanufacture::edit', compact('send', 'customer', 'employee', 'j_barang', 'warehouses'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        try {
            // Get faktur number
            $fakturNumber = $request->no_faktur;
            $sourceWarehouseId = $request->id_warehouse;

            DB::beginTransaction();

            // Get current send details to revert stock
            $currentDetails = DB::table('t_manufacture_send_online_detail')
                ->where('inv_send_id', $id)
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
                $fakturNumber
            );

            // Hapus detail lama
            DB::table('t_manufacture_send_online_detail')->where('inv_send_id', $id)->delete();

            // Update header
            DB::table('t_manufacture_send_online')->where('id', $id)->update([
                'tgl_faktur' => $request->tgl_faktur,
                'periode' => Carbon::parse($request->tgl_faktur)->format('ym'),
                'idemployee' => $request->idemployee,
                'id_cust' => $request->id_cust,
                'j_transaksi' => $request->j_transaksi,
                'id_jenis_barang' => $request->jenis_barang,
                'id_warehouse_from' => $sourceWarehouseId,
                // 'id_warehouse_to' => $request->id_warehouse_to,
                'no_po' => $request->no_po,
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
                DB::table('t_manufacture_send_online_detail')->insert([
                    'inv_send_id' => $id,
                    'no_faktur' => $fakturNumber,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['quantity'],
                    'quantity_pack' => $product['qty'],
                    'price_pack' => $product['price_pack'],
                    'sub_total' => $product['subtotal'],
                    'hpp' => $product['hpp_pcs'],
                    'note' => $product['note'] ?? null
                ]);
            }

            // // Validate stock availability for new products
            // $this->stockService->validateStock($sourceWarehouseId, $uniqueProducts);

            // // Update stock for new products
            // $productsWithFakturNo = array_map(function ($product) use ($fakturNumber) {
            //     $product['no_pengiriman'] = $fakturNumber;
            //     return $product;
            // }, $uniqueProducts);

            // $this->stockService->updateStockShipping(
            //     $sourceWarehouseId,
            //     $productsWithFakturNo,
            //     $fakturNumber . '-updated'
            // );

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Data pengiriman berhasil diperbarui',
                'no_faktur' => $fakturNumber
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

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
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
        $latest = ManufactureSendOnline::where('no_faktur', 'LIKE', "%/{$romanMonth}/{$year}/PJ")
            ->orderByRaw("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_faktur, '/', 1), '/', -1) AS UNSIGNED) DESC")
            ->first();

        // Tentukan nomor urut baru
        $newCode = $latest ? intval(explode('/', $latest->no_faktur)[0]) + 1 : 1;

        // Format nomor urut menjadi tiga digit (001, 002, dst.)
        $formattedCode = sprintf('%03d', $newCode);

        // Format akhir sesuai contoh: 012/II/25/PJ
        $noFaktur = "{$formattedCode}/{$romanMonth}/{$year}/PJ";

        return response()->json(['no_faktur' => $noFaktur]);
    }

    public function printPDF($id)
    {
        $send = ManufactureSendOnline::with('details')->findOrFail($id);

        // Pastikan no_faktur tidak mengandung karakter ilegal
        $noFaktur = Str::slug($send->no_faktur, '-');

        $pdf = Pdf::loadView('sendonlinemanufacture::print', compact('send'));

        return $pdf->stream('invoice-' . $noFaktur . '.pdf');
    }
}
