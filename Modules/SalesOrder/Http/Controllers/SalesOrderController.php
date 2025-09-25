<?php

namespace Modules\SalesOrder\Http\Controllers;

use App\Models\Master\Customer;
use App\Models\Master\Employee;
use App\Models\Master\JenisBarang;
use App\Services\InventoryStockService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Modules\SalesOrder\Entities\SalesOrder;
use Yajra\DataTables\Facades\DataTables;

class SalesOrderController extends Controller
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
        abort_if(Gate::denies('sales order.index'), 403);

        if ($request->ajax()) {
            $data = SalesOrder::with(['employee', 'customer', 'jenisBarang'])
                ->select([
                    't_crm_sales_order.*',
                ])
                ->when(request('search.value'), function ($query, $searchValue) {
                    $query->where(function ($q) use ($searchValue) {
                        $q->whereHas('employee', function ($q) use ($searchValue) {
                            $q->where('nama', 'like', "%{$searchValue}%");
                        })
                            ->orWhereHas('customer', function ($q) use ($searchValue) {
                                $q->where('nama', 'like', "%{$searchValue}%");
                            })
                            ->orWhere('code', 'like', "%{$searchValue}%")
                        ;
                    });
                });

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return $this->getActionButtons($row);
                })
                // ->addColumn('employee_name', function ($row) {
                //     // return $row->employee ? $row->employee->nama : 'N/A';
                //     return '<span class="badge-light-warning">' . $row->employee->nama . ' </span>';
                // })
                ->addColumn('customer_name', function ($row) {
                    return '<span class="badge-light-success">' . $row->customer->nama . ' </span>';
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
                ->editColumn('total_qty_pack', function ($row) {
                    return '<span class="badge-light-success">' . $row->total_qty_pack . ' Ls</span>';
                })
                ->editColumn('discount_percentage', function ($row) {
                    return '<span class="badge-light-info">' . $row->discount_percentage . ' %</span>';
                })
                ->editColumn('discount_percentage_2', function ($row) {
                    return '<span class="badge-light-info">' . $row->discount_percentage_2 . ' %</span>';
                })
                ->editColumn('discount_percentage_3', function ($row) {
                    return '<span class="badge-light-info">' . $row->discount_percentage_3 . ' %</span>';
                })
                ->editColumn('date', function ($row) {
                    return TanggalID($row->date);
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

                ->editColumn('status', function ($row) {
                    $statusClasses = [
                        'OnProgress' => 'badge-light-warning',
                        'asup pending' => 'badge-light-warning',
                        'asup approved' => 'badge-light-info',
                        'rsm pending' => 'badge-light-warning',
                        'rsm approved' => 'badge-light-primary',
                        'akunting pending' => 'badge-light-warning',
                        'akunting approved' => 'badge-light-dark',
                        'PO Sudah Terbuat' => 'badge-light-success',
                        'received' => 'badge-light-success',
                        'rejected' => 'badge-light-danger',
                        'revisi' => 'badge-light-warning',
                        'Cancel' => 'badge-light-danger',
                    ];

                    $statusClass = $statusClasses[$row->status] ?? 'badge-light-default';

                    $html = '<div class="d-flex flex-column">';
                    $html .= '<span class="badge ' . $statusClass . ' mb-1"><center>' . ucfirst(str_replace('_', ' ', $row->status)) . '</center></span>';

                    return $html;

                    // return '<span class="badge ' . $statusClass . '">' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';
                })
                ->editColumn('status_active', function ($row) {
                    $statusClass = $row->status_active == 'Active' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">Active</span>';
                })
                ->rawColumns([
                    'action',
                    'customer_name',
                    'j_transaksi',
                    'j_barang',
                    'total_pasang',
                    'status',
                    'status_active',
                    'total_qty_pack',
                    'discount_percentage',
                    'discount_percentage_2',
                    'discount_percentage_3',
                ])
                ->make(true);
        }

        return view('salesorder::index');
    }

    private function getActionButtons($po)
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
            <a href="' . route('sales-order.show', $po->id) . '" class="menu-link px-3">Lihat</a>
        </div>';

        // Tombol Edit
        if (Auth::check() && Auth::user()->can('sales order.edit') && $po->rejection_production_note !== 'Cancel' && $po->rejection_finance_note !== 'Cancel' && $po->status !== 'received') {
            $buttons .= '<div class="menu-item px-3">
                <a href="' . route('sales-order.edit', $po->id) . '" class="menu-link px-3">Edit</a>
            </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
                <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
            </div>';
        }

        // Tombol Delete
        if (Auth::check() && Auth::user()->can('sales order.delete')) {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
            data-id="' . $po->id . '" 
            data-token="' . csrf_token() . '">Delete</a>
        </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
        </div>';
        }

        // Verifikasi berdasarkan status
        switch ($po->status) {
            case 'logistics_pending':
                if (Auth::check() && Auth::user()->can('sales order.logistics_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify.logistics.show', $po->id) . '" class="menu-link px-3">Verifikasi </a>
                    
                </div>';
                }
                break;

            case 'production_pending':
                if (Auth::check() && Auth::user()->can('sales order.production_director_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify.production.show', $po->id) . '" class="menu-link px-3">Verifikasi </a>
                </div>';
                }
                break;

            case 'finance_pending':
                if (Auth::check() && Auth::user()->can('sales order.finance_director_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify.finance.show', $po->id) . '" class="menu-link px-3">Verifikasi </a>
                </div>';
                }
                break;
        }

        switch ($po->status) {
            case 'PO Sudah Terbuat':
                if (Auth::check() && Auth::user()->can('sales order.logistics_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify-received.logistics.show', $po->id) . '" class="menu-link px-3">Verifikasi Terima Barang</a>
                    
                </div>';
                }
                break;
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
        abort_if(Gate::denies('sales order.create'), 403);

        $j_barang = JenisBarang::all();

        // $employee = Employee::all();
        $employee = Employee::where('iddept', 'D-007')->get();

        $customer = Customer::all();

        return view('salesorder::create', compact('j_barang', 'employee', 'customer'));
    }

    public function getCustomerReceivables(Request $request)
    {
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
                'c.nama as nama_customer',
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
            'receivables' => $receivables,
            'total_receivables' => $receivables->sum('sisa_piutang'),
            'total_all_receivables' => $totalAllReceivables,
            'total_receivables_count' => $totalReceivablesCount
        ]);
    }

    // Method untuk melihat semua piutang customer
    public function allReceivables($customerId)
    {
        // Subquery untuk menghitung total pembayaran untuk tiap piutang
        $totalPayments = DB::table('t_acc_pembayaran_piutang')
            ->select('no_piutang', DB::raw('SUM(total) as total_bayar'))
            ->groupBy('no_piutang');

        // Query untuk mendapatkan semua piutang customer
        $receivables = DB::table('t_acc_piutang as p')
            ->leftJoin('m_customer as c', 'p.id_cust', '=', 'c.idcust')
            ->leftJoinSub($totalPayments, 'pb', function ($join) {
                $join->on('p.no_piutang', '=', 'pb.no_piutang');
            })
            ->select(
                'p.*',
                'c.nama as nama_customer',
                DB::raw('(p.netto - COALESCE(pb.total_bayar, 0)) as sisa_piutang')
            )
            ->whereRaw('(p.netto - COALESCE(pb.total_bayar, 0)) > 0')
            ->where('p.id_cust', $customerId)
            ->orderBy('p.create_date', 'DESC')
            ->get();

        // Tampilkan view dengan data piutang
        return view('sales.order.all_receivables', [
            'receivables' => $receivables,
            'customer' => DB::table('m_customer')->where('idcust', $customerId)->first()
        ]);
    }

    public function getCustomerInvoiceNotes(Request $request)
    {
        $customerId = $request->customer_id;

        // Subquery untuk menghitung total pembayaran untuk tiap piutang
        $totalPayments = DB::table('t_acc_pembayaran_piutang')
            ->select('no_piutang', DB::raw('SUM(total) as total_bayar'))
            ->groupBy('no_piutang');

        // Cek piutang yang belum lunas
        $unpaidReceivables = DB::table('t_acc_piutang as p')
            ->leftJoinSub($totalPayments, 'pb', function ($join) {
                $join->on('p.no_piutang', '=', 'pb.no_piutang');
            })
            ->where('p.id_cust', $customerId)
            ->whereRaw('(p.netto - COALESCE(pb.total_bayar, 0)) > 0')
            ->count();

        // Generate note jika ada piutang yang belum lunas
        $autoNote = '';
        if ($unpaidReceivables > 0) {
            $autoNote = "PERHATIAN: Customer ini memiliki {$unpaidReceivables} faktur piutang yang belum lunas. Harap konfirmasi pembayaran sebelum pemrosesan order baru.";
        }

        return response()->json([
            'auto_note' => $autoNote
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

     public function store(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'code' => 'required|string|unique:t_crm_sales_order,code',
                'cust_name' => 'required|string',
            ]);

            $code = $request->code;

            // Mulai transaksi database
            DB::beginTransaction();

            // Validasi stok jika diperlukan
            $sourceWarehouseId = 15; // Warehouse ID default
            $this->stockService->validateStock($sourceWarehouseId, $request->products);

            // Set default status if not provided
            $status = $request->status ?? 'OnProgress';

            // Create sales order
            $salesOrder = DB::table('t_crm_sales_order')->insertGetId([
                'date' => $request->date,
                // 'date_process' => $request->date_process ?? now(),
                'code' => $request->code,
                'periode' => Carbon::parse($request->date)->format('ym'),
                'id_sales_order' => auth()->user()->id,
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
                'created_by' => auth()->user()->username ?? 'system',
                'created_at' => now(),
            ]);

            $sendId = DB::getPdo()->lastInsertId();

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
                    // 'price_pcs' => $product['price_pcs'],
                    'sub_total' => $product['subtotal'],
                    'hpp' => $product['hpp_pcs'],
                    'note' => $product['note'] ?? null

                    // 'sales_order_id' => $salesOrder,
                    // 'id_product' => $product['id_product'],
                    // 'barcode' => $product['barcode'],
                    // 'product_name' => $product['product_name'],
                    // 'qty' => $product['quantity'], // Use a single quantity field
                    // 'quantity_pack' => $product['qty'],
                    // 'price_pack' => $product['price_pack'],
                    // 'sub_total' => $product['subtotal'],
                    // 'hpp' => $product['hpp_pcs'],
                    // 'note' => $product['note'] ?? null
                ]);
            }

            // Update stock using service
            $productsWithFakturNo = array_map(function ($product) use ($code) {
                $product['no_pengiriman'] = $code;
                return $product;
            }, $uniqueProducts);

            $this->stockService->updateStockShipping(
                $sourceWarehouseId,
                $productsWithFakturNo,
                $code
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sales order berhasil disimpan',
                'order_code' => $request->code
            ]);
        } catch (ValidationException $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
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
    //         $fakturNumber = $request->no_faktur;

    //         DB::beginTransaction();

    //         // Validate stock availability
    //         $sourceWarehouseId = 15;
    //         $this->stockService->validateStock($sourceWarehouseId, $request->products);

    //         // Create send header
    //         $send = DB::table('t_inventory_send')->insert([
    //             'no_faktur' => $fakturNumber,
    //             'tgl_faktur' => $request->tgl_faktur,
    //             'periode' => Carbon::parse($request->tgl_faktur)->format('ym'),
    //             'idemployee' => $request->idemployee,
    //             'id_cust' => $request->id_cust,
    //             'j_transaksi' => $request->j_transaksi,
    //             'id_jenis_barang' => $request->jenis_barang,
    //             'id_warehouse_from' => $sourceWarehouseId,
    //             'id_warehouse_to' => $request->id_warehouse_to,
    //             'no_po' => $request->no_po,
    //             'type' => 'kirim',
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
    //             'status_active' => 'Active',
    //             'status_payment' => 'Belum Lunas',
    //             'note' => $request->note,
    //             'create_by' => auth()->user()->username ?? 'system',
    //             'created_at' => now(),
    //         ]);

    //         $sendId = DB::getPdo()->lastInsertId();

    //         $uniqueProducts = collect($request->products)->unique('id_product')->values()->all();
    //         // Create send details
    //         foreach ($uniqueProducts as $product) {
    //             DB::table('t_inventory_send_detail')->insert([
    //                 'inv_send_id' => $sendId,
    //                 'no_faktur' => $fakturNumber,
    //                 'id_product' => $product['id_product'],
    //                 'barcode' => $product['barcode'],
    //                 'product_name' => $product['product_name'],
    //                 'qty' => $product['quantity'],
    //                 'quantity_pack' => $product['qty'],
    //                 'price_pack' => $product['price_pack'],
    //                 // 'price_pcs' => $product['price_pcs'],
    //                 'sub_total' => $product['subtotal'],
    //                 'hpp' => $product['hpp_pcs'],
    //                 'note' => $product['note'] ?? null
    //             ]);
    //         }

    //         // Update stock using service
    //         $productsWithFakturNo = array_map(function ($product) use ($fakturNumber) {
    //             $product['no_pengiriman'] = $fakturNumber;
    //             return $product;
    //         }, $uniqueProducts);

    //         $this->stockService->updateStockShipping(
    //             $sourceWarehouseId,
    //             $productsWithFakturNo,
    //             $fakturNumber
    //         );

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Data pengiriman berhasil disimpan',
    //             'no_faktur' => $fakturNumber
    //         ]);
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    // $status_class = '';
    // if ($r->status == 'Draft') {
    //     $status_class = 'text-bg-warning';
    // } else if ($r->status == 'OnProgress') {
    //     $status_class = 'text-bg-secondary';
    // } else if ($r->status == 'Approval by ASUP') {
    //     $status_class = 'text-bg-success';
    // } else if ($r->status == 'Approval by RSM') {
    //     $status_class = 'text-bg-success';
    // } else if ($r->status == 'Approval by Admin Cabang') {
    //     $status_class = 'text-bg-success';
    // } else if ($r->status == 'Approval by admin') {
    //     $status_class = 'text-bg-teal';
    // } else if ($r->status == 'COMPLETED') {
    //     $status_class = 'text-bg-success';
    // } else if ($r->status == 'SUDAH DIKIRIM') {
    //     $status_class = 'text-bg-success';
    // } else if ($r->status == 'Approval Akunting') {
    //     $status_class = 'text-bg-teal';
    // } else if ($r->status == 'SIAP KIRIM') {
    //     $status_class = 'text-bg-yellow';
    // } else if ($r->status == 'Rejected by ASUP') {
    //     $status_class = 'text-bg-danger';
    // } else if ($r->status == 'Rejected by Akunting') {
    //     $status_class = 'text-bg-danger';
    // } else if ($r->status == 'Rejected by RSM') {
    //     $status_class = 'text-bg-danger';
    // } else if ($r->status == 'SUDAH DITERIMA TOKO') {
    //     $status_class = 'text-bg-indigo';
    // }

    

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('salesorder::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('salesorder::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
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

    public function generateFaktur(Request $request)
    {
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
    }
}
