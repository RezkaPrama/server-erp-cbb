<?php

namespace Modules\MPS\Http\Controllers;

use App\Exports\MpsReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class MPSController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        // Get available periods for dropdown
        $periods = DB::table('t_mnf_mps')
            ->select('period_month')
            ->distinct()
            ->orderBy('period_month', 'desc')
            ->pluck('period_month');

        return view('mps::report.index', compact('periods'));
    }

    public function report(Request $request)
    {
        $selectedPeriod = $request->input('period_month');

        if (!$selectedPeriod) {
            return redirect()->back()->with('error', 'Please select a period');
        }

        // Get MPS data with items grouped by category
        $mpsData = $this->getMpsDataByPeriod($selectedPeriod);

        // Get KEBUTUHAN data grouped by jenis_benang
        $kebutuhanData = $this->getKebutuhanDataByPeriod($selectedPeriod);

        // TAMBAHAN BARU: Get aksesoris data
        $aksesorisData = $this->getAksesorisDataByPeriod($selectedPeriod);

        // Get categories for tabs
        $categories = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $selectedPeriod)
            ->select('t_mnf_mps_items.category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('mps::report.report', compact('mpsData', 'kebutuhanData', 'aksesorisData', 'categories', 'selectedPeriod'));
    }

    private function getAksesorisDataByPeriod($period)
    {
        // Define aksesoris mapping
        $aksesorisMapping = [
            'hangtag' => 'HANTAG',
            'hanger' => 'HANGER',
            'plastik' => 'PLASTIK SATUAN',
            'pack' => 'PLASTIK LUSINAN',
            'struk' => 'STRUK',
            'penjepit' => 'PENJEPIT'
        ];

        // Define aksesoris yang menampilkan kolom KG
        $aksesorisWithKg = ['hanger', 'plastik', 'pack', 'penjepit'];

        // PERBAIKAN: Define aksesoris yang tidak perlu di-group (menampilkan semua variasi)
        // STRUK dihapus dari sini karena sekarang tidak perlu show_all_variations
        $showAllVariations = []; // Kosongkan atau bisa tambah aksesoris lain selain struk

        $aksesorisData = [];

        foreach ($aksesorisMapping as $key => $bomItemName) {
            // Handling khusus untuk penjepit
            if ($key === 'penjepit') {
                $data = $this->getPenjepitData($period);
            } elseif ($key === 'struk') {
                // MODIFIKASI KHUSUS UNTUK STRUK
                $query = DB::table('t_mnf_mps')
                    ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                    ->where('t_mnf_mps.period_month', $period)
                    ->where('t_mnf_mps_items.kebutuhan', '>', 0)
                    ->where('t_mnf_mps_items.struk', '>', 0);

                // Join conditional untuk semua kategori termasuk PARKER
                $query = $query->join('m_product', function ($join) {
                    $join->on(DB::raw("CASE 
                    WHEN t_mnf_mps_items.category = 'PARKER' 
                        AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
                    THEN CONCAT(
                        SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
                        'A',
                        SUBSTRING(t_mnf_mps_items.artikel, 5)
                    )
                    ELSE t_mnf_mps_items.artikel 
                END"), '=', 'm_product.name');
                });

                $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
                    ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
                    ->where('m_bom_items.name', $bomItemName);

                // PERUBAHAN UTAMA: Ambil struk langsung dari field t_mnf_mps_items.struk
                $data = $query->select([
                    't_mnf_mps_items.artikel',
                    't_mnf_mps_items.kebutuhan',
                    't_mnf_mps_items.category',
                    't_mnf_mps_items.jenis_benang',
                    'm_bom_items.type_name as aksesoris_name', // Ini akan jadi nama aksesoris
                    'm_bom_items.size as aksesoris_size',
                    'm_bom_items.quantity as quantity_per_unit',
                    'm_bom_items.uom',
                    't_mnf_mps_items.struk as total_kebutuhan' // LANGSUNG ambil dari field struk
                ])
                    ->get();
            } else {
                // MODIFIKASI: Query berbeda untuk PARKER vs kategori lainnya
                if ($key === 'hangtag' || $key === 'hanger' || $key === 'plastik' || $key === 'pack') {
                    // Query dasar
                    $query = DB::table('t_mnf_mps')
                        ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

                    // Join conditional untuk kategori PARKER
                    $query = $query->join('m_product', function ($join) {
                        $join->on(DB::raw("CASE 
                    WHEN t_mnf_mps_items.category = 'PARKER' 
                        AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
                    THEN CONCAT(
                        SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
                        'A',
                        SUBSTRING(t_mnf_mps_items.artikel, 5)
                    )
                    ELSE t_mnf_mps_items.artikel 
                END"), '=', 'm_product.name');
                    });

                    $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
                        ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
                        ->where('t_mnf_mps.period_month', $period)
                        ->where('m_bom_items.name', $bomItemName)
                        ->where('t_mnf_mps_items.kebutuhan', '>', 0);

                    // PERBAIKAN: Pisahkan query untuk PARKER dan non-PARKER
                    $parkerData = clone $query;
                    $nonParkerData = clone $query;

                    // Query untuk kategori PARKER (perhitungan normal)
                    $parkerResults = $parkerData->where('t_mnf_mps_items.category', 'PARKER')
                        ->select([
                            't_mnf_mps_items.artikel',
                            't_mnf_mps_items.kebutuhan',
                            't_mnf_mps_items.category',
                            't_mnf_mps_items.jenis_benang',
                            'm_bom_items.type_name as aksesoris_name',
                            'm_bom_items.size as aksesoris_size',
                            'm_bom_items.quantity as quantity_per_unit',
                            'm_bom_items.uom',
                            DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan')
                        ])
                        ->get();

                    // Query untuk kategori selain PARKER dengan grouping
                    $nonParkerResults = $nonParkerData->where('t_mnf_mps_items.category', '!=', 'PARKER')
                        ->select([
                            't_mnf_mps_items.artikel',
                            DB::raw('MAX(t_mnf_mps_items.kebutuhan) as kebutuhan'),
                            't_mnf_mps_items.category',
                            DB::raw('GROUP_CONCAT(DISTINCT t_mnf_mps_items.jenis_benang) as jenis_benang'),
                            'm_bom_items.type_name as aksesoris_name',
                            'm_bom_items.size as aksesoris_size',
                            'm_bom_items.quantity as quantity_per_unit',
                            'm_bom_items.uom',
                            DB::raw('(MAX(t_mnf_mps_items.kebutuhan) * m_bom_items.quantity) as total_kebutuhan')
                        ])
                        ->groupBy([
                            't_mnf_mps_items.artikel',
                            't_mnf_mps_items.category',
                            'm_bom_items.type_name',
                            'm_bom_items.size',
                            'm_bom_items.quantity',
                            'm_bom_items.uom'
                        ])
                        ->get();

                    // Gabungkan hasil dari kedua query
                    $data = $parkerResults->merge($nonParkerResults);
                } else {
                    // Query original untuk aksesoris lainnya
                    $query = DB::table('t_mnf_mps')
                        ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

                    // Join conditional untuk kategori PARKER
                    $query = $query->join('m_product', function ($join) {
                        $join->on(DB::raw("CASE 
                    WHEN t_mnf_mps_items.category = 'PARKER' 
                        AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
                    THEN CONCAT(
                        SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
                        'A',
                        SUBSTRING(t_mnf_mps_items.artikel, 5)
                    )
                    ELSE t_mnf_mps_items.artikel 
                END"), '=', 'm_product.name');
                    });

                    $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
                        ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
                        ->where('t_mnf_mps.period_month', $period)
                        ->where('m_bom_items.name', $bomItemName)
                        ->where('t_mnf_mps_items.kebutuhan', '>', 0);

                    $data = $query->select([
                        't_mnf_mps_items.artikel',
                        't_mnf_mps_items.kebutuhan',
                        't_mnf_mps_items.category',
                        't_mnf_mps_items.jenis_benang',
                        'm_bom_items.type_name as aksesoris_name',
                        'm_bom_items.size as aksesoris_size',
                        'm_bom_items.quantity as quantity_per_unit',
                        'm_bom_items.uom',
                        DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan')
                    ])
                        ->get();
                }
            }

            if ($data->isNotEmpty()) {
                // PERBAIKAN: Grouping khusus untuk STRUK
                if ($key === 'struk') {
                    // Untuk STRUK, group berdasarkan nama aksesoris (type_name)
                    $groupedData = $data->groupBy('aksesoris_name');
                } elseif (in_array($key, $showAllVariations)) {
                    // Untuk aksesoris yang menampilkan semua variasi
                    if (in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN'])) {
                        $groupedData = $data->groupBy(['aksesoris_size', 'artikel', 'jenis_benang']);
                    } elseif ($key === 'penjepit') {
                        $groupedData = $data->groupBy(['category', 'artikel', 'jenis_benang']);
                    } else {
                        $groupedData = $data->groupBy(['aksesoris_name', 'artikel', 'jenis_benang']);
                    }
                } else {
                    // Grouping normal untuk aksesoris lain
                    if (in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN'])) {
                        $groupedData = $data->groupBy('aksesoris_size');
                    } elseif ($key === 'penjepit') {
                        $groupedData = $data->groupBy('category');
                    } else {
                        $groupedData = $data->groupBy('aksesoris_name');
                    }
                }

                $subtotals = [];
                $grandTotal = [
                    'kebutuhan_artikel' => 0,
                    'total_kebutuhan' => 0
                ];

                // PERBAIKAN: Perhitungan subtotal berbeda untuk show_all_variations
                if (in_array($key, $showAllVariations)) {
                    // Perhitungan untuk aksesoris dengan show_all_variations
                    foreach ($groupedData as $primaryKey => $primaryGroup) {
                        foreach ($primaryGroup as $secondaryKey => $secondaryGroup) {
                            foreach ($secondaryGroup as $tertiaryKey => $items) {
                                $combinedKey = $primaryKey . '.' . $secondaryKey . '.' . $tertiaryKey;

                                $subtotal = [
                                    'kebutuhan_artikel' => $items->sum('kebutuhan'),
                                    'total_kebutuhan' => $items->sum('total_kebutuhan')
                                ];

                                $subtotals[$combinedKey] = $subtotal;

                                $grandTotal['kebutuhan_artikel'] += $subtotal['kebutuhan_artikel'];
                                $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
                            }
                        }
                    }
                } else {
                    // Perhitungan normal untuk aksesoris lain (termasuk STRUK yang sudah diubah)
                    foreach ($groupedData as $identifier => $items) {
                        $subtotal = [
                            'kebutuhan_artikel' => $items->sum('kebutuhan'),
                            'total_kebutuhan' => $items->sum('total_kebutuhan')
                        ];

                        $subtotals[$identifier] = $subtotal;

                        $grandTotal['kebutuhan_artikel'] += $subtotal['kebutuhan_artikel'];
                        $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
                    }
                }

                $aksesorisData[$key] = [
                    'name' => ucfirst($key),
                    'bom_name' => $bomItemName,
                    'items' => $groupedData,
                    'subtotals' => $subtotals,
                    'grand_total' => $grandTotal,
                    'use_size' => in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN']) && $key !== 'struk',
                    'use_category' => ($key === 'penjepit'),
                    'use_type_name' => ($key === 'struk'),
                    'hide_kebutuhan_artikel' => ($key === 'struk'), // TAMBAHAN BARU
                    'show_kg_column' => in_array($key, $aksesorisWithKg),
                    'show_all_variations' => in_array($key, $showAllVariations)
                ];
            }
        }

        return $aksesorisData;
    }

    // TAMBAHAN BARU: Method khusus untuk mendapatkan data penjepit
    private function getPenjepitData($period)
    {
        $data = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $period)
            ->where('t_mnf_mps_items.penjepit_alumunium', 'ya')
            ->where('t_mnf_mps_items.kebutuhan', '>', 0)
            ->select([
                't_mnf_mps_items.artikel',
                't_mnf_mps_items.kebutuhan',
                't_mnf_mps_items.category',
                DB::raw("'PENJEPIT ALUMUNIUM' as aksesoris_name"),
                DB::raw("'-' as aksesoris_size"),
                DB::raw("12 as quantity_per_unit"), // Fixed quantity 12
                DB::raw("'PCS' as uom"),
                DB::raw('(t_mnf_mps_items.kebutuhan * 12) as total_kebutuhan') // kebutuhan * 12
            ])
            ->get();

        return $data;
    }

    // 3. OPSIONAL: Method untuk mendapatkan detail aksesoris per kategori
    private function getAksesorisDataByCategory($period, $category = null)
    {
        $aksesorisMapping = [
            'hangtag' => 'HANTAG',
            'hanger' => 'HANGER',
            'plastik' => 'PLASTIK SATUAN',
            'pack' => 'PLASTIK LUSINAN',
            'struk' => 'STRUK'
        ];

        $aksesorisData = [];

        foreach ($aksesorisMapping as $key => $bomItemName) {
            $query = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

            // MODIFIKASI: Join conditional untuk kategori PARKER
            $query = $query->join('m_product', function ($join) {
                $join->on(DB::raw("CASE 
                WHEN t_mnf_mps_items.category = 'PARKER' 
                    AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
                THEN CONCAT(
                    SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
                    'A',
                    SUBSTRING(t_mnf_mps_items.artikel, 5)
                )
                ELSE t_mnf_mps_items.artikel 
            END"), '=', 'm_product.name');
            });

            $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
                ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
                ->where('t_mnf_mps.period_month', $period)
                ->where('m_bom_items.name', $bomItemName)
                ->where('t_mnf_mps_items.kebutuhan', '>', 0);

            if ($category) {
                $query->where('t_mnf_mps_items.category', $category);
            }

            $data = $query->select([
                't_mnf_mps_items.artikel',
                't_mnf_mps_items.kebutuhan',
                't_mnf_mps_items.category',
                'm_bom_items.type_name as aksesoris_name',
                'm_bom_items.quantity as quantity_per_unit',
                'm_bom_items.uom',
                DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan')
            ])
                ->orderBy('t_mnf_mps_items.category')
                ->orderBy('m_bom_items.type_name')
                ->get();

            if ($data->isNotEmpty()) {
                $aksesorisData[$key] = [
                    'name' => ucfirst($key),
                    'bom_name' => $bomItemName,
                    'items' => $data,
                    'total' => $data->sum('total_kebutuhan')
                ];
            }
        }

        return $aksesorisData;
    }

    private function getMpsDataByPeriod($period)
    {
        $data = [];

        // Get categories
        $categories = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $period)
            ->select('t_mnf_mps_items.category')
            ->distinct()
            ->pluck('category')
            ->filter();

        foreach ($categories as $category) {
            // Get items by category
            $items = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $period)
                ->where('t_mnf_mps_items.category', $category)
                ->select([
                    't_mnf_mps_items.artikel',
                    't_mnf_mps_items.kebutuhan',
                    't_mnf_mps_items.min_stock',
                    't_mnf_mps_items.berat_gr',
                    't_mnf_mps_items.jenis_benang',
                    't_mnf_mps_items.acuan_berat',
                    't_mnf_mps_items.benang_warna',
                    't_mnf_mps_items.benang_berat',
                    't_mnf_mps_items.spx_pth',
                    't_mnf_mps_items.spx_htm',
                    't_mnf_mps_items.krt_pth',
                    't_mnf_mps_items.krt_htm'
                ])
                ->get();

            // Group by benang_warna for subtotals
            $groupedItems = $items->groupBy('benang_warna');

            // Calculate subtotals and grand total
            $subtotals = [];
            $grandTotal = [
                'kebutuhan' => 0,
                'acuan_berat' => 0,
                'benang_berat' => 0,
                'spx_pth' => 0,
                'spx_htm' => 0,
                'krt_pth' => 0,
                'krt_htm' => 0
            ];

            foreach ($groupedItems as $benangWarna => $groupItems) {
                $subtotal = [
                    'kebutuhan' => $groupItems->sum('kebutuhan'),
                    'acuan_berat' => $groupItems->sum('acuan_berat'),
                    'benang_berat' => $groupItems->sum('benang_berat'),
                    'spx_pth' => $groupItems->sum('spx_pth'),
                    'spx_htm' => $groupItems->sum('spx_htm'),
                    'krt_pth' => $groupItems->sum('krt_pth'),
                    'krt_htm' => $groupItems->sum('krt_htm')
                ];

                $subtotals[$benangWarna] = $subtotal;

                // Add to grand total
                foreach ($subtotal as $key => $value) {
                    $grandTotal[$key] += $value;
                }
            }

            $data[$category] = [
                'items' => $groupedItems,
                'subtotals' => $subtotals,
                'grand_total' => $grandTotal
            ];
        }

        return $data;
    }

    private function getKebutuhanDataByPeriod($period)
    {
        $data = [];

        // First, get regular yarn data (existing logic)
        $regularYarnData = $this->getRegularYarnData($period);

        // Then, calculate spandex and karet data
        $spandexKaretData = $this->calculateSpandexKaretData($period);

        // Merge both datasets
        $data = array_merge($regularYarnData, $spandexKaretData);

        return $data;
    }

    // NEW METHOD: Get regular yarn data (existing logic separated)
    private function getRegularYarnData($period)
    {
        $data = [];

        // Get all jenis_benang (excluding spandex and karet for now)
        $jenisBenangList = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $period)
            ->select('t_mnf_mps_items.jenis_benang')
            ->distinct()
            ->whereNotIn('t_mnf_mps_items.jenis_benang', [
                'SPANDEX HITAM (CHARMOR NILON)',
                'SPANDEX PUTIH (CHARMOR NILON)',
                'SPANDEX HITAM ROTTO',
                'SPANDEX PUTIH ROTTO',
                'SPANDEX HITAM (CHARMOR)',
                'SPANDEX PUTIH(CHARMOR)',
                'KARET HITAM',
                'KARET PUTIH'
            ])
            ->pluck('jenis_benang')
            ->filter();

        foreach ($jenisBenangList as $jenisBenang) {
            // Get INDIVIDUAL items by jenis_benang AND benang_warna WHERE benang_berat > 0
            $items = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $period)
                ->where('t_mnf_mps_items.jenis_benang', $jenisBenang)
                ->where('t_mnf_mps_items.benang_berat', '>', 0)
                ->select([
                    't_mnf_mps_items.artikel',
                    't_mnf_mps_items.jenis_benang',
                    't_mnf_mps_items.benang_warna',
                    't_mnf_mps_items.benang_berat as kebutuhan',
                    't_mnf_mps_items.min_stock',
                    DB::raw('0 as stock_gudang_induk'),
                    DB::raw('(t_mnf_mps_items.benang_berat + t_mnf_mps_items.min_stock - 0) as total_kebutuhan'),
                    DB::raw('0 as stock_supplier'),
                    DB::raw('((t_mnf_mps_items.benang_berat + t_mnf_mps_items.min_stock - 0) - 0 - 0) as permintaan')
                ])
                ->orderBy('t_mnf_mps_items.benang_warna')
                ->orderBy('t_mnf_mps_items.artikel')
                ->get();

            if ($items->isEmpty()) {
                continue;
            }

            $groupedItems = $items->groupBy('benang_warna');

            // TAMBAHAN BARU: Hitung subtotal per warna
            $subtotals = [];
            foreach ($groupedItems as $warna => $warnaItems) {
                $subtotals[$warna] = [
                    'kebutuhan' => $warnaItems->sum('kebutuhan'),
                    'min_stock' => $warnaItems->sum('min_stock'),
                    'stock_gudang_induk' => 0,
                    'total_kebutuhan' => $warnaItems->sum('total_kebutuhan'),
                    'stock_supplier' => 0,
                    'permintaan' => $warnaItems->sum('total_kebutuhan') - 0 - 0
                ];
            }

            // Hitung grand total dari individual items
            $grandTotal = [
                'kebutuhan' => $items->sum('kebutuhan'),
                'min_stock' => $items->sum('min_stock'),
                'stock_gudang_induk' => 0,
                'total_kebutuhan' => $items->sum('total_kebutuhan'),
                'stock_supplier' => 0,
                'permintaan' => $items->sum('total_kebutuhan') - 0 - 0
            ];

            $data[$jenisBenang] = [
                'items' => $groupedItems,
                'subtotals' => $subtotals, // TAMBAHAN BARU
                'grand_total' => $grandTotal
            ];
        }

        return $data;
    }

    // NEW METHOD: Calculate Spandex and Karet requirements
    private function calculateSpandexKaretData($period)
    {
        $data = [];

        // Define spandex and karet types with grouping conditions
        $spandexKaretTypes = [
            // POINT 1: Update konfigurasi SPANDEX ROTTO yang sudah ada
            // Ubah bagian 'spandex_rotto' untuk include kedua kategori ISOCK dan ISOCK MUSLIM:

            'SPANDEX HITAM ROTTO' => [
                'warna' => 'HITAM',
                'type' => 'spandex_rotto',
                'conditions' => [
                    // Akan dihandle di query dengan whereIn untuk multiple kategori
                    'categories' => ['ISOCK', 'ISOCK MUSLIM'],
                    'artikel_patterns' => [
                        'ISOCK' => 'IS%',
                        'ISOCK MUSLIM' => 'IMJ%'
                    ]
                ]
            ],
            'SPANDEX PUTIH ROTTO' => [
                'warna' => 'PUTIH',
                'type' => 'spandex_rotto',
                'conditions' => [
                    'categories' => ['ISOCK', 'ISOCK MUSLIM'],
                    'artikel_patterns' => [
                        'ISOCK' => 'IS%',
                        'ISOCK MUSLIM' => 'IMJ%'
                    ]
                ]
            ],

            'SPANDEX HITAM (CHARMOR NILON)' => [
                'warna' => 'HITAM',
                'type' => 'spandex_nilon',
                'conditions' => [
                    'category' => 'MYFOOT',
                    'artikel_like' => 'MT%'
                ]
            ],
            'SPANDEX PUTIH (CHARMOR NILON)' => [
                'warna' => 'PUTIH',
                'type' => 'spandex_nilon',
                'conditions' => [
                    'category' => 'MYFOOT',
                    'artikel_like' => 'MT%'
                ]
            ],
            'SPANDEX HITAM ROTTO' => [
                'warna' => 'HITAM',
                'type' => 'spandex_rotto',
                'conditions' => [
                    'category' => 'ISOCK',
                    'artikel_like' => 'IS%'
                ]
            ],
            'SPANDEX PUTIH ROTTO' => [
                'warna' => 'PUTIH',
                'type' => 'spandex_rotto',
                'conditions' => [
                    'category' => 'ISOCK',
                    'artikel_like' => 'IS%'
                ]
            ],
            'SPANDEX HITAM (CHARMOR)' => [
                'warna' => 'HITAM',
                'type' => 'spandex_charmor',
                'conditions' => [
                    'not_in_categories' => ['ISOCK'] // TETAP SAMA, logika pengecualian ada di query
                ]
            ],
            'SPANDEX PUTIH(CHARMOR)' => [
                'warna' => 'PUTIH',
                'type' => 'spandex_charmor',
                'conditions' => [
                    'not_in_categories' => ['ISOCK'] // TETAP SAMA, logika pengecualian ada di query
                ]
            ],
            'KARET HITAM' => [
                'warna' => 'HITAM',
                'type' => 'karet',
                'conditions' => []
            ],
            'KARET PUTIH' => [
                'warna' => 'PUTIH',
                'type' => 'karet',
                'conditions' => []
            ]
        ];

        foreach ($spandexKaretTypes as $jenisBenang => $config) {
            $kebutuhan = 0;
            $minStock = 0;
            $stockSupplier = 0;
            $stockGudangInduk = 0;

            // Build base query
            $query = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $period);

            if ($config['type'] == 'spandex_nilon') {
                // Kondisi untuk MYFOOT dengan artikel MT%
                $query->where('t_mnf_mps_items.category', $config['conditions']['category'])
                    ->where('t_mnf_mps_items.artikel', 'like', $config['conditions']['artikel_like'])
                    ->where('t_mnf_mps_items.benang_warna', $config['warna']);

                $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
            } elseif ($config['type'] == 'spandex_rotto') {
                $query->where(function ($mainQ) use ($config) {
                    // Kondisi untuk ISOCK dengan artikel IS%
                    $mainQ->where(function ($isockQ) use ($config) {
                        $isockQ->where('t_mnf_mps_items.category', 'ISOCK')
                            ->where('t_mnf_mps_items.artikel', 'like', 'IS%');
                            // ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                    });
                    
                    // ATAU kondisi untuk ISOCK MUSLIM dengan artikel IMJ%
                    $mainQ->orWhere(function ($muslimQ) use ($config) {
                        $muslimQ->where('t_mnf_mps_items.category', 'ISOCK MUSLIM')
                                ->where('t_mnf_mps_items.artikel', 'like', 'IMJ%');
                                // ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                    });
                });

                $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
            } elseif ($config['type'] == 'spandex_charmor') {
                // PENDEKATAN ALTERNATIF: Eksplisit include kategori yang diinginkan
                $allowedCategories = ['WALTON', 'NAYLA']; // Tambahkan kategori lain sesuai kebutuhan

                $query->where(function ($mainQ) use ($config, $allowedCategories) {
                    // Kondisi utama: kategori yang diperbolehkan dengan warna sesuai
                    $mainQ->where(function ($allowedQ) use ($config, $allowedCategories) {
                        $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories);
                        // ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                    });

                    // ATAU: Include MYFOOT yang BUKAN artikel MT%
                    $mainQ->orWhere(function ($myfootQ) use ($config) {
                        $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
                            ->where('t_mnf_mps_items.artikel', 'not like', 'MT%')
                            ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                    });

                    // Kondisi khusus untuk PARKER dengan warna M-81, M-71 (untuk PUTIH)
                    if ($config['warna'] == 'PUTIH') {
                        $mainQ->orWhere(function ($parkerQ) {
                            $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
                        });
                    }
                });

                $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");

                // Set minimum stock for CHARMOR
                $minStock = $config['warna'] == 'HITAM' ? 200 : 300;
            } elseif ($config['type'] == 'karet') {
                // PENDEKATAN ALTERNATIF: Eksplisit include kategori yang diinginkan
                $allowedCategories = ['WALTON', 'NAYLA', 'ISOCK', 'ISOCK MUSLIM']; // ✅ Sudah benar
                
                $query->where(function ($mainQ) use ($config, $allowedCategories) {
                    // Kondisi utama: kategori yang diperbolehkan dengan warna sesuai
                    $mainQ->where(function ($allowedQ) use ($config, $allowedCategories) {
                        $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories)
                                ->where('t_mnf_mps_items.benang_warna', $config['warna']); // ⚠️ TAMBAHKAN INI
                    });
                    
                    // ATAU: Include MYFOOT dengan warna sesuai
                    $mainQ->orWhere(function ($myfootQ) use ($config) {
                        $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
                            ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                    });
                    
                    // Kondisi khusus untuk PARKER dengan warna M-81, M-71 (untuk PUTIH)
                    if ($config['warna'] == 'PUTIH') {
                        $mainQ->orWhere(function ($parkerQ) {
                            $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
                        });
                    }
                });

                $columnToSum = $config['warna'] == 'HITAM' ? 'krt_htm' : 'krt_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");

                // Set minimum stock for karet
                $minStock = 100;
            }

            // Only add if there's actual requirement
            if ($kebutuhan > 0 || $minStock > 0) {
                $totalKebutuhan = $kebutuhan + $minStock;
                $permintaan = $totalKebutuhan - $stockSupplier - $stockGudangInduk;

                // Create item structure
                $item = (object) [
                    'jenis_benang' => $jenisBenang,
                    'benang_warna' => $config['warna'],
                    'kebutuhan' => $kebutuhan,
                    'min_stock' => $minStock,
                    'stock_gudang_induk' => $stockGudangInduk,
                    'total_kebutuhan' => $totalKebutuhan,
                    'stock_supplier' => $stockSupplier,
                    'permintaan' => $permintaan
                ];

                $groupedItems = collect([$config['warna'] => collect([$item])]);

                $grandTotal = [
                    'kebutuhan' => $kebutuhan,
                    'min_stock' => $minStock,
                    'stock_gudang_induk' => $stockGudangInduk,
                    'total_kebutuhan' => $totalKebutuhan,
                    'stock_supplier' => $stockSupplier,
                    'permintaan' => $permintaan
                ];

                $data[$jenisBenang] = [
                    'items' => $groupedItems,
                    'grand_total' => $grandTotal
                ];
            }
        }

        return $data;
    }

    // private function getAksesorisDataByPeriod($period)
    // {
    //     // Define aksesoris mapping
    //     $aksesorisMapping = [
    //         'hangtag' => 'HANTAG',
    //         'hanger' => 'HANGER',
    //         'plastik' => 'PLASTIK SATUAN',
    //         'pack' => 'PLASTIK LUSINAN',
    //         'struk' => 'STRUK',
    //         'penjepit' => 'PENJEPIT'
    //     ];

    //     // Define aksesoris yang menampilkan kolom KG
    //     $aksesorisWithKg = ['hanger', 'plastik', 'pack', 'struk', 'penjepit'];

    //     // PERBAIKAN: Define aksesoris yang tidak perlu di-group (menampilkan semua variasi)
    //     $showAllVariations = ['struk']; // Tambahkan 'struk' untuk menampilkan semua variasi

    //     $aksesorisData = [];

    //     foreach ($aksesorisMapping as $key => $bomItemName) {
    //         // Handling khusus untuk penjepit
    //         if ($key === 'penjepit') {
    //             $data = $this->getPenjepitData($period);
    //         } elseif ($key === 'struk') {
    //             $query = DB::table('t_mnf_mps')
    //                 ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
    //                 ->where('t_mnf_mps.period_month', $period)
    //                 ->where('t_mnf_mps_items.kebutuhan', '>', 0)
    //                 ->where('t_mnf_mps_items.struk', '>', 0);

    //             // MODIFIKASI: Join conditional untuk semua kategori termasuk PARKER
    //             $query = $query->join('m_product', function ($join) {
    //                 $join->on(DB::raw("CASE 
    //                     WHEN t_mnf_mps_items.category = 'PARKER' 
    //                         AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
    //                     THEN CONCAT(
    //                         SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
    //                         'A',
    //                         SUBSTRING(t_mnf_mps_items.artikel, 5)
    //                     )
    //                     ELSE t_mnf_mps_items.artikel 
    //                 END"), '=', 'm_product.name');
    //             });

    //             $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
    //                 ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
    //                 ->where('m_bom_items.name', $bomItemName);

    //             // PERBAIKAN: Select dengan perhitungan khusus berdasarkan kategori dan pola artikel
    //             $data = $query->select([
    //                 't_mnf_mps_items.artikel',
    //                 't_mnf_mps_items.kebutuhan',
    //                 't_mnf_mps_items.category',
    //                 't_mnf_mps_items.jenis_benang',
    //                 'm_bom_items.type_name as aksesoris_name',
    //                 'm_bom_items.size as aksesoris_size',
    //                 'm_bom_items.quantity as quantity_per_unit',
    //                 'm_bom_items.uom',
    //                 // PERBAIKAN UTAMA: Perhitungan berdasarkan kategori dan pola artikel
    //                 DB::raw("CASE 
    //                     WHEN t_mnf_mps_items.category = 'PARKER' 
    //                         AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
    //                     THEN (t_mnf_mps_items.kebutuhan * 12 * 3)  -- Kombinasi 3 artikel
    //                     ELSE (t_mnf_mps_items.kebutuhan * 12)      -- Artikel biasa atau non-PARKER
    //                 END as total_kebutuhan")
    //             ])
    //             ->get();

    //         } else {
    //             // MODIFIKASI: Query berbeda untuk PARKER vs kategori lainnya
    //             if ($key === 'hangtag' || $key === 'hanger' || $key === 'plastik' || $key === 'pack') {
    //                 // Query dasar
    //                 $query = DB::table('t_mnf_mps')
    //                     ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

    //                 // Join conditional untuk kategori PARKER
    //                 $query = $query->join('m_product', function ($join) {
    //                     $join->on(DB::raw("CASE 
    //                     WHEN t_mnf_mps_items.category = 'PARKER' 
    //                         AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
    //                     THEN CONCAT(
    //                         SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
    //                         'A',
    //                         SUBSTRING(t_mnf_mps_items.artikel, 5)
    //                     )
    //                     ELSE t_mnf_mps_items.artikel 
    //                 END"), '=', 'm_product.name');
    //                 });

    //                 $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
    //                     ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
    //                     ->where('t_mnf_mps.period_month', $period)
    //                     ->where('m_bom_items.name', $bomItemName)
    //                     ->where('t_mnf_mps_items.kebutuhan', '>', 0);

    //                 // PERBAIKAN: Pisahkan query untuk PARKER dan non-PARKER
    //                 $parkerData = clone $query;
    //                 $nonParkerData = clone $query;

    //                 // Query untuk kategori PARKER (perhitungan normal)
    //                 $parkerResults = $parkerData->where('t_mnf_mps_items.category', 'PARKER')
    //                     ->select([
    //                         't_mnf_mps_items.artikel',
    //                         't_mnf_mps_items.kebutuhan',
    //                         't_mnf_mps_items.category',
    //                         't_mnf_mps_items.jenis_benang',
    //                         'm_bom_items.type_name as aksesoris_name',
    //                         'm_bom_items.size as aksesoris_size',
    //                         'm_bom_items.quantity as quantity_per_unit',
    //                         'm_bom_items.uom',
    //                         DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan')
    //                     ])
    //                     ->get();

    //                 // Query untuk kategori selain PARKER dengan grouping
    //                 $nonParkerResults = $nonParkerData->where('t_mnf_mps_items.category', '!=', 'PARKER')
    //                     ->select([
    //                         't_mnf_mps_items.artikel',
    //                         DB::raw('MAX(t_mnf_mps_items.kebutuhan) as kebutuhan'),
    //                         't_mnf_mps_items.category',
    //                         DB::raw('GROUP_CONCAT(DISTINCT t_mnf_mps_items.jenis_benang) as jenis_benang'),
    //                         'm_bom_items.type_name as aksesoris_name',
    //                         'm_bom_items.size as aksesoris_size',
    //                         'm_bom_items.quantity as quantity_per_unit',
    //                         'm_bom_items.uom',
    //                         DB::raw('(MAX(t_mnf_mps_items.kebutuhan) * m_bom_items.quantity) as total_kebutuhan')
    //                     ])
    //                     ->groupBy([
    //                         't_mnf_mps_items.artikel',
    //                         't_mnf_mps_items.category',
    //                         'm_bom_items.type_name',
    //                         'm_bom_items.size',
    //                         'm_bom_items.quantity',
    //                         'm_bom_items.uom'
    //                     ])
    //                     ->get();

    //                 // Gabungkan hasil dari kedua query
    //                 $data = $parkerResults->merge($nonParkerResults);
    //             } else {
    //                 // Query original untuk aksesoris lainnya
    //                 $query = DB::table('t_mnf_mps')
    //                     ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

    //                 // Join conditional untuk kategori PARKER
    //                 $query = $query->join('m_product', function ($join) {
    //                     $join->on(DB::raw("CASE 
    //                     WHEN t_mnf_mps_items.category = 'PARKER' 
    //                         AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
    //                     THEN CONCAT(
    //                         SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
    //                         'A',
    //                         SUBSTRING(t_mnf_mps_items.artikel, 5)
    //                     )
    //                     ELSE t_mnf_mps_items.artikel 
    //                 END"), '=', 'm_product.name');
    //                 });

    //                 $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
    //                     ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
    //                     ->where('t_mnf_mps.period_month', $period)
    //                     ->where('m_bom_items.name', $bomItemName)
    //                     ->where('t_mnf_mps_items.kebutuhan', '>', 0);

    //                 $data = $query->select([
    //                     't_mnf_mps_items.artikel',
    //                     't_mnf_mps_items.kebutuhan',
    //                     't_mnf_mps_items.category',
    //                     't_mnf_mps_items.jenis_benang',
    //                     'm_bom_items.type_name as aksesoris_name',
    //                     'm_bom_items.size as aksesoris_size',
    //                     'm_bom_items.quantity as quantity_per_unit',
    //                     'm_bom_items.uom',
    //                     DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan')
    //                 ])
    //                     ->get();
    //             }
    //         }

    //         if ($data->isNotEmpty()) {
    //             // PERBAIKAN: Untuk aksesoris yang menampilkan semua variasi
    //             if (in_array($key, $showAllVariations)) {
    //                 // Group by kombinasi size + artikel + jenis_benang untuk menampilkan semua variasi
    //                 if (in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN', 'STRUK'])) {
    //                     $groupedData = $data->groupBy(['aksesoris_size', 'artikel', 'jenis_benang']);
    //                 } elseif ($key === 'penjepit') {
    //                     $groupedData = $data->groupBy(['category', 'artikel', 'jenis_benang']);
    //                 } else {
    //                     $groupedData = $data->groupBy(['aksesoris_name', 'artikel', 'jenis_benang']);
    //                 }
    //             } else {
    //                 // Grouping normal untuk aksesoris lain
    //                 if (in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN'])) {
    //                     $groupedData = $data->groupBy('aksesoris_size');
    //                 } elseif ($key === 'penjepit') {
    //                     $groupedData = $data->groupBy('category');
    //                 } else {
    //                     $groupedData = $data->groupBy('aksesoris_name');
    //                 }
    //             }

    //             $subtotals = [];
    //             $grandTotal = [
    //                 'kebutuhan_artikel' => 0,
    //                 'total_kebutuhan' => 0
    //             ];

    //             // PERBAIKAN: Perhitungan subtotal berbeda untuk show_all_variations
    //             if (in_array($key, $showAllVariations)) {
    //                 // Perhitungan untuk aksesoris dengan show_all_variations (seperti STRUK)
    //                 foreach ($groupedData as $primaryKey => $primaryGroup) {
    //                     foreach ($primaryGroup as $secondaryKey => $secondaryGroup) {
    //                         foreach ($secondaryGroup as $tertiaryKey => $items) {
    //                             $combinedKey = $primaryKey . '.' . $secondaryKey . '.' . $tertiaryKey;

    //                             // PERBAIKAN: Untuk STRUK, gunakan sum langsung karena sudah dikalikan 12
    //                             $subtotal = [
    //                                 'kebutuhan_artikel' => $items->sum('kebutuhan'),
    //                                 'total_kebutuhan' => $items->sum('total_kebutuhan') // Sudah dikalikan 12 di query
    //                             ];

    //                             $subtotals[$combinedKey] = $subtotal;

    //                             $grandTotal['kebutuhan_artikel'] += $subtotal['kebutuhan_artikel'];
    //                             $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
    //                         }
    //                     }
    //                 }
    //             } else {
    //                 // Perhitungan normal untuk aksesoris lain
    //                 foreach ($groupedData as $identifier => $items) {
    //                     $subtotal = [
    //                         'kebutuhan_artikel' => $items->sum('kebutuhan'),
    //                         'total_kebutuhan' => $items->sum('total_kebutuhan')
    //                     ];

    //                     $subtotals[$identifier] = $subtotal;

    //                     $grandTotal['kebutuhan_artikel'] += $subtotal['kebutuhan_artikel'];
    //                     $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
    //                 }
    //             }

    //             $aksesorisData[$key] = [
    //                 'name' => ucfirst($key),
    //                 'bom_name' => $bomItemName,
    //                 'items' => $groupedData,
    //                 'subtotals' => $subtotals,
    //                 'grand_total' => $grandTotal,
    //                 'use_size' => in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN', 'STRUK']),
    //                 'use_category' => ($key === 'penjepit'),
    //                 'show_kg_column' => in_array($key, $aksesorisWithKg),
    //                 'show_all_variations' => in_array($key, $showAllVariations) // PERBAIKAN: Dinamis berdasarkan array
    //             ];
    //         }
    //     }

    //     return $aksesorisData;
    // }

    // private function calculateSpandexKaretData($period)
    // {
    //     $data = [];

    //     // Define spandex and karet types with grouping conditions
    //     $spandexKaretTypes = [
    //         'SPANDEX HITAM (CHARMOR NILON)' => [
    //             'warna' => 'HITAM',
    //             'type' => 'spandex_nilon',
    //             'conditions' => [
    //                 'category' => 'MY FOOT',
    //                 'artikel_like' => 'MT%'
    //             ]
    //         ],
    //         'SPANDEX PUTIH (CHARMOR NILON)' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'spandex_nilon',
    //             'conditions' => [
    //                 'category' => 'MY FOOT',
    //                 'artikel_like' => 'MT%'
    //             ]
    //         ],
    //         'SPANDEX HITAM ROTTO' => [
    //             'warna' => 'HITAM',
    //             'type' => 'spandex_rotto',
    //             'conditions' => [
    //                 'category' => 'ISOCK',
    //                 'artikel_like' => 'IS%'
    //             ]
    //         ],
    //         'SPANDEX PUTIH ROTTO' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'spandex_rotto',
    //             'conditions' => [
    //                 'category' => 'ISOCK',
    //                 'artikel_like' => 'IS%'
    //             ]
    //         ],
    //         'SPANDEX HITAM (CHARMOR)' => [
    //             'warna' => 'HITAM',
    //             'type' => 'spandex_charmor',
    //             'conditions' => [
    //                 'not_in_categories' => ['MY FOOT', 'ISOCK']
    //             ]
    //         ],
    //         'SPANDEX PUTIH(CHARMOR)' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'spandex_charmor',
    //             'conditions' => [
    //                 'not_in_categories' => ['MY FOOT', 'ISOCK']
    //             ]
    //         ],
    //         'KARET HITAM' => [
    //             'warna' => 'HITAM',
    //             'type' => 'karet',
    //             'conditions' => []
    //         ],
    //         'KARET PUTIH' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'karet',
    //             'conditions' => []
    //         ]
    //     ];

    //     foreach ($spandexKaretTypes as $jenisBenang => $config) {
    //         $kebutuhan = 0;
    //         $minStock = 0;
    //         $stockSupplier = 0;
    //         $stockGudangInduk = 0;

    //         // Build base query
    //         $query = DB::table('t_mnf_mps')
    //             ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
    //             ->where('t_mnf_mps.period_month', $period);

    //         // PERUBAHAN UTAMA: Tambah kondisi khusus untuk PARKER
    //         if ($config['type'] == 'spandex_nilon') {
    //             $query->where('t_mnf_mps_items.category', $config['conditions']['category'])
    //                 ->where('t_mnf_mps_items.artikel', 'like', $config['conditions']['artikel_like'])
    //                 ->where('t_mnf_mps_items.benang_warna', $config['warna']);

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
    //         } elseif ($config['type'] == 'spandex_rotto') {
    //             $query->where('t_mnf_mps_items.category', $config['conditions']['category'])
    //                 ->where('t_mnf_mps_items.artikel', 'like', $config['conditions']['artikel_like'])
    //                 ->where('t_mnf_mps_items.benang_warna', $config['warna']);

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
    //         } elseif ($config['type'] == 'spandex_charmor') {
    //             // PERUBAHAN: Tambah kondisi khusus untuk PARKER
    //             $query->where(function ($q) use ($config) {
    //                 // Kondisi normal (bukan PARKER)
    //                 $q->where(function ($subQ) use ($config) {
    //                     $subQ->whereNotIn('t_mnf_mps_items.category', $config['conditions']['not_in_categories'])
    //                         ->where('t_mnf_mps_items.benang_warna', $config['warna']);
    //                 });

    //                 // KONDISI BARU: Kondisi khusus untuk PARKER
    //                 if ($config['warna'] == 'PUTIH') {
    //                     $q->orWhere(function ($subQ) {
    //                         $subQ->where('t_mnf_mps_items.category', 'PARKER')
    //                             ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
    //                     });
    //                 }
    //             });

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");

    //             // Set minimum stock for CHARMOR
    //             $minStock = $config['warna'] == 'HITAM' ? 200 : 300;
    //         } elseif ($config['type'] == 'karet') {
    //             // PERUBAHAN: Tambah kondisi khusus untuk PARKER pada KARET
    //             $query->where(function ($q) use ($config) {
    //                 // Kondisi normal
    //                 $q->where('t_mnf_mps_items.benang_warna', $config['warna']);

    //                 // KONDISI BARU: Kondisi khusus untuk PARKER
    //                 if ($config['warna'] == 'PUTIH') {
    //                     $q->orWhere(function ($subQ) {
    //                         $subQ->where('t_mnf_mps_items.category', 'PARKER')
    //                             ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
    //                     });
    //                 }
    //             });

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'krt_htm' : 'krt_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");

    //             // Set minimum stock for karet
    //             $minStock = 100;
    //         }

    //         // Only add if there's actual requirement
    //         if ($kebutuhan > 0 || $minStock > 0) {
    //             $totalKebutuhan = $kebutuhan + $minStock;
    //             $permintaan = $totalKebutuhan - $stockSupplier - $stockGudangInduk;

    //             // Create item structure
    //             $item = (object) [
    //                 'jenis_benang' => $jenisBenang,
    //                 'benang_warna' => $config['warna'],
    //                 'kebutuhan' => $kebutuhan,
    //                 'min_stock' => $minStock,
    //                 'stock_gudang_induk' => $stockGudangInduk,
    //                 'total_kebutuhan' => $totalKebutuhan,
    //                 'stock_supplier' => $stockSupplier,
    //                 'permintaan' => $permintaan
    //             ];

    //             $groupedItems = collect([$config['warna'] => collect([$item])]);

    //             $grandTotal = [
    //                 'kebutuhan' => $kebutuhan,
    //                 'min_stock' => $minStock,
    //                 'stock_gudang_induk' => $stockGudangInduk,
    //                 'total_kebutuhan' => $totalKebutuhan,
    //                 'stock_supplier' => $stockSupplier,
    //                 'permintaan' => $permintaan
    //             ];

    //             $data[$jenisBenang] = [
    //                 'items' => $groupedItems,
    //                 'grand_total' => $grandTotal
    //             ];
    //         }
    //     }

    //     return $data;
    // }

    // private function getRegularYarnData($period)
    // {
    //     $data = [];

    //     // Get all jenis_benang (excluding spandex and karet for now)
    //     $jenisBenangList = DB::table('t_mnf_mps')
    //         ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
    //         ->where('t_mnf_mps.period_month', $period)
    //         ->select('t_mnf_mps_items.jenis_benang')
    //         ->distinct()
    //         ->whereNotIn('t_mnf_mps_items.jenis_benang', [
    //             'SPANDEX HITAM (CHARMOR NILON)',
    //             'SPANDEX PUTIH (CHARMOR NILON)',
    //             'SPANDEX HITAM ROTTO',
    //             'SPANDEX PUTIH ROTTO',
    //             'SPANDEX HITAM (CHARMOR)',
    //             'SPANDEX PUTIH(CHARMOR)',
    //             'KARET HITAM',
    //             'KARET PUTIH'
    //         ])
    //         ->pluck('jenis_benang')
    //         ->filter();

    //     foreach ($jenisBenangList as $jenisBenang) {
    //         // PERUBAHAN: Get INDIVIDUAL items by jenis_benang AND benang_warna WHERE benang_berat > 0
    //         $items = DB::table('t_mnf_mps')
    //             ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
    //             ->where('t_mnf_mps.period_month', $period)
    //             ->where('t_mnf_mps_items.jenis_benang', $jenisBenang)
    //             ->where('t_mnf_mps_items.benang_berat', '>', 0)
    //             ->select([
    //                 't_mnf_mps_items.artikel', // TAMBAHAN: artikel untuk identifikasi
    //                 't_mnf_mps_items.jenis_benang',
    //                 't_mnf_mps_items.benang_warna',
    //                 't_mnf_mps_items.benang_berat as kebutuhan', // PERUBAHAN: langsung ambil benang_berat tanpa SUM
    //                 't_mnf_mps_items.min_stock',
    //                 DB::raw('0 as stock_gudang_induk'),
    //                 DB::raw('(t_mnf_mps_items.benang_berat + t_mnf_mps_items.min_stock - 0) as total_kebutuhan'),
    //                 DB::raw('0 as stock_supplier'),
    //                 DB::raw('((t_mnf_mps_items.benang_berat + t_mnf_mps_items.min_stock - 0) - 0 - 0) as permintaan')
    //             ])
    //             // PERUBAHAN: Hapus groupBy untuk menampilkan data individual
    //             ->orderBy('t_mnf_mps_items.benang_warna')
    //             ->orderBy('t_mnf_mps_items.artikel')
    //             ->get();

    //         if ($items->isEmpty()) {
    //             continue;
    //         }

    //         $groupedItems = $items->groupBy('benang_warna');

    //         // PERUBAHAN: Hitung grand total dari individual items
    //         $grandTotal = [
    //             'kebutuhan' => $items->sum('kebutuhan'),
    //             'min_stock' => $items->sum('min_stock'),
    //             'stock_gudang_induk' => 0,
    //             'total_kebutuhan' => $items->sum('total_kebutuhan'),
    //             'stock_supplier' => 0,
    //             'permintaan' => $items->sum('total_kebutuhan') - 0 - 0
    //         ];

    //         $data[$jenisBenang] = [
    //             'items' => $groupedItems,
    //             'grand_total' => $grandTotal
    //         ];
    //     }

    //     return $data;
    // }

    public function exportExcel(Request $request)
    {
        // Debug: Log semua input yang diterima
        Log::info('Export Excel Request Data:', [
            'all_inputs' => $request->all(),
            'period_month' => $request->input('period_month'),
            'export_type' => $request->input('export_type'),
            'method' => $request->method(),
            'url' => $request->fullUrl()
        ]);

        $selectedPeriod = $request->input('period_month');
        $exportType = $request->input('export_type', 'all');

        if (!$selectedPeriod) {
            // Debug: Log error detail
            Log::error('Export Excel: Period not found', [
                'request_data' => $request->all(),
                'period_from_input' => $request->input('period_month'),
                'period_from_query' => $request->query('period_month'),
                'all_inputs' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Please select a period. Period received: ' . ($selectedPeriod ?? 'NULL'));
        }

        try {
            // Get data yang sama seperti report
            $mpsData = $this->getMpsDataByPeriod($selectedPeriod);
            $kebutuhanData = $this->getKebutuhanDataByPeriod($selectedPeriod);
            $aksesorisData = $this->getAksesorisDataByPeriod($selectedPeriod);

            $categories = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $selectedPeriod)
                ->select('t_mnf_mps_items.category')
                ->distinct()
                ->pluck('category')
                ->filter();

            $filename = 'MPS_Report_' . $selectedPeriod . '_' . date('YmdHis') . '.xlsx';

            Log::info('Export Excel Success:', [
                'filename' => $filename,
                'period' => $selectedPeriod,
                'export_type' => $exportType
            ]);

            return Excel::download(new MpsReportExport($mpsData, $kebutuhanData, $aksesorisData, $categories, $selectedPeriod, $exportType), $filename);
        } catch (\Exception $e) {
            Log::error('Export Excel Error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'period' => $selectedPeriod,
                'type' => $exportType
            ]);

            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        // Debug: Log semua input yang diterima
        Log::info('Export PDF Request Data:', [
            'all_inputs' => $request->all(),
            'period_month' => $request->input('period_month'),
            'export_type' => $request->input('export_type'),
            'method' => $request->method(),
            'url' => $request->fullUrl()
        ]);

        $selectedPeriod = $request->input('period_month');
        $exportType = $request->input('export_type', 'all');

        if (!$selectedPeriod) {
            // Debug: Log error detail
            Log::error('Export PDF: Period not found', [
                'request_data' => $request->all(),
                'period_from_input' => $request->input('period_month'),
                'period_from_query' => $request->query('period_month'),
                'all_inputs' => $request->all()
            ]);

            return redirect()->back()->with('error', 'Please select a period. Period received: ' . ($selectedPeriod ?? 'NULL'));
        }

        try {
            // Get data yang sama seperti report
            $mpsData = $this->getMpsDataByPeriod($selectedPeriod);
            $kebutuhanData = $this->getKebutuhanDataByPeriod($selectedPeriod);
            $aksesorisData = $this->getAksesorisDataByPeriod($selectedPeriod);

            $categories = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $selectedPeriod)
                ->select('t_mnf_mps_items.category')
                ->distinct()
                ->pluck('category')
                ->filter();

            // Process data for PDF
            $data = [
                'mpsData' => $mpsData,
                'kebutuhanData' => $kebutuhanData,
                'aksesorisData' => $aksesorisData,
                'categories' => $categories,
                'selectedPeriod' => $selectedPeriod,
                'exportType' => $exportType,
                'periodFormatted' => \Carbon\Carbon::createFromFormat('Y-m', $selectedPeriod)->format('F Y')
            ];

            // Generate PDF
            $pdf = Pdf::loadView('mps::report.pdf', $data)
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'defaultFont' => 'sans-serif',
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                    'dpi' => 150,
                    'defaultPaperSize' => 'a4',
                ]);

            $filename = 'MPS_Report_' . $selectedPeriod . '_' . date('YmdHis') . '.pdf';

            Log::info('Export PDF Success:', [
                'filename' => $filename,
                'period' => $selectedPeriod,
                'export_type' => $exportType
            ]);

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Export PDF Error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'period' => $selectedPeriod,
                'type' => $exportType
            ]);

            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    // Method alternatif jika diperlukan
    public function exportExcelAlternative($period, $type = 'all')
    {
        // Route alternative: /export-excel/{period}/{type?}
        if (!$period) {
            return redirect()->back()->with('error', 'Please select a period');
        }

        $selectedPeriod = $period;
        $exportType = $type;

        try {
            $mpsData = $this->getMpsDataByPeriod($selectedPeriod);
            $kebutuhanData = $this->getKebutuhanDataByPeriod($selectedPeriod);
            $aksesorisData = $this->getAksesorisDataByPeriod($selectedPeriod);

            $categories = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $selectedPeriod)
                ->select('t_mnf_mps_items.category')
                ->distinct()
                ->pluck('category')
                ->filter();

            $filename = 'MPS_Report_' . $selectedPeriod . '_' . date('YmdHis') . '.xlsx';

            return Excel::download(new MpsReportExport($mpsData, $kebutuhanData, $aksesorisData, $categories, $selectedPeriod, $exportType), $filename);
        } catch (\Exception $e) {
            Log::error('Export Excel Alternative Error:', [
                'error' => $e->getMessage(),
                'period' => $selectedPeriod,
                'type' => $exportType
            ]);

            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('mps::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('mps::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('mps::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
