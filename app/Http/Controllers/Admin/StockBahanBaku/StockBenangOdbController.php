<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockBenang\MasterBenang;
use App\Models\StockBenang\masterBenangOdb;
use App\Models\StockBenang\StockBenangDetail;
use App\Models\StockBenang\StockBenangHeader;
use App\Models\StockBenang\StockBenangOdbDetail;
use App\Models\StockBenang\StockBenangOdbHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockBenangOdbController extends Controller
{
    public function index()
    {
        $headers = StockBenangOdbHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-benang-odb.index', compact('headers'));
    }

    public function show($id)
    {
        // Pastikan relasi ter-load dengan benar menggunakan eager loading
        $header = StockBenangOdbHeader::with(['details.masterBenangOdb'])->findOrFail($id);

        // Debug untuk memastikan data ter-load
        if ($header->details->isEmpty()) {
            return redirect()->back()->with('error', 'Data detail tidak ditemukan');
        }

        // Cek apakah ada detail yang masterBenangOdb-nya null
        $nullRelations = $header->details->filter(function ($detail) {
            return is_null($detail->masterBenangOdb);
        });

        if ($nullRelations->isNotEmpty()) {
            return redirect()->back()->with('error', 'Terdapat data master benang yang tidak ditemukan');
        }

        // Group by jenis benang untuk tampilan yang lebih baik
        $groupedDetails = $header->details->groupBy('masterBenangOdb.jenis_benang');

        return view('admin.stock-benang-odb.show', compact('header', 'groupedDetails'));
    }

    // public function show($id)
    // {
    //     $header = StockBenangOdbHeader::with(['details.masterBenangOdb'])->findOrFail($id);

    //     // Group by jenis benang for better display
    //     $groupedDetails = $header->details->groupBy('masterBenangOdb.jenis_benang');

    //     return view('admin.stock-benang-odb.show', compact('header', 'groupedDetails'));
    // }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockBenangOdbHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterBenangOdbs = masterBenangOdb::where('is_active', true)
            ->orderBy('id')
            ->get();

        // Suggest next date
        $suggestedDate = $latestHeader ?
            $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
            now()->format('Y-m-d');

        // Load initial stock data for all master benangs
        $initialStocks = [];
        if ($latestHeader) {
            // Get latest stock for each master benang
            $latestDetails = StockBenangOdbDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_benang_id', $masterBenangOdbs->pluck('id'))
                ->with(['header' => function ($query) {
                    $query->select('id', 'tanggal_laporan');
                }])
                ->get()
                ->groupBy('master_benang_id')
                ->map(function ($details) {
                    // Get the latest detail by tanggal_laporan
                    return $details->sortByDesc(function ($detail) {
                        return $detail->header->tanggal_laporan;
                    })->first();
                });

            foreach ($masterBenangOdbs as $benang) {
                $latestDetail = $latestDetails->get($benang->id);
                $initialStocks[$benang->id] = [
                    'stok_akhir_cones' => $latestDetail ? $latestDetail->stok_akhir_cones : 0,
                    'stok_akhir_kg' => $latestDetail ? $latestDetail->stok_akhir_kg : 0
                ];
            }
        } else {
            // No previous data, set all to 0
            foreach ($masterBenangOdbs as $benang) {
                $initialStocks[$benang->id] = [
                    'stok_akhir_cones' => 0,
                    'stok_akhir_kg' => 0
                ];
            }
        }

        return view('admin.stock-benang-odb.create', compact(
            'masterBenangOdbs',
            'latestHeader',
            'suggestedDate',
            'initialStocks'
        ));
    }

    // PERBAIKAN 5: Alternative query method - lebih optimal
    // public function create()
    // {
    //     $masterBenangOdbs = masterBenangOdb::where('is_active', true)
    //         ->orderBy('id')
    //         ->get();

    //     // Get latest final report date
    //     $latestHeader = StockBenangOdbHeader::where('status', 'final')
    //         ->orderBy('tanggal_laporan', 'desc')
    //         ->first();

    //     $suggestedDate = $latestHeader ?
    //         $latestHeader->tanggal_laporan->addDay()->format('Y-m-d') :
    //         now()->format('Y-m-d');

    //     $initialStocks = [];

    //     if ($latestHeader) {
    //         // Query untuk mendapatkan stock akhir dari laporan terakhir untuk setiap master benang
    //         $latestStocks = DB::table('r_stock_benang_odb_details as sbd')
    //             ->join('r_stock_benang_odb_headers as sbh', 'sbd.header_id', '=', 'sbh.id')
    //             ->select(
    //                 'sbd.master_benang_id',
    //                 'sbd.stok_akhir_cones',
    //                 'sbd.stok_akhir_kg',
    //                 'sbh.tanggal_laporan'
    //             )
    //             ->where('sbh.status', 'final')
    //             ->where('sbh.tanggal_laporan', '<', $suggestedDate)
    //             ->whereIn('sbd.master_benang_id', $masterBenangOdbs->pluck('id'))
    //             ->orderBy('sbh.tanggal_laporan', 'desc')
    //             ->get()
    //             ->groupBy('master_benang_id')
    //             ->map(function ($items) {
    //                 return $items->first(); // Ambil yang pertama (terbaru)
    //             });

    //         foreach ($masterBenangOdbs as $benang) {
    //             $stock = $latestStocks->get($benang->id);
    //             $initialStocks[$benang->id] = [
    //                 'stok_akhir_cones' => $stock ? (int)$stock->stok_akhir_cones : 0,
    //                 'stok_akhir_kg' => $stock ? (float)$stock->stok_akhir_kg : 0
    //             ];
    //         }
    //     } else {
    //         foreach ($masterBenangOdbs as $benang) {
    //             $initialStocks[$benang->id] = [
    //                 'stok_akhir_cones' => 0,
    //                 'stok_akhir_kg' => 0
    //             ];
    //         }
    //     }

    //     return view('admin.stock-benang-odb.create', compact(
    //         'masterBenangOdbs',
    //         'latestHeader',
    //         'suggestedDate',
    //         'initialStocks'
    //     ));
    // }

    public function updateMinStock(Request $request, $id)
    {
        $request->validate([
            'min_stock' => 'required|numeric|min:0'
        ]);

        try {
            $masterBenang = masterBenangOdb::findOrFail($id);
            $masterBenang->update([
                'min_stock' => $request->min_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Min stock berhasil diupdate',
                'min_stock' => number_format($masterBenang->min_stock, 2)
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
            // 'tanggal_laporan' => 'required|date|unique:r_stock_benang_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            // 'details.*.master_benang_id' => 'required|exists:master_benangs,id',
            'details.*.masuk_supplier_cones' => 'nullable|integer|min:0',
            'details.*.masuk_supplier_kg' => 'nullable|numeric|min:0',
            'details.*.pengeluaran_cones' => 'nullable|integer|min:0',
            'details.*.pengeluaran_kg' => 'nullable|numeric|min:0',
            // TAMBAHKAN ini:
            'details.*.retur_gudang_induk_cones' => 'nullable|integer|min:0',
            'details.*.retur_gudang_induk_kg' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // TAMBAHKAN ini untuk collect data retur:
            $returDataForMainWarehouse = [];

            // Create header
            $header = StockBenangOdbHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockBenangOdbHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $masterBenangOdb = masterBenangOdb::find($detailData['master_benang_id']);

                // Get stock awal from previous report
                $stockAwal = ['cones' => 0, 'kg' => 0];
                if ($previousHeader) {
                    $previousDetail = $previousHeader->details()
                        ->where('master_benang_id', $detailData['master_benang_id'])
                        ->first();
                    if ($previousDetail) {
                        $stockAwal = [
                            'cones' => $previousDetail->stok_akhir_cones,
                            'kg' => $previousDetail->stok_akhir_kg
                        ];
                    }
                }

                // TAMBAHKAN ini - Extract retur values
                $returCones = $detailData['retur_gudang_induk_cones'] ?? 0;
                $returKg = $detailData['retur_gudang_induk_kg'] ?? 0;

                // TAMBAHKAN ini - Calculate stock akhir dengan retur
                $masukCones = $detailData['masuk_supplier_cones'] ?? 0;
                $masukKg = $detailData['masuk_supplier_kg'] ?? 0;
                $keluarCones = $detailData['pengeluaran_cones'] ?? 0;
                $keluarKg = $detailData['pengeluaran_kg'] ?? 0;

                $stokAkhirCones = $stockAwal['cones'] + $masukCones - $keluarCones - $returCones;
                $stokAkhirKg = $stockAwal['kg'] + $masukKg - $keluarKg - $returKg;

                // UPDATE StockBenangOdbDetail::create() - tambah kolom retur dan stock akhir
                StockBenangOdbDetail::create([
                    'header_id' => $header->id,
                    'master_benang_id' => $detailData['master_benang_id'],
                    'stok_awal_cones' => $stockAwal['cones'],
                    'stok_awal_kg' => $stockAwal['kg'],
                    'masuk_supplier_cones' => $masukCones,
                    'masuk_supplier_kg' => $masukKg,
                    'pengeluaran_cones' => $keluarCones,
                    'pengeluaran_kg' => $keluarKg,
                    // TAMBAHKAN kolom retur:
                    'retur_gudang_induk_cones' => $returCones,
                    'retur_gudang_induk_kg' => $returKg,
                    // TAMBAHKAN kalkulasi stock akhir:
                    'stok_akhir_cones' => $stokAkhirCones,
                    'stok_akhir_kg' => $stokAkhirKg,
                ]);

                // TAMBAHKAN ini - Collect retur data for main warehouse
                if ($returCones > 0 || $returKg > 0) {
                    $returDataForMainWarehouse[] = [
                        'master_benang_odb_id' => $detailData['master_benang_id'],
                        'retur_cones' => $returCones,
                        'retur_kg' => $returKg,
                        'jenis_benang' => $masterBenangOdb->jenis_benang,
                        'warna' => $masterBenangOdb->warna,
                        'supplier' => $masterBenangOdb->supplier
                    ];
                }
            }

            // TAMBAHKAN ini - Process retur to main warehouse if any
            if (!empty($returDataForMainWarehouse)) {
                $this->processReturToMainWarehouse($request->tanggal_laporan, $returDataForMainWarehouse);
            }

            DB::commit();
            return redirect()->route('stock-benang-odb.show', $header->id)
                ->with('success', 'Laporan stock berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * TAMBAHKAN method ini di dalam controller
     */
    private function processReturToMainWarehouse($tanggalLaporan, $returData)
    {
        try {
            foreach ($returData as $retur) {
                if ($retur['retur_cones'] > 0 || $retur['retur_kg'] > 0) {
                    // Cari atau buat master benang di gudang induk
                    $masterBenang = MasterBenang::firstOrCreate([
                        'jenis_benang' => $retur['jenis_benang'],
                        'warna' => $retur['warna'],
                        'supplier' => $retur['supplier']
                    ], [
                        'min_stock' => 0,
                        'is_active' => true
                    ]);

                    // Cari laporan stock hari ini atau buat baru
                    $stockHeader = StockBenangHeader::firstOrCreate([
                        'tanggal_laporan' => $tanggalLaporan
                    ], [
                        'status' => 'final',
                        'created_by' => auth()->user()->name ?? 'System',
                        'keterangan' => 'Auto created from ODB retur'
                    ]);

                    // Get stock awal from previous day
                    $previousHeader = StockBenangHeader::where('status', 'final')
                        ->where('tanggal_laporan', '<', $tanggalLaporan)
                        ->orderBy('tanggal_laporan', 'desc')
                        ->first();

                    $stockAwal = ['cones' => 0, 'kg' => 0];
                    if ($previousHeader) {
                        $previousDetail = $previousHeader->details()
                            ->where('master_benang_id', $masterBenang->id)
                            ->first();
                        if ($previousDetail) {
                            $stockAwal = [
                                'cones' => $previousDetail->stok_akhir_cones,
                                'kg' => $previousDetail->stok_akhir_kg
                            ];
                        }
                    }

                    // Update atau buat stock detail
                    $stockDetail = StockBenangDetail::firstOrNew([
                        'header_id' => $stockHeader->id,
                        'master_benang_id' => $masterBenang->id
                    ]);

                    // Jika detail sudah ada, tambahkan ke masuk_supplier
                    if ($stockDetail->exists) {
                        $stockDetail->masuk_supplier_cones += $retur['retur_cones'];
                        $stockDetail->masuk_supplier_kg += $retur['retur_kg'];
                    } else {
                        // Jika detail baru, set nilai awal
                        $stockDetail->stok_awal_cones = $stockAwal['cones'];
                        $stockDetail->stok_awal_kg = $stockAwal['kg'];
                        $stockDetail->masuk_supplier_cones = $retur['retur_cones'];
                        $stockDetail->masuk_supplier_kg = $retur['retur_kg'];
                        $stockDetail->pengeluaran_cones = 0;
                        $stockDetail->pengeluaran_kg = 0;
                    }

                    // Hitung ulang stock akhir
                    $stockDetail->stok_akhir_cones = $stockDetail->stok_awal_cones
                        + $stockDetail->masuk_supplier_cones
                        - $stockDetail->pengeluaran_cones;

                    $stockDetail->stok_akhir_kg = $stockDetail->stok_awal_kg
                        + $stockDetail->masuk_supplier_kg
                        - $stockDetail->pengeluaran_kg;

                    $stockDetail->save();
                }
            }

            return true;
        } catch (\Exception $e) {
            // Log error atau throw exception
            Log::error('Error processing retur to main warehouse: ' . $e->getMessage());
            throw $e;
        }
    }

    public function edit($id)
    {
        $header = StockBenangOdbHeader::with(['details.masterBenangOdb'])->findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-benang-odb.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        $masterBenangOdbs = masterBenangOdb::where('is_active', true)
            ->orderBy('jenis_benang')
            ->orderBy('warna')
            ->get();

        return view('admin.stock-benang-odb.edit', compact('header', 'masterBenangOdbs'));
    }

    public function update(Request $request, $id)
    {
        $header = StockBenangOdbHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-benang-odb.show', $id)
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
                $detail = StockBenangOdbDetail::find($detailId);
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
            return redirect()->route('admin.stock-benang-odb.show', $header->id)
                ->with('success', 'Laporan stock berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function finalize($id)
    {
        $header = StockBenangOdbHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-benang-odb.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('admin.stock-benang-odb.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockBenangOdbHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-benang-odb.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('admin.stock-benang-odb.index')
            ->with('success', 'Laporan berhasil dihapus');
    }

    // API untuk mendapatkan data stock terakhir
    public function getLatestStock(Request $request)
    {
        $masterBenangId = $request->get('master_benang_id');
        $date = $request->get('date');

        $latestDetail = StockBenangOdbDetail::whereHas('header', function ($query) use ($date) {
            $query->where('tanggal_laporan', '<', $date)
                ->where('status', 'final');
        })
            ->where('master_benang_id', $masterBenangId)
            ->with('header')
            ->orderByDesc(DB::raw('(SELECT tanggal_laporan FROM r_stock_benang_headers WHERE id = header_id)'))
            ->first();

        if ($latestDetail) {
            return response()->json([
                'stok_akhir_cones' => $latestDetail->stok_akhir_cones,
                'stok_akhir_kg' => $latestDetail->stok_akhir_kg
            ]);
        }

        return response()->json([
            'stok_akhir_cones' => 0,
            'stok_akhir_kg' => 0
        ]);
    }
}
