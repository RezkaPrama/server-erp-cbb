<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort_if(Gate::denies('master employee.index'), 403);

        return view('admin.master.employees.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getData()
    {
        $employee = Employee::select([
            'id',
            'idemployee',
            'idjab',
            'iddept',
            'no_identitas',
            'nama',
            'tmp_lahir',
            'tgl_lahir',
            'alamat',
            'telepon',
            'tgl_masuk',
            'tgl_resign',
            'aktif',
            'kode_cab',
        ]);

        $employee = $employee->with(['cabang:cabang'])
            ->with(['jabatan:jabatan'])
            ->with(['departement:departement'])
            ->get()
            ->map(function ($item) {

                $item->cabang = $item->cabang ? $item->cabang->cabang : '-';
                $item->jabatan = $item->jabatan ? $item->jabatan->jabatan : '-';
                $item->departement = $item->departement ? $item->departement->departement : '-';

                // $item->cabang_name = $item->cabang ? $item->cabang->nama : '-';

                return $item;
            });

        return DataTables::of($employee)
            ->addColumn('action', function ($row) {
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
                if (Auth::check() && Auth::user()->can('master employee.edit')) {
                    $actions .= '<div class="menu-item px-3">
                        <a href="' . route('admin.employees.edit', $row->id) . '" class="menu-link px-3">Edit</a>
                    </div>';
                } else {
                    $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                    </div>';
                }

                // Delete button - always show but disable if no permission
                if (Auth::check() && Auth::user()->can('master employee.delete')) {
                    $actions .= '<div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                        data-id="' . $row->id . '" 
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
            ->editColumn('nama', function ($row) {
                return '<span class="text-dark fw-bold">' . $row->nama . '</span>';
            })
            ->editColumn('telepon', function ($row) {
                $class = $row->telepon ? 'text-success' : 'text-muted';
                return '<span class="' . $class . '">' . $row->telepon ?? 'No Phone' . '</span>';
            })
            ->editColumn('aktif', function ($row) {
                $statusClass = $row->aktif == 1 ? 'badge-light-success' : 'badge-light-danger';
                $statusContent = $row->aktif == 1 ? 'Aktif' : 'Tidak Aktif';
                return '<span class="badge ' . $statusClass . '">' . $statusContent . '"</span>';
            })
            ->rawColumns(['action', 'nama', 'telepon', 'aktif', 'jabatan'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(Gate::denies('master employee.create'), 403);

        return view('admin.master.employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idemployee' => 'required|unique:m_employee,idemployee|max:6',
            'nama' => 'required|max:30',
            'telepon' => 'nullable|max:15',
            'no_identitas' => 'nullable|max:16',
        ]);

        Employee::create($request->all());
        return redirect()->route('admin.master.employees.index')->with('success', 'Data Pegawai Berhasil Disimpan!');
    }

    // In EmployeeController.php
    public function search(Request $request)
    {
        $term = $request->input('q');
        $employees = Employee::where('nama', 'LIKE', "%$term%")
            ->orWhere('idemployee', 'LIKE', "%$term%")
            ->select('id', 'idemployee', 'nama')
            ->limit(10)
            ->get();

        $results = [];
        foreach ($employees as $employee) {
            $results[] = [
                'id' => $employee->id,
                'text' => $employee->idemployee . ' - ' . $employee->nama
            ];
        }

        return response()->json(['results' => $results]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return view('admin.master.employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('admin.master.employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'nama' => 'required|max:30',
            'telepon' => 'nullable|max:15',
            'no_identitas' => 'nullable|max:16',
        ]);

        $employee->update($request->all());
        return redirect()->route('admin.master.employees.index')->with('success', 'Data Pegawai Berhasil Diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('admin.master.employees.index')->with('success', 'Data Pegawai Berhasi Dihapus!');
    }
}
