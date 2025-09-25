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

    .editable-cell {
    cursor: pointer;
    border: 1px solid transparent;
    padding: 4px 8px;
    border-radius: 4px;
    transition: all 0.2s ease;
    position: relative;
}

.editable-cell:hover {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    box-shadow: 0 0 5px rgba(0,123,255,0.2);
}

.editable-cell:hover::after {
    content: "✎";
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 10px;
    color: #007bff;
    opacity: 0.7;
}

.edit-input {
    width: 100% !important;
    text-align: center;
    border: 2px solid #007bff !important;
    border-radius: 4px;
    padding: 4px 8px;
    font-size: inherit;
}

.edit-input:focus {
    outline: none;
    box-shadow: 0 0 10px rgba(0,123,255,0.3);
}

.saving-indicator {
    color: #007bff;
    font-style: italic;
    font-size: 12px;
}

.error-indicator {
    color: #dc3545;
    font-style: italic;
    font-size: 12px;
}

.success-indicator {
    color: #28a745;
    font-style: italic;
    font-size: 12px;
}

/* Animation for indicators */
.saving-indicator i,
.success-indicator i,
.error-indicator i {
    margin-right: 4px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .editable-cell {
        padding: 2px 4px;
    }
    
    .edit-input {
        padding: 2px 4px;
        font-size: 12px;
    }
}

