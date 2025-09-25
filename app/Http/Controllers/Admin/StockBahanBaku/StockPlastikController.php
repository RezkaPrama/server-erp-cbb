<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockAksesoris\MasterPlastik;
use App\Models\StockAksesoris\StockPlastikDetail;
use App\Models\StockAksesoris\StockPlastikHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockPlastikController extends Controller
{
    public function index()
    {
        $headers = StockPlastikHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-plastik.index', compact('headers'));
    }

    public function show($id)
    {
        $header = StockPlastikHeader::with(['details.masterPlastik'])->findOrFail($id);

        // Group by jenis plastik for better display
        $groupedDetails = $header->details->groupBy('masterPlastik.jenis_plastik');

        return view('admin.stock-plastik.show', compact('header', 'groupedDetails'));
    }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockPlastikHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterPlastiks = MasterPlastik::where('is_active', true)
            ->orderBy('id')
            ->get();

        // Suggest next date
        $suggestedDate = $latestHeader ?
            $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
            now()->format('Y-m-d');

        // Load initial stock data for all master plastiks
        $initialStocks = [];
        if ($latestHeader) {
            // Get latest stock for each master plastik
            $latestDetails = StockPlastikDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_plastik_id', $masterPlastiks->pluck('id'))
                ->with(['header' => function ($query) {
                    $query->select('id', 'tanggal_laporan');
                }])
                ->get()
                ->groupBy('master_plastik_id')
                ->map(function ($details) {
                    // Get the latest detail by tanggal_laporan
                    return $details->sortByDesc(function ($detail) {
                        return $detail->header->tanggal_laporan;
                    })->first();
                });

            foreach ($masterPlastiks as $plastik) {
                $latestDetail = $latestDetails->get($plastik->id);
                $initialStocks[$plastik->id] = [
                    'stok_akhir_cones' => $latestDetail ? $latestDetail->stok_akhir_cones : 0,
                    'stok_akhir_kg' => $latestDetail ? $latestDetail->stok_akhir_kg : 0
                ];
            }
        } else {
            // No previous data, set all to 0
            foreach ($masterPlastiks as $plastik) {
                $initialStocks[$plastik->id] = [
                    'stok_akhir_cones' => 0,
                    'stok_akhir_kg' => 0
                ];
            }
        }

        return view('admin.stock-plastik.create', compact(
            'masterPlastiks',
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
            $masterPlastik = MasterPlastik::findOrFail($id);
            $masterPlastik->update([
                'min_stock' => $request->min_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Min stock berhasil diupdate',
                'min_stock' => number_format($masterPlastik->min_stock, 2)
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
            'tanggal_laporan' => 'required|date|unique:r_stock_plastik_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            'details.*.masuk_supplier_cones' => 'nullable|integer|min:0',
            'details.*.masuk_supplier_kg' => 'nullable|numeric|min:0',
            'details.*.pengeluaran_cones' => 'nullable|integer|min:0',
            'details.*.pengeluaran_kg' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create header
            $header = StockPlastikHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockPlastikHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $masterPlastik = MasterPlastik::find($detailData['master_plastik_id']);

                // Get stock awal from previous report
                $stockAwal = ['cones' => 0, 'kg' => 0];
                if ($previousHeader) {
                    $previousDetail = $previousHeader->details()
                        ->where('master_plastik_id', $detailData['master_plastik_id'])
                        ->first();
                    if ($previousDetail) {
                        $stockAwal = [
                            'cones' => $previousDetail->stok_akhir_cones,
                            'kg' => $previousDetail->stok_akhir_kg
                        ];
                    }
                }

                StockPlastikDetail::create([
                    'header_id' => $header->id,
                    'master_plastik_id' => $detailData['master_plastik_id'],
                    'stok_awal_cones' => $stockAwal['cones'],
                    'stok_awal_kg' => $stockAwal['kg'],
                    'masuk_supplier_cones' => $detailData['masuk_supplier_cones'] ?? 0,
                    'masuk_supplier_kg' => $detailData['masuk_supplier_kg'] ?? 0,
                    'pengeluaran_cones' => $detailData['pengeluaran_cones'] ?? 0,
                    'pengeluaran_kg' => $detailData['pengeluaran_kg'] ?? 0,
                ]);
            }

            DB::commit();
            return redirect()->route('stock-plastik.show', $header->id)
                ->with('success', 'Laporan stock berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $header = StockPlastikHeader::with(['details.masterPlastik'])->findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-plastik.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        $masterPlastiks = MasterPlastik::where('is_active', true)
            ->orderBy('jenis_plastik')
            ->orderBy('warna')
            ->get();

        return view('admin.stock-plastik.edit', compact('header', 'masterPlastiks'));
    }

    public function update(Request $request, $id)
    {
        $header = StockPlastikHeader::findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('admin.stock-plastik.show', $id)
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
                $detail = StockPlastikDetail::find($detailId);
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
            return redirect()->route('stock-plastik.show', $header->id)
                ->with('success', 'Laporan stock berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function finalize($id)
    {
        $header = StockPlastikHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-plastik.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('admin.stock-plastik.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockPlastikHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-plastik.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('admin.stock-plastik.index')
            ->with('success', 'Laporan berhasil dihapus');
    }
}
