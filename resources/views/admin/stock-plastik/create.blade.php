@extends('layouts.app')
@section('title')
    Buat Laporan Stock Plastik
@endsection
@section('subtitle')
    Report Stock Plastik
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Plastik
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
                                    <h1 class="h3 mb-0 text-gray-800">Buat Laporan Stock Plastik</h1>
                                    <a href="{{ route('stock-plastik.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                            <!--end::Card toolbar-->
                        </div>

                        <div class="card-body pt-0">
                            <form action="{{ route('stock-plastik.store') }}" method="POST" id="stock-form">
                                @csrf

                                <div class="card shadow-sm mb-4">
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

                                <div class="card shadow-sm mb-4">
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h2>Detail Stock Plastik</h2>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                            <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                                <thead class="bg-light sticky-top">
                                                    <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                        <th class="text-center" style="width: 200px;">Jenis Plastik</th>
                                                        <th class="text-center" style="width: 200px;">Ukuran</th>
                                                        {{-- <th style="width: 100px;">Warna</th> --}}
                                                        {{-- <th style="width: 100px;">Supplier</th> --}}
                                                        <th style="width: 80px;" title="Double-click to edit min stock">Min Stock (Kg)</th>
                                                        <th style="width: 80px;" class="text-center">Stock Awal (Kg)</th>
                                                        <th style="width: 80px;">Masuk (Kg)</th>
                                                        <th style="width: 80px;">Keluar (Kg)</th>
                                                        <th style="width: 80px;" class="text-center">Stock Akhir (Kg)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($masterPlastiks as $index => $plastik)
                                                        @php
                                                            $stockData = $initialStocks[$plastik->id] ?? ['stok_akhir_cones' => 0, 'stok_akhir_kg' => 0];
                                                            $needsAlert = $stockData['stok_akhir_kg'] <= $plastik->min_stock && $plastik->min_stock > 0;
                                                            $rowClass = $needsAlert ? 'table-danger' : '';
                                                        @endphp
                                                        <tr data-master-id="{{ $plastik->id }}" class="{{ $rowClass }}">
                                                            <!-- Hidden field untuk master_plastik_id -->
                                                            <input type="hidden" name="details[{{ $index }}][master_plastik_id]" value="{{ $plastik->id }}">
                                                            
                                                            <td class="text-center">{{ $plastik->jenis_plastik }}</td>
                                                            <td class="text-center">{{ $plastik->ukuran }}</td>
                                                            {{-- <td>{{ $plastik->warna }}</td> --}}
                                                            {{-- <td>{{ $plastik->supplier }}</td> --}}
                                                            
                                                            <!-- Min Stock Cell -->
                                                            <td class="min-stock-cell" 
                                                                data-master-id="{{ $plastik->id }}" 
                                                                data-original-value="{{ $plastik->min_stock }}"
                                                                title="Double-click to edit">
                                                                <span class="min-stock-display">{{ number_format($plastik->min_stock, 2) }}</span>
                                                                <input type="number" 
                                                                       class="form-control form-control-sm min-stock-input d-none no-spinner" 
                                                                       value="{{ $plastik->min_stock }}" 
                                                                       step="0.01" 
                                                                       min="0">
                                                                @if ($needsAlert)
                                                                    <i class="fas fa-exclamation-triangle text-warning ms-1"
                                                                        title="Stock gudang kurang dari min stock!"></i>
                                                                @endif
                                                            </td>

                                                            <!-- Stock Awal (Read Only) -->
                                                            <td class="stok-awal-kg text-end bg-light">{{ number_format($stockData['stok_akhir_kg'], 2) }}</td>

                                                            <!-- Input Masuk -->
                                                            <td>
                                                                <input type="number"
                                                                    name="details[{{ $index }}][masuk_supplier_kg]"
                                                                    class="form-control form-control-sm masuk-kg text-end no-spinner"
                                                                    min="0" step="0.01" value="0"
                                                                    placeholder="0.00">
                                                            </td>

                                                            <!-- Input Keluar -->
                                                            <td>
                                                                <input type="number"
                                                                    name="details[{{ $index }}][pengeluaran_kg]"
                                                                    class="form-control form-control-sm keluar-kg text-end no-spinner"
                                                                    min="0" step="0.01" value="0"
                                                                    placeholder="0.00">
                                                            </td>

                                                            <!-- Stock Akhir (Calculated) -->
                                                            <td class="stok-akhir-kg fw-bold bg-light text-center">{{ number_format($stockData['stok_akhir_kg'], 2) }}</td>
                                                        </tr>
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
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initializeForm();

            function initializeForm() {
                // Calculate stock akhir when input changes
                document.querySelectorAll('.masuk-kg, .keluar-kg').forEach(input => {
                    input.addEventListener('input', function() {
                        calculateStockAkhir(this.closest('tr'));
                    });
                });

                // Load stock awal when date changes
                const dateInput = document.querySelector('input[name="tanggal_laporan"]');
                if (dateInput) {
                    dateInput.addEventListener('change', loadStockAwal);
                }

                // Initialize calculations
                document.querySelectorAll('tr[data-master-id]').forEach(row => {
                    calculateStockAkhir(row);
                });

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
                
                display.classList.add('d-none');
                input.classList.remove('d-none');
                input.focus();
                input.select();
                
                const newInput = input.cloneNode(true);
                input.parentNode.replaceChild(newInput, input);
                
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
                
                input.value = cell.dataset.originalValue;
                input.classList.add('d-none');
                display.classList.remove('d-none');
            }

            async function saveMinStock(cell) {
                const display = cell.querySelector('.min-stock-display');
                const input = cell.querySelector('.min-stock-input');
                const masterId = cell.dataset.masterId;
                const newValue = parseFloat(input.value) || 0;
                const originalValue = parseFloat(cell.dataset.originalValue) || 0;
                
                if (newValue === originalValue) {
                    cancelMinStockEdit(cell);
                    return;
                }
                
                try {
                    display.textContent = 'Updating...';
                    input.classList.add('d-none');
                    display.classList.remove('d-none');
                    
                    const response = await fetch(`/admin/stock-plastik/update-min-stock/${masterId}`, {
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
                        display.textContent = data.min_stock;
                        cell.dataset.originalValue = newValue;
                        input.value = newValue;
                        
                        showNotification('Min stock berhasil diupdate', 'success');
                        updateRowAlert(cell.closest('tr'));
                        
                    } else {
                        throw new Error(data.message || 'Gagal update min stock');
                    }
                    
                } catch (error) {
                    console.error('Error updating min stock:', error);
                    
                    display.textContent = parseFloat(originalValue).toFixed(2);
                    input.value = originalValue;
                    
                    showNotification('Gagal update min stock: ' + error.message, 'error');
                }
            }

            function updateRowAlert(row) {
                const minStockCell = row.querySelector('.min-stock-cell');
                const stokAkhirKgCell = row.querySelector('.stok-akhir-kg');
                
                if (!minStockCell || !stokAkhirKgCell) return;
                
                const minStock = parseFloat(minStockCell.dataset.originalValue) || 0;
                const stokAkhirKg = parseFloat(stokAkhirKgCell.textContent.replace(/,/g, '')) || 0;
                
                const needsAlert = stokAkhirKg <= minStock && minStock > 0;
                
                if (needsAlert) {
                    row.classList.add('table-danger');
                } else {
                    row.classList.remove('table-danger');
                }
                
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
                const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                const notification = document.createElement('div');
                notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
                notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                notification.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 3000);
            }

            function loadStockAwal() {
                const tanggalLaporan = document.querySelector('input[name="tanggal_laporan"]')?.value;
                if (!tanggalLaporan) return;

                const rows = document.querySelectorAll('tr[data-master-id]');
                const masterPlastikIds = Array.from(rows).map(row => row.dataset.masterId);

                if (masterPlastikIds.length === 0) return;

                // Show loading state
                rows.forEach(row => {
                    const stokAwalKgCell = row.querySelector('.stok-awal-kg');
                    if (stokAwalKgCell) stokAwalKgCell.textContent = 'Loading...';
                });

                loadStockBatch(masterPlastikIds, tanggalLaporan);
            }

            async function loadStockBatch(masterPlastikIds, tanggalLaporan) {
                try {
                    const batchSize = 5;

                    for (let i = 0; i < masterPlastikIds.length; i += batchSize) {
                        const batch = masterPlastikIds.slice(i, i + batchSize);

                        await Promise.all(batch.map(masterPlastikId =>
                            loadSingleStock(masterPlastikId, tanggalLaporan)
                        ));

                        if (i + batchSize < masterPlastikIds.length) {
                            await new Promise(resolve => setTimeout(resolve, 200));
                        }
                    }
                } catch (error) {
                    console.error('Error loading stock batch:', error);
                }
            }

            async function loadSingleStock(masterPlastikId, tanggalLaporan) {
                const row = document.querySelector(`tr[data-master-id="${masterPlastikId}"]`);
                if (!row) return;

                const stokAwalKgCell = row.querySelector('.stok-awal-kg');

                try {
                    const apiUrl = `/api/stock-plastik/latest-stock?master_plastik_id=${masterPlastikId}&date=${tanggalLaporan}`;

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

                    if (stokAwalKgCell) {
                        stokAwalKgCell.textContent = parseFloat(data.stok_akhir_kg || 0).toFixed(2);
                    }
                    calculateStockAkhir(row);

                } catch (error) {
                    console.error(`Error loading stock for ID ${masterPlastikId}:`, error);
                    if (stokAwalKgCell) stokAwalKgCell.textContent = '0.00';
                    calculateStockAkhir(row);
                }
            }

            function calculateStockAkhir(row) {
                if (!row) return;

                const stokAwalKgText = row.querySelector('.stok-awal-kg')?.textContent || '0';

                if (stokAwalKgText === 'Loading...') return;

                const stokAwalKg = parseFloat(stokAwalKgText.replace(/,/g, '')) || 0;
                const masukKg = parseFloat(row.querySelector('.masuk-kg')?.value) || 0;
                const keluarKg = parseFloat(row.querySelector('.keluar-kg')?.value) || 0;

                const stokAkhirKg = stokAwalKg + masukKg - keluarKg;

                const stokAkhirKgCell = row.querySelector('.stok-akhir-kg');
                if (stokAkhirKgCell) {
                    stokAkhirKgCell.textContent = stokAkhirKg.toFixed(2);
                    stokAkhirKgCell.classList.toggle('text-danger', stokAkhirKg < 0);
                }

                updateRowAlert(row);
            }

            // Form validation
            document.getElementById('stock-form')?.addEventListener('submit', function(e) {
                const tanggalLaporan = document.querySelector('input[name="tanggal_laporan"]')?.value;

                if (!tanggalLaporan) {
                    e.preventDefault();
                    alert('Tanggal laporan harus diisi!');
                    return false;
                }

                const updatingCells = document.querySelectorAll('.min-stock-display');
                const hasUpdating = Array.from(updatingCells).some(cell => cell.textContent === 'Updating...');
                
                if (hasUpdating) {
                    e.preventDefault();
                    alert('Masih ada proses update min stock yang berlangsung. Silakan tunggu sebentar.');
                    return false;
                }
            });

            // Search functionality
            const searchInput = document.querySelector('[data-kt-filter="search"]');
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchValue = this.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(searchValue) ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endpush