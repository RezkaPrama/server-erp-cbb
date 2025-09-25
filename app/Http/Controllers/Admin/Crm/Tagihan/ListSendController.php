<?php

namespace App\Http\Controllers\Admin\Crm\Tagihan;

use App\Http\Controllers\Controller;
use App\Models\Crm\ListSend;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ListSendController extends Controller
{

    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:listSend.index|listSend.create|listSend.edit|listSend.delete']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.crm.tagihan.listSend.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getData()
    {
        $listSend = ListSend::select([
            'no_faktur',
            'tgl_faktur',
            'periode',
            'idemployee',
            'id_cust',
            'j_transaksi',
            'j_barang',
            'netto_amount',
            'status_faktur',
            'status_active',
            'status_payment',
            'status_pengiriman',
            'tgl_janji_bayar',
            'rekening_pembayaran',
            'note'
        ])
        ->where('status_active', 'Active');
        
        // Hitung total netto_amount
        $total_netto = $listSend->sum('netto_amount');
        
        $listSend = $listSend->with('employee')
            ->with(['customer:idcust,nama,alamat'])
            ->get()
            ->map(function ($item) {
                // Correctly parse year to 4 digits
                $fullYear = substr($item->periode, 0, 2) == '25' ? '2025' : 
                            (substr($item->periode, 0, 2) == '24' ? '2024' : substr($item->periode, 0, 4));
                $monthNumber = substr($item->periode, -2);
                
                $monthNames = [
                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
                    '04' => 'April', '05' => 'Mei', '06' => 'Juni', 
                    '07' => 'Juli', '08' => 'Agustus', '09' => 'September', 
                    '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                ];
                
                $item->tahun = $fullYear;
                $item->bulan = $monthNames[$monthNumber] ?? 'Tidak Dikenal';
                $item->netto_amount_rupiah = moneyFormat($item->netto_amount);
                $item->employee_name = $item->employee ? $item->employee->nama : 'Tidak Dikenal';
                $item->customer_name = $item->customer ? $item->customer->nama : '-';
                $item->customer_address = $item->customer ? $item->customer->alamat : '-';
                
                return $item;
            });
        
        return DataTables::of($listSend)
            ->addColumn('action', function ($listSend) {
                $actions = '<td class="text-end">';
                
                $actions .= '
                    <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                        Actions
                        <span class="svg-icon svg-icon-5 m-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span>
                    </a>
                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

                if (Auth::check() && Auth::user()->can('listSend.edit')) {
                    $actions .= '<div class="menu-item px-3">
                        <a href="' . route('admin.listSend.edit', $listSend->no_faktur) . '" class="menu-link px-3">Edit</a>
                    </div>';
                } else {
                    $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
                }

                if (Auth::check() && Auth::user()->can('listSend.delete')) {
                    $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $listSend->no_faktur . '" 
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
            })
            ->editColumn('status_active', function ($listSend) {
                $statusClass = $listSend->status_active == 'Active' ? 'badge-light-success' : 'badge-light-danger';
                return '<span class="badge ' . $statusClass . '">' . $listSend->status_active . '</span>';
            })
            ->with(['total_netto' => moneyFormat($total_netto)]) // Menambahkan total ke response
            ->rawColumns(['action', 'status_active'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
