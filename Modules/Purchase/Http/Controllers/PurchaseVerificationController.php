<?php

namespace Modules\Purchase\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Modules\Purchase\Entities\Purchase;
use Yajra\DataTables\Facades\DataTables;

class PurchaseVerificationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('pembelian manufaktur.logistics_approval'), 403);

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
                ->where('status', 'PO Sudah Terbuat')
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
                ->editColumn('payment_status', function ($row) {
                    $statusClass = $row->payment_status == 'Paid' ? 'badge-light-success' : 'badge-light-danger';
                    return '<span class="badge ' . $statusClass . '">Lunas</span>';
                })
                ->editColumn('top', function ($row) {
                    return '<span class="badge-light-info">' . $row->top . ' Hari</span>';
                })
                ->rawColumns(['action', 'status', 'payment_status', 'top'])
                ->make(true);
        }

        return view('purchase::verification');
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

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('purchase::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('purchase::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('purchase::edit');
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
}
