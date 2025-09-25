<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>MONITORING SEWING - {{ $monthName }} {{ $year }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 10px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h2 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 11px;
        }
        
        .monitoring-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .monitoring-table th,
        .monitoring-table td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
            vertical-align: middle;
            font-size: 9px;
        }
        
        .monitoring-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .header-row-1 th {
            font-size: 9px;
            padding: 5px 2px;
        }
        
        .header-row-2 th {
            font-size: 8px;
            padding: 3px 2px;
        }
        
        .number-col {
            width: 3%;
        }
        
        .saldo-awal-col {
            width: 12%;
        }
        
        .masuk-qc-col {
            width: 12%;
        }
        
        .dikerjakan-col {
            width: 12%;
        }
        
        .sisa-col {
            width: 12%;
        }
        
        .keterangan-col {
            width: 15%;
        }
        
        .sub-col {
            width: 6%;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .highlight-row {
            background-color: #ffcccb;
        }
        
        .data-row {
            min-height: 25px;
        }
        
        @media print {
            body { 
                margin: 0; 
                font-size: 8px;
            }
            .monitoring-table th,
            .monitoring-table td {
                font-size: 7px;
                padding: 2px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>MONITORING SEWING</h2>
        <p>BULAN : {{ $monthName }} {{ $year }}</p>
    </div>

    <table class="monitoring-table">
        <thead>
            <tr class="header-row-1">
                <th rowspan="2" class="number-col">SL</th>
                <th colspan="2" class="saldo-awal-col">SALDO AWAL<br>BAGUS</th>
                <th colspan="2" class="masuk-qc-col">MASUK DARI QC<br>PRODUKSI</th>
                <th colspan="2" class="dikerjakan-col">DIKERJAKAN<br>SEWING<br>PRODUKSI</th>
                <th colspan="5" class="sisa-col">SISA / PENUMPUKAN<br>(SALDO AKHIR)</th>
                <th rowspan="2" class="keterangan-col">KETERANGAN</th>
            </tr>
            <tr class="header-row-2">
                <th class="sub-col">DZ</th>
                <th class="sub-col">DZ BAGUS</th>
                <th class="sub-col">DZ</th>
                <th class="sub-col">DZ</th>
                <th class="sub-col">DZ SISA<br>BAGUS</th>
                <th class="sub-col">WUDHU</th>
                <th class="sub-col">BS<br>sewing</th>
                <th class="sub-col">QC</th>
            </tr>
        </thead>
        <tbody>
            @php
                $allDetails = collect();
                if($monthlyData && $monthlyData->count() > 0) {
                    foreach($monthlyData as $monitoring) {
                        if($monitoring->details && $monitoring->details->count() > 0) {
                            foreach($monitoring->details as $detail) {
                                $allDetails->push($detail);
                            }
                        }
                    }
                }
            @endphp
            
            @for($i = 1; $i <= 30; $i++)
                @php
                    $detail = $allDetails->get($i-1);
                    $isHighlightRow = in_array($i, [1, 8, 15, 22, 29]);
                @endphp
                <tr class="data-row {{ $isHighlightRow ? 'highlight-row' : '' }}">
                    <td class="number-col">{{ $i }}</td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->saldo_awal_bagus)
                            {{ number_format($detail->saldo_awal_bagus, $detail->saldo_awal_bagus == floor($detail->saldo_awal_bagus) ? 0 : 1) }}
                            @if($detail->saldo_awal_bagus_unit)
                                {{ $detail->saldo_awal_bagus_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->masuk_dari_qc_produksi)
                            {{ number_format($detail->masuk_dari_qc_produksi, $detail->masuk_dari_qc_produksi == floor($detail->masuk_dari_qc_produksi) ? 0 : 1) }}
                            @if($detail->masuk_dari_qc_unit)
                                {{ $detail->masuk_dari_qc_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->dikerjakan_sewing_produksi)
                            {{ number_format($detail->dikerjakan_sewing_produksi, $detail->dikerjakan_sewing_produksi == floor($detail->dikerjakan_sewing_produksi) ? 0 : 1) }}
                            @if($detail->dikerjakan_sewing_unit)
                                {{ $detail->dikerjakan_sewing_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->sisa_penumpukan_saldo_akhir)
                            {{ number_format($detail->sisa_penumpukan_saldo_akhir, $detail->sisa_penumpukan_saldo_akhir == floor($detail->sisa_penumpukan_saldo_akhir) ? 0 : 1) }}
                            @if($detail->sisa_penumpukan_unit)
                                {{ $detail->sisa_penumpukan_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->sisa_bagus)
                            {{ number_format($detail->sisa_bagus, $detail->sisa_bagus == floor($detail->sisa_bagus) ? 0 : 1) }}
                            @if($detail->sisa_bagus_unit)
                                {{ $detail->sisa_bagus_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->wudhu)
                            {{ number_format($detail->wudhu, $detail->wudhu == floor($detail->wudhu) ? 0 : 1) }}
                            @if($detail->wudhu_unit)
                                {{ $detail->wudhu_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->bs_sewing)
                            {{ number_format($detail->bs_sewing, $detail->bs_sewing == floor($detail->bs_sewing) ? 0 : 1) }}
                            @if($detail->bs_sewing_unit)
                                {{ $detail->bs_sewing_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="sub-col text-right">
                        @if($detail && $detail->qc)
                            {{ number_format($detail->qc, $detail->qc == floor($detail->qc) ? 0 : 1) }}
                            @if($detail->qc_unit)
                                {{ $detail->qc_unit }}
                            @endif
                        @endif
                    </td>
                    <td class="keterangan-col text-left">
                        @if($detail && $detail->keterangan)
                            {{ $detail->keterangan }}
                        @endif
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div style="margin-top: 30px; display: flex; justify-content: space-between;">
        <div style="text-align: center; width: 30%;">
            <p style="margin-bottom: 60px;">Dibuat Oleh:</p>
            <p style="border-top: 1px solid #000; padding-top: 5px; font-weight: bold;">Supervisor Sewing</p>
        </div>
        <div style="text-align: center; width: 30%;">
            <p style="margin-bottom: 60px;">Diperiksa Oleh:</p>
            <p style="border-top: 1px solid #000; padding-top: 5px; font-weight: bold;">Manager Produksi</p>
        </div>
        <div style="text-align: center; width: 30%;">
            <p style="margin-bottom: 60px;">Disetujui Oleh:</p>
            <p style="border-top: 1px solid #000; padding-top: 5px; font-weight: bold;">General Manager</p>
        </div>
    </div>

    <div style="margin-top: 20px; font-size: 8px; text-align: right; color: #666;">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>