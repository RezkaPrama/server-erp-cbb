@extends('layouts.app')
@section('title')
    Detail Laporan Stock Jarum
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
                        
                        <div class="card-header border-0">
                            <div class="card-title">
                                <h3 class="fw-bold text-gray-800">
                                    <i class="fas fa-table text-primary me-2"></i>
                                    Detail Stock Jarum
                                </h3>
                            </div>
                            <div class="card-toolbar no-print">
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-light-primary" onclick="toggleAllBrands()">
                                        <i class="fas fa-expand-alt"></i> Expand/Collapse All
                                    </button>
                                    {{-- <button type="button" class="btn btn-sm btn-light-info" onclick="exportTableToExcel()">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button> --}}
                                    <a href="{{ route('stock-jarum.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive" style="max-height: 800px; overflow-y: auto;">
                                <table class="table table-striped table-row-dashed table-compact" id="stock-detail-table">
                                    <thead class="sticky-top">
                                        <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                            <th style="width: 30px;">#</th>
                                            <th style="width: 120px;">Brand</th>
                                            <th style="width: 200px;">Jenis Jarum</th>
                                            <th style="width: 80px;">Kode</th>
                                            <th style="width: 80px;">Mesin</th>
                                            <th style="width: 60px;">Isi/Gepok</th>
                                            <th style="width: 60px;" class="text-center">Stok Awal</th>
                                            <th style="width: 60px;" class="text-center">Masuk</th>
                                            <th style="width: 70px;" class="text-center">Kumulatif Masuk</th> <!-- TAMBAH -->
                                            <th style="width: 60px;" class="text-center">Keluar</th>
                                            <th style="width: 70px;" class="text-center">Kumulatif Keluar</th> <!-- TAMBAH -->
                                            <th style="width: 60px;" class="text-center">Stok Akhir (Gepok)</th>
                                            <th style="width: 80px;" class="text-center">Stok Akhir (Pcs)</th>
                                            <th style="width: 150px;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $rowNumber = 1; @endphp
                                        @foreach ($details as $detail) <!-- Langsung loop semua detail tanpa grouping -->
                                            <tr class="{{ $rowClass }}">
                                                <td class="text-center">{{ $rowNumber++ }}</td>
                                                <td>{{ $detail->MasterJarum->brand ?: '-' }}</td> <!-- Tampilkan brand sebagai kolom biasa -->
                                                <td>{{ $detail->MasterJarum->jenis }}</td>
                                                <td class="text-center">{{ $detail->MasterJarum->kode ?: '-' }}</td>
                                                    <td class="text-center">{{ $detail->MasterJarum->mesin ?: '-' }}</td>
                                                    <td class="text-center">
                                                        {{ number_format($detail->MasterJarum->isi_per_gepok) }}</td>
                                                    <td class="text-end">{{ number_format($detail->stok_awal_gepok) }}</td>
                                                    <td class="text-end">{{ number_format($detail->masuk_gepok) }}</td>
                                                    <td class="text-end fw-bold text-success">{{ number_format($detail->kumulatif_masuk ?? 0) }}</td>
                                                    <td class="text-end">{{ number_format($detail->keluar_gepok) }}</td>
                                                    <!-- TAMBAH KOLOM KUMULATIF -->
                                                    <td class="text-end fw-bold text-danger">{{ number_format($detail->kumulatif_keluar ?? 0) }}</td>
                                                    <td class="text-end fw-bold">
                                                        {{ number_format($detail->stok_akhir_gepok) }}
                                                        @if ($isNegative)
                                                            <i class="fas fa-exclamation-circle text-danger ms-1"
                                                                title="Stock minus!"></i>
                                                        @elseif($isLowStock)
                                                            <i class="fas fa-exclamation-triangle text-warning ms-1"
                                                                title="Stock rendah!"></i>
                                                        @endif
                                                    </td>
                                                    <td class="text-end fw-bold text-primary">
                                                        {{ number_format($detail->stok_akhir_gepok * $detail->MasterJarum->isi_per_gepok) }}
                                                    </td>
                                                    <td class="text-center text-muted small">
                                                        {{ $detail->MasterJarum->keterangan }}
                                                    </td>
                                            </tr>
                                        @endforeach
                                        {{-- @foreach ($groupedDetails as $brand => $details)
                                            <tr class="brand-header" onclick="toggleBrandGroup('{{ $brand }}')">
                                                <td colspan="13" class="cursor-pointer"> 
                                                    <i class="fas fa-chevron-down brand-toggle"
                                                        id="toggle-{{ Str::slug($brand) }}"></i>
                                                    <strong class="ms-2">{{ $brand ?: 'TANPA BRAND' }}
                                                        ({{ $details->count() }} items)</strong>
                                                    <span class="badge badge-light-primary ms-3">
                                                        Total: {{ number_format($details->sum('stok_akhir_gepok')) }} gepok
                                                        ({{ number_format($details->sum('stok_akhir_jumlah')) }} pcs)
                                                    </span>
                                                    <span class="badge badge-light-success ms-2">
                                                        Masuk: {{ number_format($details->sum('kumulatif_masuk')) }}
                                                    </span>
                                                    <span class="badge badge-light-danger ms-2">
                                                        Keluar: {{ number_format($details->sum('kumulatif_keluar')) }}
                                                    </span>
                                                </td>
                                            </tr>

                                            @foreach ($details as $detail)
                                                @php
                                                    $isNegative = $detail->stok_akhir_gepok < 0;
                                                    $isLowStock = $detail->isBelowMinStock();
                                                    $rowClass = $isNegative
                                                        ? 'table-danger'
                                                        : ($isLowStock
                                                            ? 'table-warning'
                                                            : '');
                                                @endphp
                                                <tr class="brand-item-{{ Str::slug($brand) }} {{ $rowClass }}"
                                                    data-brand="{{ Str::slug($brand) }}">
                                                    <td class="text-center">{{ $rowNumber++ }}</td>
                                                    <td style="display: none;">{{ $detail->MasterJarum->brand ?: '-' }}</td>
                                                    <td>{{ $detail->MasterJarum->jenis }}</td>
                                                    <td class="text-center">{{ $detail->MasterJarum->kode ?: '-' }}</td>
                                                    <td class="text-center">{{ $detail->MasterJarum->mesin ?: '-' }}</td>
                                                    <td class="text-center">
                                                        {{ number_format($detail->MasterJarum->isi_per_gepok) }}</td>
                                                    <td class="text-end">{{ number_format($detail->stok_awal_gepok) }}</td>
                                                    <td class="text-end">{{ number_format($detail->masuk_gepok) }}</td>
                                                    <td class="text-end fw-bold text-success">{{ number_format($detail->kumulatif_masuk ?? 0) }}</td>
                                                    <td class="text-end">{{ number_format($detail->keluar_gepok) }}</td>
                                                    <td class="text-end fw-bold text-danger">{{ number_format($detail->kumulatif_keluar ?? 0) }}</td>
                                                    <td class="text-end fw-bold">
                                                        {{ number_format($detail->stok_akhir_gepok) }}
                                                        @if ($isNegative)
                                                            <i class="fas fa-exclamation-circle text-danger ms-1"
                                                                title="Stock minus!"></i>
                                                        @elseif($isLowStock)
                                                            <i class="fas fa-exclamation-triangle text-warning ms-1"
                                                                title="Stock rendah!"></i>
                                                        @endif
                                                    </td>
                                                    <td class="text-end fw-bold text-primary">
                                                        {{ number_format($detail->stok_akhir_gepok * $detail->MasterJarum->isi_per_gepok) }}
                                                    </td>
                                                    <td class="text-center text-muted small">
                                                        {{ $detail->MasterJarum->keterangan }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach --}}
                                    </tbody>
                                </table>
                            </div>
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
            // Initialize collapsible brand groups
            initializeBrandGroups();
        });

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

                toggleIcon.className = shouldExpand ? 'fas fa-chevron-down brand-toggle' :
                    'fas fa-chevron-right brand-toggle';
            });
        }

        function exportTableToExcel() {
            // Simple table to Excel export
            const table = document.getElementById('stock-detail-table');
            const wb = XLSX.utils.table_to_book(table, {
                sheet: "Stock Jarum"
            });
            const filename = `stock_jarum_{{ $header->tanggal_laporan->format('Y-m-d') }}.xlsx`;
            XLSX.writeFile(wb, filename);
        }

        // Add smooth scrolling for brand navigation
        document.querySelectorAll('.brand-header').forEach(header => {
            header.addEventListener('click', function() {
                this.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });
        });

        // Add tooltips for status indicators
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>

    <!-- Include XLSX library for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endpush