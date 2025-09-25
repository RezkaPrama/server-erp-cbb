@extends('layouts.app')
@section('title')
    Buat Laporan Stock Benang ODB
@endsection
@section('subtitle')
    Report Stock Benang ODB
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Benang ODB
@endsection

@push('styles')
    <style>
        /* CSS untuk menghilangkan arrow pada input number */
        .no-spinner::-webkit-outer-spin-button,
        .no-spinner::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .no-spinner[type=number] {
            -moz-appearance: textfield;
        }

        /* Pastikan sticky header bekerja dengan baik */
        .sticky-top {
            position: sticky !important;
            top: 0 !important;
            z-index: 10 !important;
            background-color: #343a40 !important;
            /* Warna bg-dark */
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

        /* Min stock editing styles */
        .min-stock-input {
            width: 80px;
            text-align: right;
        }

        .min-stock-cell {
            cursor: pointer;
            position: relative;
        }

        .min-stock-cell:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }

        .min-stock-display {
            display: inline-block;
            padding: 2px 4px;
            border-radius: 3px;
        }

        .min-stock-cell[title]:hover::after {
            content: "Klik 2x untuk edit";
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1000;
        }

        /* Print styles */
        @media print {
            .table-danger {
                background-color: #ffebee !important;
                print-color-adjust: exact;
            }

            .fas.fa-exclamation-triangle {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Toolbar-->
                @include('partials.toolbar')
                <!--end::Toolbar-->
                @include('utils.alerts')

                <!-- CSRF Token -->
                <meta name="csrf-token" content="{{ csrf_token() }}">

                <!--begin::Main column-->
                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <!--begin::Template selection-->
                    <div class="card shadow-lg card-flush py-4">

                        <div class="card-header border-0 pt-6">
                            <div class="card-title">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                                rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor">
                                            </rect>
                                            <path
                                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                    <input type="text" data-kt-filter="search"
                                        class="form-control form-control-solid w-250px ps-14" placeholder="Cari" />
                                </div>
                                <div id="kt_datatable_example_1_export" class="d-none"></div>
                            </div>

                            <!--begin::Card toolbar-->
                            <div class="card-toolbar">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h1 class="h3 mb-0 text-gray-800">Buat Laporan Stock Benang ODB</h1>
                                    <a href="{{ route('stock-benang-odb.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                            <!--end::Card toolbar-->
                        </div>

                        <div class="card-body pt-0">
                            <form action="{{ route('stock-benang-odb.store') }}" method="POST" id="stock-form">
                                @csrf

                                <div class="card shadow-sm mb-4">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h2>Informasi Laporan </h2>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Tanggal Laporan</label>
                                                    <input type="date" name="tanggal_laporan" class="form-control"
                                                        value="{{ $suggestedDate }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label>Keterangan</label>
                                                    <input type="text" name="keterangan" class="form-control"
                                                        placeholder="Keterangan laporan (opsional)">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card shadow-sm mb-4">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h2>Detail Stock Benang ODB </h2>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tambahkan wrapper dengan max-height untuk scrollable table -->
                                        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                            <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                                <!-- Ubah thead untuk sticky header -->
                                                <thead class="bg-light sticky-top" style="position: sticky; top: 0; z-index: 10;">
                                                    <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                        <th rowspan="2">Jenis Benang ODB</th>
                                                        <th rowspan="2">Warna</th>
                                                        <th rowspan="2" class="w-40px">Supplier</th>
                                                        <th rowspan="2" title="Double-click to edit min stock">Min Stock</th>
                                                        <th colspan="2" class="text-center">Stok Awal</th>
                                                        <th colspan="2" class="text-center">Masuk Supplier</th>
                                                        <th colspan="2" class="text-center">Pengeluaran</th>
                                                        <th colspan="2" class="text-center">Retur Gudang Induk</th>
                                                        <th colspan="2" class="text-center">Stok Akhir</th>
                                                    </tr>
                                                    <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                        <th class="text-center" style="width: 6px;">Cones</th>
                                                        <th class="text-center" style="width: 6px;">KG</th>
                                                        <th class="text-center">Cones</th>
                                                        <th class="text-center">KG</th>
                                                        <th class="text-center">Cones</th>
                                                        <th class="text-center">KG</th>
                                                        <th class="text-center">Cones</th>
                                                        <th class="text-center">KG</th>
                                                        <th class="text-center">Cones</th>
                                                        <th class="text-center">KG</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($masterBenangOdbs->groupBy('jenis_benang') as $jenisGroup => $benangs)
                                                        @foreach ($benangs as $index => $benang)
                                                            @php
                                                                $needsAlert = $benang->stok_awal_kg <= $benang->min_stock && $benang->min_stock > 0;
                                                                $rowClass = $needsAlert ? 'table-danger' : '';
                                                            @endphp
                                                            <tr data-master-id="{{ $benang->id }}" class="{{ $rowClass }}">
                                                                <td class="text-center">{{ $benang->jenis_benang }}</td>
                                                                <td>{{ $benang->warna }}</td>
                                                                <td>{{ $benang->supplier }}</td>
                                                                
                                                                <!-- Modified Min Stock Cell -->
                                                                <td class="min-stock-cell" 
                                                                    data-master-id="{{ $benang->id }}" 
                                                                    data-original-value="{{ $benang->min_stock }}"
                                                                    title="Double-click to edit">
                                                                    <span class="min-stock-display">{{ number_format($benang->min_stock, 2) }}</span>
                                                                    <input type="number" 
                                                                           class="form-control form-control-sm min-stock-input d-none no-spinner" 
                                                                           value="{{ $benang->min_stock }}" 
                                                                           step="0.01" 
                                                                           min="0">
                                                                    @if ($needsAlert)
                                                                        <i class="fas fa-exclamation-triangle text-warning ms-1"
                                                                            title="Stock gudang kurang dari min stock!"></i>
                                                                    @endif
                                                                </td>

                                                                <!-- Stock Awal (Read Only) -->
                                                                @php
                                                                    $stockData = $initialStocks[$benang->id] ?? ['stok_akhir_cones' => 0, 'stok_akhir_kg' => 0];
                                                                @endphp

                                                                <td class="stok-awal-cones text-end bg-light">{{ $stockData['stok_akhir_cones'] }}</td>
                                                                <td class="stok-awal-kg text-end bg-light">{{ number_format($stockData['stok_akhir_kg'], 2) }}</td>

                                                                <!-- Input Fields untuk Masuk -->
                                                                <td>
                                                                    <input type="hidden"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][master_benang_id]"
                                                                        value="{{ $benang->id }}">
                                                                    <input type="number"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][masuk_supplier_cones]"
                                                                        class="form-control form-control-sm masuk-cones text-end no-spinner"
                                                                        min="0" value="0" placeholder="0">
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][masuk_supplier_kg]"
                                                                        class="form-control form-control-sm masuk-kg text-end no-spinner"
                                                                        min="0" step="0.01" value="0"
                                                                        placeholder="0.00">
                                                                </td>

                                                                <!-- Input Fields untuk Pengeluaran -->
                                                                <td>
                                                                    <input type="number"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][pengeluaran_cones]"
                                                                        class="form-control form-control-sm keluar-cones text-end no-spinner"
                                                                        min="0" value="0" placeholder="0">
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][pengeluaran_kg]"
                                                                        class="form-control form-control-sm keluar-kg text-end no-spinner"
                                                                        min="0" step="0.01" value="0"
                                                                        placeholder="0.00">
                                                                </td>
                                                                <!-- Input Fields untuk Retur Gudang Induk (NEW) -->
                                                                <td>
                                                                    <input type="number"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][retur_gudang_induk_cones]"
                                                                        class="form-control form-control-sm retur-cones text-end no-spinner"
                                                                        min="0" value="0" placeholder="0">
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        name="details[{{ $loop->parent->index * 100 + $loop->index }}][retur_gudang_induk_kg]"
                                                                        class="form-control form-control-sm retur-kg text-end no-spinner"
                                                                        min="0" step="0.01" value="0"
                                                                        placeholder="0.00">
                                                                </td>

                                                                <!-- Stock Akhir (Calculated) -->
                                                                <td class="stok-akhir-cones text-end fw-bold bg-light">0</td>
                                                                <td class="stok-akhir-kg text-end fw-bold bg-light">0.00</td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>

                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mb-4">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save"></i> Simpan Laporan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--end::Template selection-->
                </div>
                <!--end::Main column-->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize form
            initializeForm();

            function initializeForm() {
               // Calculate stock akhir when input changes - UPDATE: tambahkan retur-cones dan retur-kg
                document.querySelectorAll('.masuk-cones, .masuk-kg, .keluar-cones, .keluar-kg, .retur-cones, .retur-kg').forEach(input => {
                    input.addEventListener('input', function() {
                        calculateStockAkhir(this.closest('tr'));
                    });
                });

                // Load stock awal when date changes
                const dateInput = document.querySelector('input[name="tanggal_laporan"]');
                if (dateInput) {
                    dateInput.addEventListener('change', loadStockAwal);
                }

                // Initialize min stock editing
                initializeMinStockEdit();
            }

            // Min Stock Editing Functions
            function initializeMinStockEdit() {
                document.querySelectorAll('.min-stock-cell').forEach(cell => {
                    cell.addEventListener('dblclick', function() {
                        enableMinStockEdit(this);
                    });
                });
            }

            function enableMinStockEdit(cell) {
                const display = cell.querySelector('.min-stock-display');
                const input = cell.querySelector('.min-stock-input');
                
                if (!display || !input) return;
                
                // Hide display, show input
                display.classList.add('d-none');
                input.classList.remove('d-none');
                input.focus();
                input.select();
                
                // Remove existing event listeners to prevent duplicates
                const newInput = input.cloneNode(true);
                input.parentNode.replaceChild(newInput, input);
                
                // Handle blur and enter key
                newInput.addEventListener('blur', () => saveMinStock(cell));
                newInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        saveMinStock(cell);
                    } else if (e.key === 'Escape') {
                        cancelMinStockEdit(cell);
                    }
                });
            }

            function cancelMinStockEdit(cell) {
                const display = cell.querySelector('.min-stock-display');
                const input = cell.querySelector('.min-stock-input');
                
                // Reset input value to original
                input.value = cell.dataset.originalValue;
                
                // Show display, hide input
                input.classList.add('d-none');
                display.classList.remove('d-none');
            }

            async function saveMinStock(cell) {
                const display = cell.querySelector('.min-stock-display');
                const input = cell.querySelector('.min-stock-input');
                const masterId = cell.dataset.masterId;
                const newValue = parseFloat(input.value) || 0;
                const originalValue = parseFloat(cell.dataset.originalValue) || 0;
                
                // If no change, just cancel edit
                if (newValue === originalValue) {
                    cancelMinStockEdit(cell);
                    return;
                }
                
                try {
                    // Show loading state
                    display.textContent = 'Updating...';
                    input.classList.add('d-none');
                    display.classList.remove('d-none');
                    
                    const response = await fetch(`/admin/stock-benang-odb/update-min-stock/${masterId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            min_stock: newValue
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Update display with formatted value
                        display.textContent = data.min_stock;
                        cell.dataset.originalValue = newValue;
                        
                        // Update input value
                        input.value = newValue;
                        
                        // Show success message
                        showNotification('Min stock berhasil diupdate', 'success');
                        
                        // Recalculate alerts for this row
                        updateRowAlert(cell.closest('tr'));
                        
                    } else {
                        throw new Error(data.message || 'Gagal update min stock');
                    }
                    
                } catch (error) {
                    console.error('Error updating min stock:', error);
                    
                    // Reset to original value
                    display.textContent = parseFloat(originalValue).toFixed(2);
                    input.value = originalValue;
                    
                    // Show error message
                    showNotification('Gagal update min stock: ' + error.message, 'error');
                }
            }

            function updateRowAlert(row) {
                const minStockCell = row.querySelector('.min-stock-cell');
                // const stokAkhirKgCell = row.querySelector('.stok-akhir-kg');
                const stokAkhirKgCell = row.querySelector('.stok-awal-kg');
                
                if (!minStockCell || !stokAkhirKgCell) return;
                
                const minStock = parseFloat(minStockCell.dataset.originalValue) || 0;
                const stokAkhirKg = parseFloat(stokAkhirKgCell.textContent) || 0;
                
                const needsAlert = stokAkhirKg <= minStock && minStock > 0;
                
                // Update row class
                if (needsAlert) {
                    row.classList.add('table-danger');
                } else {
                    row.classList.remove('table-danger');
                }
                
                // Update warning icon
                let warningIcon = minStockCell.querySelector('.fa-exclamation-triangle');
                if (needsAlert && !warningIcon) {
                    warningIcon = document.createElement('i');
                    warningIcon.className = 'fas fa-exclamation-triangle text-warning ms-1';
                    warningIcon.title = 'Stock gudang kurang dari min stock!';
                    minStockCell.appendChild(warningIcon);
                } else if (!needsAlert && warningIcon) {
                    warningIcon.remove();
                }
            }

            function showNotification(message, type = 'info') {
                // Simple notification - you can replace with your preferred notification system
                const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                const notification = document.createElement('div');
                notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
                notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                notification.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                document.body.appendChild(notification);
                
                // Auto remove after 3 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 3000);
            }

            // Existing functions continue here...
            function loadStockAwal() {
                const tanggalLaporan = document.querySelector('input[name="tanggal_laporan"]')?.value;
                if (!tanggalLaporan) {
                    console.warn('Tanggal laporan tidak ditemukan');
                    return;
                }

                // Collect all master benang IDs first
                const rows = document.querySelectorAll('tr[data-master-id]');
                const masterBenangIds = [];

                rows.forEach(row => {
                    const masterBenangId = row.dataset.masterId;
                    if (masterBenangId) {
                        masterBenangIds.push(masterBenangId);

                        // Show loading state
                        const stokAwalConesCell = row.querySelector('.stok-awal-cones');
                        const stokAwalKgCell = row.querySelector('.stok-awal-kg');

                        if (stokAwalConesCell) stokAwalConesCell.textContent = 'Loading...';
                        if (stokAwalKgCell) stokAwalKgCell.textContent = 'Loading...';
                    }
                });

                if (masterBenangIds.length === 0) {
                    console.warn('Tidak ada master benang ID yang ditemukan');
                    return;
                }

                // Make single batch request instead of multiple requests
                loadStockBatch(masterBenangIds, tanggalLaporan);
            }

            async function loadStockBatch(masterBenangIds, tanggalLaporan) {
                try {
                    // Process in smaller batches to avoid too many simultaneous requests
                    const batchSize = 5;

                    for (let i = 0; i < masterBenangIds.length; i += batchSize) {
                        const batch = masterBenangIds.slice(i, i + batchSize);

                        // Process batch with delay
                        await Promise.all(batch.map(masterBenangId =>
                            loadSingleStock(masterBenangId, tanggalLaporan)
                        ));

                        // Add delay between batches to avoid rate limiting
                        if (i + batchSize < masterBenangIds.length) {
                            await new Promise(resolve => setTimeout(resolve, 200));
                        }
                    }
                } catch (error) {
                    console.error('Error loading stock batch:', error);
                }
            }

            async function loadSingleStock(masterBenangId, tanggalLaporan) {
                const row = document.querySelector(`tr[data-master-id="${masterBenangId}"]`);
                if (!row) return;

                const stokAwalConesCell = row.querySelector('.stok-awal-cones');
                const stokAwalKgCell = row.querySelector('.stok-awal-kg');

                try {
                    const apiUrl =
                        `/api/stock-benang-odb/latest-stock?master_benang_id=${masterBenangId}&date=${tanggalLaporan}`;

                    const response = await fetch(apiUrl, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (stokAwalConesCell) stokAwalConesCell.textContent = data.stok_akhir_cones || 0;
                    if (stokAwalKgCell) stokAwalKgCell.textContent = parseFloat(data.stok_akhir_kg || 0)
                        .toFixed(2);
                    calculateStockAkhir(row);

                } catch (error) {
                    console.error(`Error loading stock for ID ${masterBenangId}:`, error);
                    // Set default values on error
                    if (stokAwalConesCell) stokAwalConesCell.textContent = '0';
                    if (stokAwalKgCell) stokAwalKgCell.textContent = '0.00';
                    calculateStockAkhir(row);
                }
            }

            function calculateStockAkhir(row) {
                if (!row) return;

                const stokAwalConesText = row.querySelector('.stok-awal-cones')?.textContent || '0';
                const stokAwalKgText = row.querySelector('.stok-awal-kg')?.textContent || '0';

                // Skip calculation if still loading
                if (stokAwalConesText === 'Loading...' || stokAwalKgText === 'Loading...') {
                    return;
                }

                const stokAwalCones = parseInt(stokAwalConesText) || 0;
                const stokAwalKg = parseFloat(stokAwalKgText) || 0;

                const masukCones = parseInt(row.querySelector('.masuk-cones')?.value) || 0;
                const masukKg = parseFloat(row.querySelector('.masuk-kg')?.value) || 0;

                const keluarCones = parseInt(row.querySelector('.keluar-cones')?.value) || 0;
                const keluarKg = parseFloat(row.querySelector('.keluar-kg')?.value) || 0;

                // NEW: tambahkan retur gudang induk
                const returCones = parseInt(row.querySelector('.retur-cones')?.value) || 0;
                const returKg = parseFloat(row.querySelector('.retur-kg')?.value) || 0;

                // UPDATE: kalkulasi dengan retur
                const stokAkhirCones = stokAwalCones + masukCones - keluarCones - returCones;
                const stokAkhirKg = stokAwalKg + masukKg - keluarKg - returKg;

                const stokAkhirConesCell = row.querySelector('.stok-akhir-cones');
                const stokAkhirKgCell = row.querySelector('.stok-akhir-kg');

                if (stokAkhirConesCell) stokAkhirConesCell.textContent = stokAkhirCones;
                if (stokAkhirKgCell) stokAkhirKgCell.textContent = stokAkhirKg.toFixed(2);

                // Color coding for negative stock
                const isNegative = stokAkhirCones < 0 || stokAkhirKg < 0;

                if (stokAkhirConesCell) {
                    stokAkhirConesCell.classList.toggle('text-danger', isNegative);
                }
                if (stokAkhirKgCell) {
                    stokAkhirKgCell.classList.toggle('text-danger', isNegative);
                }

                // Update row alert based on new stock values
                updateRowAlert(row);
            }

            async function processReturToMainWarehouse(returData) {
                try {
                    const response = await fetch('/api/stock-benang/add-from-odb-retur', { 
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(returData)
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    return result;
                    
                } catch (error) {
                    console.error('Error processing retur to main warehouse:', error);
                    throw error;
                }
            }

            // Form validation before submit
            document.getElementById('stock-form')?.addEventListener('submit', function(e) {
                const tanggalLaporan = document.querySelector('input[name="tanggal_laporan"]')?.value;

                if (!tanggalLaporan) {
                    e.preventDefault();
                    alert('Tanggal laporan harus diisi!');
                    return false;
                }

                // Check if any min stock updates are still in progress
                const updatingCells = document.querySelectorAll('.min-stock-display');
                const hasUpdating = Array.from(updatingCells).some(cell => cell.textContent === 'Updating...');
                
                if (hasUpdating) {
                    e.preventDefault();
                    alert('Masih ada proses update min stock yang berlangsung. Silakan tunggu sebentar.');
                    return false;
                }
            });
        });
    </script>
@endpush