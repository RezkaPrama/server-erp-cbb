@extends('layouts.app')
@section('title')
    View Laporan Stock Benang ODB
@endsection
@section('subtitle')
    Detail Report Stock Benang ODB
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Benang ODB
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

                        <div class="card-header">
                            <div class="card-title">
                                <h2>Detail Laporan Stock Benang ODB - {{ $header->tanggal_laporan->format('d/m/Y') }}</h2>
                            </div>
                            <div class="card-toolbar">
                                <div class="d-flex gap-2">
                                    @if ($header->status == 'draft')
                                        <form action="{{ route('stock-benang-odb.finalize', $header->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-success"
                                                onclick="return confirm('Finalisasi laporan ini?')">
                                                <i class="fas fa-check"></i> Finalisasi
                                            </button>
                                        </form>
                                        <a href="{{ route('stock-benang-odb.edit', $header->id) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    @endif
                                    <a href="{{ route('stock-benang-odb.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Header Information -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Tanggal Laporan:</strong><br>
                                            {{ $header->tanggal_laporan->format('d/m/Y') }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Status:</strong><br>
                                            <span
                                                class="badge badge-{{ $header->status == 'final' ? 'success' : 'warning' }} badge-lg">
                                                {{ ucfirst($header->status) }}
                                            </span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Dibuat Oleh:</strong><br>
                                            {{ $header->created_by }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Tanggal Dibuat:</strong><br>
                                            {{ $header->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                    @if ($header->keterangan)
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <strong>Keterangan:</strong><br>
                                                {{ $header->keterangan }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Detail Stock dalam Satu Tabel Besar -->
                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h4>Detail Stock Benang ODB</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Search functionality -->
                                    <div class="mb-4">
                                        <div class="d-flex align-items-center position-relative">
                                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                                        rx="1" transform="rotate(45 17.0365 15.1223)"
                                                        fill="currentColor"></rect>
                                                    <path
                                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                            <input type="text" id="search-input"
                                                class="form-control form-control-solid w-300px ps-14" 
                                                placeholder="Cari jenis benang, warna, atau supplier..." />
                                        </div>
                                    </div>

                                    <!-- Scrollable table wrapper -->
                                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                        <table class="table table-striped table-row-dashed table-row-gray-600 gy-7" id="stock-table">
                                            <!-- Header dengan sticky positioning -->
                                            <thead class="bg-light sticky-top" style="position: sticky; top: 0; z-index: 10;">
                                                <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                    <th rowspan="2">Jenis Benang</th>
                                                    <th rowspan="2">Warna</th>
                                                    <th rowspan="2">Supplier</th>
                                                    <th colspan="2" class="text-center">Stok Awal</th>
                                                    <th colspan="2" class="text-center">Masuk Supplier</th>
                                                    <th colspan="2" class="text-center">Pengeluaran</th>
                                                    <th colspan="2" class="text-center">Stok Akhir</th>
                                                </tr>
                                                <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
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
                                                @php
                                                    $grandTotalStokAwalCones = 0;
                                                    $grandTotalStokAwalKg = 0;
                                                    $grandTotalMasukCones = 0;
                                                    $grandTotalMasukKg = 0;
                                                    $grandTotalKeluarCones = 0;
                                                    $grandTotalKeluarKg = 0;
                                                    $grandTotalStokAkhirCones = 0;
                                                    $grandTotalStokAkhirKg = 0;
                                                @endphp

                                                @foreach ($groupedDetails as $jenisBerang => $details)
                                                    @php
                                                        $subtotalStokAwalCones = 0;
                                                        $subtotalStokAwalKg = 0;
                                                        $subtotalMasukCones = 0;
                                                        $subtotalMasukKg = 0;
                                                        $subtotalKeluarCones = 0;
                                                        $subtotalKeluarKg = 0;
                                                        $subtotalStokAkhirCones = 0;
                                                        $subtotalStokAkhirKg = 0;
                                                    @endphp

                                                    @foreach ($details as $detail)
                                                        @php
                                                            // Akumulasi untuk subtotal jenis benang
                                                            $subtotalStokAwalCones += $detail->stok_awal_cones;
                                                            $subtotalStokAwalKg += $detail->stok_awal_kg;
                                                            $subtotalMasukCones += $detail->masuk_supplier_cones;
                                                            $subtotalMasukKg += $detail->masuk_supplier_kg;
                                                            $subtotalKeluarCones += $detail->pengeluaran_cones;
                                                            $subtotalKeluarKg += $detail->pengeluaran_kg;
                                                            $subtotalStokAkhirCones += $detail->stok_akhir_cones;
                                                            $subtotalStokAkhirKg += $detail->stok_akhir_kg;

                                                            // Akumulasi untuk grand total
                                                            $grandTotalStokAwalCones += $detail->stok_awal_cones;
                                                            $grandTotalStokAwalKg += $detail->stok_awal_kg;
                                                            $grandTotalMasukCones += $detail->masuk_supplier_cones;
                                                            $grandTotalMasukKg += $detail->masuk_supplier_kg;
                                                            $grandTotalKeluarCones += $detail->pengeluaran_cones;
                                                            $grandTotalKeluarKg += $detail->pengeluaran_kg;
                                                            $grandTotalStokAkhirCones += $detail->stok_akhir_cones;
                                                            $grandTotalStokAkhirKg += $detail->stok_akhir_kg;
                                                        @endphp

                                                        <tr class="stock-row" data-jenis="{{ strtolower($jenisBerang) }}" data-warna="{{ strtolower($detail->masterBenangOdb->warna) }}" data-supplier="{{ strtolower($detail->masterBenangOdb->supplier) }}">
                                                            <td class="text-center">{{ $detail->masterBenangOdb->jenis_benang }}</td>
                                                            <td>{{ $detail->masterBenangOdb->warna }}</td>
                                                            <td>{{ $detail->masterBenangOdb->supplier }}</td>

                                                            <!-- Stok Awal - Pisahkan Cones dan KG -->
                                                            <td class="text-end">{{ number_format($detail->stok_awal_cones) }}</td>
                                                            <td class="text-end">{{ number_format($detail->stok_awal_kg, 2) }}</td>

                                                            <!-- Masuk Supplier - Pisahkan Cones dan KG -->
                                                            <td class="text-end">{{ number_format($detail->masuk_supplier_cones) }}</td>
                                                            <td class="text-end">{{ number_format($detail->masuk_supplier_kg, 2) }}</td>

                                                            <!-- Pengeluaran - Pisahkan Cones dan KG -->
                                                            <td class="text-end">{{ number_format($detail->pengeluaran_cones) }}</td>
                                                            <td class="text-end">{{ number_format($detail->pengeluaran_kg, 2) }}</td>

                                                            <!-- Stok Akhir - Pisahkan Cones dan KG dengan highlight negatif -->
                                                            <td class="text-end fw-bold {{ $detail->stok_akhir_cones < 0 ? 'text-danger' : '' }}">
                                                                {{ number_format($detail->stok_akhir_cones) }}
                                                            </td>
                                                            <td class="text-end fw-bold {{ $detail->stok_akhir_kg < 0 ? 'text-danger' : '' }}">
                                                                {{ number_format($detail->stok_akhir_kg, 2) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                    <!-- Subtotal per Jenis Benang -->
                                                    <tr class="bg-light fw-bold subtotal-row">
                                                        <td colspan="3" class="text-end">SUBTOTAL {{ strtoupper($jenisBerang) }}:</td>
                                                        <td class="text-end">{{ number_format($subtotalStokAwalCones) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalStokAwalKg, 2) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalMasukCones) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalMasukKg, 2) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalKeluarCones) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalKeluarKg, 2) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalStokAkhirCones) }}</td>
                                                        <td class="text-end">{{ number_format($subtotalStokAkhirKg, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            
                                            <!-- Grand Total Footer -->
                                            <tfoot class="bg-primary text-white">
                                                <tr class="fw-bold">
                                                    <td colspan="3" class="text-end text-white">GRAND TOTAL:</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalStokAwalCones) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalStokAwalKg, 2) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalMasukCones) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalMasukKg, 2) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalKeluarCones) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalKeluarKg, 2) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalStokAkhirCones) }}</td>
                                                    <td class="text-end text-white">{{ number_format($grandTotalStokAkhirKg, 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Cards -->
                            <div class="card shadow mb-4 border-primary">
                                <div class="card-header bg-primary text-white">
                                    <div class="card-title">
                                        <h4 class="m-0 fw-bold text-white">RINGKASAN TOTAL</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <h4 class="text-primary">{{ number_format($grandTotalStokAwalCones) }}</h4>
                                            <small>Total Stok Awal (Cones)</small>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-success">{{ number_format($grandTotalMasukCones) }}</h4>
                                            <small>Total Masuk (Cones)</small>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-danger">{{ number_format($grandTotalKeluarCones) }}</h4>
                                            <small>Total Keluar (Cones)</small>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-info">{{ number_format($grandTotalStokAkhirCones) }}</h4>
                                            <small>Total Stok Akhir (Cones)</small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <h4 class="text-primary">{{ number_format($grandTotalStokAwalKg, 2) }}</h4>
                                            <small>Total Stok Awal (KG)</small>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-success">{{ number_format($grandTotalMasukKg, 2) }}</h4>
                                            <small>Total Masuk (KG)</small>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-danger">{{ number_format($grandTotalKeluarKg, 2) }}</h4>
                                            <small>Total Keluar (KG)</small>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-info">{{ number_format($grandTotalStokAkhirKg, 2) }}</h4>
                                            <small>Total Stok Akhir (KG)</small>
                                        </div>
                                    </div>
                                </div>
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

@push('styles')
<style>
/* Pastikan sticky header bekerja dengan baik */
.sticky-top {
    position: sticky !important;
    top: 0 !important;
    z-index: 10 !important;
    background-color: #343a40 !important; /* Warna bg-dark */
}

/* Style untuk highlight text negatif */
.text-danger {
    color: #dc3545 !important;
}

/* Style untuk subtotal rows */
.subtotal-row {
    background-color: #f8f9fa !important;
    border-top: 2px solid #dee2e6 !important;
    border-bottom: 2px solid #dee2e6 !important;
}

/* Responsive table improvements */
.table-responsive {
    border-radius: 0.375rem;
}

/* Search highlight */
.search-highlight {
    background-color: yellow !important;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const stockRows = document.querySelectorAll('.stock-row');
            const subtotalRows = document.querySelectorAll('.subtotal-row');
            
            stockRows.forEach(row => {
                const jenis = row.dataset.jenis || '';
                const warna = row.dataset.warna || '';
                const supplier = row.dataset.supplier || '';
                
                const isVisible = jenis.includes(searchTerm) || 
                                warna.includes(searchTerm) || 
                                supplier.includes(searchTerm);
                
                row.style.display = isVisible ? '' : 'none';
            });
            
            // Hide/show subtotal rows based on whether any items in that group are visible
            subtotalRows.forEach(subtotalRow => {
                const jenisText = subtotalRow.querySelector('td').textContent.toLowerCase();
                const hasVisibleItems = Array.from(stockRows).some(row => {
                    const rowJenis = row.dataset.jenis || '';
                    return jenisText.includes(rowJenis) && row.style.display !== 'none';
                });
                
                subtotalRow.style.display = hasVisibleItems ? '' : 'none';
            });
        });
    }
    
    // Print functionality (optional)
    function printReport() {
        window.print();
    }
    
    // Export functionality can be added here if needed
});
</script>
@endpush