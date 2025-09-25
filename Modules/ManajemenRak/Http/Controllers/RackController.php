<?php

namespace Modules\ManajemenRak\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\ManajemenRak\Entities\Rack;
use Modules\ManajemenRak\Entities\RackHistory;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class RackController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('manajemen rak.index'), 403);

    //     // Dasar query dengan relasi yang dibutuhkan
    //     $query = Rack::with(['histories']);

    //     // Join dengan tabel m_rack_history untuk mendapatkan salesman_id
    //     $query->leftJoin('m_rack_history', 'm_rack_history.rack_id', '=', 'm_rack.id')
    //     ->leftJoin('users', 'users.id', '=', 'm_rack_history.salesman_id')
    //         ->select('m_rack.*', 'm_rack_history.salesman_id', 'm_rack_history.store',
    //         'm_rack_history.longitude',
    //         'm_rack_history.latitude',
    //          'users.name as salesman_name');

    //     // Search functionality
    //     if ($request->has('search') && $request->search != '') {
    //         $search = $request->search;
    //         $query->where(function ($q) use ($search) {
    //             $q->where('m_rack.serial_number', 'like', "%{$search}%")
    //                 ->orWhere('m_rack.type_rack', 'like', "%{$search}%")
    //                 ->orWhere('m_rack.brand_rack', 'like', "%{$search}%");
    //         });
    //     }

    //     // Custom sorting seperti di CodeIgniter
    //     // Gunakan DB::raw untuk menerapkan fungsi ISNULL
    //     $query->orderByRaw('ISNULL(m_rack.type_rack) ASC')
    //         ->orderByRaw('m_rack.type_rack = \'\' ASC')
    //         ->orderByRaw('ISNULL(m_rack.brand_rack) ASC')
    //         ->orderByRaw('m_rack.brand_rack = \'\' ASC');

    //     // Jika ingin tetap memberikan opsi sorting dari request
    //     if ($request->has('sort_by') && $request->has('sort_direction')) {
    //         $sortBy = $request->get('sort_by', 'id');
    //         $sortDirection = $request->get('sort_direction', 'desc');
    //         $query->orderBy('m_rack.' . $sortBy, $sortDirection);
    //     }

    //     // Paginate results
    //     $racks = $query->paginate(10);

    //     // Return view with data
    //     return view('manajemenrak::index', [
    //         'racks' => $racks,
    //         'request' => $request
    //     ]);
    // }

    public function index(Request $request)
    {
        abort_if(Gate::denies('manajemen rak.index'), 403);

        if ($request->ajax()) {
            $query = Rack::with(['histories'])
                ->leftJoin('m_rack_history', 'm_rack_history.rack_id', '=', 'm_rack.id')
                ->leftJoin('users', 'users.id', '=', 'm_rack_history.salesman_id')
                ->select(
                    'm_rack.*',
                    'm_rack_history.salesman_id',
                    'm_rack_history.store',
                    'm_rack_history.longitude',
                    'm_rack_history.latitude',
                    'users.name as salesman_name'
                );

            // Search functionality
            if ($request->has('search') && $request->search['value'] != '') {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('m_rack.serial_number', 'like', "%{$search}%")
                        ->orWhere('m_rack.type_rack', 'like', "%{$search}%")
                        ->orWhere('m_rack.brand_rack', 'like', "%{$search}%");
                });
            }

            // Custom sorting
            $query->orderByRaw('ISNULL(m_rack.type_rack) ASC')
                ->orderByRaw('m_rack.type_rack = \'\' ASC')
                ->orderByRaw('ISNULL(m_rack.brand_rack) ASC')
                ->orderByRaw('m_rack.brand_rack = \'\' ASC');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="#" class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor"></path>
                        </svg>
                    </span></a>
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="' . route('rack.show', $row->id) . '" class="menu-link px-3">Lihat Histori Rak</a>
                    </div>
                    
                </div>';
                    return $actionBtn;
                })
                ->addColumn('qrcode', function ($row) {
                    return QrCode::size(50)->generate($row->id);
                })
                ->editColumn('store', function ($row) {
                    return '<span class="badge badge-light-success">' . $row->store . '</span>';
                })
                ->editColumn('brand_rack', function ($row) {
                    return '<span class="badge badge-light-dark">' . $row->brand_rack . '</span>';
                })
                ->editColumn('status', function ($row) {
                    $class = 'badge-success';
                    if ($row->status == 'Jelek') {
                        $class = 'badge-danger';
                    } else if ($row->status == 'Kurang Bagus') {
                        $class = 'badge-info';
                    } else if ($row->status == 'Butuh Perbaikan') {
                        $class = 'badge-warning';
                    }

                    return '<span class="badge ' . $class . '">' . ucfirst($row->status) . '</span>';
                })
                ->editColumn('approval', function ($row) {
                    $class = $row->approval == 'Pending' ? 'badge-warning' : 'badge-success';
                    return '<span class="badge ' . $class . '">' . ucfirst($row->approval) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'store', 'brand_rack', 'status', 'approval'])
                ->make(true);
        }

        $googleMapsApiKey = config('services.google.maps.api_key');

        return view('manajemenrak::index', compact('googleMapsApiKey'));
    }

    /**
     * Get status badge class based on status value
     *
     * @param string $status
     * @return string
     */
    public function getAllLocations()
    {
        // Using query builder to replicate the same SQL logic as your CodeIgniter version
        $racks = DB::table('m_rack_history as rh')
            ->join(DB::raw('(SELECT rack_id, MAX(timestamp) as max_date
                    FROM m_rack_history
                    WHERE latitude IS NOT NULL
                    AND longitude IS NOT NULL
                    GROUP BY rack_id) as latest'), function ($join) {
                $join->on('rh.rack_id', '=', 'latest.rack_id')
                    ->on('rh.timestamp', '=', 'latest.max_date');
            })
            ->leftJoin('m_rack as r', 'rh.rack_id', '=', 'r.id')
            ->whereNotNull('rh.latitude')
            ->whereNotNull('rh.longitude')
            ->where('rh.latitude', '!=', '')
            ->where('rh.longitude', '!=', '')
            ->select('rh.*', 'r.type_rack', 'r.brand_rack', 'r.serial_number', 'r.photo')
            ->get();

        return response()->json($racks);
    }

    /**
     * Generate QR Code for rack
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function generateQrCode($id)
    {
        // Untuk sementara, return dummy image
        return response()->file(public_path('images/qrcode_placeholder.png'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('manajemenrak::create');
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
        $rack = Rack::findOrFail($id);
        $rakHistory = RackHistory::where('rack_id', $id)->orderBy('timestamp', 'ASC')->get();
        $rakTimeline = RackHistory::where('rack_id', $id)->orderBy('timestamp', 'ASC')->get();
        $googleMapsApiKey = config('services.google.maps.api_key');

        return view('manajemenrak::show', compact('rack', 'rakHistory', 'rakTimeline', 'googleMapsApiKey'));
    }

    public function getLocationsForMap($id)
    {
        $locations = RackHistory::where('rack_id', $id)
            ->orderBy('timestamp', 'ASC')
            ->get();

        return response()->json($locations);
    }

    public function printQrcode($id)
    {
        $rack = Rack::findOrFail($id);
        return view('crm.rack.print_qrcode', compact('rack'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('manajemenrak::edit');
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
