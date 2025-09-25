<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockBenang\MasterBenang;
use App\Models\StockBenang\StockBenangDetail;
use App\Models\StockBenang\StockBenangHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockBenangController extends Controller
{
    public function index()
    {
        $headers = StockBenangHeader::orderBy('tanggal_laporan', 'desc')
            ->paginate(10);

        return view('admin.stock-benang.index', compact('headers'));
    }

    // public function addFromOdbRetur(Request $request)
    // {
    //     try {
    //         $validatedData = $request->validate([
    //             'tanggal_laporan' => 'required|date',
    //             'retur_data' => 'required|array',
    //             'retur_data.*.master_benang_odb_id' => 'required|exists:m_benang_odb,id',
    //             'retur_data.*.retur_cones' => 'required|integer|min:0',
    //             'retur_data.*.retur_kg' => 'required|numeric|min:0',
    //             'retur_data.*.jenis_benang' => 'required|string',
    //             'retur_data.*.warna' => 'required|string',
    //             'retur_data.*.supplier' => 'required|string',
    //         ]);

    //         DB::beginTransaction();

    //         // Cari atau buat header dengan tanggal laporan yang diberikan
    //         $header = StockBenangHeader::firstOrCreate([
    //             'tanggal_laporan' => $validatedData['tanggal_laporan']
    //         ], [
    //             'status' => 'draft', // Mulai dengan draft
    //             'created_by' => auth()->user()->name ?? 'System',
    //             'keterangan' => 'Laporan dari retur ODB'
    //         ]);

    //         // Jika menggunakan header yang sudah final, kembalikan ke draft dulu
    //         $wasAlreadyFinal = $header->status === 'final';
    //         if ($wasAlreadyFinal) {
    //             $header->status = 'draft';
    //             $header->save();
    //         }

    //         foreach ($validatedData['retur_data'] as $retur) {
    //             if ($retur['retur_cones'] > 0 || $retur['retur_kg'] > 0) {
    //                 // Cari atau buat master benang di gudang induk
    //                 $masterBenang = MasterBenang::firstOrCreate([
    //                     'jenis_benang' => $retur['jenis_benang'],
    //                     'warna' => $retur['warna'],
    //                     'supplier' => $retur['supplier']
    //                 ], [
    //                     'min_stock' => 0,
    //                     'is_active' => true
    //                 ]);

    //                 // Cari stock detail berdasarkan header_id dan master_benang_id
    //                 $stockDetail = StockBenangDetail::where('header_id', $header->id)
    //                     ->where('master_benang_id', $masterBenang->id)
    //                     ->first();

    //                 if ($stockDetail) {
    //                     // Jika detail ditemukan, lakukan penambahan langsung ke stok akhir
    //                     $stockDetail->stok_akhir_cones += $retur['retur_cones'];
    //                     $stockDetail->stok_akhir_kg += $retur['retur_kg'];

    //                     // Update juga masuk_supplier untuk tracking
    //                     $stockDetail->masuk_supplier_cones += $retur['retur_cones'];
    //                     $stockDetail->masuk_supplier_kg += $retur['retur_kg'];

    //                     $stockDetail->save();
    //                 } else {
    //                     // Jika detail tidak ditemukan, buat detail baru dengan nilai retur
    //                     StockBenangDetail::create([
    //                         'header_id' => $header->id,
    //                         'master_benang_id' => $masterBenang->id,
    //                         'stok_awal_cones' => 0,
    //                         'stok_awal_kg' => 0,
    //                         'masuk_supplier_cones' => $retur['retur_cones'],
    //                         'masuk_supplier_kg' => $retur['retur_kg'],
    //                         'pengeluaran_cones' => 0,
    //                         'pengeluaran_kg' => 0,
    //                         'stok_akhir_cones' => $retur['retur_cones'],
    //                         'stok_akhir_kg' => $retur['retur_kg']
    //                     ]);
    //                 }
    //             }
    //         }

    //         // PENTING: Update status menjadi final dan set finalized_at
    //         $header->status = 'final';
    //         $header->finalized_at = now();
    //         $header->updated_at = now();
    //         $header->save();

    //         // Verify that the status was actually updated
    //         $header->refresh();
    //         if ($header->status !== 'final') {
    //             throw new \Exception('Gagal mengubah status menjadi final');
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Retur berhasil ditambahkan ke stock gudang induk',
    //             'data' => [
    //                 'header_id' => $header->id,
    //                 'status' => $header->status,
    //                 'tanggal_laporan' => $header->tanggal_laporan,
    //                 'finalized_at' => $header->finalized_at
    //             ]
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function addFromOdbRetur(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'tanggal_laporan' => 'required|date',
                'retur_data' => 'required|array',
                'retur_data.*.master_benang_odb_id' => 'required|exists:m_benang_odb,id',
                'retur_data.*.retur_cones' => 'required|integer|min:0',
                'retur_data.*.retur_kg' => 'required|numeric|min:0',
                'retur_data.*.jenis_benang' => 'required|string',
                'retur_data.*.warna' => 'required|string',
                'retur_data.*.supplier' => 'required|string',
            ]);

            DB::beginTransaction();

            foreach ($validatedData['retur_data'] as $retur) {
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
                        'tanggal_laporan' => $validatedData['tanggal_laporan']
                    ], [
                        'status' => 'final',
                        'created_by' => auth()->user()->name ?? 'system',
                        'keterangan' => 'Auto created from ODB retur'
                    ]);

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
                        $stockDetail->stok_awal_cones = 0; // Bisa disesuaikan dengan logika bisnis
                        $stockDetail->stok_awal_kg = 0;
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

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Retur berhasil ditambahkan ke gudang induk'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $header = StockBenangHeader::with(['details.masterBenang'])->findOrFail($id);

        // Group by jenis benang for better display
        $groupedDetails = $header->details->groupBy('masterBenang.jenis_benang');

        return view('admin.stock-benang.show', compact('header', 'groupedDetails'));
    }

    public function create()
    {
        // Get latest stock report to copy as initial stock
        $latestHeader = StockBenangHeader::final()
            ->orderBy('tanggal_laporan', 'desc')
            ->first();

        $masterBenangs = MasterBenang::where('is_active', true)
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
            $latestDetails = StockBenangDetail::whereHas('header', function ($query) use ($suggestedDate) {
                $query->where('tanggal_laporan', '<', $suggestedDate)
                    ->where('status', 'final');
            })
                ->whereIn('master_benang_id', $masterBenangs->pluck('id'))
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

            foreach ($masterBenangs as $benang) {
                $latestDetail = $latestDetails->get($benang->id);
                $initialStocks[$benang->id] = [
                    'stok_akhir_cones' => $latestDetail ? $latestDetail->stok_akhir_cones : 0,
                    'stok_akhir_kg' => $latestDetail ? $latestDetail->stok_akhir_kg : 0
                ];
            }
        } else {
            // No previous data, set all to 0
            foreach ($masterBenangs as $benang) {
                $initialStocks[$benang->id] = [
                    'stok_akhir_cones' => 0,
                    'stok_akhir_kg' => 0
                ];
            }
        }

        return view('admin.stock-benang.create', compact(
            'masterBenangs',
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
            $masterBenang = MasterBenang::findOrFail($id);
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
            'tanggal_laporan' => 'required|date|unique:r_stock_benang_headers,tanggal_laporan',
            'keterangan' => 'nullable|string',
            'details' => 'required|array',
            // 'details.*.master_benang_id' => 'required|exists:master_benangs,id',
            'details.*.masuk_supplier_cones' => 'nullable|integer|min:0',
            'details.*.masuk_supplier_kg' => 'nullable|numeric|min:0',
            'details.*.pengeluaran_cones' => 'nullable|integer|min:0',
            'details.*.pengeluaran_kg' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create header
            $header = StockBenangHeader::create([
                'tanggal_laporan' => $request->tanggal_laporan,
                'status' => 'final',
                'created_by' => auth()->user()->name ?? 'System',
                'keterangan' => $request->keterangan
            ]);

            // Get stock awal from previous day
            $previousHeader = StockBenangHeader::final()
                ->where('tanggal_laporan', '<', $request->tanggal_laporan)
                ->orderBy('tanggal_laporan', 'desc')
                ->first();

            foreach ($request->details as $detailData) {
                $masterBenang = MasterBenang::find($detailData['master_benang_id']);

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

                StockBenangDetail::create([
                    'header_id' => $header->id,
                    'master_benang_id' => $detailData['master_benang_id'],
                    'stok_awal_cones' => $stockAwal['cones'],
                    'stok_awal_kg' => $stockAwal['kg'],
                    'masuk_supplier_cones' => $detailData['masuk_supplier_cones'] ?? 0,
                    'masuk_supplier_kg' => $detailData['masuk_supplier_kg'] ?? 0,
                    'pengeluaran_cones' => $detailData['pengeluaran_cones'] ?? 0,
                    'pengeluaran_kg' => $detailData['pengeluaran_kg'] ?? 0,
                ]);
            }

            DB::commit();
            return redirect()->route('stock-benang.show', $header->id)
                ->with('success', 'Laporan stock berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $header = StockBenangHeader::with(['details.masterBenang'])->findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('stock-benang.show', $id)
                ->with('error', 'Laporan yang sudah final tidak dapat diedit');
        }

        $masterBenangs = MasterBenang::where('is_active', true)
            ->orderBy('jenis_benang')
            ->orderBy('warna')
            ->get();

        return view('admin.stock-benang.edit', compact('header', 'masterBenangs'));
    }

    public function update(Request $request, $id)
    {
        $header = StockBenangHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-benang.show', $id)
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
                $detail = StockBenangDetail::find($detailId);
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
            return redirect()->route('admin.stock-benang.show', $header->id)
                ->with('success', 'Laporan stock berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function finalize($id)
    {
        $header = StockBenangHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-benang.show', $id)
                ->with('info', 'Laporan sudah dalam status final');
        }

        $header->finalize();

        return redirect()->route('admin.stock-benang.show', $id)
            ->with('success', 'Laporan berhasil di-finalisasi');
    }

    public function destroy($id)
    {
        $header = StockBenangHeader::findOrFail($id);

        if ($header->status === 'final') {
            return redirect()->route('admin.stock-benang.index')
                ->with('error', 'Laporan yang sudah final tidak dapat dihapus');
        }

        $header->delete();

        return redirect()->route('admin.stock-benang.index')
            ->with('success', 'Laporan berhasil dihapus');
    }

    // API untuk mendapatkan data stock terakhir
    public function getLatestStock(Request $request)
    {
        $masterBenangId = $request->get('master_benang_id');
        $date = $request->get('date');

        $latestDetail = StockBenangDetail::whereHas('header', function ($query) use ($date) {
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
