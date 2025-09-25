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

        // Pisahkan kebutuhan benang offline dan online
        $kebutuhanData = $this->getKebutuhanDataByPeriod($selectedPeriod, 'offline');
        $kebutuhanOnlineData = $this->getKebutuhanDataByPeriod($selectedPeriod, 'online');

        // MODIFIKASI: Pisahkan aksesoris offline dan online
        $aksesorisData = $this->getAksesorisDataByPeriod($selectedPeriod, 'offline');
        $aksesorisOnlineData = $this->getAksesorisDataByPeriod($selectedPeriod, 'online');

        // Get categories for tabs
        $categories = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $selectedPeriod)
            ->select('t_mnf_mps_items.category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('mps::report.report', compact(
            'mpsData',
            'kebutuhanData',
            'kebutuhanOnlineData',
            'aksesorisData',
            'aksesorisOnlineData', // TAMBAHAN BARU
            'categories',
            'selectedPeriod'
        ));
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

    private function getKebutuhanDataByPeriod($period, $type = 'offline')
    {
        $data = [];

        // First, get regular yarn data (existing logic)
        $regularYarnData = $this->getRegularYarnData($period, $type);

        // Then, calculate spandex and karet data
        $spandexKaretData = $this->calculateSpandexKaretData($period, $type);

        // Merge both datasets
        $data = array_merge($regularYarnData, $spandexKaretData);

        return $data;
    }

    // NEW METHOD: Get regular yarn data (existing logic separated)
    private function getRegularYarnData($period, $type = 'offline')
    {
        $data = [];

        // TAMBAHAN BARU: Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        // Base query untuk mendapatkan jenis_benang
        $jenisBenangQuery = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $period)
            ->whereNotIn('t_mnf_mps_items.jenis_benang', [
                'SPANDEX HITAM (CHARMOR NILON)',
                'SPANDEX PUTIH (CHARMOR NILON)',
                'SPANDEX HITAM ROTTO',
                'SPANDEX PUTIH ROTTO',
                'SPANDEX HITAM (CHARMOR)',
                'SPANDEX PUTIH(CHARMOR)',
                'KARET HITAM',
                'KARET PUTIH'
            ]);

        // TAMBAHAN BARU: Filter berdasarkan type
        if ($type === 'online') {
            $jenisBenangQuery->whereIn('t_mnf_mps_items.category', $onlineCategories);
        } else {
            $jenisBenangQuery->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
        }

        $jenisBenangList = $jenisBenangQuery->select('t_mnf_mps_items.jenis_benang')
            ->distinct()
            ->pluck('jenis_benang')
            ->filter();

        foreach ($jenisBenangList as $jenisBenang) {
            // Base query untuk items dengan join ke m_yarn_min_stocks
            $itemsQuery = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->leftJoin('m_yarn_min_stocks', function ($join) {
                    $join->on('t_mnf_mps_items.benang_warna', '=', 'm_yarn_min_stocks.color')
                        ->on('t_mnf_mps_items.jenis_benang', '=', 'm_yarn_min_stocks.name')
                        ->where('m_yarn_min_stocks.is_active', 1);
                })
                ->where('t_mnf_mps.period_month', $period)
                ->where('t_mnf_mps_items.jenis_benang', $jenisBenang)
                ->where('t_mnf_mps_items.benang_berat', '>', 0);

            // TAMBAHAN BARU: Filter berdasarkan type
            if ($type === 'online') {
                $itemsQuery->whereIn('t_mnf_mps_items.category', $onlineCategories);
            } else {
                $itemsQuery->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
            }

            $items = $itemsQuery->select([
                't_mnf_mps_items.artikel',
                't_mnf_mps_items.jenis_benang',
                't_mnf_mps_items.benang_warna',
                't_mnf_mps_items.benang_berat as kebutuhan',
                // PERUBAHAN: Ambil semua field dari m_yarn_min_stocks
                DB::raw('COALESCE(m_yarn_min_stocks.min_stock, 0) as min_stock'),
                DB::raw('COALESCE(m_yarn_min_stocks.stock_gudang_induk, 0) as stock_gudang_induk'),
                DB::raw('COALESCE(m_yarn_min_stocks.stock_supplier, 0) as stock_supplier'),
                // PERUBAHAN: Update formula perhitungan
                DB::raw('(t_mnf_mps_items.benang_berat + COALESCE(m_yarn_min_stocks.min_stock, 0)) as total_kebutuhan'),
                DB::raw('((t_mnf_mps_items.benang_berat + COALESCE(m_yarn_min_stocks.min_stock, 0)) - COALESCE(m_yarn_min_stocks.stock_supplier, 0) - COALESCE(m_yarn_min_stocks.stock_gudang_induk, 0)) as permintaan'),
                // TAMBAHAN: ID untuk keperluan update
                'm_yarn_min_stocks.id as min_stock_id'
            ])
                ->orderBy('t_mnf_mps_items.benang_warna')
                ->orderBy('t_mnf_mps_items.artikel')
                ->get();

            if ($items->isEmpty()) {
                continue;
            }

            $groupedItems = $items->groupBy('benang_warna');

            // MODIFIKASI: Hitung subtotal per warna dengan benar
            $subtotals = [];
            foreach ($groupedItems as $warna => $warnaItems) {
                // PERBAIKAN: Ambil nilai dari m_yarn_min_stocks, bukan sum dari items
                $firstItem = $warnaItems->first();
                $subtotals[$warna] = [
                    'kebutuhan' => $warnaItems->sum('kebutuhan'),
                    'min_stock' => $firstItem->min_stock, // PERBAIKAN: Nilai dari master data
                    'stock_gudang_induk' => $firstItem->stock_gudang_induk, // PERBAIKAN: Nilai dari master data  
                    'stock_supplier' => $firstItem->stock_supplier, // PERBAIKAN: Nilai dari master data
                    'total_kebutuhan' => $warnaItems->sum('kebutuhan') + $firstItem->min_stock,
                    'permintaan' => ($warnaItems->sum('kebutuhan') + $firstItem->min_stock) - $firstItem->stock_supplier - $firstItem->stock_gudang_induk
                ];
            }

            // MODIFIKASI: Hitung grand total dengan nilai yang benar
            $grandTotal = [
                'kebutuhan' => $items->sum('kebutuhan'),
                'min_stock' => 0, // Will be calculated below
                'stock_gudang_induk' => 0, // Will be calculated below
                'stock_supplier' => 0, // Will be calculated below
                'total_kebutuhan' => 0, // Will be calculated below
                'permintaan' => 0 // Will be calculated below
            ];

            // PERBAIKAN: Grand total berdasarkan subtotal yang sudah benar
            foreach ($subtotals as $subtotal) {
                $grandTotal['min_stock'] += $subtotal['min_stock'];
                $grandTotal['stock_gudang_induk'] += $subtotal['stock_gudang_induk'];
                $grandTotal['stock_supplier'] += $subtotal['stock_supplier'];
                $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
                $grandTotal['permintaan'] += $subtotal['permintaan'];
            }

            $data[$jenisBenang] = [
                'items' => $groupedItems,
                'subtotals' => $subtotals,
                'grand_total' => $grandTotal
            ];
        }

        return $data;
    }

    // NEW METHOD: Calculate Spandex and Karet requirements
    private function calculateSpandexKaretData($period, $type = 'offline')
    {
        $data = [];

        // TAMBAHAN BARU: Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        // Define spandex and karet types with grouping conditions
        $spandexKaretTypes = [
            'SPANDEX HITAM ROTTO' => [
                'warna' => 'HITAM',
                'type' => 'spandex_rotto',
                'conditions' => [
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
            'SPANDEX HITAM (CHARMOR)' => [
                'warna' => 'HITAM',
                'type' => 'spandex_charmor',
                'conditions' => [
                    'not_in_categories' => ['ISOCK']
                ]
            ],
            'SPANDEX PUTIH(CHARMOR)' => [
                'warna' => 'PUTIH',
                'type' => 'spandex_charmor',
                'conditions' => [
                    'not_in_categories' => ['ISOCK']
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
            $minStockId = null;
            $stockSupplier = 0;
            $stockGudangInduk = 0;

            // Build base query
            $query = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                ->where('t_mnf_mps.period_month', $period);

            // TAMBAHAN BARU: Filter berdasarkan type (online/offline)
            if ($type === 'online') {
                $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
            } else {
                $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
            }

            if ($config['type'] == 'spandex_nilon') {
                // ... existing logic untuk spandex_nilon
                $query->where('t_mnf_mps_items.category', $config['conditions']['category'])
                    ->where('t_mnf_mps_items.artikel', 'like', $config['conditions']['artikel_like'])
                    ->where('t_mnf_mps_items.benang_warna', $config['warna']);

                $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
            } elseif ($config['type'] == 'spandex_rotto') {
                // ... existing logic untuk spandex_rotto
                $query->where(function ($mainQ) use ($config) {
                    $mainQ->where(function ($isockQ) use ($config) {
                        $isockQ->where('t_mnf_mps_items.category', 'ISOCK')
                            ->where('t_mnf_mps_items.artikel', 'like', 'IS%');
                    });

                    $mainQ->orWhere(function ($muslimQ) use ($config) {
                        $muslimQ->where('t_mnf_mps_items.category', 'ISOCK MUSLIM')
                            ->where('t_mnf_mps_items.artikel', 'like', 'IMJ%');
                    });
                });

                $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
            } elseif ($config['type'] == 'spandex_charmor') {
                // ... existing logic untuk spandex_charmor
                $allowedCategories = $type === 'online'
                    ? ['HAWRA', 'FATIYA', 'SALMA']
                    : ['WALTON', 'NAYLA'];

                $query->where(function ($mainQ) use ($config, $allowedCategories, $type) {
                    $mainQ->where(function ($allowedQ) use ($config, $allowedCategories) {
                        $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories);
                    });

                    if ($type === 'offline') {
                        $mainQ->orWhere(function ($myfootQ) use ($config) {
                            $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
                                ->where('t_mnf_mps_items.artikel', 'not like', 'MT%')
                                ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                        });

                        if ($config['warna'] == 'PUTIH') {
                            $mainQ->orWhere(function ($parkerQ) {
                                $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                    ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
                            });
                        }
                        if ($config['warna'] == 'HITAM') {
                            $mainQ->orWhere(function ($parkerQ) {
                                $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                    ->whereIn('t_mnf_mps_items.benang_warna', ['HITAM']);
                            });
                        }
                    }
                });

                $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
            } elseif ($config['type'] == 'karet') {
                // ... existing logic untuk karet
                if ($type === 'online') {
                    $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
                } else {
                    $allowedCategories = ['WALTON', 'NAYLA', 'ISOCK', 'ISOCK MUSLIM'];

                    $query->where(function ($mainQ) use ($config, $allowedCategories) {
                        $mainQ->where(function ($allowedQ) use ($config, $allowedCategories) {
                            $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories);
                        });

                        $mainQ->orWhere(function ($myfootQ) use ($config) {
                            $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
                                ->where('t_mnf_mps_items.benang_warna', $config['warna']);
                        });

                        if ($config['warna'] == 'PUTIH') {
                            $mainQ->orWhere(function ($parkerQ) {
                                $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                    ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
                            });
                        }
                        if ($config['warna'] == 'HITAM') {
                            $mainQ->orWhere(function ($parkerQ) {
                                $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                    ->whereIn('t_mnf_mps_items.benang_warna', ['HITAM']);
                            });
                        }
                    });
                }

                $columnToSum = $config['warna'] == 'HITAM' ? 'krt_htm' : 'krt_pth';
                $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
            }

            // PERUBAHAN: Dapatkan semua data dari tabel m_yarn_min_stocks
            $minStockData = DB::table('m_yarn_min_stocks')
                ->where('name', $jenisBenang)
                ->where('color', $config['warna'])
                ->where('is_active', 1)
                ->first();

            if ($minStockData) {
                $minStock = $minStockData->min_stock;
                $stockSupplier = $minStockData->stock_supplier ?? 0;
                $stockGudangInduk = $minStockData->stock_gudang_induk ?? 0;
                $minStockId = $minStockData->id;
            } else {
                // Fallback ke nilai default jika tidak ada di tabel
                if ($config['type'] == 'spandex_charmor') {
                    $minStock = $config['warna'] == 'HITAM' ? 200 : 300;
                } elseif ($config['type'] == 'karet') {
                    $minStock = 100;
                } else {
                    $minStock = 0;
                }
                $stockSupplier = 0;
                $stockGudangInduk = 0;
            }

            // Only add if there's actual requirement
            if ($kebutuhan > 0 || $minStock > 0) {
                $totalKebutuhan = $kebutuhan + $minStock; // PERUBAHAN FORMULA
                $permintaan = $totalKebutuhan - $stockSupplier - $stockGudangInduk; // PERUBAHAN FORMULA

                // Create item structure
                $item = (object) [
                    'jenis_benang' => $jenisBenang,
                    'benang_warna' => $config['warna'],
                    'kebutuhan' => $kebutuhan,
                    'min_stock' => $minStock,
                    'min_stock_id' => $minStockId,
                    'stock_gudang_induk' => $stockGudangInduk,
                    'stock_supplier' => $stockSupplier,
                    'total_kebutuhan' => $totalKebutuhan,
                    'permintaan' => $permintaan
                ];

                $groupedItems = collect([$config['warna'] => collect([$item])]);

                $grandTotal = [
                    'kebutuhan' => $kebutuhan,
                    'min_stock' => $minStock,
                    'stock_gudang_induk' => $stockGudangInduk,
                    'stock_supplier' => $stockSupplier,
                    'total_kebutuhan' => $totalKebutuhan,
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

    public function updateMinStock(Request $request)
    {
        try {
            $request->validate([
                'yarn_name' => 'required|string',
                'yarn_color' => 'required|string',
                'field_name' => 'required|string|in:min_stock,stock_supplier,stock_gudang_induk',
                'field_value' => 'required|numeric|min:0',
                'period_month' => 'required|string' // TAMBAHAN BARU untuk recalculate
            ]);

            // Trim whitespace
            $yarnName = trim($request->yarn_name);
            $yarnColor = trim($request->yarn_color);
            $fieldName = $request->field_name;
            $fieldValue = $request->field_value;
            $periodMonth = $request->period_month;

            // Debug: Log the values
            Log::info('Update field request:', [
                'yarn_name' => $yarnName,
                'yarn_color' => $yarnColor,
                'field_name' => $fieldName,
                'field_value' => $fieldValue,
                'period_month' => $periodMonth
            ]);

            // Cek apakah record sudah ada dengan trim
            $existingRecord = DB::table('m_yarn_min_stocks')
                ->whereRaw('TRIM(name) = ?', [$yarnName])
                ->whereRaw('TRIM(color) = ?', [$yarnColor])
                ->where('is_active', 1)
                ->first();

            if ($existingRecord) {
                // Update existing record
                DB::table('m_yarn_min_stocks')
                    ->where('id', $existingRecord->id)
                    ->update([
                        $fieldName => $fieldValue,
                        'updated_by' => auth()->user()->name ?? 'System',
                        'updated_at' => now()
                    ]);
            } else {
                // Create new record with default values
                $defaultData = [
                    'name' => $yarnName,
                    'color' => $yarnColor,
                    'min_stock' => 0,
                    'stock_supplier' => 0,
                    'stock_gudang_induk' => 0,
                    'is_active' => 1,
                    'created_by' => auth()->user()->name ?? 'System',
                    'updated_by' => auth()->user()->name ?? 'System',
                    'created_at' => now(),
                    'updated_at' => now()
                ];

                // Set the specific field value
                $defaultData[$fieldName] = $fieldValue;

                DB::table('m_yarn_min_stocks')->insert($defaultData);
            }

            // TAMBAHAN BARU: Recalculate permintaan untuk warna tersebut
            $recalculatedData = $this->recalculatePermintaanForColor($periodMonth, $yarnName, $yarnColor);

            // Get field display name
            $fieldDisplayNames = [
                'min_stock' => 'Min Stock',
                'stock_supplier' => 'Stock Supplier',
                'stock_gudang_induk' => 'Stock Gudang Induk'
            ];

            return response()->json([
                'success' => true,
                'message' => $fieldDisplayNames[$fieldName] . ' berhasil diupdate',
                'new_value' => number_format($fieldValue, 2),
                'recalculated_data' => $recalculatedData // TAMBAHAN BARU
            ]);
        } catch (\Exception $e) {
            Log::error('Update field error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate data: ' . $e->getMessage()
            ], 500);
        }
    }

    // TAMBAHAN BARU: Method untuk recalculate permintaan
    private function recalculatePermintaanForColor($periodMonth, $yarnName, $yarnColor)
    {
        // Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        // Get updated min stock data
        $minStockData = DB::table('m_yarn_min_stocks')
            ->where('name', $yarnName)
            ->where('color', $yarnColor)
            ->where('is_active', 1)
            ->first();

        $minStock = $minStockData ? $minStockData->min_stock : 0;
        $stockSupplier = $minStockData ? $minStockData->stock_supplier : 0;
        $stockGudangInduk = $minStockData ? $minStockData->stock_gudang_induk : 0;

        // TAMBAHAN BARU: Check if this is spandex/karet
        $spandexKaretTypes = [
            'SPANDEX HITAM (CHARMOR NILON)',
            'SPANDEX PUTIH (CHARMOR NILON)',
            'SPANDEX HITAM ROTTO',
            'SPANDEX PUTIH ROTTO',
            'SPANDEX HITAM (CHARMOR)',
            'SPANDEX PUTIH(CHARMOR)',
            'KARET HITAM',
            'KARET PUTIH'
        ];

        $result = [];

        if (in_array($yarnName, $spandexKaretTypes)) {
            // TAMBAHAN BARU: Handle Spandex & Karet calculation
            foreach (['offline', 'online'] as $type) {
                $kebutuhan = $this->calculateSpandexKaretKebutuhan($periodMonth, $yarnName, $yarnColor, $type);

                $result[$type] = [
                    'kebutuhan' => $kebutuhan,
                    'min_stock' => $minStock,
                    'stock_supplier' => $stockSupplier,
                    'stock_gudang_induk' => $stockGudangInduk,
                    'total_kebutuhan' => $kebutuhan + $minStock,
                    'permintaan' => ($kebutuhan + $minStock) - $stockSupplier - $stockGudangInduk
                ];
            }
        } else {
            // Original logic for regular yarn
            foreach (['offline', 'online'] as $type) {
                // Base query untuk items
                $itemsQuery = DB::table('t_mnf_mps')
                    ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                    ->where('t_mnf_mps.period_month', $periodMonth)
                    ->where('t_mnf_mps_items.jenis_benang', $yarnName)
                    ->where('t_mnf_mps_items.benang_warna', $yarnColor)
                    ->where('t_mnf_mps_items.benang_berat', '>', 0);

                // Filter berdasarkan type
                if ($type === 'online') {
                    $itemsQuery->whereIn('t_mnf_mps_items.category', $onlineCategories);
                } else {
                    $itemsQuery->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
                }

                $totalKebutuhan = $itemsQuery->sum('t_mnf_mps_items.benang_berat');

                $result[$type] = [
                    'kebutuhan' => $totalKebutuhan,
                    'min_stock' => $minStock,
                    'stock_supplier' => $stockSupplier,
                    'stock_gudang_induk' => $stockGudangInduk,
                    'total_kebutuhan' => $totalKebutuhan + $minStock,
                    'permintaan' => ($totalKebutuhan + $minStock) - $stockSupplier - $stockGudangInduk
                ];
            }
        }

        return $result;
    }

    // TAMBAHAN BARU: Method untuk calculate kebutuhan spandex & karet
    private function calculateSpandexKaretKebutuhan($periodMonth, $yarnName, $yarnColor, $type)
    {
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        // Build base query
        $query = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $periodMonth);

        // Filter berdasarkan type (online/offline)
        if ($type === 'online') {
            $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
        } else {
            $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
        }

        // Apply specific conditions based on yarn type
        if (strpos($yarnName, 'SPANDEX') !== false && strpos($yarnName, 'NILON') !== false) {
            // Spandex Nilon logic
            $query->where('t_mnf_mps_items.category', 'MYFOOT')
                ->where('t_mnf_mps_items.artikel', 'like', 'MT%')
                ->where('t_mnf_mps_items.benang_warna', $yarnColor);

            $columnToSum = $yarnColor == 'HITAM' ? 'spx_htm' : 'spx_pth';
            return $query->sum("t_mnf_mps_items.{$columnToSum}");
        } elseif (strpos($yarnName, 'ROTTO') !== false) {
            // Spandex Rotto logic
            $query->where(function ($mainQ) {
                $mainQ->where(function ($isockQ) {
                    $isockQ->where('t_mnf_mps_items.category', 'ISOCK')
                        ->where('t_mnf_mps_items.artikel', 'like', 'IS%');
                });

                $mainQ->orWhere(function ($muslimQ) {
                    $muslimQ->where('t_mnf_mps_items.category', 'ISOCK MUSLIM')
                        ->where('t_mnf_mps_items.artikel', 'like', 'IMJ%');
                });
            });

            $columnToSum = $yarnColor == 'HITAM' ? 'spx_htm' : 'spx_pth';
            return $query->sum("t_mnf_mps_items.{$columnToSum}");
        } elseif (strpos($yarnName, 'SPANDEX') !== false && strpos($yarnName, 'CHARMOR') !== false) {
            // Spandex Charmor logic
            $allowedCategories = $type === 'online'
                ? ['HAWRA', 'FATIYA', 'SALMA']
                : ['WALTON', 'NAYLA'];

            $query->where(function ($mainQ) use ($yarnColor, $allowedCategories, $type) {
                $mainQ->where(function ($allowedQ) use ($allowedCategories) {
                    $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories);
                });

                if ($type === 'offline') {
                    $mainQ->orWhere(function ($myfootQ) use ($yarnColor) {
                        $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
                            ->where('t_mnf_mps_items.artikel', 'not like', 'MT%')
                            ->where('t_mnf_mps_items.benang_warna', $yarnColor);
                    });

                    if ($yarnColor == 'PUTIH') {
                        $mainQ->orWhere(function ($parkerQ) {
                            $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
                        });
                    }
                    if ($yarnColor == 'HITAM') {
                        $mainQ->orWhere(function ($parkerQ) {
                            $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                ->whereIn('t_mnf_mps_items.benang_warna', ['HITAM']);
                        });
                    }
                }
            });

            $columnToSum = $yarnColor == 'HITAM' ? 'spx_htm' : 'spx_pth';
            return $query->sum("t_mnf_mps_items.{$columnToSum}");
        } elseif (strpos($yarnName, 'KARET') !== false) {
            // Karet logic
            if ($type === 'online') {
                $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
            } else {
                $allowedCategories = ['WALTON', 'NAYLA', 'ISOCK', 'ISOCK MUSLIM'];

                $query->where(function ($mainQ) use ($yarnColor, $allowedCategories) {
                    $mainQ->where(function ($allowedQ) use ($allowedCategories) {
                        $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories);
                    });

                    $mainQ->orWhere(function ($myfootQ) use ($yarnColor) {
                        $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
                            ->where('t_mnf_mps_items.benang_warna', $yarnColor);
                    });

                    if ($yarnColor == 'PUTIH') {
                        $mainQ->orWhere(function ($parkerQ) {
                            $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
                        });
                    }
                    if ($yarnColor == 'HITAM') {
                        $mainQ->orWhere(function ($parkerQ) {
                            $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
                                ->whereIn('t_mnf_mps_items.benang_warna', ['HITAM']);
                        });
                    }
                });
            }

            $columnToSum = $yarnColor == 'HITAM' ? 'krt_htm' : 'krt_pth';
            return $query->sum("t_mnf_mps_items.{$columnToSum}");
        }

        return 0;
    }

    private function getAksesorisDataByPeriod($period, $type = 'offline')
    {
        // Define aksesoris mapping
        $aksesorisMapping = [
            'hangtag' => 'HANTAG',
            'hanger' => 'HANGER',
            'plastik' => 'PLASTIK SATUAN',
            'pack' => 'PLASTIK LUSINAN',
            'struk' => 'STRUK',
            'penjepit' => 'PENJEPIT',
            'ban' => 'BAN'  // TAMBAHAN BARU
        ];

        $aksesorisWithKg = ['hanger', 'plastik', 'pack', 'penjepit', 'ban'];  // OPSIONAL
        $showAllVariations = [];

        // TAMBAHAN BARU: Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        $aksesorisData = [];

        foreach ($aksesorisMapping as $key => $bomItemName) {
            // Handling khusus untuk penjepit
            if ($key === 'penjepit') {
                $data = $this->getPenjepitData($period, $type); // TAMBAHKAN parameter $type
            } elseif ($key === 'ban') {  // TAMBAHAN BARU
                $data = $this->getBanData($period, $type);
            } elseif ($key === 'struk') {
                // MODIFIKASI KHUSUS UNTUK STRUK
                $query = DB::table('t_mnf_mps')
                    ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
                    ->where('t_mnf_mps.period_month', $period)
                    ->where('t_mnf_mps_items.kebutuhan', '>', 0)
                    ->where('t_mnf_mps_items.struk', '>', 0);

                // TAMBAHAN BARU: Filter berdasarkan type
                if ($type === 'online') {
                    $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
                } else {
                    $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
                }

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

                // PERUBAHAN UTAMA: Ambil struk langsung dari field t_mnf_mps_items.struk dengan field tambahan
                $data = $query->select([
                    't_mnf_mps_items.artikel',
                    't_mnf_mps_items.kebutuhan',
                    't_mnf_mps_items.category',
                    't_mnf_mps_items.jenis_benang',
                    'm_bom_items.type_name as aksesoris_name',
                    'm_bom_items.size as aksesoris_size',
                    'm_bom_items.quantity as quantity_per_unit',
                    'm_bom_items.uom',
                    't_mnf_mps_items.struk as total_kebutuhan',
                    // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                    DB::raw('0 as min_stock'),
                    DB::raw('0 as stock_gudang'),
                    DB::raw('(t_mnf_mps_items.struk + 0 - 0) as total_final')
                ])
                    ->get();
            } else {
                // MODIFIKASI: Query berbeda untuk PARKER vs kategori lainnya
                if ($key === 'hangtag' || $key === 'hanger' || $key === 'plastik' || $key === 'pack') {
                    // Query dasar
                    $query = DB::table('t_mnf_mps')
                        ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

                    // TAMBAHAN BARU: Filter berdasarkan type SEBELUM join
                    if ($type === 'online') {
                        $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
                    } else {
                        $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
                    }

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
                            DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan'),
                            // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                            DB::raw('0 as min_stock'),
                            DB::raw('0 as stock_gudang'),
                            DB::raw('((t_mnf_mps_items.kebutuhan * m_bom_items.quantity) + 0 - 0) as total_final')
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
                            DB::raw('(MAX(t_mnf_mps_items.kebutuhan) * m_bom_items.quantity) as total_kebutuhan'),
                            // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                            DB::raw('0 as min_stock'),
                            DB::raw('0 as stock_gudang'),
                            DB::raw('((MAX(t_mnf_mps_items.kebutuhan) * m_bom_items.quantity) + 0 - 0) as total_final')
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

                    // TAMBAHAN BARU: Filter berdasarkan type SEBELUM join
                    if ($type === 'online') {
                        $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
                    } else {
                        $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
                    }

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
                        DB::raw('(t_mnf_mps_items.kebutuhan * m_bom_items.quantity) as total_kebutuhan'),
                        // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                        DB::raw('0 as min_stock'),
                        DB::raw('0 as stock_gudang'),
                        DB::raw('((t_mnf_mps_items.kebutuhan * m_bom_items.quantity) + 0 - 0) as total_final')
                    ])
                        ->get();
                }
            }

            if ($data->isNotEmpty()) {
                // Grouping logic tetap sama seperti sebelumnya
                if ($key === 'struk') {
                    $groupedData = $data->groupBy('aksesoris_name');
                } elseif (in_array($key, $showAllVariations)) {
                    if (in_array($bomItemName, ['PLASTIK SATUAN', 'PLASTIK LUSINAN'])) {
                        $groupedData = $data->groupBy(['aksesoris_size', 'artikel', 'jenis_benang']);
                    } elseif ($key === 'penjepit') {
                        $groupedData = $data->groupBy(['category', 'artikel', 'jenis_benang']);
                    } else {
                        $groupedData = $data->groupBy(['aksesoris_name', 'artikel', 'jenis_benang']);
                    }
                } else {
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
                    'total_kebutuhan' => 0,
                    // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                    'min_stock' => 0,
                    'stock_gudang' => 0,
                    'total_final' => 0
                ];

                // MODIFIKASI: Perhitungan subtotal dengan field baru
                if (in_array($key, $showAllVariations)) {
                    foreach ($groupedData as $primaryKey => $primaryGroup) {
                        foreach ($primaryGroup as $secondaryKey => $secondaryGroup) {
                            foreach ($secondaryGroup as $tertiaryKey => $items) {
                                $combinedKey = $primaryKey . '.' . $secondaryKey . '.' . $tertiaryKey;

                                $subtotal = [
                                    'kebutuhan_artikel' => $items->sum('kebutuhan'),
                                    'total_kebutuhan' => $items->sum('total_kebutuhan'),
                                    // TAMBAHAN BARU: Subtotal untuk field baru
                                    'min_stock' => $items->sum('min_stock'),
                                    'stock_gudang' => $items->sum('stock_gudang'),
                                    'total_final' => $items->sum('total_final')
                                ];

                                $subtotals[$combinedKey] = $subtotal;

                                $grandTotal['kebutuhan_artikel'] += $subtotal['kebutuhan_artikel'];
                                $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
                                // TAMBAHAN BARU: Grand total untuk field baru
                                $grandTotal['min_stock'] += $subtotal['min_stock'];
                                $grandTotal['stock_gudang'] += $subtotal['stock_gudang'];
                                $grandTotal['total_final'] += $subtotal['total_final'];
                            }
                        }
                    }
                } else {
                    foreach ($groupedData as $identifier => $items) {
                        $subtotal = [
                            'kebutuhan_artikel' => $items->sum('kebutuhan'),
                            'total_kebutuhan' => $items->sum('total_kebutuhan'),
                            // TAMBAHAN BARU: Subtotal untuk field baru
                            'min_stock' => $items->sum('min_stock'),
                            'stock_gudang' => $items->sum('stock_gudang'),
                            'total_final' => $items->sum('total_final')
                        ];

                        $subtotals[$identifier] = $subtotal;

                        $grandTotal['kebutuhan_artikel'] += $subtotal['kebutuhan_artikel'];
                        $grandTotal['total_kebutuhan'] += $subtotal['total_kebutuhan'];
                        // TAMBAHAN BARU: Grand total untuk field baru
                        $grandTotal['min_stock'] += $subtotal['min_stock'];
                        $grandTotal['stock_gudang'] += $subtotal['stock_gudang'];
                        $grandTotal['total_final'] += $subtotal['total_final'];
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
                    'hide_kebutuhan_artikel' => ($key === 'struk'),
                    'show_kg_column' => in_array($key, $aksesorisWithKg),
                    'show_all_variations' => in_array($key, $showAllVariations)
                ];
            }
        }

        return $aksesorisData;
    }

    // TAMBAHAN BARU: Method khusus untuk mendapatkan data penjepit
    private function getPenjepitData($period, $type = 'offline')
    {
        // TAMBAHAN BARU: Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        $query = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $period)
            ->where('t_mnf_mps_items.penjepit_alumunium', 'ya')
            ->where('t_mnf_mps_items.kebutuhan', '>', 0);

        // TAMBAHAN BARU: Filter berdasarkan type
        if ($type === 'online') {
            $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
        } else {
            $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
        }

        $data = $query->select([
            't_mnf_mps_items.artikel',
            't_mnf_mps_items.kebutuhan',
            't_mnf_mps_items.category',
            DB::raw("'PENJEPIT ALUMUNIUM' as aksesoris_name"),
            DB::raw("'-' as aksesoris_size"),
            DB::raw("12 as quantity_per_unit"), // Fixed quantity 12
            DB::raw("'PCS' as uom"),
            DB::raw('(t_mnf_mps_items.kebutuhan * 12) as total_kebutuhan'), // kebutuhan * 12
            // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
            DB::raw('0 as min_stock'),
            DB::raw('0 as stock_gudang'),
            DB::raw('((t_mnf_mps_items.kebutuhan * 12) + 0 - 0) as total_final')
        ])
            ->get();

        return $data;
    }

    // TAMBAHAN BARU: Method khusus untuk mendapatkan data ban
    private function getBanData($period, $type = 'offline')
    {
        // Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        $query = DB::table('t_mnf_mps')
            ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
            ->where('t_mnf_mps.period_month', $period)
            ->where('t_mnf_mps_items.kebutuhan', '>', 0);

        // Filter berdasarkan type
        if ($type === 'online') {
            $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
        } else {
            $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
        }

        // Join conditional dengan logika khusus untuk PARKER PSH
        $query = $query->join('m_product', function ($join) {
            $join->on(DB::raw("CASE 
            WHEN t_mnf_mps_items.category = 'PARKER' 
                AND t_mnf_mps_items.artikel REGEXP '^PSH-[0-9]{4}$'
            THEN CONCAT(
                'PSH-',
                CASE 
                    WHEN t_mnf_mps_items.benang_warna = 'M71' THEN 'A'
                    WHEN t_mnf_mps_items.benang_warna = 'M81' THEN 'M'
                    WHEN t_mnf_mps_items.benang_warna = 'HITAM' THEN 'H'
                    ELSE 'A'
                END,
                SUBSTRING(t_mnf_mps_items.artikel, 5)
            )
            WHEN t_mnf_mps_items.category = 'PARKER' 
                AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
                AND t_mnf_mps_items.artikel NOT LIKE 'PSH-%'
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
            ->where('m_bom_items.name', 'BAN')
            ->whereNotNull('m_bom_items.type_name')
            ->where('m_bom_items.type_name', '!=', '')
            ->where('m_bom_items.type_name', '!=', 'TIDAK')
            ->where(function ($query) {
                // Kondisi: Jika kategori PARKER, hanya artikel dengan awalan PSH yang menggunakan ban
                // Jika bukan PARKER, semua artikel bisa menggunakan ban
                $query->where(function ($subQuery) {
                    $subQuery->where('t_mnf_mps_items.category', '=', 'PARKER')
                        ->where('t_mnf_mps_items.artikel', 'LIKE', 'PSH-%');
                })
                    ->orWhere('t_mnf_mps_items.category', '!=', 'PARKER');
            });

        // MODIFIKASI BARU: Pisahkan query untuk PARKER dan non-PARKER
        $parkerData = clone $query;
        $nonParkerData = clone $query;

        // Query untuk kategori PARKER (perhitungan normal - tampilkan semua variasi)
        $parkerResults = $parkerData->where('t_mnf_mps_items.category', 'PARKER')
            ->select([
                't_mnf_mps_items.artikel',
                't_mnf_mps_items.kebutuhan',
                't_mnf_mps_items.category',
                't_mnf_mps_items.jenis_benang',
                't_mnf_mps_items.benang_warna', // Tambahkan untuk debugging
                'm_bom_items.type_name as aksesoris_name',
                'm_bom_items.size as aksesoris_size',
                DB::raw("12 as quantity_per_unit"),
                DB::raw("'PCS' as uom"),
                DB::raw('(t_mnf_mps_items.kebutuhan * 12) as total_kebutuhan'),
                // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                DB::raw('0 as min_stock'),
                DB::raw('0 as stock_gudang'),
                DB::raw('((t_mnf_mps_items.kebutuhan * 12) + 0 - 0) as total_final')
            ])
            ->get();

        // Query untuk kategori selain PARKER dengan grouping untuk menghindari duplikasi variasi benang_warna
        $nonParkerResults = $nonParkerData->where('t_mnf_mps_items.category', '!=', 'PARKER')
            ->select([
                't_mnf_mps_items.artikel',
                DB::raw('MAX(t_mnf_mps_items.kebutuhan) as kebutuhan'), // Ambil max kebutuhan
                't_mnf_mps_items.category',
                DB::raw('GROUP_CONCAT(DISTINCT t_mnf_mps_items.jenis_benang) as jenis_benang'), // Gabungkan jenis benang
                DB::raw('MIN(t_mnf_mps_items.benang_warna) as benang_warna'), // Ambil salah satu benang_warna saja
                'm_bom_items.type_name as aksesoris_name',
                'm_bom_items.size as aksesoris_size',
                DB::raw("12 as quantity_per_unit"),
                DB::raw("'PCS' as uom"),
                DB::raw('(MAX(t_mnf_mps_items.kebutuhan) * 12) as total_kebutuhan'), // Hitung berdasarkan max kebutuhan
                // TAMBAHAN BARU: Field untuk Min Stock, Stock Gudang, dan Total
                DB::raw('0 as min_stock'),
                DB::raw('0 as stock_gudang'),
                DB::raw('((MAX(t_mnf_mps_items.kebutuhan) * 12) + 0 - 0) as total_final')
            ])
            ->groupBy([
                't_mnf_mps_items.artikel',
                't_mnf_mps_items.category',
                'm_bom_items.type_name',
                'm_bom_items.size'
            ])
            ->get();

        // Gabungkan hasil dari kedua query
        $data = $parkerResults->merge($nonParkerResults);

        return $data;
    }

    // private function getBanData($period, $type = 'offline')
    // {
    //     // Define online categories
    //     $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

    //     $query = DB::table('t_mnf_mps')
    //         ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id')
    //         ->where('t_mnf_mps.period_month', $period)
    //         ->where('t_mnf_mps_items.kebutuhan', '>', 0);

    //     // Filter berdasarkan type
    //     if ($type === 'online') {
    //         $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
    //     } else {
    //         $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
    //     }

    //     // Join conditional dengan logika khusus untuk PARKER PSH
    //     $query = $query->join('m_product', function ($join) {
    //         $join->on(DB::raw("CASE 
    //         WHEN t_mnf_mps_items.category = 'PARKER' 
    //             AND t_mnf_mps_items.artikel REGEXP '^PSH-[0-9]{4}$'
    //         THEN CONCAT(
    //             'PSH-',
    //             CASE 
    //                 WHEN t_mnf_mps_items.benang_warna = 'M71' THEN 'A'
    //                 WHEN t_mnf_mps_items.benang_warna = 'M81' THEN 'M'
    //                 WHEN t_mnf_mps_items.benang_warna = 'HITAM' THEN 'H'
    //                 ELSE 'A'
    //             END,
    //             SUBSTRING(t_mnf_mps_items.artikel, 5)
    //         )
    //         WHEN t_mnf_mps_items.category = 'PARKER' 
    //             AND t_mnf_mps_items.artikel REGEXP '^[A-Z]{3}-[0-9]{4}$'
    //             AND t_mnf_mps_items.artikel NOT LIKE 'PSH-%'
    //         THEN CONCAT(
    //             SUBSTRING(t_mnf_mps_items.artikel, 1, 4),
    //             'A',
    //             SUBSTRING(t_mnf_mps_items.artikel, 5)
    //         )
    //         ELSE t_mnf_mps_items.artikel 
    //     END"), '=', 'm_product.name');
    //     });

    //     $query = $query->join('m_bom_headers', 'm_product.id', '=', 'm_bom_headers.product_id')
    //         ->join('m_bom_items', 'm_bom_headers.id', '=', 'm_bom_items.bom_id')
    //         ->where('m_bom_items.name', 'BAN')
    //         ->whereNotNull('m_bom_items.type_name')
    //         ->where('m_bom_items.type_name', '!=', '')
    //         ->where('m_bom_items.type_name', '!=', 'TIDAK')
    //         ->where(function ($query) {
    //             // Kondisi: Jika kategori PARKER, hanya artikel dengan awalan PSH yang menggunakan ban
    //             // Jika bukan PARKER, semua artikel bisa menggunakan ban
    //             $query->where(function ($subQuery) {
    //                 $subQuery->where('t_mnf_mps_items.category', '=', 'PARKER')
    //                     ->where('t_mnf_mps_items.artikel', 'LIKE', 'PSH-%');
    //             })
    //                 ->orWhere('t_mnf_mps_items.category', '!=', 'PARKER');
    //         });

    //     $data = $query->select([
    //         't_mnf_mps_items.artikel',
    //         't_mnf_mps_items.kebutuhan',
    //         't_mnf_mps_items.category',
    //         't_mnf_mps_items.jenis_benang',
    //         'm_bom_items.type_name as aksesoris_name',
    //         'm_bom_items.size as aksesoris_size',
    //         DB::raw("12 as quantity_per_unit"), // Fixed quantity 12
    //         DB::raw("'PCS' as uom"),
    //         DB::raw('(t_mnf_mps_items.kebutuhan * 12) as total_kebutuhan') // kebutuhan * 12
    //     ])
    //         ->get();

    //     return $data;
    // }

    // 3. OPSIONAL: Method untuk mendapatkan detail aksesoris per kategori
    private function getAksesorisDataByCategory($period, $category = null, $type = 'offline')
    {
        $aksesorisMapping = [
            'hangtag' => 'HANTAG',
            'hanger' => 'HANGER',
            'plastik' => 'PLASTIK SATUAN',
            'pack' => 'PLASTIK LUSINAN',
            'struk' => 'STRUK'
        ];

        // TAMBAHAN BARU: Define online categories
        $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

        $aksesorisData = [];

        foreach ($aksesorisMapping as $key => $bomItemName) {
            $query = DB::table('t_mnf_mps')
                ->join('t_mnf_mps_items', 't_mnf_mps.id', '=', 't_mnf_mps_items.mps_id');

            // TAMBAHAN BARU: Filter berdasarkan type
            if ($type === 'online') {
                $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
            } else {
                $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
            }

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

    // private function calculateSpandexKaretData($period, $type = 'offline')
    // {
    //     $data = [];

    //     // TAMBAHAN BARU: Define online categories
    //     $onlineCategories = ['HAWRA', 'FATIYA', 'SALMA'];

    //     // Define spandex and karet types with grouping conditions
    //     $spandexKaretTypes = [
    //         'SPANDEX HITAM ROTTO' => [
    //             'warna' => 'HITAM',
    //             'type' => 'spandex_rotto',
    //             'conditions' => [
    //                 'categories' => ['ISOCK', 'ISOCK MUSLIM'],
    //                 'artikel_patterns' => [
    //                     'ISOCK' => 'IS%',
    //                     'ISOCK MUSLIM' => 'IMJ%'
    //                 ]
    //             ]
    //         ],
    //         'SPANDEX PUTIH ROTTO' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'spandex_rotto',
    //             'conditions' => [
    //                 'categories' => ['ISOCK', 'ISOCK MUSLIM'],
    //                 'artikel_patterns' => [
    //                     'ISOCK' => 'IS%',
    //                     'ISOCK MUSLIM' => 'IMJ%'
    //                 ]
    //             ]
    //         ],
    //         'SPANDEX HITAM (CHARMOR NILON)' => [
    //             'warna' => 'HITAM',
    //             'type' => 'spandex_nilon',
    //             'conditions' => [
    //                 'category' => 'MYFOOT',
    //                 'artikel_like' => 'MT%'
    //             ]
    //         ],
    //         'SPANDEX PUTIH (CHARMOR NILON)' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'spandex_nilon',
    //             'conditions' => [
    //                 'category' => 'MYFOOT',
    //                 'artikel_like' => 'MT%'
    //             ]
    //         ],
    //         'SPANDEX HITAM (CHARMOR)' => [
    //             'warna' => 'HITAM',
    //             'type' => 'spandex_charmor',
    //             'conditions' => [
    //                 'not_in_categories' => ['ISOCK']
    //             ]
    //         ],
    //         'SPANDEX PUTIH(CHARMOR)' => [
    //             'warna' => 'PUTIH',
    //             'type' => 'spandex_charmor',
    //             'conditions' => [
    //                 'not_in_categories' => ['ISOCK']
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

    //         // TAMBAHAN BARU: Filter berdasarkan type (online/offline)
    //         if ($type === 'online') {
    //             $query->whereIn('t_mnf_mps_items.category', $onlineCategories);
    //         } else {
    //             $query->whereNotIn('t_mnf_mps_items.category', $onlineCategories);
    //         }

    //         if ($config['type'] == 'spandex_nilon') {
    //             // Kondisi untuk MYFOOT dengan artikel MT%
    //             $query->where('t_mnf_mps_items.category', $config['conditions']['category'])
    //                 ->where('t_mnf_mps_items.artikel', 'like', $config['conditions']['artikel_like'])
    //                 ->where('t_mnf_mps_items.benang_warna', $config['warna']);

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
    //         } elseif ($config['type'] == 'spandex_rotto') {
    //             $query->where(function ($mainQ) use ($config) {
    //                 // Kondisi untuk ISOCK dengan artikel IS%
    //                 $mainQ->where(function ($isockQ) use ($config) {
    //                     $isockQ->where('t_mnf_mps_items.category', 'ISOCK')
    //                         ->where('t_mnf_mps_items.artikel', 'like', 'IS%');
    //                 });

    //                 // ATAU kondisi untuk ISOCK MUSLIM dengan artikel IMJ%
    //                 $mainQ->orWhere(function ($muslimQ) use ($config) {
    //                     $muslimQ->where('t_mnf_mps_items.category', 'ISOCK MUSLIM')
    //                         ->where('t_mnf_mps_items.artikel', 'like', 'IMJ%');
    //                 });
    //             });

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");
    //         } elseif ($config['type'] == 'spandex_charmor') {
    //             // MODIFIKASI: Update kondisi untuk CHARMOR berdasarkan type
    //             $allowedCategories = $type === 'online'
    //                 ? ['HAWRA', 'FATIYA', 'SALMA'] // Untuk online, hanya kategori online
    //                 : ['WALTON', 'NAYLA']; // Untuk offline, kategori yang sudah ada

    //             $query->where(function ($mainQ) use ($config, $allowedCategories, $type) {
    //                 // Kondisi utama: kategori yang diperbolehkan dengan warna sesuai
    //                 $mainQ->where(function ($allowedQ) use ($config, $allowedCategories) {
    //                     $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories);
    //                 });

    //                 // HANYA untuk offline: Include MYFOOT yang BUKAN artikel MT%
    //                 if ($type === 'offline') {
    //                     $mainQ->orWhere(function ($myfootQ) use ($config) {
    //                         $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
    //                             ->where('t_mnf_mps_items.artikel', 'not like', 'MT%')
    //                             ->where('t_mnf_mps_items.benang_warna', $config['warna']);
    //                     });

    //                     // Kondisi khusus untuk PARKER dengan warna M-81, M-71 (untuk PUTIH)
    //                     if ($config['warna'] == 'PUTIH') {
    //                         $mainQ->orWhere(function ($parkerQ) {
    //                             $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
    //                                 ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
    //                         });
    //                     }
    //                 }
    //             });

    //             $columnToSum = $config['warna'] == 'HITAM' ? 'spx_htm' : 'spx_pth';
    //             $kebutuhan = $query->sum("t_mnf_mps_items.{$columnToSum}");

    //             // Set minimum stock for CHARMOR
    //             $minStock = $config['warna'] == 'HITAM' ? 200 : 300;
    //         } elseif ($config['type'] == 'karet') {
    //             // MODIFIKASI: Update kondisi untuk KARET berdasarkan type
    //             $allowedCategories = $type === 'online'
    //                 ? ['HAWRA', 'FATIYA', 'SALMA'] // Untuk online
    //                 : ['WALTON', 'NAYLA', 'ISOCK', 'ISOCK MUSLIM']; // Untuk offline

    //             $query->where(function ($mainQ) use ($config, $allowedCategories, $type) {
    //                 // Kondisi utama: kategori yang diperbolehkan dengan warna sesuai
    //                 $mainQ->where(function ($allowedQ) use ($config, $allowedCategories) {
    //                     $allowedQ->whereIn('t_mnf_mps_items.category', $allowedCategories)
    //                         ->where('t_mnf_mps_items.benang_warna', $config['warna']);
    //                 });

    //                 // HANYA untuk offline: Include MYFOOT dengan warna sesuai
    //                 if ($type === 'offline') {
    //                     $mainQ->orWhere(function ($myfootQ) use ($config) {
    //                         $myfootQ->where('t_mnf_mps_items.category', 'MYFOOT')
    //                             ->where('t_mnf_mps_items.benang_warna', $config['warna']);
    //                     });

    //                     // Kondisi khusus untuk PARKER dengan warna M-81, M-71 (untuk PUTIH)
    //                     if ($config['warna'] == 'PUTIH') {
    //                         $mainQ->orWhere(function ($parkerQ) {
    //                             $parkerQ->where('t_mnf_mps_items.category', 'PARKER')
    //                                 ->whereIn('t_mnf_mps_items.benang_warna', ['M-81', 'M-71']);
    //                         });
    //                     }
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
