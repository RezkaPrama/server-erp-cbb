<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan WIP QC - {{ $monitoring->no_monitoring }}</title>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 15px;
            line-height: 1.3;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header-info {
            margin: 10px 0;
            font-size: 12px;
        }
        
        .info-section {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
        }
        
        .info-left, .info-right {
            flex: 1;
        }
        
        .info-item {
            margin: 3px 0;
        }
        
        .info-item strong {
            display: inline-block;
            width: 120px;
        }
        
        .table-container {
            width: 100%;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 9px;
        }
        
        .artikel-col {
            text-align: center;
            width: 80px;
        }
        
        .number-col {
            text-align: center;
            width: 50px;
        }
        
        .keterangan-col {
            text-align: center;
            width: 100px;
        }
        
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 200px;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 5px;
        }
        
        .print-button {
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-button:hover {
            background-color: #0056b3;
        }
        
        .back-button {
            margin-left: 10px;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .back-button:hover {
            background-color: #545b62;
        }

        .no-col {
            width: 25px !important; /* Atur lebar kolom NO menjadi 25px */
            text-align: center;
            padding: 2px !important; /* Kurangi padding untuk menghemat space */
        }

        /* Atau jika ingin lebih spesifik, bisa menggunakan nth-child */
        th:first-child, 
        td:first-child {
            width: 25px !important;
            min-width: 25px !important;
            max-width: 25px !important;
            text-align: center;
            padding: 2px !important;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="print-button" onclick="window.print()">
            <i class="fas fa-print"></i> Print Laporan
        </button>
        <a href="{{ route('monitoring-qc-manufacture.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="header">
        <h1>Laporan WIP QC</h1>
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

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th class="no-col" rowspan="2">NO</th>
                    <th rowspan="2">ARTIKEL</th>
                    <th colspan="2">SALDO AWAL</th>
                    <th colspan="2">MASUK</th>
                    <th colspan="2">PROSES BAGUS</th>
                    <th colspan="2">PROSES SP</th>
                    <th colspan="2">SALDO AKHIR</th>
                    <th rowspan="2">BS</th>
                    <th rowspan="2">BS</th>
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
                    <td colspan="16" style="text-align: center; padding: 20px;">
                        Tidak ada data untuk ditampilkan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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