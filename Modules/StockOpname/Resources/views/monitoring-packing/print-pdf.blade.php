<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan WIP Packing - {{ $monitoring->no_monitoring }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 5mm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 8px;
            line-height: 1.1;
        }
        
        .header {
            text-align: center;
            margin-bottom: 12px;
            border-bottom: 2px solid #333;
            padding-bottom: 6px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header-info {
            margin: 6px 0;
            font-size: 10px;
        }
        
        .info-section {
            margin-bottom: 10px;
            display: table;
            width: 100%;
        }
        
        .info-left, .info-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .info-item {
            margin: 1px 0;
            font-size: 8px;
        }
        
        .info-item strong {
            display: inline-block;
            width: 85px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 7px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 1px;
            text-align: center;
            vertical-align: middle;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 6px;
        }
        
        .artikel-col {
            text-align: center;
            width: 50px;
            word-wrap: break-word;
        }
        
        .number-col {
            text-align: center;
            width: 28px;
        }
        
        .keterangan-col {
            text-align: center;
            width: 65px;
            word-wrap: break-word;
        }
        
        .footer {
            margin-top: 15px;
            display: table;
            width: 100%;
        }
        
        .signature-box {
            display: table-cell;
            text-align: center;
            width: 33.33%;
            padding: 3px;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 25px;
            padding-top: 2px;
            font-size: 7px;
        }

        .no-col {
            width: 20px !important;
            text-align: center;
            padding: 1px !important;
        }

        th:first-child, 
        td:first-child {
            width: 20px !important;
            min-width: 20px !important;
            max-width: 20px !important;
            text-align: center;
            padding: 1px !important;
        }
        
        /* Optimasi untuk kolom yang lebih sempit */
        th:nth-child(2), 
        td:nth-child(2) {
            width: 50px !important;
            min-width: 50px !important;
            max-width: 50px !important;
            font-size: 6px;
        }
        
        /* Kolom angka lebih sempit */
        .number-col {
            width: 26px !important;
            min-width: 26px !important;
            max-width: 26px !important;
            font-size: 6px;
        }
        
        /* Kolom keterangan */
        .keterangan-col {
            width: 60px !important;
            min-width: 60px !important;
            max-width: 60px !important;
            font-size: 6px;
        }
        
        /* Kolom BS yang berulang - beri label yang berbeda */
        th:nth-child(13)::after {
            content: " (DZ)";
            font-size: 5px;
        }
        
        th:nth-child(14)::after {
            content: " (PSG)";
            font-size: 5px;
        }
        
        /* Responsive text untuk angka */
        .number-col {
            font-size: 6px;
        }
        
        /* Jika masih terlalu sempit, bisa gunakan transform */
        @media print {
            table {
                transform: scale(0.95);
                transform-origin: top left;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan WIP Packing</h1>
        <div class="header-info">
            <strong>HARI/TANGGAL: {{ strtoupper(\Carbon\Carbon::parse($monitoring->tanggal_monitoring)->locale('id')->isoFormat('dddd, DD MMMM YYYY')) }}</strong>
        </div>
    </div>

    <div class="info-section">
        <div class="info-left">
            <div class="info-item">
                <strong>No Monitoring:</strong> {{ $monitoring->no_monitoring }}
            </div>
            <div class="info-item">
                <strong>Gudang:</strong> {{ $monitoring->warehouse_name }}
            </div>
            <div class="info-item">
                <strong>Status:</strong> {{ $monitoring->status }}
            </div>
        </div>
        <div class="info-right">
            <div class="info-item">
                <strong>Dibuat Oleh:</strong> {{ $monitoring->created_by }}
            </div>
            <div class="info-item">
                <strong>Tanggal Dibuat:</strong> {{ \Carbon\Carbon::parse($monitoring->created_at)->format('d/m/Y H:i') }}
            </div>
            <div class="info-item">
                <strong>Dicetak:</strong> {{ $print_date }}
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="no-col" rowspan="2">NO</th>
                <th rowspan="2">ARTIKEL</th>
                <th colspan="2">SALDO AWAL</th>
                <th colspan="2">KNITTING</th>
                <th colspan="2">PROSES BAGUS</th>
                <th colspan="2">BS A</th>
                <th colspan="2">SALDO AKHIR</th>
                <th rowspan="2">BS C</th>
                <th rowspan="2">MAJUN (kg)</th>
                <th rowspan="2">SISA BAGUS</th>
                <th rowspan="2">KETERANGAN</th>
            </tr>
            <tr>
                <th>DZ</th>
                <th>PSG</th>
                <th>DZ</th>
                <th>PSG</th>
                <th>DZ</th>
                <th>PSG</th>
                <th>DZ</th>
                <th>PSG</th>
                <th>DZ</th>
                <th>PSG</th>
            </tr>
        </thead>
        <tbody>
            @forelse($details as $index => $detail)
            <tr>
                <td class="no-col">{{ $index + 1 }}</td>
                <td class="artikel-col">{{ $detail->product_name }}</td>
                <td class="number-col">{{ number_format($detail->saldo_awal_dz, 2) }}</td>
                <td class="number-col">{{ number_format($detail->saldo_awal_psg, 2) }}</td>
                <td class="number-col">{{ number_format($detail->masuk_dz, 2) }}</td>
                <td class="number-col">{{ number_format($detail->masuk_psg, 2) }}</td>
                <td class="number-col">{{ number_format($detail->proses_bagus_dz, 2) }}</td>
                <td class="number-col">{{ number_format($detail->proses_bagus_psg, 2) }}</td>
                <td class="number-col">{{ number_format($detail->proses_sp_dz, 2) }}</td>
                <td class="number-col">{{ number_format($detail->proses_sp_psg, 2) }}</td>
                <td class="number-col">{{ number_format($detail->saldo_akhir_dz, 2) }}</td>
                <td class="number-col">{{ number_format($detail->saldo_akhir_psg, 2) }}</td>
                <td class="number-col">{{ number_format($detail->bs_dz, 2) }}</td>
                <td class="number-col">{{ number_format($detail->bs_psg, 2) }}</td>
                <td class="number-col">{{ number_format($detail->sisa_bagus_dz, 2) }}</td>
                <td class="keterangan-col">
                    {{ $detail->wip_status }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="16" style="text-align: center; padding: 8px;">
                    Tidak ada data untuk ditampilkan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <div>Dibuat Oleh:</div>
            <div class="signature-line">
                {{ $monitoring->created_by }}
            </div>
        </div>
        <div class="signature-box">
            <div>Diperiksa Oleh:</div>
            <div class="signature-line">
                ________________
            </div>
        </div>
        <div class="signature-box">
            <div>Disetujui Oleh:</div>
            <div class="signature-line">
                ________________
            </div>
        </div>
    </div>
</body>
</html>