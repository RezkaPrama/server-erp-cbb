<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockAksesoris\MasterJarum;
use App\Models\StockAksesoris\StockJarumDetail;
use App\Models\StockAksesoris\StockJarumHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockJarumController extends Controller
{
    public function index()
    {
        $headers = StockJarumHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-jarum.index', compact('headers'));
    }

    // public function show($id)
    // {
    //     $header = StockJarumHeader::with(['details.MasterJarum'])->findOrFail($id);

    //     // Group by brand for better display
    //     $groupedDetails = $header->details->groupBy('MasterJarum.brand');

    //     // Calculate statistics
    //     $negativeItems = $header->details->filter(function ($detail) {
    //         return $detail->stok_akhir_gepok < 0;
    //     })->count();

    //     $lowStockItems = $header->details->filter(function ($detail) {
    //         return $detail->isBelowMinStock();
    //     })->count();

    //     return view('admin.stock-jarum.show', compact('header', 'groupedDetails', 'negativeItems', 'lowStockItems'));
    // }

    public function show($id)
    {
        $header = StockJarumHeader::with(['details.MasterJarum'])->findOrFail($id);

        // HAPUS BAGIAN INI - tidak perlu grouping lagi
        // $groupedDetails = $header->details->groupBy('MasterJarum.brand');

        // TAMBAHKAN - langsung ambil details tanpa grouping
        $details = $header->details;

        // Calculate statistics - tetap sama
        $negativeItems = $header->details->filter(function ($detail) {
            return $detail->stok_akhir_gepok < 0;
        })->count();

        $lowStockItems = $header->details->filter(function ($detail) {
            return $detail->isBelowMinStock();
        })->count();

        // UPDATE - ganti 'groupedDetails' dengan 'details'
        return view('admin.stock-jarum.show', compact('header', 'details', 'negativeItems', 'lowStockItems'));
    }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockJarumHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterJarums = MasterJarum::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('jenis')
            ->get();

        // Suggest next date
        $suggestedDate = $latestHeader ?
            $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
            now()->format('Y-m-d');

        // Load initial stock data for all master hangtags
        $initialStocks = [];
        $kumulatifData = [];

        if ($latestHeader) {
            // Get latest stock for each master jarum
            $latestDetails = StockJarumDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_jarum_id', $masterJarums->pluck('id'))
                ->with(['header' => function ($query) {
                    $query->select('id', 'tanggal_laporan');
                }])
                ->get()
                ->groupBy('master_jarum_id')
                ->map(function ($details) {
                    return $details->sortByDesc(function ($detail) {
                        return $detail->header->tanggal_laporan;
                    })->first();
                });

            foreach ($masterJarums as $jarum) {
                $latestDetail = $latestDetails->get($jarum->id);
                $initialStocks[$jarum->id] = [
                    'stok_akhir_gepok' => $latestDetail ? $latestDetail->stok_akhir_gepok : 0
                ];

                // Tambah data kumulatif
                $kumulatifData[$jarum->id] = [
                    'kumulatif_masuk' => $latestDetail ? $latestDetail->kumulatif_masuk : 0,
                    'kumulatif_keluar' => $latestDetail ? $latestDetail->kumulatif_keluar : 0
                ];
            }
        } else {
            foreach ($masterJarums as $jarum) {
                $initialStocks[$jarum->id] = ['stok_akhir_gepok' => 0];
                $kumulatifData[$jarum->id] = ['kumulatif_masuk' => 0, 'kumulatif_keluar' => 0];
            }
        }

        return view('admin.stock-jarum.create', compact(
            'masterJarums',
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
            $masterJarum = MasterJarum::findOrFail($id);
            $masterJarum->update([
                'min_stock' => $request->min_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Min stock berhasil diupdate',
                'min_stock' => number_format($masterJarum->min_stock, 2)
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
            'tanggal_laporan' => 'required|date|unique:r_stock_jarum_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            'details.*.masuk_gepok' => 'nullable|integer|min:0',
            'details.*.keluar_gepok' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create header
            $header = StockJarumHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockJarumHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $MasterJarum = MasterJarum::find($detailData['master_jarum_id']);

                // Get stock awal from previous report
                $stockAwal = ['gepok' => 0];
                $kumulatifMasuk = 0;
                $kumulatifKeluar = 0;

                if ($previousHeader) {
                    $previousDetail = $previousHeader->details()
                        ->where('master_jarum_id', $detailData['master_jarum_id'])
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

                StockJarumDetail::create([
                    'header_id' => $header->id,
                    'master_jarum_id' => $detailData['master_jarum_id'],
                    'stok_awal_gepok' => $stockAwal['gepok'],
                    'masuk_gepok' => $masukGepok,
                    'keluar_gepok' => $keluarGepok,
                    'kumulatif_masuk' => $newKumulatifMasuk,    // Tambah ini
                    'kumulatif_keluar' => $newKumulatifKeluar,  // Tambah ini
                ]);
            }

            DB::commit();
            return redirect()->route('stock-jarum.show', $header->id)
                ->with('success', 'Laporan stock jarum berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $header = StockJarumHeader::with(['details.MasterJarum'])->findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-jarum.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        // Hitung kumulatif sebelumnya untuk setiap detail
        foreach ($header->details as $detail) {
            // Hitung kumulatif masuk sampai tanggal laporan ini (tidak termasuk laporan ini)
            $detail->kumulatif_masuk_sebelumnya = StockJarumDetail::join('r_stock_jarum_headers', 'r_stock_jarum_details.header_id', '=', 'r_stock_jarum_headers.id')
                ->where('r_stock_jarum_details.master_jarum_id', $detail->master_jarum_id)
                ->where('r_stock_jarum_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                ->where('r_stock_jarum_headers.status', 'final')
                ->sum('r_stock_jarum_details.masuk_gepok');

            // Hitung kumulatif keluar sampai tanggal laporan ini (tidak termasuk laporan ini)    
            $detail->kumulatif_keluar_sebelumnya = StockJarumDetail::join('r_stock_jarum_headers', 'r_stock_jarum_details.header_id', '=', 'r_stock_jarum_headers.id')
                ->where('r_stock_jarum_details.master_jarum_id', $detail->master_jarum_id)
                ->where('r_stock_jarum_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                ->where('r_stock_jarum_headers.status', 'final')
                ->sum('r_stock_jarum_details.keluar_gepok');
        }

        $masterJarums = MasterJarum::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('jenis')
            ->get();

        return view('admin.stock-jarum.edit', compact('header', 'masterJarums'));
    }

    public function update(Request $request, $id)
    {
        $header = StockJarumHeader::findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-jarum.show', $id)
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

            // Update header
            $header->update(['keterangan' => $request->keterangan]);

            // Update details dengan recalculate kumulatif
            foreach ($request->details as $detailId => $detailData) {
                $detail = StockJarumDetail::find($detailId);
                if ($detail && $detail->header_id == $header->id) {

                    // Hitung kumulatif masuk (dari laporan sebelumnya + laporan ini)
                    $kumulatif_masuk_sebelumnya = StockJarumDetail::join('r_stock_jarum_headers', 'r_stock_jarum_details.header_id', '=', 'r_stock_jarum_headers.id')
                        ->where('r_stock_jarum_details.master_jarum_id', $detail->master_jarum_id)
                        ->where('r_stock_jarum_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                        ->where('r_stock_jarum_headers.status', 'final')
                        ->sum('r_stock_jarum_details.masuk_gepok');

                    // Hitung kumulatif keluar (dari laporan sebelumnya + laporan ini)
                    $kumulatif_keluar_sebelumnya = StockJarumDetail::join('r_stock_jarum_headers', 'r_stock_jarum_details.header_id', '=', 'r_stock_jarum_headers.id')
                        ->where('r_stock_jarum_details.master_jarum_id', $detail->master_jarum_id)
                        ->where('r_stock_jarum_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                        ->where('r_stock_jarum_headers.status', 'final')
                        ->sum('r_stock_jarum_details.keluar_gepok');

                    $masuk_gepok = $detailData['masuk_gepok'] ?? 0;
                    $keluar_gepok = $detailData['keluar_gepok'] ?? 0;

                    // Update detail dengan nilai kumulatif baru
                    $detail->update([
                        'masuk_gepok' => $masuk_gepok,
                        'keluar_gepok' => $keluar_gepok,
                        'kumulatif_masuk' => $kumulatif_masuk_sebelumnya + $masuk_gepok,
                        'kumulatif_keluar' => $kumulatif_keluar_sebelumnya + $keluar_gepok,
                    ]);
                }
            }

            // Update kumulatif untuk laporan-laporan setelah tanggal ini
            $this->updateKumulatifAfterDate($header->tanggal_laporan);

            DB::commit();

            return redirect()->route('stock-jarum.show', $header->id)
                ->with('success', 'Laporan stock jarum berhasil diupdate');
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
        $headersAfter = StockJarumHeader::where('tanggal_laporan', '>', $tanggal_laporan)
            ->where('status', 'final')
            ->orderBy('tanggal_laporan')
            ->get();

        foreach ($headersAfter as $headerAfter) {
            $details = StockJarumDetail::where('header_id', $headerAfter->id)->get();

            foreach ($details as $detail) {
                // Recalculate kumulatif untuk detail ini
                $kumulatif_masuk_sebelumnya = StockJarumDetail::join('r_stock_jarum_headers', 'r_stock_jarum_details.header_id', '=', 'r_stock_jarum_headers.id')
                    ->where('r_stock_jarum_details.master_jarum_id', $detail->master_jarum_id)
                    ->where('r_stock_jarum_headers.tanggal_laporan', '<', $headerAfter->tanggal_laporan)
                    ->where('r_stock_jarum_headers.status', 'final')
                    ->sum('r_stock_jarum_details.masuk_gepok');

                $kumulatif_keluar_sebelumnya = StockJarumDetail::join('r_stock_jarum_headers', 'r_stock_jarum_details.header_id', '=', 'r_stock_jarum_headers.id')
                    ->where('r_stock_jarum_details.master_jarum_id', $detail->master_jarum_id)
                    ->where('r_stock_jarum_headers.tanggal_laporan', '<', $headerAfter->tanggal_laporan)
                    ->where('r_stock_jarum_headers.status', 'final')
                    ->sum('r_stock_jarum_details.keluar_gepok');

                $detail->update([
                    'kumulatif_masuk' => $kumulatif_masuk_sebelumnya + $detail->masuk_gepok,
                    'kumulatif_keluar' => $kumulatif_keluar_sebelumnya + $detail->keluar_gepok,
                ]);
            }
        }
    }

    public function finalize($id)
    {
        $header = StockJarumHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-jarum.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('stock-jarum.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockJarumHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-jarum.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('stock-jarum.index')
            ->with('success', 'Laporan berhasil dihapus');
    }

    // API untuk mendapatkan data stock terakhir
    public function getLatestStock(Request $request)
    {
        $masterJarumId = $request->get('master_jarum_id');
        $date = $request->get('date');

        $latestDetail = StockJarumDetail::whereHas('header', function ($query) use ($date) {
            $query->where('tanggal_laporan', '<', $date)
                ->where('status', 'final');
        })
            ->where('master_jarum_id', $masterJarumId)
            ->with('header')
            ->orderByDesc(DB::raw('(SELECT tanggal_laporan FROM r_stock_jarum_headers WHERE id = header_id)'))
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

        $latestHeader = StockJarumHeader::final()
            ->where('tanggal_laporan', '<=', $date)
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        if (!$latestHeader) {
            return response()->json(['message' => 'No stock data found'], 404);
        }

        $summary = $latestHeader->details()
            ->with('MasterJarum')
            ->get()
            ->groupBy('MasterJarum.brand')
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
                            'jenis' => $detail->MasterJarum->jenis,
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
