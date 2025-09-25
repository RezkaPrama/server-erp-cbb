<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monitoring Sewing</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 15mm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            table-layout: fixed;
        }
        
        .table th,
        .table td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
            vertical-align: middle;
            font-size: 9px;
            word-wrap: break-word;
        }
        
        .table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .text-left {
            text-align: left !important;
        }
        
        .text-right {
            text-align: right !important;
        }
        
        .text-center {
            text-align: center !important;
        }
        
        .bg-red {
            background-color: #ff9999;
        }
        
        .bg-orange {
            background-color: #ffe6cc;
        }
        
        .bg-gray {
            background-color: #f0f0f0;
        }
        
        /* Column widths */
        .col-tgl { width: 5%; }
        .col-saldo { width: 10%; }
        .col-masuk { width: 10%; }
        .col-dikerjakan { width: 10%; }
        .col-sisa { width: 10%; }
        .col-sisabagus { width: 10%; }
        .col-wudhu { width: 8%; }
        .col-bs-sewing { width: 8%; }
        .col-bs-qc { width: 8%; }
        .col-keterangan { width: 21%; }
        
        .footer {
            margin-top: 30px;
            font-size: 9px;
        }
        
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 30%;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 60px;
            padding-top: 5px;
            font-weight: bold;
        }
        
        /* Header styling */
        .header-row-1 th {
            font-size: 8px;
            padding: 2px;
            vertical-align: bottom;
        }
        
        .header-row-2 th {
            font-size: 8px;
            padding: 2px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MONITORING SEWING</h1>
        <p>BULAN: {{ strtoupper($monthName ?? 'JUNI') }} {{ $year ?? '2025' }}</p>
    </div>

    <table class="table">
        <thead>
            <tr class="header-row-1">
                <th rowspan="2" class="col-tgl">TGL</th>
                <th class="col-saldo">SALDO AWAL<br>BAGUS</th>
                <th class="col-masuk">MASUK DARI<br>QC PRODUKSI</th>
                <th class="col-dikerjakan">DIKERJAKAN<br>SEWING PRODUKSI</th>
                <th class="col-sisa">SISA / PENUMPUKAN<br>(SALDO AKHIR)</th>
                <th colspan="4" class="col-keterangan">KETERANGAN</th>
            </tr>
            <tr class="header-row-2">
                <th class="col-saldo">DZ</th>
                <th class="col-masuk">DZ BAGUS</th>
                <th class="col-dikerjakan">DZ</th>
                <th class="col-sisa">DZ</th>
                <th class="col-sisabagus">DZ SISA<br>BAGUS</th>
                <th class="col-wudhu">WUDHU</th>
                <th class="col-bs-sewing">BS<br>SEWING</th>
                <th class="col-bs-qc">BS QC</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $rowNumber = 1;
                $totalSaldoAwalBagus = 0;
                $totalMasukQc = 0;
                $totalDikerjakan = 0;
                $total_sisa_penumpukan_saldo_akhir = 0;
                $totalSisaBagus = 0;
                $totalWudhu = 0;
                $totalBsSewing = 0;
                $totalQc = 0;
            @endphp
            
            @forelse($monthlyData as $item)
                @php
                    $totalSaldoAwalBagus += $item->saldo_awal_bagus ?? 0;
                    $totalMasukQc += $item->masuk_dari_qc_produksi ?? 0;
                    $totalDikerjakan += $item->dikerjakan_sewing_produksi ?? 0;
                    $total_sisa_penumpukan_saldo_akhir += $item->sisa_penumpukan_saldo_akhir ?? 0;
                    $totalSisaBagus += $item->sisa_bagus ?? 0;
                    $totalWudhu += $item->wudhu ?? 0;
                    $totalBsSewing += $item->bs_sewing ?? 0;
                    $totalQc += $item->qc ?? 0;
                    
                    // Determine row color based on specific dates
                    $rowClass = '';
                    if (in_array($rowNumber, [1, 8, 15, 22, 29])) {
                        $rowClass = 'bg-red';
                    }
                @endphp
                
                <tr class="{{ $rowClass }}">
                    <td>{{ $rowNumber++ }}</td>
                    <td class="text-right">
                        @if($item->saldo_awal_bagus)
                            {{ number_format($item->saldo_awal_bagus, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->masuk_dari_qc_produksi)
                            {{ number_format($item->masuk_dari_qc_produksi, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->dikerjakan_sewing_produksi)
                            {{ number_format($item->dikerjakan_sewing_produksi, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->sisa_penumpukan_saldo_akhir)
                            {{ number_format($item->sisa_penumpukan_saldo_akhir, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->sisa_bagus)
                            {{ number_format($item->sisa_bagus, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->wudhu)
                            {{ number_format($item->wudhu, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->bs_sewing)
                            {{ number_format($item->bs_sewing, 1) }}
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->qc)
                            {{ number_format($item->qc, 1) }}
                        @endif
                    </td>
                    {{-- <td class="text-left">{{ $item->keterangan ?? '' }}</td> --}}
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data untuk bulan ini</td>
                </tr>
            @endforelse
            
            <!-- Empty rows to match the template format (up to 30 rows) -->
            @for($i = $rowNumber; $i <= 30; $i++)
                @php
                    $rowClass = '';
                    if (in_array($i, [1, 8, 15, 22, 29])) {
                        $rowClass = 'bg-red';
                    }
                @endphp
                <tr class="{{ $rowClass }}">
                    <td>{{ $i }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    {{-- <td></td> --}}
                </tr>
            @endfor
        </tbody>
        
        @if($monthlyData->count() > 0)
        <tfoot>
            <tr class="bg-gray">
                <th>TOTAL</th>
                <th class="text-right">{{ number_format($totalSaldoAwalBagus, 1) }}</th>
                <th class="text-right">{{ number_format($totalMasukQc, 1) }}</th>
                <th class="text-right">{{ number_format($totalDikerjakan, 1) }}</th>
                <th class="text-right">{{ number_format($total_sisa_penumpukan_saldo_akhir, 1) }}</th>
                <th class="text-right">{{ number_format($totalSisaBagus, 1) }}</th>
                <th class="text-right">{{ number_format($totalWudhu, 1) }}</th>
                <th class="text-right">{{ number_format($totalBsSewing, 1) }}</th>
                <th class="text-right">{{ number_format($totalQc, 1) }}</th>
                {{-- <th></th> --}}
            </tr>
        </tfoot>
        @endif
    </table>

    {{-- <div class="signature-section">
        <div class="signature-box">
            <p>Dibuat Oleh:</p>
            <div class="signature-line">Ketua Sewing</div>
        </div>
        <div class="signature-box">
            <p>Diperiksa Oleh:</p>
            <div class="signature-line">Manager Produksi</div>
        </div>
        <div class="signature-box">
            <p>Disetujui Oleh:</p>
            <div class="signature-line">General Manager</div>
        </div>
    </div> --}}

    <div class="footer">
        <p><strong>Keterangan:</strong></p>
        <ul>
            <li>Warna merah: Baris khusus (tanggal 1, 8, 15, 22, 29)</li>
            <li>DZ = Dozen (12 pasang)</li>
            <li>QC = Quality Control</li>
            <li>BS = Barang Sisa</li>
        </ul>
    </div>
</body>
</html>