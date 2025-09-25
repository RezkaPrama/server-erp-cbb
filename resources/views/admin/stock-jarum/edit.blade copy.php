@extends('layouts.app')
@section('title')
    Edit Laporan Stock Jarum
@endsection
@section('subtitle')
    {{ $header->formatted_date }}
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Jarum
@endsection

@push('styles')
    <style>
.sticky-top {
    position: sticky;
    top: 0;
    z-index: 10;
}

.table-responsive {
    border-radius: 0.475rem;
}

.stock-row:hover {
    background-color: rgba(0, 123, 255, 0.05) !important;
}

.form-control-sm:focus {
    border-color: #009EF7;
    box-shadow: 0 0 0 0.2rem rgba(0, 158, 247, 0.25);
}

.cursor-pointer {
    cursor: pointer;
}

.brand-header:hover {
    background-color: rgba(0, 158, 247, 0.1) !important;
}

.brand-toggle {
    transition: transform 0.2s ease;
}

.swal-wide {
    width: 600px !important;
}

/* Custom scrollbar */
.table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Input styling */
.masuk-input, .keluar-input {
    border: 1px solid #e4e6ef;
    border-radius: 0.375rem;
    transition: all 0.2s ease;
}

.masuk-input:focus, .keluar-input:focus {
    border-color: #009EF7;
    box-shadow: 0 0 0 0.2rem rgba(0, 158, 247, 0.25);
}

/* Table row animations */
.stock-row {
    transition: all 0.2s ease;
}

.table-danger {
    background-color: rgba(248, 113, 113, 0.1) !important;
}

