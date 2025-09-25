<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class MpsReportExport implements WithMultipleSheets
{
    use Exportable;

    protected $mpsData;
    protected $kebutuhanData;
    protected $aksesorisData;
    protected $categories;
    protected $selectedPeriod;
    protected $exportType;

    public function __construct($mpsData, $kebutuhanData, $aksesorisData, $categories, $selectedPeriod, $exportType = 'all')
    {
        $this->mpsData = $mpsData;
        $this->kebutuhanData = $kebutuhanData;
        $this->aksesorisData = $aksesorisData;
        $this->categories = $categories;
        $this->selectedPeriod = $selectedPeriod;
        $this->exportType = $exportType;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Export berdasarkan tipe yang dipilih
        if ($this->exportType === 'all' || $this->exportType === 'kebutuhan') {
            $sheets[] = new KebutuhanBenangSheet($this->kebutuhanData, $this->selectedPeriod);
        }

        if ($this->exportType === 'all' || $this->exportType === 'aksesoris') {
            $sheets[] = new KebutuhanAksesorisSheet($this->aksesorisData, $this->selectedPeriod);
        }

        // Export kategori
        if ($this->exportType === 'all' || $this->exportType === 'category') {
            foreach ($this->categories as $category) {
                if (isset($this->mpsData[$category])) {
                    $sheets[] = new CategorySheet($this->mpsData[$category], $category, $this->selectedPeriod);
                }
            }
        }

        return $sheets;
    }
}

// Sheet untuk Kebutuhan Benang
class KebutuhanBenangSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    protected $kebutuhanData;
    protected $selectedPeriod;

    public function __construct($kebutuhanData, $selectedPeriod)
    {
        $this->kebutuhanData = $kebutuhanData;
        $this->selectedPeriod = $selectedPeriod;
    }

    public function collection()
    {
        $data = collect();

        foreach ($this->kebutuhanData as $jenisBenang => $benangData) {
            foreach ($benangData['items'] as $warna => $items) {
                foreach ($items as $item) {
                    $data->push([
                        'jenis_benang' => $item->jenis_benang,
                        'warna' => $item->benang_warna,
                        'kebutuhan' => $item->kebutuhan,
                        'min_stock' => $item->min_stock,
                        'total_kebutuhan' => $item->total_kebutuhan,
                        'stock_supplier' => $item->stock_supplier,
                        'stock_gudang_induk' => $item->stock_gudang_induk,
                        'permintaan' => $item->permintaan,
                    ]);
                }
            }

            // Add total row
            $data->push([
                'jenis_benang' => "TOTAL " . strtoupper($jenisBenang),
                'warna' => '',
                'kebutuhan' => $benangData['grand_total']['kebutuhan'],
                'min_stock' => $benangData['grand_total']['min_stock'],
                'total_kebutuhan' => $benangData['grand_total']['total_kebutuhan'],
                'stock_supplier' => $benangData['grand_total']['stock_supplier'],
                'stock_gudang_induk' => $benangData['grand_total']['stock_gudang_induk'],
                'permintaan' => $benangData['grand_total']['permintaan'],
            ]);

            // Add empty row for spacing
            $data->push([
                'jenis_benang' => '',
                'warna' => '',
                'kebutuhan' => '',
                'min_stock' => '',
                'total_kebutuhan' => '',
                'stock_supplier' => '',
                'stock_gudang_induk' => '',
                'permintaan' => '',
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'JENIS BENANG',
            'WARNA',
            'KEBUTUHAN',
            'MIN STOK',
            'TOTAL KEBUTUHAN',
            'STOK SUPPLIER',
            'STOK GUDANG INDUK',
            'PERMINTAAN'
        ];
    }

    public function title(): string
    {
        return 'Kebutuhan Benang';
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '343A40']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Set all borders for data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:H' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        return $sheet;
    }
}

