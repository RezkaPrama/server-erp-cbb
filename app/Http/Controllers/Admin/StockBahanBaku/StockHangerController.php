<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockAksesoris\MasterHanger;
use App\Models\StockAksesoris\StockHangerDetail;
use App\Models\StockAksesoris\StockHangerHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockHangerController extends Controller
{
    public function index()
    {
        $headers = StockHangerHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-hanger.index', compact('headers'));
    }

    public function show($id)
    {
        $header = StockHangerHeader::with(['details.masterHanger'])->findOrFail($id);

        // Group by jenis hanger for better display
        $groupedDetails = $header->details->groupBy('masterHanger.jenis_hanger');

        return view('admin.stock-hanger.show', compact('header', 'groupedDetails'));
    }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockHangerHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterHangers = MasterHanger::where('is_active', true)
            ->orderBy('id')
            ->get();

        // Suggest next date
        $suggestedDate = $latestHeader ?
            $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
            now()->format('Y-m-d');

        // Load initial stock data for all master hangers
        $initialStocks = [];
        if ($latestHeader) {
            // Get latest stock for each master hanger
            $latestDetails = StockHangerDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_hanger_id', $masterHangers->pluck('id'))
                ->with(['header' => function ($query) {
                    $query->select('id', 'tanggal_laporan');
                }])
                ->get()
                ->groupBy('master_hanger_id')
                ->map(function ($details) {
                    // Get the latest detail by tanggal_laporan
                    return $details->sortByDesc(function ($detail) {
                        return $detail->header->tanggal_laporan;
                    })->first();
                });

            foreach ($masterHangers as $hanger) {
                $latestDetail = $latestDetails->get($hanger->id);
                $initialStocks[$hanger->id] = [
                    'stok_akhir_cones' => $latestDetail ? $latestDetail->stok_akhir_cones : 0,
                    'stok_akhir_kg' => $latestDetail ? $latestDetail->stok_akhir_kg : 0
                ];
            }
        } else {
            // No previous data, set all to 0
            foreach ($masterHangers as $hanger) {
                $initialStocks[$hanger->id] = [
                    'stok_akhir_cones' => 0,
                    'stok_akhir_kg' => 0
                ];
            }
        }

        return view('admin.stock-hanger.create', compact(
            'masterHangers',
            'latestHeader',
            'suggestedDate',
            'initialStocks'
        ));
    }

    public function updateMinStock(Request $request, $id)
    {
        $request->validate([
            'min_stock' => 'required|numeric|min:0'
        ]);

        try {
            $masterHanger = MasterHanger::findOrFail($id);
            $masterHanger->update([
                'min_stock' => $request->min_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Min stock berhasil diupdate',
                'min_stock' => number_format($masterHanger->min_stock, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update min stock: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_laporan' => 'required|date|unique:r_stock_hanger_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            // 'details.*.master_hanger_id' => 'required|exists:master_hangers,id',
            'details.*.masuk_supplier_cones' => 'nullable|integer|min:0',
            'details.*.masuk_supplier_kg' => 'nullable|numeric|min:0',
            'details.*.pengeluaran_cones' => 'nullable|integer|min:0',
            'details.*.pengeluaran_kg' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create header
            $header = StockHangerHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockHangerHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $masterHanger = MasterHanger::find($detailData['master_hanger_id']);

                // Get stock awal from previous report
                $stockAwal = ['cones' => 0, 'kg' => 0];
                if ($previousHeader) {
                    $previousDetail = $previousHeader->details()
                        ->where('master_hanger_id', $detailData['master_hanger_id'])
                        ->first();
                    if ($previousDetail) {
                        $stockAwal = [
                            'cones' => $previousDetail->stok_akhir_cones,
                            'kg' => $previousDetail->stok_akhir_kg
                        ];
                    }
                }

                StockHangerDetail::create([
                    'header_id' => $header->id,
                    'master_hanger_id' => $detailData['master_hanger_id'],
                    'stok_awal_cones' => $stockAwal['cones'],
                    'stok_awal_kg' => $stockAwal['kg'],
                    'masuk_supplier_cones' => $detailData['masuk_supplier_cones'] ?? 0,
                    'masuk_supplier_kg' => $detailData['masuk_supplier_kg'] ?? 0,
                    'pengeluaran_cones' => $detailData['pengeluaran_cones'] ?? 0,
                    'pengeluaran_kg' => $detailData['pengeluaran_kg'] ?? 0,
                ]);
            }

            DB::commit();
            return redirect()->route('stock-hanger.show', $header->id)
                ->with('success', 'Laporan stock berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $header = StockHangerHeader::with(['details.masterHanger'])->findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-hanger.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        $masterHangers = MasterHanger::where('is_active', true)
            ->orderBy('jenis_hanger')
            ->orderBy('warna')
            ->get();

        return view('admin.stock-hanger.edit', compact('header', 'masterHangers'));
    }

    public function update(Request $request, $id)
    {
        $header = StockHangerHeader::findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('admin.stock-hanger.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        $request->validate([
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            'details.*.masuk_supplier_cones' => 'nullable|integer|min:0',
            'details.*.masuk_supplier_kg' => 'nullable|numeric|min:0',
            'details.*.pengeluaran_cones' => 'nullable|integer|min:0',
            'details.*.pengeluaran_kg' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $header->update(['keterangan' => $request->keterangan]);

            foreach ($request->details as $detailId => $detailData) {
                $detail = StockHangerDetail::find($detailId);
                if ($detail && $detail->header_id == $header->id) {
                    $detail->update([
                        'masuk_supplier_cones' => $detailData['masuk_supplier_cones'] ?? 0,
                        'masuk_supplier_kg' => $detailData['masuk_supplier_kg'] ?? 0,
                        'pengeluaran_cones' => $detailData['pengeluaran_cones'] ?? 0,
                        'pengeluaran_kg' => $detailData['pengeluaran_kg'] ?? 0,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('stock-hanger.show', $header->id)
                ->with('success', 'Laporan stock berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function finalize($id)
    {
        $header = StockHangerHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-hanger.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('admin.stock-hanger.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockHangerHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-hanger.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('admin.stock-hanger.index')
            ->with('success', 'Laporan berhasil dihapus');
    }
}
