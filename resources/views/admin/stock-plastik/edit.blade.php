@extends('layouts.app')
@section('title')
    Edit Laporan Stock Plastik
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

        /* Style untuk readonly inputs */
        input[readonly] {
            background-color: #f8f9fa !important;
            opacity: 1;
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
                                    <h1 class="h3 mb-0 text-gray-800">Edit Laporan Stock Plastik</h1>
                                    <div>
                                        <a href="{{ route('stock-plastik.show', $header->id) }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-eye"></i> Lihat Laporan
                                        </a>
                                        <a href="{{ route('stock-plastik.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!--end::Card toolbar-->
                        </div>

                        <div class="card-body pt-0">
                            <form action="{{ route('stock-plastik.update', $header->id) }}" method="POST" id="stock-form">
                                @csrf
                                @method('PUT')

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
                                                    <input type="date" name="tanggal_laporan" class="form-control bg-light"
                                                        value="{{ $header->tanggal_laporan->format('Y-m-d') }}" readonly>
                                                    <small class="text-muted">Tanggal tidak dapat diubah setelah laporan dibuat</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <input type="text" class="form-control bg-light" 
                                                        value="{{ ucfirst($header->status) }}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Dibuat Oleh</label>
                                                    <input type="text" class="form-control bg-light" 
                                                        value="{{ $header->created_by }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Keterangan</label>
                                                    <input type="text" name="keterangan" class="form-control"
                                                        value="{{ old('keterangan', $header->keterangan) }}"
                                                        placeholder="Keterangan laporan (opsional)"
                                                        {{ $header->status === 'draft' ? 'readonly' : '' }}>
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
                                        <!-- Alert untuk status draft -->
                                        @if($header->status === 'draft')
                                            <div class="alert alert-info d-flex align-items-center p-5 mb-10">
                                                <span class="svg-icon svg-icon-2hx svg-icon-info me-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <path opacity="0.3" d="M2 4V16C2 16.6 2.4 17 3 17H13L16.6 20.6C17.1 21.1 18 20.8 18 20V17H21C21.6 17 22 16.6 22 16V4C22 3.4 21.6 3 21 3H3C2.4 3 2 3.4 2 4Z" fill="currentColor"/>
                                                        <path d="M18 9H6C5.4 9 5 8.6 5 8C5 7.4 5.4 7 6 7H18C18.6 7 19 7.4 19 8C19 8.6 18.6 9 18 9ZM16 12C16 11.4 15.6 11 15 11H6C5.4 11 5 11.4 5 12C5 12.6 5.4 13 6 13H15C15.6 13 16 12.6 16 12Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <div class="d-flex flex-column">
                                                    <h4 class="mb-1 text-info">Laporan Sudah Final</h4>
                                                    <span>Laporan ini sudah dalam status draft dan tidak dapat diedit.</span>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                            <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                                <thead class="bg-light sticky-top">
                                                    <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                        <th class="text-center" style="width: 200px;">Jenis Plastik</th>
                                                        <th class="text-center" style="width: 100px;">Ukuran</th>
                                                        {{-- <th style="width: 100px;">Supplier</th> --}}
                                                        <th style="width: 80px;">Min Stock</th>
                                                        <th style="width: 80px;" class="text-center">Stock Awal (Kg)</th>
                                                        <th style="width: 80px;">Masuk (Kg)</th>
                                                        <th style="width: 80px;">Keluar (Kg)</th>
                                                        <th style="width: 80px;" class="text-center">Stock Akhir (Kg)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $detailsGrouped = $header->details->groupBy('masterPlastik.jenis_plastik'); @endphp
                                                    
                                                    @foreach ($detailsGrouped as $jenisGroup => $details)
                                                        @foreach ($details as $detail)
                                                            @php
                                                                $needsAlert = $detail->stok_akhir_kg <= $detail->masterPlastik->min_stock && $detail->masterPlastik->min_stock > 0;
                                                                $rowClass = $needsAlert ? 'table-danger' : '';
                                                            @endphp
                                                            <tr data-master-id="{{ $detail->master_plastik_id }}" data-detail-id="{{ $detail->id }}" class="{{ $rowClass }}">
                                                                <td class="text-center">{{ $detail->masterPlastik->jenis_plastik }}</td>
                                                                <td class="text-center">{{ $detail->masterPlastik->ukuran }}</td>
                                                                {{-- <td>{{ $detail->masterPlastik->supplier }}</td> --}}
                                                                
                                                                <!-- Min Stock (Read Only) -->
                                                                <td class="text-end bg-light">
                                                                    {{ number_format($detail->masterPlastik->min_stock, 2) }}
                                                                    @if ($needsAlert)
                                                                        <i class="fas fa-exclamation-triangle text-warning ms-1"
                                                                            title="Stock gudang kurang dari min stock!"></i>
                                                                    @endif
                                                                </td>

                                                                <!-- Stock Awal (Read Only) -->
                                                                <td class="stok-awal-kg text-end bg-light">{{ number_format($detail->stok_awal_kg, 2) }}</td>

                                                                <!-- Input Masuk -->
                                                                <td>
                                                                    <input type="number" 
                                                                        name="details[{{ $detail->id }}][masuk_supplier_kg]"
                                                                        class="form-control form-control-sm masuk-kg text-end no-spinner"
                                                                        min="0" 
                                                                        step="0.01" 
                                                                        value="{{ old('details.'.$detail->id.'.masuk_supplier_kg', $detail->masuk_supplier_kg) }}"
                                                                        placeholder="0.00"
                                                                        {{ $header->status === 'draft' ? 'readonly' : '' }}>
                                                                </td>

                                                                <!-- Input Keluar -->
                                                                <td>
                                                                    <input type="number" 
                                                                        name="details[{{ $detail->id }}][pengeluaran_kg]"
                                                                        class="form-control form-control-sm keluar-kg text-end no-spinner"
                                                                        min="0" 
                                                                        step="0.01" 
                                                                        value="{{ old('details.'.$detail->id.'.pengeluaran_kg', $detail->pengeluaran_kg) }}"
                                                                        placeholder="0.00"
                                                                        {{ $header->status === 'draft' ? 'readonly' : '' }}>
                                                                </td>

                                                                <!-- Stock Akhir (Calculated) -->
                                                                <td class="stok-akhir-kg text-center fw-bold bg-light">{{ number_format($detail->stok_akhir_kg, 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                @if($header->status !== 'draft')
                                    <div class="text-center mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg me-3">
                                            <i class="fas fa-save"></i> Update Laporan
                                        </button>
                                        {{-- <a href="{{ route('stock-plastik.finalize', $header->id) }}" 
                                           class="btn btn-success btn-lg"
                                           onclick="return confirm('Apakah Anda yakin ingin memfinalisasi laporan ini? Setelah di-finalisasi, laporan tidak dapat diedit lagi.')">
                                            <i class="fas fa-check-circle"></i> Finalisasi Laporan
                                        </a> --}}
                                    </div>
                                @else
                                    <div class="text-center mb-4">
                                        <div class="alert alert-success d-inline-block">
                                            <i class="fas fa-check-circle me-2"></i>
                                            Laporan ini sudah draft dan tidak dapat diubah
                                        </div>
                                    </div>
                                @endif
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
            // Initialize form only if not draft
            @if($header->status !== 'draft')
                initializeForm();
            @else
                // Just calculate existing values for display
                calculateAllStockAkhir();
            @endif
            
            function initializeForm() {
                // Calculate stock akhir when input changes
                document.querySelectorAll('.masuk-kg, .keluar-kg').forEach(input => {
                    input.addEventListener('input', function() {
                        calculateStockAkhir(this.closest('tr'));
                    });
                });
                
                // Initial calculation for all rows
                calculateAllStockAkhir();
            }

            function calculateAllStockAkhir() {
                document.querySelectorAll('tr[data-detail-id]').forEach(row => {
                    calculateStockAkhir(row);
                });
            }

            function calculateStockAkhir(row) {
                if (!row) return;
                
                const stokAwalKgText = row.querySelector('.stok-awal-kg')?.textContent || '0';
                
                // Parse existing stock values, removing commas if present
                const stokAwalKg = parseFloat(stokAwalKgText.replace(/,/g, '')) || 0;
                
                const masukKg = parseFloat(row.querySelector('.masuk-kg')?.value) || 0;
                const keluarKg = parseFloat(row.querySelector('.keluar-kg')?.value) || 0;
                
                const stokAkhirKg = stokAwalKg + masukKg - keluarKg;
                
                const stokAkhirKgCell = row.querySelector('.stok-akhir-kg');
                
                if (stokAkhirKgCell) {
                    stokAkhirKgCell.textContent = stokAkhirKg.toFixed(2);
                    stokAkhirKgCell.classList.toggle('text-danger', stokAkhirKg < 0);
                }

                // Update row alert based on min stock
                updateRowAlert(row, stokAkhirKg);
            }

            function updateRowAlert(row, stokAkhirKg) {
                // Get min stock from the min stock cell
                const minStockCell = row.querySelector('td:nth-child(4)'); // Min stock column
                const minStockText = minStockCell?.textContent.replace(/[^\d.]/g, '') || '0';
                const minStock = parseFloat(minStockText) || 0;
                
                const needsAlert = stokAkhirKg <= minStock && minStock > 0;
                
                // Update row class
                if (needsAlert) {
                    row.classList.add('table-danger');
                } else {
                    row.classList.remove('table-danger');
                }
                
                // Update warning icon in min stock cell
                let warningIcon = minStockCell?.querySelector('.fa-exclamation-triangle');
                if (needsAlert && !warningIcon) {
                    warningIcon = document.createElement('i');
                    warningIcon.className = 'fas fa-exclamation-triangle text-warning ms-1';
                    warningIcon.title = 'Stock gudang kurang dari min stock!';
                    minStockCell.appendChild(warningIcon);
                } else if (!needsAlert && warningIcon) {
                    warningIcon.remove();
                }
            }

            // Form validation before submit
            const stockForm = document.getElementById('stock-form');
            if (stockForm) {
                stockForm.addEventListener('submit', function(e) {
                    // Check if form is draft (shouldn't happen, but just in case)
                    @if($header->status === 'draft')
                        e.preventDefault();
                        alert('Laporan yang sudah draft tidak dapat diedit!');
                        return false;
                    @endif
                    
                    return true;
                });
            }

            // Search functionality
            const searchInput = document.querySelector('input[data-kt-filter="search"]');
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr[data-detail-id]');
                    
                    rows.forEach(row => {
                        const jenisPlastik = row.children[0].textContent.toLowerCase();
                        const warna = row.children[1].textContent.toLowerCase();
                        const supplier = row.children[2].textContent.toLowerCase();
                        
                        const isVisible = jenisPlastik.includes(searchTerm) || 
                                        warna.includes(searchTerm) || 
                                        supplier.includes(searchTerm);
                        
                        row.style.display = isVisible ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endpush