// Sheet untuk Kebutuhan Aksesoris
class KebutuhanAksesorisSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    protected $aksesorisData;
    protected $selectedPeriod;

    public function __construct($aksesorisData, $selectedPeriod)
    {
        $this->aksesorisData = $aksesorisData;
        $this->selectedPeriod = $selectedPeriod;
    }

    public function collection()
    {
        $data = collect();

        foreach ($this->aksesorisData as $aksesorisKey => $aksesorisInfo) {
            // Add header for each accessory type
            $data->push([
                'aksesoris_type' => strtoupper($aksesorisInfo['name']) . ' (' . $aksesorisInfo['bom_name'] . ')',
                'artikel' => '',
                'kategori' => '',
                'kebutuhan_artikel' => '',
                'identifier' => '',
                'total_pcs' => '',
                'total_kg' => ''
            ]);

            foreach ($aksesorisInfo['items'] as $identifier => $items) {
                foreach ($items as $item) {
                    $data->push([
                        'aksesoris_type' => '',
                        'artikel' => $item->artikel,
                        'kategori' => $item->category,
                        'kebutuhan_artikel' => $item->kebutuhan,
                        'identifier' => $aksesorisInfo['use_size'] ? $item->aksesoris_size : $item->aksesoris_name,
                        'total_pcs' => round($item->total_kebutuhan),
                        'total_kg' => $aksesorisInfo['show_kg_column'] ? '-' : ''
                    ]);
                }

                // Add subtotal
                if (isset($aksesorisInfo['subtotals'][$identifier])) {
                    $data->push([
                        'aksesoris_type' => '',
                        'artikel' => 'SUBTOTAL ' . strtoupper($identifier),
                        'kategori' => '',
                        'kebutuhan_artikel' => $aksesorisInfo['subtotals'][$identifier]['kebutuhan_artikel'],
                        'identifier' => '',
                        'total_pcs' => round($aksesorisInfo['subtotals'][$identifier]['total_kebutuhan']),
                        'total_kg' => ''
                    ]);
                }
            }

            // Add grand total
            $data->push([
                'aksesoris_type' => '',
                'artikel' => 'TOTAL ' . strtoupper($aksesorisInfo['name']),
                'kategori' => '',
                'kebutuhan_artikel' => $aksesorisInfo['grand_total']['kebutuhan_artikel'],
                'identifier' => '',
                'total_pcs' => round($aksesorisInfo['grand_total']['total_kebutuhan']),
                'total_kg' => ''
            ]);

            // Add empty row
            $data->push([
                'aksesoris_type' => '',
                'artikel' => '',
                'kategori' => '',
                'kebutuhan_artikel' => '',
                'identifier' => '',
                'total_pcs' => '',
                'total_kg' => ''
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'JENIS AKSESORIS',
            'ARTIKEL',
            'KATEGORI',
            'KEBUTUHAN ARTIKEL',
            'UKURAN/NAMA',
            'TOTAL (PCS)',
            'TOTAL (KG)'
        ];
    }

    public function title(): string
    {
        return 'Kebutuhan Aksesoris';
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '343A40']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Set all borders for data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:G' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        return $sheet;
    }
}

// Sheet untuk setiap kategori
class CategorySheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    protected $categoryData;
    protected $categoryName;
    protected $selectedPeriod;

    public function __construct($categoryData, $categoryName, $selectedPeriod)
    {
        $this->categoryData = $categoryData;
        $this->categoryName = $categoryName;
        $this->selectedPeriod = $selectedPeriod;
    }

    public function collection()
    {
        $data = collect();

        foreach ($this->categoryData['items'] as $jenisBenang => $items) {
            foreach ($items as $item) {
                $data->push([
                    'artikel' => $item->artikel,
                    'kebutuhan' => $item->kebutuhan,
                    'min_stock' => $item->min_stock,
                    'berat_gr' => $item->berat_gr,
                    'jenis_benang' => $item->jenis_benang,
                    'acuan_berat' => $item->acuan_berat,
                    'benang_warna' => $item->benang_warna,
                    'benang_berat' => $item->benang_berat,
                    'spx_pth' => $item->spx_pth,
                    'spx_htm' => $item->spx_htm,
                    'krt_pth' => $item->krt_pth,
                    'krt_htm' => $item->krt_htm,
                ]);
            }

            // Add subtotal
            if (isset($this->categoryData['subtotals'][$jenisBenang])) {
                $subtotal = $this->categoryData['subtotals'][$jenisBenang];
                $data->push([
                    'artikel' => 'SUBTOTAL ' . $jenisBenang,
                    'kebutuhan' => $subtotal['kebutuhan'],
                    'min_stock' => '',
                    'berat_gr' => '',
                    'jenis_benang' => '',
                    'acuan_berat' => $subtotal['acuan_berat'],
                    'benang_warna' => '',
                    'benang_berat' => $subtotal['benang_berat'],
                    'spx_pth' => $subtotal['spx_pth'],
                    'spx_htm' => $subtotal['spx_htm'],
                    'krt_pth' => $subtotal['krt_pth'],
                    'krt_htm' => $subtotal['krt_htm'],
                ]);
            }
        }

        // Add grand total
        $grandTotal = $this->categoryData['grand_total'];
        $data->push([
            'artikel' => 'TOTAL',
            'kebutuhan' => $grandTotal['kebutuhan'],
            'min_stock' => '',
            'berat_gr' => '',
            'jenis_benang' => '',
            'acuan_berat' => $grandTotal['acuan_berat'],
            'benang_warna' => '',
            'benang_berat' => $grandTotal['benang_berat'],
            'spx_pth' => $grandTotal['spx_pth'],
            'spx_htm' => $grandTotal['spx_htm'],
            'krt_pth' => $grandTotal['krt_pth'],
            'krt_htm' => $grandTotal['krt_htm'],
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            'ARTIKEL',
            'KEBUTUHAN',
            'MIN STOCK',
            'BERAT (Gr)',
            'JENIS BENANG',
            'ACUAN BERAT',
            'BENANG WARNA',
            'BENANG BERAT',
            'SPX PTh',
            'SPX HTm',
            'KRT PTh',
            'KRT HTm'
        ];
    }

    public function title(): string
    {
        return strtoupper($this->categoryName);
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '343A40']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Set all borders for data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:L' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        return $sheet;
    }
}