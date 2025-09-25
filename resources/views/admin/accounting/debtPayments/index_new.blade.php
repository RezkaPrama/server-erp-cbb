@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Daftar Hutang @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Daftar Hutang @endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    #debt-payments-table {
        width: 100% !important;
    }

    #debt-payments-table th,
    #debt-payments-table td {
        min-width: 70px !important;
        white-space: nowrap !important;
    }

    /* Specific columns that need different widths */
    #debt-payments-table th:nth-child(1),
    #debt-payments-table td:nth-child(1) {
        min-width: 50px !important;
    }

    #debt-payments-table th:nth-child(2),
    #debt-payments-table td:nth-child(2) {
        min-width: 60px !important;
    }

    /* For larger columns like customer name */
    #debt-payments-table th:nth-child(4),
    #debt-payments-table td:nth-child(4) {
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
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        border: 1px solid #e3f2fd;
    }

    /* Style for reference link */
    .reference-link {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .reference-link:hover {
        color: #0a58ca;
        text-decoration: underline;
    }

    /* Tooltip for reference links */
    .reference-link[title] {
        position: relative;
        cursor: pointer;
    }

    .debt-summary-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .summary-item {
        text-align: center;
        padding: 10px;
    }

    .summary-value {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .summary-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    /* Column selector styles */
    .column-selector-section {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
    }

    .column-checkbox-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 10px;
        margin-top: 10px;
    }

    .column-checkbox-item {
        display: flex;
        align-items: center;
        padding: 5px;
    }

    .column-checkbox-item input[type="checkbox"] {
        margin-right: 8px;
        transform: scale(1.1);
    }

    .column-selector-actions {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #dee2e6;
    }

    .btn-toggle-columns {
        margin-bottom: 10px;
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
                            <!--begin::Column selector button-->
                            {{-- <button type="button" class="btn btn-sm btn-light-primary me-3 btn-toggle-columns">
                                <i class="bi bi-columns-gap"></i>
                                Pilih Kolom
                            </button> --}}

                            <button type="button" class="btn btn-sm btn-light-primary me-3 btn-toggle-columns" >
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                Pilih Kolom
                            </button>
                            <!--end::Column selector button-->
                            <!--begin::Add debt-->
                            @can('debt.create')
                                <a href="{{ route('debts.create') }}" class="btn btn-sm btn-primary">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"></rect>
                                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"></rect>
                                        </svg>
                                    </span>
                                    Tambah Hutang
                                </a>
                            @endcan
                            <!--end::Add debt-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!-- Begin::Column Selector Section -->
                <div class="card-body pt-0 pb-3">
                    <div class="column-selector-section" id="column-selector" style="display: none;">
                        <h6 class="mb-3">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="currentColor"/>
                                </svg>
                            </span>
                            Pilih Kolom yang Ingin Ditampilkan
                        </h6>
                        <div class="column-checkbox-group">
                            @foreach($availableColumns as $key => $label)
                                <div class="column-checkbox-item">
                                    <input type="checkbox" 
                                           id="col_{{ $key }}" 
                                           class="column-checkbox" 
                                           data-column="{{ $key }}" 
                                           checked>
                                    <label for="col_{{ $key }}" class="form-label mb-0">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="column-selector-actions">
                            <button type="button" class="btn btn-sm btn-success" id="btn-select-all">
                                <i class="bi bi-check-all"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-sm btn-warning" id="btn-deselect-all">
                                <i class="bi bi-x-square"></i> Hapus Semua
                            </button>
                            <button type="button" class="btn btn-sm btn-primary ms-3" id="btn-apply-columns">
                                <i class="bi bi-check-lg"></i> Terapkan
                            </button>
                        </div>
                    </div>
                </div>
                <!-- End::Column Selector Section -->

                <!-- Begin::Filter Section -->
                <div class="card-body pt-0 pb-3">
                    <div class="filter-section">
                        <form id="filter-form" class="row g-3">
                            <div class="col-md-3">
                                <label for="supplier_id" class="form-label">Supplier</label>
                                <select class="form-select form-select-solid" data-control="select2" id="supplier_id" name="supplier_id">
                                    <option value="">Semua Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select form-select-solid" data-control="select2" id="status" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="unpaid">Belum Dibayar</option>
                                    <option value="partial">Sebagian</option>
                                    <option value="paid">Lunas</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control form-control-solid" id="start_date" name="start_date">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control form-control-solid" id="end_date" name="end_date">
                            </div>
                            <div class="col-12 mt-3">
                                <button type="button" id="btn-filter" class="btn btn-primary">Filter</button>
                                <button type="button" id="btn-reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- End::Filter Section -->
                
                <!-- Begin::Summary Info -->
                <div class="card-body pt-0 pb-3">
                    <div class="debt-summary-card">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="summary-item">
                                    <div class="summary-value" id="total-original-debt">Menghitung...</div>
                                    <div class="summary-label">Total Hutang Awal</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="summary-item">
                                    <div class="summary-value" id="total-paid-amount">Menghitung...</div>
                                    <div class="summary-label">Total Dibayar</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="summary-item">
                                    <div class="summary-value" id="total-remaining-debt">Menghitung...</div>
                                    <div class="summary-label">Sisa Hutang</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="summary-item">
                                    <div class="summary-value" id="average-aging">Menghitung...</div>
                                    <div class="summary-label">Rata-rata Aging (Hari)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End::Summary Info -->

                <div class="card-body py-4">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="debt-payments-table">
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                <th class="text-center">#</th>
                                <th class="text-center" data-column="coa_name">Nama Akun</th>
                                <th class="text-center" data-column="desc">Deskripsi</th>
                                <th class="text-center" data-column="purchase_code">Referensi</th>
                                <th class="text-center" data-column="supplier_name">Vendor</th>
                                <th class="text-center" data-column="purchase_date">Tgl</th>
                                <th class="text-center" data-column="remaining_amount_formatted">Hutang</th>
                                <th class="text-center" data-column="amount_formatted">Total Hutang</th>
                                <th class="text-center" data-column="payment_term">TOP</th>
                                <th class="text-center" data-column="due_date_formatted">Due Date</th>
                                <th class="text-center" data-column="aging_days">Aging (Hari)</th>
                                <th class="text-center" data-column="overdue_amount_formatted">Hutang Jatuh Tempo</th>
                                <th class="text-center" data-column="status">Status</th>
                                <th class="text-center" data-column="priority">Priority</th>
                                <th class="text-center" data-column="created_info">Created by</th>
                                <th class="text-center" data-column="updated_by">Updated by</th>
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

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        var KTDatatablesButtons = function() {
            // Shared variables
            var table;
            var datatable;
            var visibleColumns = [];

            // Column mappings
            const columnMapping = {
                'coa_name': { index: 1, data: 'coa_name' },
                'desc': { index: 2, data: 'desc' },
                'purchase_code': { index: 3, data: 'purchase_code' },
                'supplier_name': { index: 4, data: 'supplier_name' },
                'purchase_date': { index: 5, data: 'purchase_date' },
                'remaining_amount_formatted': { index: 6, data: 'remaining_amount_formatted' },
                'amount_formatted': { index: 7, data: 'amount_formatted' },
                'payment_term': { index: 8, data: 'payment_term' },
                'due_date_formatted': { index: 9, data: 'due_date_formatted' },
                'aging_days': { index: 10, data: 'aging_days' },
                'overdue_amount_formatted': { index: 11, data: 'overdue_amount_formatted' },
                'status': { index: 12, data: 'status' },
                'priority': { index: 13, data: 'priority' },
                'created_info': { index: 14, data: 'created_info' },
                'updated_by': { index: 15, data: 'updated_by' }
            };

            // Initialize visible columns from localStorage or default
            const initVisibleColumns = function() {
                const saved = localStorage.getItem('debt_table_visible_columns');
                if (saved) {
                    visibleColumns = JSON.parse(saved);
                } else {
                    // Default visible columns
                    visibleColumns = [
                        'coa_name', 'desc', 'purchase_code', 'supplier_name', 
                        'remaining_amount_formatted', 'due_date_formatted', 
                        'aging_days', 'status', 'priority'
                    ];
                }
                
                // Update checkboxes based on saved state
                updateCheckboxes();
            };

            // Update checkboxes based on visible columns
            const updateCheckboxes = function() {
                document.querySelectorAll('.column-checkbox').forEach(checkbox => {
                    const columnKey = checkbox.getAttribute('data-column');
                    checkbox.checked = visibleColumns.includes(columnKey);
                });
            };

            // Get columns configuration for DataTable
            const getColumnsConfig = function() {
                let columns = [
                    // Index column - always visible
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    }
                ];

                // Add visible columns
                visibleColumns.forEach(columnKey => {
                    if (columnMapping[columnKey]) {
                        const config = getColumnConfig(columnKey);
                        if (config) {
                            columns.push(config);
                        }
                    }
                });

                return columns;
            };

            // Lanjutan dari kode JavaScript yang terpotong
const getColumnConfig = function(columnKey) {
    const configs = {
        'coa_name': {
            data: 'coa_name',
            name: 'coa_name',
            className: 'text-center'
        },
        'desc': {
            data: 'desc',
            name: 'desc',
            className: 'text-center'
        },
        'purchase_code': {
            data: 'purchase_code',
            name: 'purchase_code',
            className: 'text-center',
            render: function(data, type, row) {
                if (data && row.purchase_url) {
                    return `<a href="${row.purchase_url}" class="reference-link" title="Lihat detail pembelian">${data}</a>`;
                }
                return data || '-';
            }
        },
        'supplier_name': {
            data: 'supplier_name',
            name: 'supplier_name',
            className: 'text-left'
        },
        'purchase_date': {
            data: 'purchase_date',
            name: 'purchase_date',
            className: 'text-center'
        },
        'remaining_amount_formatted': {
            data: 'remaining_amount_formatted',
            name: 'remaining_amount',
            className: 'text-right',
            render: function(data, type, row) {
                let badgeClass = 'badge-light-success';
                if (row.remaining_amount > 0) {
                    badgeClass = row.aging_days > 0 ? 'badge-light-danger' : 'badge-light-warning';
                }
                return `<span class="badge ${badgeClass}">${data}</span>`;
            }
        },
        'amount_formatted': {
            data: 'amount_formatted',
            name: 'amount',
            className: 'text-right'
        },
        'payment_term': {
            data: 'payment_term',
            name: 'payment_term',
            className: 'text-center',
            render: function(data, type, row) {
                return data ? `${data} hari` : '-';
            }
        },
        'due_date_formatted': {
            data: 'due_date_formatted',
            name: 'due_date',
            className: 'text-center',
            render: function(data, type, row) {
                if (row.aging_days > 0) {
                    return `<span class="text-danger fw-bold">${data}</span>`;
                }
                return data;
            }
        },
        'aging_days': {
            data: 'aging_days',
            name: 'aging_days',
            className: 'text-center',
            render: function(data, type, row) {
                let badgeClass = 'badge-light-success';
                let text = `${data} hari`;
                
                if (data > 0) {
                    badgeClass = 'badge-light-danger';
                    text = `Overdue ${data} hari`;
                } else if (data >= -7) {
                    badgeClass = 'badge-light-warning';
                    text = `${Math.abs(data)} hari lagi`;
                }
                
                return `<span class="badge ${badgeClass}">${text}</span>`;
            }
        },
        'overdue_amount_formatted': {
            data: 'overdue_amount_formatted',
            name: 'overdue_amount',
            className: 'text-right',
            render: function(data, type, row) {
                if (row.overdue_amount > 0) {
                    return `<span class="text-danger fw-bold">${data}</span>`;
                }
                return '<span class="text-muted">-</span>';
            }
        },
        'status': {
            data: 'status',
            name: 'status',
            className: 'text-center',
            render: function(data, type, row) {
                const statusConfig = {
                    'unpaid': { class: 'badge-light-danger', text: 'Belum Dibayar' },
                    'partial': { class: 'badge-light-warning', text: 'Sebagian' },
                    'paid': { class: 'badge-light-success', text: 'Lunas' }
                };
                
                const config = statusConfig[data] || { class: 'badge-light-secondary', text: data };
                return `<span class="badge ${config.class}">${config.text}</span>`;
            }
        },
        'priority': {
            data: 'priority',
            name: 'priority',
            className: 'text-center',
            render: function(data, type, row) {
                const priorityConfig = {
                    'high': { class: 'badge-light-danger', text: 'Tinggi', icon: 'bi-exclamation-triangle-fill' },
                    'medium': { class: 'badge-light-warning', text: 'Sedang', icon: 'bi-dash-circle-fill' },
                    'low': { class: 'badge-light-success', text: 'Rendah', icon: 'bi-check-circle-fill' }
                };
                
                const config = priorityConfig[data] || { class: 'badge-light-secondary', text: data, icon: 'bi-circle' };
                return `<span class="badge ${config.class}"><i class="bi ${config.icon} me-1"></i>${config.text}</span>`;
            }
        },
        'created_info': {
            data: 'created_info',
            name: 'created_info',
            className: 'text-center',
            orderable: false
        },
        'updated_by': {
            data: 'updated_by',
            name: 'updated_by',
            className: 'text-center',
            orderable: false
        }
    };
    
    return configs[columnKey] || null;
};

// Initialize DataTable
const initDatatable = function() {
    const tableElement = document.querySelector('#debt-payments-table');
    
    if (!tableElement) {
        return;
    }

    // Destroy existing DataTable if it exists
    if (datatable) {
        datatable.destroy();
    }

    datatable = $(tableElement).DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('debt-payments.index') }}",
            type: "GET",
            data: function(d) {
                // Add filter parameters
                d.supplier_id = $('#supplier_id').val();
                d.status = $('#status').val();
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
            },
            dataSrc: function(json) {
                // Update summary statistics
                updateSummaryStats(json);
                return json.data;
            }
        },
        columns: getColumnsConfig(),
        dom: 'rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
        order: [[1, 'desc']],
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: {
            leftColumns: 1
        },
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Tidak ada data yang cocok",
            emptyTable: "Tidak ada data tersedia",
            paginate: {
                first: "Pertama",
                previous: "Sebelumnya",
                next: "Selanjutnya",
                last: "Terakhir"
            }
        },
        drawCallback: function(settings) {
            // Re-initialize tooltips and other UI components if needed
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    table = datatable.$;

    // Add search functionality
    const filterSearch = document.querySelector('[data-kt-filter="search"]');
    if (filterSearch) {
        filterSearch.addEventListener('keyup', function(e) {
            datatable.search(e.target.value).draw();
        });
    }
};

