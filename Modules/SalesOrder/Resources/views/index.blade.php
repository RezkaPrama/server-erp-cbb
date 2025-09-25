@extends('layouts.app')
@section('title')PO Sales @endsection
@section('subtitle')List PO Sales @endsection
@section('menuUtama')CRM @endsection
@section('menuItem')PO @endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    #sales-order-table {
        width: 100% !important;
    }

    #sales-order-table th,
    #sales-order-table td {
        min-width: 70px !important;
        /* Force minimum width */
        white-space: nowrap !important;
        /* Prevent text wrapping */
    }

    /* Specific columns that need different widths */
    #sales-order-table th:nth-child(1),
    #sales-order-table td:nth-child(1) {
        min-width: 50px !important;
        /* Index column */
    }

    #sales-order-table th:nth-child(2),
    #sales-order-table td:nth-child(2) {
        min-width: 60px !important;
        /* Action column */
    }

    /* For larger columns like customer name */
    #sales-order-table th:nth-child(7),
    #sales-order-table td:nth-child(7) {
        min-width: 150px !important;
        /* Customer name column */
    }

    /* Ensure horizontal scrolling container is wide enough */
    .dataTables_scrollBody {
        overflow-x: auto !important;
        width: 100% !important;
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
                            @can('sales order.create')
                            <a href="{{ route('sales-order.create') }}" class="btn btn-primary">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                                    </svg>
                                </span>Buat PO
                            </a>
                            @endcan

                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->

                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <div class="card-body py-4">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="sales-order-table">
                        {{-- <thead class="thead-dark">
                            <tr class="bg-dark text-white"> --}}
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                <th class="text-center">#</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">no po</th>
                                <th class="text-center">tgl po</th>
                                <th class="text-center">periode</th>
                                <th class="text-center">Sales</th>
                                <th class="text-center">Nama Toko</th>
                                <th class="text-center">Jenis Trans</th>
                                {{-- <th class="text-center">Jenis Barang</th> --}}
                                {{-- <th class="text-center">no_po</th> --}}
                                <th class="text-center">Bruto</th>
                                <th class="text-center">Diskon 1 (%)</th>
                                <th class="text-center">Diskon 1</th>
                                <th class="text-center">Diskon 2 (%)</th>
                                <th class="text-center">Diskon 2</th>
                                <th class="text-center">Diskon 3 (%)</th>
                                <th class="text-center">Diskon 3</th>
                                <th class="text-center">Total Diskon</th>
                                <th class="text-center">Netto</th>
                                <th class="text-center">Hpp</th>
                                <th class="text-center">Total Pack</th>
                                <th class="text-center">status</th>
                                {{-- <th class="text-center">status_active</th> --}}
                                {{-- <th class="text-center">tgl_janji_bayar</th> --}}
                                <th class="text-center">note</th>
                                <th class="text-center">created_at</th>
                                <th class="text-center">create_by</th>
                                <th class="text-center">update_by</th>
                                <th class="text-center">update_date</th>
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
                datatable = $('#sales-order-table').DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                    , ajax: "{{ route('sales-order.index') }}"
                    , columnDefs: [{
                            targets: 0, // No Faktur column 
                            width: '80px'
                        }
                        , {
                            targets: '_all', // Applies to all columns
                            width: '120px'
                        }
                    ]
                    , columns: [{
                            data: 'DT_RowIndex'
                            , name: 'DT_RowIndex'
                            , orderable: false
                            , searchable: false
                            , className: 'text-center'
                            , render: function(data, type, row, meta) {
                                return meta.row + 1; // This will show 1-based index
                            }
                        }
                        , {
                            data: 'action'
                            , name: 'action'
                            , orderable: false
                            , searchable: false
                        }
                        , {
                            data: 'code'
                            , name: 'code'
                            , className: 'text-center'
                        }
                        , {
                            data: 'date'
                            , name: 'date'
                            , className: 'text-center'
                        }
                        , {
                            data: 'periode'
                            , name: 'periode'
                            , className: 'text-center'
                        }
                        , {
                            data: 'id_sales_order'
                            , name: 'id_sales_order'
                            , className: 'text-center'
                        }
                        // , {
                        //     data: 'employee_name'
                        //     , name: 'employee_name'
                        //     , className: 'text-center'
                        //     , render: function(data) {
                        //         return data;
                        //     }
                        // }
                        , {
                            data: 'customer_name'
                            , name: 'customer_name'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'j_transaksi'
                            , name: 'j_transaksi'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        // , {
                        //     data: 'nama_jenis_barang'
                        //     , name: 'jenisBarang.nama_jenis_barang'
                        //     , className: 'text-center'
                        //     , render: function(data) {
                        //         return data;
                        //     }
                        // }
                        // , {
                        //     data: 'no_po'
                        //     , name: 'no_po'
                        //     , className: 'text-center'
                        //     , render: function(data) {
                        //         return data;
                        //     }
                        // }
                        , {
                            data: 'bruto_amount'
                            , name: 'bruto_amount'
                            , className: 'text-center'
                        }
                        , {
                            data: 'discount_percentage'
                            , name: 'discount_percentage'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'discount_amount'
                            , name: 'discount_amount'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'discount_percentage_2'
                            , name: 'discount_percentage_2'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'discount_amount_2'
                            , name: 'discount_amount_2'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'discount_percentage_3'
                            , name: 'discount_percentage_3'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'discount_amount_3'
                            , name: 'discount_amount_3'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'total_discount_amount'
                            , name: 'total_discount_amount'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'netto_amount'
                            , name: 'netto_amount'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'hpp_amount'
                            , name: 'hpp_amount'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'total_qty_pack'
                            , name: 'total_qty_pack'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'status'
                            , name: 'status'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        // , {
                        //     data: 'status_active'
                        //     , name: 'status_active'
                        //     , className: 'text-center'
                        //     , render: function(data) {
                        //         return data;
                        //     }
                        // }
                        // , {
                        //     data: 'tgl_janji_bayar'
                        //     , name: 'tgl_janji_bayar'
                        //     , className: 'text-center'
                        //     , render: function(data) {
                        //         return data;
                        //     }
                        // }
                        , {
                            data: 'note'
                            , name: 'note'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'created_at'
                            , name: 'created_at'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'created_by'
                            , name: 'created_by'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'updated_at'
                            , name: 'updated_at'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'updated_by'
                            , name: 'update_by'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                    , ]
                    , "info": false
                    , 'order': []
                    , 'pageLength': 10
                , });

                datatable.on('draw', function() {
                    KTMenu.createInstances();
                    handleDeleteRows();
                });
            }

            // Hook export buttons
            const exportButtons = () => {
                const documentTitle = 'Customers Report';
                var buttons = new $.fn.dataTable.Buttons(table, {
                    buttons: [{
                            extend: 'copyHtml5'
                            , title: documentTitle
                        }
                        , {
                            extend: 'excelHtml5'
                            , title: documentTitle
                        }
                        , {
                            extend: 'csvHtml5'
                            , title: documentTitle
                        }
                        , {
                            extend: 'pdfHtml5'
                            , title: documentTitle
                        }
                    ]
                }).container().appendTo($('#sales-order-table_export'));

                const exportButtons = document.querySelectorAll('#sales-order-table_export_menu [data-kt-export]');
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

            // Delete handler
            // Modifikasi handleDeleteRows pada KTDatatablesButtons
            const handleDeleteRows = () => {
                document.querySelectorAll('[data-kt-customer-table-filter="delete_row"]').forEach(element => {
                    element.addEventListener('click', e => {
                        e.preventDefault();

                        const customerId = element.getAttribute('data-id');
                        const token = element.getAttribute('data-token');

                        Swal.fire({
                            text: "Apakah Anda yakin akan menghapus pelanggan ini?"
                            , icon: "warning"
                            , showCancelButton: true
                            , buttonsStyling: false
                            , confirmButtonText: "Yes, delete!"
                            , cancelButtonText: "No, cancel"
                            , customClass: {
                                confirmButton: "btn fw-bold btn-danger"
                                , cancelButton: "btn fw-bold btn-active-light-primary"
                            }
                        }).then(function(result) {
                            if (result.value) {
                                // Show loading indication
                                element.setAttribute('disabled', 'disabled');

                                // Create form element
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = `/admin/listSend/${customerId}`;

                                // Add CSRF token
                                const csrfInput = document.createElement('input');
                                csrfInput.type = 'hidden';
                                csrfInput.name = '_token';
                                csrfInput.value = token;
                                form.appendChild(csrfInput);

                                // Add method override
                                const methodInput = document.createElement('input');
                                methodInput.type = 'hidden';
                                methodInput.name = '_method';
                                methodInput.value = 'DELETE';
                                form.appendChild(methodInput);

                                // Add form to document and submit
                                document.body.appendChild(form);

                                // Submit form using fetch
                                fetch(form.action, {
                                        method: 'POST'
                                        , body: new FormData(form)
                                        , headers: {
                                            'Accept': 'application/json'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        // Remove loading indication
                                        element.removeAttribute('disabled');

                                        if (data.success) {
                                            Swal.fire({
                                                text: data.message || "Customer has been deleted!"
                                                , icon: "success"
                                                , buttonsStyling: false
                                                , confirmButtonText: "Ok, got it!"
                                                , customClass: {
                                                    confirmButton: "btn fw-bold btn-primary"
                                                }
                                            }).then(function() {
                                                // Refresh datatable
                                                datatable.ajax.reload();
                                            });
                                        } else {
                                            Swal.fire({
                                                text: data.message || "Failed to delete customer!"
                                                , icon: "error"
                                                , buttonsStyling: false
                                                , confirmButtonText: "Ok, got it!"
                                                , customClass: {
                                                    confirmButton: "btn fw-bold btn-primary"
                                                }
                                            });
                                        }
                                    })
                                    .catch(error => {
                                        // Remove loading indication
                                        element.removeAttribute('disabled');

                                        console.error('Error:', error);
                                        Swal.fire({
                                            text: "An error occurred while deleting the customer!"
                                            , icon: "error"
                                            , buttonsStyling: false
                                            , confirmButtonText: "Ok, got it!"
                                            , customClass: {
                                                confirmButton: "btn fw-bold btn-primary"
                                            }
                                        });
                                    })
                                    .finally(() => {
                                        // Clean up the form
                                        document.body.removeChild(form);
                                    });
                            }
                        });
                    });
                });
            };

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#sales-order-table');

                    if (!table) {
                        return;
                    }

                    initDatatable();
                    exportButtons();
                    handleSearchDatatable();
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
