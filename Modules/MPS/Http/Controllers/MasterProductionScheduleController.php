<?php

namespace Modules\MPS\Http\Controllers;

use App\Models\Master\Product;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\MPS\Entities\MasterProductionSchedule;
use Modules\MPS\Entities\MpsItem;
use Modules\MPS\Entities\MpsTemplateParker;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MasterProductionScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterProductionSchedule::with(['items'])
            ->where('category', 'PARKER');

        // Filter by month if provided
        if ($request->filled('month')) {
            $query->byMonth($request->month);
        }

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $mps = $query->orderBy('period_date', 'desc')->paginate(10);

        return view('mps::index', compact('mps'));
    }

    public function create()
    {
        // Ambil semua template yang aktif, dikelompokkan berdasarkan kategori
        $templates = MpsTemplateParker::orderBy('category')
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

        return view('mps::create', compact('templatesWithChildren'));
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
        $template = MpsTemplateParker::where('artikel_code', $artikelCode)->first();

        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        // Hitung nilai berdasarkan kebutuhan
        $calculated = $this->calculateValues($template, $kebutuhan);

        // Cek apakah memiliki children
        $baseArticle = $this->extractBaseArticle($artikelCode);
        $children = MpsTemplateParker::where('artikel_code', '!=', $artikelCode)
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
        $template = MpsTemplateParker::where('artikel_code', $artikelCode)->first();

        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        // Calculate values
        $calculated = $this->calculateValues($template->berat_gr, $kebutuhan);

        // Get children if exists
        $children = [];
        if ($template->has_children) {
            $childTemplates = MpsTemplateParker::where('parent_artikel_code', $artikelCode)->get();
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

            // Validasi items data
            if (empty($itemsData) || !is_array($itemsData)) {
                throw new \Exception('Tidak ada item yang akan disimpan. Pastikan ada minimal satu artikel.');
            }

            // Validasi setiap item
            $validator = \Illuminate\Support\Facades\Validator::make(['items' => $itemsData], [
                'items' => 'required|array|min:1',
                'items.*.artikel_code' => 'required|string|max:255',
                // 'items.*.kebutuhan' => 'required|numeric|min:0', // Allow 0 and positive values
                'items.*.min_stock' => 'required|numeric|min:0',
                'items.*.berat_gr' => 'required|numeric|min:0',
                'items.*.jenis_benang' => 'nullable|string|max:20',
                'items.*.benang_warna' => 'nullable|string|max:20',
                'items.*.acuan_berat' => 'required|numeric|min:0',
                'items.*.benang_berat' => 'required|numeric|min:0',
                'items.*.spx_pth' => 'nullable|numeric|min:0',
                'items.*.spx_htm' => 'nullable|numeric|min:0',
                'items.*.krt_pth' => 'nullable|numeric|min:0',
                'items.*.krt_htm' => 'nullable|numeric|min:0',

                'items.*.hangtag' => 'nullable|numeric|min:0',
                'items.*.hanger' => 'nullable|numeric|min:0',
                'items.*.plastik' => 'nullable|numeric|min:0',
                'items.*.pack' => 'nullable|numeric|min:0',
                'items.*.struk' => 'nullable|numeric|min:0',
                'items.*.penjepit_alumunium' => 'nullable|string|in:ya,tidak',
            ]);

            if ($validator->fails()) {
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
                'items_count' => count($itemsData),
                'first_item' => $itemsData[0] ?? null
            ]);

            DB::beginTransaction();

            // Create MPS record
            $mps = new MasterProductionSchedule();
            $mps->period_month = $validatedData['period_month'];
            $mps->period_date = $validatedData['period_date'];
            $mps->status = $validatedData['status'] ?? 'Draft';
            $mps->created_by = auth()->user()->name ?? 'System';
            $mps->category = 'PARKER';
            $mps->save();

            // Create MPS items
            $itemsCreated = 0;
            $zeroKebutuhanCount = 0;

            foreach ($itemsData as $itemData) {
                // Handle null kebutuhan values
                $kebutuhan = $itemData['kebutuhan'] ?? 0;
                if ($kebutuhan === null || $kebutuhan === '' || $kebutuhan === 'null') {
                    $kebutuhan = 0;
                }
                $kebutuhan = floatval($kebutuhan);

                // Skip items with negative kebutuhan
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
                $item->category = 'PARKER';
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

            Log::info('MPS Item Data:', [
                'artikel_code' => $itemData['artikel_code'],
                'hangtag' => $itemData['hangtag'] ?? 'not_set',
                'hanger' => $itemData['hanger'] ?? 'not_set',
                'plastik' => $itemData['plastik'] ?? 'not_set',
                'pack' => $itemData['pack'] ?? 'not_set',
                'struk' => $itemData['struk'] ?? 'not_set',
                'penjepit_alumunium' => $itemData['penjepit_alumunium'] ?? 'not_set'
            ]);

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
                'redirect' => route('master-production-schedule.index')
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

    // public function store(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'period_month' => 'required|string|regex:/^\d{4}-\d{2}$/',
    //             'items' => 'required|array|min:1',
    //             // 'items.*.artikel_code' => 'required|exists:mps_templates,artikel_code',
    //             'items.*.kebutuhan' => 'required|integer|min:1',
    //             'items.*.min_stock' => 'required|integer|min:0',
    //         ]);
    //     } catch (ValidationException $e) {
    //         // Jika AJAX request, return JSON error
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation failed',
    //                 'errors' => $e->validator->errors()
    //             ], 422);
    //         }

    //         return redirect()->back()->withErrors($e->validator)->withInput();
    //     }

    //     DB::beginTransaction();
    //     try {
    //         // Check if MPS for this period already exists
    //         $existingMps = MasterProductionSchedule::where('period_month', $request->period_month)->first();
    //         if ($existingMps) {
    //             throw new \Exception("MPS untuk periode {$request->period_month} sudah ada");
    //         }

    //         // Create MPS header
    //         $mps = MasterProductionSchedule::create([
    //             'period_month' => $request->period_month,
    //             'period_date' => Carbon::createFromFormat('Y-m', $request->period_month)->startOfMonth(),
    //             'status' => 'Draft',
    //             'created_by' => auth()->user()->name ?? 'System'
    //         ]);

    //         // Get color selections from request
    //         $colorSelections = [];
    //         if ($request->has('color_selections')) {
    //             $colorSelections = json_decode($request->color_selections, true) ?? [];
    //         }

    //         // Create MPS items berdasarkan template
    //         foreach ($request->items as $item) {
    //             $template = MpsItem::where('artikel_code', $item['artikel_code'])->first();
    //             if (!$template) {
    //                 throw new \Exception("Template untuk artikel {$item['artikel_code']} tidak ditemukan");
    //             }

    //             // Hitung nilai berdasarkan kebutuhan
    //             $calculatedValues = $template->getCalculatedValues($item['kebutuhan']);

    //             // Apply color selections if available
    //             $uniqueKey = $item['artikel_code'] . '_' . $template->benang_warna;
    //             if (isset($colorSelections[$uniqueKey])) {
    //                 $colors = $colorSelections[$uniqueKey];

    //                 // Calculate color-specific values
    //                 $acuanBerat = $calculatedValues['acuan_berat'];
    //                 $spxPutih = $colors['spx_putih'] ? ($acuanBerat / 100) * 20 : 0;
    //                 $spxHitam = $colors['spx_hitam'] ? ($acuanBerat / 100) * 20 : 0;
    //                 $krtPutih = $colors['karet_putih'] ? ($acuanBerat / 100) * 5 : 0;
    //                 $krtHitam = $colors['karet_hitam'] ? ($acuanBerat / 100) * 5 : 0;

    //                 // Update calculated values with color-specific calculations
    //                 $calculatedValues['spx_pth'] = $spxPutih;
    //                 $calculatedValues['spx_htm'] = $spxHitam;
    //                 $calculatedValues['krt_pth'] = $krtPutih;
    //                 $calculatedValues['krt_htm'] = $krtHitam;
    //             }

    //             $mpsItem = MpsItem::create([
    //                 'mps_id' => $mps->id,
    //                 'artikel' => $item['artikel_code'],
    //                 'kebutuhan' => $item['kebutuhan'],
    //                 'min_stock' => $item['min_stock'],
    //                 'berat_gr' => $template->berat_gr,
    //                 'jenis_benang' => $template->jenis_benang,
    //                 'benang_warna' => $template->benang_warna,
    //                 'acuan_berat' => $calculatedValues['acuan_berat'],
    //                 'benang_berat' => $calculatedValues['benang_berat'],
    //                 'spx_pth' => $calculatedValues['spx_pth'] ?? 0,
    //                 'spx_htm' => $calculatedValues['spx_htm'] ?? 0,
    //                 'krt_pth' => $calculatedValues['krt_pth'] ?? 0,
    //                 'krt_htm' => $calculatedValues['krt_htm'] ?? 0,
    //             ]);
    //         }

    //         DB::commit();

    //         // Return JSON response for AJAX requests
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Master Production Schedule berhasil dibuat',
    //                 'redirect' => route('mps::index'),
    //                 'data' => [
    //                     'mps_id' => $mps->id,
    //                     'period_month' => $mps->period_month,
    //                     'items_count' => count($request->items)
    //                 ]
    //             ]);
    //         }

    //         // Fallback for non-AJAX requests
    //         return redirect()->route('mps::index')
    //             ->with('success', 'Master Production Schedule berhasil dibuat');
    //     } catch (\Exception $e) {
    //         DB::rollback();

    //         // Log the error for debugging
    //         Log::error('MPS Store Error: ' . $e->getMessage(), [
    //             'request_data' => $request->all(),
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         // Return JSON error for AJAX requests
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
    //                 'error_details' => config('app.debug') ? [
    //                     'file' => $e->getFile(),
    //                     'line' => $e->getLine(),
    //                     'trace' => $e->getTraceAsString()
    //                 ] : null
    //             ], 500);
    //         }

    //         return redirect()->back()
    //             ->withInput()
    //             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    //     }
    // }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'period_month' => 'required|string|regex:/^\d{4}-\d{2}$/',
    //         'items' => 'required|array|min:1',
    //         'items.*.artikel_code' => 'required|exists:mps_templates,artikel_code',
    //         'items.*.kebutuhan' => 'required|integer|min:1',
    //         'items.*.min_stock' => 'required|integer|min:0',
    //     ]);

    //     DB::beginTransaction();

    //     try {
    //         // Create MPS header
    //         $mps = MasterProductionSchedule::create([
    //             'period_month' => $request->period_month,
    //             'period_date' => Carbon::createFromFormat('Y-m', $request->period_month)->startOfMonth(),
    //             'status' => 'Draft',
    //             'created_by' => auth()->user()->name ?? 'System'
    //         ]);

    //         // Create MPS items berdasarkan template
    //         foreach ($request->items as $item) {
    //             $template = MpsTemplateParker::where('artikel_code', $item['artikel_code'])->first();

    //             if (!$template) {
    //                 throw new \Exception("Template untuk artikel {$item['artikel_code']} tidak ditemukan");
    //             }

    //             // Hitung nilai berdasarkan kebutuhan
    //             $calculatedValues = $template->getCalculatedValues($item['kebutuhan']);

    //             $mpsItem = MpsItem::create([
    //                 'mps_id' => $mps->id,
    //                 'artikel' => $item['artikel_code'],
    //                 'kebutuhan' => $item['kebutuhan'],
    //                 'min_stock' => $item['min_stock'],
    //                 'berat_gr' => $template->berat_gr,
    //                 'jenis_benang' => $template->jenis_benang,
    //                 'benang_warna' => $template->benang_warna,
    //                 'acuan_berat' => $calculatedValues['acuan_berat'],
    //                 'benang_berat' => $calculatedValues['benang_berat'],
    //                 'spx_pth' => $calculatedValues['spx_pth'],
    //                 'spx_htm' => $calculatedValues['spx_htm'],
    //                 'krt_pth' => $calculatedValues['krt_pth'],
    //                 'krt_htm' => $calculatedValues['krt_htm'],
    //             ]);
    //         }

    //         DB::commit();

    //         return redirect()->route('mps::index')
    //             ->with('success', 'Master Production Schedule berhasil dibuat');
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return redirect()->back()
    //             ->withInput()
    //             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    //     }
    // }

    // public function create()
    // {
    //     // Ambil semua template yang aktif, dikelompokkan berdasarkan kategori
    //     // $templates = MpsTemplateParker::active()
    //     $templates = MpsTemplateParker::orderBy('category')
    //         ->orderBy('artikel_code')
    //         ->get()
    //         ->groupBy('category');

    //     $categories = ['ME', 'MP', 'MT', 'PSQ', 'PSH', 'PSM', 'MPR'];

    //     return view('mps::create', compact('templates'));
    // }

    // API endpoint untuk mendapatkan data template
    // public function getTemplateData(Request $request)
    // {
    //     $artikelCode = $request->get('artikel_code');
    //     $kebutuhan = $request->get('kebutuhan', 1);

    //     $template = MpsTemplateParker::where('artikel_code', $artikelCode)->first();

    //     if (!$template) {
    //         return response()->json(['error' => 'Template tidak ditemukan'], 404);
    //     }

    //     $calculatedValues = $template->getCalculatedValues($kebutuhan);

    //     return response()->json([
    //         'template' => $template,
    //         'calculated' => $calculatedValues
    //     ]);
    // }

    public function show($id)
    {
        $mps = MasterProductionSchedule::with(['items.product'])->findOrFail($id);

        return view('mps::show', compact('mps'));
    }

    public function edit($id)
    {
        $mps = MasterProductionSchedule::with(['items'])->findOrFail($id);
        $products = Product::select('id', 'name', 'art', 'weight')
            ->whereNotNull('art')
            ->whereNotNull('weight')
            ->orderBy('name')
            ->get();

        return view('mps::edit', compact('mps', 'products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'period_month' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'items' => 'required|array|min:1',
            'items.*.artikel' => 'required|string',
            'items.*.kebutuhan' => 'required|integer|min:1',
            'items.*.min_stock' => 'required|integer|min:0',
            'items.*.jenis_benang' => 'required|string',
            'items.*.benang_warna' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $mps = MasterProductionSchedule::findOrFail($id);

            // Update MPS header
            $mps->update([
                'period_month' => $request->period_month,
                'period_date' => Carbon::createFromFormat('Y-m', $request->period_month)->startOfMonth(),
                'updated_by' => auth()->user()->name ?? 'System'
            ]);

            // Delete existing items
            $mps->items()->delete();

            // Create new items
            foreach ($request->items as $item) {
                $product = Product::where('art', $item['artikel'])->first();

                if (!$product) {
                    throw new \Exception("Product dengan artikel {$item['artikel']} tidak ditemukan");
                }

                $mpsItem = new MpsItem([
                    'mps_id' => $mps->id,
                    'artikel' => $item['artikel'],
                    'kebutuhan' => $item['kebutuhan'],
                    'min_stock' => $item['min_stock'],
                    'berat_gr' => $product->weight,
                    'jenis_benang' => $item['jenis_benang'],
                    'benang_warna' => $item['benang_warna'],
                ]);

                $mpsItem->recalculateValues();
                $mpsItem->save();
            }

            DB::commit();

            return redirect()->route('mps::index')
                ->with('success', 'Master Production Schedule berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $mps = MasterProductionSchedule::findOrFail($id);
            $mps->delete();

            return redirect()->route('mps::index')
                ->with('success', 'Master Production Schedule berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Method untuk mengubah status MPS
    public function changeStatus($id, $status)
    {
        $validStatuses = ['Draft', 'Active', 'Closed'];

        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Status tidak valid');
        }

        try {
            $mps = MasterProductionSchedule::findOrFail($id);
            $mps->update([
                'status' => $status,
                'updated_by' => auth()->user()->name ?? 'System'
            ]);

            return redirect()->back()
                ->with('success', "Status MPS berhasil diubah menjadi {$status}");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // API method untuk mendapatkan data product berdasarkan artikel
    public function getProductByArtikel(Request $request)
    {
        $artikel = $request->get('artikel');

        $product = Product::where('art', $artikel)
            ->select('id', 'name', 'art', 'weight')
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product tidak ditemukan'], 404);
        }

        return response()->json($product);
    }

    public function exportExcel($mpsId)
    {
        // Ambil data MPS
        $mps = MasterProductionSchedule::findOrFail($mpsId);
        
        // Ambil semua items dengan grouping berdasarkan category
        $categories = MpsItem::where('mps_id', $mpsId)
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        $spreadsheet = new Spreadsheet();
        
        // Hapus sheet default
        $spreadsheet->removeSheetByIndex(0);
        
        foreach ($categories as $index => $category) {
            $this->createCategorySheet($spreadsheet, $mps, $category, $index);
        }
        
        // Set active sheet to first sheet
        $spreadsheet->setActiveSheetIndex(0);
        
        // Generate filename
        $filename = 'MPS_' . $category . '_' . $mps->period_month . '_' . date('YmdHis') . '.xlsx';
        
        // Create writer and download
        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
    
    private function createCategorySheet($spreadsheet, $mps, $category, $sheetIndex)
    {
        // Buat worksheet baru
        $worksheet = $spreadsheet->createSheet($sheetIndex);
        $worksheet->setTitle($category);
        
        // Set header utama
        $worksheet->setCellValue('A1', 'REKAP KEBUTUHAN ARTIKEL ' . strtoupper($category) . ' DAN SEKOLAHAN');
        $worksheet->mergeCells('A1:AF1');
        
        // Style header utama
        $worksheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E6E6FA']
            ]
        ]);
        
        // Set header kolom
        $headers = [
            'A3' => 'ARTIKEL',
            'B3' => 'KEBUTUHAN',
            'C3' => 'MIN STOCK',
            'D3' => 'BERAT (Gr)',
            'E3' => 'JENIS BENANG',
            'F3' => 'ACUAN BERAT',
            'G3' => 'BENANG WARNA',
            'H3' => 'BERAT',
            'I3' => 'SPX PTh',
            'J3' => 'SPX HTm',
            'K3' => 'KRT PTh',
            'L3' => 'KRT HTm'
        ];
        
        foreach ($headers as $cell => $header) {
            $worksheet->setCellValue($cell, $header);
        }
        
        // Style header kolom
        $worksheet->getStyle('A3:L3')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D3D3D3']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ]
            ]
        ]);
        
        // Ambil data items untuk category ini, diurutkan berdasarkan benang_warna
        $items = MpsItem::where('mps_id', $mps->id)
            ->where('category', $category)
            ->orderBy('benang_warna')
            ->orderBy('artikel')
            ->get();
        
        // Group by benang_warna
        $groupedItems = $items->groupBy('benang_warna');
        
        $currentRow = 4;
        $grandTotals = [
            'kebutuhan' => 0,
            'benang_berat' => 0,
            'spx_pth' => 0,
            'spx_htm' => 0,
            'krt_pth' => 0,
            'krt_htm' => 0
        ];
        
        foreach ($groupedItems as $warnabenang => $warnaItems) {
            $subtotals = [
                'kebutuhan' => 0,
                'benang_berat' => 0,
                'spx_pth' => 0,
                'spx_htm' => 0,
                'krt_pth' => 0,
                'krt_htm' => 0
            ];
            
            // Tulis data items untuk warna benang ini
            foreach ($warnaItems as $item) {
                $worksheet->setCellValue('A' . $currentRow, $item->artikel);
                $worksheet->setCellValue('B' . $currentRow, $item->kebutuhan);
                $worksheet->setCellValue('C' . $currentRow, $item->min_stock);
                $worksheet->setCellValue('D' . $currentRow, $item->berat_gr);
                $worksheet->setCellValue('E' . $currentRow, $item->jenis_benang);
                $worksheet->setCellValue('F' . $currentRow, $item->acuan_berat);
                $worksheet->setCellValue('G' . $currentRow, $item->benang_warna);
                $worksheet->setCellValue('H' . $currentRow, $item->benang_berat);
                $worksheet->setCellValue('I' . $currentRow, $item->spx_pth);
                $worksheet->setCellValue('J' . $currentRow, $item->spx_htm);
                $worksheet->setCellValue('K' . $currentRow, $item->krt_pth);
                $worksheet->setCellValue('L' . $currentRow, $item->krt_htm);
                
                // Akumulasi subtotal
                $subtotals['kebutuhan'] += $item->kebutuhan;
                $subtotals['benang_berat'] += $item->benang_berat;
                $subtotals['spx_pth'] += $item->spx_pth;
                $subtotals['spx_htm'] += $item->spx_htm;
                $subtotals['krt_pth'] += $item->krt_pth;
                $subtotals['krt_htm'] += $item->krt_htm;
                
                // Style data row
                $worksheet->getStyle('A' . $currentRow . ':L' . $currentRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ]
                    ]
                ]);
                
                $currentRow++;
            }
            
            // Tulis subtotal untuk warna benang ini
            $worksheet->setCellValue('A' . $currentRow, 'SUBTOTAL ' . strtoupper($warnabenang));
            $worksheet->setCellValue('B' . $currentRow, $subtotals['kebutuhan']);
            $worksheet->setCellValue('H' . $currentRow, $subtotals['benang_berat']);
            $worksheet->setCellValue('I' . $currentRow, $subtotals['spx_pth']);
            $worksheet->setCellValue('J' . $currentRow, $subtotals['spx_htm']);
            $worksheet->setCellValue('K' . $currentRow, $subtotals['krt_pth']);
            $worksheet->setCellValue('L' . $currentRow, $subtotals['krt_htm']);
            
            // Style subtotal row
            $worksheet->getStyle('A' . $currentRow . ':L' . $currentRow)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFFF99']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ]
                ]
            ]);
            
            // Akumulasi grand total
            $grandTotals['kebutuhan'] += $subtotals['kebutuhan'];
            $grandTotals['benang_berat'] += $subtotals['benang_berat'];
            $grandTotals['spx_pth'] += $subtotals['spx_pth'];
            $grandTotals['spx_htm'] += $subtotals['spx_htm'];
            $grandTotals['krt_pth'] += $subtotals['krt_pth'];
            $grandTotals['krt_htm'] += $subtotals['krt_htm'];
            
            $currentRow++;
        }
        
        // Tulis Grand Total
        $worksheet->setCellValue('A' . $currentRow, 'GRAND TOTAL');
        $worksheet->setCellValue('B' . $currentRow, $grandTotals['kebutuhan']);
        $worksheet->setCellValue('H' . $currentRow, $grandTotals['benang_berat']);
        $worksheet->setCellValue('I' . $currentRow, $grandTotals['spx_pth']);
        $worksheet->setCellValue('J' . $currentRow, $grandTotals['spx_htm']);
        $worksheet->setCellValue('K' . $currentRow, $grandTotals['krt_pth']);
        $worksheet->setCellValue('L' . $currentRow, $grandTotals['krt_htm']);
        
        // Style grand total row
        $worksheet->getStyle('A' . $currentRow . ':L' . $currentRow)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '90EE90']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THICK,
                ]
            ]
        ]);
        
        // Auto size columns
        foreach (range('A', 'L') as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Set row height for header
        $worksheet->getRowDimension(1)->setRowHeight(25);
        $worksheet->getRowDimension(3)->setRowHeight(20);
    }
    
    public function exportAllCategories($mpsId)
    {
        // Method untuk export semua kategori dalam satu file Excel
        return $this->exportExcel($mpsId);
    }
}
