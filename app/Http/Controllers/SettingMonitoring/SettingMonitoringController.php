<?php

namespace App\Http\Controllers\SettingMonitoring;

use App\Http\Controllers\Controller;
use App\Models\MonitoringManufaktur\SettingMonitoring;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SettingMonitoringController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $currentMonth = $request->get('month', now()->month);
        $currentYear = $request->get('year', now()->year);

        if ($request->ajax()) {
            $monthlyData = SettingMonitoring::getMonthlyData($currentMonth, $currentYear);

            return DataTables::of($monthlyData)
                ->addIndexColumn()
                ->editColumn('tanggal_monitoring', function ($row) {
                    return Carbon::parse($row->tanggal_monitoring)->format('d/m/Y');
                })
                // ->editColumn('knit_qty', function ($row) {
                //     return number_format($row->knit_qty, 2);
                // })
                ->editColumn('saldo_awal_dz', function ($row) {
                    return number_format($row->saldo_awal_dz, 2);
                })
                ->editColumn('masuk_dari_sewing_dz', function ($row) {
                    return number_format($row->masuk_dari_sewing_dz, 2);
                })
                ->editColumn('dikerjakan_setting_dz', function ($row) {
                    return number_format($row->dikerjakan_setting_dz, 2);
                })
                ->editColumn('sisa_penumpukan_saldo_akhir_dz', function ($row) {
                    return number_format($row->sisa_penumpukan_saldo_akhir_dz, 2);
                })
                ->editColumn('bs', function ($row) {
                    return number_format($row->bs, 2);
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('setting-monitoring.edit', $row->id);
                    $deleteUrl = route('setting-monitoring.destroy', $row->id);

                    return '
                    <div class="btn-group" role="group">
                        <a href="' . $editUrl . '" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit">edit</i>
                        </a>
                        <form method="POST" action="' . $deleteUrl . '" class="d-inline" onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $months = [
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

        return view('admin.setting-monitoring.index', compact('currentMonth', 'currentYear', 'months'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil data monitoring QC terakhir untuk mendapatkan sisa_qty sebagai saldo awal
        $lastMonitoring = SettingMonitoring::orderBy('tanggal_monitoring', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        $saldoAwal = 0;
        if ($lastMonitoring) {
            // Hitung sisa_qty dari data terakhir
            $saldoAwal = ($lastMonitoring->saldo_awal_dz + $lastMonitoring->masuk_dari_sewing_dz) - $lastMonitoring->dikerjakan_setting_dz;
        }

        return view('admin.setting-monitoring.create', compact('saldoAwal'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_monitoring' => 'required|date',
            'masuk_dari_sewing_dz' => 'required',
            'saldo_awal_dz' => 'required',
            'dikerjakan_setting_dz' => 'required',
            'sisa_penumpukan_saldo_akhir_dz' => 'required',
            'keterangan' => 'nullable|string|max:255'
        ]);

        // $workOrder = WorkOrder::find($validated['work_order_id']);

        // Create monitoring record
        $monitoring = new SettingMonitoring($validated);
        // $monitoring->work_order_code = $workOrder->work_order_code;
        $monitoring->bulan_tahun = strtoupper(Carbon::parse($validated['tanggal_monitoring'])->format('F Y'));
        $monitoring->calculateSisa();
        $monitoring->save();

        return redirect()->route('setting-monitoring.index')
            ->with('success', 'Data monitoring setting berhasil disimpan');
    }

     /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $monitoring = SettingMonitoring::with('details')->findOrFail($id);
        return view('admin.setting-monitoring.show', compact('monitoring'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $monitoring = SettingMonitoring::findOrFail($id);
        return view('admin.setting-monitoring.edit', compact('monitoring'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $monitoring = SettingMonitoring::findOrFail($id);

        $validated = $request->validate([
            'tanggal_monitoring' => 'required|date',
            'masuk_dari_sewing_dz' => 'required',
            'saldo_awal_dz' => 'required',
            'dikerjakan_setting_dz' => 'required',
            'sisa_penumpukan_saldo_akhir_dz' => 'required',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $monitoring->fill($validated);
        $monitoring->bulan_tahun = strtoupper(Carbon::parse($validated['tanggal_monitoring'])->format('F Y'));
        $monitoring->calculateSisa();
        $monitoring->save();

        return redirect()->route('setting-monitoring.index')
            ->with('success', 'Data monitoring Setting berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $monitoring = SettingMonitoring::findOrFail($id);
        $monitoring->delete();

        return redirect()->route('setting-monitoring.index')
            ->with('success', 'Data monitoring berhasil dihapus');
    }

    public function print(Request $request)
    {
        $currentMonth = Carbon::now()->format('F Y');
        $selectedMonth = $request->get('month', $currentMonth);
        
        $monthYear = explode(' ', $selectedMonth);
        $month = $monthYear[0];
        $year = $monthYear[1];
        
        $rekapData = SettingMonitoring::byMonth($month, $year)
            ->orderBy('nomor_urut')
            ->get();

        $bulanIndonesia = [
            'JANUARY' => 'JANUARI',
            'FEBRUARY' => 'FEBRUARI',
            'MARCH' => 'MARET',
            'APRIL' => 'APRIL',
            'MAY' => 'MEI',
            'JUNE' => 'JUNI',
            'JULY' => 'JULI',
            'AUGUST' => 'AGUSTUS',
            'SEPTEMBER' => 'SEPTEMBER',
            'OCTOBER' => 'OKTOBER',
            'NOVEMBER' => 'NOVEMBER',
            'DECEMBER' => 'DESEMBER'
        ];

        $periodeBulan = ($bulanIndonesia[strtoupper($month)] ?? strtoupper($month)) . ' ' . $year;

        return view('rekap-monitoring.print', compact('rekapData', 'periodeBulan'));
    }
}
