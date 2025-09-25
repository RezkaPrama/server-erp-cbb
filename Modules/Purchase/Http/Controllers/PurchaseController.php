<?php

namespace Modules\Purchase\Http\Controllers;

use App\Models\Master\Product;
use App\Models\Master\Supplier;
use App\Services\RawMaterialsStockService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Modules\Purchase\Entities\Debt;
use Modules\Purchase\Entities\Purchase;
use Modules\Purchase\Entities\PurchaseDetail;
use Modules\PurchaseReturn\Entities\PurchaseReturn;
use Modules\PurchaseReturn\Entities\PurchaseReturnDetails;
use Yajra\DataTables\DataTables;

class PurchaseController extends Controller
{

    protected $stockService;

    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function __construct(RawMaterialsStockService $stockService)
    {
        $this->stockService = $stockService;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function index(Request $request)
    {
        abort_if(Gate::denies('pembelian manufaktur.index'), 403);

        if ($request->ajax()) {

            $data = Purchase::select([
                'id',
                'date',
                'reference',
                'supplier_name',
                'total_amount',
                'top',
                'status',
                'payment_status',
                'payment_method',
                'note',
                'logistics_note',
                'production_note',
                'finance_note',
                'rejection_logistics_note',
                'rejection_production_note',
                'rejection_finance_note',
                'created_at',
                'updated_at'
            ])
                ->with('supplier')
                ->orderByRaw('CASE 
                WHEN updated_at IS NOT NULL THEN updated_at 
                ELSE created_at 
            END DESC')
                ->get();
            return DataTables::of($data)
                ->addColumn('action', function ($purchase) {
                    return $this->getActionButtons($purchase);
                })
                ->addIndexColumn()
                ->editColumn('date', function ($row) {
                    return TanggalID($row->date);
                })
                ->editColumn('total_amount', function ($row) {
                    return moneyFormat($row->total_amount);
                })
                // ->editColumn('status', function ($row) {
                //     $statusClasses = [
                //         'draft' => 'badge-light-secondary',
                //         'logistics_pending' => 'badge-light-warning',
                //         'logistics_approved' => 'badge-light-info',
                //         'production_pending' => 'badge-light-warning',
                //         'production_approved' => 'badge-light-primary',
                //         'finance_pending' => 'badge-light-warning',
                //         'finance_approved' => 'badge-light-dark',
                //         'PO Sudah Terbuat' => 'badge-light-success',
                //         'received' => 'badge-light-success',
                //         'rejected' => 'badge-light-danger',
                //         'revisi' => 'badge-light-warning',
                //         'Cancel' => 'badge-light-danger',
                //     ];

                //     $statusClass = $statusClasses[$row->status] ?? 'badge-light-default';

                //     $html = '<div class="d-flex flex-column">';
                //     $html .= '<span class="badge ' . $statusClass . ' mb-1"><center>' . ucfirst(str_replace('_', ' ', $row->status)) . '</center></span>';

                //     // Add rejection note if status is 'revisi'
                //     if ($row->status === 'revisi') {
                //         // Check each rejection note field and display the first non-null value
                //         $rejectionNote = null;
                //         $rejectionSource = '';

                //         if (!empty($row->rejection_logistics_note)) {
                //             $rejectionNote = $row->rejection_logistics_note;
                //             $rejectionSource = 'Logistics';
                //         } elseif (!empty($row->rejection_production_note)) {
                //             $rejectionNote = $row->rejection_production_note;
                //             $rejectionSource = 'Production';
                //         } elseif (!empty($row->rejection_finance_note)) {
                //             $rejectionNote = $row->rejection_finance_note;
                //             $rejectionSource = 'Finance';
                //         }

                //         if ($rejectionNote) {
                //             $html .= '<span class="text-muted fs-7">';
                //             // $html .= '<span class="badge badge-light-danger">' . $rejectionSource . ' Reject</span><br>';
                //             $html .= 'Alasan tolak : <span class="text-gray-800 fw-semibold d-block fs-8 mt-1">' . $rejectionNote . '</span>';
                //             $html .= '</span>';
                //         }
                //     }

                //     $html .= '</div>';

                //     return $html;

                //     // return '<span class="badge ' . $statusClass . '">' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';
                // })

                ->editColumn('rejectionNote', function ($row) {

                    $html = '<div class="d-flex flex-column">';

                    // Add rejection note if status is 'revisi'
                    if ($row->status === 'revisi') {
                        // Check each rejection note field and display the first non-null value
                        $rejectionNote = null;
                        $rejectionSource = '';

                        if (!empty($row->rejection_logistics_note)) {
                            $rejectionNote = $row->rejection_logistics_note;
                            $rejectionSource = 'Logistics';
                        } elseif (!empty($row->rejection_production_note)) {
                            $rejectionNote = $row->rejection_production_note;
                            $rejectionSource = 'Production';
                        } elseif (!empty($row->rejection_finance_note)) {
                            $rejectionNote = $row->rejection_finance_note;
                            $rejectionSource = 'Finance';
                        }

                        if ($rejectionNote) {
                            $html .= '<span class="text-muted fs-7">';
                            // $html .= '<span class="badge badge-light-danger">' . $rejectionSource . ' Reject</span><br>';
                            $html .= 'Alasan tolak : <span class="text-gray-800 fw-semibold d-block fs-8 mt-1">' . $rejectionNote . '</span>';
                            $html .= '</span>';
                        }
                    }

                    $html .= '</div>';

                    return $html;

                    // return '<span class="badge ' . $statusClass . '">' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';
                })
                ->editColumn('status', function ($row) {
                    $statusClasses = [
                        'draft' => 'badge-light-secondary',
                        'logistics_pending' => 'badge-light-warning',
                        'logistics_approved' => 'badge-light-info',
                        'production_pending' => 'badge-light-warning',
                        'production_approved' => 'badge-light-primary',
                        'finance_pending' => 'badge-light-warning',
                        'finance_approved' => 'badge-light-dark',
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
                ->editColumn('payment_status', function ($row) {
                    $statusClass = $row->payment_status == 'Paid' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">Lunas</span>';
                })
                ->editColumn('top', function ($row) {
                    return '<span class="badge-light-info">' . $row->top . ' Hari</span>';
                })
                ->rawColumns(['action', 'status', 'payment_status', 'top', 'rejectionNote'])
                ->make(true);
        }

        return view('purchase::index');
    }

    private function getActionButtons($purchase)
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
            <a href="' . route('admin.purchases.show', $purchase->id) . '" class="menu-link px-3">Lihat</a>
        </div>';

        // Tombol Edit
        if (Auth::check() && Auth::user()->can('pembelian manufaktur.edit') && $purchase->rejection_production_note !== 'Cancel' && $purchase->rejection_finance_note !== 'Cancel' && $purchase->status !== 'received') {
            $buttons .= '<div class="menu-item px-3">
                <a href="' . route('purchases.edit', $purchase->id) . '" class="menu-link px-3">Edit</a>
            </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
                <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
            </div>';
        }
        // if (Auth::check() && Auth::user()->can('pembelian manufaktur.edit')) {
        //     $buttons .= '<div class="menu-item px-3">
        //     <a href="' . route('purchases.edit', $purchase->id) . '" class="menu-link px-3">Edit</a>
        // </div>';
        // } else {
        //     $buttons .= '<div class="menu-item px-3">
        //     <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
        // </div>';
        // }

        // Tombol Delete
        if (Auth::check() && Auth::user()->can('pembelian manufaktur.delete')) {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
            data-id="' . $purchase->id . '" 
            data-token="' . csrf_token() . '">Delete</a>
        </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
        </div>';
        }

        // Verifikasi berdasarkan status
        switch ($purchase->status) {
            case 'logistics_pending':
                if (Auth::check() && Auth::user()->can('pembelian manufaktur.logistics_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify.logistics.show', $purchase->id) . '" class="menu-link px-3">Verifikasi </a>
                    
                </div>';
                }
                break;

            case 'production_pending':
                if (Auth::check() && Auth::user()->can('pembelian manufaktur.production_director_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify.production.show', $purchase->id) . '" class="menu-link px-3">Verifikasi </a>
                </div>';
                }
                break;

            case 'finance_pending':
                if (Auth::check() && Auth::user()->can('pembelian manufaktur.finance_director_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify.finance.show', $purchase->id) . '" class="menu-link px-3">Verifikasi </a>
                </div>';
                }
                break;
        }

        switch ($purchase->status) {
            case 'PO Sudah Terbuat':
                if (Auth::check() && Auth::user()->can('pembelian manufaktur.logistics_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('verify-received.logistics.show', $purchase->id) . '" class="menu-link px-3">Verifikasi Terima Barang</a>
                    
                </div>';
                }
                break;
        }

        $buttons .= '</div>';
        $buttons .= '</td>';

        return $buttons;
    }

    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('pembelian manufaktur.index'), 403);

    //     if ($request->ajax()) {
    //         $data = Purchase::select([
    //             'id',
    //             'date',
    //             'date_received',
    //             'reference',
    //             'supplier_id',
    //             'supplier_name',
    //             'tax_percentage',
    //             'tax_amount',
    //             'price_no_tax',
    //             'discount_percentage',
    //             'discount_amount',
    //             'shipping_amount',
    //             'total_amount',
    //             'paid_amount',
    //             'due_amount',
    //             'top',
    //             'status',
    //             'payment_status',
    //             'payment_method',
    //             'note',
    //             'logistics_note',
    //             'production_note',
    //             'finance_note',
    //             'rejection_logistics_note',
    //             'rejection_production_note',
    //             'rejection_finance_note',
    //             'created_at',
    //             'updated_at'
    //         ])
    //             ->with('supplier')
    //             ->orderByRaw('CASE 
    //                 WHEN updated_at IS NOT NULL THEN updated_at 
    //                 ELSE created_at 
    //             END DESC')
    //             ->get();

    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($purchase) {
    //                 $actions = '<div class="dropdown">';
    //                 $actions .= '<button class="btn btn-light btn-active-light-primary btn-sm" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">';
    //                 $actions .= 'Actions <i class="bi bi-chevron-down"></i>';
    //                 $actions .= '</button>';
    //                 $actions .= '<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">';

    //                 if (Auth::user()->can('pembelian manufaktur.edit')) {
    //                     $actions .= '<li><a class="dropdown-item" href="' . route('purchases.edit', $purchase->id) . '">Edit</a></li>';
    //                 }

    //                 if (Auth::user()->can('pembelian manufaktur.delete')) {
    //                     $actions .= '<li><a class="dropdown-item text-danger" href="#" data-kt-customer-table-filter="delete_row" 
    //                         data-id="' . $purchase->id . '" 
    //                         data-token="' . csrf_token() . '">Delete</a></li>';
    //                 }

    //                 $actions .= '</ul></div>';

    //                 return $actions;
    //             })
    //             ->editColumn('date', function ($row) {
    //                 return TanggalID($row->date);
    //             })
    //             ->editColumn('total_amount', function ($row) {
    //                 return moneyFormat($row->total_amount);
    //             })
    //             ->editColumn('status', function ($row) {
    //                 $statusClasses = [
    //                     'draft' => 'badge-light-secondary',
    //                     'logistics_pending' => 'badge-light-warning',
    //                     'logistics_approved' => 'badge-light-info',
    //                     'production_pending' => 'badge-light-warning',
    //                     'production_approved' => 'badge-light-primary',
    //                     'finance_pending' => 'badge-light-warning',
    //                     'finance_approved' => 'badge-light-dark',
    //                     'PO Sudah Terbuat' => 'badge-light-success',
    //                     'received' => 'badge-light-success',
    //                     'rejected' => 'badge-light-danger',
    //                     'revisi' => 'badge-light-warning',
    //                     'Cancel' => 'badge-light-danger',
    //                 ];

    //                 $statusClass = $statusClasses[$row->status] ?? 'badge-light-default';

    //                 $html = '<div class="d-flex flex-column">';
    //                 $html .= '<span class="badge ' . $statusClass . ' mb-1">' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';

    //                 if ($row->status === 'revisi') {
    //                     $rejectionNote = null;
    //                     $rejectionSource = '';

    //                     if (!empty($row->rejection_logistics_note)) {
    //                         $rejectionNote = $row->rejection_logistics_note;
    //                         $rejectionSource = 'Logistics';
    //                     } elseif (!empty($row->rejection_production_note)) {
    //                         $rejectionNote = $row->rejection_production_note;
    //                         $rejectionSource = 'Production';
    //                     } elseif (!empty($row->rejection_finance_note)) {
    //                         $rejectionNote = $row->rejection_finance_note;
    //                         $rejectionSource = 'Finance';
    //                     }

    //                     if ($rejectionNote) {
    //                         $html .= '<span class="text-muted fs-7">';
    //                         $html .= '<span class="badge badge-light-danger">' . $rejectionSource . ' Reject</span><br>';
    //                         $html .= '<span class="text-gray-600 fw-semibold d-block fs-8 mt-1">' . $rejectionNote . '</span>';
    //                         $html .= '</span>';
    //                     }
    //                 }

    //                 $html .= '</div>';

    //                 return $html;
    //             })
    //             ->editColumn('payment_status', function ($row) {
    //                 $statusClass = $row->payment_status == 'Paid' ? 'badge-light-success' : 'badge-light-danger';
    //                 return '<span class="badge ' . $statusClass . '">' . $row->payment_status . '</span>';
    //             })
    //             ->editColumn('top', function ($row) {
    //                 return '<span class="badge badge-light-info">' . $row->top . ' Hari</span>';
    //             })
    //             ->rawColumns(['action', 'status', 'payment_status', 'top'])
    //             ->make(true);
    //     }

    //     return view('purchase::index');
    // }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('purchase::create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // Validate the request
            $request->validate([
                'supplier_id' => 'required|exists:m_suppliers,id',
                'date' => 'required|date',
                'items' => 'required|array',
                'items.*.product_id' => 'required|exists:m_product,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
                // 'tax_percentage' => 'required|numeric|min:0',
                // 'discount_percentage' => 'required|numeric|min:0',
                // 'shipping_amount' => 'required|numeric|min:0',
                // 'total_amount' => 'required|numeric|min:0',
                // 'paid_amount' => 'required|numeric|min:0',
                // 'status' => 'required|in:Pending,Ordered,Completed',
                // 'payment_method' => 'required',
            ]);

            // Get supplier data
            $supplier = Supplier::findOrFail($request->supplier_id);

            // Calculate amounts
            $subTotal = collect($request->items)->sum('sub_total');
            $taxAmount = ($subTotal * $request->tax_percentage) / 100;
            $discountAmount = ($subTotal * $request->discount_percentage) / 100;
            // $total = $subTotal + $taxAmount - $discountAmount + $request->shipping_amount;
            $total = $subTotal - $discountAmount + $request->shipping_amount;
            $dueAmount = $total - $request->paid_amount;

            // Create purchase
            $purchase = Purchase::create([
                'date' => $request->date,
                'reference' => $request->reference,
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->nama,
                'tax_percentage' => $request->tax_percentage,
                'tax_amount' => $taxAmount,
                'price_no_tax' => $request->price_no_tax,
                'discount_percentage' => $request->discount_percentage,
                'discount_amount' => $discountAmount,
                'shipping_amount' => $request->shipping_amount,
                'top' => $request->top,
                'total_amount' => $total,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $dueAmount,
                // 'status' => $request->status,
                'status' => Purchase::STATUS_LOGISTICS_PENDING,
                'payment_status' => $request->paid_amount >= $total ? 'Paid' : 'Partial',
                'payment_method' => $request->payment_method,
                'note' => $request->note
            ]);

            // Create purchase details - Gunakan purchaseDetails() bukan details()
            foreach ($request->items as $item) {
                $purchase->purchaseDetails()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_code' => $item['product_code'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'unit_price' => $item['price'],
                    'sub_total' => $item['sub_total'],
                    'product_discount_amount' => $item['product_discount_amount'] ?? 0,
                    'product_discount_type' => $item['product_discount_type'] ?? 'fixed',
                    'product_tax_amount' => $item['product_tax_amount'] ?? 0
                ]);
            }

            // Create initial payment if paid amount > 0
            if ($request->paid_amount > 0) {
                $purchase->purchasePayments()->create([  // Gunakan purchasePayments() bukan payments()
                    'amount' => $request->paid_amount,
                    'date' => $request->date,
                    'reference' => 'INV/' . $request->reference,
                    'payment_method' => $request->payment_method,
                    'note' => 'Initial payment for purchase ' . $request->reference
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase created successfully',
                'data' => $purchase
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Purchase creation error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function showLogisticsVerification($id)
    {
        $purchase = Purchase::with(['purchaseDetails', 'supplier'])->findOrFail($id);

        if ($purchase->status !== 'logistics_pending') {
            return redirect()->route('purchases.index')
                ->with('error', 'Pesanan pembelian tidak menunggu verifikasi produksi Logistik.');
        }

        return view('purchase::verify.logistics', compact('purchase'));
    }

    public function showProductionVerification($id)
    {
        $purchase = Purchase::with(['purchaseDetails', 'supplier'])->findOrFail($id);

        if ($purchase->status !== 'production_pending') {
            return redirect()->route('purchases.index')
                ->with('error', 'Pesanan pembelian tidak menunggu verifikasi Direksi Produksi.');
        }

        return view('purchase::verify.production', compact('purchase'));
    }

    public function showFinanceVerification($id)
    {
        $purchase = Purchase::with(['purchaseDetails', 'supplier'])->findOrFail($id);

        if ($purchase->status !== 'finance_pending') {
            return redirect()->route('purchases.index')
                ->with('error', 'Pesanan pembelian tidak menunggu verifikasi Direksi Keuangan.');
        }

        return view('purchase::verify.finance', compact('purchase'));
    }

    public function showVerifyReceived($id)
    {
        $purchase = Purchase::with(['purchaseDetails', 'supplier'])->findOrFail($id);

        if ($purchase->status !== 'PO Sudah Terbuat') {
            return redirect()->route('purchases.index')
                ->with('error', 'Pesanan pembelian tidak menunggu verifikasi produksi Logistik.');
        }

        return view('purchase::verify.verify-received', compact('purchase'));
    }

    // Verification Process Methods
    public function verifyLogistics(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        if ($purchase->status !== 'logistics_pending') {
            return back()->with('error', 'Invalid purchase status');
        }

        $purchase->update([
            'status' => 'production_pending',
            'logistics_verified_at' => now(),
            'logistics_verified_by' => auth()->id(),
            'logistics_note' => $request->verification_note
        ]);

        return redirect()->route('purchases.index')
            ->with('success', 'Pengajuan Pembelian Bahan baku disetujui oleh Logistik.');
    }

    public function verifyProduction(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        if ($purchase->status !== 'production_pending') {
            return back()->with('error', 'Invalid purchase status');
        }

        $purchase->update([
            'status' => 'finance_pending',
            'production_verified_at' => now(),
            'production_verified_by' => auth()->id(),
            'production_note' => $request->verification_note
        ]);

        return redirect()->route('purchases.index')
            ->with('success', 'Pengajuan Pembelian Bahan baku disetujui oleh Direksi Produksi.');
    }

    public function verifyFinance(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        if ($purchase->status !== 'finance_pending') {
            return back()->with('error', 'Invalid purchase status');
        }

        $purchase->update([
            'status' => 'PO Sudah Terbuat',
            'finance_verified_at' => now(),
            'finance_verified_by' => auth()->id(),
            'finance_note' => $request->verification_note
        ]);

        return redirect()->route('purchases.index')
            ->with('success', 'Pengajuan Pembelian Bahan baku disetujui oleh Direksi Keuangan.');
    }

    // public function verifyReceived(Request $request, Purchase $purchase)
    // {
    //     $request->validate([
    //         'date_received' => 'required|date',
    //         'note' => 'nullable|string',
    //         'quantities' => 'required|array',
    //         'quantities.*' => 'required|numeric|min:0',
    //         'cones_quantities' => 'nullable|array',
    //         'cones_quantities.*' => 'nullable|numeric|min:0'
    //     ]);

    //     try {
    //         DB::transaction(function () use ($purchase, $request) {
    //             Log::info('Processing purchase verification:', ['purchase_id' => $purchase->id]);
    //             $originalTotalAmount = $purchase->total_amount;
    //             $totalAmount = 0;
    //             $purchase->load('purchaseDetails');

    //             // Instantiate the stock service
    //             $stockService = app(RawMaterialsStockService::class);
    //             $warehouseId = 1;
    //             $productsToUpdate = [];

    //             // For purchase returns
    //             $hasReturns = false;
    //             $returnsData = [];

    //             // For tracking excess quantities
    //             $hasExcess = false;
    //             $excessNote = '';

    //             // Calculate new total based on received quantities
    //             foreach ($purchase->purchaseDetails as $detail) {
    //                 $receivedQty = $request->quantities[$detail->id] ?? 0;
    //                 $conesQty = $request->cones_quantities[$detail->id] ?? 0;
    //                 $newSubtotal = $receivedQty * $detail->price;
    //                 $totalAmount += $newSubtotal;

    //                 // Calculate difference
    //                 $qtyDifference = $detail->quantity - $receivedQty;

    //                 // Check for excess quantity
    //                 if ($qtyDifference < 0) {
    //                     $hasExcess = true;
    //                     $excessQty = abs($qtyDifference);
    //                     $excessNote .= "Produk {$detail->product_name}: Pesan {$detail->quantity}, Diterima {$receivedQty} (+{$excessQty} Kelebihan). ";
    //                 }

    //                 // Prepare additional data for Benang type
    //                 $additionalData = [];
    //                 if ($detail->product_code == 'Benang' && $conesQty > 0) {
    //                     $additionalData = [
    //                         'cones_quantity' => $conesQty
    //                     ];

    //                     // Add cones information to note
    //                     $excessNote .= "Produk {$detail->product_name}: {$conesQty} Cones. ";
    //                 }

    //                 // Update purchase detail with received quantity
    //                 $detail->update(array_merge([
    //                     'received_quantity' => $receivedQty,
    //                     'quantity_difference' => $qtyDifference,
    //                     'sub_total' => $newSubtotal,
    //                     'has_excess' => ($qtyDifference < 0) // Flag for excess quantity
    //                 ], $additionalData));

    //                 // If there's a shortage, prepare return data
    //                 if ($qtyDifference > 0) {
    //                     $hasReturns = true;
    //                     $returnsData[] = [
    //                         'purchase_id' => $purchase->id,
    //                         'product_id' => $detail->product_id,
    //                         'product_name' => $detail->product_name,
    //                         'product_code' => $detail->product_code,
    //                         'quantity' => $qtyDifference,
    //                         'price' => $detail->price,
    //                         'sub_total' => $qtyDifference * $detail->price,
    //                         'reason' => 'Automatic return from quantity difference',
    //                         'created_at' => now(),
    //                         'updated_at' => now()
    //                     ];
    //                 }

    //                 // Prepare product data for stock update - always use received quantity
    //                 if ($receivedQty > 0) {
    //                     $product = Product::findOrFail($detail->product_id);

    //                     $stockData = [
    //                         'id_product' => $product->id,
    //                         'barcode' => $product->barcode ?? null,
    //                         'product_name' => $product->name,
    //                         'id_uom' => $product->uom_id ?? null,
    //                         'qty' => $receivedQty, // Use actual received quantity
    //                         'status' => 'active'
    //                     ];

    //                     // Add cones data for Benang type
    //                     if ($detail->product_code == 'Benang' && $conesQty > 0) {
    //                         $stockData['cones_qty'] = $conesQty;
    //                     }

    //                     $productsToUpdate[] = $stockData;

    //                     $product->update([
    //                         'stock' => $product->stock + $receivedQty
    //                     ]);
    //                 }
    //             }

    //             // Update raw materials stock if there are products to update
    //             if (!empty($productsToUpdate)) {
    //                 $stockService->updateStockReceiving(
    //                     $warehouseId,
    //                     $productsToUpdate,
    //                     'PO-' . $purchase->id
    //                 );
    //             }

    //             // Rest of the code remains unchanged
    //             // ...

    //             // Create purchase return if there are shortages
    //             if ($hasReturns) {
    //                 // Create return header
    //                 $returnHeader = PurchaseReturn::create([
    //                     'purchase_id' => $purchase->id,
    //                     'reference' => 'RTN-' . $purchase->reference,
    //                     'date' => $request->date_received,
    //                     'supplier_id' => $purchase->supplier_id,
    //                     'supplier_name' => $purchase->supplier_name,
    //                     'total_amount' => array_sum(array_column($returnsData, 'sub_total')),
    //                     'price_no_tax' => array_sum(array_column($returnsData, 'sub_total')),
    //                     'due_amount' => 0,
    //                     'payment_status' => 'Partial',
    //                     'payment_method' => 'Bank Transfer',
    //                     'status' => 'Retur Sudah Terbuat',
    //                     'note' => $request->note,
    //                     'created_at' => now(),
    //                     'updated_at' => now()
    //                 ]);

    //                 // Create return details
    //                 foreach ($returnsData as $returnItem) {
    //                     PurchaseReturnDetails::create([
    //                         'purchase_return_id' => $returnHeader->id,
    //                         'product_id' => $returnItem['product_id'],
    //                         'product_name' => $returnItem['product_name'],
    //                         'product_code' => $returnItem['product_code'],
    //                         'quantity' => $returnItem['quantity'],
    //                         'price' => $returnItem['price'],
    //                         'unit_price' => $returnItem['price'],
    //                         'sub_total' => $returnItem['sub_total'],
    //                         'product_discount_amount' => $returnItem['product_discount_amount'] ?? 0,
    //                         'product_discount_type' => $returnItem['product_discount_type'] ?? 'fixed',
    //                         'product_tax_amount' => $returnItem['product_tax_amount'] ?? 0,
    //                     ]);
    //                 }
    //             }

    //             // Combine user note with excess quantity note
    //             $finalNote = $request->note;
    //             if ($hasExcess) {
    //                 $finalNote = trim($finalNote . "\n\nKelebihan penerimaan: " . $excessNote);
    //             }

    //             // Update purchase with new total and status
    //             $purchase->update([
    //                 'date_received' => $request->date_received,
    //                 'status' => 'received',
    //                 'note' => $finalNote,
    //                 'total_amount' => $totalAmount,
    //                 'original_total_amount' => $originalTotalAmount,
    //                 'has_difference' => $totalAmount != $originalTotalAmount,
    //                 'has_excess' => $hasExcess
    //             ]);

    //             // Create debt record with new total
    //             $dueDate = Carbon::parse($request->date_received)->addDays($purchase->top);
    //             Debt::create([
    //                 'purchase_id' => $purchase->id,
    //                 'amount' => $totalAmount, // Use the actual total based on received quantities
    //                 'due_date' => $dueDate,
    //                 'status' => 'unpaid'
    //             ]);
    //         });

    //         return redirect()->route('purchases-verification.index')
    //             ->with('success', 'Barang berhasil diverifikasi dan diterima. ' .
    //                 (isset($returnHeader) ? 'Return otomatis telah dibuat untuk selisih barang. ' : '') .
    //                 (request()->has('has_excess') ? 'Kelebihan penerimaan telah dicatat.' : ''));
    //     } catch (\Exception $e) {
    //         Log::error('Error in verifyReceived:', [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString()
    //         ]);
    //         return redirect()->back()
    //             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    //     }
    // }

    public function verifyReceived(Request $request, Purchase $purchase)
    {
        $request->validate([
            'date_received' => 'required|date',
            'note' => 'nullable|string',
            'quantities' => 'required|array',
            'quantities.*' => 'required|numeric|min:0',
            'cones_quantities' => 'nullable|array',
            'cones_quantities.*' => 'nullable|numeric|min:0'
        ]);

        try {
            DB::transaction(function () use ($purchase, $request) {
                Log::info('Processing purchase verification:', ['purchase_id' => $purchase->id]);
                $originalTotalAmount = $purchase->total_amount;
                $totalAmount = 0;
                $purchase->load('purchaseDetails');

                // Instantiate the stock service
                // $stockService = app(RawMaterialsStockService::class);
                $warehouseId = 1;
                $productsToUpdate = [];

                // For purchase returns
                $hasReturns = false;
                $returnsData = [];

                // For tracking excess quantities
                $hasExcess = false;
                $excessNote = '';

                // Calculate new total based on received quantities
                foreach ($purchase->purchaseDetails as $detail) {
                    $receivedQty = $request->quantities[$detail->id] ?? 0;
                    $conesQty = $request->cones_quantities[$detail->id] ?? 0;
                    $newSubtotal = $receivedQty * $detail->price;
                    $totalAmount += $newSubtotal;

                    // Calculate difference
                    $qtyDifference = $detail->quantity - $receivedQty;

                    // Check for excess quantity
                    if ($qtyDifference < 0) {
                        $hasExcess = true;
                        $excessQty = abs($qtyDifference);
                        $excessNote .= "Produk {$detail->product_name}: Pesan {$detail->quantity}, Diterima {$receivedQty} (+{$excessQty} Kelebihan). ";
                    }

                    // Prepare additional data for Benang type
                    $additionalData = [];
                    if ($detail->product_code == 'Benang' && $conesQty > 0) {
                        $additionalData = [
                            'cones_quantity' => $conesQty
                        ];

                        // Add cones information to note
                        $excessNote .= "Produk {$detail->product_name}: {$conesQty} Cones. ";
                    }

                    // Update purchase detail with received quantity
                    $detail->update(array_merge([
                        'received_quantity' => $receivedQty,
                        'quantity_difference' => $qtyDifference,
                        'sub_total' => $newSubtotal,
                        'has_excess' => ($qtyDifference < 0) // Flag for excess quantity
                    ], $additionalData));

                    // If there's a shortage, prepare return data
                    if ($qtyDifference > 0) {
                        $hasReturns = true;
                        $returnsData[] = [
                            'purchase_id' => $purchase->id,
                            'product_id' => $detail->product_id,
                            'product_name' => $detail->product_name,
                            'product_code' => $detail->product_code,
                            'quantity' => $qtyDifference,
                            'price' => $detail->price,
                            'sub_total' => $qtyDifference * $detail->price,
                            'reason' => 'Automatic return from quantity difference',
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }

                    // Prepare product data for stock update - always use received quantity
                    if ($receivedQty > 0) {
                        $product = Product::findOrFail($detail->product_id);

                        $stockData = [
                            'id_product' => $product->id,
                            'barcode' => $product->barcode ?? null,
                            'product_name' => $product->name,
                            'id_uom' => $product->uom_id ?? null,
                            'qty' => $receivedQty,
                            'cones_quantity' => $conesQty,
                            'status' => 'active'
                        ];

                        // Add cones data for Benang type
                        if ($detail->product_code == 'Benang' && $conesQty > 0) {
                            $stockData['cones_qty'] = $conesQty;
                        }

                        $productsToUpdate[] = $stockData;

                        $product->update([
                            'stock' => $product->stock + $receivedQty
                        ]);
                    }
                }

                // Update raw materials stock if there are products to update
                $this->stockService->updateStockReceiving(
                    $warehouseId,
                    $productsToUpdate,
                    'PO-' . $purchase->id
                );

                // Create purchase return if there are shortages
                if ($hasReturns) {
                    // Create return header
                    $returnHeader = PurchaseReturn::create([
                        'purchase_id' => $purchase->id,
                        'reference' => 'RTN-' . $purchase->reference,
                        'date' => $request->date_received,
                        'supplier_id' => $purchase->supplier_id,
                        'supplier_name' => $purchase->supplier_name,
                        'total_amount' => array_sum(array_column($returnsData, 'sub_total')),
                        'price_no_tax' => array_sum(array_column($returnsData, 'sub_total')),
                        'due_amount' => 0,
                        'payment_status' => 'Partial',
                        'payment_method' => 'Bank Transfer',
                        'status' => 'Retur Sudah Terbuat',
                        'note' => $request->note,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                    // Create return details
                    foreach ($returnsData as $returnItem) {
                        PurchaseReturnDetails::create([
                            'purchase_return_id' => $returnHeader->id,
                            'product_id' => $returnItem['product_id'],
                            'product_name' => $returnItem['product_name'],
                            'product_code' => $returnItem['product_code'],
                            'quantity' => $returnItem['quantity'],
                            'price' => $returnItem['price'],
                            'unit_price' => $returnItem['price'],
                            'sub_total' => $returnItem['sub_total'],
                            'product_discount_amount' => $returnItem['product_discount_amount'] ?? 0,
                            'product_discount_type' => $returnItem['product_discount_type'] ?? 'fixed',
                            'product_tax_amount' => $returnItem['product_tax_amount'] ?? 0,
                        ]);
                    }
                }

                // Combine user note with excess quantity note
                $finalNote = $request->note;
                if ($hasExcess) {
                    $finalNote = trim($finalNote . "\n\nKelebihan penerimaan: " . $excessNote);
                }

                // Update purchase with new total and status
                $purchase->update([
                    'date_received' => $request->date_received,
                    'status' => 'received',
                    'note' => $finalNote,
                    'total_amount' => $totalAmount,
                    'original_total_amount' => $originalTotalAmount,
                    'has_difference' => $totalAmount != $originalTotalAmount,
                    'has_excess' => $hasExcess
                ]);

                // Create debt record with new total
                $dueDate = Carbon::parse($request->date_received)->addDays($purchase->top);
                Debt::create([
                    'purchase_id' => $purchase->id,
                    'amount' => $totalAmount, // Use the actual total based on received quantities
                    'due_date' => $dueDate,
                    'status' => 'unpaid'
                ]);
            });

            return redirect()->route('purchases-verification.index')
                ->with('success', 'Barang berhasil diverifikasi dan diterima. ' .
                    (isset($returnHeader) ? 'Return otomatis telah dibuat untuk selisih barang. ' : '') .
                    (request()->has('has_excess') ? 'Kelebihan penerimaan telah dicatat.' : ''));
        } catch (\Exception $e) {
            Log::error('Error in verifyReceived:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function rejectLogistics(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        // Tentukan status berdasarkan rejection_reason
        $status = ($request->rejection_reason === 'Cancel') ? 'Cancel' : 'revisi';

        $purchase->update([
            'status' => $status,
            'rejection_logistics_note' => $request->rejection_reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now()
        ]);

        $message = ($status === 'Cancel')
            ? 'Pengajuan Pembelian Bahan baku dibatalkan oleh Logistik.'
            : 'Pengajuan Pembelian Bahan baku direvisi oleh Logistik.';

        return redirect()->route('purchases.index')
            ->with('success', $message);
    }

    public function rejectProduction(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        // Tentukan status berdasarkan rejection_reason
        $status = ($request->rejection_reason === 'Cancel') ? 'Cancel' : 'revisi';

        $purchase->update([
            'status' => $status,
            'rejection_production_note' => $request->rejection_reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now()
        ]);

        $message = ($status === 'Cancel')
            ? 'Pengajuan Pembelian Bahan baku dibatalkan oleh Direksi Produksi.'
            : 'Pengajuan Pembelian Bahan baku direvisi oleh Direksi Produksi.';

        return redirect()->route('purchases.index')
            ->with('success', $message);
    }

    public function rejectFinance(Request $request, $id)
    {
        $purchase = Purchase::findOrFail($id);

        // Tentukan status berdasarkan rejection_reason
        $status = ($request->rejection_reason === 'Cancel') ? 'Cancel' : 'revisi';

        $purchase->update([
            'status' => $status,
            'rejection_finance_note' => $request->rejection_reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now()
        ]);

        $message = ($status === 'Cancel')
            ? 'Pengajuan Pembelian Bahan baku dibatalkan oleh Direksi Keuangan.'
            : 'Pengajuan Pembelian Bahan baku direvisi oleh Direksi Keuangan.';

        return redirect()->route('purchases.index')
            ->with('success', $message);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $purchase = Purchase::with(['purchaseDetails', 'supplier'])->findOrFail($id);

        return view('purchase::show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $purchase = Purchase::with('purchaseDetails')->findOrFail($id);
        $suppliers = Supplier::all();
        return view('purchase::edit', compact('purchase', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // Find the purchase
            $purchase = Purchase::findOrFail($id);

            // Get supplier data
            $supplier = Supplier::findOrFail($request->supplier_id);

            // Update purchase data
            $purchase->update([
                'date' => $request->date,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama,
                'tax_percentage' => $request->tax_percentage,
                'tax_amount' => $request->tax_amount,
                'discount_percentage' => $request->discount_percentage,
                'discount_amount' => $request->discount_amount,
                'shipping_amount' => $request->shipping_amount,
                'total_amount' => $request->total_amount,
                'paid_amount' => $request->paid_amount,
                'price_no_tax' => $request->price_no_tax,
                'top' => $request->top,
                'due_amount' => $request->total_amount - $request->paid_amount,
                'status' => $request->status,
                'payment_status' => $request->paid_amount >= $request->total_amount ? 'Paid' : 'Partial',
                'payment_method' => $request->payment_method,
                'note' => $request->note
            ]);

            // Delete existing purchase details
            PurchaseDetail::where('purchase_id', $id)->delete();

            // Create new purchase details
            foreach ($request->products as $product) {
                $purchase->purchaseDetails()->create($product);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase updated successfully'
            ]);
        } catch (Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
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
}
