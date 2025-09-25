<?php

namespace Modules\MPS\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\MPS\Entities\MasterProductionSchedule;
use Modules\MPS\Entities\MpsItem;
use Modules\MPS\Entities\MpsTemplateIsock;

class MpsIsockController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = MasterProductionSchedule::with(['items'])
            ->where('category', 'ISOCK');

        // Filter by month if provided
        if ($request->filled('month')) {
            $query->byMonth($request->month);
        }

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $mps = $query->orderBy('period_date', 'desc')->paginate(10);

        return view('mps::isock.index', compact('mps'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        // Ambil semua template yang aktif, dikelompokkan berdasarkan kategori
        $templates = MpsTemplateIsock::orderBy('category')
            ->orderBy('artikel_code')
            ->get()
            ->groupBy('category');

        // Buat struktur parent-child untuk artikel yang memiliki variasi warna benang
        $templatesWithChildren = [];

        foreach ($templates as $category => $categoryTemplates) {
            $templatesWithChildren[$category] = [];
            $processedArticles = [];

            foreach ($categoryTemplates as $template) {
                $artikelCode = $template->artikel_code;

                if (!in_array($artikelCode, $processedArticles)) {
                    // Cari semua variasi warna benang untuk artikel ini
                    $variations = $categoryTemplates->filter(function ($item) use ($artikelCode) {
                        return $item->artikel_code === $artikelCode;
                    });

                    if ($variations->count() > 1) {
                        // Artikel memiliki multiple variasi warna benang (parent-child)
                        $parentTemplate = $variations->first();
                        $parentTemplate->has_children = true;
                        $parentTemplate->children = $variations->skip(1)->values();

                        // Set parent display name (gunakan artikel code saja)
                        $parentTemplate->display_name = $artikelCode;

                        // Set child display names dengan warna benang
                        foreach ($parentTemplate->children as $child) {
                            $child->display_name = $artikelCode . ' - ' . $child->benang_warna;
                            $child->has_children = false;
                        }

                        $templatesWithChildren[$category][] = $parentTemplate;
                    } else {
                        // Artikel tunggal (hanya 1 warna benang)
                        $template->has_children = false;
                        $template->children = collect();
                        $template->display_name = $artikelCode;
                        $templatesWithChildren[$category][] = $template;
                    }

                    $processedArticles[] = $artikelCode;
                }
            }
        }

        return view('mps::isock.create', compact('templatesWithChildren'));
    }

    // Helper method untuk extract base artikel
    private function extractBaseArticle($artikelCode)
    {
        // Contoh: PSQ-A1990 -> PSQ-1990, PSQ-1910 -> PSQ-1910
        return preg_replace('/([A-Z]{2,3}-)([A-Z])([0-9]{4})/', '$1$3', $artikelCode);
    }

    // API endpoint untuk mendapatkan data template dengan children
    public function getTemplateData(Request $request)
    {
        $artikelCode = $request->get('artikel_code');
        $kebutuhan = $request->get('kebutuhan', 100);

        // Ambil template utama
        $template = MpsTemplateIsock::where('artikel_code', $artikelCode)->first();

        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        // Hitung nilai berdasarkan kebutuhan
        $calculated = $this->calculateValues($template, $kebutuhan);

        // Cek apakah memiliki children
        $baseArticle = $this->extractBaseArticle($artikelCode);
        $children = MpsTemplateIsock::where('artikel_code', '!=', $artikelCode)
            ->where(function ($query) use ($baseArticle) {
                $query->where('artikel_code', $baseArticle)
                    ->orWhere('artikel_code', 'LIKE', substr($baseArticle, 0, -4) . '%' . substr($baseArticle, -4));
            })
            ->get();

        $childrenCalculated = [];
        foreach ($children as $child) {
            $childrenCalculated[] = [
                'artikel_code' => $child->artikel_code,
                'benang_warna' => $child->benang_warna,
                'calculated' => $this->calculateValues($child, $kebutuhan)
            ];
        }

        return response()->json([
            'template' => $template,
            'calculated' => $calculated,
            'children' => $childrenCalculated
        ]);
    }

    /**
     * Calculate automatic values based on kebutuhan input
     */
    public function calculateValues($beratGr, $kebutuhan)
    {
        $acuanBerat = (($beratGr * 25.2) * $kebutuhan) / 1000;
        $benangBerat = ($acuanBerat / 100) * 75;
        $spxPutih = ($benangBerat / 100) * 20;
        $spxHitam = ($benangBerat / 100) * 20;
        $karetPutih = ($benangBerat / 100) * 5;
        $karetHitam = ($benangBerat / 100) * 5;

        return [
            'acuan_berat' => round($acuanBerat, 2),
            'benang_berat' => round($benangBerat, 2),
            'spx_pth' => round($spxPutih, 2),
            'spx_htm' => round($spxHitam, 2),
            'krt_pth' => round($karetPutih, 2),
            'krt_htm' => round($karetHitam, 2)
        ];
    }

    /**
     * AJAX endpoint to get calculated values
     */
    public function getCalculatedValues(Request $request)
    {
        $artikelCode = $request->get('artikel_code');
        $kebutuhan = $request->get('kebutuhan', 0);

        // Get template data
        $template = MpsTemplateIsock::where('artikel_code', $artikelCode)->first();

        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        // Calculate values
        $calculated = $this->calculateValues($template->berat_gr, $kebutuhan);

        // Get children if exists
        $children = [];
        if ($template->has_children) {
            $childTemplates = MpsTemplateIsock::where('parent_artikel_code', $artikelCode)->get();
            foreach ($childTemplates as $child) {
                $children[] = [
                    'artikel_code' => $child->artikel_code,
                    'calculated' => $this->calculateValues($child->berat_gr, $kebutuhan)
                ];
            }
        }

        return response()->json([
            'calculated' => $calculated,
            'children' => $children
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request): JsonResponse
    {
        // Set header untuk memastikan response JSON
        header('Content-Type: application/json');

        try {
            // Validasi data dengan flexible items handling
            $validatedData = $request->validate([
                'period_month' => 'required|string|max:7',
                'period_date' => 'required|date',
                'status' => 'nullable|string|max:255',
            ]);

            // Handle items data - bisa dari form array atau JSON string
            $itemsData = [];

            if ($request->has('items')) {
                if (is_string($request->items)) {
                    // Jika items dikirim sebagai JSON string
                    $itemsData = json_decode($request->items, true);
                } else {
                    // Jika items dikirim sebagai array biasa
                    $itemsData = $request->items;
                }
            }

            // Filter items yang memiliki artikel_code valid
            $validItems = [];
            if (is_array($itemsData)) {
                foreach ($itemsData as $key => $item) {
                    // Skip jika artikel_code kosong atau hanya berisi kategori
                    if (
                        isset($item['artikel_code']) &&
                        !empty(trim($item['artikel_code'])) &&
                        !in_array(trim($item['artikel_code']), ['KATEGORI_IS_T2501_PUTIH', 'KATEGORI_IS_T2501_HITAM', 'KATEGORI_IS_T2502_PUTIH', 'KATEGORI_IS_T2502_HITAM', 'KATEGORI_T_PUTIH', 'KATEGORI_T_HITAM', 'KATEGORI_T_DEFAULT', 'KATEGORI_A'])
                    ) {

                        // Set default values untuk field yang kosong
                        $item['kebutuhan'] = isset($item['kebutuhan']) && $item['kebutuhan'] !== '' && $item['kebutuhan'] !== null ? floatval($item['kebutuhan']) : 0;
                        $item['min_stock'] = isset($item['min_stock']) && $item['min_stock'] !== '' && $item['min_stock'] !== null ? floatval($item['min_stock']) : 0;
                        $item['berat_gr'] = isset($item['berat_gr']) && $item['berat_gr'] !== '' && $item['berat_gr'] !== null ? floatval($item['berat_gr']) : 0;
                        $item['jenis_benang'] = isset($item['jenis_benang']) && !empty($item['jenis_benang']) ? $item['jenis_benang'] : 'PE 20\'S';
                        $item['benang_warna'] = isset($item['benang_warna']) && !empty($item['benang_warna']) ? $item['benang_warna'] : 'PUTIH';
                        $item['acuan_berat'] = isset($item['acuan_berat']) && $item['acuan_berat'] !== '' && $item['acuan_berat'] !== null ? floatval($item['acuan_berat']) : 0;
                        $item['benang_berat'] = isset($item['benang_berat']) && $item['benang_berat'] !== '' && $item['benang_berat'] !== null ? floatval($item['benang_berat']) : 0;
                        $item['spx_pth'] = isset($item['spx_pth']) && $item['spx_pth'] !== '' && $item['spx_pth'] !== null ? floatval($item['spx_pth']) : 0;
                        $item['spx_htm'] = isset($item['spx_htm']) && $item['spx_htm'] !== '' && $item['spx_htm'] !== null ? floatval($item['spx_htm']) : 0;
                        $item['krt_pth'] = isset($item['krt_pth']) && $item['krt_pth'] !== '' && $item['krt_pth'] !== null ? floatval($item['krt_pth']) : 0;
                        $item['krt_htm'] = isset($item['krt_htm']) && $item['krt_htm'] !== '' && $item['krt_htm'] !== null ? floatval($item['krt_htm']) : 0;

                        $validItems[] = $item;
                    }
                }
            }

            // Log untuk debugging
            Log::info('Items processing:', [
                'raw_items_count' => count($itemsData),
                'valid_items_count' => count($validItems),
                'first_valid_item' => $validItems[0] ?? null,
                'raw_request' => $request->all()
            ]);

            // Validasi items data setelah filtering
            if (empty($validItems)) {
                throw new \Exception('Tidak ada item yang valid untuk disimpan. Pastikan ada minimal satu artikel dengan data yang lengkap.');
            }

            // Validasi setiap item dengan rules yang lebih flexible
            $validator = \Illuminate\Support\Facades\Validator::make(['items' => $validItems], [
                'items' => 'required|array|min:1',
                'items.*.artikel_code' => 'required|string|max:255',
                'items.*.kebutuhan' => 'nullable|numeric|min:0', // Allow null and 0
                'items.*.min_stock' => 'nullable|numeric|min:0',
                'items.*.berat_gr' => 'nullable|numeric|min:0',
                'items.*.jenis_benang' => 'nullable|string|max:20',
                'items.*.benang_warna' => 'nullable|string|max:20',
                'items.*.acuan_berat' => 'nullable|numeric|min:0',
                'items.*.benang_berat' => 'nullable|numeric|min:0',
                'items.*.spx_pth' => 'nullable|numeric|min:0',
                'items.*.spx_htm' => 'nullable|numeric|min:0',
                'items.*.krt_pth' => 'nullable|numeric|min:0',
                'items.*.krt_htm' => 'nullable|numeric|min:0',
            ], [
                'items.required' => 'Data items harus ada.',
                'items.array' => 'Format data items tidak valid.',
                'items.min' => 'Minimal harus ada satu item.',
                'items.*.artikel_code.required' => 'Kode artikel harus diisi.',
                'items.*.artikel_code.string' => 'Kode artikel harus berupa text.',
                'items.*.artikel_code.max' => 'Kode artikel maksimal 255 karakter.',
                'items.*.kebutuhan.numeric' => 'Kebutuhan harus berupa angka.',
                'items.*.kebutuhan.min' => 'Kebutuhan tidak boleh kurang dari 0.',
                'items.*.min_stock.numeric' => 'Min stock harus berupa angka.',
                'items.*.min_stock.min' => 'Min stock tidak boleh kurang dari 0.',
                'items.*.berat_gr.numeric' => 'Berat (gr) harus berupa angka.',
                'items.*.berat_gr.min' => 'Berat (gr) tidak boleh kurang dari 0.',
            ]);

            if ($validator->fails()) {
                Log::error('MPS Validation Error:', [
                    'errors' => $validator->errors(),
                    'valid_items' => $validItems
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak valid.',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Debug: Log request data untuk troubleshooting
            Log::info('MPS Store Request Data:', [
                'period_month' => $validatedData['period_month'],
                'period_date' => $validatedData['period_date'],
                'items_count' => count($validItems),
                'first_item' => $validItems[0] ?? null
            ]);

            DB::beginTransaction();

            // Create MPS record
            $mps = new MasterProductionSchedule();
            $mps->period_month = $validatedData['period_month'];
            $mps->period_date = $validatedData['period_date'];
            $mps->status = $validatedData['status'] ?? 'Draft';
            $mps->created_by = auth()->user()->name ?? 'System';
            $mps->category = 'ISOCK';
            $mps->save();

            // Create MPS items
            $itemsCreated = 0;
            $zeroKebutuhanCount = 0;

            foreach ($validItems as $itemData) {
                // Handle null kebutuhan values - set to 0 if null/empty
                $kebutuhan = $itemData['kebutuhan'] ?? 0;
                if ($kebutuhan === null || $kebutuhan === '' || $kebutuhan === 'null') {
                    $kebutuhan = 0;
                }
                $kebutuhan = floatval($kebutuhan);

                // Skip items with negative kebutuhan (but allow 0)
                if ($kebutuhan < 0) {
                    Log::warning('Skipping item with negative kebutuhan', [
                        'artikel_code' => $itemData['artikel_code'],
                        'kebutuhan' => $kebutuhan
                    ]);
                    continue;
                }

                // Count zero kebutuhan items for logging
                if ($kebutuhan === 0.0) {
                    $zeroKebutuhanCount++;
                }

                $item = new MpsItem();
                $item->mps_id = $mps->id;
                $item->artikel = $itemData['artikel_code'];
                $item->kebutuhan = $kebutuhan;
                $item->category = 'ISOCK';
                $item->min_stock = floatval($itemData['min_stock'] ?? 0);
                $item->berat_gr = floatval($itemData['berat_gr'] ?? 0);
                $item->jenis_benang = $itemData['jenis_benang'] ?? 'PE 20\'S';
                $item->benang_warna = $itemData['benang_warna'] ?? 'PUTIH';
                $item->acuan_berat = floatval($itemData['acuan_berat'] ?? 0);
                $item->benang_berat = floatval($itemData['benang_berat'] ?? 0);
                $item->spx_pth = floatval($itemData['spx_pth'] ?? 0);
                $item->spx_htm = floatval($itemData['spx_htm'] ?? 0);
                $item->krt_pth = floatval($itemData['krt_pth'] ?? 0);
                $item->krt_htm = floatval($itemData['krt_htm'] ?? 0);

                $item->hangtag = floatval($itemData['hangtag'] ?? 0);
                $item->hanger = floatval($itemData['hanger'] ?? 0);
                $item->plastik = floatval($itemData['plastik'] ?? 0);
                $item->pack = floatval($itemData['pack'] ?? 0);
                $item->struk = floatval($itemData['struk'] ?? 0);
                $item->penjepit_alumunium = $itemData['penjepit_alumunium'] ?? 'tidak';
                $item->save();

                $itemsCreated++;
            }

            // Pastikan minimal ada 1 item yang berhasil disimpan
            if ($itemsCreated === 0) {
                throw new \Exception('Tidak ada item valid yang dapat disimpan. Pastikan ada minimal satu artikel dengan data yang lengkap.');
            }

            // Log color selections if provided
            if ($request->has('color_selections')) {
                $colorSelections = is_string($request->color_selections)
                    ? json_decode($request->color_selections, true)
                    : $request->color_selections;

                Log::info('Color selections saved', [
                    'mps_id' => $mps->id,
                    'color_selections' => $colorSelections
                ]);
            }

            DB::commit();

            // Build success message
            $message = "Master Production Schedule berhasil disimpan dengan {$itemsCreated} item.";
            if ($zeroKebutuhanCount > 0) {
                $message .= " ({$zeroKebutuhanCount} item memiliki kebutuhan = 0)";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'mps_id' => $mps->id,
                    'items_created' => $itemsCreated,
                    'zero_kebutuhan_count' => $zeroKebutuhanCount
                ],
                'redirect' => route('mps-isock.index')
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();

            Log::error('MPS Validation Error:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollback();

            // Log the actual error for debugging
            Log::error('MPS Store Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }
    // public function store(Request $request): JsonResponse
    // {
    //     // Set header untuk memastikan response JSON
    //     header('Content-Type: application/json');

    //     try {
    //         // Validasi data dengan flexible items handling
    //         $validatedData = $request->validate([
    //             'period_month' => 'required|string|max:7',
    //             'period_date' => 'required|date',
    //             'status' => 'nullable|string|max:255',
    //         ]);

    //         // Handle items data - bisa dari form array atau JSON string
    //         $itemsData = [];

    //         if ($request->has('items')) {
    //             if (is_string($request->items)) {
    //                 // Jika items dikirim sebagai JSON string
    //                 $itemsData = json_decode($request->items, true);
    //             } else {
    //                 // Jika items dikirim sebagai array biasa
    //                 $itemsData = $request->items;
    //             }
    //         }

    //         // Validasi items data
    //         if (empty($itemsData) || !is_array($itemsData)) {
    //             throw new \Exception('Tidak ada item yang akan disimpan. Pastikan ada minimal satu artikel.');
    //         }

    //         // Validasi setiap item
    //         $validator = \Illuminate\Support\Facades\Validator::make(['items' => $itemsData], [
    //             'items' => 'required|array|min:1',
    //             'items.*.artikel_code' => 'required|string|max:255',
    //             'items.*.kebutuhan' => 'required|numeric|min:0', // Allow 0 and positive values
    //             'items.*.min_stock' => 'required|numeric|min:0',
    //             'items.*.berat_gr' => 'required|numeric|min:0',
    //             'items.*.jenis_benang' => 'nullable|string|max:20',
    //             'items.*.benang_warna' => 'nullable|string|max:20',
    //             'items.*.acuan_berat' => 'required|numeric|min:0',
    //             'items.*.benang_berat' => 'required|numeric|min:0',
    //             'items.*.spx_pth' => 'nullable|numeric|min:0',
    //             'items.*.spx_htm' => 'nullable|numeric|min:0',
    //             'items.*.krt_pth' => 'nullable|numeric|min:0',
    //             'items.*.krt_htm' => 'nullable|numeric|min:0',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Data tidak valid.',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         // Debug: Log request data untuk troubleshooting
    //         Log::info('MPS Store Request Data:', [
    //             'period_month' => $validatedData['period_month'],
    //             'period_date' => $validatedData['period_date'],
    //             'items_count' => count($itemsData),
    //             'first_item' => $itemsData[0] ?? null
    //         ]);

    //         DB::beginTransaction();

    //         // Create MPS record
    //         $mps = new MasterProductionSchedule();
    //         $mps->period_month = $validatedData['period_month'];
    //         $mps->period_date = $validatedData['period_date'];
    //         $mps->status = $validatedData['status'] ?? 'Draft';
    //         $mps->created_by = auth()->user()->name ?? 'System';
    //         $mps->category = 'ISOCK';
    //         $mps->save();

    //         // Create MPS items
    //         $itemsCreated = 0;
    //         $zeroKebutuhanCount = 0;

    //         foreach ($itemsData as $itemData) {
    //             // Handle null kebutuhan values
    //             $kebutuhan = $itemData['kebutuhan'] ?? 0;
    //             if ($kebutuhan === null || $kebutuhan === '' || $kebutuhan === 'null') {
    //                 $kebutuhan = 0;
    //             }
    //             $kebutuhan = floatval($kebutuhan);

    //             // Skip items with negative kebutuhan
    //             if ($kebutuhan < 0) {
    //                 Log::warning('Skipping item with negative kebutuhan', [
    //                     'artikel_code' => $itemData['artikel_code'],
    //                     'kebutuhan' => $kebutuhan
    //                 ]);
    //                 continue;
    //             }

    //             // Count zero kebutuhan items for logging
    //             if ($kebutuhan === 0.0) {
    //                 $zeroKebutuhanCount++;
    //             }

    //             $item = new MpsItem();
    //             $item->mps_id = $mps->id;
    //             $item->artikel = $itemData['artikel_code'];
    //             $item->kebutuhan = $kebutuhan;
    //             $item->category = 'ISOCK';
    //             $item->min_stock = floatval($itemData['min_stock'] ?? 0);
    //             $item->berat_gr = floatval($itemData['berat_gr'] ?? 0);
    //             $item->jenis_benang = $itemData['jenis_benang'] ?? 'PE 20\'S';
    //             $item->benang_warna = $itemData['benang_warna'] ?? 'PUTIH';
    //             $item->acuan_berat = floatval($itemData['acuan_berat'] ?? 0);
    //             $item->benang_berat = floatval($itemData['benang_berat'] ?? 0);
    //             $item->spx_pth = floatval($itemData['spx_pth'] ?? 0);
    //             $item->spx_htm = floatval($itemData['spx_htm'] ?? 0);
    //             $item->krt_pth = floatval($itemData['krt_pth'] ?? 0);
    //             $item->krt_htm = floatval($itemData['krt_htm'] ?? 0);
    //             $item->save();

    //             $itemsCreated++;
    //         }

    //         // Pastikan minimal ada 1 item yang berhasil disimpan
    //         if ($itemsCreated === 0) {
    //             throw new \Exception('Tidak ada item valid yang dapat disimpan. Pastikan ada minimal satu artikel dengan data yang lengkap.');
    //         }

    //         // Log color selections if provided
    //         if ($request->has('color_selections')) {
    //             $colorSelections = is_string($request->color_selections)
    //                 ? json_decode($request->color_selections, true)
    //                 : $request->color_selections;

    //             Log::info('Color selections saved', [
    //                 'mps_id' => $mps->id,
    //                 'color_selections' => $colorSelections
    //             ]);
    //         }

    //         DB::commit();

    //         // Build success message
    //         $message = "Master Production Schedule berhasil disimpan dengan {$itemsCreated} item.";
    //         if ($zeroKebutuhanCount > 0) {
    //             $message .= " ({$zeroKebutuhanCount} item memiliki kebutuhan = 0)";
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'message' => $message,
    //             'data' => [
    //                 'mps_id' => $mps->id,
    //                 'items_created' => $itemsCreated,
    //                 'zero_kebutuhan_count' => $zeroKebutuhanCount
    //             ],
    //             'redirect' => route('mps-nayla.index')
    //         ]);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         DB::rollback();

    //         Log::error('MPS Validation Error:', [
    //             'errors' => $e->errors(),
    //             'request_data' => $request->all()
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Data tidak valid.',
    //             'errors' => $e->errors()
    //         ], 422);
    //     } catch (\Exception $e) {
    //         DB::rollback();

    //         // Log the actual error for debugging
    //         Log::error('MPS Store Error: ' . $e->getMessage(), [
    //             'trace' => $e->getTraceAsString(),
    //             'request_data' => $request->all(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile()
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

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
