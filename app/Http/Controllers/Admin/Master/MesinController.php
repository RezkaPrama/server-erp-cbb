<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\BomProcess;
use App\Models\Master\Mesin;
use App\Models\Master\MesinLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class MesinController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('master mesin.index'), 403);

        if ($request->ajax()) {
            $query = Mesin::with(['mesinLine']);

            // Filter by status if provided
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($machine) {
                    $actionBtn = '<div class="d-inline-flex">';
                    $actionBtn .= '<a href="' . route('admin.mesin.edit', $machine->id) . '" class="btn btn-warning btn-sm me-2">';
                    $actionBtn .= '<i class="ph-pencil"></i></a>';

                    $actionBtn .= '<form action="' . route('admin.mesin.destroy', $machine->id) . '" method="POST" class="delete-form">';
                    $actionBtn .= csrf_field() . method_field('DELETE');
                    $actionBtn .= '<button type="button" class="btn btn-danger btn-sm delete-btn">';
                    $actionBtn .= '<i class="ph-trash"></i></button></form>';

                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->addColumn('machine_type', function ($machine) {
                    return $machine->mesinLine->type_mc ?? 'N/A';
                })
                ->addColumn('rpm', function ($machine) {
                    return $machine->mesinLine->rpm ?? 'N/A';
                })
                ->addColumn('target', function ($machine) {
                    return $machine->mesinLine->target ?? 'N/A';
                })
                ->addColumn('ukuran', function ($machine) {
                    return $machine->mesinLine->ukuran ?? 'N/A';
                })
                ->addColumn('sku', function ($machine) {
                    return '<span class="badge bg-info">' . $machine->mesinLine->akronim_product . '</span>';
                })

                ->addColumn('status_badge', function ($machine) {
                    if ($machine->status == 'Aktif') {
                        return '<span class="badge bg-success">Aktif</span>';
                    } else {
                        return '<span class="badge bg-danger">Tidak Aktif</span>';
                    }
                })
                ->rawColumns(['action', 'status_badge', 'sku'])
                ->make(true);
        }

        $statuses = [
            'Aktif' => 'Aktif',
            'Tidak Aktif' => 'Tidak Aktif'
        ];

        return view('admin.master.machines.index', [
            'statuses' => $statuses,
            'request' => $request,
            'status' => $request->status
        ]);
    }

    public function create()
    {
        $machine_type = MesinLine::all();
        $process = BomProcess::all();

        return view('admin.master.machines.create', compact('machine_type', 'process'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'id_proses' => 'required',
            'type_mc' => 'required',
            'status' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Simpan data Mesin gagal! Periksa form input.');
        }

        $machine = new Mesin();
        $machine->name = $request->name;
        $machine->id_mc_line = $request->type_mc;
        $machine->id_proses = $request->id_proses;
        $machine->status = $request->status;
        $machine->created_by = Auth::id();
        $machine->created_at = now();

        if ($machine->save()) {
            return redirect()->route('admin.mesin.index')
                ->with('success', 'Simpan data Mesin berhasil.');
        } else {
            return redirect()->route('admin.mesin.index')
                ->with('error', 'Simpan data Mesin gagal!');
        }
    }

    public function edit($id)
    {
        $mesin = Mesin::findOrFail($id);
        $machine_type = MesinLine::all();
        $process = BomProcess::all();

        return view('admin.master.machines.edit', compact('mesin', 'machine_type', 'process'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'id_proses' => 'required',
            'type_mc' => 'required',
            'status' => 'required',
            // Add validation for m_mc_line fields
            'type_mc_name' => 'required',
            'volume_month' => 'nullable|numeric',
            'volume_day' => 'nullable|numeric',
            'capacity' => 'nullable|numeric',
            'target' => 'nullable|numeric',
            'rpm' => 'nullable|numeric',
            'ukuran' => 'nullable',
            'akronim_product' => 'nullable'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Update data Mesin gagal! Periksa form input.');
        }

        // Begin transaction
        DB::beginTransaction();

        try {
            // Update m_mc
            $machine = Mesin::findOrFail($id);
            $mcLineId = $machine->id_mc_line; // Store the current mc_line_id

            $machine->name = $request->name;
            $machine->id_mc_line = $request->type_mc;
            $machine->id_proses = $request->id_proses;
            $machine->status = $request->status;
            $machine->updated_by = Auth::id();
            $machine->updated_at = now();
            $machine->save();

            // Update m_mc_line if it's the same ID
            if ($request->type_mc == $mcLineId && $request->update_mc_line) {
                $mcLine = MesinLine::findOrFail($mcLineId);
                $mcLine->type_mc = $request->type_mc_name;
                $mcLine->volume_month = $request->volume_month;
                $mcLine->volume_day = $request->volume_day;
                $mcLine->capacity = $request->capacity;
                $mcLine->target = $request->target;
                $mcLine->rpm = $request->rpm;
                $mcLine->ukuran = $request->ukuran;
                $mcLine->akronim_product = $request->akronim_product;
                $mcLine->updated_by = Auth::id();
                $mcLine->updated_at = now();
                $mcLine->save();
            }

            DB::commit();

            return redirect()->route('admin.mesin.index')
                ->with('success', 'Update data Mesin berhasil.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.mesin.index')
                ->with('error', 'Update data Mesin gagal! ' . $e->getMessage());
        }
    }

    // public function update(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'id_proses' => 'required',
    //         'type_mc' => 'required',
    //         'status' => 'required'
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput()
    //             ->with('error', 'Update data Mesin gagal! Periksa form input.');
    //     }

    //     $machine = Mesin::findOrFail($id);
    //     $machine->name = $request->name;
    //     $machine->id_mc_line = $request->type_mc;
    //     $machine->id_proses = $request->id_proses;
    //     $machine->status = $request->status;
    //     $machine->updated_by = Auth::id();
    //     $machine->updated_at = now();

    //     if ($machine->save()) {
    //         return redirect()->route('admin.mesin.index')
    //             ->with('success', 'Update data Mesin berhasil.');
    //     } else {
    //         return redirect()->route('admin.mesin.index')
    //             ->with('error', 'Update data Mesin gagal!');
    //     }
    // }

    public function destroy($id)
    {
        $machine = Mesin::findOrFail($id);

        if ($machine->delete()) {
            return redirect()->route('admin.mesin.index')
                ->with('success', 'Hapus data Mesin berhasil.');
        } else {
            return redirect()->route('admin.mesin.index')
                ->with('error', 'Hapus data Mesin gagal!');
        }
    }

    public function addTypeMc(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_mc' => 'required',
            'volume_month' => 'required|numeric',
            'volume_day' => 'required|numeric',
            'capacity' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $machineLine = new MesinLine();
        $machineLine->type_mc = $request->type_mc;
        $machineLine->volume_month = $request->volume_month;
        $machineLine->volume_day = $request->volume_day;
        $machineLine->capacity = $request->capacity;
        $machineLine->rpm = $request->rpm;
        $machineLine->target = $request->target;
        $machineLine->ukuran = $request->ukuran;
        $machineLine->akronim_product = $request->akronim_product;
        $machineLine->created_by = Auth::id();
        $machineLine->created_at = now();

        if ($machineLine->save()) {
            return response()->json($machineLine);
        } else {
            return response()->json(['error' => 'Failed to add machine type'], 500);
        }
    }
}
