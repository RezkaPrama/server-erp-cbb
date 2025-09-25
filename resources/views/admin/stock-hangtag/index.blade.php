@extends('layouts.app')
@section('title')
    Stock Hang Tag
@endsection
@section('subtitle')
    Report Stock Hang Tag
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Hang Tag
@endsection

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Toolbar-->
                @include('partials.toolbar')
                <!--end::Toolbar-->
                @include('utils.alerts')

                <!--begin::Card-->
                <div class="card shadow-lg">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <div class="d-flex align-items-center position-relative my-1">
                                <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                    </svg>
                                </span>
                                <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari tanggal atau keterangan" />
                            </div>
                        </div>
                        <!--end::Card title-->

                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <div class="d-flex justify-content-end align-items-center gap-3">
                                <!-- Filter by status -->
                                <select class="form-select form-select-sm w-150px" data-kt-filter="status">
                                    <option value="">Semua Status</option>
                                    <option value="draft">Draft</option>
                                    <option value="final">Final</option>
                                </select>

                                <!-- Export button -->
                                <div class="dropdown">
                                    <button class="btn btn-light-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-download"></i> Export
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="exportData('excel')">
                                            <i class="fas fa-file-excel text-success"></i> Excel
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="exportData('pdf')">
                                            <i class="fas fa-file-pdf text-danger"></i> PDF
                                        </a></li>
                                    </ul>
                                </div>

                                <!-- Add new report button -->
                                <a href="{{ route('stock-hangtag.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Buat Laporan Baru
                                </a>
                            </div>
                        </div>
                        <!--end::Card toolbar-->
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-row-dashed table-row-gray-600 gy-7" id="kt_table_hangtag">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th class="min-w-125px">Tanggal Laporan</th>
                                        <th class="min-w-100px">Status</th>
                                        <th class="min-w-150px">Dibuat Oleh</th>
                                        <th class="min-w-200px">Keterangan</th>
                                        <th class="min-w-100px">Total Item</th>
                                        <th class="min-w-120px">Total Stock (Gepok)</th>
                                        <th class="min-w-120px">Total Stock (Pcs)</th>
                                        <th class="min-w-100px">Dibuat Pada</th>
                                        <th class="text-end min-w-100px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($headers as $header)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-30px symbol-circle me-3">
                                                        <div class="symbol-label bg-light-primary">
                                                            <i class="fas fa-calendar text-primary"></i>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <span class="text-gray-800 fw-bold">{{ $header->formatted_date }}</span>
                                                        <span class="text-muted fs-7">{{ $header->tanggal_laporan->format('l') }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $header->status_badge_class }} fs-7 fw-bold">
                                                    {{ strtoupper($header->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-25px symbol-circle me-2">
                                                        <div class="symbol-label bg-light-success">
                                                            <i class="fas fa-user text-success fs-8"></i>
                                                        </div>
                                                    </div>
                                                    <span class="text-gray-800">{{ $header->created_by }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $header->keterangan ?: '-' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-info">{{ $header->details->count() }} item</span>
                                            </td>
                                            <td class="text-end">
                                                @php
                                                    $totalGepok = $header->details->sum('stok_akhir_gepok');
                                                @endphp
                                                <span class="fw-bold text-primary">{{ number_format($totalGepok) }}</span>
                                            </td>
                                            <td class="text-end">
                                                @php
                                                    $totalPcs = $header->details->sum('stok_akhir_jumlah');
                                                @endphp
                                                <span class="fw-bold text-success">{{ number_format($totalPcs) }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted fs-7">{{ $header->created_at->format('d/m/Y H:i') }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-light btn-active-light-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('stock-hangtag.show', $header->id) }}">
                                                                <i class="fas fa-eye text-primary"></i> Lihat Detail
                                                            </a>
                                                        </li>
                                                        
                                                        @if ($header->isEditable())
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('stock-hangtag.edit', $header->id) }}">
                                                                    <i class="fas fa-edit text-warning"></i> Edit
                                                                </a>
                                                            </li>
                                                            {{-- <li>
                                                                <form action="{{ route('stock-hangtag.finalize', $header->id) }}" method="POST" style="display: inline;">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Yakin ingin finalisasi laporan ini?')">
                                                                        <i class="fas fa-check text-success"></i> Finalisasi
                                                                    </button>
                                                                </form>
                                                            </li> --}}
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <form action="{{ route('stock-hangtag.destroy', $header->id) }}" method="POST" style="display: inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin hapus laporan ini?')">
                                                                        <i class="fas fa-trash"></i> Hapus
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <span class="dropdown-item-text text-muted">
                                                                    <i class="fas fa-lock"></i> Laporan sudah final
                                                                </span>
                                                            </li>
                                                        @endif

                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="#" onclick="printReport({{ $header->id }})">
                                                                <i class="fas fa-print text-info"></i> Print
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-10">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">Belum ada laporan stock hang tag</h5>
                                                    <p class="text-muted">Buat laporan pertama dengan klik tombol "Buat Laporan Baru"</p>
                                                    <a href="{{ route('stock-hangtag.create') }}" class="btn btn-primary">
                                                        <i class="fas fa-plus"></i> Buat Laporan Baru
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($headers->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-5">
                                <div class="text-muted">
                                    Showing {{ $headers->firstItem() }} to {{ $headers->lastItem() }} of {{ $headers->total() }} results
                                </div>
                                {{ $headers->links() }}
                            </div>
                        @endif
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setupTableFilters();
        });

        function setupTableFilters() {
            // Search filter
            const searchInput = document.querySelector('input[data-kt-filter="search"]');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    filterTable();
                });
            }

            // Status filter
            const statusFilter = document.querySelector('select[data-kt-filter="status"]');
            if (statusFilter) {
                statusFilter.addEventListener('change', function() {
                    filterTable();
                });
            }
        }

        function filterTable() {
            const searchTerm = document.querySelector('input[data-kt-filter="search"]')?.value.toLowerCase() || '';
            const statusFilter = document.querySelector('select[data-kt-filter="status"]')?.value || '';
            
            const rows = document.querySelectorAll('#kt_table_hangtag tbody tr:not(.empty-state)');
            
            rows.forEach(row => {
                const tanggalText = row.cells[0]?.textContent.toLowerCase() || '';
                const statusText = row.cells[1]?.textContent.toLowerCase() || '';
                const keteranganText = row.cells[3]?.textContent.toLowerCase() || '';
                
                const matchesSearch = tanggalText.includes(searchTerm) || 
                                    keteranganText.includes(searchTerm);
                
                const matchesStatus = !statusFilter || statusText.includes(statusFilter);
                
                row.style.display = matchesSearch && matchesStatus ? '' : 'none';
            });
        }

        function exportData(format) {
            const searchParams = new URLSearchParams();
            
            const searchTerm = document.querySelector('input[data-kt-filter="search"]')?.value;
            const statusFilter = document.querySelector('select[data-kt-filter="status"]')?.value;
            
            if (searchTerm) searchParams.append('search', searchTerm);
            if (statusFilter) searchParams.append('status', statusFilter);
            searchParams.append('format', format);
            
            // Redirect to export endpoint
            window.location.href = `/admin/stock-hangtag/export?${searchParams.toString()}`;
        }

        function printReport(id) {
            // Open print view in new window
            const printUrl = `/admin/stock-hangtag/${id}/print`;
            window.open(printUrl, '_blank', 'width=800,height=600');
        }

        // Add some animation to the table
        const rows = document.querySelectorAll('#kt_table_hangtag tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${index * 50}ms`;
            row.classList.add('animate__animated', 'animate__fadeInUp');
        });
    </script>

    <style>
        .animate__fadeInUp {
            animation-duration: 0.5s;
        }
        
        .table tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
            transition: background-color 0.3s ease;
        }

        .badge {
            font-size: 0.75rem;
        }

        .symbol {
            flex-shrink: 0;
        }
    </style>
@endpush