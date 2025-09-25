@extends('layouts.app')
@section('title')
    Buat Laporan Stock Karung
@endsection
@section('subtitle')
    Report Stock Karung
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Karung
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

        .table-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
            border-left: 4px solid #ffc107;
        }

        .table-warning td {
            border-color: rgba(255, 193, 7, 0.2) !important;
            background-color: rgba(255, 193, 7, 0.05) !important;
        }

        /* Brand group header styling */
        .brand-header {
            background-color: #6c757d !important;
            color: white !important;
            font-weight: bold;
        }

        .brand-header td {
            background-color: #6c757d !important;
            color: white !important;
        }

        /* Compact table styling */
        .table-compact td {
            padding: 0.3rem !important;
            font-size: 0.85rem;
        }

        .table-compact th {
            padding: 0.4rem !important;
            font-size: 0.85rem;
        }

        /* Input styling */
        .form-control-sm {
            font-size: 0.8rem;
            padding: 0.25rem 0.4rem;
        }

        /* Print styles */
        @media print {
            .table-danger {
                background-color: #ffebee !important;
                print-color-adjust: exact;
            }
            
            .table-warning {
                background-color: #fff8e1 !important;
                print-color-adjust: exact;
            }

            .fas.fa-exclamation-triangle {
                display: none;
            }
        }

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

        .min-stock-input {
            width: 100px !important; /* Perbesar dari 80px menjadi 100px */
            text-align: right;
            font-size: 0.8rem;
            padding: 2px 4px;
        }

        .min-stock-cell {
            cursor: pointer;
            position: relative;
            min-width: 100px; /* Pastikan cell cukup lebar */
        }

        .min-stock-display {
            display: inline-block;
            padding: 2px 4px;
            border-radius: 3px;
            min-width: 60px;
            text-align: right;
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
                                        class="form-control form-control-solid w-250px ps-14" placeholder="Cari Brand/Jenis" />
                                </div>
                                <div id="kt_datatable_example_1_export" class="d-none"></div>
                            </div>

                            <!--begin::Card toolbar-->
                            <div class="card-toolbar">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h1 class="h3 mb-0 text-gray-800">Buat Laporan Stock Karung</h1>
                                    <a href="{{ route('stock-karung.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                            <!--end::Card toolbar-->
                        </div>

                        <div class="card-body pt-0">
                            <form action="{{ route('stock-karung.store') }}" method="POST" id="karung-stock-form">
                                @csrf

                                <div class="card shadow mb-4">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h2>Informasi Laporan</h2>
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

                                <div class="card shadow mb-4">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h2>Detail Stock Karung</h2>
                                        </div>
                                        <div class="card-toolbar">
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-light-primary" onclick="toggleAllBrands()">
                                                    <i class="fas fa-expand-alt"></i> Expand/Collapse All
                                                </button>
                                                {{-- <button type="button" class="btn btn-sm btn-light-info" onclick="calculateTotals()">
                                                    <i class="fas fa-calculator"></i> Hitung Total
                                                </button> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Summary totals -->
                                        <div class="row mb-4" id="totals-summary" style="display: none;">
                                            <div class="col-md-3">
                                                <div class="bg-light p-3 rounded">
                                                    <h6 class="mb-1">Total Item</h6>
                                                    <h4 class="text-primary mb-0" id="total-items">0</h4>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="bg-light p-3 rounded">
                                                    <h6 class="mb-1">Total Stock Gepok</h6>
                                                    <h4 class="text-success mb-0" id="total-gepok">0</h4>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="bg-light p-3 rounded">
                                                    <h6 class="mb-1">Total Stock Pcs</h6>
                                                    <h4 class="text-info mb-0" id="total-pcs">0</h4>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="bg-light p-3 rounded">
                                                    <h6 class="mb-1">Item Alert</h6>
                                                    <h4 class="text-warning mb-0" id="total-alerts">0</h4>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tambahkan wrapper dengan max-height untuk scrollable table -->
                                        <div class="table-responsive" style="max-height: 800px; overflow-y: auto;">
                                            <table class="table table-striped table-row-dashed table-row-gray-600 table-compact">
                                                <!-- Ubah thead untuk sticky header -->
                                                <thead class="bg-light sticky-top" style="position: sticky; top: 0; z-index: 10;">
                                                    <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                        <th style="width: 30px; display:none;">#</th>
                                                        <th style="width: 120px;">Brand</th>
                                                        <th style="width: 200px;">Jenis Karung</th>
                                                        <th style="width: 80px;">Kode</th>
                                                        {{-- <th style="width: 60px;">Isi/Gepok</th> --}}
                                                        <th style="width: 60px;">Min Stock (Pcs)</th>
                                                        <th style="width: 60px;" class="text-center">Stock Awal</th>
                                                        <th style="width: 70px;">Masuk</th>
                                                        <th style="width: 70px;">Kumulatif Masuk</th> <!-- TAMBAH -->
                                                        <th style="width: 70px;">Keluar</th>
                                                        <th style="width: 70px;">Kumulatif Keluar</th> <!-- TAMBAH -->
                                                        <th style="width: 60px;" class="text-center">Stock Akhir</th>
                                                        <th style="width: 80px;" class="text-center">Jumlah</th>
                                                        <th style="width: 150px;">Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $rowNumber = 1; @endphp
                                                    @foreach ($masterKarungs->groupBy('brand') as $brandGroup => $karungs)
                                                        <!-- Brand Group Header -->
                                                        <tr class="brand-header" onclick="toggleBrandGroup('{{ $brandGroup }}')">
                                                            <td colspan="14" class="cursor-pointer">
                                                                <i class="fas fa-chevron-down brand-toggle" id="toggle-{{ Str::slug($brandGroup) }}"></i>
                                                                <strong>{{ $brandGroup ?: 'TANPA BRAND' }} ({{ $karungs->count() }} items)</strong>
                                                            </td>
                                                        </tr>
                                                        
                                                        @foreach ($karungs as $index => $karung)
                                                            @php
                                                                $stockData = $initialStocks[$karung->id] ?? ['stok_akhir_gepok' => 0];
                                                                $needsAlert = $stockData['stok_akhir_gepok'] <= $karung->min_stock && $karung->min_stock > 0;
                                                                $isNegative = $stockData['stok_akhir_gepok'] < 0;
                                                                $rowClass = $isNegative ? 'table-danger' : ($needsAlert ? 'table-warning' : '');
                                                            @endphp
                                                            {{-- <tr data-master-id="{{ $karung->id }}" 
                                                                data-brand="{{ Str::slug($brandGroup) }}"
                                                                class="brand-item-{{ Str::slug($brandGroup) }} {{ $rowClass }}"> --}}
                                                            <tr data-master-id="{{ $karung->id }}" 
                                                                data-brand="{{ Str::slug($brandGroup) }}"
                                                                data-kumulatif-masuk-awal="{{ $kumulatifData[$karung->id]['kumulatif_masuk'] ?? 0 }}"
                                                                data-kumulatif-keluar-awal="{{ $kumulatifData[$karung->id]['kumulatif_keluar'] ?? 0 }}"
                                                                class="brand-item-{{ Str::slug($brandGroup) }} {{ $rowClass }}">
                                                                <td class="text-center">{{ $rowNumber++ }}</td>
                                                                <td style="display: none;">{{ $karung->brand ?: '-' }}</td>
                                                                <td>{{ $karung->jenis }}</td>
                                                                <td class="text-center">{{ $karung->kode ?: '-' }}</td>
                                                                {{-- <td class="text-center">{{ number_format($karung->isi_per_gepok) }}</td> --}}
                                                                <td class="min-stock-cell" data-master-id="{{ $karung->id }}" data-original-value="{{ $karung->min_stock }}">
                                                                    {{-- <span class="min-stock-display">{{ number_format($karung->min_stock, 2) }}</span> --}}
                                                                    <span class="min-stock-display">{{ $karung->min_stock }}</span>
                                                                    <input type="number" 
                                                                        class="form-control form-control-sm min-stock-input d-none" 
                                                                        value="{{ $karung->min_stock }}" 
                                                                        step="0.01" 
                                                                        min="0">
                                                                    @if ($needsAlert)
                                                                        <i class="fas fa-exclamation-triangle text-warning ms-1" 
                                                                        title="Stock gudang kurang dari min stock!"></i>
                                                                    @endif
                                                                </td>

                                                                <!-- Stock Awal (Read Only) -->
                                                                <td class="stok-awal-gepok text-end bg-light">
                                                                    {{ $stockData['stok_akhir_gepok'] }}
                                                                    {{-- {{ number_format($stockData['stok_akhir_gepok']) }} --}}
                                                                </td>
                                                                {{-- <td class="stok-awal-jumlah text-end bg-light">
                                                                    {{ number_format($stockData['stok_akhir_gepok'] * $karung->isi_per_gepok) }}
                                                                </td> --}}

                                                                <!-- Input Fields untuk Masuk -->
                                                                <td>
                                                                    <input type="hidden"
                                                                        name="details[{{ $rowNumber - 2 }}][master_karung_id]"
                                                                        value="{{ $karung->id }}">
                                                                    <input type="number"
                                                                        name="details[{{ $rowNumber - 2 }}][masuk_gepok]"
                                                                        class="form-control form-control-sm masuk-gepok text-end no-spinner"
                                                                        min="0" value="0" placeholder="0"
                                                                        data-isi-per-gepok="{{ $karung->isi_per_gepok }}">
                                                                </td>

                                                                <!-- Kumulatif Masuk (Calculated) -->
                                                                <td class="kumulatif-masuk text-end fw-bold bg-light text-center">
                                                                    {{ number_format(($kumulatifData[$karung->id]['kumulatif_masuk'] ?? 0)) }}
                                                                </td>

                                                                <!-- Input Fields untuk Keluar -->
                                                                <td>
                                                                    <input type="number"
                                                                        name="details[{{ $rowNumber - 2 }}][keluar_gepok]"
                                                                        class="form-control form-control-sm keluar-gepok text-end no-spinner"
                                                                        min="0" value="0" placeholder="0"
                                                                        data-isi-per-gepok="{{ $karung->isi_per_gepok }}">
                                                                </td>

                                                                <!-- Kumulatif Keluar (Calculated) -->  
                                                                <td class="kumulatif-keluar text-end fw-bold bg-light text-center">
                                                                    {{ number_format(($kumulatifData[$karung->id]['kumulatif_keluar'] ?? 0)) }}
                                                                </td>

                                                                <!-- Stock Akhir (Calculated) -->
                                                                <td class="stok-akhir-gepok text-end fw-bold bg-light">
                                                                    {{-- {{ number_format($stockData['stok_akhir_gepok']) }} --}}
                                                                    {{ $stockData['stok_akhir_gepok'] }}
                                                                </td>
                                                                {{-- <td class="stok-akhir-jumlah text-end fw-bold bg-light">
                                                                    {{ number_format($stockData['stok_akhir_gepok'] * $karung->isi_per_gepok) }}
                                                                </td> --}}

                                                                <td class="jumlah-total text-end fw-bold bg-light">
                                                                    {{ $stockData['stok_akhir_gepok'] * $karung->isi_per_gepok }}
                                                                    {{-- {{ number_format($stockData['stok_akhir_gepok'] * $karung->isi_per_gepok) }} --}}
                                                                </td>

                                                                <td class="text-center text-muted small">
                                                                    {{ $karung->keterangan }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mb-4">
                                    <button type="submit" class="btn btn-primary btn-lg me-3">
                                        <i class="fas fa-save"></i> Simpan Laporan
                                    </button>
                                    {{-- <button type="button" class="btn btn-info btn-lg" onclick="previewReport()">
                                        <i class="fas fa-eye"></i> Preview
                                    </button> --}}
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
            setupSearch();

            function initializeForm() {
                // Calculate stock akhir when input changes
                document.querySelectorAll('.masuk-gepok, .keluar-gepok').forEach(input => {
                    input.addEventListener('input', function() {
                        calculateStockAkhir(this.closest('tr'));
                        updateTotals();
                    });
                });

                // Load stock awal when date changes
                const dateInput = document.querySelector('input[name="tanggal_laporan"]');
                if (dateInput) {
                    dateInput.addEventListener('change', loadStockAwal);
                }

                // Initial calculation
                calculateAllStockAkhir();
                updateTotals();
                initializeMinStockEdit();
            }

            // Tambahkan setelah function initializeForm()
            function initializeMinStockEdit() {
                // Handle double click on min stock cells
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
                
                // PERBAIKAN: Set value dari data attribute, bukan dari display text
                const currentValue = cell.dataset.originalValue;
                input.value = currentValue;
                
                // Hide display, show input
                display.classList.add('d-none');
                input.classList.remove('d-none');
                input.focus();
                input.select();
                
                // PERBAIKAN: Remove previous event listeners to avoid duplicates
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

            // 5. UPDATE function cancelMinStockEdit
            function cancelMinStockEdit(cell) {
                const display = cell.querySelector('.min-stock-display');
                const input = cell.querySelector('.min-stock-input');
                
                // Reset input value to original
                input.value = cell.dataset.originalValue;
                
                // Reset display value
                display.textContent = cell.dataset.originalValue;
                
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
                    
                    const response = await fetch(`/admin/stock-karung/update-min-stock/${masterId}`, {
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
                        // PERBAIKAN: Simpan nilai tanpa format untuk display consistency
                        display.textContent = data.min_stock;
                        
                        // PENTING: Update data attribute dengan nilai baru (sebagai string untuk konsistensi)
                        cell.dataset.originalValue = data.min_stock;
                        
                        // Update input value
                        input.value = data.min_stock;
                        
                        // Show success message (optional)
                        showNotification('Min stock berhasil diupdate', 'success');
                        
                        // PENTING: Recalculate alerts untuk row ini
                        updateRowAlert(cell.closest('tr'));
                        
                    } else {
                        throw new Error(data.message || 'Gagal update min stock');
                    }
                    
                } catch (error) {
                    console.error('Error updating min stock:', error);
                    
                    // Reset to original value
                    display.textContent = cell.dataset.originalValue;
                    input.value = cell.dataset.originalValue;
                    
                    // Show error message
                    showNotification('Gagal update min stock: ' + error.message, 'error');
                }
            }

            function updateRowAlert(row) {
                const minStockCell = row.querySelector('.min-stock-cell');
                const stokAkhirGepokCell = row.querySelector('.stok-akhir-gepok');
                
                if (!minStockCell || !stokAkhirGepokCell) return;
                
                // PERBAIKAN: Parse min stock dengan benar, hapus koma jika ada
                const minStockValue = minStockCell.dataset.originalValue;
                const minStock = parseFloat(String(minStockValue).replace(/,/g, '')) || 0;
                
                // Parse stock akhir dengan benar
                const stokAkhirGepokText = stokAkhirGepokCell.textContent.replace(/,/g, '') || '0';
                const stokAkhirGepok = parseFloat(stokAkhirGepokText) || 0;
                
                console.log(`Min Stock: ${minStock}, Stock Akhir: ${stokAkhirGepok}`); // Debug log
                
                // Logika alert: stock akhir <= min stock DAN min stock > 0
                const needsAlert = stokAkhirGepok <= minStock && minStock > 0;
                const isNegative = stokAkhirGepok < 0;
                
                // Update row class
                row.classList.remove('table-danger', 'table-warning');
                if (isNegative) {
                    row.classList.add('table-danger');
                } else if (needsAlert) {
                    row.classList.add('table-warning');
                }
                
                // Update warning icon
                let warningIcon = minStockCell.querySelector('.fa-exclamation-triangle');
                if (needsAlert && !warningIcon) {
                    warningIcon = document.createElement('i');
                    warningIcon.className = 'fas fa-exclamation-triangle text-warning ms-1';
                    warningIcon.title = 'Stock akhir sama/kurang dari min stock!';
                    minStockCell.appendChild(warningIcon);
                } else if (!needsAlert && warningIcon) {
                    warningIcon.remove();
                }
                
                // Update totals setelah mengubah alert status
                updateTotals();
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

            function setupSearch() {
                const searchInput = document.querySelector('input[data-kt-filter="search"]');
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase();
                        filterTable(searchTerm);
                    });
                }
            }

            function filterTable(searchTerm) {
                const rows = document.querySelectorAll('tbody tr[data-master-id]');
                const brandHeaders = document.querySelectorAll('.brand-header');

                rows.forEach(row => {
                    const brandText = row.cells[1].textContent.toLowerCase();
                    const jenisText = row.cells[2].textContent.toLowerCase();
                    const kodeText = row.cells[3].textContent.toLowerCase();
                    
                    const matches = brandText.includes(searchTerm) || 
                                   jenisText.includes(searchTerm) || 
                                   kodeText.includes(searchTerm);
                    
                    row.style.display = matches ? '' : 'none';
                });

                // Show/hide brand headers based on visible items
                brandHeaders.forEach(header => {
                    const brandSlug = header.querySelector('.brand-toggle').id.replace('toggle-', '');
                    const brandItems = document.querySelectorAll(`.brand-item-${brandSlug}`);
                    const visibleItems = Array.from(brandItems).filter(item => item.style.display !== 'none');
                    
                    header.style.display = visibleItems.length > 0 ? '' : 'none';
                });
            }

            function loadStockAwal() {
                const tanggalLaporan = document.querySelector('input[name="tanggal_laporan"]')?.value;
                if (!tanggalLaporan) return;

                const rows = document.querySelectorAll('tr[data-master-id]');
                
                rows.forEach(row => {
                    const masterKarungId = row.dataset.masterId;
                    if (masterKarungId) {
                        loadSingleStock(masterKarungId, tanggalLaporan, row);
                    }
                });
            }

            async function loadSingleStock(masterKarungId, tanggalLaporan, row) {
                const stokAwalGepokCell = row.querySelector('.stok-awal-gepok');

                try {
                    stokAwalGepokCell.textContent = 'Loading...';

                    const response = await fetch(`/api/stock-karung/latest-stock?master_karung_id=${masterKarungId}&date=${tanggalLaporan}`);
                    const data = await response.json();

                    const stockGepok = data.stok_akhir_gepok || 0;
                    
                    // PERBAIKAN: Simpan tanpa format koma
                    stokAwalGepokCell.textContent = stockGepok;
                    
                    // Update kumulatif awal juga ketika tanggal berubah
                    const kumulatifMasukAwal = data.kumulatif_masuk || 0;
                    const kumulatifKeluarAwal = data.kumulatif_keluar || 0;
                    
                    // Update data attributes atau hidden fields
                    row.dataset.kumulatifMasukAwal = kumulatifMasukAwal;
                    row.dataset.kumulatifKeluarAwal = kumulatifKeluarAwal;
                    
                    // Reset input values
                    row.querySelector('.masuk-gepok').value = 0;
                    row.querySelector('.keluar-gepok').value = 0;
                    
                    calculateStockAkhir(row);
                } catch (error) {
                    console.error('Error loading stock:', error);
                    stokAwalGepokCell.textContent = '0';
                    row.dataset.kumulatifMasukAwal = 0;
                    row.dataset.kumulatifKeluarAwal = 0;
                    calculateStockAkhir(row);
                }
            }

            function calculateStockAkhir(row) {
                if (!row) return;

                const stokAwalGepokText = row.querySelector('.stok-awal-gepok')?.textContent?.replace(/,/g, '') || '0';
                if (stokAwalGepokText === 'Loading...') return;

                const stokAwalGepok = parseInt(stokAwalGepokText) || 0;
                const masukGepok = parseInt(row.querySelector('.masuk-gepok')?.value) || 0;
                const keluarGepok = parseInt(row.querySelector('.keluar-gepok')?.value) || 0;
                const isiPerGepok = parseInt(row.querySelector('.masuk-gepok')?.dataset.isiPerGepok) || 1;

                // Ambil nilai kumulatif awal (dari database/server)
                const kumulatifMasukAwal = parseInt(row.dataset.kumulatifMasukAwal) || 0;
                const kumulatifKeluarAwal = parseInt(row.dataset.kumulatifKeluarAwal) || 0;
                
                // Hitung kumulatif baru = kumulatif awal + input saat ini
                const kumulatifMasukBaru = kumulatifMasukAwal + masukGepok;
                const kumulatifKeluarBaru = kumulatifKeluarAwal + keluarGepok;

                const stokAkhirGepok = stokAwalGepok + masukGepok - keluarGepok;
                const stokAkhirJumlah = stokAkhirGepok * isiPerGepok;

                // Update display
                const stokAkhirGepokCell = row.querySelector('.stok-akhir-gepok');
                const jumlahTotalCell = row.querySelector('.jumlah-total'); // PERBAIKAN: Ganti dari stok-akhir-jumlah
                const kumulatifMasukCell = row.querySelector('.kumulatif-masuk');
                const kumulatifKeluarCell = row.querySelector('.kumulatif-keluar');

                // PERBAIKAN: Tampilkan angka tanpa format koma untuk perhitungan yang akurat
                if (stokAkhirGepokCell) stokAkhirGepokCell.textContent = stokAkhirGepok;
                if (jumlahTotalCell) jumlahTotalCell.textContent = stokAkhirJumlah;
                if (kumulatifMasukCell) kumulatifMasukCell.textContent = kumulatifMasukBaru.toLocaleString();
                if (kumulatifKeluarCell) kumulatifKeluarCell.textContent = kumulatifKeluarBaru.toLocaleString();

                // PENTING: Panggil updateRowAlert untuk memperbarui status alert
                updateRowAlert(row);
            }

            function getMinStockValue(row) {
                const minStockCell = row.querySelector('.min-stock-cell');
                if (!minStockCell) return 0;
                
                // Ambil dari data attribute yang lebih reliable
                const minStockValue = parseFloat(minStockCell.dataset.originalValue) || 0;
                return minStockValue;
            }

            function calculateAllStockAkhir() {
                document.querySelectorAll('tr[data-master-id]').forEach(calculateStockAkhir);
            }

            function updateTotals() {
                const rows = document.querySelectorAll('tr[data-master-id]');
                let totalItems = 0;
                let totalGepok = 0;
                let totalPcs = 0;
                let totalAlerts = 0;

                rows.forEach(row => {
                    if (row.style.display === 'none') return;
                    
                    totalItems++;
                    
                    // PERBAIKAN: Hapus koma sebelum parsing
                    const stockGepokText = row.querySelector('.stok-akhir-gepok')?.textContent?.replace(/,/g, '') || '0';
                    const jumlahTotalText = row.querySelector('.jumlah-total')?.textContent?.replace(/,/g, '') || '0';
                    
                    totalGepok += parseInt(stockGepokText) || 0;
                    totalPcs += parseInt(jumlahTotalText) || 0;
                    
                    if (row.classList.contains('table-danger') || row.classList.contains('table-warning')) {
                        totalAlerts++;
                    }
                });

                document.getElementById('total-items').textContent = totalItems.toLocaleString();
                document.getElementById('total-gepok').textContent = totalGepok.toLocaleString();
                document.getElementById('total-pcs').textContent = totalPcs.toLocaleString();
                document.getElementById('total-alerts').textContent = totalAlerts.toLocaleString();
            }

            // Form validation
            document.getElementById('karung-stock-form')?.addEventListener('submit', function(e) {
                const tanggalLaporan = document.querySelector('input[name="tanggal_laporan"]')?.value;
                if (!tanggalLaporan) {
                    e.preventDefault();
                    alert('Tanggal laporan harus diisi!');
                    return false;
                }
            });
        });

        // Brand grouping functions
        function toggleBrandGroup(brandName) {
            const brandSlug = brandName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
            const items = document.querySelectorAll(`.brand-item-${brandSlug}`);
            const toggle = document.getElementById(`toggle-${brandSlug}`);
            
            const isCollapsed = items[0]?.style.display === 'none';
            
            items.forEach(item => {
                item.style.display = isCollapsed ? '' : 'none';
            });
            
            if (toggle) {
                toggle.className = isCollapsed ? 'fas fa-chevron-down brand-toggle' : 'fas fa-chevron-right brand-toggle';
            }
        }

        function toggleAllBrands() {
            const brandHeaders = document.querySelectorAll('.brand-header');
            const firstBrandItems = document.querySelector('[class*="brand-item-"]');
            const shouldExpand = firstBrandItems?.style.display === 'none';

            brandHeaders.forEach(header => {
                const toggleIcon = header.querySelector('.brand-toggle');
                const brandName = toggleIcon.id.replace('toggle-', '');
                const items = document.querySelectorAll(`.brand-item-${brandName}`);
                
                items.forEach(item => {
                    item.style.display = shouldExpand ? '' : 'none';
                });
                
                toggleIcon.className = shouldExpand ? 'fas fa-chevron-down brand-toggle' : 'fas fa-chevron-right brand-toggle';
            });
        }

        function calculateTotals() {
            updateTotals();
            document.getElementById('totals-summary').style.display = 'block';
            
            // Scroll to totals
            document.getElementById('totals-summary').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }

        function previewReport() {
            // Show preview modal or redirect to preview page
            const form = document.getElementById('karung-stock-form');
            const formData = new FormData(form);
            
            // You can implement preview functionality here
            alert('Preview functionality will be implemented based on your requirements');
        }
    </script>
@endpush