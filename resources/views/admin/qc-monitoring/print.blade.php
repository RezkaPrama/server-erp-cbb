<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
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
        }
        
        .table th,
        .table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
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
        
        .bg-red {
            background-color: #ffcccc;
        }
        
        .bg-orange {
            background-color: #ffe6cc;
        }
        
        .bg-gray {
            background-color: #f0f0f0;
        }
        
        .row-number {
            width: 30px;
        }
        
        .work-order {
            width: 80px;
        }
        
        .qty-column {
            width: 60px;
        }
        
        .keterangan {
            width: 100px;
        }
        
        .footer {
            margin-top: 30px;
            font-size: 9px;
        }
        
        .print-date {
            text-align: right;
            margin-top: 20px;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th class="row-number">TGL</th>
                <th class="qty-column">KNIT</th>
                <th class="qty-column">SALDO AWAL</th>
                <th class="qty-column">MASUK</th>
                <th class="qty-column">PROSES</th>
                <th class="qty-column">SISA</th>
                <th colspan="2" class="qty-column">SISA</th>
            </tr>
            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th class="qty-column">DZ</th>
                <th class="keterangan">KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $rowNumber = 1;
                $totalKnit = 0;
                $totalSaldoAwal = 0;
                $totalMasuk = 0;
                $totalProses = 0;
                $totalSisa = 0;
                $totalDz = 0;
            @endphp
            
            @forelse($monthlyData as $item)
                @php
                    $totalKnit += $item->knit_qty;
                    $totalSaldoAwal += $item->saldo_awal;
                    $totalMasuk += $item->masuk_qty;
                    $totalProses += $item->proses_qty;
                    $totalSisa += $item->sisa_qty;
                    $totalDz += $item->dz_qty;
                @endphp
                
                <tr class="{{ $item->sisa_qty <= 0 ? 'bg-red' : ($item->sisa_qty < 100 ? 'bg-orange' : '') }}">
                    <td>{{ $rowNumber++ }}</td>
                    <td class="text-right">{{ number_format($item->knit_qty, 0) }}</td>
                    <td class="text-right">{{ number_format($item->saldo_awal, 0) }}</td>
                    <td class="text-right">{{ number_format($item->masuk_qty, 0) }}</td>
                    <td class="text-right">{{ number_format($item->proses_qty, 0) }}</td>
                    <td class="text-right">{{ number_format($item->sisa_qty, 0) }}</td>
                    <td class="text-right">{{ number_format($item->dz_qty, 0) }}</td>
                    <td class="text-left">{{ $item->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data untuk bulan ini</td>
                </tr>
            @endforelse
            
            <!-- Empty rows to match the template format -->
            @for($i = $rowNumber; $i <= 26; $i++)
                <tr class="{{ in_array($i, [1, 6, 7, 15, 22]) ? 'bg-red' : (in_array($i, [6, 7]) ? 'bg-orange' : '') }}">
                    <td>{{ $i }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
        
        @if($monthlyData->count() > 0)
        <tfoot>
            <tr class="bg-gray">
                <th>TOTAL</th>
                <th class="text-right">{{ number_format($totalKnit, 0) }}</th>
                <th class="text-right">{{ number_format($totalSaldoAwal, 0) }}</th>
                <th class="text-right">{{ number_format($totalMasuk, 0) }}</th>
                <th class="text-right">{{ number_format($totalProses, 0) }}</th>
                <th class="text-right">{{ number_format($totalSisa, 0) }}</th>
                <th class="text-right">{{ number_format($totalDz, 0) }}</th>
                <th></th>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <p><strong>Keterangan:</strong></p>
        <ul>
            <li>Warna merah: Stok habis atau minus</li>
            <li>Warna orange: Stok menipis (kurang dari 100)</li>
            <li>DZ = Dozen (12 pasang)</li>
        </ul>
    </div>

    <div class="print-date">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>