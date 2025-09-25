@extends('layouts.app')
@section('title')Manajemen Pelanggan @endsection
@section('subtitle')List Pelanggan @endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="card card-p-0 card-flush">
        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    <span class="svg-icon svg-icon-1 position-absolute ms-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                            <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Search Customer" />
                </div>
                <!--end::Search-->
                <div id="kt_datatable_example_1_export" class="d-none"></div>
            </div>
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <a href="{{ route('admin.customer.create') }}" class="btn btn-primary">Add New Customer</a>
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
            </div>
        </div>
        <div class="card-body">
            <table class="table align-middle border rounded table-row-dashed fs-6 g-5" id="kt_datatable_example_1">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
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

            // Private functions
            const initDatatable = function() { // Ubah ke const atau var
                datatable = $(table).DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                    , ajax: "{{ route('admin.customer.data') }}"
                    , columns: [{
                            data: 'idcust'
                            , name: 'idcust'
                        }
                        , {
                            data: 'nama'
                            , name: 'nama'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'alamat'
                            , name: 'alamat'
                        }
                        , {
                            data: 'telepon'
                            , name: 'telepon'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'nama_pemilik'
                            , name: 'nama_pemilik'
                        }
                        , {
                            data: 'status'
                            , name: 'status'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'create_date'
                            , name: 'create_date'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'action'
                            , name: 'action'
                            , orderable: false
                            , searchable: false
                        }
                    ]
                    , "info": false
                    , 'order': []
                    , 'pageLength': 10
                , });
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
                }).container().appendTo($('#kt_datatable_example_1_export'));

                const exportButtons = document.querySelectorAll('#kt_datatable_example_1_export_menu [data-kt-export]');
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
            const handleDeleteRows = () => {
                table.querySelector('tbody').addEventListener('click', function(e) {
                    if (e.target.classList.contains('delete-btn')) {
                        e.preventDefault();

                        if (confirm('Are you sure you want to delete this customer?')) {
                            const customerId = e.target.getAttribute('data-id');

                            fetch(`/customers/${customerId}`, {
                                    method: 'DELETE'
                                    , headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                        , 'Content-Type': 'application/json'
                                    , }
                                , })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        datatable.ajax.reload();
                                    }
                                });
                        }
                    }
                });
            }

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#kt_datatable_example_1');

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
