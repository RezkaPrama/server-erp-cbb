<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\BomHeader;
use App\Models\Master\BomItem;
use App\Models\Master\BomSpk;
use App\Models\Master\Product;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yajra\DataTables\Facades\DataTables;

class BomController extends Controller
{
    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:master pelanggan.index|master pelanggan.create|master pelanggan.edit|master pelanggan.delete']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort_if(Gate::denies('bill of materials.index'), 403);

        return view('admin.master.bom.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getData()
    {
        $bomHeader = BomHeader::select([
            'id',
            'product_id',
            'total_production_cost',
            'marketing_cost',
            'hpp',
            'hpp_without_bs',
            'selling_price',
            'profit_margin'
        ])->with('product') // Load relasi product
            ->get()
            ->map(function ($item) {
                // Pastikan relasi product ada sebelum mengambil name
                $item->artikel = $item->product ? $item->product->name : '-';
                return $item;
            });

        return DataTables::of($bomHeader)
            // ->editColumn('artikel', function ($bomHeader) {
            //     return '<span class="text-dark fw-bold">' . $bomHeader->artikel . '</span>';
            // })
            ->editColumn('artikel', function ($row) {
                return '<span class="badge-light-primary">' . $row->artikel . ' </span>';
            })
            ->editColumn('total_production_cost', function ($bomHeader) {
                return moneyFormat($bomHeader->total_production_cost);
            })
            ->editColumn('marketing_cost', function ($bomHeader) {
                return moneyFormat($bomHeader->marketing_cost);
            })
            ->editColumn('hpp', function ($bomHeader) {
                return moneyFormat($bomHeader->hpp);
            })
            ->editColumn('hpp_without_bs', function ($bomHeader) {
                return moneyFormat($bomHeader->hpp_without_bs);
            })
            ->editColumn('selling_price', function ($bomHeader) {
                return moneyFormat($bomHeader->selling_price);
            })
            ->editColumn('profit_margin', function ($bomHeader) {
                return moneyFormat($bomHeader->profit_margin);
            })
            ->rawColumns(['artikel'])
            ->make(true);
    }

    public function downloadTemplate()
    {
        $file = public_path('storage/templates/bom_template.xlsx');

        if (!file_exists($file)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return response()->download($file, 'template_bom.xlsx');
    }

    public function import(Request $request)
    {
        set_time_limit(300); // 5 menit
        ini_set('memory_limit', '512M'); // Tingkatkan memory limit juga

        if (!$request->hasFile('file')) {
            return response()->json(['status' => 'error', 'message' => 'No file uploaded'], 400);
        }

        try {
            DB::beginTransaction();

            $path = $request->file('file')->getRealPath();
            $spreadsheet = IOFactory::load($path);

            // Process each sheet
            $this->processBomSheet($spreadsheet->getSheetByName('ART CBB'));
            $this->processSpkSheet($spreadsheet->getSheetByName('SPK 2'));
            $this->processHandsockSheet($spreadsheet->getSheetByName('HANDSOCKS CBB'));

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Data berhasil diimport']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    private function processBomSheet($worksheet)
    {
        $highestRow = $worksheet->getHighestRow();

        for ($row = 3; $row <= $highestRow; $row++) {
            $name = $worksheet->getCell('B' . $row)->getValue();
            if (empty($name)) continue;

            // Read Product Data
            $ukuran = $worksheet->getCell('C' . $row)->getValue();
            $silinder = $worksheet->getCell('D' . $row)->getValue();
            $kategori = $worksheet->getCell('F' . $row)->getValue();
            $bahan_benang = $worksheet->getCell('G' . $row)->getValue();
            $berat_acuan = $this->getCalculatedValue($worksheet, 'H' . $row);
            $benang_1 = $this->getCalculatedValue($worksheet, 'I' . $row);
            $supplier_benang_1 = $this->getCalculatedValue($worksheet, 'J' . $row);
            $benang_2 = $this->getCalculatedValue($worksheet, 'K' . $row);
            $supplier_benang_2 = $this->getCalculatedValue($worksheet, 'L' . $row);
            $benang_3 = $this->getCalculatedValue($worksheet, 'M' . $row);
            $supplier_benang_3 = $this->getCalculatedValue($worksheet, 'N' . $row);

            $total_production_cost = $this->getCalculatedValue($worksheet, 'CD' . $row);
            $production_cost = $worksheet->getCell('CE' . $row)->getValue();
            $marketing_cost = $worksheet->getCell('CF' . $row)->getValue();
            $hpp = $this->getCalculatedValue($worksheet, 'CG' . $row);
            $bs_5 = $this->getCalculatedValue($worksheet, 'CH' . $row);
            $bs_3 = $this->getCalculatedValue($worksheet, 'CI' . $row);
            $bs_2 = $this->getCalculatedValue($worksheet, 'CJ' . $row);
            $hpp_without_bs = $this->getCalculatedValue($worksheet, 'CK' . $row);
            $selling_price = $worksheet->getCell('CL' . $row)->getValue();
            $profit_margin = $this->getCalculatedValue($worksheet, 'CM' . $row);
            $barcode_pricing = $worksheet->getCell('CO' . $row)->getValue();
            $barcode_pricing_70 = $this->getCalculatedValue($worksheet, 'CP' . $row);
            $price_pcs = $this->getCalculatedValue($worksheet, 'CS' . $row);

            // Create or update product
            $product = Product::updateOrCreate(
                ['name' => $name],
                [
                    'cogs' => $this->convertNumeric($hpp),
                    // Other fields commented out as in original
                ]
            );

            // Create BOM Header
            $bomHeader = BomHeader::create([
                'product_id' => $product->id,
                'size' => $this->convertNumeric($ukuran),
                'silinder' => $this->convertNumeric($silinder),
                'brand' => $kategori,
                'bahan_benang' => $bahan_benang,
                'berat_acuan' => $this->convertNumeric($berat_acuan),
                'benang_1' => $benang_1,
                'supplier_benang_1' => $supplier_benang_1,
                'benang_2' => $benang_2,
                'supplier_benang_2' => $supplier_benang_2,
                'benang_3' => $benang_3,
                'supplier_benang_3' => $supplier_benang_3,
                'total_production_cost' => $this->convertNumeric($total_production_cost),
                'production_cost' => $this->convertNumeric($production_cost),
                'marketing_cost' => $this->convertNumeric($marketing_cost),
                'hpp' => $this->convertNumeric($hpp),
                'bs_5' => $this->convertNumeric($bs_5),
                'bs_3' => $this->convertNumeric($bs_3),
                'bs_2' => $this->convertNumeric($bs_2),
                'hpp_without_bs' => $this->convertNumeric($hpp_without_bs),
                'selling_price' => $this->convertNumeric($selling_price),
                'profit_margin' => $this->convertNumeric($profit_margin),
                'barcode_pricing' => $this->convertNumeric($barcode_pricing),
                'barcode_pricing_70' => $this->convertNumeric($barcode_pricing_70),
                'price_pcs' => $this->convertNumeric($price_pcs),
            ]);

            // Process materials
            $this->processMaterials($worksheet, $row, $bomHeader->id);
        }
    }

    // private function processBomSheet($worksheet)
    // {
    //     $highestRow = $worksheet->getHighestRow();

    //     for ($row = 3; $row <= $highestRow; $row++) {
    //         $name = $worksheet->getCell('B' . $row)->getValue();
    //         if (empty($name)) continue;

    //         // Read Product Data
    //         $ukuran = $worksheet->getCell('C' . $row)->getValue();
    //         $silinder = $worksheet->getCell('D' . $row)->getValue();
    //         $kategori = $worksheet->getCell('F' . $row)->getValue();
    //         $bahan_benang = $worksheet->getCell('G' . $row)->getValue();
    //         $berat_acuan = $this->getCalculatedValue($worksheet, 'H' . $row);
    //         $benang_1 = $this->getCalculatedValue($worksheet, 'I' . $row);
    //         $supplier_benang_1 = $this->getCalculatedValue($worksheet, 'J' . $row);
    //         $benang_2 = $this->getCalculatedValue($worksheet, 'K' . $row);
    //         $supplier_benang_2 = $this->getCalculatedValue($worksheet, 'L' . $row);
    //         $benang_3 = $this->getCalculatedValue($worksheet, 'M' . $row);
    //         $supplier_benang_3 = $this->getCalculatedValue($worksheet, 'N' . $row);

    //         $total_production_cost = $this->getCalculatedValue($worksheet, 'BY' . $row);
    //         $production_cost = $worksheet->getCell('BZ' . $row)->getValue();
    //         $marketing_cost = $worksheet->getCell('CA' . $row)->getValue();
    //         $hpp = $this->getCalculatedValue($worksheet, 'CB' . $row);
    //         $bs_5 = $this->getCalculatedValue($worksheet, 'CC' . $row);
    //         $bs_3 = $this->getCalculatedValue($worksheet, 'CD' . $row);
    //         $bs_2 = $this->getCalculatedValue($worksheet, 'CE' . $row);
    //         $hpp_without_bs = $this->getCalculatedValue($worksheet, 'CF' . $row);
    //         $selling_price = $worksheet->getCell('CG' . $row)->getValue();
    //         $profit_margin = $this->getCalculatedValue($worksheet, 'CH' . $row);
    //         $barcode_pricing = $worksheet->getCell('CJ' . $row)->getValue();
    //         $barcode_pricing_70 = $this->getCalculatedValue($worksheet, 'CK' . $row);
    //         $price_pcs = $this->getCalculatedValue($worksheet, 'CN' . $row);

    //         // Create or update product
    //         $product = Product::updateOrCreate(
    //             ['name' => $name],
    //             [
    //                 'cogs' => $this->convertNumeric($hpp),
    //                 // Other fields commented out as in original
    //             ]
    //         );

    //         // Create BOM Header
    //         $bomHeader = BomHeader::create([
    //             'product_id' => $product->id,
    //             'size' => $this->convertNumeric($ukuran),
    //             'silinder' => $this->convertNumeric($silinder),
    //             'brand' => $kategori,
    //             'bahan_benang' => $bahan_benang,
    //             'berat_acuan' => $this->convertNumeric($berat_acuan),
    //             'benang_1' => $benang_1,
    //             'supplier_benang_1' => $supplier_benang_1,
    //             'benang_2' => $benang_2,
    //             'supplier_benang_2' => $supplier_benang_2,
    //             'benang_3' => $benang_3,
    //             'supplier_benang_3' => $supplier_benang_3,
    //             'total_production_cost' => $this->convertNumeric($total_production_cost),
    //             'production_cost' => $this->convertNumeric($production_cost),
    //             'marketing_cost' => $this->convertNumeric($marketing_cost),
    //             'hpp' => $this->convertNumeric($hpp),
    //             'bs_5' => $this->convertNumeric($bs_5),
    //             'bs_3' => $this->convertNumeric($bs_3),
    //             'bs_2' => $this->convertNumeric($bs_2),
    //             'hpp_without_bs' => $this->convertNumeric($hpp_without_bs),
    //             'selling_price' => $this->convertNumeric($selling_price),
    //             'profit_margin' => $this->convertNumeric($profit_margin),
    //             'barcode_pricing' => $this->convertNumeric($barcode_pricing),
    //             'barcode_pricing_70' => $this->convertNumeric($barcode_pricing_70),
    //             'price_pcs' => $this->convertNumeric($price_pcs),
    //         ]);

    //         // Process materials
    //         $this->processMaterials($worksheet, $row, $bomHeader->id);
    //     }
    // }

    private function processMaterials($worksheet, $row, $bomId)
    {
        $materials = [
            [
                'name' => 'SPANDEX 1',
                'uom' => 'Kg',
                'color' => $worksheet->getCell('O' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('P' . $row)->getValue(),
                'quantity' => $worksheet->getCell('Q' . $row)->getValue(),
                'total_price' => $worksheet->getCell('R' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'S' . $row),
            ],
            [
                'name' => 'SPANDEX 2',
                'uom' => 'Kg',
                'color' => $worksheet->getCell('T' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('U' . $row)->getValue(),
                'quantity' => $worksheet->getCell('V' . $row)->getValue(),
                'total_price' => $worksheet->getCell('W' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'X' . $row),
            ],
            [
                'name' => 'NYLON',
                'uom' => 'Kg',
                'color' => $worksheet->getCell('Y' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('AA' . $row)->getValue(),
                'supplier_celup' => $worksheet->getCell('AB' . $row)->getValue(),
                'quantity' => $worksheet->getCell('AC' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AD' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AE' . $row),
            ],
            [
                'name' => 'PE1',
                'uom' => 'Kg',
                'quantity' => $worksheet->getCell('AF' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AG' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AH' . $row),
            ],
            [
                'name' => 'PE2',
                'uom' => 'Kg',
                'quantity' => $worksheet->getCell('AI' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AJ' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AK' . $row),
            ],
            [
                'name' => 'PE3',
                'uom' => 'Kg',
                'quantity' => $worksheet->getCell('AL' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AM' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AN' . $row),
            ],
            [
                'name' => 'KARET',
                'uom' => 'Kg',
                'color' => $worksheet->getCell('AO' . $row)->getValue(),
                'quantity' => $worksheet->getCell('AP' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AQ' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AR' . $row),
            ],
            [
                'name' => 'PLASTIK SATUAN',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('AS' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('AT' . $row)->getValue(),
                'size' => $worksheet->getCell('AU' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AV' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AW' . $row),
            ],
            [
                'name' => 'PLASTIK LUSINAN',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('AX' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('AY' . $row)->getValue(),
                'size' => $worksheet->getCell('AZ' . $row)->getValue(),
                'total_price' => $worksheet->getCell('BA' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'BB' . $row),
            ],
            [
                'name' => 'HANGER',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('BC' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('BE' . $row)->getValue(),
                'type_name' => $worksheet->getCell('BD' . $row)->getValue(),
                'total_price' => $worksheet->getCell('BG' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'BF' . $row),
            ],
            [
                'name' => 'KERTAS BARCODE',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('BH' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('BI' . $row)->getValue(),
                'total_price' => $worksheet->getCell('BK' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'BJ' . $row),
            ],
            [
                'name' => 'HANTAG',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('BL' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('BN' . $row)->getValue(),
                'type_name' => $worksheet->getCell('BM' . $row)->getValue(),
                'total_price' => $worksheet->getCell('BP' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'BO' . $row),
            ],
            [
                'name' => 'BAN',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('BQ' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('BS' . $row)->getValue(),
                'type_name' => $worksheet->getCell('BR' . $row)->getValue(),
                'total_price' => $worksheet->getCell('BU' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'BT' . $row),
            ],
            [
                'name' => 'STRUK',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('BV' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('BY' . $row)->getValue(),
                'type_name' => $worksheet->getCell('BX' . $row)->getValue(),
                'total_price' => $worksheet->getCell('CA' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'BZ' . $row),
                'penjepit_alumunium' => $worksheet->getCell('BW' . $row)->getValue(),
                'packaging' => $worksheet->getCell('CW' . $row)->getValue(),
            ],
            [
                'name' => 'MAKLOON',
                'uom' => 'Pcs',
                'quantity' => 0,
                'total_price' => 0,
                'supplier_name' => $worksheet->getCell('CC' . $row)->getValue(),
                'price_per_unit' => $worksheet->getCell('CB' . $row)->getValue(),
            ],
            // [
            //     'name' => 'PENJEPIT',
            //     'uom' => 'Pcs',
            //     'quantity' => 1,
            //     'penjepit_alumunium' => $worksheet->getCell('BW' . $row)->getValue(),
            // ],
        ];

        foreach ($materials as $material) {
            BomItem::create([
                'bom_id' => $bomId,
                'name' => $material['name'],
                'uom' => $material['uom'],
                'supplier_name' => $material['supplier_name'] ?? null,
                'type_name' => $material['type_name'] ?? null,
                'color' => $material['color'] ?? null,
                'size' => $material['size'] ?? null,
                'type' => $material['name'],
                'penjepit_alumunium' => $material['penjepit_alumunium'] ?? null,
                'packaging' => $material['packaging'] ?? null,
                'quantity' => $this->convertNumeric($material['quantity'] ?? 0),
                'price_per_unit' => $this->convertNumeric($material['price_per_unit'] ?? 0),
                'total_price' => $this->convertNumeric($material['total_price'] ?? 0)
            ]);
        }
    }

    private function processSpkSheet($worksheet)
    {
        $highestRow = $worksheet->getHighestRow();

        for ($row = 3; $row <= $highestRow; $row++) {
            $name = $worksheet->getCell('B' . $row)->getValue();
            if (empty($name)) continue;

            $product = Product::where('name', $name)->first();
            if (!$product) continue;

            BomSpk::create([
                'product_id' => $product->id,

                // head
                'benang' => $worksheet->getCell('G' . $row)->getCalculatedValue(),
                'file' => $worksheet->getCell('F' . $row)->getCalculatedValue(),
                'spandex_1' => $worksheet->getCell('H' . $row)->getCalculatedValue(),
                'supplier_spandex_1' => $worksheet->getCell('I' . $row)->getCalculatedValue(),
                'qty_spandex_1' => $worksheet->getCell('J' . $row)->getValue(),

                'spandex_2' => $worksheet->getCell('K' . $row)->getValue(),
                'supplier_spandex_2' => $worksheet->getCell('L' . $row)->getValue(),
                'qty_spandex_2' => $worksheet->getCell('M' . $row)->getValue(),

                'karet' => $worksheet->getCell('N' . $row)->getCalculatedValue(),
                'qty_karet' => $worksheet->getCell('O' . $row)->getValue(),

                'nylon_1' => $worksheet->getCell('P' . $row)->getCalculatedValue(),
                'qty_nylon_1' => $worksheet->getCell('Q' . $row)->getValue(),

                'pe_1' => $worksheet->getCell('R' . $row)->getCalculatedValue(),
                'qty_pe_1' => $worksheet->getCell('S' . $row)->getValue(),
                'pe_2' => $worksheet->getCell('T' . $row)->getCalculatedValue(),
                'qty_pe_2' => $worksheet->getCell('U' . $row)->getValue(),
                'pe_3' => $worksheet->getCell('V' . $row)->getCalculatedValue(),
                'qty_pe_3' => $worksheet->getCell('W' . $row)->getValue(),

                'nylon_skc_1' => $worksheet->getCell('X' . $row)->getValue(),
                'qty_nylon_skc_1' => $worksheet->getCell('Y' . $row)->getValue(),
                'nylon_skc_2' => $worksheet->getCell('Z' . $row)->getValue(),
                'qty_nylon_skc_2' => $worksheet->getCell('AA' . $row)->getValue(),
                'nylon_skc_3' => $worksheet->getCell('AB' . $row)->getValue(),
                'qty_nylon_skc_3' => $worksheet->getCell('AC' . $row)->getValue(),
                'nylon_skc_4' => $worksheet->getCell('AD' . $row)->getValue(),
                'qty_nylon_skc_4' => $worksheet->getCell('AE' . $row)->getValue(),

                // Karet 1 Specifications for HT 168
                'karet_1_panjang_HT_168' => $worksheet->getCell('AG' . $row)->getValue(),
                'karet_1_lebar_HT_168' => $worksheet->getCell('AH' . $row)->getValue(),
                'karet_1_putaran_HT_168' => $worksheet->getCell('AI' . $row)->getValue(),

                // Body Specifications for HT 168
                'body_1_panjang_HT_168' => $worksheet->getCell('AM' . $row)->getValue(),
                'body_1_putaran_HT_168' => $worksheet->getCell('AN' . $row)->getValue(),
                'body_1_lebar_HT_168' => $worksheet->getCell('AO' . $row)->getValue(),
                'body_1_tarikan_HT_168' => $worksheet->getCell('AP' . $row)->getValue(),

                'body_2_panjang_HT_168' => $worksheet->getCell('AQ' . $row)->getValue(),
                'body_2_putaran_HT_168' => $worksheet->getCell('AR' . $row)->getValue(),
                'body_2_lebar_HT_168' => $worksheet->getCell('AS' . $row)->getValue(),
                'body_2_tarikan_HT_168' => $worksheet->getCell('AT' . $row)->getValue(),

                // Karet 2 Specifications for HT 168
                'karet_2_panjang_HT_168' => $worksheet->getCell('AJ' . $row)->getValue(),
                'karet_2_lebar_HT_168' => $worksheet->getCell('AK' . $row)->getValue(),
                'karet_2_putaran_HT_168' => $worksheet->getCell('AL' . $row)->getValue(),

                // DK 168 Specifications
                // Karet 1 Specifications for DK 168
                'karet_1_panjang_DK_168' => $worksheet->getCell('AV' . $row)->getValue(),
                'karet_1_lebar_DK_168' => $worksheet->getCell('AW' . $row)->getValue(),
                'karet_1_putaran_DK_168' => $worksheet->getCell('AX' . $row)->getValue(),

                // Body Specifications for DK 168
                'body_1_panjang_DK_168' => $worksheet->getCell('BB' . $row)->getValue(),
                'body_1_putaran_DK_168' => $worksheet->getCell('BC' . $row)->getValue(),
                'body_1_lebar_DK_168' => $worksheet->getCell('BD' . $row)->getValue(),
                'body_1_tarikan_DK_168' => $worksheet->getCell('BE' . $row)->getValue(),

                'body_2_panjang_DK_168' => $worksheet->getCell('BF' . $row)->getValue(),
                'body_2_putaran_DK_168' => $worksheet->getCell('BG' . $row)->getValue(),
                'body_2_lebar_DK_168' => $worksheet->getCell('BH' . $row)->getValue(),
                'body_2_tarikan_DK_168' => $worksheet->getCell('BI' . $row)->getValue(),

                // Karet 2 Specifications for DK 168
                'karet_2_panjang_DK_168' => $worksheet->getCell('AY' . $row)->getValue(),
                'karet_2_lebar_DK_168' => $worksheet->getCell('AZ' . $row)->getValue(),
                'karet_2_putaran_DK_168' => $worksheet->getCell('BA' . $row)->getValue(),
            ]);
        }
    }

    private function processHandsockSheet($worksheet)
    {
        $highestRow = $worksheet->getHighestRow();

        for ($row = 3; $row <= $highestRow; $row++) {
            $name = $worksheet->getCell('B' . $row)->getValue();
            if (empty($name)) continue;

            $total_production_cost = $this->getCalculatedValue($worksheet, 'AD' . $row);
            $production_cost = $worksheet->getCell('AE' . $row)->getValue();
            $hpp = $this->getCalculatedValue($worksheet, 'AF' . $row);
            $selling_price = $this->getCalculatedValue($worksheet, 'AG' . $row);
            $profit_margin = $this->getCalculatedValue($worksheet, 'AH' . $row);

            // Create or update product
            $product = Product::updateOrCreate(
                ['name' => $name],
                [
                    'price_buy' => $this->convertNumeric($hpp),
                    'price_sell' => $this->convertNumeric($selling_price),
                    'margin' => $this->convertNumeric($profit_margin),
                    'id_category' => 1,
                    'kategori' => 'HANDSOCKS',
                    'status' => 'Active'
                ]
            );

            // Create BOM Header
            $bomHeader = BomHeader::create([
                'product_id' => $product->id,
                'total_production_cost' => $this->convertNumeric($total_production_cost),
                'production_cost' => $this->convertNumeric($production_cost),
                'hpp' => $this->convertNumeric($hpp),
                'selling_price' => $this->convertNumeric($selling_price),
                'profit_margin' => $this->convertNumeric($profit_margin),
            ]);

            // Process materials for handsock
            $this->processHandsockMaterials($worksheet, $row, $bomHeader->id);
        }
    }

    private function processHandsockMaterials($worksheet, $row, $bomId)
    {
        $materials = [
            [
                'name' => 'KAIN',
                'uom' => 'Kg',
                'quantity' => $worksheet->getCell('C' . $row)->getValue(),
                'total_price' => $worksheet->getCell('D' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'E' . $row),
            ],
            [
                'name' => 'Benang',
                'uom' => 'Kg',
                'quantity' => $worksheet->getCell('F' . $row)->getValue(),
                'total_price' => $worksheet->getCell('G' . $row)->getValue(),
                'price_per_unit' => $worksheet->getCell('I' . $row)->getValue(),
                'supplier_name' => $worksheet->getCell('H' . $row)->getValue(),
            ],
            [
                'name' => 'PLASTIK',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('J' . $row)->getValue(),
                'size' => $worksheet->getCell('K' . $row)->getValue(),
                'total_price' => $worksheet->getCell('L' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'M' . $row),
                'supplier_name' => $worksheet->getCell('N' . $row)->getValue(),
            ],
            [
                'name' => 'Pack',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('O' . $row)->getValue(),
                'size' => $worksheet->getCell('P' . $row)->getValue(),
                'total_price' => $worksheet->getCell('Q' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'R' . $row),
                'supplier_name' => $worksheet->getCell('S' . $row)->getValue(),
            ],
            [
                'name' => 'HANGER',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('T' . $row)->getValue(),
                'total_price' => $worksheet->getCell('U' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'V' . $row),
                'supplier_name' => $worksheet->getCell('W' . $row)->getValue(),
            ],
            [
                'name' => 'KERTAS STIKER',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('X' . $row)->getValue(),
                'total_price' => $worksheet->getCell('Y' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'Z' . $row),
                'supplier_name' => $worksheet->getCell('AA' . $row)->getValue(),
            ],
            [
                'name' => 'HANTAG',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('AB' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AC' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AD' . $row),
                'supplier_name' => $worksheet->getCell('AE' . $row)->getValue(),
            ],
            [
                'name' => 'BAN',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('AF' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AG' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AH' . $row),
                'supplier_name' => $worksheet->getCell('AI' . $row)->getValue(),
            ],
            [
                'name' => 'MAKLOON',
                'uom' => 'Pcs',
                'quantity' => $worksheet->getCell('AJ' . $row)->getValue(),
                'total_price' => $worksheet->getCell('AK' . $row)->getValue(),
                'price_per_unit' => $this->getCalculatedValue($worksheet, 'AL' . $row),
                'supplier_name' => $worksheet->getCell('AM' . $row)->getValue(),
            ],
        ];

        foreach ($materials as $material) {
            BomItem::create([
                'bom_id' => $bomId,
                'name' => $material['name'],
                'uom' => $material['uom'],
                'supplier_name' => $material['supplier_name'] ?? null,
                'color' => $material['color'] ?? null,
                'size' => $material['size'] ?? null,
                'type' => $material['name'],
                'quantity' => $this->convertNumeric($material['quantity'] ?? 0),
                'price_per_unit' => $this->convertNumeric($material['price_per_unit'] ?? 0),
                'total_price' => $this->convertNumeric($material['total_price'] ?? 0)
            ]);
        }
    }

    // You may need to modify this method to accept the new coordinate format
    private function getCalculatedValue($worksheet, $coordinate)
    {
        $cell = $worksheet->getCell($coordinate);
        return $cell->getCalculatedValue();
    }

    private function convertNumeric($value)
    {
        if (is_numeric($value)) {
            return $value;
        } elseif (is_string($value) && preg_match('/^\d+(\.\d+)?$/', $value)) {
            return (float) $value;
        } else {
            return 0;
        }
    }
}
