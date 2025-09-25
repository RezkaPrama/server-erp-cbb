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
                                <th>Aksi</th>
                                <th>Tanggal</th>
                                <th>Customer</th>
                                <th>Nomor Invoice</th>
                                <th>Jenis Pembayaran</th>
                                <th>Jumlah Bayar</th>
                                <th>Status</th>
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

<!-- Modal Detail Pembayaran -->
<div class="modal fade" id="paymentDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Verifikasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-5">
                            <h6 class="fw-bold">Informasi Pembayaran</h6>
                            <table class="table table-row-dashed">
                                <tr>
                                    <th>ID Pembayaran</th>
                                    <td id="modal-payment-id"></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <td id="modal-payment-date"></td>
                                </tr>
                                <tr>
                                    <th>Jumlah Pembayaran</th>
                                    <td id="modal-payment-amount"></td>
                                </tr>
                                <tr>
                                    <th>Jenis Pembayaran</th>
                                    <td id="modal-payment-type"></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td id="modal-payment-status"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-5">
                            <h6 class="fw-bold">Informasi Customer</h6>
                            <table class="table table-row-dashed">
                                <tr>
                                    <th>Nama Customer</th>
                                    <td id="modal-customer-name"></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td id="modal-customer-email"></td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td id="modal-customer-phone"></td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td id="modal-customer-address"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="separator my-5"></div>
                
                <div class="row">
                    <div class="col-12">
                        <h6 class="fw-bold">Detail Invoice</h6>
                        <table class="table table-row-dashed">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    {{-- <th>No Faktur</th> --}}
                                    <th>No Bayar</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Total Bayar</th>
                                    <th>Jumlah Dibayar</th>
                                </tr>
                            </thead>
                            <tbody id="modal-invoice-details">
                                <!-- Invoice details will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bukti Pembayaran (jika ada) -->
                <div class="row mt-5">
                    <div class="col-12">
                        <h6 class="fw-bold">Bukti Pembayaran</h6>
                        <div class="text-center" id="payment-proof-container">
                            <img id="payment-proof-image" class="img-fluid rounded" style="max-height: 300px;" src="" alt="Bukti Pembayaran">
                        </div>
                        <div class="d-none" id="no-payment-proof">
                            <div class="alert alert-warning">
                                Tidak ada bukti pembayaran yang diunggah.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                
                <!-- Tombol verifikasi hanya ditampilkan jika status PENDING -->
                <div id="verification-actions" class="d-none">
                    @can('payment verification.verifikasi')
                    <button type="button" class="btn btn-success" id="btn-verify-payment">Verifikasi</button>
                    @endcan
                    
                    @can('payment verification.verifikasi')
                    <button type="button" class="btn btn-danger" id="btn-reject-payment">Tolak</button>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Verifikasi -->
<div class="modal fade" id="verifyConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Verifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin memverifikasi pembayaran ini?</p>
                <input type="hidden" id="verify-payment-id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirm-verify">Ya, Verifikasi</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Penolakan -->
