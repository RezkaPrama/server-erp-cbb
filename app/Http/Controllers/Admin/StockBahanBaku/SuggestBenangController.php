<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuggestBenangController extends Controller
{
    // Daftar semua tabel template
    private $templateTables = [
        'parker' => 't_mnf_mps_parker_templates',
        'fatiya' => 't_mnf_mps_fatiya_templates',
        'hawra' => 't_mnf_mps_hawra_templates',
        'isock_muslim' => 't_mnf_mps_isock_muslim_templates',
        'isock' => 't_mnf_mps_isock_templates',
        'myfoot' => 't_mnf_mps_myfoot_templates',
        'nayla' => 't_mnf_mps_nayla_templates',
        'salma' => 't_mnf_mps_salma_templates',
        'walton' => 't_mnf_mps_walton_templates'
    ];

    public function index()
    {
        // Ambil tanggal laporan terakhir
        $tanggalTerakhir = DB::table('r_stock_benang_headers')
            ->where('status', 'final')
            ->max('tanggal_laporan');

        if (!$tanggalTerakhir) {
            return view('admin.suggest-benang.index', [
                'stockBenang' => collect([]),
                'tanggalLaporan' => null,
                'message' => 'Belum ada laporan stock yang final'
            ]);
        }

        // Ambil stock benang terakhir dengan detail benang
        $stockBenang = DB::table('r_stock_benang_details as rsd')
            ->join('r_stock_benang_headers as rsh', 'rsd.header_id', '=', 'rsh.id')
            ->join('m_benang as mb', 'rsd.master_benang_id', '=', 'mb.id')
            ->where('rsh.tanggal_laporan', $tanggalTerakhir)
            ->where('rsh.status', 'final')
            ->where('mb.is_active', 1)
            ->select([
                'mb.id as benang_id',
                'mb.jenis_benang',
                'mb.warna',
                'mb.supplier',
                'mb.min_stock',
                'rsd.stok_akhir_cones',
                'rsd.stok_akhir_kg',
                'rsh.tanggal_laporan'
            ])
            ->get();

        return view('admin.suggest-benang.index', [
            'stockBenang' => $stockBenang,
            'tanggalLaporan' => $tanggalTerakhir
        ]);
    }

    public function suggestArtikel($benangId)
    {
        // Ambil detail benang
        $benang = DB::table('m_benang')->where('id', $benangId)->first();
        
        if (!$benang) {
            return response()->json(['error' => 'Benang tidak ditemukan'], 404);
        }

        // Ambil stock terakhir untuk benang ini
        $tanggalTerakhir = DB::table('r_stock_benang_headers')
            ->where('status', 'final')
            ->max('tanggal_laporan');

        $stockTerakhir = DB::table('r_stock_benang_details as rsd')
            ->join('r_stock_benang_headers as rsh', 'rsd.header_id', '=', 'rsh.id')
            ->where('rsd.master_benang_id', $benangId)
            ->where('rsh.tanggal_laporan', $tanggalTerakhir)
            ->first();

        if (!$stockTerakhir) {
            return response()->json(['error' => 'Stock tidak ditemukan'], 404);
        }

        // Cari artikel dari semua template tables
        $allSuggestions = collect([]);
        $debugInfo = []; // Untuk debugging

        foreach ($this->templateTables as $brand => $tableName) {
            // Cek apakah tabel ada
            $tableExists = DB::select("SHOW TABLES LIKE '$tableName'");
            if (empty($tableExists)) {
                $debugInfo[$brand] = "Tabel $tableName tidak ditemukan";
                continue;
            }

            // Query dengan debugging yang lebih detail
            $query = DB::table($tableName . ' as tmp');
                // ->where('tmp.is_active', 1);

            // Debug: cek total records aktif di template
            // $totalActive = DB::table($tableName)->where('is_active', 1)->count();
            $totalActive = DB::table($tableName)->count();
            $debugInfo[$brand]['total_active'] = $totalActive;

            // Filter jenis benang dengan case insensitive
            if ($benang->jenis_benang) {
                $query->whereRaw('UPPER(tmp.jenis_benang) = UPPER(?)', [$benang->jenis_benang]);
                
                // Debug: cek berapa yang match jenis benang
                $matchJenis = DB::table($tableName)
                    // ->where('is_active', 1)
                    ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$benang->jenis_benang])
                    ->count();
                $debugInfo[$brand]['match_jenis'] = $matchJenis;
            }

            // Filter warna dengan multiple approach
            if ($benang->warna) {
                $warnaFilters = $this->getWarnaFilters($benang->warna);
                
                $query->where(function($q) use ($warnaFilters, $benang) {
                    foreach ($warnaFilters as $filter) {
                        $q->orWhereRaw('UPPER(tmp.benang_warna) LIKE UPPER(?)', ['%' . $filter . '%']);
                    }
                    // Exact match sebagai fallback
                    $q->orWhereRaw('UPPER(tmp.benang_warna) = UPPER(?)', [$benang->warna]);
                });

                // Debug: cek berapa yang match warna
                $matchWarnaQuery = DB::table($tableName)
                    // ->where('is_active', 1)
                    ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$benang->jenis_benang]);
                    
                $matchWarnaQuery->where(function($q) use ($warnaFilters, $benang) {
                    foreach ($warnaFilters as $filter) {
                        $q->orWhereRaw('UPPER(benang_warna) LIKE UPPER(?)', ['%' . $filter . '%']);
                    }
                    $q->orWhereRaw('UPPER(benang_warna) = UPPER(?)', [$benang->warna]);
                });
                
                $matchWarna = $matchWarnaQuery->count();
                $debugInfo[$brand]['match_warna'] = $matchWarna;
            }

            // Tidak filter berdasarkan benang_berat dulu untuk debugging
            $suggestions = $query->select([
                    'tmp.artikel_code',
                    'tmp.kebutuhan_default',
                    'tmp.min_stock_default',
                    'tmp.berat_gr',
                    'tmp.benang_berat',
                    'tmp.category',
                    'tmp.benang_warna as template_warna',
                    'tmp.jenis_benang as template_jenis',
                    DB::raw("'" . $brand . "' as brand"),
                    DB::raw('CASE 
                        WHEN tmp.benang_berat > 0 THEN FLOOR(' . $stockTerakhir->stok_akhir_kg . ' / tmp.benang_berat)
                        ELSE 0 
                    END as maksimal_produksi')
                ])
                ->get();

            $debugInfo[$brand]['suggestions_found'] = $suggestions->count();
            $allSuggestions = $allSuggestions->concat($suggestions);
        }

        // Filter yang bisa diproduksi
        $viableSuggestions = $allSuggestions->where('maksimal_produksi', '>', 0);

        // Sort by maksimal_produksi descending
        $sortedSuggestions = $viableSuggestions->sortByDesc('maksimal_produksi')->values();

        return response()->json([
            'benang' => [
                'id' => $benang->id,
                'jenis_benang' => $benang->jenis_benang,
                'warna' => $benang->warna,
                'supplier' => $benang->supplier,
                'stock_kg' => $stockTerakhir->stok_akhir_kg,
                'stock_cones' => $stockTerakhir->stok_akhir_cones
            ],
            // 'artikel_suggestions' => $sortedSuggestions,
            'artikel_suggestions' => $allSuggestions,
            'all_suggestions' => $allSuggestions, // Untuk debugging
            'debug_info' => $debugInfo, // Informasi debugging
            'total_suggestions' => $sortedSuggestions->count(),
            'suggestions_by_brand' => $sortedSuggestions->groupBy('brand')
        ]);
    }

    public function getAllSuggestions()
    {
        // Ambil tanggal laporan terakhir
        $tanggalTerakhir = DB::table('r_stock_benang_headers')
            ->where('status', 'final')
            ->max('tanggal_laporan');

        if (!$tanggalTerakhir) {
            return view('admin.suggest-benang.suggestions', [
                'suggestions' => collect([]),
                'tanggalLaporan' => null
            ]);
        }

        // Ambil semua stock benang dengan filter untuk data yang valid
        $stockBenang = DB::table('r_stock_benang_details as rsd')
            ->join('r_stock_benang_headers as rsh', 'rsd.header_id', '=', 'rsh.id')
            ->join('m_benang as mb', 'rsd.master_benang_id', '=', 'mb.id')
            ->where('rsh.tanggal_laporan', $tanggalTerakhir)
            ->where('rsh.status', 'final')
            ->where('mb.is_active', 1)
            ->whereNotNull('mb.jenis_benang')
            ->where('mb.jenis_benang', '!=', '')
            ->whereNotNull('mb.warna')
            ->where('mb.warna', '!=', '')
            ->select([
                'mb.jenis_benang',
                'mb.warna',
                'mb.supplier',
                'rsd.stok_akhir_kg',
                'rsd.stok_akhir_cones',
                'rsh.tanggal_laporan'
            ])
            ->get();

        $allSuggestions = collect([]);

        // Loop untuk setiap stock benang
        foreach ($stockBenang as $stock) {
            // Loop untuk setiap template table
            foreach ($this->templateTables as $brand => $tableName) {
                // Cek apakah tabel ada
                $tableExists = DB::select("SHOW TABLES LIKE '$tableName'");
                if (empty($tableExists)) {
                    continue;
                }

                $query = DB::table($tableName . ' as tmp')
                    // ->where('tmp.is_active', 1)
                    ->whereRaw('UPPER(tmp.jenis_benang) = UPPER(?)', [$stock->jenis_benang]);

                // Filter warna dengan multiple approach
                $warnaFilters = $this->getWarnaFilters($stock->warna);
                if (!empty($warnaFilters)) {
                    $query->where(function($q) use ($warnaFilters, $stock) {
                        foreach ($warnaFilters as $filter) {
                            $q->orWhereRaw('UPPER(tmp.benang_warna) LIKE UPPER(?)', ['%' . $filter . '%']);
                        }
                        $q->orWhereRaw('UPPER(tmp.benang_warna) = UPPER(?)', [$stock->warna]);
                    });
                }

                // Filter stock yang cukup (tapi lebih longgar)
                $query->where(function($q) use ($stock) {
                    $q->whereNull('tmp.benang_berat')
                      ->orWhere('tmp.benang_berat', '<=', $stock->stok_akhir_kg)
                      ->orWhere('tmp.benang_berat', 0);
                });

                $suggestions = $query->select([
                        DB::raw("'" . addslashes($stock->jenis_benang) . "' as jenis_benang"),
                        DB::raw("'" . addslashes($stock->warna) . "' as warna"),
                        DB::raw("'" . addslashes($stock->supplier) . "' as supplier"),
                        DB::raw($stock->stok_akhir_kg . ' as stok_akhir_kg'),
                        DB::raw($stock->stok_akhir_cones . ' as stok_akhir_cones'),
                        'tmp.artikel_code',
                        'tmp.kebutuhan_default',
                        'tmp.benang_berat',
                        'tmp.category',
                        'tmp.benang_warna as template_warna',
                        'tmp.jenis_benang as template_jenis',
                        DB::raw("'" . $brand . "' as brand"),
                        DB::raw('CASE 
                            WHEN tmp.benang_berat > 0 THEN FLOOR(' . $stock->stok_akhir_kg . ' / tmp.benang_berat)
                            ELSE 0 
                        END as maksimal_produksi'),
                        DB::raw("'" . $tanggalTerakhir . "' as tanggal_laporan")
                    ])
                    ->get();

                $allSuggestions = $allSuggestions->concat($suggestions);
            }
        }

        // Group by benang dan brand untuk tampilan yang lebih rapi
        $groupedSuggestions = $allSuggestions->groupBy(function($item) {
            return $item->jenis_benang . ' - ' . $item->warna . ' (' . $item->supplier . ')';
        })->map(function($benangGroup) {
            return $benangGroup->groupBy('brand');
        });

        return view('admin.suggest-benang.suggestions', [
            'suggestions' => $groupedSuggestions,
            'tanggalLaporan' => $tanggalTerakhir,
            'totalSuggestions' => $allSuggestions->count(),
            'suggestionsByBrand' => $allSuggestions->groupBy('brand')->map->count()
        ]);
    }

    /**
     * Improved warna filter dengan multiple approach
     */
    private function getWarnaFilters($warna)
    {
        if (!$warna) return [];
        
        $filters = [];
        
        // Approach 1: Kata pertama
        $parts = explode(' ', trim($warna));
        if (!empty($parts[0])) {
            $filters[] = $parts[0];
        }
        
        // Approach 2: Full warna tanpa spasi extra
        $filters[] = trim($warna);
        
        // Approach 3: Jika ada kode (angka), ambil bagian sebelum angka
        if (preg_match('/^([A-Za-z\s]+)\s*\d/', $warna, $matches)) {
            $filters[] = trim($matches[1]);
        }
        
        return array_unique($filters);
    }

    /**
     * Extract warna filter untuk pencarian yang lebih fleksibel
     * Tetap dipertahankan untuk backward compatibility
     */
    private function extractWarnaFilter($warna)
    {
        if (!$warna) return null;
        
        // Ambil kata pertama sebelum spasi atau kode
        $parts = explode(' ', trim($warna));
        return $parts[0];
    }

    // Method helper untuk mendapatkan nama brand yang lebih readable
    public function getBrandName($brandKey)
    {
        $brandNames = [
            'parker' => 'Parker',
            'fatiya' => 'Fatiya',
            'hawra' => 'Hawra',
            'isock_muslim' => 'iSock Muslim',
            'isock' => 'iSock',
            'myfoot' => 'MyFoot',
            'nayla' => 'Nayla',
            'salma' => 'Salma',
            'walton' => 'Walton'
        ];

        return $brandNames[$brandKey] ?? ucfirst($brandKey);
    }

    /**
     * Method debugging untuk cek data template
     */
    public function debugTemplate($tableName = 'fatiya')
    {
        $table = $this->templateTables[$tableName] ?? null;
        
        if (!$table) {
            return response()->json(['error' => 'Template tidak ditemukan']);
        }

        // Cek struktur dan data sample
        $sampleData = DB::table($table)
            // ->where('is_active', 1)
            ->limit(5)
            ->get();

        // $totalRecords = DB::table($table)->where('is_active', 1)->count();
        $totalRecords = DB::table($table)->count();

        // Cek unique jenis_benang
        $uniqueJenis = DB::table($table)
            // ->where('is_active', 1)
            ->distinct()
            ->pluck('jenis_benang');

        // Cek unique warna
        $uniqueWarna = DB::table($table)
            // ->where('is_active', 1)
            ->distinct()
            ->pluck('benang_warna');

        return response()->json([
            'table' => $table,
            'total_records' => $totalRecords,
            'sample_data' => $sampleData,
            'unique_jenis_benang' => $uniqueJenis,
            'unique_warna' => $uniqueWarna->take(10) // Limit untuk response size
        ]);
    }

    /**
     * Method debugging untuk test matching
     */
    public function testMatching(Request $request)
    {
        $jenisBenanng = $request->input('jenis_benang', 'NYLON 70/2');
        $warna = $request->input('warna', 'ABU 1016');
        $tableName = $request->input('table', 'fatiya');
        
        $table = $this->templateTables[$tableName] ?? null;
        
        if (!$table) {
            return response()->json(['error' => 'Template tidak ditemukan']);
        }

        // Cek apakah tabel ada
        $tableExists = DB::select("SHOW TABLES LIKE '$table'");
        if (empty($tableExists)) {
            return response()->json(['error' => "Tabel $table tidak ditemukan di database"]);
        }

        // Test berbagai cara matching
        $results = [];

        // 1. Total records aktif
        // $totalActive = DB::table($table)->where('is_active', 1)->count();
        $totalActive = DB::table($table)->count();
        $results['total_active_records'] = $totalActive;

        // 2. Semua jenis benang yang ada
        $allJenisBenang = DB::table($table)
            // ->where('is_active', 1)
            ->distinct()
            ->pluck('jenis_benang')
            ->filter()
            ->values();
        $results['available_jenis_benang'] = $allJenisBenang;

        // 3. Jenis benang yang mirip dengan input
        $similarJenis = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(jenis_benang) LIKE UPPER(?)', ['%NYLON%'])
            ->distinct()
            ->pluck('jenis_benang')
            ->filter()
            ->values();
        $results['similar_jenis_benang'] = $similarJenis;

        // 4. Exact match case sensitive
        $exactMatch = DB::table($table)
            // ->where('is_active', 1)
            ->where('jenis_benang', $jenisBenanng)
            ->where('benang_warna', $warna)
            ->count();
        $results['exact_match'] = $exactMatch;

        // 5. Case insensitive
        $caseInsensitive = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$jenisBenanng])
            ->whereRaw('UPPER(benang_warna) = UPPER(?)', [$warna])
            ->count();
        $results['case_insensitive'] = $caseInsensitive;

        // 6. Hanya jenis benang match
        $jenisMatch = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$jenisBenanng])
            ->count();
        $results['jenis_benang_match_only'] = $jenisMatch;

        // 7. Sample records dengan jenis benang yang sama
        $similarRecords = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$jenisBenanng])
            ->select(['artikel_code', 'jenis_benang', 'benang_warna', 'benang_berat'])
            ->limit(10)
            ->get();

        // 8. Semua warna yang ada untuk jenis benang ini
        $availableWarna = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$jenisBenanng])
            ->distinct()
            ->pluck('benang_warna')
            ->filter()
            ->values();

        // 9. Partial warna match
        $warnaFilters = $this->getWarnaFilters($warna);
        $partialMatch = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(jenis_benang) = UPPER(?)', [$jenisBenanng])
            ->where(function($q) use ($warnaFilters, $warna) {
                foreach ($warnaFilters as $filter) {
                    $q->orWhereRaw('UPPER(benang_warna) LIKE UPPER(?)', ['%' . $filter . '%']);
                }
                $q->orWhereRaw('UPPER(benang_warna) = UPPER(?)', [$warna]);
            })
            ->count();
        $results['partial_warna_match'] = $partialMatch;

        // 10. Records dengan warna ABU (apapun)
        $abuRecords = DB::table($table)
            // ->where('is_active', 1)
            ->whereRaw('UPPER(benang_warna) LIKE UPPER(?)', ['%ABU%'])
            ->select(['artikel_code', 'jenis_benang', 'benang_warna', 'benang_berat'])
            ->limit(5)
            ->get();

        return response()->json([
            'test_input' => [
                'jenis_benang' => $jenisBenanng,
                'warna' => $warna,
                'table' => $table
            ],
            'warna_filters' => $warnaFilters,
            'match_results' => $results,
            'similar_records' => $similarRecords,
            'available_warna_for_jenis' => $availableWarna,
            'abu_records_sample' => $abuRecords
        ]);
    }
}