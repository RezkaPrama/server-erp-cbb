@extends('layouts.app')
@section('title')Verifikasi Pembayaran @endsection
@section('subtitle')Daftar Verifikasi Pembayaran @endsection
@section('menuUtama')Crm @endsection
@section('menuItem')Verifikasi Pembayaran @endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    #payment-verification-table {
        width: 100% !important;
    }

    #payment-verification-table th,
    #payment-verification-table td {
        min-width: 70px !important;
        white-space: nowrap !important;
    }

    #payment-verification-table th:nth-child(1),
    #payment-verification-table td:nth-child(1) {
        min-width: 50px !important;
    }

    #payment-verification-table th:nth-child(2),
    #payment-verification-table td:nth-child(2) {
        min-width: 60px !important;
    }

    #payment-verification-table th:nth-child(4),
    #payment-verification-table td:nth-child(4) {
        min-width: 150px !important;
    }

    .dataTables_scrollBody {
        overflow-x: auto !important;
        width: 100% !important;
    }

    .badge-light-success {
        color: #50cd89;
        background-color: #e8fff3;
    }

    .badge-light-warning {
        color: #ffc700;
        background-color: #fff8dd;
    }

    .badge-light-danger {
        color: #f1416c;
        background-color: #fff5f8;
    }

    .badge-light-info {
        color: #7239ea;
        background-color: #f8f5ff;
    }

    .badge-light-secondary {
        color: #7e8299;
        background-color: #f1f1f4;
    }

    .detail-row {
        background-color: #f9f9f9;
    }

    .detail-table {
        font-size: 0.9em;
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
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                    <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari" />
                        </div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Filter-->
                            <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Filter
                            </button>
                            <!--begin::Menu 1-->
                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                                <!--begin::Header-->
                                <div class="px-7 py-5">
                                    <div class="fs-5 text-dark fw-bolder">Filter Options</div>
                                </div>
                                <!--end::Header-->
                                <!--begin::Separator-->
                                <div class="separator border-gray-200"></div>
                                <!--end::Separator-->
                                <!--begin::Content-->
                                <div class="px-7 py-5" data-kt-user-table-filter="form">
                                    <!--begin::Input group-->
                                    <div class="mb-10">
                                        <label class="form-label fs-6 fw-bold">Status:</label>
                                        <select class="form-select form-select-solid fw-bolder" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true" data-kt-user-table-filter="status" data-hide-search="true">
                                            <option></option>
                                            <option value="PENDING">Pending</option>
                                            <option value="VERIFIED">Verified</option>
                                            <option value="REJECTED">Rejected</option>
                                        </select>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="mb-10">
                                        <label class="form-label fs-6 fw-bold">Jenis Pembayaran:</label>
                                        <select class="form-select form-select-solid fw-bolder" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true" data-kt-user-table-filter="payment-type" data-hide-search="true">
                                            <option></option>
                                            <option value="TUNAI">Tunai</option>
                                            <option value="TRANSFER">Transfer</option>
                                            <option value="GIRO">Giro</option>
                                            <option value="MIXED">Campuran</option>
                                        </select>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Actions-->
                                    <div class="d-flex justify-content-end">
                                        <button type="reset" class="btn btn-light btn-active-light-primary fw-bold me-2 px-6" data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">Reset</button>
                                        <button type="submit" class="btn btn-primary fw-bold px-6" data-kt-menu-dismiss="true" data-kt-user-table-filter="filter">Apply</button>
                                    </div>
                                    <!--end::Actions-->
                                </div>
                                <!--end::Content-->
                            </div>
                            <!--end::Menu 1-->
                            <!--end::Filter-->

                            <!--begin::Add new payment-->
                            @can('payment verification.create')
                            <a href="{{ route('payment-verification.create') }}" class="btn btn-sm btn-primary">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"></rect>
                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"></rect>
                                    </svg>
                                </span>
                                Tambah Pembayaran
                            </a>
                            @endcan
                            <!--end::Add new payment-->
                        </div>
                        <!--end::Toolbar-->

                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <div class="card-body py-4">
                    <div class="row mb-6">
                        <div class="col-12">
                            <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                                <span class="svg-icon svg-icon-2tx svg-icon-primary me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48509 15.8404 4.4417 16.984C5.17231 17.8575 6.18314 18.7345 7.446 19.5909C9.56752 21.0295 11.6566 21.912 11.7445 21.9488C11.8258 21.9829 11.9129 22 12.0001 22C12.0872 22 12.1744 21.983 12.2557 21.9488C12.3435 21.912 14.4326 21.0295 16.5541 19.5909C17.8169 18.7345 18.8277 17.8575 19.5584 16.984C20.515 15.8404 21 14.6914 21 13.569V4.93945C21 4.6807 20.8189 4.45258 20.5543 4.37824Z" fill="currentColor" />
                                        <path d="M10.5606 11.3042L9.57283 10.3018C9.28174 10.0065 8.80522 10.0065 8.51412 10.3018C8.22897 10.5912 8.22897 11.0559 8.51412 11.3452L10.4182 13.2773C10.8099 13.6747 11.451 13.6747 11.8427 13.2773L15.4859 9.58051C15.771 9.29117 15.771 8.82648 15.4859 8.53714C15.1948 8.24176 14.7183 8.24176 14.4272 8.53714L11.7002 11.3042C11.3869 11.6221 10.874 11.6221 10.5606 11.3042Z" fill="currentColor" />
                                    </svg>
                                </span>
                                <div class="d-flex flex-stack flex-grow-1">
                                    <div class="fw-bold">
                                        <h4 class="text-gray-900 fw-bolder">Total Pembayaran: <span id="total-payment-amount" class="text-primary"></span></h4>
                                        <div class="fs-6 text-gray-700">Semua pembayaran yang tercatat dalam sistem.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table class="table table-striped table-row-bordered table-responsive gy-5 gs-7" id="payment-verification-table">
                        <thead>
                            <tr class="fw-bold fs-6 text-gray-800">
                                <th>No</th>
                                <th>Expand</th>
                                <th>Aksi</th>
                                <th>No Bayar</th>
                                <th>Tanggal</th>
                                <th>Customer</th>
                                <th>Cabang</th>
                                <th>Faktur</th>
                                <th>Jenis Pembayaran</th>
                                <th>Tunai</th>
                                <th>Transfer</th>
                                <th>Giro</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Bukti</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>

<!-- Modal Detail Invoice -->
<div class="modal fade" id="invoiceDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Invoice Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Piutang</th>
                                <th>No Penjualan</th>
                                <th>Tanggal Faktur</th>
                                <th>Customer</th>
                                <th>Cabang</th>
                                <th>Total Piutang</th>
                                <th>Sisa Piutang</th>
                                <th>Jumlah Bayar</th>
                            </tr>
                        </thead>
                        <tbody id="invoice-detail-tbody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // Initialize DataTable
        "use strict";

        var KTDatatablesButtons = function() {
            // Shared variables
            var table;
            var datatable;

            const initDatatable = function() {
                datatable = $('#payment-verification-table').DataTable({
                    processing: true,
                    serverSide: true,
                    scrollX: true,
                    ajax: "{{ route('payment-verification.index') }}",
                    columnDefs: [
                        {
                            targets: 0,
                            width: '50px'
                        },
                        {
                            targets: '_all',
                            width: '120px'
                        }
                    ],
                    columns: [
                        {
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'expand_details',
                            name: 'expand_details',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'no_bayar',
                            name: 'no_bayar',
                            className: 'text-center'
                        },
                        {
                            data: 'tanggal_formatted',
                            name: 'tgl_bayar',
                            className: 'text-center'
                        },
                        {
                            data: 'nama_pelanggan',
                            name: 'nama_pelanggan',
                            className: 'text-center'
                        },
                        {
                            data: 'cabang',
                            name: 'cabang',
                            className: 'text-center'
                        },
                        {
                            data: 'invoice_summary',
                            name: 'invoice_summary',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        },
                        {
                            data: 'payment_type',
                            name: 'jenis_pembayaran',
                            className: 'text-center'
                        },
                        {
                            data: 'tunai_rupiah',
                            name: 'tunai',
                            className: 'text-end'
                        },
                        {
                            data: 'transfer_rupiah',
                            name: 'transfer',
                            className: 'text-end'
                        },
                        {
                            data: 'giro_rupiah',
                            name: 'jml_giro',
                            className: 'text-end'
                        },
                        {
                            data: 'total_rupiah',
                            name: 'total',
                            className: 'text-end'
                        },
                        {
                            data: 'status_posting',
                            name: 'status_posting',
                            className: 'text-center'
                        },
                        {
                            data: 'bukti',
                            name: 'bukti_transfer',
                            orderable: false,
                            searchable: false,
                            className: 'text-center'
                        }
                    ],
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                    drawCallback: function(settings) {
                        // Akses data total_payments dari response dan tampilkan ke elemen dengan ID total-payment-amount
                        if (settings.json && settings.json.total_payments) {
                            $('#total-payment-amount').text(settings.json.total_payments);
                        }
                    }
                });

                datatable.on('draw', function() {
                    KTMenu.createInstances();
                    handleExpandDetails();
                });
            }

            // Handle expand details functionality
            const handleExpandDetails = function() {
                document.querySelectorAll('.expand-details').forEach(function(button) {
                    button.addEventListener('click', function() {
                        const noBayar = this.getAttribute('data-no-bayar');
                        const icon = this.querySelector('i');
                        
                        // Check if details are already expanded
                        const nextRow = this.closest('tr').nextElementSibling;
                        if (nextRow && nextRow.classList.contains('detail-row')) {
                            // Collapse
                            nextRow.remove();
                            icon.className = 'fas fa-plus';
                            return;
                        }
                        
                        // Show loading
                        icon.className = 'fas fa-spinner fa-spin';
                        
                        // Expand - fetch details
                        fetch("{{ route('payment-verification.getPaymentDetails', '') }}/" + encodeURIComponent(noBayar))
                            .then(response => response.json())
                            .then(data => {
                                // Create detail row
                                const currentRow = this.closest('tr');
                                const newRow = document.createElement('tr');
                                newRow.className = 'detail-row';
                                
                                let detailHtml = '<td colspan="15">';
                                detailHtml += '<div class="p-4">';
                                detailHtml += '<h6 class="fw-bold mb-3">Detail Invoice Pembayaran:</h6>';
                                
                                if (data.length === 0) {
                                    detailHtml += '<div class="alert alert-info">Tidak ada detail pembayaran ditemukan.</div>';
                                } else {
                                    detailHtml += '<div class="table-responsive">';
                                    detailHtml += '<table class="table table-sm detail-table table-striped">';
                                    detailHtml += '<thead class="table-dark"><tr>';
                                    detailHtml += '<th>No Faktur</th>';
                                    detailHtml += '<th>Kode Pelanggan</th>';
                                    detailHtml += '<th>Nama Pelanggan</th>';
                                    detailHtml += '<th>Cabang</th>';
                                    detailHtml += '<th>Tanggal Faktur</th>';
                                    detailHtml += '<th>Total Piutang</th>';
                                    detailHtml += '<th>Piutang Fisik</th>';
                                    detailHtml += '<th>Sisa Piutang</th>';
                                    detailHtml += '<th>Jumlah Bayar</th>';
                                    detailHtml += '<th>Status Faktur</th>';
                                    detailHtml += '</tr></thead><tbody>';
                                    
                                    data.forEach(function(detail) {
                                        detailHtml += '<tr>';
                                        detailHtml += '<td><strong>' + (detail.no_faktur || '-') + '</strong></td>';
                                        detailHtml += '<td>' + (detail.kode_pelanggan || '-') + '</td>';
                                        detailHtml += '<td>' + (detail.nama_pelanggan || '-') + '</td>';
                                        detailHtml += '<td>' + (detail.cabang || '-') + '</td>';
                                        detailHtml += '<td>' + (detail.tgl_faktur_formatted || '-') + '</td>';
                                        detailHtml += '<td class="text-end">' + (detail.total_piutang_rupiah || '-') + '</td>';
                                        detailHtml += '<td class="text-end">' + (detail.piutang_fisik_rupiah || '-') + '</td>';
                                        detailHtml += '<td class="text-end">' + (detail.sisa_piutang_rupiah || '-') + '</td>';
                                        detailHtml += '<td class="text-end"><strong>' + (detail.jumlah_bayar_rupiah || '-') + '</strong></td>';
                                        
                                        // Status badge
                                        let statusClass = 'bg-secondary';
                                        if (detail.status_faktur === 'LUNAS') {
                                            statusClass = 'bg-success';
                                        } else if (detail.status_faktur === 'BELUM LUNAS') {
                                            statusClass = 'bg-warning';
                                        }
                                        detailHtml += '<td><span class="badge ' + statusClass + '">' + (detail.status_faktur || '-') + '</span></td>';
                                        detailHtml += '</tr>';
                                    });
                                    
                                    detailHtml += '</tbody></table></div>';
                                }
                                
                                detailHtml += '</div></td>';
                                newRow.innerHTML = detailHtml;
                                
                                // Insert after current row
                                currentRow.insertAdjacentElement('afterend', newRow);
                                
                                // Change icon to minus
                                icon.className = 'fas fa-minus';
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                icon.className = 'fas fa-plus';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Gagal mengambil detail pembayaran'
                                });
                            });
                    });
                });
            }

            // Search Datatable
            const handleSearchDatatable = () => {
                const filterSearch = document.querySelector('[data-kt-filter="search"]');
                filterSearch.addEventListener('keyup', function(e) {
                    datatable.search(e.target.value).draw();
                });
            }

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#payment-verification-table');

                    if (!table) {
                        return;
                    }

                    initDatatable();
                    handleSearchDatatable();
                    handleExpandDetails();
                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function() {
            KTDatatablesButtons.init();
        });

        // Handle filter button
        const filterButton = document.querySelector('[data-kt-user-table-filter="filter"]');
        if (filterButton) {
            filterButton.addEventListener('click', function() {
                const statusFilter = document.querySelector('[data-kt-user-table-filter="status"]').value;
                const paymentTypeFilter = document.querySelector('[data-kt-user-table-filter="payment-type"]').value;
                
                // Add custom filtering logic here if needed
                datatable.ajax.reload();
            });
        }

        // Handle filter reset
        const resetButton = document.querySelector('[data-kt-user-table-filter="reset"]');
        if (resetButton) {
            resetButton.addEventListener('click', function() {
                document.querySelector('[data-kt-user-table-filter="status"]').value = '';
                document.querySelector('[data-kt-user-table-filter="payment-type"]').value = '';
                datatable.ajax.reload();
            });
        }
    });
</script>
@endpush