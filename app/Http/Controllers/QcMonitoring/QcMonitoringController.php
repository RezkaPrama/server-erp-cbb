<?php

namespace App\Http\Controllers\QcMonitoring;

use App\Http\Controllers\Controller;
use App\Models\QcMonitoringRekap;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\WorkOrders\Entities\WorkOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\Facades\DataTables;

class QcMonitoringController extends Controller
{
    // public function index(Request $request)
    // {
    //     $currentMonth = $request->get('month', now()->month);
    //     $currentYear = $request->get('year', now()->year);

    //     $monthlyData = QcMonitoringRekap::getMonthlyData($currentMonth, $currentYear);

    //     // Group by date for better display
    //     $groupedData = $monthlyData->groupBy(function($item) {
    //         return $item->tanggal_monitoring->format('Y-m-d');
    //     });

    //     $months = [
    //         1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    //         5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    //         9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    //     ];

    //     return view('admin.qc-monitoring.index', compact('groupedData', 'currentMonth', 'currentYear', 'months'));
    // }

    public function index(Request $request)
    {
        $currentMonth = $request->get('month', now()->month);
        $currentYear = $request->get('year', now()->year);

        if ($request->ajax()) {
            $monthlyData = QcMonitoringRekap::getMonthlyData($currentMonth, $currentYear);

            return DataTables::of($monthlyData)
                ->addIndexColumn()
                ->editColumn('tanggal_monitoring', function ($row) {
                    return Carbon::parse($row->tanggal_monitoring)->format('d/m/Y');
                })
                ->editColumn('knit_qty', function ($row) {
                    return number_format($row->knit_qty, 2);
                })
                ->editColumn('saldo_awal', function ($row) {
                    return number_format($row->saldo_awal, 2);
                })
                ->editColumn('masuk_qty', function ($row) {
                    return number_format($row->masuk_qty, 2);
                })
                ->editColumn('proses_qty', function ($row) {
                    return number_format($row->proses_qty, 2);
                })
                ->editColumn('sisa_qty', function ($row) {
                    return number_format($row->sisa_qty, 2);
                })
                ->editColumn('dz_qty', function ($row) {
                    return number_format($row->dz_qty, 2);
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('qc-monitoring.edit', $row->id);
                    $deleteUrl = route('qc-monitoring.destroy', $row->id);

                    return '
                    <div class="btn-group" role="group">
                        <a href="' . $editUrl . '" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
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

        return view('admin.qc-monitoring.index', compact('currentMonth', 'currentYear', 'months'));
    }

    public function create()
    {
        $workOrders = WorkOrder::where('status', '!=', 'completed')
            ->orderBy('work_order_code')
            ->get();

        // Ambil data monitoring QC terakhir untuk mendapatkan sisa_qty sebagai saldo awal
        $lastMonitoring = QcMonitoringRekap::orderBy('tanggal_monitoring', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();

        $saldoAwal = 0;
        if ($lastMonitoring) {
            // Hitung sisa_qty dari data terakhir
            $saldoAwal = ($lastMonitoring->saldo_awal + $lastMonitoring->masuk_qty) - $lastMonitoring->proses_qty;
        }

        return view('admin.qc-monitoring.create', compact('workOrders', 'saldoAwal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_monitoring' => 'required|date',
            // 'work_order_id' => 'required|exists:t_manufacture_work_orders,id',
            'knit_qty' => 'required|numeric|min:0',
            'saldo_awal' => 'required|numeric|min:0',
            'masuk_qty' => 'required|numeric|min:0',
            'proses_qty' => 'required|numeric|min:0',
            'dz_qty' => 'nullable|numeric|min:0',
            'bs_a_qty' => 'nullable|numeric|min:0',
            'bs_b_qty' => 'nullable|numeric|min:0',
            'bs_c_qty' => 'nullable|numeric|min:0',
            'majun_gram' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
            'pic_qc' => 'nullable|string|max:100',
            'shift' => 'nullable|integer|min:1|max:3'
        ]);

        // $workOrder = WorkOrder::find($validated['work_order_id']);

        // Create monitoring record
        $monitoring = new QcMonitoringRekap($validated);
        // $monitoring->work_order_code = $workOrder->work_order_code;
        $monitoring->bulan_tahun = strtoupper(Carbon::parse($validated['tanggal_monitoring'])->format('F Y'));
        $monitoring->calculateSisa();
        $monitoring->save();

        return redirect()->route('qc-monitoring.index')
            ->with('success', 'Data monitoring QC berhasil disimpan');
    }

    public function edit($id)
    {
        $monitoring = QcMonitoringRekap::findOrFail($id);
        $workOrders = WorkOrder::where('status', '!=', 'completed')
            ->orderBy('work_order_code')
            ->get();

        return view('admin.qc-monitoring.edit', compact('monitoring', 'workOrders'));
    }

    public function update(Request $request, $id)
    {
        $monitoring = QcMonitoringRekap::findOrFail($id);

        $validated = $request->validate([
            'tanggal_monitoring' => 'required|date',
            // 'work_order_id' => 'required|exists:t_manufacture_work_orders,id',
            'knit_qty' => 'required|numeric|min:0',
            'saldo_awal' => 'required|numeric|min:0',
            'masuk_qty' => 'required|numeric|min:0',
            'proses_qty' => 'required|numeric|min:0',
            'dz_qty' => 'nullable|numeric|min:0',
            'bs_a_qty' => 'nullable|numeric|min:0',
            'bs_b_qty' => 'nullable|numeric|min:0',
            'bs_c_qty' => 'nullable|numeric|min:0',
            'majun_gram' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
            'pic_qc' => 'nullable|string|max:100',
            'shift' => 'nullable|integer|min:1|max:3'
        ]);

        if ($monitoring->work_order_id != $validated['work_order_id']) {
            $workOrder = WorkOrder::find($validated['work_order_id']);
            $monitoring->work_order_code = $workOrder->work_order_code;
        }

        $monitoring->fill($validated);
        $monitoring->bulan_tahun = strtoupper(Carbon::parse($validated['tanggal_monitoring'])->format('F Y'));
        $monitoring->calculateSisa();
        $monitoring->save();

        return redirect()->route('qc-monitoring.index')
            ->with('success', 'Data monitoring QC berhasil diupdate');
    }

    public function destroy($id)
    {
        $monitoring = QcMonitoringRekap::findOrFail($id);
        $monitoring->delete();

        return redirect()->route('qc-monitoring.index')
            ->with('success', 'Data monitoring QC berhasil dihapus');
    }

    public function printReport(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $monthlyData = QcMonitoringRekap::getMonthlyData($month, $year);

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

        $title = "MONITORING QC BULAN : {$monthName} {$year}";

        $pdf = Pdf::loadView('admin.qc-monitoring.print', compact('monthlyData', 'title', 'month', 'year'));

        return $pdf->download("monitoring-qc-{$monthName}-{$year}.pdf");
    }

    public function getDailyData(Request $request)
    {
        $date = $request->get('date');
        $data = QcMonitoringRekap::getDailySummary($date);

        return response()->json($data);
    }
}
