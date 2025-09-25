<?php

namespace App\Http\Controllers\SewingMonitoring;

use App\Http\Controllers\Controller;
use App\Models\MonitoringManufaktur\SewingMonitoring;
use App\Models\MonitoringManufaktur\SewingMonitoringDetail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class SewingMonitoringController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $currentMonth = $request->get('month', now()->month);
        $currentYear = $request->get('year', now()->year);

        if ($request->ajax()) {
            $monthlyData = SewingMonitoring::getMonthlyData($currentMonth, $currentYear);

            return DataTables::of($monthlyData)
                ->addIndexColumn()
                ->editColumn('tanggal_monitoring', function ($row) {
                    return Carbon::parse($row->tanggal_monitoring)->format('d/m/Y');
                })
                // ->editColumn('knit_qty', function ($row) {
                //     return number_format($row->knit_qty, 2);
                // })
                ->editColumn('saldo_awal_bagus', function ($row) {
                    return number_format($row->saldo_awal_bagus, 2);
                })
                ->editColumn('masuk_dari_qc_produksi', function ($row) {
                    return number_format($row->masuk_dari_qc_produksi, 2);
                })
                ->editColumn('dikerjakan_sewing_produksi', function ($row) {
                    return number_format($row->dikerjakan_sewing_produksi, 2);
                })
                ->editColumn('sisa_penumpukan_saldo_akhir', function ($row) {
                    return number_format($row->sisa_penumpukan_saldo_akhir, 2);
                })
                ->editColumn('sisa_bagus', function ($row) {
                    return number_format($row->sisa_bagus, 2);
                })
                ->editColumn('wudhu', function ($row) {
                    return number_format($row->wudhu, 2);
                })
                ->editColumn('bs_sewing', function ($row) {
                    return number_format($row->bs_sewing, 2);
                })
                ->editColumn('qc', function ($row) {
                    return number_format($row->qc, 2);
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('sewing-monitoring.edit', $row->id);
                    $deleteUrl = route('sewing-monitoring.destroy', $row->id);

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

        return view('admin.sewing-monitoring.index', compact('currentMonth', 'currentYear', 'months'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil data monitoring QC terakhir untuk mendapatkan sisa_qty sebagai saldo awal
        $lastMonitoring = SewingMonitoring::orderBy('tanggal_monitoring', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        $saldoAwal = 0;
        if ($lastMonitoring) {
            // Hitung sisa_qty dari data terakhir
            $saldoAwal = ($lastMonitoring->saldo_awal_bagus + $lastMonitoring->masuk_dari_qc_produksi) - $lastMonitoring->dikerjakan_sewing_produksi;
        }

        return view('admin.sewing-monitoring.create', compact('saldoAwal'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_monitoring' => 'required|date',
            'masuk_dari_qc_produksi' => 'required',
            'saldo_awal_bagus' => 'required',
            'dikerjakan_sewing_produksi' => 'required',
            'sisa_penumpukan_saldo_akhir' => 'required',
            'sisa_bagus' => 'nullable',
            'wudhu' => 'nullable',
            'bs_sewing' => 'nullable',
            'qc' => 'nullable',
            'keterangan' => 'nullable|string|max:255'
        ]);

        // $workOrder = WorkOrder::find($validated['work_order_id']);

        // Create monitoring record
        $monitoring = new SewingMonitoring($validated);
        // $monitoring->work_order_code = $workOrder->work_order_code;
        $monitoring->bulan_tahun = strtoupper(Carbon::parse($validated['tanggal_monitoring'])->format('F Y'));
        $monitoring->calculateSisa();
        $monitoring->save();

        return redirect()->route('sewing-monitoring.index')
            ->with('success', 'Data monitoring Sewing berhasil disimpan');
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'tanggal_monitoring' => 'required|date',
    //         'periode' => 'required|string',
    //         'details' => 'required|array|min:1',
    //         'details.*.no_urut' => 'required|integer',
    //     ]);

    //     $monitoring = SewingMonitoring::create([
    //         'tanggal_monitoring' => $request->tanggal_monitoring,
    //         'periode' => $request->periode
    //     ]);

    //     foreach ($request->details as $detail) {
    //         SewingMonitoringDetail::create([
    //             'sewing_monitoring_id' => $monitoring->id,
    //             'no_urut' => $detail['no_urut'],
    //             'saldo_awal_bagus' => $detail['saldo_awal_bagus'] ?? null,
    //             'saldo_awal_bagus_unit' => $detail['saldo_awal_bagus_unit'] ?? null,
    //             'masuk_dari_qc_produksi' => $detail['masuk_dari_qc_produksi'] ?? null,
    //             'masuk_dari_qc_unit' => $detail['masuk_dari_qc_unit'] ?? null,
    //             'dikerjakan_sewing_produksi' => $detail['dikerjakan_sewing_produksi'] ?? null,
    //             'dikerjakan_sewing_unit' => $detail['dikerjakan_sewing_unit'] ?? null,
    //             'sisa_penumpukan_saldo_akhir' => $detail['sisa_penumpukan_saldo_akhir'] ?? null,
    //             'sisa_penumpukan_unit' => $detail['sisa_penumpukan_unit'] ?? null,
    //             'sisa_bagus' => $detail['sisa_bagus'] ?? null,
    //             'sisa_bagus_unit' => $detail['sisa_bagus_unit'] ?? null,
    //             'wudhu' => $detail['wudhu'] ?? null,
    //             'wudhu_unit' => $detail['wudhu_unit'] ?? null,
    //             'bs_sewing' => $detail['bs_sewing'] ?? null,
    //             'bs_sewing_unit' => $detail['bs_sewing_unit'] ?? null,
    //             'qc' => $detail['qc'] ?? null,
    //             'qc_unit' => $detail['qc_unit'] ?? null,
    //             'keterangan' => $detail['keterangan'] ?? null,
    //         ]);
    //     }

    //     return redirect()->route('sewing-monitoring.index')
    //         ->with('success', 'Data monitoring berhasil disimpan');
    // }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $monitoring = SewingMonitoring::with('details')->findOrFail($id);
        return view('admin.sewing-monitoring.show', compact('monitoring'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $monitoring = SewingMonitoring::findOrFail($id);
        return view('admin.sewing-monitoring.edit', compact('monitoring'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_monitoring' => 'required|date',
            'periode' => 'required|string',
            'details' => 'required|array|min:1',
            'details.*.no_urut' => 'required|integer',
        ]);

        $monitoring = SewingMonitoring::findOrFail($id);
        $monitoring->update([
            'tanggal_monitoring' => $request->tanggal_monitoring,
            'periode' => $request->periode
        ]);

        // Hapus detail lama dan buat yang baru
        $monitoring->details()->delete();

        foreach ($request->details as $detail) {
            SewingMonitoringDetail::create([
                'sewing_monitoring_id' => $monitoring->id,
                'no_urut' => $detail['no_urut'],
                'saldo_awal_bagus' => $detail['saldo_awal_bagus'] ?? null,
                'saldo_awal_bagus_unit' => $detail['saldo_awal_bagus_unit'] ?? null,
                'masuk_dari_qc_produksi' => $detail['masuk_dari_qc_produksi'] ?? null,
                'masuk_dari_qc_unit' => $detail['masuk_dari_qc_unit'] ?? null,
                'dikerjakan_sewing_produksi' => $detail['dikerjakan_sewing_produksi'] ?? null,
                'dikerjakan_sewing_unit' => $detail['dikerjakan_sewing_unit'] ?? null,
                'sisa_penumpukan_saldo_akhir' => $detail['sisa_penumpukan_saldo_akhir'] ?? null,
                'sisa_penumpukan_unit' => $detail['sisa_penumpukan_unit'] ?? null,
                'sisa_bagus' => $detail['sisa_bagus'] ?? null,
                'sisa_bagus_unit' => $detail['sisa_bagus_unit'] ?? null,
                'wudhu' => $detail['wudhu'] ?? null,
                'wudhu_unit' => $detail['wudhu_unit'] ?? null,
                'bs_sewing' => $detail['bs_sewing'] ?? null,
                'bs_sewing_unit' => $detail['bs_sewing_unit'] ?? null,
                'qc' => $detail['qc'] ?? null,
                'qc_unit' => $detail['qc_unit'] ?? null,
                'keterangan' => $detail['keterangan'] ?? null,
            ]);
        }

        return redirect()->route('sewing-monitoring.index')
            ->with('success', 'Data monitoring berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $monitoring = SewingMonitoring::findOrFail($id);
        $monitoring->delete();

        return redirect()->route('sewing-monitoring.index')
            ->with('success', 'Data monitoring berhasil dihapus');
    }

    // public function printReport($id)
    // {
    //     $monitoring = SewingMonitoring::with('details')->findOrFail($id);

    //     $pdf = Pdf::loadView('admin.sewing-monitoring.print', compact('monitoring'));
    //     $pdf->setPaper('A4', 'landscape');

    //     return $pdf->download('monitoring-sewing-' . $monitoring->tanggal_monitoring->format('Y-m-d') . '.pdf');
    // }

    // public function print(Request $request)
    // {
    //     $month = $request->get('month', now()->month);
    //     $year = $request->get('year', now()->year);

    //     $monthlyData = SewingMonitoring::getMonthlyData($month, $year);

    //     $monthName = [
    //         1 => 'JANUARI',
    //         2 => 'FEBRUARI',
    //         3 => 'MARET',
    //         4 => 'APRIL',
    //         5 => 'MEI',
    //         6 => 'JUNI',
    //         7 => 'JULI',
    //         8 => 'AGUSTUS',
    //         9 => 'SEPTEMBER',
    //         10 => 'OKTOBER',
    //         11 => 'NOVEMBER',
    //         12 => 'DESEMBER'
    //     ][$month];

    //     $title = "MONITORING Sewing BULAN : {$monthName} {$year}";

    //     $pdf = Pdf::loadView('admin.sewing-monitoring.print', compact('monthlyData', 'title', 'month', 'year'));

    //     return $pdf->download("monitoring-sewing-{$monthName}-{$year}.pdf");
    // }

    public function printReport(Request $request = null)
    {
        $month = $request ? $request->get('month', now()->month) : now()->month;
        $year = $request ? $request->get('year', now()->year) : now()->year;

        $monthlyData = SewingMonitoring::getMonthlyData($month, $year);

        $monthName = [
            1 => 'JANUARI',
            2 => 'FEBRUARI',
            3 => 'MARET',
            4 => 'APRIL',
            5 => 'MEI',
            6 => 'JUNI',
            7 => 'JULI',
            8 => 'AGUSTUS',
            9 => 'SEPTEMBER',
            10 => 'OKTOBER',
            11 => 'NOVEMBER',
            12 => 'DESEMBER'
        ][$month];

        $title = "MONITORING SEWING BULAN : {$monthName} {$year}";

        $pdf = Pdf::loadView('admin.sewing-monitoring.print', compact('monthlyData', 'title', 'month', 'year', 'monthName'));

        return $pdf->download("monitoring-sewing-{$monthName}-{$year}.pdf");
    }

    // Alternative method if you need to handle it differently
    public function print($month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        $monthlyData = SewingMonitoring::getMonthlyData($month, $year);

        $monthName = [
            1 => 'JANUARI',
            2 => 'FEBRUARI',
            3 => 'MARET',
            4 => 'APRIL',
            5 => 'MEI',
            6 => 'JUNI',
            7 => 'JULI',
            8 => 'AGUSTUS',
            9 => 'SEPTEMBER',
            10 => 'OKTOBER',
            11 => 'NOVEMBER',
            12 => 'DESEMBER'
        ][$month];

        $title = "MONITORING SEWING BULAN : {$monthName} {$year}";

        $pdf = Pdf::loadView('admin.sewing-monitoring.print', compact('monthlyData', 'title', 'month', 'year', 'monthName'));

        return $pdf->download("monitoring-sewing-{$monthName}-{$year}.pdf");
    }
}