// Update summary statistics
const updateSummaryStats = function(jsonData) {
    if (jsonData.summary) {
        document.getElementById('total-original-debt').textContent = 
            jsonData.summary.total_original_debt || 'Rp 0';
        document.getElementById('total-paid-amount').textContent = 
            jsonData.summary.total_paid_amount || 'Rp 0';
        document.getElementById('total-remaining-debt').textContent = 
            jsonData.summary.total_remaining_debt || 'Rp 0';
        document.getElementById('average-aging').textContent = 
            Math.round(jsonData.summary.average_aging || 0);
    }
};

// Save visible columns to localStorage
const saveColumnSettings = function() {
    localStorage.setItem('debt_table_visible_columns', JSON.stringify(visibleColumns));
};

// Apply column changes
const applyColumnChanges = function() {
    // Get checked columns
    const checkedColumns = [];
    document.querySelectorAll('.column-checkbox:checked').forEach(checkbox => {
        checkedColumns.push(checkbox.getAttribute('data-column'));
    });
    
    // Update visible columns
    visibleColumns = checkedColumns;
    
    // Save to localStorage
    saveColumnSettings();
    
    // Reinitialize DataTable
    initDatatable();
    
    // Hide column selector
    document.getElementById('column-selector').style.display = 'none';
    
    // Show success message
    Swal.fire({
        text: "Kolom berhasil diperbarui!",
        icon: "success",
        buttonsStyling: false,
        confirmButtonText: "OK",
        customClass: {
            confirmButton: "btn fw-bold btn-primary",
        },
        timer: 2000
    });
};

