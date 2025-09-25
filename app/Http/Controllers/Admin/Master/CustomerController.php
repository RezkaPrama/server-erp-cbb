<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Branch;
use App\Models\Master\Customer;
use App\Models\Master\JenisToko;
use App\Models\Master\Rayon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class CustomerController extends Controller
{

    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:master pelanggan.index|master pelanggan.create|master pelanggan.edit|master pelanggan.delete']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.master.customer.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getData()
    {
        $customers = Customer::select([
            'idcust',
            'nama',
            'alamat',
            'telepon',
            'nama_pemilik',
            'status',
            'create_date'
        ]);

        return DataTables::of($customers)
            ->addColumn('action', function ($customer) {
                $actions = '<td class="text-end">';

                // Always show the actions dropdown button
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

                // Edit button - always show but disable if no permission
                if (Auth::check() && Auth::user()->can('master pelanggan.edit')) {
                    $actions .= '<div class="menu-item px-3">
                        <a href="' . route('admin.customer.edit', $customer->idcust) . '" class="menu-link px-3">Edit</a>
                    </div>';
                } else {
                    $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
                }

                // Delete button - always show but disable if no permission
                if (Auth::check() && Auth::user()->can('master pelanggan.delete')) {
                    $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $customer->idcust . '" 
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
            ->editColumn('nama', function ($customer) {
                return '<span class="text-dark fw-bold">' . $customer->nama . '</span>';
            })
            ->editColumn('telepon', function ($customer) {
                $class = $customer->telepon ? 'text-success' : 'text-muted';
                return '<span class="' . $class . '">' . $customer->telepon ?? 'No Phone' . '</span>';
            })
            ->editColumn('create_date', function ($customer) {
                return $customer->create_date ?
                    '<span class="text-gray-600">' . Carbon::parse($customer->create_date)->format('d M Y, H:i') . '</span>' : '';
            })
            ->editColumn('status', function ($customer) {
                $statusClass = $customer->status == 'Active' ? 'badge-light-success' : 'badge-light-danger';
                return '<span class="badge ' . $statusClass . '">' . $customer->status . '</span>';
            })
            ->rawColumns(['action', 'nama', 'telepon', 'status', 'create_date'])
            ->make(true);
    }

    public function getCustomerDetail(Request $request)
    {
        $id_cust = $request->idcust;
        $customer = DB::table('m_customer')
            ->select(
                '*',
                'd_putus',
                'd_retunable',
                'd_konsinyasi',
                'd_counter',
                'd_cns'
            )
            ->where('idcust', $id_cust)
            ->first();

        if ($customer) {
            // Create discounts array for easier frontend handling
            $discounts = [
                'PUTUS' => $customer->d_putus ?? 0,
                'RETUNABLE' => $customer->d_retunable ?? 0,
                'KONSINYASI' => $customer->d_konsinyasi ?? 0,
                'COUNTER' => $customer->d_counter ?? 0,
                'COUNTER NON SPG' => $customer->d_cns ?? 0
            ];

            return response()->json([
                'success' => true,
                'data' => $customer,
                'discounts' => $discounts
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan!'
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisTokos = JenisToko::all();
        // $kotas = Kota::all();
        $cabangs = Branch::all();
        $rayons = Rayon::all();
        $googleMapsApiKey = config('services.google.maps.api_key');
        
        return view('admin.master.customer.create', compact('jenisTokos', 'cabangs', 'rayons', 'googleMapsApiKey'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:80',
            'alamat' => 'required|string|max:250',
            'id_jenis_toko' => 'required|string|max:5',
            'idkota' => 'required|string|max:3',
            'cabang' => 'required|string|max:6',
            'telepon' => 'nullable|string|max:50',
            'telepon_pemilik' => 'nullable|string|max:50',
            'nama_pemilik' => 'nullable|string|max:50',
            'kecamatan' => 'nullable|string|max:100',
            'kelurahan' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'ktp' => 'nullable|string|max:100',
            'rayon' => 'nullable|string|max:8',
            
            // Validasi file upload
            'foto_ktp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_toko' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_survey' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            
        ]);

        // Generate ID Customer
        $idcust = $this->generateIdCustomer();
        
        // Generate Register Code
        $register = $this->generateRegisterCode();

        // Handle file uploads
        $fotoKtpPath = null;
        $fotoTokoPath = null;
        $fotoSurveyPath = null;

        if ($request->hasFile('foto_ktp')) {
            $fotoKtpPath = $request->file('foto_ktp')->store('customers/ktp', 'public');
        }

        if ($request->hasFile('foto_toko')) {
            $fotoTokoPath = $request->file('foto_toko')->store('customers/toko', 'public');
        }

        if ($request->hasFile('foto_survey')) {
            $fotoSurveyPath = $request->file('foto_survey')->store('customers/survey', 'public');
        }

        // Create customer
        $customer = Customer::create([
            'idcust' => $idcust,
            'id_jenis_toko' => $request->id_jenis_toko,
            'register' => $register,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'idkota' => $request->idkota,
            'cabang' => $request->cabang,
            'putus' => $request->has('putus') ? 1 : 0,
            'retunable' => $request->has('retunable') ? 1 : 0,
            'counter' => $request->has('counter') ? 1 : 0,
            'konsinyasi' => $request->has('konsinyasi') ? 1 : 0,
            'cns' => $request->has('cns') ? 1 : 0,
            'cust_online' => $request->has('cust_online') ? 1 : 0,
            'd_putus' => $request->d_putus ?? 0,
            'd_retunable' => $request->d_retunable ?? 0,
            'd_konsinyasi' => $request->d_konsinyasi ?? 0,
            'd_counter' => $request->d_counter ?? 0,
            'd_cns' => $request->d_cns ?? 0,
            'telepon' => $request->telepon,
            'telepon_pemilik' => $request->telepon_pemilik,
            'rayon' => $request->rayon,
            'nama_pemilik' => $request->nama_pemilik,
            'kecamatan' => $request->kecamatan,
            'status' => $request->status ?? 'AKTIF',
            'blokir' => $request->blokir ?? 'BLOKIR ORDER TIDAK AKTIF',
            'ktp' => $request->ktp,
            'kelurahan' => $request->kelurahan,
            'provinsi' => $request->provinsi,
            'foto_ktp' => $fotoKtpPath,
            'foto_toko' => $fotoTokoPath,
            'foto_survey' => $fotoSurveyPath,
            'create_by' => Auth::user()->name ?? 'System',
            'create_date' => now(),
            'update_by' => Auth::user()->name ?? 'System',
            'update_date' => now(),
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan dengan ID: ' . $idcust);
    }

    private function generateIdCustomer()
    {
        // Generate ID Customer format: 8 karakter
        $lastCustomer = Customer::orderBy('id', 'desc')->first();
        $lastId = $lastCustomer ? intval(substr($lastCustomer->idcust, 2)) : 0;
        $newId = $lastId + 1;
        
        return 'CS' . str_pad($newId, 6, '0', STR_PAD_LEFT);
    }

    private function generateRegisterCode()
    {
        // Generate Register Code format: 6 karakter
        return strtoupper(Str::random(6));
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
        $validated = $request->validate([
            'id_jenis_toko' => 'required',
            'register' => 'required',
            'nama' => 'required',
        ]);

        $validated['update_date'] = now();
        $validated['update_by'] = auth()->user()->name ?? 'system';

        $customer = Customer::findOrFail($id);
        $customer->update($validated);

        return redirect()->route('admin.customer.index')->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $customer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Customer has been deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting customer: ' . $e->getMessage()
            ]);
        }
    }
}