<div class="modal fade" id="rejectConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menolak pembayaran ini?</p>
                <div class="mb-3">
                    <label for="reject-reason" class="form-label">Alasan Penolakan</label>
                    <textarea class="form-control" id="reject-reason" rows="3" required></textarea>
                </div>
                <input type="hidden" id="reject-payment-id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-reject">Ya, Tolak</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Helper functions
        function formatRupiah(angka) {
            const number_string = angka.toString().replace(/[^,\d]/g, '');
            const split = number_string.split(',');
            const sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                const separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return 'Rp ' + rupiah;
        }

        // Initialize DataTable
        "use strict";

        var KTDatatablesButtons = function() {
            // Shared variables
            var table;
            var datatable;

            const initDatatable = function() {
                datatable = $('#payment-verification-table').DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                    , ajax: "{{ route('payment-verification.index') }}"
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
                            data: 'tgl_bayar'
                            , name: 'tgl_bayar'
                            , className: 'text-center'
                        }
                        , {
                            data: 'nama_pelanggan'
                            , name: 'nama_pelanggan'
                            , className: 'text-center'
                        }
                        // ,{
                        //     data: 'no_penjualan',
                        //     name: 'no_penjualan',
                        //     className: 'text-center',
                        //     render: function(data) {
                        //         return '<span class="badge badge-light-info">' + data + '</span>';
                        //     }
                        // },
                        , {
                            data: 'no_bayar'
                            , name: 'no_bayar'
                            , className: 'text-center'
                        }
                        , {
                            data: 'payment_type'
                            , name: 'payment_type'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'total_rupiah'
                            , name: 'total_rupiah'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                        , {
                            data: 'status_posting'
                            , name: 'status_posting'
                            , className: 'text-center'
                            , render: function(data) {
                                return data;
                            }
                        }
                    , ]
                    , "info": false
                    , 'order': []
                    , 'pageLength': 10
                    , drawCallback: function(settings) {
                            // Akses data total_payments dari response dan tampilkan ke elemen dengan ID total-payment-amount
                            if (settings.json && settings.json.total_payments) {
                                $('#total-payment-amount').text(settings.json.total_payments);
                            }
                        }
                , });

                datatable.on('draw', function() {
                    KTMenu.createInstances();
                    handleDeleteRows();
                });
            }

            // Hook export buttons
            const exportButtons = () => {
                const documentTitle = 'List Pembayaran';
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
                }).container().appendTo($('#payment-verification-table_export'));

                const exportButtons = document.querySelectorAll('#payment-verification-table_export_menu [data-kt-export]');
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
                    table = document.querySelector('#payment-verification-table');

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

        // Handle search
        const searchInput = document.querySelector('input[data-kt-filter="search"]');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                table.search(this.value).draw();
            });
        }

        // Handle filter button
        const filterButton = document.querySelector('[data-kt-user-table-filter="filter"]');
        if (filterButton) {
            filterButton.addEventListener('click', function() {
                table.ajax.reload();
            });
        }

        // Handle filter reset
        const resetButton = document.querySelector('[data-kt-user-table-filter="reset"]');
        if (resetButton) {
            resetButton.addEventListener('click', function() {
                const statusSelect = document.querySelector('select[data-kt-user-table-filter="status"]');
                const paymentTypeSelect = document.querySelector('select[data-kt-user-table-filter="payment-type"]');
                
                if (statusSelect) {
                    statusSelect.value = '';
                    // Trigger change event manually
                    const event = new Event('change');
                    statusSelect.dispatchEvent(event);
                }
                
                if (paymentTypeSelect) {
                    paymentTypeSelect.value = '';
                    // Trigger change event manually
                    const event = new Event('change');
                    paymentTypeSelect.dispatchEvent(event);
                }
                
                table.ajax.reload();
            });
        }

        // Handle view payment details
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('btn-view-payment') || 
                (e.target.parentElement && e.target.parentElement.classList.contains('btn-view-payment'))) {
                
                const button = e.target.classList.contains('btn-view-payment') ? e.target : e.target.parentElement;
                const paymentId = button.dataset.id;
                
                // Show loading state
                Swal.fire({
                    title: 'Loading...',
                    text: 'Mengambil data pembayaran',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Fetch payment details using fetch API
                fetch("{{ route('payment-verification.show', '') }}/" + paymentId, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(response => {
                    Swal.close();
                    
                    // Populate modal with payment details
                    document.getElementById('modal-payment-id').textContent = response.payment.id;
                    document.getElementById('modal-payment-date').textContent = response.payment.payment_date;
                    document.getElementById('modal-payment-amount').textContent = formatRupiah(response.payment.amount);
                    document.getElementById('modal-payment-type').textContent = response.payment.payment_type;
                    
                    // Set payment status with badge
                    let statusBadge = '';
                    if (response.payment.status === 'PENDING') {
                        statusBadge = '<span class="badge badge-light-warning">Pending</span>';
                    } else if (response.payment.status === 'VERIFIED') {
                        statusBadge = '<span class="badge badge-light-success">Verified</span>';
                    } else if (response.payment.status === 'REJECTED') {
                        statusBadge = '<span class="badge badge-light-danger">Rejected</span>';
                    }
                    document.getElementById('modal-payment-status').innerHTML = statusBadge;
                    
                    // Customer info
                    document.getElementById('modal-customer-name').textContent = response.customer.name;
                    document.getElementById('modal-customer-email').textContent = response.customer.email;
                    document.getElementById('modal-customer-phone').textContent = response.customer.phone;
                    document.getElementById('modal-customer-address').textContent = response.customer.address;
                    
                    // Invoice details
                    let invoiceHtml = '';
                    response.invoices.forEach((invoice, index) => {
                        invoiceHtml += '<tr>';
                        invoiceHtml += '<td>' + (index + 1) + '</td>';
                        invoiceHtml += '<td>' + invoice.invoice_number + '</td>';
                        invoiceHtml += '<td>' + invoice.invoice_date + '</td>';
                        invoiceHtml += '<td>' + formatRupiah(invoice.total_amount) + '</td>';
                        invoiceHtml += '<td>' + formatRupiah(invoice.paid_amount) + '</td>';
                        invoiceHtml += '</tr>';
                    });
                    document.getElementById('modal-invoice-details').innerHTML = invoiceHtml;
                    
                    // Payment proof
                    if (response.payment.proof_image) {
                        document.getElementById('payment-proof-image').src = response.payment.proof_image;
                        document.getElementById('payment-proof-container').classList.remove('d-none');
                        document.getElementById('no-payment-proof').classList.add('d-none');
                    } else {
                        document.getElementById('payment-proof-container').classList.add('d-none');
                        document.getElementById('no-payment-proof').classList.remove('d-none');
                    }
                    
                    // Show/hide verification buttons based on status
                    if (response.payment.status === 'PENDING') {
                        document.getElementById('verification-actions').classList.remove('d-none');
                        document.getElementById('verify-payment-id').value = response.payment.id;
                        document.getElementById('reject-payment-id').value = response.payment.id;
                    } else {
                        document.getElementById('verification-actions').classList.add('d-none');
                    }
                    
                    // Show modal using Bootstrap's modal API
                    const paymentDetailModal = new bootstrap.Modal(document.getElementById('paymentDetailModal'));
                    paymentDetailModal.show();
                })
                .catch(error => {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Gagal mengambil data pembayaran',
                    });
                });
            }
        });

        // Handle verify payment button
        const btnVerifyPayment = document.getElementById('btn-verify-payment');
        if (btnVerifyPayment) {
            btnVerifyPayment.addEventListener('click', function() {
                const verifyConfirmModal = new bootstrap.Modal(document.getElementById('verifyConfirmModal'));
                verifyConfirmModal.show();
                
                const paymentDetailModal = bootstrap.Modal.getInstance(document.getElementById('paymentDetailModal'));
                paymentDetailModal.hide();
            });
        }
        
        // Handle reject payment button
        const btnRejectPayment = document.getElementById('btn-reject-payment');
        if (btnRejectPayment) {
            btnRejectPayment.addEventListener('click', function() {
                const rejectConfirmModal = new bootstrap.Modal(document.getElementById('rejectConfirmModal'));
                rejectConfirmModal.show();
                
                const paymentDetailModal = bootstrap.Modal.getInstance(document.getElementById('paymentDetailModal'));
                paymentDetailModal.hide();
            });
        }
        
        // Handle confirm verification
        const confirmVerify = document.getElementById('confirm-verify');
        if (confirmVerify) {
            confirmVerify.addEventListener('click', function() {
                const paymentId = document.getElementById('verify-payment-id').value;
                
                // Using fetch API instead of $.ajax
                fetch("{{ route('payment-verification.verify', '') }}/" + paymentId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                })
                .then(response => response.json())
                .then(response => {
                    const verifyConfirmModal = bootstrap.Modal.getInstance(document.getElementById('verifyConfirmModal'));
                    verifyConfirmModal.hide();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Pembayaran berhasil diverifikasi',
                    }).then(() => {
                        table.ajax.reload();
                    });
                })
                .catch(error => {
                    const verifyConfirmModal = bootstrap.Modal.getInstance(document.getElementById('verifyConfirmModal'));
                    verifyConfirmModal.hide();
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Gagal memverifikasi pembayaran',
                    });
                });
            });
        }
        
        // Handle confirm rejection
        const confirmReject = document.getElementById('confirm-reject');
        if (confirmReject) {
            confirmReject.addEventListener('click', function() {
                const paymentId = document.getElementById('reject-payment-id').value;
                const reason = document.getElementById('reject-reason').value;
                
                if (!reason) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Mohon isi alasan penolakan',
                    });
                    return;
                }
                
                // Using fetch API instead of $.ajax
                fetch("{{ route('payment-verification.reject', '') }}/" + paymentId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        reason: reason
                    })
                })
                .then(response => response.json())
                .then(response => {
                    const rejectConfirmModal = bootstrap.Modal.getInstance(document.getElementById('rejectConfirmModal'));
                    rejectConfirmModal.hide();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Pembayaran berhasil ditolak',
                    }).then(() => {
                        // Reset form
                        document.getElementById('reject-reason').value = '';
                        table.ajax.reload();
                    });
                })
                .catch(error => {
                    const rejectConfirmModal = bootstrap.Modal.getInstance(document.getElementById('rejectConfirmModal'));
                    rejectConfirmModal.hide();
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Gagal menolak pembayaran',
                    });
                });
            });
        }
    });
</script>
@endpush