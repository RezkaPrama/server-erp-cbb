@extends('layouts.app')
@section('title')Manajemen Bill of Materials @endsection
@section('subtitle')List Bill of Materials @endsection
@section('menuUtama')Master @endsection
@section('menuItem')Bill of Materials @endsection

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
                            <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Search" />
                        </div>
                        <!--end::Search-->
                        <div id="kt_datatable_example_1_export" class="d-none"></div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Export-->
                            {{-- <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal" data-bs-target="#kt_modal_export_users">
                                
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.3" x="12.75" y="4.25" width="12" height="2" rx="1" transform="rotate(90 12.75 4.25)" fill="currentColor" />
                                        <path d="M12.0573 6.11875L13.5203 7.87435C13.9121 8.34457 14.6232 8.37683 15.056 7.94401C15.4457 7.5543 15.4641 6.92836 15.0979 6.51643L12.4974 3.59084C12.0996 3.14332 11.4004 3.14332 11.0026 3.59084L8.40206 6.51643C8.0359 6.92836 8.0543 7.5543 8.44401 7.94401C8.87683 8.37683 9.58785 8.34458 9.9797 7.87435L11.4427 6.11875C11.6026 5.92684 11.8974 5.92684 12.0573 6.11875Z" fill="currentColor" />
                                        <path d="M18.75 8.25H17.75C17.1977 8.25 16.75 8.69772 16.75 9.25C16.75 9.80228 17.1977 10.25 17.75 10.25C18.3023 10.25 18.75 10.6977 18.75 11.25V18.25C18.75 18.8023 18.3023 19.25 17.75 19.25H5.75C5.19772 19.25 4.75 18.8023 4.75 18.25V11.25C4.75 10.6977 5.19771 10.25 5.75 10.25C6.30229 10.25 6.75 9.80228 6.75 9.25C6.75 8.69772 6.30229 8.25 5.75 8.25H4.75C3.64543 8.25 2.75 9.14543 2.75 10.25V19.25C2.75 20.3546 3.64543 21.25 4.75 21.25H18.75C19.8546 21.25 20.75 20.3546 20.75 19.25V10.25C20.75 9.14543 19.8546 8.25 18.75 8.25Z" fill="#C4C4C4" />
                                    </svg>
                                </span>Export</button> --}}
                            <!--end::Export-->

                            <!--begin::Add user-->
                            @can('bill of materials.import')
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_bom">
                                <span class="svg-icon svg-icon-2">
                                    <i class="bi bi-file-earmark-spreadsheet"></i>
                                </span>Import Bill of Materials
                            </button>
                            @endcan

                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->

                        <!--begin::Modal - Add task-->
                        <div class="modal fade" id="kt_modal_add_bom" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered mw-650px">
                                <div class="modal-content">
                                    <div class="modal-header" id="kt_modal_add_user_header">
                                        <h2 class="fw-bolder">Import Bill of Material</h2>
                                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close">
                                            <span class="svg-icon svg-icon-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>

                                    <!--begin::Modal body-->
                                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                                        <!--begin::Form-->
                                        <form class="form" action="{{ route('admin.bom.import') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <!--begin::Scroll-->
                                            <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">

                                                <div class="fv-row mb-7">
                                                    <a href="{{ route('admin.bom.download') }}" class="template-download">
                                                        ⬇️ Download Template Excel
                                                    </a>
                                                </div>
                                                <div class="separator separator-dashed border-dark my-10"></div>

                                                <!--begin::Input group-->
                                                <div class="form-group row mb-7">
                                                    {{-- <label class="col-lg-2 col-form-label text-lg-right">Upload File Excel:</label> --}}
                                                    <div class="col-lg-12">
                                                        <div id="dropzone" class="dropzone">
                                                            <div class="dz-message">
                                                                Drop files disini atau klik untuk upload<br>
                                                                <small class="text-muted">(Only .xlsx and .xls files allowed)</small>
                                                            </div>
                                                        </div>
                                                        <span class="form-text text-muted mt-2">Max file size is 1MB and max number of files is 1.</span>
                                                    </div>
                                                </div>
                                                <!--end::Input group-->
                                            </div>
                                            <div class="text-center pt-15">
                                                <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                                                <button type="button" id="submit-all" class="btn btn-primary" disabled>
                                                    <span class="indicator-label">Import Data</span>
                                                    <span class="indicator-progress d-none">
                                                        Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                    </span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!--end::Modal - Add task-->
                        </div>
                        <!--end::Card toolbar-->
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="datatable_bom">
                            <!--begin::Table head-->
                            <thead>
                                <!--begin::Table row-->
                                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                    {{-- <th>ID</th> --}}
                                    <th>Artikel</th>
                                    <th>Total Biaya Prod (Ls)</th>
                                    <th>Biaya Marketing</th>
                                    <th>Hpp</th>
                                    <th>Hpp tanpa BS</th>
                                    <th>Harga Jual</th>
                                    <th>Margin</th>
                                </tr>
                                <!--end::Table row-->
                            </thead>
                            <!--end::Table head-->
                        </table>
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>

    @endsection

    @push('scripts')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script> --}}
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
                        , ajax: "{{ route('admin.bom.data') }}"
                        , columns: [
                            // {
                            //     data: 'id'
                            //     , name: 'id'
                            //     , orderable: false
                            //     , searchable: false
                            // }
                            // ,
                            {
                                data: 'artikel'
                                , name: 'artikel'
                                , className: 'text-center'
                                , render: function(data) {
                                    return data;
                                }
                            }
                            , {
                                data: 'total_production_cost'
                                , name: 'total_production_cost'
                                , className: 'text-center'
                            }
                            , {
                                data: 'marketing_cost'
                                , name: 'marketing_cost'
                                , className: 'text-center'
                            }
                            , {
                                data: 'hpp'
                                , name: 'hpp'
                                , className: 'text-center'
                            }
                            , {
                                data: 'hpp_without_bs'
                                , name: 'hpp_without_bs'
                                , className: 'text-center'
                            }
                            , {
                                data: 'selling_price'
                                , name: 'selling_price'
                                , className: 'text-center'
                            }
                            , {
                                data: 'profit_margin'
                                , name: 'profit_margin'
                                , className: 'text-center'
                            }

                        ]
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
                    }).container().appendTo($('#datatable_bom_export'));

                    const exportButtons = document.querySelectorAll('#datatable_bom_export_menu [data-kt-export]');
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
                                    form.action = `/admin/customer/${customerId}`;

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
                        table = document.querySelector('#datatable_bom');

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

            // Dropzone

            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let myDropzone = new Dropzone("#dropzone", {
                url: "{{ route('admin.bom.import') }}"
                , headers: {
                    'X-CSRF-TOKEN': token
                }
                , paramName: "file"
                , maxFilesize: 5
                , maxFiles: 1
                , acceptedFiles: ".xlsx,.xls"
                , autoProcessQueue: false
                , addRemoveLinks: true
                , dictRemoveFile: "Remove"
                , init: function() {
                    let submitButton = document.querySelector("#submit-all");
                    let myDropzone = this;

                    submitButton.addEventListener("click", function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        // Show loading state
                        Swal.fire({
                            title: 'Uploading...'
                            , html: 'Harap tunggu sementara kami memproses file Anda'
                            , allowOutsideClick: false
                            , didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        submitButton.querySelector('.indicator-label').classList.add('d-none');
                        submitButton.querySelector('.indicator-progress').classList.remove('d-none');
                        submitButton.disabled = true;

                        myDropzone.processQueue();
                    });

                    this.on("addedfile", function(file) {
                        submitButton.disabled = false;

                        // Remove previously added file
                        if (this.files.length > 1) {
                            this.removeFile(this.files[0]);
                        }
                    });

                    this.on("removedfile", function(file) {
                        submitButton.disabled = true;
                    });

                    this.on("success", function(file, response) {
                        // Close loading dialog
                        Swal.close();

                        // Show success message
                        Swal.fire({
                            icon: 'success'
                            , title: 'Success!'
                            , text: response.message || 'File has been successfully uploaded'
                            , confirmButtonText: 'OK'
                        }).then((result) => {
                            // Close modal
                            let modal = document.getElementById('kt_modal_add_bom');
                            let bsModal = bootstrap.Modal.getInstance(modal);
                            bsModal.hide();

                            // Reload page or update table
                            window.location.reload();
                        });
                    });

                    this.on("error", function(file, errorMessage, xhr) {
                        // Close loading dialog
                        Swal.close();

                        // Show error message
                        Swal.fire({
                            icon: 'error'
                            , title: 'Upload Failed'
                            , text: typeof errorMessage === 'object' ? errorMessage.message : errorMessage
                            , confirmButtonText: 'OK'
                        });

                        // Reset button state
                        submitButton.querySelector('.indicator-label').classList.remove('d-none');
                        submitButton.querySelector('.indicator-progress').classList.add('d-none');
                        submitButton.disabled = false;
                    });
                }
            });

        });

    </script>
    @endpush
