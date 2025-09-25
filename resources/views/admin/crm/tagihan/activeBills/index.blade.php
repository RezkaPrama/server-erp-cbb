@extends('layouts.app')
@section('title')Penagihan @endsection
@section('subtitle')Daftar Tagihan Aktif @endsection
@section('menuUtama')Crm @endsection
@section('menuItem')Penagihan @endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    #active-bills-table {
        width: 100% !important;
    }

    #active-bills-table th,
    #active-bills-table td {
        min-width: 70px !important;
        /* Force minimum width */
        white-space: nowrap !important;
        /* Prevent text wrapping */
    }

    /* Specific columns that need different widths */
    #active-bills-table th:nth-child(1),
    #active-bills-table td:nth-child(1) {
        min-width: 50px !important;
        /* Index column */
    }

    #active-bills-table th:nth-child(2),
    #active-bills-table td:nth-child(2) {
        min-width: 60px !important;
        /* Action column */
    }

    /* For larger columns like customer name */
    #active-bills-table th:nth-child(7),
    #active-bills-table td:nth-child(7) {
        min-width: 150px !important;
        /* Customer name column */
    }

    /* Ensure horizontal scrolling container is wide enough */
    .dataTables_scrollBody {
        overflow-x: auto !important;
        width: 100% !important;
    }

    /* Status badge styling */
    .badge-light-success {
        background-color: #e8f5e8;
        color: #1e7e34;
    }

    .badge-light-warning {
        background-color: #fff3cd;
        color: #856404;
    }

    .badge-light-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .badge-light-info {
        background-color: #d1ecf1;
        color: #0c5460;
    }

    .badge-light-primary {
        background-color: #cce7ff;
        color: #004085;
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
                        <div id="kt_datatable_example_1_export" class="d-none"></div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Add user-->
                            @can('listSend.create')
                                <a href="{{ route('activeBills.create') }}" class="btn btn-sm btn-primary">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"></rect>
                                            <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"></rect>
                                        </svg>
                                    </span>
                                    Tambah Piutang Aktif
                                </a>
                            @endcan

                            <!--begin::Refresh button-->
                            <button type="button" class="btn btn-sm btn-light-primary ms-2" id="refresh-status" title="Update Status & Priority">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M14.5 20.7259C14.6 21.2259 14.2 21.7259 13.7 21.6259C10.3 20.9259 7.50001 18.7259 6.30001 15.6259C5.30001 13.1259 5.59999 10.3259 6.99999 8.22595L9.79999 11.0259C10.3 11.5259 11.2 11.1259 11.2 10.4259V5.22595C11.2 4.82595 10.8 4.52595 10.5 4.52595L5.30001 4.52595C4.60001 4.52595 4.20001 5.42595 4.70001 5.92595L7.5 8.72595C5.7 11.3259 5.40001 14.8259 6.80001 17.7259C8.30001 21.0259 11.4 23.6259 15.1 24.4259C15.6 24.5259 16.1 24.1259 16 23.6259L14.5 20.7259Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M17.2 7.22595L14.4 4.42595C13.9 3.92595 13 4.32595 13 5.02595V10.2259C13 10.6259 13.4 10.9259 13.7 10.9259L18.9 10.9259C19.6 10.9259 20 10.0259 19.5 9.52595L16.7 6.72595C18.5 4.12595 18.8 0.625954 17.4 -2.27405C15.9 -5.57405 12.8 -8.17405 9.1 -8.97405C8.6 -9.07405 8.1 -8.67405 8.2 -8.17405L9.7 -5.27405C9.8 -4.77405 10.2 -4.27405 10.7 -4.37405C14.1 -3.67405 16.9 -1.47405 18.1 1.62595C19.1 4.12595 18.8 6.92595 17.4 9.02595L14.6 6.22595C14.1 5.72595 13.2 6.12595 13.2 6.82595V12.0259C13.2 12.4259 13.6 12.7259 13.9 12.7259L19.1 12.7259C19.8 12.7259 20.2 11.8259 19.7 11.3259L17.2 7.22595Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                Refresh Status
                            </button>
                            <!--end::Refresh button-->
                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->

                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <div class="card-body py-4">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="active-bills-table">
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                <th class="text-center">#</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">No Faktur</th>
                                <th class="text-center">Nama Pelanggan</th>
                                <th class="text-center">Cabang</th>
                                <th class="text-center">PIC Penagihan</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Piutang</th>
                                <th class="text-center">TOP</th>
                                <th class="text-center">Due Date</th>
                                <th class="text-center">Aging</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Priority</th>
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

            const initDatatable = function() {
                datatable = $('#active-bills-table').DataTable({
                    processing: true,
                    serverSide: true,
                    scrollX: true,
                    ajax: "{{ route('activeBills.index') }}",
                    columnDefs: [{
                            targets: 0, // Index column 
                            width: '50px'
                        },
                        {
                            targets: 1, // Action column
                            width: '80px'
                        },
                        {
                            targets: '_all', // Applies to all other columns
                            width: '120px'
                        }
                    ],
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            render: function(data, type, row, meta) {
                                return meta.row + 1; // This will show 1-based index
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'no_faktur',
                            name: 'no_faktur',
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
                            data: 'pic_penagihan',
                            name: 'pic_penagihan',
                            className: 'text-center'
                        },
                        {
                            data: 'total_rupiah',
                            name: 'total_rupiah',
                            className: 'text-center',
                            render: function(data) {
                                return data;
                            }
                        },
                        {
                            data: 'piutang_rupiah',
                            name: 'piutang_rupiah',
                            className: 'text-center',
                            render: function(data) {
                                return data;
                            }
                        },
                        {
                            data: 'top',
                            name: 'top',
                            className: 'text-center',
                            render: function(data) {
                                return data + ' hari';
                            }
                        },
                        {
                            data: 'duedate_formatted',
                            name: 'duedate_formatted',
                            className: 'text-center',
                            render: function(data) {
                                return data;
                            }
                        },
                        {
                            data: 'aging',
                            name: 'aging',
                            className: 'text-center',
                            render: function(data) {
                                if (data < 0) {
                                    return '<span class="text-danger fw-bold">' + Math.abs(data) + ' hari (overdue)</span>';
                                } else if (data <= 7) {
                                    return '<span class="text-warning fw-bold">' + data + ' hari</span>';
                                } else {
                                    return '<span class="text-success">' + data + ' hari</span>';
                                }
                            }
                        },
                        {
                            data: 'status',
                            name: 'status',
                            className: 'text-center',
                            render: function(data) {
                                return data;
                            }
                        },
                        {
                            data: 'priority',
                            name: 'priority',
                            className: 'text-center',
                            render: function(data) {
                                return data;
                            }
                        }
                    ],
                    "info": false,
                    'order': [],
                    'pageLength': 10,
                });

                datatable.on('draw', function() {
                    KTMenu.createInstances();
                    handleDeleteRows();
                });
            }

            // Hook export buttons
            const exportButtons = () => {
                const documentTitle = 'Active Bills Report';
                var buttons = new $.fn.dataTable.Buttons(table, {
                    buttons: [{
                            extend: 'copyHtml5',
                            title: documentTitle
                        },
                        {
                            extend: 'excelHtml5',
                            title: documentTitle
                        },
                        {
                            extend: 'csvHtml5',
                            title: documentTitle
                        },
                        {
                            extend: 'pdfHtml5',
                            title: documentTitle
                        }
                    ]
                }).container().appendTo($('#active-bills-table_export'));

                const exportButtons = document.querySelectorAll('#active-bills-table_export_menu [data-kt-export]');
                exportButtons.forEach(exportButton => {
                    exportButton.addEventListener('click', e => {
                        e.preventDefault();
                        const exportValue = e.target.getAttribute('data-kt-export');
                        const target = document.querySelector('.dt-buttons .buttons-' + exportValue);
                        target.click();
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

            // Refresh status handler
            const handleRefreshStatus = () => {
                const refreshBtn = document.querySelector('#refresh-status');
                refreshBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Show loading state
                    refreshBtn.setAttribute('disabled', 'disabled');
                    refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...';
                    
                    // Reload datatable (this will trigger the updateActiveBillsStatus in controller)
                    datatable.ajax.reload(function() {
                        // Reset button state
                        refreshBtn.removeAttribute('disabled');
                        refreshBtn.innerHTML = `
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.5 20.7259C14.6 21.2259 14.2 21.7259 13.7 21.6259C10.3 20.9259 7.50001 18.7259 6.30001 15.6259C5.30001 13.1259 5.59999 10.3259 6.99999 8.22595L9.79999 11.0259C10.3 11.5259 11.2 11.1259 11.2 10.4259V5.22595C11.2 4.82595 10.8 4.52595 10.5 4.52595L5.30001 4.52595C4.60001 4.52595 4.20001 5.42595 4.70001 5.92595L7.5 8.72595C5.7 11.3259 5.40001 14.8259 6.80001 17.7259C8.30001 21.0259 11.4 23.6259 15.1 24.4259C15.6 24.5259 16.1 24.1259 16 23.6259L14.5 20.7259Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M17.2 7.22595L14.4 4.42595C13.9 3.92595 13 4.32595 13 5.02595V10.2259C13 10.6259 13.4 10.9259 13.7 10.9259L18.9 10.9259C19.6 10.9259 20 10.0259 19.5 9.52595L16.7 6.72595C18.5 4.12595 18.8 0.625954 17.4 -2.27405C15.9 -5.57405 12.8 -8.17405 9.1 -8.97405C8.6 -9.07405 8.1 -8.67405 8.2 -8.17405L9.7 -5.27405C9.8 -4.77405 10.2 -4.27405 10.7 -4.37405C14.1 -3.67405 16.9 -1.47405 18.1 1.62595C19.1 4.12595 18.8 6.92595 17.4 9.02595L14.6 6.22595C14.1 5.72595 13.2 6.12595 13.2 6.82595V12.0259C13.2 12.4259 13.6 12.7259 13.9 12.7259L19.1 12.7259C19.8 12.7259 20.2 11.8259 19.7 11.3259L17.2 7.22595Z" fill="currentColor"/>
                                </svg>
                            </span>
                            Refresh Status
                        `;
                        
                        // Show success message
                        Swal.fire({
                            text: "Status dan priority berhasil diperbarui!",
                            icon: "success",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, got it!",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        });
                    });
                });
            }

            // Delete handler
            const handleDeleteRows = () => {
                document.querySelectorAll('[data-kt-customer-table-filter="delete_row"]').forEach(element => {
                    element.addEventListener('click', e => {
                        e.preventDefault();

                        const customerId = element.getAttribute('data-id');
                        const token = element.getAttribute('data-token');

                        Swal.fire({
                            text: "Apakah Anda yakin akan menghapus pelanggan ini?",
                            icon: "warning",
                            showCancelButton: true,
                            buttonsStyling: false,
                            confirmButtonText: "Ya, hapus!",
                            cancelButtonText: "Tidak, batalkan",
                            customClass: {
                                confirmButton: "btn fw-bold btn-danger",
                                cancelButton: "btn fw-bold btn-active-light-primary"
                            }
                        }).then(function(result) {
                            if (result.value) {
                                // Create form and submit
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = "{{ route('activeBills.destroy', '') }}/" + customerId;
                                
                                // Add CSRF token
                                const csrfInput = document.createElement('input');
                                csrfInput.type = 'hidden';
                                csrfInput.name = '_token';
                                csrfInput.value = token;
                                form.appendChild(csrfInput);
                                
                                // Add method spoofing for DELETE
                                const methodInput = document.createElement('input');
                                methodInput.type = 'hidden';
                                methodInput.name = '_method';
                                methodInput.value = 'DELETE';
                                form.appendChild(methodInput);
                                
                                document.body.appendChild(form);
                                form.submit();
                            } else if (result.dismiss === 'cancel') {
                                Swal.fire({
                                    text: "Pelanggan tidak jadi dihapus.",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary",
                                    }
                                });
                            }
                        });
                    });
                });
            }

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#active-bills-table');

                    if (!table) {
                        return;
                    }

                    initDatatable();
                    exportButtons();
                    handleSearchDatatable();
                    handleRefreshStatus();
                    handleDeleteRows();
                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function() {
            KTDatatablesButtons.init();
        });
    });
</script>
@endpush