/* Print styles - hide edit indicators */
@media print {
    .editable-cell:hover::after {
        display: none;
    }
    
    .editable-cell {
        border: none !important;
        background: transparent !important;
    }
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
                                                    <td class="text-center">{{ $item->jenis_benang }}</td>
                                                    <td class="text-center">{{ $item->benang_warna }}</td>
                                                    <td class="text-center">{{ number_format($item->kebutuhan, 2) }}</td>
                                                    <!-- MODIFIKASI: Min Stock yang bisa di-edit -->
                                                    <td class="text-center">
                                                        <span class="min-stock-display editable-cell" 
                                                            data-yarn-name="{{ $item->jenis_benang }}" 
                                                            data-yarn-color="{{ $item->benang_warna }}"
                                                            data-current-value="{{ $item->min_stock }}">
                                                            {{ number_format($item->min_stock) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">{{ number_format($item->total_kebutuhan, 2) }}</td>
                                                    <td class="text-center">{{ number_format($item->stock_supplier) }}</td>
                                                    <td class="text-center">{{ number_format($item->stock_gudang_induk) }}</td>
                                                    <td class="text-center">{{ number_format($item->permintaan, 2) }}</td>
                                                </tr>
                                                @endforeach
                                                
                                                <!-- Subtotal row -->
                                                <tr class="table-info">
                                                    <td colspan="2"><strong>SUBTOTAL {{ strtoupper($warna) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['kebutuhan'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['min_stock'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['total_kebutuhan'], 2) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['stock_supplier']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['stock_gudang_induk']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($data['subtotals'][$warna]['permintaan'], 2) }}</strong></td>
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
                                                <th class="text-center">TOTAL KEBUTUHAN</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($spandexKaretData as $jenisBenang => $data)
                                                @foreach($data['items'] as $warna => $items)
                                                    @foreach($items as $itemIndex => $item)
                                                    <tr>
                                                        <td class="text-center">{{ $item->jenis_benang }}</td>
                                                        <td class="text-center">{{ $item->benang_warna }}</td>
                                                        <td class="text-center">{{ number_format($item->kebutuhan, 2) }}</td>
                                                        <!-- MODIFIKASI: Min Stock yang bisa di-edit untuk Spandex & Karet -->
                                                        <td class="text-center">
                                                            <span class="min-stock-display editable-cell" 
                                                                data-yarn-name="{{ $item->jenis_benang }}" 
                                                                data-yarn-color="{{ $item->benang_warna }}"
                                                                data-current-value="{{ $item->min_stock }}">
                                                                {{ number_format($item->min_stock) }}
                                                            </span>
                                                        </td>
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

                            <!-- Overall Grand Total -->
                            @if(count($kebutuhanData) > 0)
                            <div class="mb-4 mt-10">
                                <h5 class="mb-3 text-primary">TOTAL KEBUTUHAN</h5>

                                <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                    <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                        <thead class="sticky-top table-dark">
                                            <tr>
                                                <th colspan="2" class="text-center">GRAND TOTAL</th>
                                                <th class="text-center">KEBUTUHAN</th>
                                                <th class="text-center">MIN STOK (KG)</th>
                                                <th class="text-center">TOTAL KEBUTUHAN</th>
                                                <th class="text-center">STOK SUPPLIER</th>
                                                <th class="text-center">STOK GUDANG INDUK</th>
                                                <th class="text-center">PERMINTAAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-success">
                                                <td colspan="2"><strong>TOTAL KESELURUHAN</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['kebutuhan']) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($overallTotal['min_stock']) }}</strong></td>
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
                                                    {{-- <th class="text-center">KEBUTUHAN ARTIKEL</th> --}}
                                                    {{-- Header berubah berdasarkan jenis aksesoris --}}
                                                    @if($aksesorisInfo['use_size'])
                                                        <th class="text-center">UKURAN</th>
                                                    @elseif(isset($aksesorisInfo['use_category']) && $aksesorisInfo['use_category'])
                                                        <th class="text-center">NAMA AKSESORIS</th>
                                                    @else
                                                        <th class="text-center">NAMA AKSESORIS</th>
                                                    @endif
                                                    {{-- <th class="text-center">TOTAL (PCS)</th> --}}
                                                    <th class="text-center">KEBUTUHAN (PCS)</th>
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
                                                        {{-- <td class="text-center">{{ number_format($item->kebutuhan) }}</td> --}}
                                                        {{-- Tampilkan berdasarkan jenis aksesoris --}}
                                                        @if($aksesorisInfo['use_size'])
                                                            <td class="text-center">{{ $item->aksesoris_size }}</td>
                                                        @else
                                                            <td class="text-center">{{ $item->aksesoris_name }}</td>
                                                        @endif
                                                        <td class="text-center">{{ round($item->total_kebutuhan) }}</td>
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
                                                        {{-- <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['kebutuhan_artikel']) }}</strong></td> --}}
                                                        <td></td>
                                                        <td class="text-center"><strong>{{ round($aksesorisInfo['subtotals'][$identifier]['total_kebutuhan'], 2) }}</strong></td>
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
                                                    {{-- <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['kebutuhan_artikel']) }}</strong></td> --}}
                                                    <td></td>
                                                    <td class="text-center"><strong>{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</strong></td>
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
                                    </small>
                                </div>
                                @endforeach

                                <!-- Overall Summary Table untuk semua aksesoris -->
                                @php
                                $overallAksesorisTotal = [
                                    'kebutuhan_artikel' => 0,
                                    'total_kebutuhan' => 0
                                ];

                                foreach($aksesorisData as $aksesoris) {
                                    $overallAksesorisTotal['kebutuhan_artikel'] += $aksesoris['grand_total']['kebutuhan_artikel'];
                                    $overallAksesorisTotal['total_kebutuhan'] += $aksesoris['grand_total']['total_kebutuhan'];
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
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($aksesorisData as $aksesorisKey => $aksesorisInfo)
                                                <tr>
                                                    <td class="text-center"><strong>{{ strtoupper($aksesorisInfo['name']) }}</strong></td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['kebutuhan_artikel']) }}</td>
                                                    <td class="text-center">{{ round($aksesorisInfo['grand_total']['total_kebutuhan'], 2) }}</td>
                                                </tr>
                                                @endforeach

                                                <!-- Grand Total -->
                                                <tr class="table-success">
                                                    <td class="text-center"><strong>GRAND TOTAL</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['kebutuhan_artikel']) }}</strong></td>
                                                    <td class="text-center"><strong>{{ round($overallAksesorisTotal['total_kebutuhan'], 2) }}</strong></td>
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

    // NEW FUNCTION: Initialize inline edit for min stock
    function initializeInlineEdit() {
        let editingCell = null;

        // Double click to edit min stock cells
        $(document).on('dblclick', '.editable-cell', function() {
            if (editingCell) return; // Prevent multiple edits
            
            const $cell = $(this);
            const currentValue = parseFloat($cell.data('current-value')) || 0;
            const yarnName = $cell.data('yarn-name');
            const yarnColor = $cell.data('yarn-color');
            
            editingCell = $cell;
            
            // Create input
            const $input = $('<input>', {
                type: 'number',
                class: 'edit-input form-control form-control-sm',
                value: currentValue,
                step: '0.01',
                min: '0',
                style: 'text-align: center; border: 2px solid #007bff;'
            });
            
            // Replace content with input
            $cell.html($input);
            $input.focus().select();
            
            // Handle save on enter or blur
            $input.on('keypress blur', function(e) {
                if (e.type === 'keypress' && e.which !== 13) return; // Only enter key
                
                const newValue = parseFloat($(this).val()) || 0;
                saveMinStock($cell, yarnName, yarnColor, currentValue, newValue);
            });
            
            // Handle cancel on escape
            $input.on('keydown', function(e) {
                if (e.which === 27) { // Escape key
                    cancelEdit($cell, currentValue);
                }
            });
        });

        // NEW FUNCTION: Save min stock via AJAX
        function saveMinStock($cell, yarnName, yarnColor, oldValue, newValue) {
            if (newValue === oldValue) {
                cancelEdit($cell, oldValue);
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
                    min_stock: newValue
                },
                success: function(response) {
                    if (response.success) {
                        // Update display
                        $cell.data('current-value', newValue);
                        
                        // Show success indicator briefly
                        $cell.html('<span class="success-indicator text-success"><i class="fas fa-check"></i> Saved!</span>');
                        setTimeout(() => {
                            $cell.html(response.new_value);
                            editingCell = null;
                            
                            // Show success notification using existing toastr
                            if (typeof toastr !== 'undefined') {
                                toastr.success('Min stock berhasil diupdate');
                            }
                            
                            // Optional: Reload page to refresh calculations
                            // setTimeout(() => window.location.reload(), 1500);
                        }, 1000);
                    } else {
                        showError($cell, oldValue, response.message);
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'Gagal menyimpan perubahan';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showError($cell, oldValue, errorMessage);
                }
            });
        }
        
        // NEW FUNCTION: Cancel edit
        function cancelEdit($cell, originalValue) {
            $cell.html(parseFloat(originalValue).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }));
            editingCell = null;
        }
        
        // NEW FUNCTION: Show error
        function showError($cell, originalValue, errorMessage) {
            $cell.html('<span class="error-indicator text-danger"><i class="fas fa-times"></i> Error!</span>');
            setTimeout(() => {
                cancelEdit($cell, originalValue);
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
        
        // NEW: Prevent accidental navigation while editing
        $(window).on('beforeunload', function(e) {
            if (editingCell) {
                return 'Anda sedang mengedit data. Perubahan akan hilang jika Anda meninggalkan halaman ini.';
            }
        });

        // NEW: Add tooltip to editable cells
        $(document).on('mouseenter', '.editable-cell', function() {
            $(this).attr('title', 'Double-click untuk edit min stock');
        });
    }

    // Export functions (existing)
    function exportExcel(type) {
        let selectedPeriod = "{{ $selectedPeriod }}";
        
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
            toastr.success('Export Excel berhasil!');
        }, 2000);
    }

    function exportPdf(type) {
        let selectedPeriod = "{{ $selectedPeriod }}";
        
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
            toastr.success('Export PDF berhasil!');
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

    // Search functionality for tables (optional enhancement)
    function addTableSearch() {
        // Add search input above each table
        $('.table-sticky-metronic').each(function(index) {
            const tableId = 'searchable-table-' + index;
            $(this).find('table').attr('id', tableId);
            
            const searchHtml = `
                <div class="mb-3">
                    <input type="text" class="form-control form-control-sm" 
                           placeholder="Cari dalam tabel..." 
                           onkeyup="searchTable('${tableId}', this.value)">
                </div>
            `;
            
            $(this).before(searchHtml);
        });
    }

    function searchTable(tableId, searchValue) {
        const table = document.getElementById(tableId);
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            let found = false;
            
            // Skip total rows
            if (row.classList.contains('table-success') || 
                row.classList.contains('table-warning') || 
                row.classList.contains('table-primary') ||
                row.classList.contains('table-info')) { // TAMBAHAN: Skip subtotal rows
                continue;
            }
            
            const cells = row.getElementsByTagName('td');
            for (let j = 0; j < cells.length; j++) {
                if (cells[j].textContent.toLowerCase().includes(searchValue.toLowerCase())) {
                    found = true;
                    break;
                }
            }
            
            row.style.display = found ? '' : 'none';
        }
    }

    // Call search functionality if needed
    // addTableSearch();
</script>
@endpush
