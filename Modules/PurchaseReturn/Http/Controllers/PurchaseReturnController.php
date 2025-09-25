<?php

namespace Modules\PurchaseReturn\Http\Controllers;

use App\Models\Master\Supplier;
use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Modules\Purchase\Entities\Purchase;
use Modules\PurchaseReturn\Entities\PurchaseReturn;
use Modules\PurchaseReturn\Entities\PurchaseReturnDetails;
use Yajra\DataTables\Facades\DataTables;

class PurchaseReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('returpembelian manufaktur.index'), 403);

        if ($request->ajax()) {

            $data = PurchaseReturn::select([
                'id',
                'date',
                'reference',
                'supplier_name',
                'total_amount',
                'status',
                'payment_status',
                'payment_method',
                'note',

            ])
                ->with('supplier')->orderByRaw('CASE 
                WHEN updated_at IS NOT NULL THEN updated_at 
                ELSE created_at 
            END DESC')
                ->get();
            return DataTables::of($data)

                ->addColumn('action', function ($purchaseReturn) {
                    return $this->getActionButtons($purchaseReturn);
                })
                ->addIndexColumn()
                ->editColumn('date', function ($row) {
                    return TanggalID($row->date);
                })
                ->editColumn('total_amount', function ($row) {
                    return moneyFormat($row->total_amount);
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
                        'Retur Sudah Terbuat' => 'badge-light-success',
                        'received' => 'badge-light-success',
                        'rejected' => 'badge-light-danger',
                        'Ditolak Logistik' => 'badge-light-danger',
                        'Ditolak Direksi Produksi' => 'badge-light-danger',
                        'Ditolak Direksi Keuangan' => 'badge-light-danger',
                    ];

                    $statusClass = $statusClasses[$row->status] ?? 'badge-light-default';
                    // Menentukan konten popover berdasarkan status
                    $popoverContent = '';
                    if ($row->status == 'Ditolak Logistik') {
                        $popoverContent = $row->rejection_logistics_note ?? 'Tidak ada catatan penolakan logistik';
                    } elseif ($row->status == 'Ditolak Direksi Produksi') {
                        $popoverContent = $row->rejection_production_note ?? 'Tidak ada catatan penolakan produksi';
                    } elseif ($row->status == 'Ditolak Direksi Keuangan') {
                        $popoverContent = $row->rejection_finance_note ?? 'Tidak ada catatan penolakan produksi';
                    }

                    // Menambahkan atribut popover jika ada konten
                    $popoverAttributes = $popoverContent
                        ? 'data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" data-bs-placement="top" title="' . $popoverContent . '" '
                        : '';

                    return '<span class="badge ' . $statusClass . '" ' . $popoverAttributes . '>' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';

                    // return '<span class="badge ' . $statusClass . '">' . ucfirst(str_replace('_', ' ', $row->status)) . '</span>';
                })
                ->editColumn('payment_status', function ($row) {
                    $statusClass = $row->payment_status == 'Paid' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">Lunas</span>';
                })
                ->rawColumns(['action', 'status', 'payment_status'])
                ->make(true);
        }

        return view('purchasereturn::index');
    }

    private function getActionButtons($purchaseReturn)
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
        <a href="' . route('purchases-return.show', $purchaseReturn->id) . '" class="menu-link px-3">Lihat</a>
    </div>';
        if (Auth::check() && Auth::user()->can('returpembelian manufaktur.edit')) {
            $actions .= '<div class="menu-item px-3">
                        <a href="' . route('purchases-return.edit', $purchaseReturn->id) . '" class="menu-link px-3">Edit</a>
                    </div>';
        } else {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
        }

        if (Auth::check() && Auth::user()->can('returpembelian manufaktur.delete')) {
            $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $purchaseReturn->id . '" 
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
        $suppliers = Supplier::all();

        return view('purchasereturn::create', compact('suppliers'));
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
            ]);

            // Get supplier data
            $supplier = Supplier::findOrFail($request->supplier_id);

            // Calculate amounts
            $subTotal = collect($request->items)->sum('sub_total');
            $taxAmount = ($subTotal * $request->tax_percentage) / 100;
            $discountAmount = ($subTotal * $request->discount_percentage) / 100;
            $total = $subTotal - $discountAmount + $request->shipping_amount;
            $dueAmount = $total - $request->paid_amount;

            // Create purchase
            $purchaseReturn = PurchaseReturn::create([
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
                // 'top' => $request->top,
                'total_amount' => $total,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $dueAmount,
                'status' => PurchaseReturn::STATUS_COMPLETED,
                'payment_status' => $request->paid_amount >= $total ? 'Paid' : 'Partial',
                'payment_method' => $request->payment_method,
                'note' => $request->note
            ]);

            // Create purchase details - Gunakan purchaseDetails() bukan details()
            foreach ($request->items as $item) {
                $purchaseReturn->purchaseReturnDetails()->create([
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
            // if ($request->paid_amount > 0) {
            //     $purchaseReturn->purchasePayments()->create([  // Gunakan purchasePayments() bukan payments()
            //         'amount' => $request->paid_amount,
            //         'date' => $request->date,
            //         'reference' => 'INV/' . $request->reference,
            //         'payment_method' => $request->payment_method,
            //         'note' => 'Initial payment for purchase ' . $request->reference
            //     ]);
            // }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Retur Pembelian Berhasil Disimpan',
                'data' => $purchaseReturn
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

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $purchaseReturn = PurchaseReturn::with(['purchaseReturnDetails', 'supplier'])->findOrFail($id);

        return view('purchasereturn::show', compact('purchaseReturn'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $purchaseReturn = PurchaseReturn::with('purchaseReturnDetails')->findOrFail($id);
        $suppliers = Supplier::all();

        return view('purchasereturn::edit', compact('purchaseReturn', 'suppliers'));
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
            $purchaseReturn = PurchaseReturn::findOrFail($id);

            // Get supplier data
            $supplier = Supplier::findOrFail($request->supplier_id);

            // Update purchase data
            $purchaseReturn->update([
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
                // 'top' => $request->top,
                'due_amount' => $request->total_amount - $request->paid_amount,
                'status' => $request->status,
                'payment_status' => $request->paid_amount >= $request->total_amount ? 'Paid' : 'Partial',
                'payment_method' => $request->payment_method,
                'note' => $request->note
            ]);

            // Delete existing purchase details
            PurchaseReturnDetails::where('purchase_return_id', $id)->delete();

            // Create new purchase details
            foreach ($request->products as $product) {
                $purchaseReturn->purchaseReturnDetails()->create($product);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Retur Pembelian Berhasil di Update'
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
