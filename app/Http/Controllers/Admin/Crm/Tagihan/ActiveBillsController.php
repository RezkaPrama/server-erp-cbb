<?php

namespace App\Http\Controllers\Admin\Crm\Tagihan;

use App\Http\Controllers\Controller;
use App\Models\Crm\ActiveBills;
use App\Models\Master\Branch;
use App\Models\Master\Customer;
use App\Models\Master\Rayon;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ActiveBillsController extends Controller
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
     * @return Renderable
     */
    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('listSend.index'), 403);

    //     if ($request->ajax()) {
    //         $penagihans = ActiveBills::select([
    //             'id',
    //             'cabang',
    //             'regional',
    //             'rayon',
    //             'pic_penagihan',
    //             'bulan_sampai_di_toko',
    //             'tahun_sampai_di_toko',
    //             'tanggal_sampai_di_toko',
    //             'jenis_transaksi',
    //             'kode_pelanggan',
    //             'nama_pelanggan',
    //             'bulan_faktur',
    //             'tahun_faktur',
    //             'no_faktur',
    //             'total',
    //             'piutang_fisik',
    //             'top',
    //             'aging',
    //             'duedate',
    //             'status',
    //             'priority',
    //             'status_faktur',
    //             'keterangan',
    //             'bulan_duedate'
    //         ]);

    //         // Hitung total piutang
    //         $total_piutang = $penagihans->sum('piutang_fisik');

    //         $penagihans = $penagihans->get()
    //             ->map(function ($item) {
    //                 $item->total_rupiah = 'Rp ' . number_format($item->total, 0, ',', '.');
    //                 $item->piutang_rupiah = 'Rp ' . number_format($item->piutang_fisik, 0, ',', '.');
    //                 $item->tanggal_formatted = Carbon::parse($item->tanggal_sampai_di_toko)->format('d-m-Y');
    //                 $item->duedate_formatted = Carbon::parse($item->duedate)->format('d-m-Y');

    //                 return $item;
    //             });

    //         return DataTables::of($penagihans)
    //             ->addColumn('action', function ($penagihan) {
    //                 $actions = '<td class="text-end">';

    //                 $actions .= '
    //                     <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
    //                         Actions
    //                         <span class="svg-icon svg-icon-5 m-0">
    //                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                                 <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
    //                             </svg>
    //                         </span>
    //                     </a>
    //                     <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

    //                 if (Auth::check() && Auth::user()->can('penagihan.edit')) {
    //                     $actions .= '<div class="menu-item px-3">
    //                         <a href="' . route('penagihan.edit', $penagihan->id) . '" class="menu-link px-3">Edit</a>
    //                     </div>';
    //                 } else {
    //                     $actions .= '<div class="menu-item px-3">
    //                         <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
    //                     </div>';
    //                 }

    //                 if (Auth::check() && Auth::user()->can('penagihan.delete')) {
    //                     $actions .= '<div class="menu-item px-3">
    //                         <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
    //                         data-id="' . $penagihan->id . '" 
    //                         data-token="' . csrf_token() . '">Delete</a>
    //                     </div>';
    //                 } else {
    //                     $actions .= '<div class="menu-item px-3">
    //                         <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
    //                     </div>';
    //                 }

    //                 $actions .= '</div>';
    //                 $actions .= '</td>';
    //                 return $actions;
    //             })
    //             ->editColumn('status', function ($penagihan) {
    //                 $statusClass = $penagihan->status == 'OVERDUE' ? 'badge-light-danger' : 'badge-light-success';
    //                 return '<span class="badge ' . $statusClass . '">' . $penagihan->status . '</span>';
    //             })
    //             ->editColumn('priority', function ($penagihan) {
    //                 $priorityClass = 'badge-light-primary';
    //                 if ($penagihan->priority == 'P1') {
    //                     $priorityClass = 'badge-light-danger';
    //                 } else if ($penagihan->priority == 'P2') {
    //                     $priorityClass = 'badge-light-warning';
    //                 }
    //                 return '<span class="badge ' . $priorityClass . '">' . $penagihan->priority . '</span>';
    //             })
    //             ->with(['total_piutang' => 'Rp ' . number_format($total_piutang, 0, ',', '.')]) // Menambahkan total ke response
    //             ->rawColumns(['action', 'status', 'priority'])
    //             ->make(true);
    //     }

    //     return view('admin.crm.tagihan.activeBills.index');
    // }

    // /**
    //  * Display a listing of the resource.
    //  */
    // public function index()
    // {
    //     return view('admin.crm.tagihan.activeBills.index');
    // }

    /**
     * Mendapatkan data untuk DataTables
     */
    // public function getData()
    // {
    //     $penagihans = ActiveBills::select([
    //         'id',
    //         'cabang',
    //         'regional',
    //         'rayon',
    //         'pic_penagihan',
    //         'bulan_sampai_di_toko',
    //         'tahun_sampai_di_toko',
    //         'tanggal_sampai_di_toko',
    //         'jenis_transaksi',
    //         'kode_pelanggan',
    //         'nama_pelanggan',
    //         'bulan_faktur',
    //         'tahun_faktur',
    //         'no_faktur',
    //         'total',
    //         'piutang_fisik',
    //         'top',
    //         'aging',
    //         'duedate',
    //         'status',
    //         'priority',
    //         'status_faktur',
    //         'keterangan',
    //         'bulan_duedate'
    //     ]);

    //     // Hitung total piutang
    //     $total_piutang = $penagihans->sum('piutang_fisik');

    //     $penagihans = $penagihans->get()
    //         ->map(function ($item) {
    //             $item->total_rupiah = 'Rp ' . number_format($item->total, 0, ',', '.');
    //             $item->piutang_rupiah = 'Rp ' . number_format($item->piutang_fisik, 0, ',', '.');
    //             $item->tanggal_formatted = Carbon::parse($item->tanggal_sampai_di_toko)->format('d-m-Y');
    //             $item->duedate_formatted = Carbon::parse($item->duedate)->format('d-m-Y');

    //             return $item;
    //         });

    //     return DataTables::of($penagihans)
    //         ->addColumn('action', function ($penagihan) {
    //             $actions = '<td class="text-end">';

    //             $actions .= '
    //                 <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
    //                     Actions
    //                     <span class="svg-icon svg-icon-5 m-0">
    //                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                             <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
    //                         </svg>
    //                     </span>
    //                 </a>
    //                 <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

    //             if (Auth::check() && Auth::user()->can('penagihan.edit')) {
    //                 $actions .= '<div class="menu-item px-3">
    //                     <a href="' . route('penagihan.edit', $penagihan->id) . '" class="menu-link px-3">Edit</a>
    //                 </div>';
    //             } else {
    //                 $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
    //                 </div>';
    //             }

    //             if (Auth::check() && Auth::user()->can('penagihan.delete')) {
    //                 $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
    //                     data-id="' . $penagihan->id . '" 
    //                     data-token="' . csrf_token() . '">Delete</a>
    //                 </div>';
    //             } else {
    //                 $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
    //                 </div>';
    //             }

    //             $actions .= '</div>';
    //             $actions .= '</td>';
    //             return $actions;
    //         })
    //         ->editColumn('status', function ($penagihan) {
    //             $statusClass = $penagihan->status == 'OVERDUE' ? 'badge-light-danger' : 'badge-light-success';
    //             return '<span class="badge ' . $statusClass . '">' . $penagihan->status . '</span>';
    //         })
    //         ->editColumn('priority', function ($penagihan) {
    //             $priorityClass = 'badge-light-primary';
    //             if ($penagihan->priority == 'P1') {
    //                 $priorityClass = 'badge-light-danger';
    //             } else if ($penagihan->priority == 'P2') {
    //                 $priorityClass = 'badge-light-warning';
    //             }
    //             return '<span class="badge ' . $priorityClass . '">' . $penagihan->priority . '</span>';
    //         })
    //         ->with(['total_piutang' => 'Rp ' . number_format($total_piutang, 0, ',', '.')]) // Menambahkan total ke response
    //         ->rawColumns(['action', 'status', 'priority'])
    //         ->make(true);
    // }

    public function index(Request $request)
    {
        abort_if(Gate::denies('listSend.index'), 403);

        // Update aging, status, dan priority otomatis setiap kali halaman diakses
        $this->updateActiveBillsStatus();

        if ($request->ajax()) {
            $penagihans = ActiveBills::select([
                'id',
                'cabang',
                'regional',
                'rayon',
                'pic_penagihan',
                'bulan_sampai_di_toko',
                'tahun_sampai_di_toko',
                'tanggal_sampai_di_toko',
                'jenis_transaksi',
                'kode_pelanggan',
                'nama_pelanggan',
                'bulan_faktur',
                'tahun_faktur',
                'no_faktur',
                'total',
                'piutang_fisik',
                'top',
                'aging',
                'duedate',
                'status',
                'priority',
                'status_faktur',
                'keterangan',
                'bulan_duedate'
            ]);

            // Hitung total piutang
            $total_piutang = $penagihans->sum('piutang_fisik');

            $penagihans = $penagihans->get()
                ->map(function ($item) {
                    $item->total_rupiah = 'Rp ' . number_format($item->total, 0, ',', '.');
                    $item->piutang_rupiah = 'Rp ' . number_format($item->piutang_fisik, 0, ',', '.');
                    $item->tanggal_formatted = Carbon::parse($item->tanggal_sampai_di_toko)->format('d-m-Y');
                    $item->duedate_formatted = Carbon::parse($item->duedate)->format('d-m-Y');

                    return $item;
                });

            return DataTables::of($penagihans)
                ->addColumn('action', function ($penagihan) {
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

                    if (Auth::check() && Auth::user()->can('penagihan.edit')) {
                        $actions .= '<div class="menu-item px-3">
                        <a href="' . route('penagihan.edit', $penagihan->id) . '" class="menu-link px-3">Edit</a>
                    </div>';
                    } else {
                        $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
                    }

                    if (Auth::check() && Auth::user()->can('penagihan.delete')) {
                        $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $penagihan->id . '" 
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
                ->editColumn('status', function ($penagihan) {
                    $statusClass = $penagihan->status == 'OVERDUE' ? 'badge-light-danger' : 'badge-light-success';
                    return '<span class="badge ' . $statusClass . '">' . $penagihan->status . '</span>';
                })
                ->editColumn('priority', function ($penagihan) {
                    $priorityClass = 'badge-light-primary';
                    if ($penagihan->priority == 'P1') {
                        $priorityClass = 'badge-light-danger';
                    } else if ($penagihan->priority == 'P2') {
                        $priorityClass = 'badge-light-warning';
                    } else if ($penagihan->priority == 'P3') {
                        $priorityClass = 'badge-light-info';
                    }
                    return '<span class="badge ' . $priorityClass . '">' . $penagihan->priority . '</span>';
                })
                ->with(['total_piutang' => 'Rp ' . number_format($total_piutang, 0, ',', '.')]) // Menambahkan total ke response
                ->rawColumns(['action', 'status', 'priority'])
                ->make(true);
        }

        return view('admin.crm.tagihan.activeBills.index');
    }

    /**
     * Update aging, status, dan priority untuk semua active bills
     */
    private function updateActiveBillsStatus()
    {
        $activeBills = ActiveBills::all();

        foreach ($activeBills as $bill) {
            // Hitung aging berdasarkan selisih tanggal sekarang dengan due date
            $currentDate = Carbon::now();
            $dueDate = Carbon::parse($bill->duedate);
            $aging = $currentDate->diffInDays($dueDate, false); // false untuk mendapatkan nilai negatif jika overdue

            // Update aging
            $bill->aging = $aging;

            // Update status berdasarkan aging
            if ($aging < 0) {
                $bill->status = 'OVERDUE';
            } elseif ($aging <= 7) {
                $bill->status = 'DUE SOON';
            } else {
                $bill->status = 'ACTIVE';
            }

            // Update priority berdasarkan aging dan jumlah piutang
            if ($aging < 0) {
                // Overdue - prioritas berdasarkan lama overdue dan jumlah
                if (abs($aging) > 30 || $bill->piutang_fisik > 50000000) {
                    $bill->priority = 'P1'; // Prioritas tertinggi
                } elseif (abs($aging) > 14 || $bill->piutang_fisik > 20000000) {
                    $bill->priority = 'P2'; // Prioritas menengah
                } else {
                    $bill->priority = 'P3'; // Prioritas rendah
                }
            } elseif ($aging <= 7) {
                // Due soon
                if ($bill->piutang_fisik > 30000000) {
                    $bill->priority = 'P2';
                } else {
                    $bill->priority = 'P3';
                }
            } else {
                // Active
                if ($bill->piutang_fisik > 50000000) {
                    $bill->priority = 'P2';
                } else {
                    $bill->priority = 'P3';
                }
            }

            $bill->save();
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customer = Customer::all();
        $sales = User::where('iddept', 'D-006')->get();
        $branch = Branch::where('id_parent', '1')->get();
        $rayon = Rayon::all();

        return view('admin.crm.tagihan.activeBills.create', compact('customer', 'sales', 'branch', 'rayon'));
    }

    public function getBranchesByRegional(Request $request)
    {
        try {
            $regional = $request->input('regional');
            
            if (!$regional) {
                return response()->json([
                    'success' => false,
                    'message' => 'Regional parameter is required'
                ], 400);
            }

            $branches = DB::table('m_branch')
                ->where('regional', $regional)
                ->where('id_parent', 1) 
                ->select('id_branch', 'name', 'code')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $branches
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting branches by regional: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data cabang'
            ], 500);
        }
    }

    // New method to get rayons by branch
    public function getRayonsByBranch(Request $request)
    {
        try {
            $branchId = $request->input('id_branch');
            
            if (!$branchId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Branch ID parameter is required'
                ], 400);
            }

            $rayons = DB::table('m_rayon')
                ->where('id_branch', $branchId)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $rayons
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting rayons by branch: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data rayon'
            ], 500);
        }
    }

    // Alternative method if you want to get branches by regional name instead of ID
    public function getBranchesByRegionalName(Request $request)
    {
        try {
            $regionalName = $request->input('regional_name');
            
            if (!$regionalName) {
                return response()->json([
                    'success' => false,
                    'message' => 'Regional name parameter is required'
                ], 400);
            }

            // If you're storing branch names that contain regional info
            $branches = DB::table('m_branch')
                ->where('name', 'LIKE', '%' . $regionalName . '%')
                ->orWhere('regional', $regionalName)
                ->where('status', 'active')
                ->select('id_branch', 'name', 'code', 'regional')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $branches
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting branches by regional name: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data cabang'
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'cabang' => 'required|string|max:255',
            'regional' => 'required|string|max:255',
            'rayon' => 'required|string|max:255',

            // Modified PIC Penagihan validation
            'jenis_pic_penagihan' => 'required|string|in:ASUP,SALES',
            'pic_penagihan' => 'required|exists:users,id',

            'bulan_sampai_di_toko' => 'required|string|max:255',
            'tahun_sampai_di_toko' => 'required|integer',
            'tanggal_sampai_di_toko' => 'required|date',
            'jenis_transaksi' => 'required|string|max:255',
            'kode_pelanggan' => 'required|string|max:255',
            'nama_pelanggan' => 'required|string|max:255',
            'bulan_faktur' => 'required|string|max:255',
            'tahun_faktur' => 'required|integer',
            'no_faktur' => 'required|string|max:255',
            'total_brutto' => 'required|numeric',
            'diskon1' => 'required|numeric|min:0',
            'diskon2' => 'required|numeric|min:0',
            'top' => 'required|integer',
            'status_faktur' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ], [
            // Custom error messages
            'jenis_pic_penagihan.required' => 'Jenis PIC Penagihan wajib dipilih',
            'jenis_pic_penagihan.in' => 'Jenis PIC Penagihan harus ASUP atau SALES',
            'pic_penagihan.required' => 'PIC Penagihan wajib dipilih',
            'pic_penagihan.exists' => 'PIC Penagihan yang dipilih tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Additional validation to ensure the selected user matches the jenis criteria
        $user = User::find($request->pic_penagihan);

        if (!$user) {
            return redirect()->back()
                ->withErrors(['pic_penagihan' => 'User yang dipilih tidak ditemukan'])
                ->withInput();
        }

        // Validate user department and position based on jenis_pic_penagihan
        if ($request->jenis_pic_penagihan === 'SALES') {
            if ($user->iddept !== 'D-006' || $user->idjab !== 'O-025') {
                return redirect()->back()
                    ->withErrors(['pic_penagihan' => 'User yang dipilih tidak sesuai dengan kriteria SALES (Dept: D-006, Jabatan: O-025)'])
                    ->withInput();
            }
        } elseif ($request->jenis_pic_penagihan === 'ASUP') {
            if ($user->iddept !== 'D-006' || $user->idjab !== 'O-041') {
                return redirect()->back()
                    ->withErrors(['pic_penagihan' => 'User yang dipilih tidak sesuai dengan kriteria ASUP (Dept: D-006, Jabatan: O-041)'])
                    ->withInput();
            }
        }

        // Calculate fields automatically
        $data = $request->all();

        // Store PIC information
        $data['jenis_pic_penagihan'] = $request->jenis_pic_penagihan;
        $data['pic_penagihan_id'] = $request->pic_penagihan; // Store user ID
        $data['pic_penagihan_name'] = $user->name; // Store user name for easier access

        // Calculate netto (total_brutto - diskon1 - diskon2)
        $data['total'] = $data['total_brutto'] - $data['diskon1'] - $data['diskon2'];
        $data['piutang_fisik'] = $data['total']; // Assuming piutang_fisik equals netto

        // Calculate due date (tanggal_sampai_di_toko + TOP)
        $tanggalSampai = Carbon::parse($data['tanggal_sampai_di_toko']);
        $dueDate = $tanggalSampai->addDays($data['top']);
        $data['duedate'] = $dueDate->format('Y-m-d');

        // Set bulan due date
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $data['bulan_duedate'] = $monthNames[$dueDate->month];

        // Calculate aging (difference between today and due date)
        $today = Carbon::now();
        $aging = $today->diffInDays($dueDate, false); // false to get negative for overdue
        $data['aging'] = $aging < 0 ? abs($aging) : 0;

        // Set status automatically based on due date
        if ($dueDate->isPast()) {
            $data['status'] = 'OVERDUE';
        } elseif ($dueDate->isToday()) {
            $data['status'] = 'DUE DATE';
        } else {
            $data['status'] = 'BELUM OD';
        }

        // Set priority automatically based on aging
        if ($data['aging'] > 30) {
            $data['priority'] = 'P1';
        } elseif ($data['aging'] > 15) {
            $data['priority'] = 'P2';
        } else {
            $data['priority'] = 'P3';
        }

        try {
            ActiveBills::create($data);

            return redirect()->route('activeBills.index')
                ->with('success', 'Data penagihan berhasil dibuat!');
        } catch (\Exception $e) {
            Log::error('Error creating active bill: ' . $e->getMessage());

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'])
                ->withInput();
        }
    }

    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         // 'cabang' => 'required|string|max:255',
    //         'regional' => 'required|string|max:255',
    //         'rayon' => 'required|string|max:255',
    //         'pic_penagihan' => 'required|string|max:255',
    //         'bulan_sampai_di_toko' => 'required|string|max:255',
    //         'tahun_sampai_di_toko' => 'required|integer',
    //         'tanggal_sampai_di_toko' => 'required|date',
    //         'jenis_transaksi' => 'required|string|max:255',
    //         'kode_pelanggan' => 'required|string|max:255',
    //         'nama_pelanggan' => 'required|string|max:255',
    //         'bulan_faktur' => 'required|string|max:255',
    //         'tahun_faktur' => 'required|integer',
    //         'no_faktur' => 'required|string|max:255',
    //         'total_brutto' => 'required|numeric',
    //         'diskon1' => 'required|numeric|min:0',
    //         'diskon2' => 'required|numeric|min:0',
    //         'top' => 'required|integer',
    //         'status_faktur' => 'required|string|max:255',
    //         'keterangan' => 'nullable|string',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput();
    //     }

    //     // Calculate fields automatically
    //     $data = $request->all();

    //     // Calculate netto (total_brutto - diskon1 - diskon2)
    //     $data['total'] = $data['total_brutto'] - $data['diskon1'] - $data['diskon2'];
    //     $data['piutang_fisik'] = $data['total']; // Assuming piutang_fisik equals netto

    //     // Calculate due date (tanggal_sampai_di_toko + TOP)
    //     $tanggalSampai = Carbon::parse($data['tanggal_sampai_di_toko']);
    //     $dueDate = $tanggalSampai->addDays($data['top']);
    //     $data['duedate'] = $dueDate->format('Y-m-d');

    //     // Set bulan due date
    //     $monthNames = [
    //         1 => 'Januari',
    //         2 => 'Februari',
    //         3 => 'Maret',
    //         4 => 'April',
    //         5 => 'Mei',
    //         6 => 'Juni',
    //         7 => 'Juli',
    //         8 => 'Agustus',
    //         9 => 'September',
    //         10 => 'Oktober',
    //         11 => 'November',
    //         12 => 'Desember'
    //     ];
    //     $data['bulan_duedate'] = $monthNames[$dueDate->month];

    //     // Calculate aging (difference between today and due date)
    //     $today = Carbon::now();
    //     $aging = $today->diffInDays($dueDate, false); // false to get negative for overdue
    //     $data['aging'] = $aging < 0 ? abs($aging) : 0;

    //     // Set status automatically based on due date
    //     if ($dueDate->isPast()) {
    //         $data['status'] = 'OVERDUE';
    //     } elseif ($dueDate->isToday()) {
    //         $data['status'] = 'DUE DATE';
    //     } else {
    //         $data['status'] = 'BELUM OD';
    //     }

    //     // Set priority automatically based on aging
    //     if ($data['aging'] > 30) {
    //         $data['priority'] = 'P1';
    //     } elseif ($data['aging'] > 15) {
    //         $data['priority'] = 'P2';
    //     } else {
    //         $data['priority'] = 'P3';
    //     }

    //     ActiveBills::create($data);

    //     return redirect()->route('activeBills.index')
    //         ->with('success', 'Data penagihan berhasil dibuat!');
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penagihan = ActiveBills::findOrFail($id);

        return view('admin.crm.tagihan.activeBills.show', compact('penagihan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penagihan = ActiveBills::findOrFail($id);

        return view('admin.crm.tagihan.activeBills.edit', compact('penagihan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'cabang' => 'required|string|max:255',
            'regional' => 'required|string|max:255',
            'rayon' => 'required|string|max:255',
            'pic_penagihan' => 'required|string|max:255',
            'bulan_sampai_di_toko' => 'required|string|max:255',
            'tahun_sampai_di_toko' => 'required|integer',
            'tanggal_sampai_di_toko' => 'required|date',
            'jenis_transaksi' => 'required|string|max:255',
            'kode_pelanggan' => 'required|string|max:255',
            'nama_pelanggan' => 'required|string|max:255',
            'bulan_faktur' => 'required|string|max:255',
            'tahun_faktur' => 'required|integer',
            'no_faktur' => 'required|string|max:255',
            'total' => 'required|numeric',
            'piutang_fisik' => 'required|numeric',
            'top' => 'required|integer',
            'aging' => 'required|integer',
            'duedate' => 'required|date',
            'status' => 'required|string|max:255',
            'priority' => 'required|string|max:255',
            'status_faktur' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'bulan_duedate' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $penagihan = ActiveBills::findOrFail($id);
        $penagihan->update($request->all());

        return redirect()->route('penagihan.index')
            ->with('success', 'Data penagihan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penagihan = ActiveBills::findOrFail($id);
        $penagihan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data penagihan berhasil dihapus!'
        ]);
    }

    /**
     * Menampilkan form untuk mengimpor data Excel
     */
    public function importForm()
    {
        return view('penagihan.import');
    }

    /**
     * Memproses file Excel yang diimpor
     */
    public function importExcel(Request $request)
    {
        return redirect()->route('penagihan.index')
            ->with('success', 'Data berhasil diimpor!');
    }
}
