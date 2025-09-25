<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>MPS Report - {{ $periodFormatted }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 12px;
        }
        
        .section-title {
            background-color: #f8f9fa;
            padding: 8px;
            margin: 15px 0 10px 0;
            font-weight: bold;
            font-size: 12px;
            border: 1px solid #dee2e6;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 9px;
        }
        
        .table th,
        .table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }
        
        .table th {
            background-color: #343a40;
            color: white;
            font-weight: bold;
        }
        
        .table-warning {
            background-color: #fff3cd;
        }
        
        .table-success {
            background-color: #d1e7dd;
            font-weight: bold;
        }
        
        .subsection {
            margin-bottom: 20px;
        }
        
        .subsection-title {
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
            font-size: 11px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .small-text {
            font-size: 8px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>REKAP KEBUTUHAN ARTIKEL</h1>
        <h2>Period: {{ $periodFormatted }}</h2>
        <div style="font-size: 10px;">Generated: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    @if($exportType === 'all' || $exportType === 'kebutuhan')
    <!-- KEBUTUHAN BENANG SECTION -->
    <div class="section-title">KEBUTUHAN BENANG</div>
    
    @if(isset($kebutuhanData) && count($kebutuhanData) > 0)
        @php
        // Separate yarn types into categories
        $regularYarn = [];
        $spandexKaretData = [];
        $overallTotal = [
            'kebutuhan' => 0,
            'min_stock' => 0,
            'total_kebutuhan' => 0,
            'stock_supplier' => 0,
            'stock_gudang_induk' => 0,
            'permintaan' => 0
        ];

        // Define spandex and karet patterns
        $spandexKaretTypes = [
            'SPANDEX HITAM (CHARMOR NILON)',
            'SPANDEX PUTIH (CHARMOR NILON)',
            'SPANDEX HITAM ROTTO',
            'SPANDEX PUTIH ROTTO',
            'SPANDEX HITAM (CHARMOR)',
            'SPANDEX PUTIH(CHARMOR)',
            'KARET HITAM',
            'KARET PUTIH'
        ];

        foreach($kebutuhanData as $jenisBenang => $data) {
            if (in_array($jenisBenang, $spandexKaretTypes)) {
                $spandexKaretData[$jenisBenang] = $data;
            } else {
                $regularYarn[$jenisBenang] = $data;
            }

            // Add to overall total
            $overallTotal['kebutuhan'] += $data['grand_total']['kebutuhan'];
            $overallTotal['min_stock'] += $data['grand_total']['min_stock'];
            $overallTotal['total_kebutuhan'] += $data['grand_total']['total_kebutuhan'];
            $overallTotal['stock_supplier'] += $data['grand_total']['stock_supplier'];
            $overallTotal['stock_gudang_induk'] += $data['grand_total']['stock_gudang_induk'];
            $overallTotal['permintaan'] += $data['grand_total']['permintaan'];
        }
        @endphp

        <!-- Regular Yarn Data -->
        @if(count($regularYarn) > 0)
            @foreach($regularYarn as $jenisBenang => $data)
            <div class="subsection">
                <div class="subsection-title">{{ strtoupper($jenisBenang) }}</div>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>JENIS BENANG</th>
                            <th>WARNA</th>
                            <th>KEBUTUHAN</th>
                            <th>MIN STOK</th>
                            <th>TOTAL KEBUTUHAN</th>
                            <th>STOK SUPPLIER</th>
                            <th>STOK GUDANG INDUK</th>
                            <th>PERMINTAAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['items'] as $warna => $items)
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->jenis_benang }}</td>
                                <td>{{ $item->benang_warna }}</td>
                                <td>{{ number_format($item->kebutuhan) }}</td>
                                <td>{{ number_format($item->min_stock) }}</td>
                                <td>{{ number_format($item->total_kebutuhan) }}</td>
                                <td>{{ number_format($item->stock_supplier) }}</td>
                                <td>{{ number_format($item->stock_gudang_induk) }}</td>
                                <td>{{ number_format($item->permintaan, 2) }}</td>
                            </tr>
                            @endforeach
                        @endforeach
                        
                        <!-- Total row -->
                        <tr class="table-success">
                            <td colspan="2"><strong>TOTAL {{ strtoupper($jenisBenang) }}</strong></td>
                            <td><strong>{{ number_format($data['grand_total']['kebutuhan']) }}</strong></td>
                            <td><strong>{{ number_format($data['grand_total']['min_stock']) }}</strong></td>
                            <td><strong>{{ number_format($data['grand_total']['total_kebutuhan']) }}</strong></td>
                            <td><strong>{{ number_format($data['grand_total']['stock_supplier']) }}</strong></td>
                            <td><strong>{{ number_format($data['grand_total']['stock_gudang_induk']) }}</strong></td>
                            <td><strong>{{ number_format($data['grand_total']['permintaan'], 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endforeach
        @endif

        <!-- Spandex & Karet Data -->
        @if(count($spandexKaretData) > 0)
        <div class="subsection">
            <div class="subsection-title">SPANDEX & KARET</div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>JENIS BENANG</th>
                        <th>WARNA</th>
                        <th>KEBUTUHAN</th>
                        <th>MIN STOK</th>
                        <th>TOTAL KEBUTUHAN</th>
                        <th>STOK SUPPLIER</th>
                        <th>STOK GUDANG INDUK</th>
                        <th>PERMINTAAN</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $spandexKaretTotal = [
                        'kebutuhan' => 0,
                        'min_stock' => 0,
                        'total_kebutuhan' => 0,
                        'stock_supplier' => 0,
                        'stock_gudang_induk' => 0,
                        'permintaan' => 0
                    ];
                    @endphp

                    @foreach($spandexKaretData as $jenisBenang => $data)
                        @foreach($data['items'] as $warna => $items)
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->jenis_benang }}</td>
                                <td>{{ $item->benang_warna }}</td>
                                <td>{{ number_format($item->kebutuhan) }}</td>
                                <td>{{ number_format($item->min_stock) }}</td>
                                <td>{{ number_format($item->total_kebutuhan) }}</td>
                                <td>{{ number_format($item->stock_supplier) }}</td>
                                <td>{{ number_format($item->stock_gudang_induk) }}</td>
                                <td>{{ number_format($item->permintaan, 2) }}</td>
                            </tr>
                            @endforeach
                        @endforeach

                        @php
                        // Add to spandex karet total
                        $spandexKaretTotal['kebutuhan'] += $data['grand_total']['kebutuhan'];
                        $spandexKaretTotal['min_stock'] += $data['grand_total']['min_stock'];
                        $spandexKaretTotal['total_kebutuhan'] += $data['grand_total']['total_kebutuhan'];
                        $spandexKaretTotal['stock_supplier'] += $data['grand_total']['stock_supplier'];
                        $spandexKaretTotal['stock_gudang_induk'] += $data['grand_total']['stock_gudang_induk'];
                        $spandexKaretTotal['permintaan'] += $data['grand_total']['permintaan'];
                        @endphp
                    @endforeach

                    <!-- Spandex & Karet Subtotal -->
                    <tr class="table-warning">
                        <td colspan="2"><strong>TOTAL SPANDEX & KARET</strong></td>
                        <td><strong>{{ number_format($spandexKaretTotal['kebutuhan']) }}</strong></td>
                        <td><strong>{{ number_format($spandexKaretTotal['min_stock']) }}</strong></td>
                        <td><strong>{{ number_format($spandexKaretTotal['total_kebutuhan']) }}</strong></td>
                        <td><strong>{{ number_format($spandexKaretTotal['stock_supplier']) }}</strong></td>
                        <td><strong>{{ number_format($spandexKaretTotal['stock_gudang_induk']) }}</strong></td>
                        <td><strong>{{ number_format($spandexKaretTotal['permintaan'], 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        <!-- Overall Grand Total -->
        <div class="subsection">
            <table class="table">
                <thead>
                    <tr>
                        <th colspan="2">GRAND TOTAL</th>
                        <th>KEBUTUHAN</th>
                        <th>MIN STOK</th>
                        <th>TOTAL KEBUTUHAN</th>
                        <th>STOK SUPPLIER</th>
                        <th>STOK GUDANG INDUK</th>
                        <th>PERMINTAAN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-success">
                        <td colspan="2"><strong>TOTAL KESELURUHAN</strong></td>
                        <td><strong>{{ number_format($overallTotal['kebutuhan']) }}</strong></td>
                        <td><strong>{{ number_format($overallTotal['min_stock']) }}</strong></td>
                        <td><strong>{{ number_format($overallTotal['total_kebutuhan']) }}</strong></td>
                        <td><strong>{{ number_format($overallTotal['stock_supplier']) }}</strong></td>
                        <td><strong>{{ number_format($overallTotal['stock_gudang_induk']) }}</strong></td>
                        <td><strong>{{ number_format($overallTotal['permintaan'], 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="small-text">Tidak ada data kebutuhan benang untuk periode ini.</div>
    @endif
    @endif

    @if($exportType === 'all' || $exportType === 'aksesoris')
    <!-- Page break for aksesoris section -->
    @if($exportType === 'all')
    <div class="page-break"></div>
    @endif
    
    <!-- KEBUTUHAN AKSESORIS SECTION -->
    <div class="section-title">KEBUTUHAN AKSESORIS</div>
    
    @if(isset($aksesorisData) && count($aksesorisData) > 0)
        @foreach($aksesorisData as $aksesorisKey => $aksesorisInfo)
        <div class="subsection">
            <div class="subsection-title">{{ strtoupper($aksesorisInfo['name']) }} ({{ $aksesorisInfo['bom_name'] }})</div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ARTIKEL</th>
                        <th>KATEGORI</th>
                        <th>KEBUTUHAN ARTIKEL</th>
                        @if($aksesorisInfo['use_size'])
                            <th>UKURAN</th>
                        @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                            <th>NAMA AKSESORIS</th>
                        @else
                            <th>NAMA AKSESORIS</th>
                        @endif
                        <th>TOTAL (PCS)</th>
                        @if($aksesorisInfo['show_kg_column'])
                            <th>TOTAL KEBUTUHAN (KG)</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($aksesorisInfo['items'] as $identifier => $items)
                        @foreach($items as $item)
                        <tr>
                            <td>{{ $item->artikel }}</td>
                            <td>{{ $item->category }}</td>
                            <td>{{ number_format($item->kebutuhan) }}</td>
                            @if($aksesorisInfo['use_size'])
                                <td>{{ $item->aksesoris_size }}</td>
                            @else
                                <td>{{ $item->aksesoris_name }}</td>
                            @endif
                            <td>{{ round($item->total_kebutuhan) }}</td>
                            @if($aksesorisInfo['show_kg_column'])
                                <td>-</td>
                            @endif
                        </tr>
                        @endforeach

                        <!-- Subtotal per identifier -->
                        @if(isset($aksesorisInfo['subtotals'][$identifier]))
                        <tr class="table-warning">
                            @if($aksesorisInfo['use_size'])
                                <td colspan="2"><strong>SUBTOTAL UKURAN {{ strtoupper($identifier) }}</strong></td>
                            @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                <td colspan="2"><strong>SUBTOTAL {{ strtoupper($identifier) }}</strong></td>
                            @else
                                <td colspan="2"><strong>SUBTOTAL {{ strtoupper($identifier) }}</strong></td>
                            @endif
                            <td><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['kebutuhan_artikel']) }}</strong></td>
                            <td></td>
                            <td><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['total_kebutuhan'], 2) }}</strong></td>
                            @if($aksesorisInfo['show_kg_column'])
                                <td></td>
                            @endif
                        </tr>
                        @endif
                    @endforeach

                    <!-- Grand total for this accessory -->
                    <tr class="table-success">
                        <td colspan="2"><strong>TOTAL {{ strtoupper($aksesorisInfo['name']) }}</strong></td>
                        <td><strong>{{ round($aksesorisInfo['grand_total']['kebutuhan_artikel']) }}</strong></td>
                        <td></td>
                        <td><strong>{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</strong></td>
                        @if($aksesorisInfo['show_kg_column'])
                            <td></td>
                        @endif
                    </tr>
                </tbody>
            </table>
        </div>
        @endforeach
    @else
        <div class="small-text">Tidak ada data kebutuhan aksesoris untuk periode ini.</div>
    @endif
    @endif

    <!-- Footer -->
    <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ccc; font-size: 8px;">
        <div>MPS Report - {{ $periodFormatted }}</div>
        <div>Generated on {{ date('d/m/Y H:i:s') }} by {{ auth()->user()->name ?? 'System' }}</div>
    </div>
</body>
</html>