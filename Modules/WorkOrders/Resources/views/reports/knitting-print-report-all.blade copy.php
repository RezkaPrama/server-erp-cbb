<!-- resources/views/workorders/knitting-print-report-all.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian Produksi - Semua PIC</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0.8cm;
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            line-height: 1.2;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
        }
        
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }
        
        .header-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0;
        }
        
        .header-info div {
            font-size: 11px;
        }
        
        .pic-section {
            page-break-before: auto;
            margin-bottom: 30px;
        }
        
        .pic-section:not(:first-child) {
            page-break-before: always;
        }
        
        .pic-header {
            background-color: #e0e0e0;
            padding: 8px;
            margin-bottom: 10px;
            border: 2px solid #000;
            text-align: center;
            font-weight: bold;
            font-size: 13px;
        }
        
        .table-container {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-container th,
        .table-container td {
            border: 1px solid #000;
            padding: 3px 5px;
            text-align: center;
            font-size: 10px;
            vertical-align: middle;
        }
        
        .table-container th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 9px;
        }
        
        .text-left {
            text-align: left !important;
        }
        
        .text-right {
            text-align: right !important;
        }
        
        .date-header {
            background-color: #e0e0e0 !important;
            font-weight: bold;
            font-size: 11px;
            text-align: center;
        }
        
        .total-row {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .pic-total-row {
            background-color: #d0d0d0;
            font-weight: bold;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }
        
        .signature-section {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 30%;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 30px;
            padding-top: 5px;
        }
        
        .summary-section {
            margin-top: 30px;
            border: 2px solid #000;
            padding: 10px;
            background-color: #f9f9f9;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary-table th,
        .summary-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            font-size: 10px;
        }
        
        .summary-table th {
            background-color: #d0d0d0;
            font-weight: bold;
        }
        
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .no-print {
                display: none;
            }
        }
        
        .print-button {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            font-style: italic;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="no-print print-button">
        <button onclick="window.print()" style="padding: 10px 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px;">Print</button>
        <button onclick="window.close()" style="padding: 10px 15px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">Tutup</button>
    </div>

    <!-- Main Header -->
    <div class="header">
        <h2>LAPORAN HARIAN PRODUKSI PER OPERATOR - SEMUA PIC</h2>
        <div class="header-info">
            <div><strong>DEPT: KNITTING</strong></div>
            <div><strong>PERIODE: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</strong></div>
            <div><strong>TOTAL PIC: {{ count($allReports) }}</strong></div>
        </div>
    </div>

    @if(count($allReports) > 0)
        @php
            $overallTotals = [
                'qty_produksi' => 0,
                'bs_a' => 0,
                'bs_b' => 0,
                'bs_c' => 0,
                'total_bs' => 0,
                'majun' => 0
            ];
        @endphp

        <!-- Loop untuk setiap PIC -->
        @foreach($allReports as $reportIndex => $report)
            <div class="pic-section">
                <div class="pic-header">
                    OPERATOR: {{ $report['pic'] }}
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 3%;">NO</th>
                                <th rowspan="2" style="width: 10%;">NO MESIN</th>
                                <th rowspan="2" style="width: 12%;">SPK</th>
                                <th colspan="3" style="width: 12%;">URAIAN</th>
                                <th rowspan="2" style="width: 8%;">TARGET</th>
                                <th colspan="2" style="width: 24%;">HASIL</th>
                                <th colspan="2" style="width: 10%;">BS TOTAL (PCS)</th>
                                <th rowspan="2" style="width: 8%;">MAJUN (KG)</th>
                                <th rowspan="2" style="width: 9%;">KETERANGAN</th>
                            </tr>
                            <tr>
                                <th style="width: 6%;">ARTIKEL</th>
                                <th style="width: 6%;">WARNA</th>
                                <th style="width: 6%;">UKURAN</th>

                                <th style="width: 6%;">DZ</th>
                                <th style="width: 6%;">PS</th>

                                <th style="width: 6%;">BS A</th>
                                <th style="width: 6%;">BS C</th>
                            </tr>
                            {{-- <tr>
                                <th style="width: 6%;">DZ</th>
                                <th style="width: 6%;">PS</th>
                            </tr> --}}
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                                $picTotals = [
                                    'target' => 0,
                                    'bs_a' => 0,
                                    'bs_b' => 0,
                                    'bs_c' => 0,
                                    'total_produksi' => 0,
                                    'total_bs' => 0,
                                    'majun' => 0
                                ];
                            @endphp
                            
                            @forelse($report['groupedData'] as $tanggal => $dataPerTanggal)
                                <!-- Header tanggal -->
                                <tr>
                                    <td colspan="13" class="date-header">
                                        {{ date('d F Y', strtotime($tanggal)) }}
                                    </td>
                                </tr>
                                
                                @php
                                    $dailyTotals = [
                                        'target' => 0,
                                        'bs_a' => 0,
                                        'bs_b' => 0,
                                        'bs_c' => 0,
                                        'total_produksi' => 0,
                                        'total_bs' => 0,
                                        'majun' => 0
                                    ];
                                @endphp
                                
                                @foreach($dataPerTanggal as $data)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>-</td>
                                        <td>{{ $data->spk_code }}</td>
                                        <td class="text-left">{{ $data->product_name ?? '-' }}</td>                                        
                                        <td>{{ $data->warna_input ?? '-' }}</td>
                                        <td>{{ $data->warna_input ?? '-' }}</td>
                                        <td class="text-right">{{ number_format($data->total_qty_plan, 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($data->bs_a_qty, 0, ',', '.') }}</td>
                                        {{-- <td class="text-right">{{ number_format($data->bs_b_qty, 0, ',', '.') }}</td> --}}
                                        <td class="text-right">{{ number_format($data->bs_c_qty, 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($data->processed_qty, 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($data->total_bs, 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($data->majun_gram, 2, ',', '.') }}</td>
                                        <td class="text-left">{{ $data->notes ?? '-' }}</td>
                                    </tr>
                                    
                                    @php
                                        $dailyTotals['target'] += $data->total_qty_plan;
                                        $dailyTotals['bs_a'] += $data->bs_a_qty;
                                        $dailyTotals['bs_b'] += $data->bs_b_qty;
                                        $dailyTotals['bs_c'] += $data->bs_c_qty;
                                        $dailyTotals['total_produksi'] += $data->processed_qty;
                                        $dailyTotals['total_bs'] += $data->total_bs;
                                        $dailyTotals['majun'] += $data->majun_gram;
                                    @endphp
                                @endforeach
                                
                                <!-- Subtotal per tanggal -->
                                {{-- <tr class="total-row">
                                    <td colspan="5" class="text-right"><strong>Subtotal {{ date('d/m/Y', strtotime($tanggal)) }}:</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['target'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['bs_a'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['bs_b'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['bs_c'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['total_produksi'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['total_bs'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($dailyTotals['majun'], 2, ',', '.') }}</strong></td>
                                    <td></td>
                                </tr> --}}
                                
                                @php
                                    foreach($dailyTotals as $key => $value) {
                                        $picTotals[$key] += $value;
                                    }
                                @endphp
                                
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">Tidak ada data untuk PIC {{ $report['pic'] }} pada periode ini</td>
                                </tr>
                            @endforelse
                            
                            {{-- @if($report['groupedData']->count() > 0)
                                <!-- Total per PIC -->
                                <tr class="pic-total-row">
                                    <td colspan="4" class="text-right"><strong>TOTAL {{ $report['pic'] }}:</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['qty_produksi'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['bs_a'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['bs_b'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['bs_c'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['qty_produksi'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['total_bs'], 0, ',', '.') }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($report['totals']['majun'], 2, ',', '.') }}</strong></td>
                                    <td></td>
                                </tr>

                                @php
                                    $overallTotals['qty_produksi'] += $report['totals']['qty_produksi'];
                                    $overallTotals['bs_a'] += $report['totals']['bs_a'];
                                    $overallTotals['bs_b'] += $report['totals']['bs_b'];
                                    $overallTotals['bs_c'] += $report['totals']['bs_c'];
                                    $overallTotals['total_bs'] += $report['totals']['total_bs'];
                                    $overallTotals['majun'] += $report['totals']['majun'];
                                @endphp
                            @endif --}}
                        </tbody>
                    </table>
                </div>

                <!-- Signature section untuk setiap PIC -->
                <div class="signature-section">
                    <div class="signature-box">
                        <div>Dibuat Oleh:</div>
                        <div class="signature-line">{{ $report['pic'] }}</div>
                        <div style="font-size: 9px;">Operator</div>
                    </div>
                    
                    <div class="signature-box">
                        <div>Diperiksa Oleh:</div>
                        <div class="signature-line">_________________</div>
                        <div style="font-size: 9px;">Supervisor</div>
                    </div>
                    
                    <div class="signature-box">
                        <div>Disetujui Oleh:</div>
                        <div class="signature-line">_________________</div>
                        <div style="font-size: 9px;">Manager Produksi</div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Summary Section -->
        <div class="summary-section" style="page-break-before: always;">
            <h3 style="text-align: center; margin-top: 0;">RINGKASAN PRODUKSI SEMUA PIC</h3>
            <p style="text-align: center; margin-bottom: 15px;">Periode: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</p>
            
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>OPERATOR (PIC)</th>
                        <th>QTY PRODUKSI</th>
                        <th>BS A</th>
                        <th>BS B</th>
                        <th>BS C</th>
                        <th>TOTAL BS</th>
                        <th>MAJUN (gr)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allReports as $index => $report)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-left">{{ $report['pic'] }}</td>
                            <td class="text-right">{{ number_format($report['totals']['qty_produksi'], 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($report['totals']['bs_a'], 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($report['totals']['bs_b'], 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($report['totals']['bs_c'], 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($report['totals']['total_bs'], 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($report['totals']['majun'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <!-- Grand Total -->
                    <tr style="background-color: #d0d0d0; border-top: 2px solid #000; font-weight: bold;">
                        <td colspan="2" class="text-right"><strong>GRAND TOTAL:</strong></td>
                        <td class="text-right"><strong>{{ number_format($overallTotals['qty_produksi'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($overallTotals['bs_a'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($overallTotals['bs_b'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($overallTotals['bs_c'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($overallTotals['total_bs'], 2, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($overallTotals['majun'], 2, ',', '.') }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="no-data">
            <h3>Tidak ada data untuk periode yang dipilih</h3>
            <p>Periode: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</p>
        </div>
    @endif

    <div style="margin-top: 20px; font-size: 9px; text-align: right;">
        <em>Dicetak pada: {{ date('d/m/Y H:i:s') }}</em>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        };
    </script>
</body>
</html>