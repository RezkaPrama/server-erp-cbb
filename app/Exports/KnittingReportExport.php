<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KnittingReportExport implements 
    FromQuery, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    WithColumnWidths, 
    WithTitle, 
    WithEvents,
    WithChunkReading
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        return DB::table('t_manufacture_work_process_time as pt')
            ->join('t_manufacture_work_orders as wo', 'pt.id_work_order', '=', 'wo.id')
            ->join('t_manufacture_production_plans as pp', 'wo.production_plan_id', '=', 'pp.id')
            ->join('t_manufacture_work_order_details as wod', 'wo.id', '=', 'wod.work_order_id')
            ->leftJoin('t_manufacture_machine_assignments as ma', 'wo.id', '=', 'ma.work_id')
            ->leftJoin('m_mc as m', 'ma.machine_id', '=', 'm.id')
            ->leftJoin('t_manufacture_work_order_process_history as ph', function ($join) {
                $join->on('wo.id', '=', 'ph.work_order_id')
                    ->where('ph.process', '=', 'knitting');
            })
            ->select([
                'pt.name_process_start',
                'pt.name_process_end',
                'pt.duration',
                'pt.shift',
                'wo.work_order_code',
                'pp.code as spk_code',
                'wod.product_name',
                'wod.color',
                'wod.qty_plan',
                'ph.processed_qty',
                'ph.bs_a_qty',
                'ph.bs_b_qty',
                'ph.bs_c_qty',
                'ph.majun_gram',
                'ma.pic',
                'm.name as machine_name',
                'ph.notes',
                DB::raw('DATE(pt.name_process_start) as process_date'),
                DB::raw('TIME(pt.name_process_start) as start_time'),
                DB::raw('TIME(pt.name_process_end) as end_time')
            ])
            ->whereDate('pt.name_process_start', '>=', $this->startDate)
            ->whereDate('pt.name_process_start', '<=', $this->endDate)
            ->where('pt.id_bom_process', 1)
            ->orderBy('pt.name_process_start', 'desc');
    }

    public function map($row): array
    {
        static $counter = 0;
        $counter++;

        return [
            $counter,
            $row->process_date ? Carbon::parse($row->process_date)->format('d/m/Y') : '-',
            $row->shift ?? '-',
            $row->spk_code ? substr($row->spk_code, 0, -2) : 'N/A',
            $row->work_order_code ?? '-',
            $row->product_name ?? '-',
            $row->color ?? '-',
            $row->machine_name ?? '-',
            $row->pic ?? '-',
            $row->start_time ? Carbon::parse($row->start_time)->format('H:i') : '-',
            $row->end_time ? Carbon::parse($row->end_time)->format('H:i') : '-',
            $row->duration ?? '-',
            $row->qty_plan ? number_format($row->qty_plan, 0, ',', '.') : '0',
            $row->processed_qty ? number_format($row->processed_qty, 0, ',', '.') : '0',
            $row->bs_a_qty ? number_format($row->bs_a_qty, 2, ',', '.') : '0,00',
            $row->bs_b_qty ? number_format($row->bs_b_qty, 2, ',', '.') : '0,00',
            $row->bs_c_qty ? number_format($row->bs_c_qty, 2, ',', '.') : '0,00',
            number_format(($row->bs_a_qty ?? 0) + ($row->bs_b_qty ?? 0) + ($row->bs_c_qty ?? 0), 2, ',', '.'),
            $row->majun_gram ? number_format($row->majun_gram, 2, ',', '.') : '0,00',
            $row->notes ?? '-',
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Shift',
            'No SPK',
            'Kode Work Order',
            'Nama Produk',
            'Warna',
            'Mesin',
            'PIC',
            'Jam Mulai',
            'Jam Selesai',
            'Durasi',
            'Qty Rencana',
            'Qty Produksi',
            'BS A (kg)',
            'BS B (kg)',
            'BS C (kg)',
            'Total BS (kg)',
            'Majun (gram)',
            'Keterangan'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 12,  // Tanggal
            'C' => 6,   // Shift
            'D' => 15,  // No SPK
            'E' => 18,  // Kode Work Order
            'F' => 25,  // Nama Produk
            'G' => 12,  // Warna
            'H' => 12,  // Mesin
            'I' => 12,  // PIC
            'J' => 10,  // Jam Mulai
            'K' => 10,  // Jam Selesai
            'L' => 8,   // Durasi
            'M' => 12,  // Qty Rencana
            'N' => 12,  // Qty Produksi
            'O' => 10,  // BS A
            'P' => 10,  // BS B
            'Q' => 10,  // BS C
            'R' => 12,  // Total BS
            'S' => 12,  // Majun
            'T' => 20,  // Keterangan
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header
            5 => [
                'font' => [
                    'bold' => true,
                    'size' => 10,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '366092']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Laporan Knitting';
    }

    public function chunkSize(): int
    {
        return 1000; // Process 1000 rows at a time
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Insert title rows
                $sheet->insertNewRowBefore(1, 4);
                
                // Title
                $sheet->mergeCells('A1:T1');
                $sheet->setCellValue('A1', 'LAPORAN HARIAN PROSES KNITTING');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);

                // Date range
                $sheet->mergeCells('A2:T2');
                $startFormatted = Carbon::parse($this->startDate)->format('d/m/Y');
                $endFormatted = Carbon::parse($this->endDate)->format('d/m/Y');
                $dateRange = $startFormatted === $endFormatted ? 
                    "Tanggal: {$startFormatted}" : 
                    "Periode: {$startFormatted} - {$endFormatted}";
                
                $sheet->setCellValue('A2', $dateRange);
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);

                // Get last row and apply borders to data
                $lastRow = $sheet->getHighestRow();
                
                // Apply borders to all data
                $sheet->getStyle("A5:T{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000']
                        ]
                    ]
                ]);

                // Alignment for specific columns
                $sheet->getStyle("A5:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // No
                $sheet->getStyle("B5:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Tanggal
                $sheet->getStyle("C5:C{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Shift
                $sheet->getStyle("J5:L{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Jam & Durasi
                $sheet->getStyle("M5:S{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT); // Angka

                // Set header row height
                $sheet->getRowDimension(5)->setRowHeight(30);
                
                // Freeze header
                $sheet->freezePane('A6');

                // Page setup
                $sheet->getPageSetup()
                    ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);

                // Add summary at the end
                $this->addSummary($sheet, $lastRow);
            },
        ];
    }

    private function addSummary($sheet, $lastRow)
    {
        // Get summary data efficiently
        $summaryData = DB::table('t_manufacture_work_process_time as pt')
            ->join('t_manufacture_work_orders as wo', 'pt.id_work_order', '=', 'wo.id')
            ->join('t_manufacture_work_order_details as wod', 'wo.id', '=', 'wod.work_order_id')
            ->leftJoin('t_manufacture_work_order_process_history as ph', function ($join) {
                $join->on('wo.id', '=', 'ph.work_order_id')
                    ->where('ph.process', '=', 'knitting');
            })
            ->whereDate('pt.name_process_start', '>=', $this->startDate)
            ->whereDate('pt.name_process_start', '<=', $this->endDate)
            ->where('pt.id_bom_process', 1)
            ->selectRaw('
                COUNT(DISTINCT wo.id) as total_wo,
                SUM(wod.qty_plan) as total_qty_rencana,
                SUM(ph.processed_qty) as total_qty_produksi,
                SUM(ph.bs_a_qty) as total_bs_a,
                SUM(ph.bs_b_qty) as total_bs_b,
                SUM(ph.bs_c_qty) as total_bs_c,
                SUM(ph.majun_gram) as total_majun
            ')
            ->first();

        $summaryRow = $lastRow + 2;
        $sheet->setCellValue("A{$summaryRow}", 'RINGKASAN:');
        $sheet->getStyle("A{$summaryRow}")->getFont()->setBold(true);

        $summaries = [
            ['Total Work Orders:', number_format($summaryData->total_wo ?? 0), 'unit'],
            ['Total Qty Rencana:', number_format($summaryData->total_qty_rencana ?? 0), 'pcs'],
            ['Total Qty Produksi:', number_format($summaryData->total_qty_produksi ?? 0), 'pcs'],
            ['Total BS A:', number_format($summaryData->total_bs_a ?? 0, 2), 'kg'],
            ['Total BS B:', number_format($summaryData->total_bs_b ?? 0, 2), 'kg'],
            ['Total BS C:', number_format($summaryData->total_bs_c ?? 0, 2), 'kg'],
            ['Total Majun:', number_format($summaryData->total_majun ?? 0, 2), 'gram'],
        ];

        foreach ($summaries as $index => $summary) {
            $row = $summaryRow + $index + 1;
            $sheet->setCellValue("A{$row}", $summary[0]);
            $sheet->setCellValue("B{$row}", $summary[1]);
            $sheet->setCellValue("C{$row}", $summary[2]);
            
            $sheet->getStyle("A{$row}:C{$row}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ]
            ]);
        }
    }
}