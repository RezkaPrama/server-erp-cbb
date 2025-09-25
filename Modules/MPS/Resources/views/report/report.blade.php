@extends('layouts.app')
@section('title')Master Production Schedule @endsection
@section('subtitle')Report Master Production Schedule @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Master Production Schedule @endsection

@section('styles')
<style>
    /* Tabel dengan border putih */
    .table-bordered {
        border: 2px solid #ffffff !important;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #ffffff !important;
    }

    .table th {
        font-size: 12px;
        font-weight: bold;
        background-color: #343a40 !important;
        color: white !important;
        border-color: #ffffff !important;
    }

    .table td {
        font-size: 11px;
        vertical-align: middle;
        border-color: #ffffff !important;
    }

    .table-warning {
        background-color: #fff3cd !important;
    }

    .table-warning td {
        border-color: #ffffff !important;
    }

    .table-success {
        background-color: #d1e7dd !important;
    }

    .table-success td {
        border-color: #ffffff !important;
    }

    /* Untuk Metronic Theme - Override border colors */
    .table-striped>tbody>tr:nth-of-type(odd)>td {
        border-color: #ffffff !important;
    }

    .table-striped>tbody>tr:nth-of-type(even)>td {
        border-color: #ffffff !important;
    }

    .nav-tabs .nav-link {
        font-weight: bold;
        color: #495057;
    }

    .nav-tabs .nav-link.active {
        background-color: #007bff;
        color: white !important;
        border-color: #007bff;
    }

    .card {
        box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
    }

    @media print {

        .card-header .btn,
        .nav-tabs {
            display: none !important;
        }

        .tab-content .tab-pane {
            display: block !important;
            opacity: 1 !important;
        }

        .table {
            font-size: 10px !important;
        }

        .table th,
        .table td {
            padding: 2px !important;
        }

        /* Print juga dengan border putih */
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #ffffff !important;
        }
    }

    /* Enhanced Sticky Header dengan overflow support */
    .table-sticky-metronic {
        max-height: 70vh;
        overflow-y: auto;
        overflow-x: auto;
        /* Tambahkan untuk horizontal scroll */
        border-radius: var(--bs-border-radius);
        box-shadow: var(--bs-box-shadow);
        position: relative;
        /* Penting untuk sticky positioning */
    }

    .table-sticky-metronic thead th {
        position: sticky;
        top: 0;
        z-index: 1021;
        /* Tingkatkan z-index */
        background: var(--bs-gray-100);
        border-bottom: 2px solid var(--bs-primary);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        /* Tambahkan shadow langsung */
    }

    /* Tambahkan background gradient yang lebih solid */
    .table-sticky-metronic thead th {
        background: linear-gradient(135deg,
                #f8f9fa 0%,
                #e9ecef 100%) !important;
        color: var(--bs-gray-800);
        font-weight: var(--bs-font-weight-semibold);
        white-space: nowrap;
        /* Pastikan text tidak wrap */
    }

    /* Responsive adjustments */
    @media (max-width: 991.98px) {
        .table-sticky-metronic {
            max-height: 60vh;
        }

        .table-sticky-metronic thead th {
            font-size: 0.85rem;
            /* Kecilkan font pada mobile */
            padding: 0.5rem 0.25rem;
            /* Kurangi padding */
        }
    }

    /* Tambahan untuk memastikan sticky berfungsi */
    .table-sticky-metronic table {
        margin-bottom: 0;
    }

    .table-sticky-metronic tbody tr {
        background-color: #fff;
        /* Pastikan background row terlihat */
    }

    /* Jika menggunakan Bootstrap sticky-top class */
    .table-sticky thead.sticky-top th {
        background-color: #495057 !important;
        color: white !important;
        border-bottom: 2px solid #007bff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        z-index: 1020;
    }

    /* Atau untuk light theme */
    .table-sticky thead.sticky-top th {
        background-color: #f8f9fa !important;
        color: #495057 !important;
        border-bottom: 2px solid #007bff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        z-index: 1020;
    }

    .table-sticky-metronic thead.scrolled th {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        background: rgba(10, 92, 174, 0.95);
    }

    /* Export buttons styling */
    .export-buttons {
        margin-bottom: 15px;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 5px;
        border: 1px solid #dee2e6;
    }

    .export-buttons .btn {
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-menu {
        min-width: 200px;
    }

    /* TAMBAHAN BARU: CSS untuk styling editable cells dan alert rows */
    .editable-cell {
        cursor: pointer;
        border: 1px dashed #dee2e6 !important;
        border-radius: 4px;
        padding: 4px 8px;
        transition: all 0.2s ease;
        min-width: 80px;
        display: inline-block;
    }
    
    .editable-cell:hover {
        background-color: #f8f9fa;
        border-color: #007bff !important;
        transform: scale(1.02);
        box-shadow: 0 2px 4px rgba(0,123,255,0.2);
    }
    
    .table-danger {
        background-color: rgba(220, 53, 69, 0.1) !important;
        border-left: 4px solid #dc3545;
    }
    
    .table-danger td {
        border-color: rgba(220, 53, 69, 0.2) !important;
        background-color: rgba(220, 53, 69, 0.05) !important;
    }
    
    .table-danger:hover {
        background-color: rgba(220, 53, 69, 0.15) !important;
    }
    
    .saving-indicator {
        animation: pulse 1s infinite;
        color: #007bff;
        font-weight: bold;
    }
    
    .success-indicator {
        animation: fadeIn 0.5s;
        color: #28a745;
        font-weight: bold;
    }
    
    .error-indicator {
        animation: shake 0.5s;
        color: #dc3545;
        font-weight: bold;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .cursor-pointer {
        cursor: pointer;
    }
    
    /* Enhanced table styling */
    .table-sticky-metronic {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .table-sticky-metronic thead th {
        background: linear-gradient(135deg, #343a40 0%, #495057 100%);
        color: white;
        font-weight: 600;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        border: none;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .table-sticky-metronic thead.scrolled th {
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    /* Subtotal row styling */
    .table-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%) !important;
        font-weight: bold;
        border-top: 2px solid #17a2b8;
    }
    
    .table-info td {
        border-color: #17a2b8 !important;
    }
    
    /* Grand total row styling */
    .table-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%) !important;
        font-weight: bold;
        border-top: 3px solid #28a745;
    }
    
    .table-success td {
        border-color: #28a745 !important;
        font-size: 1.1em;
    }
    
    /* Alert icon styling */
    .fas.fa-exclamation-triangle {
        animation: blink 2s infinite;
    }
    
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0.3; }
    }
    
    /* Edit input styling */
    .edit-input {
        border: 2px solid #007bff !important;
        box-shadow: 0 0 10px rgba(0,123,255,0.3) !important;
        background-color: #fff;
        font-weight: bold;
    }
    
    .edit-input:focus {
        border-color: #0056b3 !important;
        box-shadow: 0 0 15px rgba(0,123,255,0.5) !important;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .editable-cell {
            min-width: 60px;
            font-size: 0.9em;
            padding: 2px 4px;
        }
        
        .table {
            font-size: 0.8em;
        }
        
        .table th, .table td {
            padding: 0.5rem 0.25rem;
        }
    }
    
    /* Loading overlay */
    .table-loading {
        position: relative;
    }
    
    .table-loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.8);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Print styles */
    @media print {
        .editable-cell {
            border: none !important;
            padding: 2px;
        }
        
        .table-danger {
            background-color: #ffebee !important;
            print-color-adjust: exact;
        }
        
        .fas.fa-exclamation-triangle {
            display: none;
        }
    }
    
    /* Tooltip custom styling */
    .tooltip {
        font-size: 0.875rem;
    }
    
    .tooltip-inner {
        background-color: #343a40;
        color: white;
        border-radius: 6px;
        padding: 8px 12px;
        max-width: 200px;
    }
    
    .tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #343a40;
    }
    
    .tooltip.bs-tooltip-bottom .tooltip-arrow::before {
        border-bottom-color: #343a40;
    }
    

