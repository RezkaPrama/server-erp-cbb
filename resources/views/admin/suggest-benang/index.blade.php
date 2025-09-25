@extends('layouts.app')
@section('title')Rekomendasi Artikel @endsection
@section('subtitle')Rekomendasi Artikel berdasarkan Stock Bahan Baku @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Rekomendasi Artikel @endsection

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
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Card-->
            <div class="card shadow-lg">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                        rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path
                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <input type="text" id="kt_filter_search"
                                class="form-control form-control-solid w-250px ps-15" placeholder="Cari benang..." />
                        </div>
                    </div>
                    <!--end::Card title-->
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <a href="{{ route('suggest-benang.suggestions') }}" class="btn btn-success">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                Saran Artikel
                            </a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    @if ($tanggalLaporan)
                        <!--begin::Alert-->
                        <div class="alert alert-primary d-flex align-items-center p-5 mb-10">
                            <span class="svg-icon svg-icon-2hx svg-icon-primary me-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <div class="d-flex flex-column">
                                <h5 class="mb-1">Stock Benang Per
                                    {{ \Carbon\Carbon::parse($tanggalLaporan)->format('d F Y') }}</h5>
                                <span>Data stock benang berdasarkan laporan terakhir yang telah final</span>
                            </div>
                        </div>
                        <!--end::Alert-->

                        <!--begin::Table-->
                        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_stock_benang">
                            <!--begin::Table head-->
                            <thead class="thead-dark sticky-top" style="position: sticky; top: 0; z-index: 10;">
                        {{-- <div class="table-responsive" style="max-height: 600px; overflow-y: auto;"> --}}
                            {{-- <table class="table table-striped table-row-dashed table-row-gray-600 gy-7"> --}}
                                <!-- Ubah thead untuk sticky header -->
                                {{-- <thead class="bg-light sticky-top" style="position: sticky; top: 0; z-index: 10;"> --}}
                                    {{-- <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600"> --}}
                                    <tr class="text-start text-white fw-bolder fs-7 text-uppercase gs-0">
                                        <th class="min-w-125px">Jenis Benang</th>
                                        <th class="min-w-125px">Warna</th>
                                        <th class="min-w-125px">Supplier</th>
                                        <th class="min-w-100px">Stock (Cones)</th>
                                        <th class="min-w-100px">Stock (Kg)</th>
                                        <th class="min-w-100px">Min Stock</th>
                                        <th class="text-end min-w-100px">Actions</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-bold">
                                    @foreach ($stockBenang as $stock)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span
                                                        class="text-gray-800 fw-bolder text-hover-primary mb-1">{{ $stock->jenis_benang }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-info fs-7 fw-bold">{{ $stock->warna }}</span>
                                            </td>
                                            <td>{{ $stock->supplier }}</td>
                                            <td>
                                                <span
                                                    class="text-dark fw-bolder d-block fs-5">{{ number_format($stock->stok_akhir_cones, 0) }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="text-dark fw-bolder d-block fs-5">{{ number_format($stock->stok_akhir_kg, 2) }}</span>
                                            </td>
                                            <td>
                                                @if ($stock->min_stock)
                                                    <span class="text-muted">{{ number_format($stock->min_stock, 2) }}
                                                        kg</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-light btn-active-light-primary"
                                                    onclick="showArtikelSuggestions({{ $stock->benang_id }})">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z"
                                                                fill="currentColor" />
                                                            <path opacity="0.3"
                                                                d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z"
                                                                fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                    Lihat Saran
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <!--end::Table body-->
                            </table>
                        </div>
                        <!--end::Table-->
                    @else
                        <!--begin::Empty state-->
                        <div class="d-flex flex-column flex-center">
                            <img src="{{ asset('assets/media/illustrations/sigma-1/5.png') }}" class="mw-300px">
                            <div class="fs-1 fw-bolder text-dark mb-4">{{ $message ?? 'Tidak ada data stock' }}</div>
                            <div class="fs-6">Pastikan sudah ada laporan stock benang yang berstatus final</div>
                        </div>
                        <!--end::Empty state-->
                    @endif
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->

    <!--begin::Modal - Artikel Suggestions-->
    <div class="modal fade" id="kt_modal_artikel_suggestions" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <div class="modal-content">
                <div class="modal-header" id="kt_modal_artikel_suggestions_header">
                    <h2 class="fw-bolder">Saran Artikel</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <div id="artikel-suggestions-content">
                        <div class="d-flex align-items-center justify-content-center py-10">
                            <span class="spinner-border spinner-border-lg align-middle ms-2"></span>
                            <span class="ms-3">Memuat saran artikel...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Modal-->
 </div>



@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#kt_table_stock_benang').DataTable({
                "language": {
                    "lengthMenu": "Show _MENU_",
                    "search": "Cari:",
                    "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                    "infoEmpty": "Menampilkan 0 hingga 0 dari 0 entri",
                    "infoFiltered": "(disaring dari total _MAX_ entri)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    },
                    "emptyTable": "Tidak ada data yang tersedia"
                },
                "dom": "<'row'" +
                    "<'col-sm-6 d-flex align-items-center justify-conten-start'l>" +
                    "<'col-sm-6 d-flex align-items-center justify-content-end'f>" +
                    ">" +
                    "<'table-responsive'tr>" +
                    "<'row'" +
                    "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
                    "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
                    ">",
                "searching": false,
                "lengthChange": false,
                "pageLength": 25,
                "ordering": true,
                "order": [
                    [4, "desc"]
                ], // Sort by stock kg descending
                "info": true,
                "autoWidth": false,
                "responsive": true
            });

            // Custom search
            $('#kt_filter_search').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Modal close event
            $('#kt_modal_artikel_suggestions').on('hidden.bs.modal', function() {
                $('#artikel-suggestions-content').html(`
            <div class="d-flex align-items-center justify-content-center py-10">
                <span class="spinner-border spinner-border-lg align-middle ms-2"></span>
                <span class="ms-3">Memuat saran artikel...</span>
            </div>
        `);
            });
        });

        function showArtikelSuggestions(benangId) {
            // console.log('Showing suggestions for benang ID:', benangId);

            // Show modal
            $('#kt_modal_artikel_suggestions').modal('show');

            // Reset content to loading state
            $('#artikel-suggestions-content').html(`
        <div class="d-flex align-items-center justify-content-center py-10">
            <span class="spinner-border spinner-border-lg align-middle ms-2"></span>
            <span class="ms-3">Memuat saran artikel...</span>
        </div>
    `);

            $.ajax({
                url: `{{ route('suggest-benang.suggest-artikel', '') }}/${benangId}`,
                type: 'GET',
                dataType: 'json',
                timeout: 30000, // 30 second timeout
                success: function(response) {
                    // console.log('Response received:', response);

                    let content = `
                <div class="mb-8">
                    <h4 class="fw-bolder text-gray-800 mb-3">${response.benang.jenis_benang} - ${response.benang.warna}</h4>
                    <div class="row g-6 g-xl-9 mb-6">
                        <div class="col-sm-6">
                            <div class="card card-flush h-100 bg-light-primary">
                                <div class="card-body d-flex flex-column justify-content-between text-center">
                                    <div class="fw-bolder text-gray-800 fs-6 mb-2">Stock Tersedia</div>
                                    <div class="text-primary fs-2 fw-bolder">${parseFloat(response.benang.stock_kg).toLocaleString('id-ID', {minimumFractionDigits: 2})} kg</div>
                                    <div class="text-muted fs-7">${parseInt(response.benang.stock_cones).toLocaleString('id-ID')} cones</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card card-flush h-100 bg-light-info">
                                <div class="card-body d-flex flex-column justify-content-between text-center">
                                    <div class="fw-bolder text-gray-800 fs-6 mb-2">Supplier</div>
                                    <div class="text-gray-800 fs-4 fw-bolder">${response.benang.supplier}</div>
                                    <div class="text-muted fs-7">Vendor</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                    if (response.artikel_suggestions && response.artikel_suggestions.length > 0) {
                        content += `
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bolder text-gray-800 mb-0">Artikel yang Bisa Diproduksi</h5>
                            <span class="badge badge-light-success fs-6">${response.total_suggestions} artikel</span>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-row-dashed table-row-gray-300 gy-4">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 border-bottom border-gray-200">
                                        <th class="min-w-150px">Artikel Code</th>
                                        <th class="min-w-100px">Brand</th>
                                        <th class="min-w-100px">Warna</th>
                                    </tr>
                                </thead>
                                <tbody>
                `;

                        response.artikel_suggestions.forEach(function(artikel, index) {
                            let badgeClass = 'badge-light-primary';
                            if (index % 3 === 1) badgeClass = 'badge-light-success';
                            if (index % 3 === 2) badgeClass = 'badge-light-info';

                            content += `
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-gray-800 fw-bolder fs-6 mb-1">${artikel.artikel_code}</span>
                                    ${artikel.kebutuhan_default ? '<span class="text-muted fs-7">Default: ' + artikel.kebutuhan_default + '</span>' : ''}
                                </div>
                            </td>
                            <td>
                                <span class="badge ${badgeClass} fs-7 fw-bold">${artikel.brand.toUpperCase()}</span>
                            </td>
                            <td>
                                <span class="text-muted fs-7">${artikel.template_warna || '-'}</span>
                            </td>
                        </tr>
                    `;
                        });

                        content += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;

                        // Tambahkan summary by brand jika ada multiple brands
                        if (response.suggestions_by_brand && Object.keys(response.suggestions_by_brand).length >
                            1) {
                            content += `
                        <div class="border-top pt-6">
                            <h6 class="fw-bolder text-gray-800 mb-4">Ringkasan per Brand</h6>
                            <div class="row g-3">
                    `;

                            Object.keys(response.suggestions_by_brand).forEach(function(brand) {
                                const count = response.suggestions_by_brand[brand].length;
                                content += `
                            <div class="col-md-4">
                                <div class="card card-flush bg-light-primary">
                                    <div class="card-body text-center py-4">
                                        <div class="text-primary fs-6 fw-bolder">${brand.toUpperCase()}</div>
                                        <div class="text-gray-800 fs-4 fw-bolder">${count}</div>
                                        <div class="text-muted fs-7">artikel</div>
                                    </div>
                                </div>
                            </div>
                        `;
                            });

                            content += `
                            </div>
                        </div>
                    `;
                        }
                    } else {
                        content += `
                    <div class="text-center py-10">
                        <span class="svg-icon svg-icon-5x svg-icon-muted mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 8H4V6C4 4.89543 4.89543 4 6 4H18C19.1046 4 20 4.89543 20 6V8Z" fill="currentColor"/>
                                <path opacity="0.3" d="M22 10V20C22 21.1046 21.1046 22 20 22H4C2.89543 22 2 21.1046 2 20V10C2 8.89543 2.89543 8 4 8H20C21.1046 8 22 8.89543 22 10Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <div class="fs-4 fw-bolder text-gray-800 mb-4">Tidak Ada Saran Artikel</div>
                        <p class="text-muted fs-6 mb-4">Tidak ada artikel yang bisa diproduksi dengan benang ini berdasarkan template yang tersedia.</p>
                        <div class="text-start bg-light-warning p-4 rounded">
                            <div class="fs-7 text-gray-700">
                                <strong>Kemungkinan penyebab:</strong><br>
                                • Stock benang tidak mencukupi untuk artikel manapun<br>
                                • Tidak ada template yang cocok dengan jenis/warna benang ini<br>
                                • Template belum diaktifkan untuk benang ini
                            </div>
                        </div>
                    </div>
                `;
                    }

                    $('#artikel-suggestions-content').html(content);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });

                    let errorMsg = 'Terjadi kesalahan saat mengambil data';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    } else if (status === 'timeout') {
                        errorMsg = 'Request timeout - server membutuhkan waktu terlalu lama';
                    } else if (xhr.status === 404) {
                        errorMsg = 'Endpoint tidak ditemukan (404)';
                    } else if (xhr.status === 500) {
                        errorMsg = 'Server error (500) - periksa log Laravel';
                    }

                    $('#artikel-suggestions-content').html(`
                <div class="text-center py-10">
                    <span class="svg-icon svg-icon-5x svg-icon-danger mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 7C12.8284 7 13.5 6.32843 13.5 5.5C13.5 4.67157 12.8284 4 12 4C11.1716 4 10.5 4.67157 10.5 5.5C10.5 6.32843 11.1716 7 12 7Z" fill="currentColor"/>
                            <path d="M12 20C12.8284 20 13.5 19.3284 13.5 18.5C13.5 17.6716 12.8284 17 12 17C11.1716 17 10.5 17.6716 10.5 18.5C10.5 19.3284 11.1716 20 12 20Z" fill="currentColor"/>
                            <path d="M12 13.5C12.8284 13.5 13.5 12.8284 13.5 12C13.5 11.1716 12.8284 10.5 12 10.5C11.1716 10.5 10.5 11.1716 10.5 12C10.5 12.8284 11.1716 13.5 12 13.5Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <div class="fs-4 fw-bolder text-danger mb-4">Error</div>
                    <p class="text-muted mb-4">${errorMsg}</p>
                    <div class="text-start bg-light-danger p-4 rounded">
                        <div class="fs-7 text-gray-700">
                            <strong>Detail Error:</strong><br>
                            Status: ${xhr.status}<br>
                            Message: ${error}<br>
                            ${xhr.responseText ? 'Response: ' + xhr.responseText.substring(0, 200) + '...' : ''}
                        </div>
                    </div>
                </div>
            `);
                }
            });
        }

        // Function untuk reload table jika diperlukan
        function refreshStockTable() {
            if ($.fn.DataTable.isDataTable('#kt_table_stock_benang')) {
                $('#kt_table_stock_benang').DataTable().ajax.reload();
            } else {
                location.reload();
            }
        }

        // Function untuk export suggestions
        function exportSuggestions(benangId) {
            window.open(`{{ route('suggest-benang.suggest-artikel', '') }}/${benangId}?export=true`, '_blank');
        }
    </script>
@endpush
