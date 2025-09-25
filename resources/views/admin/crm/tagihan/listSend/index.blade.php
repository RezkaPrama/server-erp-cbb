@extends('layouts.app')
@section('title')Penagihan Aktif @endsection
@section('subtitle')List Penagihan Aktif @endsection

@push('styles')
<style>
    #datatable_listSend {
        width: 100% !important;
    }

    #datatable_listSend th,
    #datatable_listSend td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #datatable_listSend th:first-child,
    #datatable_listSend td:first-child {
        min-width: 150px !important;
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
            <div class="card">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                    <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari Faktur" />
                        </div>
                        <!--end::Search-->
                        <div id="kt_datatable_example_1_export" class="d-none"></div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Export-->
                            <!--begin::Export dropdown-->
                            <button type="button" class="btn btn-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                Export Report
                            </button>
                            <!--begin::Menu-->
                            <div id="kt_datatable_example_1_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-200px py-4" data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                </div>
                            </div>
                            <!--end::Menu-->
                            <!--end::Export-->

                            <!--begin::Add user-->
                            {{-- @can('listSend.create')
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_user">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                                    </svg>
                                </span>Tambah User
                            </button>
                            @endcan --}}

                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body py-4">
                    {{-- <table class="table align-middle table-row-dashed fs-6 gy-5" id="datatable_listSend"> --}}
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="datatable_listSend">
                        <thead>
                            <tr class="text-start fw-bolder fs-7 text-uppercase gs-0">
                                <th class="border-bottom">No Faktur</th>
                                <th class="border-bottom">Tgl Faktur</th>
                                <th class="border-bottom">Tahun</th>
                                <th class="border-bottom">Bulan</th>
                                <th class="border-bottom">Sales</th>
                                <th class="border-bottom">Kode Pelanggan</th>
                                <th class="border-bottom">Nama Pelanggan</th>
                                <th class="border-bottom">Jenis Transaksi</th>
                                <th class="border-bottom">Jenis Barang</th>
                                <th class="border-bottom">Total</th>
                                <th class="border-bottom">Piutang Fisik</th>
                                <th class="border-bottom">Status Faktur</th>
                                <th class="border-bottom">Status Active</th>
                                <th class="border-bottom">Status Payment</th>
                                <th class="border-bottom">Status Pengiriman</th>
                                <th class="border-bottom">Tgl Janji Bayar</th>
                                {{-- <th class="border-bottom">Rekening Pembayaran</th> --}}
                                {{-- <th class="border-bottom">Note</th> --}}
                                <th class="border-bottom">Actions</th>
                            </tr>
                        </thead>
                        {{-- <tfoot>
                            <tr class="fw-bolder fs-6">
                                <th colspan="8" class="text-nowrap align-end">Total Piutang Aktif:</th>
                                <th></th>
                                <th colspan="9"></th>
                            </tr>
                        </tfoot> --}}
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
                datatable = $('#datatable_listSend').DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                        // , ajax: "{{ route('admin.listSend.data') }}"
                    , ajax: {
                        url: "{{ route('admin.listSend.data') }}"
                        , dataSrc: function(json) {
                            // Simpan total untuk digunakan di footerCallback
                            window.totalNetto = json.total_netto;
                            return json.data;
                        }
                    }
                    , columnDefs: [{
                            targets: 0, // No Faktur column 
                            width: '200px'
                        }
                        , {
                            targets: '_all', // Applies to all columns
                            width: '100px'
                        }
                    ]
                    , columns: [{
                            data: 'no_faktur'
                            , name: 'no_faktur'
                            , width: '200px'
                            , className: 'text-center'
                        }
                        , {
                            data: 'tgl_faktur'
                            , name: 'tgl_faktur'
                            , className: 'text-center'
                        }
                        , {
                            data: 'tahun'
                            , name: 'tahun'
                            , title: 'Tahun'
                            , className: 'text-center'
                        }
                        , {
                            data: 'bulan'
                            , name: 'bulan'
                            , title: 'Bulan'
                            , className: 'text-center'
                        }
                        , {
                            data: 'employee_name'
                            , name: 'employee_name'
                            , title: 'Nama Karyawan'
                            , className: 'text-center'
                        }
                        , {
                            data: 'id_cust'
                            , name: 'id_cust'
                            , className: 'text-center'
                        }
                        , {
                            data: 'customer_name'
                            , name: 'customer_name'
                            , title: 'Nama Customer'
                            , className: 'text-center'
                        }
                        , {
                            data: 'j_transaksi'
                            , name: 'j_transaksi'
                            , className: 'text-center'
                        }
                        , {
                            data: 'j_barang'
                            , name: 'j_barang'
                            , className: 'text-center'
                        }
                        , {
                            data: 'netto_amount_rupiah'
                            , name: 'netto_amount_rupiah'
                            , title: 'Total'
                            , width: '200px'
                            , className: 'text-center'
                        }
                        , {
                            data: 'netto_amount_rupiah'
                            , name: 'netto_amount_rupiah'
                            , title: 'Piutang Fisik'
                            , width: '200px'
                            , className: 'text-center'
                        }
                        , {
                            data: 'status_faktur'
                            , name: 'status_faktur'
                            , className: 'text-center'
                        }
                        , {
                            data: 'status_active'
                            , name: 'status_active'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'status_payment'
                            , name: 'status_payment'
                            , className: 'text-center'
                        }
                        , {
                            data: 'status_pengiriman'
                            , name: 'status_pengiriman'
                            , className: 'text-center'
                        }
                        , {
                            data: 'tgl_janji_bayar'
                            , name: 'tgl_janji_bayar'
                            , className: 'text-center'
                        }
                        // , {
                        //     data: 'rekening_pembayaran'
                        //     , name: 'rekening_pembayaran'
                        //     , className: 'text-center'
                        // }
                        // , {
                        //     data: 'note'
                        //     , name: 'note'
                        //     , className: 'text-center'
                        // }
                        , {
                            data: 'action'
                            , name: 'action'
                            , orderable: false
                            , searchable: false
                        }
                    ]
                    , "footerCallback": function(row, data, start, end, display) {
                        var api = this.api();

                        // Gunakan total dari server yang sudah diformat
                        $(api.column(8).footer()).html(window.totalNetto);
                    }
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
                }).container().appendTo($('#datatable_listSend_export'));

                const exportButtons = document.querySelectorAll('#datatable_listSend_export_menu [data-kt-export]');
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
                    table = document.querySelector('#datatable_listSend');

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
