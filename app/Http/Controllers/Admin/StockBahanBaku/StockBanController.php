<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockAksesoris\MasterBan;
use App\Models\StockAksesoris\StockBanDetail;
use App\Models\StockAksesoris\StockBanHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockBanController extends Controller
{
    public function index()
    {
        $headers = StockBanHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-ban.index', compact('headers'));
    }

    public function show($id)
    {
        $header = StockBanHeader::with(['details.MasterBan'])->findOrFail($id);

        // Group by brand for better display
        $groupedDetails = $header->details->groupBy('MasterBan.brand');

        // Calculate statistics
        $negativeItems = $header->details->filter(function ($detail) {
            return $detail->stok_akhir_gepok < 0;
        })->count();

        $lowStockItems = $header->details->filter(function ($detail) {
            return $detail->isBelowMinStock();
        })->count();

        return view('admin.stock-ban.show', compact('header', 'groupedDetails', 'negativeItems', 'lowStockItems'));
    }

    // public function create()
    // {
    //     // Get latest stock report to copy as initial stock
    //     $latestHeader = StockBanHeader::final()
    //         ->orderBy('tanggal_laporan', 'desc')
    //         ->first();

    //     // Suggest next date
    //     $suggestedDate = $latestHeader ?
    //         $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
    //         now()->format('Y-m-d');

    //     if ($latestHeader) {
    //         // Query dengan JOIN untuk mendapatkan urutan sesuai r_stock_ban_details
    //         $masterBansQuery = "
    //         SELECT 
    //             mb.*,
    //             rsbd.id as detail_id,
    //             rsbd.stok_akhir_gepok,
    //             CASE 
    //                 WHEN rsbd.id IS NOT NULL THEN rsbd.id 
    //                 ELSE 999999 + mb.id 
    //             END as sort_order
    //         FROM m_master_bans mb
    //         LEFT JOIN r_stock_ban_details rsbd ON mb.id = rsbd.master_ban_id 
    //             AND rsbd.stock_ban_header_id = :header_id
    //         WHERE mb.is_active = 1
    //         ORDER BY sort_order, mb.brand, mb.jenis_ban
    //     ";

    //         $results = DB::select($masterBansQuery, ['header_id' => $latestHeader->id]);

    //         // Convert to collection dan transform ke model
    //         $masterBans = collect($results)->map(function ($result) {
    //             $masterBan = new MasterBan();
    //             $masterBan->fill((array) $result);
    //             $masterBan->id = $result->id;
    //             return $masterBan;
    //         });

    //         // Prepare initial stocks
    //         $initialStocks = [];
    //         foreach ($results as $result) {
    //             $initialStocks[$result->id] = [
    //                 'stok_akhir_gepok' => $result->stok_akhir_gepok ?? 0
    //             ];
    //         }
    //     } else {
    //         // No previous data, use default ordering
    //         $masterBans = MasterBan::where('is_active', true)
    //             ->orderBy('brand')
    //             ->orderBy('jenis_ban')
    //             ->get();

    //         $initialStocks = [];
    //         foreach ($masterBans as $ban) {
    //             $initialStocks[$ban->id] = ['stok_akhir_gepok' => 0];
    //         }
    //     }

    //     return view('admin.stock-ban.create', compact(
    //         'masterBans',
    //         'latestHeader',
    //         'suggestedDate',
    //         'initialStocks'
    //     ));
    // }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockBanHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterBans = MasterBan::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('jenis_ban')
            ->get();

        // Suggest next date
        $suggestedDate = $latestHeader ?
            $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
            now()->format('Y-m-d');

        // Load initial stock data for all master hangtags
        $initialStocks = [];
        $kumulatifData = [];

        if ($latestHeader) {
            // Get latest stock for each master ban
            $latestDetails = StockBanDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_ban_id', $masterBans->pluck('id'))
                ->with(['header' => function ($query) {
                    $query->select('id', 'tanggal_laporan');
                }])
                ->get()
                ->groupBy('master_ban_id')
                ->map(function ($details) {
                    return $details->sortByDesc(function ($detail) {
                        return $detail->header->tanggal_laporan;
                    })->first();
                });

            foreach ($masterBans as $ban) {
                $latestDetail = $latestDetails->get($ban->id);
                $initialStocks[$ban->id] = [
                    'stok_akhir_gepok' => $latestDetail ? $latestDetail->stok_akhir_gepok : 0
                ];

                // Tambah data kumulatif
                $kumulatifData[$ban->id] = [
                    'kumulatif_masuk' => $latestDetail ? $latestDetail->kumulatif_masuk : 0,
                    'kumulatif_keluar' => $latestDetail ? $latestDetail->kumulatif_keluar : 0
                ];
            }
        } else {
            foreach ($masterBans as $ban) {
                $initialStocks[$ban->id] = ['stok_akhir_gepok' => 0];
                $kumulatifData[$ban->id] = ['kumulatif_masuk' => 0, 'kumulatif_keluar' => 0];
            }
        }

        return view('admin.stock-ban.create', compact(
            'masterBans',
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
            $masterBan = MasterBan::findOrFail($id);
            $masterBan->update([
                'min_stock' => $request->min_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Min stock berhasil diupdate',
                'min_stock' => number_format($masterBan->min_stock, 2)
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
            'tanggal_laporan' => 'required|date|unique:r_stock_ban_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            'details.*.masuk_gepok' => 'nullable|integer|min:0',
            'details.*.keluar_gepok' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create header
            $header = StockBanHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockBanHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $MasterBan = MasterBan::find($detailData['master_ban_id']);

                // Get stock awal from previous report
                $stockAwal = ['gepok' => 0];
                $kumulatifMasuk = 0;
                $kumulatifKeluar = 0;

                if ($previousHeader) {
                    $previousDetail = $previousHeader->details()
                        ->where('master_ban_id', $detailData['master_ban_id'])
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

                StockBanDetail::create([
                    'header_id' => $header->id,
                    'master_ban_id' => $detailData['master_ban_id'],
                    'stok_awal_gepok' => $stockAwal['gepok'],
                    'masuk_gepok' => $masukGepok,
                    'keluar_gepok' => $keluarGepok,
                    'kumulatif_masuk' => $newKumulatifMasuk,    // Tambah ini
                    'kumulatif_keluar' => $newKumulatifKeluar,  // Tambah ini
                ]);
            }

            DB::commit();
            return redirect()->route('stock-ban.show', $header->id)
                ->with('success', 'Laporan stock ban berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'tanggal_laporan' => 'required|date|unique:r_stock_ban_headers,tanggal_laporan',
    //         'keterangan' => 'nullable|string',
    //         'details' => 'required|array',
    //         'details.*.masuk_gepok' => 'nullable|integer|min:0',
    //         'details.*.keluar_gepok' => 'nullable|integer|min:0',
    //     ]);

    //     try {
    //         DB::beginTransaction();

    //         // Create header
    //         $header = StockBanHeader::create([
    //             'tanggal_laporan' => $request->tanggal_laporan,
    //             'status' => 'final',
    //             'created_by' => auth()->user()->name ?? 'System',
    //             'keterangan' => $request->keterangan
    //         ]);

    //         // Get stock awal from previous day
    //         $previousHeader = StockBanHeader::final()
    //             ->where('tanggal_laporan', '<', $request->tanggal_laporan)
    //             ->orderBy('tanggal_laporan', 'desc')
    //             ->first();

    //         foreach ($request->details as $detailData) {
    //             $MasterBan = MasterBan::find($detailData['master_ban_id']);

    //             // Get stock awal from previous report
    //             $stockAwal = ['gepok' => 0];
    //             if ($previousHeader) {
    //                 $previousDetail = $previousHeader->details()
    //                     ->where('master_ban_id', $detailData['master_ban_id'])
    //                     ->first();
    //                 if ($previousDetail) {
    //                     $stockAwal = [
    //                         'gepok' => $previousDetail->stok_akhir_gepok
    //                     ];
    //                 }
    //             }

    //             StockBanDetail::create([
    //                 'header_id' => $header->id,
    //                 'master_ban_id' => $detailData['master_ban_id'],
    //                 'stok_awal_gepok' => $stockAwal['gepok'],
    //                 'masuk_gepok' => $detailData['masuk_gepok'] ?? 0,
    //                 'keluar_gepok' => $detailData['keluar_gepok'] ?? 0,
    //             ]);
    //         }

    //         DB::commit();
    //         return redirect()->route('stock-ban.show', $header->id)
    //             ->with('success', 'Laporan stock ban berhasil dibuat');
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    //     }
    // }

    public function edit($id)
    {
        $header = StockBanHeader::with(['details.MasterBan'])->findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-ban.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        // Hitung kumulatif sebelumnya untuk setiap detail
        foreach ($header->details as $detail) {
            // Hitung kumulatif masuk sampai tanggal laporan ini (tidak termasuk laporan ini)
            $detail->kumulatif_masuk_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
                ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
                ->where('r_stock_ban_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                ->where('r_stock_ban_headers.status', 'final')
                ->sum('r_stock_ban_details.masuk_gepok');

            // Hitung kumulatif keluar sampai tanggal laporan ini (tidak termasuk laporan ini)    
            $detail->kumulatif_keluar_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
                ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
                ->where('r_stock_ban_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                ->where('r_stock_ban_headers.status', 'final')
                ->sum('r_stock_ban_details.keluar_gepok');
        }

        $masterBans = MasterBan::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('jenis_ban')
            ->get();

        return view('admin.stock-ban.edit', compact('header', 'masterBans'));
    }

    // public function edit($id)
    // {
    //     $header = StockBanHeader::with(['details.MasterBan'])->findOrFail($id);

    //     if ($header->status === 'draft') {
    //         return redirect()->route('stock-ban.show', $id)
    //             ->with('error', 'Laporan yang sudah final tidak dapat diedit');
    //     }

    //     // Ambil data kumulatif untuk setiap detail
    //     foreach ($header->details as $detail) {
    //         // Hitung kumulatif masuk sampai tanggal laporan ini (tidak termasuk laporan ini)
    //         $detail->kumulatif_masuk_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
    //             ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
    //             ->where('r_stock_ban_headers.tanggal_laporan', '<', $header->tanggal_laporan)
    //             ->where('r_stock_ban_headers.status', 'final')
    //             ->sum('r_stock_ban_details.masuk_gepok');

    //         // Hitung kumulatif keluar sampai tanggal laporan ini (tidak termasuk laporan ini)    
    //         $detail->kumulatif_keluar_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
    //             ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
    //             ->where('r_stock_ban_headers.tanggal_laporan', '<', $header->tanggal_laporan)
    //             ->where('r_stock_ban_headers.status', 'final')
    //             ->sum('r_stock_ban_details.keluar_gepok');

    //         // Hitung kumulatif total (termasuk laporan ini)
    //         $detail->total_kumulatif_masuk = $detail->kumulatif_masuk_sebelumnya + $detail->masuk_gepok;
    //         $detail->total_kumulatif_keluar = $detail->kumulatif_keluar_sebelumnya + $detail->keluar_gepok;
    //     }

    //     $masterBans = MasterBan::where('is_active', true)
    //         ->orderBy('brand')
    //         ->orderBy('jenis_ban')
    //         ->get();

    //     return view('admin.stock-ban.edit', compact('header', 'masterBans'));
    // }

    public function update(Request $request, $id)
    {
        $header = StockBanHeader::findOrFail($id);

        if ($header->status === 'draft') {
            return redirect()->route('stock-ban.show', $id)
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
                $detail = StockBanDetail::find($detailId);
                if ($detail && $detail->header_id == $header->id) {

                    // Hitung kumulatif masuk (dari laporan sebelumnya + laporan ini)
                    $kumulatif_masuk_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
                        ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
                        ->where('r_stock_ban_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                        ->where('r_stock_ban_headers.status', 'final')
                        ->sum('r_stock_ban_details.masuk_gepok');

                    // Hitung kumulatif keluar (dari laporan sebelumnya + laporan ini)
                    $kumulatif_keluar_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
                        ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
                        ->where('r_stock_ban_headers.tanggal_laporan', '<', $header->tanggal_laporan)
                        ->where('r_stock_ban_headers.status', 'final')
                        ->sum('r_stock_ban_details.keluar_gepok');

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

            return redirect()->route('stock-ban.show', $header->id)
                ->with('success', 'Laporan stock ban berhasil diupdate');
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
        $headersAfter = StockBanHeader::where('tanggal_laporan', '>', $tanggal_laporan)
            ->where('status', 'final')
            ->orderBy('tanggal_laporan')
            ->get();

        foreach ($headersAfter as $headerAfter) {
            $details = StockBanDetail::where('header_id', $headerAfter->id)->get();

            foreach ($details as $detail) {
                // Recalculate kumulatif untuk detail ini
                $kumulatif_masuk_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
                    ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
                    ->where('r_stock_ban_headers.tanggal_laporan', '<', $headerAfter->tanggal_laporan)
                    ->where('r_stock_ban_headers.status', 'final')
                    ->sum('r_stock_ban_details.masuk_gepok');

                $kumulatif_keluar_sebelumnya = StockBanDetail::join('r_stock_ban_headers', 'r_stock_ban_details.header_id', '=', 'r_stock_ban_headers.id')
                    ->where('r_stock_ban_details.master_ban_id', $detail->master_ban_id)
                    ->where('r_stock_ban_headers.tanggal_laporan', '<', $headerAfter->tanggal_laporan)
                    ->where('r_stock_ban_headers.status', 'final')
                    ->sum('r_stock_ban_details.keluar_gepok');

                $detail->update([
                    'kumulatif_masuk' => $kumulatif_masuk_sebelumnya + $detail->masuk_gepok,
                    'kumulatif_keluar' => $kumulatif_keluar_sebelumnya + $detail->keluar_gepok,
                ]);
            }
        }
    }

    public function finalize($id)
    {
        $header = StockBanHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-ban.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('stock-ban.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockBanHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-ban.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('stock-ban.index')
            ->with('success', 'Laporan berhasil dihapus');
    }

    // API untuk mendapatkan data stock terakhir
    public function getLatestStock(Request $request)
    {
        $masterBanId = $request->get('master_ban_id');
        $date = $request->get('date');

        $latestDetail = StockBanDetail::whereHas('header', function ($query) use ($date) {
            $query->where('tanggal_laporan', '<', $date)
                ->where('status', 'final');
        })
            ->where('master_ban_id', $masterBanId)
            ->with('header')
            ->orderByDesc(DB::raw('(SELECT tanggal_laporan FROM r_stock_ban_headers WHERE id = header_id)'))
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

        $latestHeader = StockBanHeader::final()
            ->where('tanggal_laporan', '<=', $date)
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        if (!$latestHeader) {
            return response()->json(['message' => 'No stock data found'], 404);
        }

        $summary = $latestHeader->details()
            ->with('MasterBan')
            ->get()
            ->groupBy('MasterBan.brand')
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
                            'jenis_ban' => $detail->MasterBan->jenis_ban,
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