</style>
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl" id="kt_content_container">
            <!-- Search Card -->
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">REKAP KEBUTUHAN ARTIKEL </h3>
                        <small class="text-muted">Period: {{ Carbon\Carbon::createFromFormat('Y-m', $selectedPeriod)->format('F Y') }}</small>
                    </div>
                    <div>
                        <a href="{{ route('report-mps.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        {{-- <h3 class="card-title mb-0">REKAP KEBUTUHAN ARTIKEL </h3>
                        <small class="text-muted">Period: {{ Carbon\Carbon::createFromFormat('Y-m', $selectedPeriod)->format('F Y') }}</small> --}}
                    </div>
                    <!-- Export Buttons -->
                    <div class="export-buttons">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-2"><i class="fas fa-download"></i> Export Options</h6>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportExcel('all')">
                                            <i class="fas fa-list"></i> Export All Data</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportExcel('kebutuhan')">
                                            <i class="fas fa-boxes"></i> hanya Kebutuhan Benang</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportExcel('aksesoris')">
                                            <i class="fas fa-tags"></i> hanya Kebutuhan Aksesoris</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportExcel('category')">
                                            <i class="fas fa-layer-group"></i> hanya Brand</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-2">&nbsp;</h6>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-file-pdf"></i> Export PDF
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportPdf('all')">
                                            <i class="fas fa-list"></i> Export All Data</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportPdf('kebutuhan')">
                                            <i class="fas fa-boxes"></i> hanya Kebutuhan Benang</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportPdf('aksesoris')">
                                            <i class="fas fa-tags"></i> hanya Kebutuhan Aksesoris</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportPdf('category')">
                                            <i class="fas fa-layer-group"></i> hanya Brand</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                

                <div class="card-body mt-15" >
                    @if(count($categories) > 0)
                    <!-- Navigation Tabs -->
                    <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                        <!-- KEBUTUHAN Tab (First Tab) -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="kebutuhan-tab" data-bs-toggle="tab" data-bs-target="#kebutuhan" type="button" role="tab">
                                KEBUTUHAN BENANG
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="kebutuhan-online-tab" data-bs-toggle="tab" data-bs-target="#kebutuhan-online" type="button" role="tab">
                                KEBUTUHAN BENANG ONLINE
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="aksesoris-tab" data-bs-toggle="tab" data-bs-target="#aksesoris" type="button" role="tab">
                                KEBUTUHAN AKSESORIS
                            </button>
                        </li>

                        <!-- TAMBAHAN BARU: Tab aksesoris online -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="aksesoris-online-tab" data-bs-toggle="tab" data-bs-target="#aksesoris-online" type="button" role="tab">
                                KEBUTUHAN AKSESORIS ONLINE
                            </button>
                        </li>

                        @foreach($categories as $index => $category)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="{{ Str::slug($category) }}-tab" data-bs-toggle="tab" data-bs-target="#{{ Str::slug($category) }}" type="button" role="tab">
                                {{ strtoupper($category) }}
                            </button>
                        </li>
                        @endforeach
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-15" id="categoryTabContent">

                        <!-- KEBUTUHAN Tab Content (First Tab) -->
                        <div class="tab-pane fade show active" id="kebutuhan" role="tabpanel">

                            @if(isset($kebutuhanData) && count($kebutuhanData) > 0)
                            @php
                            // Existing PHP code remains the same...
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

                                $overallTotal['kebutuhan'] += $data['grand_total']['kebutuhan'];
                                $overallTotal['min_stock'] += $data['grand_total']['min_stock'];
                                $overallTotal['total_kebutuhan'] += $data['grand_total']['total_kebutuhan'];
                                $overallTotal['stock_supplier'] += $data['grand_total']['stock_supplier'];
                                $overallTotal['stock_gudang_induk'] += $data['grand_total']['stock_gudang_induk'];
                                $overallTotal['permintaan'] += $data['grand_total']['permintaan'];
                            }
                            @endphp

                            <!-- Regular Yarn Data (if any) -->
                            @if(count($regularYarn) > 0)
                            @foreach($regularYarn as $jenisBenang => $data)
                            <div class="mb-4">
                                <h5 class="mb-3 text-primary">{{ strtoupper($jenisBenang) }}</h5>

                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th class="text-center">ARTIKEL</th>
                                                <th class="text-center">JENIS BENANG</th>
                                                <th class="text-center">WARNA</th>
                                                <th class="text-center">KEBUTUHAN (KG)</th>
                                                <th class="text-center">MIN STOK (KG)</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($data['items'] as $warna => $items)
                                                @foreach($items as $itemIndex => $item)
                                                {{-- @php
                                                    // Alert ketika stock_gudang_induk <= min_stock
                                                    $needsAlert = $item->stock_gudang_induk <= $item->min_stock && $item->min_stock > 0;
                                                    $rowClass = $needsAlert ? 'table-danger' : '';
                                                @endphp --}}
                                                {{-- <tr class="{{ $rowClass }}"> --}}
                                                <tr>
                                                    <td class="text-center">{{ $item->artikel }}</td>
                                                    <td class="text-center">{{ $item->jenis_benang }}</td>
                                                    <td class="text-center">{{ $item->benang_warna }}</td>
                                                    <td class="text-center">{{ number_format($item->kebutuhan, 2) }}</td>
                                                    <!-- MODIFIKASI: Non-editable untuk regular items -->
                                                    {{-- <td class="text-center">{{ number_format($item->min_stock) }}</td>
                                                    <td class="text-center">{{ number_format($item->stock_supplier) }}</td>
                                                    <td class="text-center">
                                                        {{ number_format($item->stock_gudang_induk) }}
                                                        @if($needsAlert)
                                                            <i class="fas fa-exclamation-triangle text-warning ms-1" title="Stock gudang kurang dari min stock!"></i>
                                                        @endif
                                                    </td>
                                                    <td class="text-center permintaan-value" 
                                                        data-yarn-name="{{ $item->jenis_benang }}" 
                                                        data-yarn-color="{{ $item->benang_warna }}">
                                                        {{ number_format($item->permintaan, 2) }}
                                                    </td> --}}
                                                    <td class="text-center">-</td>
                                                    <td class="text-center">-</td>
                                                    <td class="text-center">
                                                        -
                                                    </td>
                                                    <td class="text-center permintaan-value" 
                                                        data-yarn-name="{{ $item->jenis_benang }}" 
                                                        data-yarn-color="{{ $item->benang_warna }}">
                                                        -
                                                    </td>
                                                </tr>
                                                @endforeach
                                                
                                                <!-- MODIFIKASI: Subtotal row dengan editable fields -->
                                                @php
                                                    $subtotalAlert = $data['subtotals'][$warna]['stock_gudang_induk'] <= $data['subtotals'][$warna]['min_stock'] && $data['subtotals'][$warna]['min_stock'] > 0;
                                                    $subtotalRowClass = $subtotalAlert ? 'table-danger' : 'table-info';
                                                @endphp
                                                <tr class="{{ $subtotalRowClass }}">
                                                    <td colspan="3"><strong>SUBTOTAL ({{ strtoupper($jenisBenang) }} - {{ strtoupper($warna) }}) </strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['kebutuhan'], 2) }}</strong></td>
                                                    <!-- TAMBAHAN BARU: Min Stock yang bisa di-edit pada subtotal -->
                                                    <td class="text-center">
                                                        <strong>
                                                            <span class="min-stock-display editable-cell subtotal-editable" 
                                                                data-yarn-name="{{ $jenisBenang }}" 
                                                                data-yarn-color="{{ $warna }}"
                                                                data-field-name="min_stock"
                                                                data-current-value="{{ $data['subtotals'][$warna]['min_stock'] }}"
                                                                title="Double-click untuk edit Min Stock">
                                                                {{ number_format($data['subtotals'][$warna]['min_stock']) }}
                                                            </span>
                                                        </strong>
                                                    </td>
                                                    <!-- TAMBAHAN BARU: Stock Supplier yang bisa di-edit pada subtotal -->
                                                    <td class="text-center">
                                                        <strong>
                                                            <span class="stock-supplier-display editable-cell subtotal-editable" 
                                                                data-yarn-name="{{ $jenisBenang }}" 
                                                                data-yarn-color="{{ $warna }}"
                                                                data-field-name="stock_supplier"
                                                                data-current-value="{{ $data['subtotals'][$warna]['stock_supplier'] }}"
                                                                title="Double-click untuk edit Stock Supplier">
                                                                {{ number_format($data['subtotals'][$warna]['stock_supplier']) }}
                                                            </span>
                                                        </strong>
                                                    </td>
                                                    <!-- TAMBAHAN BARU: Stock Gudang Induk yang bisa di-edit pada subtotal -->
                                                    <td class="text-center">
                                                        <strong>
                                                            <span class="stock-gudang-display editable-cell subtotal-editable" 
                                                                data-yarn-name="{{ $jenisBenang }}" 
                                                                data-yarn-color="{{ $warna }}"
                                                                data-field-name="stock_gudang_induk"
                                                                data-current-value="{{ $data['subtotals'][$warna]['stock_gudang_induk'] }}"
                                                                title="Double-click untuk edit Stock Gudang Induk">
                                                                {{ number_format($data['subtotals'][$warna]['stock_gudang_induk']) }}
                                                                @if($subtotalAlert)
                                                                    <i class="fas fa-exclamation-triangle text-warning ms-1" title="Stock gudang kurang dari min stock!"></i>
                                                                @endif
                                                            </span>
                                                        </strong>
                                                    </td>
                                                    <!-- TAMBAHAN BARU: Permintaan pada subtotal (akan diupdate otomatis) -->
                                                    <td class="text-center">
                                                        <strong class="subtotal-permintaan" 
                                                                data-yarn-name="{{ $jenisBenang }}" 
                                                                data-yarn-color="{{ $warna }}">
                                                            {{ number_format($data['subtotals'][$warna]['permintaan'], 2) }}
                                                        </strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endforeach
                            @endif

                            <!-- Combined Spandex & Karet Table -->
                            @if(count($spandexKaretData) > 0)
                            <div class="mb-4">
                                <h5 class="mb-3 text-primary">SPANDEX & KARET</h5>

                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th class="text-center">JENIS BENANG</th>
                                                <th class="text-center">WARNA</th>
                                                <th class="text-center">KEBUTUHAN</th>
                                                <th class="text-center">MIN STOK (KG)</th>
                                                {{-- <th class="text-center">TOTAL KEBUTUHAN</th> --}}
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($spandexKaretData as $jenisBenang => $data)
                                                @foreach($data['items'] as $warna => $items)
                                                    @foreach($items as $itemIndex => $item)
                                                    @php
                                                        // PERUBAHAN: Alert ketika stock_gudang_induk <= min_stock
                                                        $needsAlert = $item->stock_gudang_induk <= $item->min_stock && $item->min_stock > 0;
                                                        $rowClass = $needsAlert ? 'table-danger' : '';
                                                    @endphp
                                                    <tr class="{{ $rowClass }}">
                                                        <td class="text-center">{{ $item->jenis_benang }}</td>
                                                        <td class="text-center">{{ $item->benang_warna }}</td>
                                                        <td class="text-center">{{ number_format($item->kebutuhan, 2) }}</td>
                                                        <!-- MODIFIKASI: Min Stock yang bisa di-edit untuk Spandex & Karet -->
                                                        <td class="text-center">
                                                            <span class="min-stock-display editable-cell" 
                                                                data-yarn-name="{{ $item->jenis_benang }}" 
                                                                data-yarn-color="{{ $item->benang_warna }}"
                                                                data-field-name="min_stock"
                                                                data-current-value="{{ $item->min_stock }}"
                                                                title="Double-click untuk edit Min Stock">
                                                                {{ number_format($item->min_stock) }}
                                                            </span>
                                                        </td>
                                                        {{-- <td class="text-center">{{ number_format($item->total_kebutuhan, 2) }}</td> --}}
                                                        <!-- TAMBAHAN BARU: Stock Supplier yang bisa di-edit untuk Spandex & Karet -->
                                                        <td class="text-center">
                                                            <span class="stock-supplier-display editable-cell" 
                                                                data-yarn-name="{{ $item->jenis_benang }}" 
                                                                data-yarn-color="{{ $item->benang_warna }}"
                                                                data-field-name="stock_supplier"
                                                                data-current-value="{{ $item->stock_supplier }}"
                                                                title="Double-click untuk edit Stock Supplier">
                                                                {{ number_format($item->stock_supplier) }}
                                                            </span>
                                                        </td>
                                                        <!-- TAMBAHAN BARU: Stock Gudang Induk yang bisa di-edit untuk Spandex & Karet -->
                                                        <td class="text-center">
                                                            <span class="stock-gudang-display editable-cell" 
                                                                data-yarn-name="{{ $item->jenis_benang }}" 
                                                                data-yarn-color="{{ $item->benang_warna }}"
                                                                data-field-name="stock_gudang_induk"
                                                                data-current-value="{{ $item->stock_gudang_induk }}"
                                                                title="Double-click untuk edit Stock Gudang Induk">
                                                                {{ number_format($item->stock_gudang_induk) }}
                                                                @if($needsAlert)
                                                                    <i class="fas fa-exclamation-triangle text-warning ms-1" title="Stock gudang sudah mencukupi min stock!"></i>
                                                                @endif
                                                            </span>
                                                        </td>
                                                        <td class="text-center">{{ number_format($item->permintaan, 2) }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif

                            <!-- Overall Grand Total -->
                            @if(count($kebutuhanData) > 0)
                            <div class="mb-4 mt-10">
                                <h5 class="mb-3 text-primary">TOTAL KEBUTUHAN</h5>

                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th class="text-center">JENIS BENANG</th>
                                                <th class="text-center">WARNA</th>
                                                <th class="text-center">KEBUTUHAN</th>
                                                <th class="text-center">TOTAL KEBUTUHAN</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Regular Yarn Subtotals -->
                                            @if(count($regularYarn) > 0)
                                            @foreach($regularYarn as $jenisBenang => $data)
                                                @foreach($data['subtotals'] as $warna => $subtotal)
                                                @php
                                                    $subtotalAlert = $subtotal['stock_gudang_induk'] <= $subtotal['min_stock'] && $subtotal['min_stock'] > 0;
                                                    $subtotalRowClass = $subtotalAlert ? 'table-danger' : '';
                                                @endphp
                                                <tr class="{{ $subtotalRowClass }}">
                                                    <td class="text-center"><strong>{{ strtoupper($jenisBenang) }}</strong></td>
                                                    <td class="text-center"><strong>{{ strtoupper($warna) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($subtotal['kebutuhan'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($subtotal['total_kebutuhan'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($subtotal['stock_supplier']) }}</strong></td>
                                                    <td class="text-center">
                                                        <strong>{{ number_format($subtotal['stock_gudang_induk']) }}</strong>
                                                        @if($subtotalAlert)
                                                            <i class="fas fa-exclamation-triangle text-warning ms-1" title="Stock gudang kurang dari min stock!"></i>
                                                        @endif
                                                    </td>
                                                    <td class="text-center"><strong>{{ number_format($subtotal['permintaan'], 2) }}</strong></td>
                                                </tr>
                                                @endforeach
                                            @endforeach
                                            @endif
                                            
                                            <!-- Spandex & Karet Data -->
                                            @if(count($spandexKaretData) > 0)
                                            @foreach($spandexKaretData as $jenisBenang => $data)
                                                @foreach($data['items'] as $warna => $items)
                                                    @foreach($items as $itemIndex => $item)
                                                    @php
                                                        $needsAlert = $item->stock_gudang_induk <= $item->min_stock && $item->min_stock > 0;
                                                        $rowClass = $needsAlert ? 'table-danger' : '';
                                                    @endphp
                                                    <tr class="{{ $rowClass }}">
                                                        <td class="text-center"><strong>{{ strtoupper($item->jenis_benang) }}</strong></td>
                                                        <td class="text-center"><strong>{{ strtoupper($item->benang_warna) }}</strong></td>
                                                        <td class="text-center"><strong>{{ number_format($item->kebutuhan, 2) }}</strong></td>
                                                        <td class="text-center"><strong>{{ number_format($item->total_kebutuhan, 2) }}</strong></td>
                                                        <td class="text-center"><strong>{{ number_format($item->stock_supplier) }}</strong></td>
                                                        <td class="text-center">
                                                            <strong>{{ number_format($item->stock_gudang_induk) }}</strong>
                                                            @if($needsAlert)
                                                                <i class="fas fa-exclamation-triangle text-warning ms-1" title="Stock gudang kurang dari min stock!"></i>
                                                            @endif
                                                        </td>
                                                        <td class="text-center"><strong>{{ number_format($item->permintaan, 2) }}</strong></td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                            @endif
                                            
                                            <!-- Grand Total Row -->
                                            <tr class="table-success">
                                                <td colspan="2"><strong>TOTAL KESELURUHAN</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['kebutuhan']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['total_kebutuhan']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['stock_supplier']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['stock_gudang_induk']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['permintaan'], 2) }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif

                            @else
                            <div class="text-center mt-5 mb-5">
                                <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                                <h5 class="text-muted">Data kebutuhan tidak tersedia</h5>
                                <p class="text-muted">Silakan pilih periode untuk melihat data kebutuhan benang.</p>
                            </div>
                            @endif
                        </div>

                        <!-- TAB KEBUTUHAN BENANG ONLINE (BARU) -->
                        <div class="tab-pane fade" id="kebutuhan-online" role="tabpanel">
                            @if(isset($kebutuhanOnlineData) && count($kebutuhanOnlineData) > 0)
                            @php
                            // Separate yarn types into categories untuk online
                            $regularYarnOnline = [];
                            $spandexKaretOnlineData = [];
                            $overallTotalOnline = [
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

                            foreach($kebutuhanOnlineData as $jenisBenang => $data) {
                                if (in_array($jenisBenang, $spandexKaretTypes)) {
                                    $spandexKaretOnlineData[$jenisBenang] = $data;
                                } else {
                                    $regularYarnOnline[$jenisBenang] = $data;
                                }

                                // Add to overall total
                                $overallTotalOnline['kebutuhan'] += $data['grand_total']['kebutuhan'];
                                $overallTotalOnline['min_stock'] += $data['grand_total']['min_stock'];
                                $overallTotalOnline['total_kebutuhan'] += $data['grand_total']['total_kebutuhan'];
                                $overallTotalOnline['stock_supplier'] += $data['grand_total']['stock_supplier'];
                                $overallTotalOnline['stock_gudang_induk'] += $data['grand_total']['stock_gudang_induk'];
                                $overallTotalOnline['permintaan'] += $data['grand_total']['permintaan'];
                            }
                            @endphp

                            <!-- Regular Yarn Data Online (if any) -->
                            @if(count($regularYarnOnline) > 0)
                            @foreach($regularYarnOnline as $jenisBenang => $data)
                            <div class="mb-4">
                                <h5 class="mb-3 text-primary">{{ strtoupper($jenisBenang) }} - ONLINE</h5>

                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th class="text-center">ARTIKEL</th>
                                                <th class="text-center">JENIS BENANG</th>
                                                <th class="text-center">WARNA</th>
                                                <th class="text-center">KEBUTUHAN (KG)</th>
                                                <th class="text-center">MIN STOK (KG)</th>
                                                <th class="text-center">TOTAL KEBUTUHAN</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($data['items'] as $warna => $items)
                                                @foreach($items as $itemIndex => $item)
                                                <tr>
                                                    <td class="text-center">{{ $item->artikel ?? '-' }}</td>
                                                    <td class="text-center">{{ $item->jenis_benang }}</td>
                                                    <td class="text-center">{{ $item->benang_warna }}</td>
                                                    <td class="text-center">{{ number_format($item->kebutuhan, 2) }}</td>
                                                    <td class="text-center">{{ number_format($item->min_stock) }}</td>
                                                    <td class="text-center">{{ number_format($item->total_kebutuhan, 2) }}</td>
                                                    <td class="text-center">{{ number_format($item->stock_supplier) }}</td>
                                                    <td class="text-center">{{ number_format($item->stock_gudang_induk) }}</td>
                                                    <td class="text-center">{{ number_format($item->permintaan, 2) }}</td>
                                                </tr>
                                                @endforeach
                                                
                                                <!-- Subtotal per warna untuk online -->
                                                @if(isset($data['subtotals'][$warna]))
                                                <tr class="table-info">
                                                    <td colspan="3"><strong>SUBTOTAL {{ strtoupper($warna) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['kebutuhan'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['min_stock']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['total_kebutuhan'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['stock_supplier']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['stock_gudang_induk']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['permintaan'], 2) }}</strong></td>
                                                </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Data menampilkan kebutuhan individual per artikel online dalam satuan KG (3 digit desimal)
                                </small>
                            </div>
                            @endforeach
                            @endif

                            <!-- Combined Spandex & Karet Table untuk Online -->
                            @if(count($spandexKaretOnlineData) > 0)
                            <div class="mb-4">
                                <h5 class="mb-3 text-primary">SPANDEX & KARET - ONLINE</h5>

                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th class="text-center">JENIS BENANG</th>
                                                <th class="text-center">WARNA</th>
                                                <th class="text-center">KEBUTUHAN</th>
                                                <th class="text-center">MIN STOK (KG)</th>
                                                <th class="text-center">TOTAL KEBUTUHAN</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($spandexKaretOnlineData as $jenisBenang => $data)
                                                @foreach($data['items'] as $warna => $items)
                                                    @foreach($items as $itemIndex => $item)
                                                    <tr>
                                                        <td class="text-center">{{ $item->jenis_benang }}</td>
                                                        <td class="text-center">{{ $item->benang_warna }}</td>
                                                        <td class="text-center">{{ number_format($item->kebutuhan, 2) }}</td>
                                                        <td class="text-center">{{ number_format($item->min_stock) }}</td>
                                                        <td class="text-center">{{ number_format($item->total_kebutuhan, 2) }}</td>
                                                        <td class="text-center">{{ number_format($item->stock_supplier) }}</td>
                                                        <td class="text-center">{{ number_format($item->stock_gudang_induk) }}</td>
                                                        <td class="text-center">{{ number_format($item->permintaan, 2) }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif

                            <!-- Overall Grand Total untuk Online -->
                            @if(count($kebutuhanOnlineData) > 0)
                            <div class="mb-4 mt-10">
                                <h5 class="mb-3 text-primary">TOTAL KEBUTUHAN ONLINE</h5>
                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th colspan="2" class="text-center">GRAND TOTAL ONLINE</th>
                                                <th class="text-center">KEBUTUHAN</th>
                                                <th class="text-center">MIN STOK (KG)</th>
                                                <th class="text-center">TOTAL KEBUTUHAN</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-warning">
                                                <td colspan="2"><strong>TOTAL KESELURUHAN ONLINE</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotalOnline['kebutuhan']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotalOnline['min_stock']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotalOnline['total_kebutuhan']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotalOnline['stock_supplier']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotalOnline['stock_gudang_induk']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotalOnline['permintaan'], 2) }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif

                            @else
                            <div class="text-center mt-5 mb-5">
                                <i class="fas fa-info-circle fa-3x text-warning mb-3"></i>
                                <h5 class="text-muted">Data kebutuhan benang online tidak tersedia</h5>
                                <p class="text-muted">Kategori online: HAWRA, FATIYA, SALMA</p>
                            </div>
                            @endif
                        </div>

                        <!-- TAMBAHAN BARU: KEBUTUHAN AKSESORIS Tab Content -->
                        <div class="tab-pane fade" id="aksesoris" role="tabpanel">

                            @if(isset($aksesorisData) && count($aksesorisData) > 0)
                                
                                @foreach($aksesorisData as $aksesorisKey => $aksesorisInfo)
                                <div class="mb-4">
                                    <h5 class="mb-3 text-primary">{{ strtoupper($aksesorisInfo['name']) }} ({{ $aksesorisInfo['bom_name'] }})</h5>

                                    <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                        <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                            <thead class="sticky-top table-dark">
                                                <tr>
                                                    <th class="text-center">ARTIKEL</th>
                                                    <th class="text-center">KATEGORI</th>
                                                    {{-- Header berubah berdasarkan jenis aksesoris --}}
                                                    @if($aksesorisInfo['use_size'])
                                                        <th class="text-center">UKURAN</th>
                                                    @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                                        <th class="text-center">NAMA AKSESORIS</th>
                                                    @else
                                                        <th class="text-center">NAMA AKSESORIS</th>
                                                    @endif
                                                    <th class="text-center">KEBUTUHAN (PCS)</th>
                                                    
                                                    {{-- TAMBAHAN BARU: Kolom Min Stock, Stock Gudang, dan Total --}}
                                                    <th class="text-center">MIN STOCK (PCS)</th>
                                                    <th class="text-center">STOCK GUDANG (PCS)</th>
                                                    <th class="text-center">TOTAL KEBUTUHAN (PCS)</th>
                                                    
                                                    {{-- MODIFIKASI: Kondisional untuk kolom KG --}}
                                                    @if($aksesorisInfo['show_kg_column'])
                                                        <th class="text-center">TOTAL KEBUTUHAN (KG)</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($aksesorisInfo['items'] as $identifier => $items)
                                                    @foreach($items as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $item->artikel }}</td>
                                                        <td class="text-center">{{ $item->category }}</td>
                                                        {{-- Tampilkan berdasarkan jenis aksesoris --}}
                                                        @if($aksesorisInfo['use_size'])
                                                            <td class="text-center">{{ $item->aksesoris_size }}</td>
                                                        @else
                                                            <td class="text-center">{{ $item->aksesoris_name }}</td>
                                                        @endif
                                                        <td class="text-center">{{ round($item->total_kebutuhan) }}</td>
                                                        
                                                        {{-- TAMBAHAN BARU: Tampilkan Min Stock, Stock Gudang, dan Total --}}
                                                        <td class="text-center">{{ round($item->min_stock) }}</td>
                                                        <td class="text-center">{{ round($item->stock_gudang) }}</td>
                                                        <td class="text-center">{{ round($item->total_final) }}</td>
                                                        
                                                        {{-- MODIFIKASI: Kondisional untuk kolom KG --}}
                                                        @if($aksesorisInfo['show_kg_column'])
                                                            <td class="text-center"> - </td>
                                                        @endif
                                                    </tr>
                                                    @endforeach

                                                    <!-- Subtotal per identifier -->
                                                    @if(isset($aksesorisInfo['subtotals'][$identifier]))
                                                    <tr class="table-warning">
                                                        {{-- Label subtotal sesuai dengan tipe data --}}
                                                        @if($aksesorisInfo['use_size'])
                                                            <td colspan="2"><strong>SUBTOTAL UKURAN {{ strtoupper($identifier) }}</strong></td>
                                                        @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                                            <td colspan="2"><strong>SUBTOTAL {{ strtoupper($identifier) }}</strong></td>
                                                        @else
                                                            <td colspan="2"><strong>SUBTOTAL {{ strtoupper($identifier) }}</strong></td>
                                                        @endif
                                                        <td></td>
                                                        <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['total_kebutuhan'], 2) }}</strong></td>
                                                        
                                                        {{-- TAMBAHAN BARU: Subtotal untuk Min Stock, Stock Gudang, dan Total --}}
                                                        <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['min_stock'], 2) }}</strong></td>
                                                        <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['stock_gudang'], 2) }}</strong></td>
                                                        <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['total_final'], 2) }}</strong></td>
                                                        
                                                        {{-- MODIFIKASI: Kondisional untuk kolom KG --}}
                                                        @if($aksesorisInfo['show_kg_column'])
                                                            <td></td>
                                                        @endif
                                                    </tr>
                                                    @endif
                                                @endforeach

                                                <!-- Grand Total per kategori aksesoris -->
                                                <tr class="table-success">
                                                    <td colspan="2"><strong>TOTAL {{ strtoupper($aksesorisInfo['name']) }}</strong></td>
                                                    <td></td>
                                                    <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</strong></td>
                                                    
                                                    {{-- TAMBAHAN BARU: Grand Total untuk Min Stock, Stock Gudang, dan Total --}}
                                                    <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['min_stock'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['stock_gudang'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['total_final'], 2) }}</strong></td>
                                                    
                                                    {{-- MODIFIKASI: Kondisional untuk kolom KG --}}
                                                    @if($aksesorisInfo['show_kg_column'])
                                                        <td></td>
                                                    @endif
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        @if($aksesorisKey === 'penjepit')
                                            Total kebutuhan dihitung dari: Kebutuhan Artikel × 12 (untuk artikel dengan penjepit alumunium = 'ya')
                                        @else
                                            Total kebutuhan dihitung dari: Kebutuhan Artikel × Quantity per Unit
                                        @endif
                                        @if($aksesorisInfo['use_size'])
                                            <br><strong>Note:</strong> Data dikelompokkan berdasarkan ukuran plastik
                                        @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                            <br><strong>Note:</strong> Data dikelompokkan berdasarkan kategori
                                        @endif
                                        <br><strong>Formula Total:</strong> KEBUTUHAN (PCS) + Min Stock - Stock Gudang
                                    </small>
                                </div>
                                @endforeach

                                <!-- Overall Summary Table untuk semua aksesoris -->
                                @php
                                $overallAksesorisTotal = [
                                    'kebutuhan_artikel' => 0,
                                    'total_kebutuhan' => 0,
                                    'min_stock' => 0,
                                    'stock_gudang' => 0,
                                    'total_final' => 0
                                ];

                                foreach($aksesorisData as $aksesoris) {
                                    $overallAksesorisTotal['kebutuhan_artikel'] += $aksesoris['grand_total']['kebutuhan_artikel'];
                                    $overallAksesorisTotal['total_kebutuhan'] += $aksesoris['grand_total']['total_kebutuhan'];
                                    $overallAksesorisTotal['min_stock'] += $aksesoris['grand_total']['min_stock'];
                                    $overallAksesorisTotal['stock_gudang'] += $aksesoris['grand_total']['stock_gudang'];
                                    $overallAksesorisTotal['total_final'] += $aksesoris['grand_total']['total_final'];
                                }
                                @endphp

                                <div class="mb-4">
                                    <h5 class="mb-3 text-success">RINGKASAN TOTAL AKSESORIS</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="text-center">JENIS AKSESORIS</th>
                                                    <th class="text-center">TOTAL KEBUTUHAN ARTIKEL</th>
                                                    <th class="text-center">TOTAL KEBUTUHAN AKSESORIS</th>
                                                    {{-- TAMBAHAN BARU: Header untuk Min Stock, Stock Gudang, dan Total --}}
                                                    <th class="text-center">TOTAL MIN STOCK</th>
                                                    <th class="text-center">TOTAL STOCK GUDANG</th>
                                                    <th class="text-center">TOTAL KEBUTUHAN FINAL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($aksesorisData as $aksesorisKey => $aksesorisInfo)
                                                <tr>
                                                    <td class="text-center"><strong>{{ strtoupper($aksesorisInfo['name']) }}</strong></td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['kebutuhan_artikel']) }}</td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</td>
                                                    {{-- TAMBAHAN BARU: Tampilkan Min Stock, Stock Gudang, dan Total --}}
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['min_stock'], 2) }}</td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['stock_gudang'], 2) }}</td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['total_final'], 2) }}</td>
                                                </tr>
                                                @endforeach

                                                <!-- Grand Total -->
                                                <tr class="table-success">
                                                    <td class="text-center"><strong>GRAND TOTAL</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['kebutuhan_artikel']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['total_kebutuhan'], 2) }}</strong></td>
                                                    {{-- TAMBAHAN BARU: Grand Total untuk Min Stock, Stock Gudang, dan Total --}}
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['min_stock'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['stock_gudang'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['total_final'], 2) }}</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            @else
                                <div class="text-center mt-5 mb-5">
                                    <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                                    <h5 class="text-muted">Data kebutuhan aksesoris tidak tersedia</h5>
                                    <p class="text-muted">Tidak ada data aksesoris yang ditemukan untuk periode yang dipilih.</p>
                                </div>
                            @endif
                        </div>

                         <!-- TAB AKSESORIS ONLINE (BARU) -->
                        <div class="tab-pane fade" id="aksesoris-online" role="tabpanel">
                            @if(isset($aksesorisOnlineData) && count($aksesorisOnlineData) > 0)
                                
                                @foreach($aksesorisOnlineData as $aksesorisKey => $aksesorisInfo)
                                <div class="mb-4">
                                    <h5 class="mb-3 text-success">{{ strtoupper($aksesorisInfo['name']) }} ({{ $aksesorisInfo['bom_name'] }}) - ONLINE</h5>

                                    <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                        <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                            <thead class="sticky-top table-dark">
                                                <tr>
                                                    <th class="text-center">ARTIKEL</th>
                                                    <th class="text-center">KATEGORI</th>
                                                    {{-- Header berubah berdasarkan jenis aksesoris --}}
                                                    @if($aksesorisInfo['use_size'])
                                                        <th class="text-center">UKURAN</th>
                                                    @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                                        <th class="text-center">NAMA AKSESORIS</th>
                                                    @else
                                                        <th class="text-center">NAMA AKSESORIS</th>
                                                    @endif
                                                    <th class="text-center">KEBUTUHAN (PCS)</th>
                                                    {{-- <th class="text-center">TOTAL (PCS)</th> --}}
                                                    {{-- Kondisional untuk kolom KG --}}
                                                    @if($aksesorisInfo['show_kg_column'])
                                                        <th class="text-center">TOTAL KEBUTUHAN (KG)</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($aksesorisInfo['items'] as $identifier => $items)
                                                    @foreach($items as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $item->artikel }}</td>
                                                        <td class="text-center">{{ $item->category }}</td>
                                                        {{-- Tampilkan berdasarkan jenis aksesoris --}}
                                                        @if($aksesorisInfo['use_size'])
                                                            <td class="text-center">{{ $item->aksesoris_size }}</td>
                                                        @else
                                                            <td class="text-center">{{ $item->aksesoris_name }}</td>
                                                        @endif
                                                        <td class="text-center">{{ round($item->total_kebutuhan) }}</td>
                                                        {{-- Kondisional untuk kolom KG --}}
                                                        @if($aksesorisInfo['show_kg_column'])
                                                            <td class="text-center"> - </td>
                                                        @endif
                                                    </tr>
                                                    @endforeach

                                                    <!-- Subtotal per identifier untuk online -->
                                                    @if(isset($aksesorisInfo['subtotals'][$identifier]))
                                                    <tr class="table-info">
                                                        {{-- Label subtotal sesuai dengan tipe data --}}
                                                        @if($aksesorisInfo['use_size'])
                                                            <td colspan="2"><strong>SUBTOTAL UKURAN {{ strtoupper($identifier) }}</strong></td>
                                                        @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                                            <td colspan="2"><strong>SUBTOTAL {{ strtoupper($identifier) }}</strong></td>
                                                        @else
                                                            <td colspan="2"><strong>SUBTOTAL {{ strtoupper($identifier) }}</strong></td>
                                                        @endif
                                                        <td></td>
                                                        <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['total_kebutuhan'], 2) }}</strong></td>
                                                        {{-- Kondisional untuk kolom KG --}}
                                                        @if($aksesorisInfo['show_kg_column'])
                                                            <td></td>
                                                        @endif
                                                    </tr>
                                                    @endif
                                                @endforeach

                                                <!-- Grand Total per kategori aksesoris online -->
                                                <tr class="table-warning">
                                                    <td colspan="2"><strong>TOTAL {{ strtoupper($aksesorisInfo['name']) }} ONLINE</strong></td>
                                                    <td></td>
                                                    <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</strong></td>
                                                    {{-- Kondisional untuk kolom KG --}}
                                                    @if($aksesorisInfo['show_kg_column'])
                                                        <td></td>
                                                    @endif
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        @if($aksesorisKey === 'penjepit')
                                            Total kebutuhan dihitung dari: Kebutuhan Artikel × 12 (untuk artikel dengan penjepit alumunium = 'ya')
                                        @else
                                            Total kebutuhan dihitung dari: Kebutuhan Artikel × Quantity per Unit
                                        @endif
                                        @if($aksesorisInfo['use_size'])
                                            <br><strong>Note:</strong> Data dikelompokkan berdasarkan ukuran plastik
                                        @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                            <br><strong>Note:</strong> Data dikelompokkan berdasarkan kategori
                                        @endif
                                        <br><strong>Kategori Online:</strong> HAWRA, FATIYA, SALMA
                                    </small>
                                </div>
                                @endforeach

                                <!-- Overall Summary Table untuk semua aksesoris online -->
                                @php
                                $overallAksesorisOnlineTotal = [
                                    'kebutuhan_artikel' => 0,
                                    'total_kebutuhan' => 0
                                ];

                                foreach($aksesorisOnlineData as $aksesoris) {
                                    $overallAksesorisOnlineTotal['kebutuhan_artikel'] += $aksesoris['grand_total']['kebutuhan_artikel'];
                                    $overallAksesorisOnlineTotal['total_kebutuhan'] += $aksesoris['grand_total']['total_kebutuhan'];
                                }
                                @endphp

                                <div class="mb-4">
                                    <h5 class="mb-3 text-warning">RINGKASAN TOTAL AKSESORIS ONLINE</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="text-center">JENIS AKSESORIS</th>
                                                    <th class="text-center">TOTAL KEBUTUHAN ARTIKEL</th>
                                                    <th class="text-center">TOTAL KEBUTUHAN AKSESORIS</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($aksesorisOnlineData as $aksesorisKey => $aksesorisInfo)
                                                <tr>
                                                    <td class="text-center"><strong>{{ strtoupper($aksesorisInfo['name']) }}</strong></td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['kebutuhan_artikel']) }}</td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</td>
                                                </tr>
                                                @endforeach

                                                <!-- Grand Total Online -->
                                                <tr class="table-warning">
                                                    <td class="text-center"><strong>GRAND TOTAL ONLINE</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisOnlineTotal['kebutuhan_artikel']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisOnlineTotal['total_kebutuhan'], 2) }}</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            @else
                                <div class="text-center mt-5 mb-5">
                                    <i class="fas fa-info-circle fa-3x text-warning mb-3"></i>
                                    <h5 class="text-muted">Data kebutuhan aksesoris online tidak tersedia</h5>
                                    <p class="text-muted">Kategori online: HAWRA, FATIYA, SALMA</p>
                                    <p class="text-muted">Tidak ada data aksesoris online yang ditemukan untuk periode yang dipilih.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Category Tabs Content -->
                        @foreach($categories as $index => $category)
                        <div class="tab-pane fade" id="{{ Str::slug($category) }}" role="tabpanel">

                            <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                    <thead class="sticky-top table-dark">
                                        <tr>
                                            <th rowspan="2" class="text-center align-middle">ARTIKEL</th>
                                            <th rowspan="2" class="text-center align-middle">KEBUTUHAN</th>
                                            <th rowspan="2" class="text-center align-middle">MIN STOCK</th>
                                            <th rowspan="2" class="text-center align-middle">BERAT<br>(Gr)</th>
                                            <th rowspan="2" class="text-center align-middle">JENIS<br>BENANG</th>
                                            <th rowspan="2" class="text-center align-middle">ACUAN<br>BERAT</th>
                                            <th colspan="2" class="text-center">BENANG</th>
                                            <th colspan="2" class="text-center">SPX</th>
                                            <th colspan="2" class="text-center">KRT</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">WARNA</th>
                                            <th class="text-center">BERAT</th>
                                            <th class="text-center">PTh</th>
                                            <th class="text-center">HTm</th>
                                            <th class="text-center">PTh</th>
                                            <th class="text-center">HTm</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($mpsData[$category]))
                                        @foreach($mpsData[$category]['items'] as $jenisBenang => $items)
                                        @foreach($items as $itemIndex => $item)
                                        <tr>
                                            <td class="text-center">{{ $item->artikel }}</td>
                                            <td class="text-center">{{ number_format($item->kebutuhan) }}</td>
                                            <td class="text-center">{{ number_format($item->min_stock) }}</td>
                                            <td class="text-center">{{ number_format($item->berat_gr, 1) }}</td>
                                            <td class="text-center">{{ $item->jenis_benang }}</td>
                                            <td class="text-center">{{ number_format($item->acuan_berat, 2) }}</td>
                                            <td class="text-center">{{ $item->benang_warna }}</td>
                                            <td class="text-center">{{ number_format($item->benang_berat, 2) }}</td>
                                            <td class="text-center">{{ number_format($item->spx_pth, 2) }}</td>
                                            <td class="text-center">{{ number_format($item->spx_htm, 2) }}</td>
                                            <td class="text-center">{{ number_format($item->krt_pth, 2) }}</td>
                                            <td class="text-center">{{ number_format($item->krt_htm, 2) }}</td>
                                        </tr>
                                        @endforeach

                                        <!-- Subtotal row for each jenis_benang -->
                                        @if(isset($mpsData[$category]['subtotals'][$jenisBenang]))
                                        <tr class="table-warning">
                                            <td colspan="1"><strong>SUBTOTAL {{ $jenisBenang }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['kebutuhan']) }}</strong></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['acuan_berat'], 2) }}</strong></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['benang_berat'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['spx_pth'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['spx_htm'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['krt_pth'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['subtotals'][$jenisBenang]['krt_htm'], 2) }}</strong></td>
                                        </tr>
                                        @endif
                                        @endforeach

                                        <!-- Grand Total row -->
                                        <tr class="table-success">
                                            <td colspan="1"><strong>TOTAL</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['kebutuhan']) }}</strong></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['acuan_berat'], 2) }}</strong></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['benang_berat'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['spx_pth'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['spx_htm'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['krt_pth'], 2) }}</strong></td>
                                            <td class="text-center"><strong>{{ number_format($mpsData[$category]['grand_total']['krt_htm'], 2) }}</strong></td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center mt-5 mb-5">
                        <i class="fas fa-exclamation-triangle fa-5x text-warning mb-3"></i>
                        <h4 class="text-muted">Data tidak ditemukan</h4>
                        <p class="text-muted">Tidak ada data MPS yang tersedia untuk periode yang dipilih.</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-adjust table font size based on content
    document.addEventListener('DOMContentLoaded', function() {
        const tables = document.querySelectorAll('.table');
        tables.forEach(table => {
            const cols = table.querySelectorAll('th').length;
            if (cols > 10) {
                table.style.fontSize = '10px';
            }
        });

        // Add scroll shadow effect
        const tableContainer = document.querySelector('.table-sticky-metronic');
        if (tableContainer) {
            tableContainer.addEventListener('scroll', handleTableScroll);
        }

        function handleTableScroll(event) {
            const container = event.target;
            const thead = container.querySelector('thead');

            if (container.scrollTop > 0) {
                thead.classList.add('scrolled');
            } else {
                thead.classList.remove('scrolled');
            }
        }

        // TAMBAHAN BARU: Initialize inline edit functionality
        initializeInlineEdit();
    });

    // UPDATED FUNCTION: Initialize inline edit for multiple fields
    function initializeInlineEdit() {
        let editingCell = null;

        // Double click to edit any editable cell
        $(document).on('dblclick', '.editable-cell', function() {
            if (editingCell) return; // Prevent multiple edits
            
            const $cell = $(this);
            const currentValue = parseFloat($cell.data('current-value')) || 0;
            const yarnName = $cell.data('yarn-name');
            const yarnColor = $cell.data('yarn-color');
            const fieldName = $cell.data('field-name');
            
            editingCell = $cell;
            
            // Create input
            const $input = $('<input>', {
                type: 'number',
                class: 'edit-input form-control form-control-sm',
                value: currentValue,
                step: '0.01',
                min: '0',
                style: 'text-align: center; border: 2px solid #007bff; width: 100%;'
            });
            
            // Replace content with input
            $cell.html($input);
            $input.focus().select();
            
            // Handle save on enter or blur
            $input.on('keypress blur', function(e) {
                if (e.type === 'keypress' && e.which !== 13) return; // Only enter key
                
                const newValue = parseFloat($(this).val()) || 0;
                saveFieldValue($cell, yarnName, yarnColor, fieldName, currentValue, newValue);
            });
            
            // Handle cancel on escape
            $input.on('keydown', function(e) {
                if (e.which === 27) { // Escape key
                    cancelEdit($cell, currentValue, fieldName);
                }
            });
        });

        // UPDATED FUNCTION: Save field value via AJAX
        function saveFieldValue($cell, yarnName, yarnColor, fieldName, oldValue, newValue) {
            if (newValue === oldValue) {
                cancelEdit($cell, oldValue, fieldName);
                return;
            }
            
            // Show saving indicator
            $cell.html('<span class="saving-indicator text-primary"><i class="fas fa-spinner fa-spin"></i> Saving...</span>');
            
            // AJAX call to save
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            $.ajax({
                url: '{{ route("report-mps.updateMinStock") }}',
                method: 'POST',
                data: {
                    yarn_name: yarnName,
                    yarn_color: yarnColor,
                    field_name: fieldName,
                    field_value: newValue,
                    period_month: "{{ $selectedPeriod ?? '' }}" // TAMBAHAN BARU
                },
                success: function(response) {
                    if (response.success) {
                        // Update display
                        $cell.data('current-value', newValue);
                        
                        // Show success indicator briefly
                        $cell.html('<span class="success-indicator text-success"><i class="fas fa-check"></i> Saved!</span>');
                        setTimeout(() => {
                            updateCellDisplay($cell, newValue, fieldName);
                            editingCell = null;
                            
                            // TAMBAHAN BARU: Update permintaan values without reload
                            if (response.recalculated_data) {
                                updatePermintaanValues(yarnName, yarnColor, response.recalculated_data);
                            }
                            
                            // Show success notification using existing toastr
                            if (typeof toastr !== 'undefined') {
                                toastr.success(response.message);
                            }
                            
                            // DIHAPUS: Auto reload tidak diperlukan lagi
                        }, 1000);
                    } else {
                        showError($cell, oldValue, fieldName, response.message);
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'Gagal menyimpan perubahan';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showError($cell, oldValue, fieldName, errorMessage);
                }
            });
        }
        
        // UPDATED FUNCTION: Function untuk update permintaan values (Regular Yarn + Spandex & Karet)
        function updatePermintaanValues(yarnName, yarnColor, recalculatedData) {
            // Determine current tab (offline/online)
            const activeTab = $('.tab-pane.active').attr('id');
            const dataType = activeTab === 'kebutuhan' ? 'offline' : 'online';
            
            if (recalculatedData[dataType]) {
                const data = recalculatedData[dataType];
                
                // TAMBAHAN BARU: Check if this is spandex/karet
                const spandexKaretTypes = [
                    'SPANDEX HITAM (CHARMOR NILON)',
                    'SPANDEX PUTIH (CHARMOR NILON)',
                    'SPANDEX HITAM ROTTO',
                    'SPANDEX PUTIH ROTTO',
                    'SPANDEX HITAM (CHARMOR)',
                    'SPANDEX PUTIH(CHARMOR)',
                    'KARET HITAM',
                    'KARET PUTIH'
                ];
                
                const isSpandexKaret = spandexKaretTypes.includes(yarnName);
                
                if (isSpandexKaret) {
                    // TAMBAHAN BARU: Handle Spandex & Karet table updates
                    updateSpandexKaretValues(yarnName, yarnColor, data);
                } else {
                    // Original logic for regular yarn
                    updateRegularYarnValues(yarnName, yarnColor, data);
                }
            }
        }
        
        // TAMBAHAN BARU: Function khusus untuk update Spandex & Karet
        function updateSpandexKaretValues(yarnName, yarnColor, data) {
            // Update permintaan dalam tabel Spandex & Karet
            $(`tr:has(td:contains("${yarnName}")) td:contains("${yarnColor}")`).closest('tr').find('td:last').text(number_format(data.permintaan, 2));
            
            // Update editable fields dalam tabel Spandex & Karet
            const $spandexKaretRow = $(`tr:has(.editable-cell[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"])`);
            
            if ($spandexKaretRow.length) {
                // Update min stock
                $spandexKaretRow.find(`.min-stock-display[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                    $(this).data('current-value', data.min_stock);
                    updateCellDisplay($(this), data.min_stock, 'min_stock');
                });
                
                // Update stock supplier
                $spandexKaretRow.find(`.stock-supplier-display[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                    $(this).data('current-value', data.stock_supplier);
                    updateCellDisplay($(this), data.stock_supplier, 'stock_supplier');
                });
                
                // Update stock gudang induk
                $spandexKaretRow.find(`.stock-gudang-display[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                    $(this).data('current-value', data.stock_gudang_induk);
                    updateCellDisplay($(this), data.stock_gudang_induk, 'stock_gudang_induk');
                });
                
                // Update row alert status
                updateRowAlertStatus($spandexKaretRow, data.stock_gudang_induk, data.min_stock);
            }
        }
        
        // EXTRACTED FUNCTION: Function khusus untuk update Regular Yarn
        function updateRegularYarnValues(yarnName, yarnColor, data) {
            // Update individual item permintaan values dengan data dari master
            $(`.permintaan-value[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                // Calculate individual permintaan menggunakan data yang sudah diupdate
                const $row = $(this).closest('tr');
                const kebutuhanText = $row.find('td').eq(3).text().replace(/[,\.]/g, '');
                const individualKebutuhan = parseFloat(kebutuhanText) || 0;
                
                const individualPermintaan = (individualKebutuhan + data.min_stock) - data.stock_supplier - data.stock_gudang_induk;
                $(this).text(number_format(individualPermintaan, 2));
            });
            
            // Update subtotal permintaan
            $(`.subtotal-permintaan[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).text(number_format(data.permintaan, 2));
            
            // Update subtotal values dengan nilai yang benar (bukan dari sum)
            const $subtotalRow = $(`.subtotal-editable[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).first().closest('tr');
            
            // Update min stock display in subtotal (nilai dari master data)
            $subtotalRow.find(`.min-stock-display[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                $(this).data('current-value', data.min_stock);
                updateCellDisplay($(this), data.min_stock, 'min_stock');
            });
            
            // Update stock supplier display in subtotal (nilai dari master data)
            $subtotalRow.find(`.stock-supplier-display[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                $(this).data('current-value', data.stock_supplier);
                updateCellDisplay($(this), data.stock_supplier, 'stock_supplier');
            });
            
            // Update stock gudang induk display in subtotal (nilai dari master data)
            $subtotalRow.find(`.stock-gudang-display[data-yarn-name="${yarnName}"][data-yarn-color="${yarnColor}"]`).each(function() {
                $(this).data('current-value', data.stock_gudang_induk);
                updateCellDisplay($(this), data.stock_gudang_induk, 'stock_gudang_induk');
            });
            
            // Update row alert status
            updateRowAlertStatus($subtotalRow, data.stock_gudang_induk, data.min_stock);
        }
        
        // TAMBAHAN BARU: Helper function for number formatting
        function number_format(number, decimals) {
            return parseFloat(number).toLocaleString('id-ID', {
                minimumFractionDigits: decimals || 0,
                maximumFractionDigits: decimals || 2
            });
        }
        
        // TAMBAHAN BARU: Function to update row alert status
        function updateRowAlertStatus($row, stockGudang, minStock) {
            if (stockGudang <= minStock && minStock > 0) {
                $row.addClass('table-danger').removeClass('table-info');
            } else {
                $row.removeClass('table-danger').addClass('table-info');
            }
        }
        
        // UPDATED FUNCTION: Update cell display with alert check
        function updateCellDisplay($cell, value, fieldName) {
            let displayValue = parseFloat(value).toLocaleString('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            });
            
            // Check if we need alert icon for stock_gudang_induk <= min_stock
            if (fieldName === 'stock_gudang_induk') {
                const minStockCell = $cell.closest('tr').find('[data-field-name="min_stock"]');
                const minStockValue = parseFloat(minStockCell.data('current-value')) || 0;
                
                if (value <= minStockValue && minStockValue > 0) {
                    displayValue += ' <i class="fas fa-exclamation-triangle text-warning ms-1" title="Stock gudang kurang dari min stock!"></i>';
                    // Add red background to row
                    $cell.closest('tr').addClass('table-danger').removeClass('table-info');
                } else {
                    // Remove red background from row, add blue for subtotal
                    if ($cell.hasClass('subtotal-editable')) {
                        $cell.closest('tr').removeClass('table-danger').addClass('table-info');
                    } else {
                        $cell.closest('tr').removeClass('table-danger');
                    }
                }
            }
            
            // Check alert juga ketika min_stock diubah
            if (fieldName === 'min_stock') {
                const stockGudangCell = $cell.closest('tr').find('[data-field-name="stock_gudang_induk"]');
                const stockGudangValue = parseFloat(stockGudangCell.data('current-value')) || 0;
                
                if (stockGudangValue <= value && value > 0) {
                    $cell.closest('tr').addClass('table-danger').removeClass('table-info');
                } else {
                    if ($cell.hasClass('subtotal-editable')) {
                        $cell.closest('tr').removeClass('table-danger').addClass('table-info');
                    } else {
                        $cell.closest('tr').removeClass('table-danger');
                    }
                }
            }
            
            $cell.html(displayValue);
        }
        
        // UPDATED FUNCTION: Cancel edit with proper formatting
        function cancelEdit($cell, originalValue, fieldName) {
            updateCellDisplay($cell, originalValue, fieldName);
            editingCell = null;
        }
        
        // UPDATED FUNCTION: Show error
        function showError($cell, originalValue, fieldName, errorMessage) {
            $cell.html('<span class="error-indicator text-danger"><i class="fas fa-times"></i> Error!</span>');
            setTimeout(() => {
                cancelEdit($cell, originalValue, fieldName);
                if (typeof toastr !== 'undefined') {
                    toastr.error(errorMessage);
                } else if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage
                    });
                } else {
                    alert(errorMessage);
                }
            }, 1500);
        }
        
        // Prevent accidental navigation while editing
        $(window).on('beforeunload', function(e) {
            if (editingCell) {
                return 'Anda sedang mengedit data. Perubahan akan hilang jika Anda meninggalkan halaman ini.';
            }
        });

        // Add tooltip to editable cells with field names
        $(document).on('mouseenter', '.editable-cell', function() {
            const fieldName = $(this).data('field-name');
            const fieldDisplayNames = {
                'min_stock': 'Min Stock',
                'stock_supplier': 'Stock Supplier',
                'stock_gudang_induk': 'Stock Gudang Induk'
            };
            const displayName = fieldDisplayNames[fieldName] || fieldName;
            $(this).attr('title', `Double-click untuk edit ${displayName}`);
        });

        // Add visual indicator for editable cells
        $('.editable-cell').addClass('cursor-pointer');
    }

    // Export functions (existing)
    function exportExcel(type) {
        let selectedPeriod = "{{ $selectedPeriod ?? '' }}";
        
        if (!selectedPeriod) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Period tidak tersedia. Silakan refresh halaman.'
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Exporting...',
            text: 'Sedang memproses export Excel',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Create form and submit
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('report-mps.export-excel') }}";
        form.style.display = 'none';

        // Add CSRF token
        let csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add period_month parameter
        let periodInput = document.createElement('input');
        periodInput.type = 'hidden';
        periodInput.name = 'period_month';
        periodInput.value = selectedPeriod;
        form.appendChild(periodInput);

        // Add export_type parameter
        let typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = 'export_type';
        typeInput.value = type;
        form.appendChild(typeInput);

        document.body.appendChild(form);
        form.submit();

        // Close loading after a delay
        setTimeout(() => {
            Swal.close();
            if (typeof toastr !== 'undefined') {
                toastr.success('Export Excel berhasil!');
            }
        }, 2000);
    }

    function exportPdf(type) {
        let selectedPeriod = "{{ $selectedPeriod ?? '' }}";
        
        if (!selectedPeriod) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Period tidak tersedia. Silakan refresh halaman.'
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Exporting...',
            text: 'Sedang memproses export PDF',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Create URL with parameters
        let url = "{{ route('report-mps.export-pdf') }}";

        // Method: Using POST form
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.target = '_blank';
        form.style.display = 'none';

        // Add CSRF token
        let csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add period_month parameter
        let periodInput = document.createElement('input');
        periodInput.type = 'hidden';
        periodInput.name = 'period_month';
        periodInput.value = selectedPeriod;
        form.appendChild(periodInput);

        // Add export_type parameter
        let typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = 'export_type';
        typeInput.value = type;
        form.appendChild(typeInput);

        document.body.appendChild(form);

        setTimeout(() => {
            form.submit();
            Swal.close();
            if (typeof toastr !== 'undefined') {
                toastr.success('Export PDF berhasil!');
            }
        }, 1000);
    }

    // Enhanced sticky header functionality
    $(document).ready(function() {
        $('.table-sticky-metronic').each(function() {
            const container = $(this);
            const thead = container.find('thead');
            
            container.on('scroll', function() {
                const scrollTop = container.scrollTop();
                if (scrollTop > 0) {
                    thead.addClass('scrolled');
                } else {
                    thead.removeClass('scrolled');
                }
            });
        });

        // Initialize tooltips for status badges
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Auto-refresh functionality (optional)
        let autoRefresh = false;
        $('#autoRefreshToggle').change(function() {
            autoRefresh = $(this).is(':checked');
            if (autoRefresh) {
                setInterval(function() {
                    if (autoRefresh) {
                        location.reload();
                    }
                }, 300000); // Refresh every 5 minutes
            }
        });
    });

    // Print functionality enhancement
    window.addEventListener('beforeprint', function() {
        // Hide unnecessary elements
        $('.export-buttons, .nav-tabs, .card-header .btn').hide();
        
        // Show all tab content for printing
        $('.tab-pane').addClass('show active');
    });

    window.addEventListener('afterprint', function() {
        // Restore original state
        $('.export-buttons, .nav-tabs, .card-header .btn').show();
        
        // Reset tab content
        $('.tab-pane').removeClass('show active');
        $('.tab-pane').first().addClass('show active');
    });

    // Tab switching with URL hash
    $(document).ready(function() {
        // Check if there's a hash in URL
        if (window.location.hash) {
            let tabId = window.location.hash.substring(1);
            let tabButton = $(`button[data-bs-target="#${tabId}"]`);
            if (tabButton.length) {
                tabButton.trigger('click');
            }
        }

        // Update URL when tab changes
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            let targetTab = $(e.target).attr('data-bs-target');
            if (targetTab) {
                history.replaceState(null, null, targetTab);
            }
        });
    });
</script>
@endpush
