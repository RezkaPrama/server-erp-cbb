@extends('layouts.app')
@section('title')Akun Perkiraan @endsection
@section('subtitle')Daftar Akun Perkiraan @endsection
@section('menuUtama')Keuangan @endsection
@section('menuItem')Akun Perkiraan @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">
@endsection

@push('styles')
<style>
    #coa-table {
        width: 100% !important;
    }

    #coa-table th,
    #coa-table td {
        min-width: 80px !important;
        white-space: nowrap !important;
    }

    /* Tambahkan style untuk scroll container */
    .dataTables_scrollBody {
        max-height: 60vh !important;
        /* Tinggi maksimum container */
        overflow-y: auto !important;
    }

    /* Indikator loading */
    .dataTables_scrollBody:after {
        content: "Scroll untuk memuat data selanjutnya";
        display: block;
        text-align: center;
        padding: 10px;
        color: #6c757d;
    }

    /* Style untuk baris indent */
    .table-row-indent {
        background-color: #f9f9f9;
    }

    /* Spinner loading */
    .dt-loader {
        display: flex;
        justify-content: center;
        padding: 1rem;
    }

    .summary-card {
        transition: all 0.3s ease;
    }

    .summary-card:hover {
        box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.08);
    }

    .summary-table td, .summary-table th {
        padding: 0.75rem 1rem;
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
            <div class="card shadow-lg mb-5">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder fs-3 mb-1">Summary Saldo per Kategori Akun</span>
                        </h3>
                    </div>
                </div>
                <!--end::Card header-->
                
                <!--begin::Card body-->
                <div class="card-body py-4">
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
                            <thead>
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 min-w-200px">Kategori Akun</th>
                                    <th class="text-end min-w-150px">Total Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categorySummary as $summary)
                                <tr>
                                    <td class="ps-4">{{ $summary->name }}</td>
                                    <td class="text-end">{{ number_format($summary->total_balance, 2, ',', '.') }}</td>
                                </tr>
                                @endforeach
                                <tr class="fw-bold">
                                    <td class="ps-4">Total Keseluruhan</td>
                                    <td class="text-end">{{ number_format($grandTotal, 2, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->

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
                        <div id="kt_datatable_coa_export" class="d-none"></div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Filter-->
                            <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="currentColor"></path>
                                    </svg>
                                </span>Filter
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
                                    <div class="mb-5">
                                        <label class="form-label fs-6 fw-bold">Kategori:</label>
                                        <select class="form-select form-select-solid fw-bolder" data-kt-select2="true" data-placeholder="Pilih Kategori" data-allow-clear="true" data-kt-user-table-filter="category" data-hide-search="true">
                                            <option value="">Semua</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id_coa_category }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="mb-5">
                                        <label class="form-label fs-6 fw-bold">Status:</label>
                                        <select class="form-select form-select-solid fw-bolder" data-kt-select2="true" data-placeholder="Pilih Status" data-allow-clear="true" data-kt-user-table-filter="status" data-hide-search="true">
                                            <option value="">Semua</option>
                                            <option value="Aktif">Aktif</option>
                                            <option value="Draft">Draft</option>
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

                            <button type="button" id="btn-print" class="btn btn-light-primary me-3">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M18.1 13H5.9C5.4 13 4.9 13.5 4.9 14V18C4.9 18.5 5.4 19 5.9 19H18.1C18.6 19 19.1 18.5 19.1 18V14C19.1 13.5 18.6 13 18.1 13ZM16.6 18.1H7.4C7.2 18.1 7 17.9 7 17.7V14.3C7 14.1 7.2 13.9 7.4 13.9H16.6C16.8 13.9 17 14.1 17 14.3V17.7C17 17.9 16.8 18.1 16.6 18.1Z" fill="currentColor"/>
                                        <path d="M19.1 4.9C19.1 4.4 18.6 3.9 18.1 3.9H5.9C5.4 3.9 4.9 4.4 4.9 4.9V8.9C4.9 9.4 5.4 9.9 5.9 9.9H18.1C18.6 9.9 19.1 9.4 19.1 8.9V4.9ZM17 5.9C17 5.7 17.2 5.5 17.4 5.5H18.6C18.8 5.5 19 5.7 19 5.9V7.1C19 7.3 18.8 7.5 18.6 7.5H17.4C17.2 7.5 17 7.3 17 7.1V5.9Z" fill="currentColor"/>
                                    </svg>
                                </span>Cetak
                            </button>

                            {{-- <button type="button" id="btn-print-direct" class="btn btn-light-primary me-3">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M18.1 13H5.9C5.4 13 4.9 13.5 4.9 14V18C4.9 18.5 5.4 19 5.9 19H18.1C18.6 19 19.1 18.5 19.1 18V14C19.1 13.5 18.6 13 18.1 13ZM16.6 18.1H7.4C7.2 18.1 7 17.9 7 17.7V14.3C7 14.1 7.2 13.9 7.4 13.9H16.6C16.8 13.9 17 14.1 17 14.3V17.7C17 17.9 16.8 18.1 16.6 18.1Z" fill="currentColor" />
                                        <path d="M19.1 4.9C19.1 4.4 18.6 3.9 18.1 3.9H5.9C5.4 3.9 4.9 4.4 4.9 4.9V8.9C4.9 9.4 5.4 9.9 5.9 9.9H18.1C18.6 9.9 19.1 9.4 19.1 8.9V4.9ZM17 5.9C17 5.7 17.2 5.5 17.4 5.5H18.6C18.8 5.5 19 5.7 19 5.9V7.1C19 7.3 18.8 7.5 18.6 7.5H17.4C17.2 7.5 17 7.3 17 7.1V5.9Z" fill="currentColor" />
                                    </svg>
                                </span>Cetak Langsung
                            </button> --}}

                            <!--begin::Add coa-->
                            <a href="{{ route('coa.create') }}" class="btn btn-primary">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M5 8.04999L11.8 11.95V19.85L5 15.85V8.04999Z" fill="currentColor" />
                                        <path d="M20.1 6.65L12.3 2.15C12 1.95 11.6 1.95 11.3 2.15L3.5 6.65C3.2 6.85 3 7.15 3 7.45V16.45C3 16.75 3.2 17.15 3.5 17.25L11.3 21.75C11.5 21.85 11.6 21.85 11.8 21.85C12 21.85 12.1 21.85 12.3 21.75L20.1 17.25C20.4 17.05 20.6 16.75 20.6 16.45V7.45C20.6 7.15 20.4 6.75 20.1 6.65ZM5 15.85V7.95L11.8 4.05L18.6 7.95L11.8 11.95L5 15.85Z" fill="currentColor" />
                                    </svg>
                                </span>Tambah Akun
                            </a>
                            <!--end::Add coa-->

                            <!--begin::Category-->
                            {{-- <a href="{{ route('coa-category.index') }}" class="btn btn-light-primary ms-3">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M5 8.04999L11.8 11.95V19.85L5 15.85V8.04999Z" fill="currentColor" />
                                    <path d="M20.1 6.65L12.3 2.15C12 1.95 11.6 1.95 11.3 2.15L3.5 6.65C3.2 6.85 3 7.15 3 7.45V16.45C3 16.75 3.2 17.15 3.5 17.25L11.3 21.75C11.5 21.85 11.6 21.85 11.8 21.85C12 21.85 12.1 21.85 12.3 21.75L20.1 17.25C20.4 17.05 20.6 16.75 20.6 16.45V7.45C20.6 7.15 20.4 6.75 20.1 6.65ZM5 15.85V7.95L11.8 4.05L18.6 7.95L11.8 11.95L5 15.85Z" fill="currentColor" />
                                </svg>
                            </span>Kelola Tipe Akun
                            </a> --}}
                            <!--end::Category-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <div class="card-body py-4">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="coa-table">
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                {{-- <th class="text-center">#</th> --}}
                                {{-- <th class="text-center">Aksi</th> --}}
                                <th class="text-center">Kode</th>
                                <th class="text-center">Nama Akun</th>
                                <th class="text-center">Tipe Akun</th>
                                {{-- <th class="text-center">Parent</th> --}}
                                {{-- <th class="text-center">Saldo Normal</th> --}}
                                <th class="text-center">Saldo</th>
                                {{-- <th class="text-center">Status</th>
                                <th class="text-center">Deskripsi</th> --}}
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
{{-- <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/scroller/2.0.5/js/dataTables.scroller.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        var KTDatatablesButtons = function() {
            // Shared variables
            var table;
            var datatable;

            const initDatatable = function() {
                // Tambahkan CSS untuk scroll indicator
                $('<style>.dataTables_scrollBody:after { content: "Scroll untuk memuat lebih banyak"; display: block; text-align: center; padding: 10px; color: #6c757d; }</style>').appendTo('head');

                datatable = $('#coa-table').DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                    , scrollY: '60vh', // Set tinggi tabel agar scroll bisa bekerja
                    scrollCollapse: true
                    , scroller: {
                        loadingIndicator: true, // Menampilkan indikator loading
                        displayBuffer: 10, // Jumlah baris yang di-buffer
                    }
                    , deferRender: true, // Meningkatkan performa untuk data besar
                    paging: true
                    , pageLength: 10
                    , dom: '<"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i>>', // Hilangkan kontrol paging
                    ajax: {
                        url: "{{ route('coa.index') }}"
                        , data: function(d) {
                            d.category = $('[data-kt-user-table-filter="category"]').val();
                            d.status = $('[data-kt-user-table-filter="status"]').val();
                        }
                    }
                    , columns: [
                        // {
                        //     data: 'DT_RowIndex',
                        //     name: 'DT_RowIndex',
                        //     orderable: false,
                        //     searchable: false
                        // },
                        {
                            data: 'code'
                            , name: 'code'
                            , render: function(data, type, row) {
                                const isParent = !row.parent_name || row.parent_name === '-';

                                if (isParent) {
                                    return `<span class="text-start d-block">${data}</span>`;
                                } else {
                                    return `<span class="text-center d-block">${data}</span>`;
                                }
                            }
                        }
                        , {
                            data: 'name'
                            , name: 'name'
                        },
                        // {
                        //     data: 'name',
                        //     name: 'name',
                        //     render: function(data, type, row) {
                        //         // Jika child, bisa ditambahkan indent atau indikator visual
                        //         const isChild = row.parent_name && row.parent_name !== '-';
                        //         if (isChild) {
                        //             return `<span class="ms-3">└─ ${data}</span>`;
                        //         }
                        //         return data;
                        //     }
                        // },
                        {
                            data: 'category_name'
                            , name: 'category_name'
                            , className: 'text-center'
                            , orderable: true
                        },
                        // {
                        //     data: 'parent_name',
                        //     name: 'parent_name',
                        //     className: 'text-center'
                        // },
                        // {
                        //     data: 'normal_balance',
                        //     name: 'normal_balance',
                        //     className: 'text-center'
                        // },
                        {
                            data: 'balance_formatted'
                            , name: 'balance'
                            , className: 'text-end'
                        }
                        // {
                        //     data: 'status_badge',
                        //     name: 'status',
                        //     className: 'text-center',
                        //     render: function(data) {
                        //         return data;
                        //     },
                        //     escapeHtml: false
                        // },
                        // {
                        //     data: 'description',
                        //     name: 'description'
                        // }
                    ]
                    , "info": true
                    , 'order': [],
                    // 'language': {
                    //     'url': '//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json',
                    //     'loadingRecords': 'Memuat data...',
                    //     'processing': '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
                    // },
                    rowCallback: function(row, data) {
                        // Opsional: Tambahkan kelas atau format khusus pada baris
                        if (data.parent_name && data.parent_name !== '-') {
                            $(row).addClass('table-row-indent');
                        }
                    }
                });

                datatable.on('draw', function() {
                    KTMenu.createInstances();
                    handleDeleteRows();
                });

                // Tambahkan listener untuk memantau scroll
                $('.dataTables_scrollBody').on('scroll', function() {
                    var scrollHeight = $(this)[0].scrollHeight;
                    var scrollTop = $(this).scrollTop();
                    var clientHeight = $(this).height();

                    // Jika scroll mendekati akhir (misalnya, tersisa 100px)
                    if (scrollHeight - scrollTop - clientHeight < 100) {
                        // Scroller extension akan menangani load more secara otomatis
                        // Tapi bisa ditambahkan logika tambahan di sini jika diperlukan
                        console.log('Loading more data...');
                    }
                });
            }

            // Search Datatable
            const handleSearchDatatable = () => {
                const filterSearch = document.querySelector('[data-kt-filter="search"]');
                filterSearch.addEventListener('keyup', function(e) {
                    datatable.search(e.target.value).draw();
                });
            }

            // Filter Datatable
            const handleFilterDatatable = () => {
                // Select filter options
                const filterButton = document.querySelector('[data-kt-user-table-filter="filter"]');
                filterButton.addEventListener('click', function() {
                    datatable.ajax.reload();
                });

                // Reset filter
                const resetButton = document.querySelector('[data-kt-user-table-filter="reset"]');
                resetButton.addEventListener('click', function() {
                    // Reset category
                    const filterCategory = document.querySelector('[data-kt-user-table-filter="category"]');
                    $(filterCategory).val('').trigger('change');

                    // Reset status
                    const filterStatus = document.querySelector('[data-kt-user-table-filter="status"]');
                    $(filterStatus).val('').trigger('change');

                    // Reset datatable
                    datatable.ajax.reload();
                });
            }

            // Delete handler
            const handleDeleteRows = () => {
                // Shared function to delete item
                const deleteItem = (id, token) => {
                    Swal.fire({
                        text: "Apakah Anda yakin akan menghapus akun ini?"
                        , icon: "warning"
                        , showCancelButton: true
                        , buttonsStyling: false
                        , confirmButtonText: "Ya, hapus!"
                        , cancelButtonText: "Tidak, batal"
                        , customClass: {
                            confirmButton: "btn fw-bold btn-danger"
                            , cancelButton: "btn fw-bold btn-active-light-primary"
                        }
                    }).then(function(result) {
                        if (result.value) {
                            $.ajax({
                                url: `/coa/${id}`
                                , type: 'DELETE'
                                , data: {
                                    _token: token
                                }
                                , success: function(response) {
                                    if (response.success) {
                                        Swal.fire({
                                            text: response.message || "Akun berhasil dihapus!"
                                            , icon: "success"
                                            , buttonsStyling: false
                                            , confirmButtonText: "Ok!"
                                            , customClass: {
                                                confirmButton: "btn fw-bold btn-primary"
                                            }
                                        }).then(function() {
                                            // Refresh datatable
                                            datatable.ajax.reload();
                                        });
                                    } else {
                                        Swal.fire({
                                            text: response.message || "Gagal menghapus akun!"
                                            , icon: "error"
                                            , buttonsStyling: false
                                            , confirmButtonText: "Ok!"
                                            , customClass: {
                                                confirmButton: "btn fw-bold btn-primary"
                                            }
                                        });
                                    }
                                }
                                , error: function(xhr) {
                                    Swal.fire({
                                        text: "Terjadi kesalahan saat menghapus akun!"
                                        , icon: "error"
                                        , buttonsStyling: false
                                        , confirmButtonText: "Ok!"
                                        , customClass: {
                                            confirmButton: "btn fw-bold btn-primary"
                                        }
                                    });
                                }
                            });
                        }
                    });
                };

                // Click event for delete buttons
                $(document).on('click', '.delete-btn', function() {
                    const button = $(this);
                    const form = button.closest('form');
                    const id = form.attr('action').split('/').pop();
                    const token = form.find('input[name="_token"]').val();

                    deleteItem(id, token);
                });
            };

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#coa-table');

                    if (!table) {
                        return;
                    }

                    initDatatable();
                    handleSearchDatatable();
                    handleFilterDatatable();
                    handleDeleteRows();
                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function() {
            KTDatatablesButtons.init();
        });

        document.querySelector('#btn-print').addEventListener('click', function() {
            // Ambil nilai filter
            const category = document.querySelector('[data-kt-user-table-filter="category"]').value;
            const status = document.querySelector('[data-kt-user-table-filter="status"]').value;

            // Buat URL cetak dengan parameter filter
            let printUrl = "{{ route('coa.print') }}";
            let params = [];

            if (category) {
                params.push(`category=${category}`);
            }

            if (status) {
                params.push(`status=${status}`);
            }

            if (params.length > 0) {
                printUrl += '?' + params.join('&');
            }

            // Buka jendela cetak
            window.open(printUrl, '_blank', 'width=800,height=600');
        });
    });

</script>
@endpush