.table-warning {
    background-color: rgba(251, 191, 36, 0.1) !important;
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
                    
                    <form action="{{ route('stock-jarum.update', $header->id) }}" method="POST" id="stockForm">
                        @csrf
                        @method('PUT')
                        
                        <!--begin::Header Info-->
                        <div class="card shadow-lg card-flush py-4">
                            <div class="card-header border-0">
                                <div class="card-title">
                                    <h3 class="fw-bold text-gray-800">
                                        <i class="fas fa-edit text-warning me-2"></i>
                                        Edit Stock Jarum
                                    </h3>
                                </div>
                                <div class="card-toolbar no-print">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('stock-jarum.show', $header->id) }}" class="btn btn-light-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-5">
                                            <label class="form-label fw-bold text-dark">Tanggal Laporan</label>
                                            <input type="text" class="form-control form-control-solid" 
                                                   value="{{ $header->formatted_date }}" readonly>
                                            <div class="form-text">Tanggal laporan tidak dapat diubah</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-5">
                                            <label class="form-label fw-bold text-dark">Status</label>
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-light-warning fs-7 fw-bold">
                                                    {{ ucfirst($header->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-5">
                                            <label class="form-label fw-bold text-dark">Dibuat Oleh</label>
                                            <input type="text" class="form-control form-control-solid" 
                                                   value="{{ $header->created_by }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-5">
                                            <label for="keterangan" class="form-label fw-bold text-dark">Keterangan</label>
                                            <textarea name="keterangan" id="keterangan" class="form-control" 
                                                      rows="3" placeholder="Masukkan keterangan laporan (opsional)">{{ old('keterangan', $header->keterangan) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Header Info-->

                        <!--begin::Stock Details-->
                        <div class="card shadow-lg card-flush py-4 mt-10">
                            <div class="card-header border-0">
                                <div class="card-title">
                                    <h3 class="fw-bold text-gray-800">
                                        <i class="fas fa-boxes text-primary me-2"></i>
                                        Detail Stock Jarum
                                    </h3>
                                </div>
                                <div class="card-toolbar no-print">
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-light-primary btn-sm" onclick="toggleAllBrands()">
                                            <i class="fas fa-expand-alt"></i> Expand/Collapse All
                                        </button>
                                        <button type="button" class="btn btn-light-success btn-sm" id="calculateBtn">
                                            <i class="fas fa-calculator"></i> Hitung Ulang
                                        </button>
                                        <span class="badge badge-light-info fs-7 fw-bold">
                                            Total Item: {{ $header->details->count() }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive" style="max-height: 800px; overflow-y: auto;">
                                    <table class="table table-striped table-row-dashed table-compact" id="stock-edit-table">
                                        <thead class="sticky-top">
                                            <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                <th style="width: 30px;">#</th>
                                                <th style="width: 120px;">Brand</th>
                                                <th style="width: 200px;">Jenis Jarum</th>
                                                <th style="width: 80px;">Kode</th>
                                                <th style="width: 80px;">Mesin</th>
                                                <th style="width: 60px;">Isi/Gepok</th>
                                                <th style="width: 60px;" class="text-center">Stok Awal</th>
                                                <th style="width: 80px;" class="text-center">Masuk</th>
                                                <th style="width: 80px;" class="text-center">Kumulatif Masuk</th>
                                                <th style="width: 80px;" class="text-center">Keluar</th>
                                                <th style="width: 80px;" class="text-center">Kumulatif Keluar</th>
                                                <th style="width: 80px;" class="text-center">Stok Akhir (Gepok)</th>
                                                <th style="width: 80px;" class="text-center">Stok Akhir (Pcs)</th>
                                                <th style="width: 80px;" class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php 
                                                $rowNumber = 1; 
                                                $groupedDetails = $header->details->groupBy('MasterJarum.brand');
                                            @endphp
                                            @foreach ($groupedDetails as $brand => $details)
                                                <!-- Brand Group Header -->
                                                <tr class="brand-header cursor-pointer" onclick="toggleBrandGroup('{{ $brand }}')">
                                                    <td colspan="13" class="bg-light-primary"> {{-- UBAH DARI 11 KE 13 --}}
                                                        <i class="fas fa-chevron-down brand-toggle text-primary"
                                                            id="toggle-{{ Str::slug($brand) }}"></i>
                                                        <strong class="ms-2 text-primary">{{ $brand ?: 'TANPA BRAND' }}
                                                            ({{ $details->count() }} items)</strong>
                                                        <span class="badge badge-light-info ms-3 fs-7" id="brand-total-{{ Str::slug($brand) }}">
                                                            Total: {{ number_format($details->sum('stok_akhir_gepok')) }} gepok
                                                            ({{ number_format($details->sum('stok_akhir_jumlah')) }} pcs)
                                                        </span>
                                                    </td>
                                                </tr>

                                                @foreach ($details as $detail)
                                                    @php
                                                        $isNegative = $detail->stok_akhir_gepok < 0;
                                                        $isLowStock = $detail->isBelowMinStock();
                                                        $rowClass = $isNegative ? 'table-danger' : ($isLowStock ? 'table-warning' : '');
                                                        $stockAkhirGepok = $detail->stok_awal_gepok + $detail->masuk_gepok - $detail->keluar_gepok;
                                                        $stockAkhirPcs = $stockAkhirGepok * $detail->MasterJarum->isi_per_gepok;
                                                    @endphp
                                                    <tr class="brand-item-{{ Str::slug($brand) }} {{ $rowClass }} stock-row"
                                                        data-brand="{{ Str::slug($brand) }}" data-detail-id="{{ $detail->id }}">
                                                        <td class="text-center">{{ $rowNumber++ }}</td>
                                                        <td>{{ $detail->MasterJarum->brand ?: '-' }}</td>
                                                        <td>
                                                            <div class="fw-semibold">{{ $detail->MasterJarum->jenis }}</div>
                                                            @if($detail->MasterJarum->keterangan)
                                                                <div class="text-muted fs-7">{{ $detail->MasterJarum->keterangan }}</div>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">{{ $detail->MasterJarum->kode ?: '-' }}</td>
                                                        <td class="text-center">{{ $detail->MasterJarum->mesin ?: '-' }}</td>
                                                        <td class="text-center fw-bold text-primary">
                                                            {{ number_format($detail->MasterJarum->isi_per_gepok) }}
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="fw-semibold stok-awal" data-value="{{ $detail->stok_awal_gepok }}">
                                                                {{ number_format($detail->stok_awal_gepok) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="number" 
                                                                   name="details[{{ $detail->id }}][masuk_gepok]" 
                                                                   class="form-control form-control-sm text-center masuk-input" 
                                                                   value="{{ old('details.'.$detail->id.'.masuk_gepok', $detail->masuk_gepok) }}" 
                                                                   min="0" 
                                                                   data-detail-id="{{ $detail->id }}"
                                                                   style="width: 70px;">
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="fw-semibold text-info kumulatif-masuk" data-detail-id="{{ $detail->id }}" data-sebelumnya="{{ $detail->kumulatif_masuk_sebelumnya ?? 0 }}">
                                                                {{ number_format(($detail->kumulatif_masuk_sebelumnya ?? 0) + $detail->masuk_gepok) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <input type="number" 
                                                                   name="details[{{ $detail->id }}][keluar_gepok]" 
                                                                   class="form-control form-control-sm text-center keluar-input" 
                                                                   value="{{ old('details.'.$detail->id.'.keluar_gepok', $detail->keluar_gepok) }}" 
                                                                   min="0" 
                                                                   data-detail-id="{{ $detail->id }}"
                                                                   style="width: 70px;">
                                                        </td>

                                                        <td class="text-end">
                                                            <span class="fw-semibold text-info kumulatif-keluar" data-detail-id="{{ $detail->id }}" data-sebelumnya="{{ $detail->kumulatif_keluar_sebelumnya ?? 0 }}">
                                                                {{ number_format(($detail->kumulatif_keluar_sebelumnya ?? 0) + $detail->keluar_gepok) }}
                                                            </span>
                                                        </td>

                                                        <td class="text-end">
                                                            <span class="fw-bold stok-akhir-gepok" data-detail-id="{{ $detail->id }}" data-isi-per-gepok="{{ $detail->MasterJarum->isi_per_gepok }}">
                                                                {{ number_format($stockAkhirGepok) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="fw-bold text-primary stok-akhir-pcs" data-detail-id="{{ $detail->id }}">
                                                                {{ number_format($stockAkhirPcs) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="status-badge" data-detail-id="{{ $detail->id }}">
                                                                @if($stockAkhirGepok < 0)
                                                                    <span class="badge badge-danger fs-8">
                                                                        <i class="fas fa-exclamation-circle"></i> Negatif
                                                                    </span>
                                                                @elseif($isLowStock)
                                                                    <span class="badge badge-warning fs-8">
                                                                        <i class="fas fa-exclamation-triangle"></i> Rendah
                                                                    </span>
                                                                @else
                                                                    <span class="badge badge-success fs-8">
                                                                        <i class="fas fa-check-circle"></i> Normal
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!--end::Stock Details-->

                        <!--begin::Action buttons-->
                        <div class="card shadow-lg mt-10">
                            <div class="card-body text-center">
                                <button type="button" class="btn btn-light-secondary me-3" 
                                        onclick="window.location.href='{{ route('stock-jarum.show', $header->id) }}'">
                                    <i class="fas fa-times"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-primary" id="saveBtn">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                        <!--end::Action buttons-->
                        
                    </form>
                </div>
                <!--end::Main column-->
            </div>
        </div>
    </div>

    <!--begin::Loading Modal-->
    <div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-10">
                    <div class="spinner-border text-primary mb-5" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="text-gray-700 mb-2">Menyimpan perubahan...</h5>
                    <p class="text-muted">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>
    <!--end::Loading Modal-->
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize
    initializeBrandGroups();
    initializeCalculations();
    
    // Auto-focus on first input
    const firstInput = document.querySelector('.masuk-input');
    if (firstInput) firstInput.focus();
});

function initializeCalculations() {
    // Function to calculate stock akhir dan kumulatif
    function calculateStockAkhir(detailId) {
        const row = document.querySelector(`tr[data-detail-id="${detailId}"]`);
        if (!row) return;
        
        const stokAwal = parseInt(row.querySelector('.stok-awal').dataset.value) || 0;
        const masuk = parseInt(row.querySelector(`input[name="details[${detailId}][masuk_gepok]"]`).value) || 0;
        const keluar = parseInt(row.querySelector(`input[name="details[${detailId}][keluar_gepok]"]`).value) || 0;
        const isiPerGepok = parseInt(row.querySelector('.stok-akhir-gepok').dataset.isiPerGepok) || 1;
        
        // Ambil nilai kumulatif sebelumnya dari data attributes
        const kumulatifMasukSebelumnya = parseInt(row.querySelector('.kumulatif-masuk').dataset.sebelumnya) || 0;
        const kumulatifKeluarSebelumnya = parseInt(row.querySelector('.kumulatif-keluar').dataset.sebelumnya) || 0;
        
        // Hitung kumulatif baru = kumulatif sebelumnya + input saat ini
        const totalKumulatifMasuk = kumulatifMasukSebelumnya + masuk;
        const totalKumulatifKeluar = kumulatifKeluarSebelumnya + keluar;
        
        const stokAkhirGepok = stokAwal + masuk - keluar;
        const stokAkhirPcs = stokAkhirGepok * isiPerGepok;
        
        // Update display stock akhir
        row.querySelector(`.stok-akhir-gepok[data-detail-id="${detailId}"]`).textContent = stokAkhirGepok.toLocaleString();
        row.querySelector(`.stok-akhir-pcs[data-detail-id="${detailId}"]`).textContent = stokAkhirPcs.toLocaleString();
        
        // Update display kumulatif
        row.querySelector(`.kumulatif-masuk[data-detail-id="${detailId}"]`).textContent = totalKumulatifMasuk.toLocaleString();
        row.querySelector(`.kumulatif-keluar[data-detail-id="${detailId}"]`).textContent = totalKumulatifKeluar.toLocaleString();
        
        // Update status badge
        const statusBadge = row.querySelector(`.status-badge[data-detail-id="${detailId}"]`);
        let badgeHtml = '';
        
        // Remove previous row classes
        row.classList.remove('table-danger', 'table-warning');
        
        if (stokAkhirGepok < 0) {
            badgeHtml = '<span class="badge badge-danger fs-8"><i class="fas fa-exclamation-circle"></i> Negatif</span>';
            row.classList.add('table-danger');
        } else if (stokAkhirGepok <= 10) { // Assuming min stock is 10, sesuaikan dengan logic Anda
            badgeHtml = '<span class="badge badge-warning fs-8"><i class="fas fa-exclamation-triangle"></i> Rendah</span>';
            row.classList.add('table-warning');
        } else {
            badgeHtml = '<span class="badge badge-success fs-8"><i class="fas fa-check-circle"></i> Normal</span>';
        }
        
        statusBadge.innerHTML = badgeHtml;
        
        return stokAkhirGepok;
    }
    
    // Real-time calculation on input change
    document.addEventListener('input', function(e) {
        if (e.target.matches('.masuk-input, .keluar-input')) {
            const detailId = e.target.dataset.detailId;
            calculateStockAkhir(detailId);
            updateBrandTotals();
        }
    });
    
    // Calculate all button
    document.getElementById('calculateBtn').addEventListener('click', function() {
        document.querySelectorAll('.masuk-input').forEach(input => {
            const detailId = input.dataset.detailId;
            calculateStockAkhir(detailId);
        });
        updateBrandTotals();
        
        // Show success message
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Perhitungan berhasil diperbarui',
            timer: 1500,
            showConfirmButton: false
        });
    });
    
    // Enter key navigation
    document.addEventListener('keypress', function(e) {
        if (e.target.matches('.masuk-input, .keluar-input') && e.key === 'Enter') {
            e.preventDefault();
            const inputs = Array.from(document.querySelectorAll('.masuk-input, .keluar-input'));
            const currentIndex = inputs.indexOf(e.target);
            if (currentIndex < inputs.length - 1) {
                inputs[currentIndex + 1].focus();
            } else {
                document.getElementById('saveBtn').focus();
            }
        }
    });
}

// Perbaiki function updateBrandTotals (yang duplikat)
function updateBrandTotals() {
    // Update brand totals in headers including kumulatif
    document.querySelectorAll('.brand-header').forEach(header => {
        const toggleIcon = header.querySelector('.brand-toggle');
        const brandName = toggleIcon.id.replace('toggle-', '');
        const items = document.querySelectorAll(`.brand-item-${brandName}`);
        
        let totalGepok = 0;
        let totalPcs = 0;
        let totalKumulatifMasuk = 0;
        let totalKumulatifKeluar = 0;
        
        items.forEach(item => {
            const gepok = parseInt(item.querySelector('.stok-akhir-gepok').textContent.replace(/,/g, '')) || 0;
            const pcs = parseInt(item.querySelector('.stok-akhir-pcs').textContent.replace(/,/g, '')) || 0;
            const kumulatifMasuk = parseInt(item.querySelector('.kumulatif-masuk').textContent.replace(/,/g, '')) || 0;
            const kumulatifKeluar = parseInt(item.querySelector('.kumulatif-keluar').textContent.replace(/,/g, '')) || 0;
            
            totalGepok += gepok;
            totalPcs += pcs;
            totalKumulatifMasuk += kumulatifMasuk;
            totalKumulatifKeluar += kumulatifKeluar;
        });
        
        const badge = header.querySelector('.badge');
        badge.innerHTML = `
            Total: ${totalGepok.toLocaleString()} gepok (${totalPcs.toLocaleString()} pcs)<br>
            <small>Kumulatif: Masuk ${totalKumulatifMasuk.toLocaleString()}, Keluar ${totalKumulatifKeluar.toLocaleString()}</small>
        `;
    });
}

function initializeBrandGroups() {
    // Initially show all groups
    const allGroups = document.querySelectorAll('[class*="brand-item-"]');
    allGroups.forEach(item => item.style.display = '');
}

function toggleBrandGroup(brandName) {
    const brandSlug = brandName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
    const items = document.querySelectorAll(`.brand-item-${brandSlug}`);
    const toggle = document.getElementById(`toggle-${brandSlug}`);

    const isCollapsed = items[0]?.style.display === 'none';

    items.forEach(item => {
        item.style.display = isCollapsed ? '' : 'none';
    });

    if (toggle) {
        toggle.className = isCollapsed ? 'fas fa-chevron-down brand-toggle text-primary' : 'fas fa-chevron-right brand-toggle text-primary';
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

        toggleIcon.className = shouldExpand ? 'fas fa-chevron-down brand-toggle text-primary' : 'fas fa-chevron-right brand-toggle text-primary';
    });
}

function updateBrandTotals() {
    // Update brand totals in headers including kumulatif
    document.querySelectorAll('.brand-header').forEach(header => {
        const toggleIcon = header.querySelector('.brand-toggle');
        const brandName = toggleIcon.id.replace('toggle-', '');
        const items = document.querySelectorAll(`.brand-item-${brandName}`);
        
        let totalGepok = 0;
        let totalPcs = 0;
        let totalKumulatifMasuk = 0;
        let totalKumulatifKeluar = 0;
        
        items.forEach(item => {
            const gepok = parseInt(item.querySelector('.stok-akhir-gepok').textContent.replace(/,/g, '')) || 0;
            const pcs = parseInt(item.querySelector('.stok-akhir-pcs').textContent.replace(/,/g, '')) || 0;
            const kumulatifMasuk = parseInt(item.querySelector('.kumulatif-masuk').textContent.replace(/,/g, '')) || 0;
            const kumulatifKeluar = parseInt(item.querySelector('.kumulatif-keluar').textContent.replace(/,/g, '')) || 0;
            
            totalGepok += gepok;
            totalPcs += pcs;
            totalKumulatifMasuk += kumulatifMasuk;
            totalKumulatifKeluar += kumulatifKeluar;
        });
        
        const badge = header.querySelector('.badge');
        badge.innerHTML = `
            Total: ${totalGepok.toLocaleString()} gepok (${totalPcs.toLocaleString()} pcs)<br>
            <small>Kumulatif: Masuk ${totalKumulatifMasuk.toLocaleString()}, Keluar ${totalKumulatifKeluar.toLocaleString()}</small>
        `;
    });
}

function updateBrandTotals() {
    // Update brand totals in headers
    document.querySelectorAll('.brand-header').forEach(header => {
        const toggleIcon = header.querySelector('.brand-toggle');
        const brandName = toggleIcon.id.replace('toggle-', '');
        const items = document.querySelectorAll(`.brand-item-${brandName}`);
        
        let totalGepok = 0;
        let totalPcs = 0;
        
        items.forEach(item => {
            const gepok = parseInt(item.querySelector('.stok-akhir-gepok').textContent.replace(/,/g, '')) || 0;
            const pcs = parseInt(item.querySelector('.stok-akhir-pcs').textContent.replace(/,/g, '')) || 0;
            totalGepok += gepok;
            totalPcs += pcs;
        });
        
        const badge = header.querySelector('.badge');
        badge.textContent = `Total: ${totalGepok.toLocaleString()} gepok (${totalPcs.toLocaleString()} pcs)`;
    });
}

// Form validation before submit
document.getElementById('stockForm').addEventListener('submit', function(e) {
    let hasNegativeStock = false;
    let negativeItems = [];
    
    document.querySelectorAll('.stok-akhir-gepok').forEach(element => {
        const stockValue = parseInt(element.textContent.replace(/,/g, ''));
        if (stockValue < 0) {
            hasNegativeStock = true;
            const row = element.closest('tr');
            const brand = row.querySelector('td:nth-child(2)').textContent.trim();
            const jenis = row.querySelector('td:nth-child(3) .fw-semibold').textContent.trim();
            negativeItems.push(`${brand} - ${jenis}: ${stockValue}`);
        }
    });
    
    if (hasNegativeStock) {
        e.preventDefault();
        
        let message = 'Terdapat item dengan stok negatif:\n\n';
        negativeItems.forEach(item => {
            message += `• ${item}\n`;
        });
        message += '\nApakah Anda yakin ingin melanjutkan?';
        
        Swal.fire({
            title: 'Peringatan!',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'swal-wide'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading modal and submit
                const modal = new bootstrap.Modal(document.getElementById('loadingModal'));
                modal.show();
                
                // Remove event listener to prevent infinite loop
                const form = document.getElementById('stockForm');
                const newForm = form.cloneNode(true);
                form.parentNode.replaceChild(newForm, form);
                newForm.submit();
            }
        });
    } else {
        // Show loading modal
        const modal = new bootstrap.Modal(document.getElementById('loadingModal'));
        modal.show();
    }
});

// Smooth scrolling for brand navigation
document.querySelectorAll('.brand-header').forEach(header => {
    header.addEventListener('click', function() {
        this.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    });
});
</script>
@endpush