<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockAksesoris\MasterHantag;
use App\Models\StockAksesoris\StockHangtagDetail;
use App\Models\StockAksesoris\StockHangtagHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockHantagController extends Controller
{
    public function index()
    {
        $headers = StockHangtagHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-hangtag.index', compact('headers'));
    }

    public function show($id)
    {
        $header = StockHangtagHeader::with(['details.MasterHantag'])->findOrFail($id);

        // Group by brand for better display
        $groupedDetails = $header->details->groupBy('MasterHantag.brand');

        // Calculate statistics
        $negativeItems = $header->details->filter(function ($detail) {
            return $detail->stok_akhir_gepok < 0;
        })->count();

        $lowStockItems = $header->details->filter(function ($detail) {
            return $detail->isBelowMinStock();
        })->count();

        return view('admin.stock-hangtag.show', compact('header', 'groupedDetails', 'negativeItems', 'lowStockItems'));
    }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockHangtagHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterHangtags = MasterHantag::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('jenis_hangtag')
            ->get();

        // Suggest next date
        $suggestedDate = $latestHeader ?
            $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
            now()->format('Y-m-d');

        // Load initial stock data for all master hangtags
        $initialStocks = [];
        $kumulatifData = [];

        if ($latestHeader) {
            // Get latest stock for each master hantag
            $latestDetails = StockHangtagDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_hangtag_id', $masterHangtags->pluck('id'))
                ->with(['header' => function ($query) {
                    $query->select('id', 'tanggal_laporan');
                }])
                ->get()
                ->groupBy('master_hangtag_id')
                ->map(function ($details) {
                    return $details->sortByDesc(function ($detail) {
                        return $detail->header->tanggal_laporan;
                    })->first();
                });

            foreach ($masterHangtags as $hantag) {
                $latestDetail = $latestDetails->get($hantag->id);
                $initialStocks[$hantag->id] = [
                    'stok_akhir_gepok' => $latestDetail ? $latestDetail->stok_akhir_gepok : 0
                ];

                // Tambah data kumulatif
                $kumulatifData[$hantag->id] = [
                    'kumulatif_masuk' => $latestDetail ? $latestDetail->kumulatif_masuk : 0,
                    'kumulatif_keluar' => $latestDetail ? $latestDetail->kumulatif_keluar : 0
                ];
            }
        } else {
            foreach ($masterHangtags as $hantag) {
                $initialStocks[$hantag->id] = ['stok_akhir_gepok' => 0];
                $kumulatifData[$hantag->id] = ['kumulatif_masuk' => 0, 'kumulatif_keluar' => 0];
            }
        }

        return view('admin.stock-hangtag.create', compact(
            'masterHangtags',
            'latestHeader',
            'suggestedDate',
            'initialStocks',
            'kumulatifData'
        ));
    }

    public function updateMinStock(Request $request, $id)
    {
        $request->validate([
            'min_stock' => 'required|numeric|min:0'
        ]);

        try {
            $masterHantag = MasterHantag::findOrFail($id);
            $masterHantag->update([
                'min_stock' => $request->min_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Min stock berhasil diupdate',
                'min_stock' => number_format($masterHantag->min_stock, 2)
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
            'tanggal_laporan' => 'required|date|unique:r_stock_hangtag_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            'details.*.masuk_gepok' => 'nullable|integer|min:0',
            'details.*.keluar_gepok' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create header
            $header = StockHangtagHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockHangtagHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $MasterHantag = MasterHantag::find($detailData['master_hangtag_id']);

                // Get stock awal from previous report
                $stockAwal = ['gepok' => 0];
                $kumulatifMasuk = 0;
                $kumulatifKeluar = 0;

                if ($previousHeader) {
                    $previousDetail = $previousHeader->details()
                        ->where('master_hangtag_id', $detailData['master_hangtag_id'])
                        ->first();
                    if ($previousDetail) {
                        $stockAwal = [
                            'gepok' => $previousDetail->stok_akhir_gepok
                        ];
                        // Ambil data kumulatif dari laporan sebelumnya
                        $kumulatifMasuk = $previousDetail->kumulatif_masuk ?? 0;
                        $kumulatifKeluar = $previousDetail->kumulatif_keluar ?? 0;
                    }
                }

                // Hitung kumulatif baru
                $masukGepok = $detailData['masuk_gepok'] ?? 0;
                $keluarGepok = $detailData['keluar_gepok'] ?? 0;
                $newKumulatifMasuk = $kumulatifMasuk + $masukGepok;
                $newKumulatifKeluar = $kumulatifKeluar + $keluarGepok;

                StockHangtagDetail::create([
                    'header_id' => $header->id,
                    'master_hangtag_id' => $detailData['master_hangtag_id'],
                    'stok_awal_gepok' => $stockAwal['gepok'],
                    'masuk_gepok' => $detailData['masuk_gepok'] ?? 0,
                    'keluar_gepok' => $detailData['keluar_gepok'] ?? 0,
                    'kumulatif_masuk' => $newKumulatifMasuk,    // Tambah ini
                    'kumulatif_keluar' => $newKumulatifKeluar,
                ]);
            }

            DB::commit();
            return redirect()->route('stock-hangtag.show', $header->id)
                ->with('success', 'Laporan stock hang tag berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $header = StockHangtagHeader::with(['details.MasterHantag'])->findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-hangtag.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        // Hitung kumulatif sebelumnya untuk setiap detail
        foreach ($header->details as $detail) {
            // Hitung kumulatif masuk sampai tanggal laporan ini (tidak termasuk laporan ini)
            $detail->kumulatif_masuk_sebelumnya = StockHangtagDetail::join('r_stock_hangtag_headers', 'r_stock_hangtag_details.header_id', '=', 'r_stock_hangtag_headers.id')
                ->where('r_stock_hangtag_details.master_hangtag_id', $detail->master_hangtag_id)
                ->where('r_stock_hangtag_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                ->where('r_stock_hangtag_headers.status', 'final')
                ->sum('r_stock_hangtag_details.masuk_gepok');

            // Hitung kumulatif keluar sampai tanggal laporan ini (tidak termasuk laporan ini)    
            $detail->kumulatif_keluar_sebelumnya = StockHangtagDetail::join('r_stock_hangtag_headers', 'r_stock_hangtag_details.header_id', '=', 'r_stock_hangtag_headers.id')
                ->where('r_stock_hangtag_details.master_hangtag_id', $detail->master_hangtag_id)
                ->where('r_stock_hangtag_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                ->where('r_stock_hangtag_headers.status', 'final')
                ->sum('r_stock_hangtag_details.keluar_gepok');
        }

        $masterHangtags = MasterHantag::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('jenis_hangtag')
            ->get();

        return view('admin.stock-hangtag.edit', compact('header', 'masterHangtags'));
    }

    public function update(Request $request, $id)
    {
        $header = StockHangtagHeader::findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-hangtag.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        $request->validate([
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            'details.*.masuk_gepok' => 'nullable|integer|min:0',
            'details.*.keluar_gepok' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $header->update(['keterangan' => $request->keterangan]);

            foreach ($request->details as $detailId => $detailData) {
                $detail = StockHangtagDetail::find($detailId);
                if ($detail && $detail->header_id == $header->id) {

                    // Hitung kumulatif masuk (dari laporan sebelumnya + laporan ini)
                    $kumulatif_masuk_sebelumnya = StockHangtagDetail::join('r_stock_hangtag_headers', 'r_stock_hangtag_details.header_id', '=', 'r_stock_hangtag_headers.id')
                        ->where('r_stock_hangtag_details.master_hangtag_id', $detail->master_hangtag_id)
                        ->where('r_stock_hangtag_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                        ->where('r_stock_hangtag_headers.status', 'final')
                        ->sum('r_stock_hangtag_details.masuk_gepok');

                    // Hitung kumulatif keluar (dari laporan sebelumnya + laporan ini)
                    $kumulatif_keluar_sebelumnya = StockHangtagDetail::join('r_stock_hangtag_headers', 'r_stock_hangtag_details.header_id', '=', 'r_stock_hangtag_headers.id')
                        ->where('r_stock_hangtag_details.master_hangtag_id', $detail->master_hangtag_id)
                        ->where('r_stock_hangtag_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                        ->where('r_stock_hangtag_headers.status', 'final')
                        ->sum('r_stock_hangtag_details.keluar_gepok');

                    $masuk_gepok = $detailData['masuk_gepok'] ?? 0;
                    $keluar_gepok = $detailData['keluar_gepok'] ?? 0;

                    $detail->update([
                        'masuk_gepok' => $detailData['masuk_gepok'] ?? 0,
                        'keluar_gepok' => $detailData['keluar_gepok'] ?? 0,
                        'kumulatif_masuk' => $kumulatif_masuk_sebelumnya + $masuk_gepok,
                        'kumulatif_keluar' => $kumulatif_keluar_sebelumnya + $keluar_gepok,
                    ]);
                }
            }

            // Update kumulatif untuk laporan-laporan setelah tanggal ini
            $this->updateKumulatifAfterDate($header->tanggal_laporan);

            DB::commit();
            return redirect()->route('stock-hangtag.show', $header->id)
                ->with('success', 'Laporan stock hang tag berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update kumulatif untuk laporan setelah tanggal tertentu
     */
    private function updateKumulatifAfterDate($tanggal_laporan)
    {
        // Ambil semua laporan setelah tanggal yang diupdate
        $headersAfter = StockHangtagHeader::where('tanggal_laporan', '>', $tanggal_laporan)
            ->where('status', 'final')
            ->orderBy('tanggal_laporan')
            ->get();

        foreach ($headersAfter as $headerAfter) {
            $details = StockHangtagDetail::where('header_id', $headerAfter->id)->get();

            foreach ($details as $detail) {
                // Recalculate kumulatif untuk detail ini
                $kumulatif_masuk_sebelumnya = StockHangtagDetail::join('r_stock_hangtag_headers', 'r_stock_hangtag_details.header_id', '=', 'r_stock_hangtag_headers.id')
                    ->where('r_stock_hangtag_details.master_hangtag_id', $detail->master_hangtag_id)
                    ->where('r_stock_hangtag_headers.tanggal_laporan', '<', $headerAfter->tanggal_laporan)
                    ->where('r_stock_hangtag_headers.status', 'final')
                    ->sum('r_stock_hangtag_details.masuk_gepok');

                $kumulatif_keluar_sebelumnya = StockHangtagDetail::join('r_stock_hangtag_headers', 'r_stock_hangtag_details.header_id', '=', 'r_stock_hangtag_headers.id')
                    ->where('r_stock_hangtag_details.master_hangtag_id', $detail->master_hangtag_id)
                    ->where('r_stock_hangtag_headers.tanggal_laporan', '<', $headerAfter->tanggal_laporan)
                    ->where('r_stock_hangtag_headers.status', 'final')
                    ->sum('r_stock_hangtag_details.keluar_gepok');

                $detail->update([
                    'kumulatif_masuk' => $kumulatif_masuk_sebelumnya + $detail->masuk_gepok,
                    'kumulatif_keluar' => $kumulatif_keluar_sebelumnya + $detail->keluar_gepok,
                ]);
            }
        }
    }

    public function finalize($id)
    {
        $header = StockHangtagHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-hangtag.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('stock-hangtag.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockHangtagHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-hangtag.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('stock-hangtag.index')
            ->with('success', 'Laporan berhasil dihapus');
    }

    // API untuk mendapatkan data stock terakhir
    public function getLatestStock(Request $request)
    {
        $masterHangtagId = $request->get('master_hangtag_id');
        $date = $request->get('date');

        $latestDetail = StockHangtagDetail::whereHas('header', function ($query) use ($date) {
            $query->where('tanggal_laporan', '<', $date)
                ->where('status', 'final');
        })
            ->where('master_hangtag_id', $masterHangtagId)
            ->with('header')
            ->orderByDesc(DB::raw('(SELECT tanggal_laporan FROM r_stock_hangtag_headers WHERE id = header_id)'))
            ->first();

        if ($latestDetail) {
            return response()->json([
                'stok_akhir_gepok' => $latestDetail->stok_akhir_gepok
            ]);
        }

        return response()->json([
            'stok_akhir_gepok' => 0
        ]);
    }

    // API untuk mendapatkan summary stock per brand
    public function getStockSummary(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $latestHeader = StockHangtagHeader::final()
            ->where('tanggal_laporan', '<=', $date)
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        if (!$latestHeader) {
            return response()->json(['message' => 'No stock data found'], 404);
        }

        $summary = $latestHeader->details()
            ->with('MasterHantag')
            ->get()
            ->groupBy('MasterHantag.brand')
            ->map(function ($details, $brand) {
                $totalGepok = $details->sum('stok_akhir_gepok');
                $totalJumlah = $details->sum('stok_akhir_jumlah');
                $itemCount = $details->count();

                return [
                    'brand' => $brand,
                    'total_gepok' => $totalGepok,
                    'total_jumlah' => $totalJumlah,
                    'item_count' => $itemCount,
                    'items' => $details->map(function ($detail) {
                        return [
                            'jenis_hangtag' => $detail->MasterHantag->jenis_hangtag,
                            'stok_gepok' => $detail->stok_akhir_gepok,
                            'stok_jumlah' => $detail->stok_akhir_jumlah,
                            'is_negative' => $detail->isStockNegative(),
                            'below_min_stock' => $detail->isBelowMinStock()
                        ];
                    })
                ];
            });

        return response()->json([
            'date' => $latestHeader->tanggal_laporan->format('Y-m-d'),
            'summary' => $summary
        ]);
    }
}