// Event Listeners
const initEventListeners = function() {
    // Toggle column selector
    document.querySelector('.btn-toggle-columns').addEventListener('click', function() {
        const selector = document.getElementById('column-selector');
        selector.style.display = selector.style.display === 'none' ? 'block' : 'none';
    });

    // Select all columns
    document.getElementById('btn-select-all').addEventListener('click', function() {
        document.querySelectorAll('.column-checkbox').forEach(checkbox => {
            checkbox.checked = true;
        });
    });

    // Deselect all columns
    document.getElementById('btn-deselect-all').addEventListener('click', function() {
        document.querySelectorAll('.column-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
    });

    // Apply column changes
    document.getElementById('btn-apply-columns').addEventListener('click', applyColumnChanges);

    // Filter functionality
    document.getElementById('btn-filter').addEventListener('click', function() {
        if (datatable) {
            datatable.ajax.reload();
        }
    });

    // Reset filter
    document.getElementById('btn-reset').addEventListener('click', function() {
        document.getElementById('filter-form').reset();
        $('#supplier_id').val('').trigger('change');
        $('#status').val('').trigger('change');
        if (datatable) {
            datatable.ajax.reload();
        }
    });
};

// Public methods
return {
    init: function() {
        initVisibleColumns();
        initDatatable();
        initEventListeners();
    }
};
}();

// Initialize when DOM is ready
KTDatatablesButtons.init();
});

</script>
@endpush