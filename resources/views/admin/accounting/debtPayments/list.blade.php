```php
@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')List Pembayaran Hutang @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')List Pembayaran Hutang @endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    #dataTable {
        width: 100% !important;
    }

    #dataTable th,
    #dataTable td {
        min-width: 70px !important;
        white-space: nowrap !important;
    }

    /* Specific columns that need different widths */
    #dataTable th:nth-child(1),
    #dataTable td:nth-child(1) {
        min-width: 50px !important;
    }

    #dataTable th:nth-child(2),
    #dataTable td:nth-child(2) {
        min-width: 60px !important;
    }

    /* For larger columns like supplier name */
    #dataTable th:nth-child(4),
    #dataTable td:nth-child(4) {
        min-width: 150px !important;
    }

    /* Ensure horizontal scrolling container is wide enough */
    .dataTables_scrollBody {
        overflow-x: auto !important;
        width: 100% !important;
    }

    .filter-section {
        margin-bottom: 20px;
        padding: 15px;
        border-radius: 5px;
        background-color: #f8f9fa;
    }

    .total-info {
        background-color: #f1f8ff;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .card-summary {
        transition: all 0.3s ease;
    }

    .card-summary:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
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
                            <!--begin::Export-->
                            <div class="dropdown me-2">
                                <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-download fs-5 me-1"></i>Export
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a href="#" id="exportExcel" class="dropdown-item">Export Excel</a></li>
                                    <li><a href="#" id="printReport" class="dropdown-item">Cetak Laporan</a></li>
                                </ul>
                            </div>
                            <!--end::Export-->

                            <!--begin::Reset-->
                            <button type="button" id="resetFilter" class="btn btn-sm btn-light me-2">
                                <i class="bi bi-arrow-counterclockwise fs-5 me-1"></i>Reset
                            </button>
                            <!--end::Reset-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!-- Begin::Filter Section -->
                <div class="card-body pt-0 pb-3">
                    <div class="filter-section">
                        <form id="filterForm" class="row g-3">
                            <div class="col-md-3">
                                <label for="supplier_id" class="form-label fw-bold">Supplier</label>
                                <select class="form-select form-select-solid" data-control="select2" id="supplier_id" name="supplier_id">
                                    <option value="">Semua Supplier</option>
                                    @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="payment_method" class="form-label fw-bold">Metode Pembayaran</label>
                                <select class="form-select form-select-solid" data-control="select2" id="payment_method" name="payment_method">
                                    <option value="">Semua Metode</option>
                                    @foreach($paymentMethods as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label fw-bold">Tanggal Mulai</label>
                                <input type="date" class="form-control form-control-solid" id="start_date" name="start_date">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label fw-bold">Tanggal Akhir</label>
                                <input type="date" class="form-control form-control-solid" id="end_date" name="end_date">
                            </div>
                            <div class="col-12 mt-5">
                                <button type="button" id="filterButton" class="btn btn-primary">
                                    <i class="bi bi-search me-1"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- End::Filter Section -->

                <!-- Begin::Summary Cards -->
                <div class="card-body py-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center bg-light-warning rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-warning me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"></path>
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-gray-800 text-hover-primary fs-6">Total Pembayaran</a>
                                    <span class="text-muted fw-bold d-block amount" id="totalPayment">Rp 0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center bg-light-success rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-success me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"></path>
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-gray-800 text-hover-primary fs-6">Total Biaya Admin</a>
                                    <span class="text-muted fw-bold d-block amount" id="totalAdminFee">Rp 0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center bg-light-info rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-info me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"></path>
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-gray-800 text-hover-primary fs-6">Total Keseluruhan</a>
                                    <span class="text-muted fw-bold d-block amount" id="totalOverall">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End::Summary Cards -->

                <div class="card-body py-4">
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                                    <th class="text-center">#</th>
                                    <th class="text-center">Tanggal Bayar</th>
                                    <th class="text-center">Kode Bayar</th>
                                    <th class="text-center">Vendor</th>
                                    <th class="text-center">Metode</th>
                                    <th class="text-center">No. Referensi</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Biaya Admin</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded by DataTables -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>

@endsection

@push('scripts')
<script>
    const getPrint = "{{ route('list-bayar-hutang.print') }}";
    const getExport = "{{ route('list-bayar-hutang.export') }}";

</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const select2Elements = document.querySelectorAll('[data-control="select2"]');

        // Set default dates (current month)
        const now = new Date();
        const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
        const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);

        document.getElementById('start_date').value = firstDay.toISOString().slice(0, 10);
        document.getElementById('end_date').value = lastDay.toISOString().slice(0, 10);

        // Initialize DataTable
        // Note: This example assumes you're using DataTables.js which has its own vanilla JS API
        let tableElement = document.getElementById('dataTable');
        let table = new DataTable(tableElement, {
            processing: true
            , serverSide: true
            , scrollX: true
            , ajax: {
                url: "{{ route('list-bayar-hutang.index') }}"
                , data: function(d) {
                    d.supplier_id = document.getElementById('supplier_id').value;
                    d.payment_method = document.getElementById('payment_method').value;
                    d.start_date = document.getElementById('start_date').value;
                    d.end_date = document.getElementById('end_date').value;
                }
            }
            , columns: [{
                    data: null
                    , name: 'DT_RowIndex'
                    , orderable: false
                    , searchable: false
                    , className: 'text-center'
                    , render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                }
                , {
                    data: 'payment_date_formatted'
                    , name: 'payment_date'
                    , className: 'text-center'
                }
                , {
                    data: 'payment_code'
                    , name: 'payment_code'
                    , className: 'text-center'
                }
                , {
                    data: 'supplier_name'
                    , name: 'supplier_name'
                    , className: 'text-center'
                }
                , {
                    data: 'payment_method'
                    , name: 'payment_method'
                    , className: 'text-center'
                }
                , {
                    data: 'reference_no'
                    , name: 'reference_no'
                    , className: 'text-center'
                }
                , {
                    data: 'amount_formatted'
                    , name: 'amount'
                    , className: 'text-center'
                }
                , {
                    data: 'admin_fee_formatted'
                    , name: 'admin_fee'
                    , className: 'text-center'
                }
                , {
                    data: 'total_payment_formatted'
                    , name: 'total_payment'
                    , className: 'text-center'
                }
                , {
                    data: 'debt_status'
                    , name: 'debt_status'
                    , className: 'text-center'
                }
                , {
                    data: 'action'
                    , name: 'action'
                    , orderable: false
                    , searchable: false
                    , className: 'text-center'
                }
            ]
            , order: [
                [1, 'desc']
            ]
            , language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            }
            , drawCallback: function(settings) {
                // Update summary cards with total values
                var api = this.api();
                var json = api.ajax.json();
                if (json) {
                    document.getElementById('totalPayment').textContent = json.total_payment;
                    document.getElementById('totalAdminFee').textContent = json.total_admin_fee;
                    document.getElementById('totalOverall').textContent = json.total_overall;
                }

                // Initialize any tooltips or popovers
                // Bootstrap 5 tooltips initialization (if using Bootstrap)
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });

                // Reinitialize any dynamic menus
                if (typeof KTMenu !== 'undefined' && KTMenu.createInstances) {
                    KTMenu.createInstances();
                }
            }
        });

        // Search functionality for DataTable
        const handleSearchDatatable = () => {
            const filterSearch = document.querySelector('[data-kt-filter="search"]');
            if (filterSearch) {
                filterSearch.addEventListener('keyup', function(e) {
                    table.search(e.target.value).draw();
                });
            }
        }
        handleSearchDatatable();

        // Handle Filter Button Click
        const filterButton = document.getElementById('filterButton');
        if (filterButton) {
            filterButton.addEventListener('click', function() {
                table.draw();
            });
        }

        // Handle Reset Filter Click
        const resetFilter = document.getElementById('resetFilter');
        if (resetFilter) {
            resetFilter.addEventListener('click', function(e) {
                e.preventDefault();

                // Reset supplier dropdown
                const supplierSelect = document.getElementById('supplier_id');
                if (supplierSelect) {
                    supplierSelect.value = '';
                    // If using a custom select component, you may need to trigger a custom event
                    // or use its API to reset the visual representation
                }

                // Reset payment method dropdown
                const paymentMethodSelect = document.getElementById('payment_method');
                if (paymentMethodSelect) {
                    paymentMethodSelect.value = '';
                    // If using a custom select component, you may need to trigger a custom event
                    // or use its API to reset the visual representation
                }

                // Reset to current month
                document.getElementById('start_date').value = firstDay.toISOString().slice(0, 10);
                document.getElementById('end_date').value = lastDay.toISOString().slice(0, 10);

                table.draw();
            });
        }

        // Handle Print Report Click
        const printReport = document.getElementById('printReport');
        if (printReport) {
            printReport.addEventListener('click', function(e) {
                e.preventDefault();

                const supplier_id = document.getElementById('supplier_id').value || '';
                const payment_method = document.getElementById('payment_method').value || '';
                const start_date = document.getElementById('start_date').value || '';
                const end_date = document.getElementById('end_date').value || '';

                const params = new URLSearchParams();
                if (supplier_id) params.append('supplier_id', supplier_id);
                if (payment_method) params.append('payment_method', payment_method);
                if (start_date) params.append('start_date', start_date);
                if (end_date) params.append('end_date', end_date);

                const queryString = params.toString();
                const url = getPrint + (queryString ? '?' + queryString : '');

                window.open(url, '_blank');
            });
        }

        // Handle Export Excel Click
        const exportExcel = document.getElementById('exportExcel');
        if (exportExcel) {
            exportExcel.addEventListener('click', function(e) {
                e.preventDefault();

                const supplier_id = document.getElementById('supplier_id').value || '';
                const payment_method = document.getElementById('payment_method').value || '';
                const start_date = document.getElementById('start_date').value || '';
                const end_date = document.getElementById('end_date').value || '';

                const params = new URLSearchParams();
                if (supplier_id) params.append('supplier_id', supplier_id);
                if (payment_method) params.append('payment_method', payment_method);
                if (start_date) params.append('start_date', start_date);
                if (end_date) params.append('end_date', end_date);

                const queryString = params.toString();
                const url = getExport + (queryString ? '?' + queryString : '');

                window.location.href = url;
            });
        }
    });
</script>
@endpush
