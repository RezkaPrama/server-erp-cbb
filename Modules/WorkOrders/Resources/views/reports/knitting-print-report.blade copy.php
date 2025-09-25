<!-- resources/views/workorders/knitting-print-report.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>Laporan Harian Produksi per Operator</title> --}}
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
        
        .signature-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 30%;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 5px;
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
    </style>
</head>
<body>
    <div class="no-print print-button">
        <button onclick="window.print()" class="btn btn-primary">Print</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <div class="header">
        <h2>LAPORAN HARIAN PRODUKSI PER OPERATOR</h2>
        <div class="header-info">
            <div><strong>DEPT: KNITTING</strong></div>
            <div><strong>OPERATOR: {{ $pic }}</strong></div>
            <div><strong>PERIODE: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</strong></div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 3%;">NO</th>
                    <th rowspan="2" style="width: 10%;">ARTIKEL</th>
                    <th rowspan="2" style="width: 12%;">URUTAN</th>
                    <th rowspan="2" style="width: 8%;">WARNA</th>
                    <th rowspan="2" style="width: 8%;">UKURAN</th>
                    <th rowspan="2" style="width: 8%;">TARGET</th>
                    <th colspan="4" style="width: 24%;">HASIL (PCS)</th>
                    <th rowspan="2" style="width: 10%;">BS TOTAL</th>
                    <th rowspan="2" style="width: 8%;">MAJUN</th>
                    <th rowspan="2" style="width: 9%;">KETERANGAN</th>
                </tr>
                <tr>
                    <th style="width: 6%;">A</th>
                    <th style="width: 6%;">B</th>
                    <th style="width: 6%;">C</th>
                    <th style="width: 6%;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                    $grandTotals = [
                        'target' => 0,
                        'bs_a' => 0,
                        'bs_b' => 0,
                        'bs_c' => 0,
                        'total_produksi' => 0,
                        'total_bs' => 0,
                        'majun' => 0
                    ];
                @endphp
                
                @forelse($groupedData as $tanggal => $dataPerTanggal)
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
                            <td class="text-left">{{ $data->product_name ?? '-' }}</td>
                            <td>{{ $data->work_order_code }}</td>
                            <td>{{ $data->color ?? '-' }}</td>
                            <td>-</td> <!-- Ukuran tidak ada di data -->
                            <td class="text-right">{{ number_format($data->total_qty_plan, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($data->bs_a_qty, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($data->bs_b_qty, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($data->bs_c_qty, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($data->processed_qty, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($data->total_bs, 2, ',', '.') }}</td>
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
                    <tr class="total-row">
                        <td colspan="5" class="text-right"><strong>Subtotal {{ date('d/m/Y', strtotime($tanggal)) }}:</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['target'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['bs_a'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['bs_b'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['bs_c'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['total_produksi'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['total_bs'], 2, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($dailyTotals['majun'], 2, ',', '.') }}</strong></td>
                        <td></td>
                    </tr>
                    
                    @php
                        foreach($dailyTotals as $key => $value) {
                            $grandTotals[$key] += $value;
                        }
                    @endphp
                    
                @empty
                    <tr>
                        <td colspan="13" class="text-center">Tidak ada data untuk periode dan PIC yang dipilih</td>
                    </tr>
                @endforelse
                
                @if($groupedData->count() > 0)
                    <!-- Grand Total -->
                    <tr style="border-top: 3px double #000; background-color: #d0d0d0;">
                        <td colspan="5" class="text-right"><strong>GRAND TOTAL:</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['qty_produksi'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['bs_a'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['bs_b'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['bs_c'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['qty_produksi'], 0, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['total_bs'], 2, ',', '.') }}</strong></td>
                        <td class="text-right"><strong>{{ number_format($totals['majun'], 2, ',', '.') }}</strong></td>
                        <td></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <div>Dibuat Oleh:</div>
            <div class="signature-line">{{ $pic }}</div>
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