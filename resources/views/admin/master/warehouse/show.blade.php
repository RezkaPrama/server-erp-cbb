@extends('layouts.app')
@section('title')Detail Gudang @endsection
@section('subtitle'){{ $warehouse->name }} @endsection
@section('menuUtama')Pengaturan & Master @endsection
@section('menuItem')Gudang @endsection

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
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <div id="kt_content_container" class="container-xxl">
                        <div class="card mb-6">
                            <div class="card-body pt-9 pb-0">
                                <div class="d-flex flex-wrap flex-sm-nowrap">
                                    <div class="me-7 mb-4">
                                        <div class="symbol symbol-100px symbol-lg-160px symbol-fixed">
                                            <img src="{{ asset('assets\media\illustrations\cbb\show-warehouse.png') }}" alt="image">
                                            <div class="bg-{{ $warehouse->status == 'Active' ? 'success' : 'danger' }} position-absolute rounded-circle translate-middle start-100 top-100 border border-4 border-white h-15px w-15px ms-n3 mt-n3"></div>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex align-items-center mb-2">
                                                    <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">{{ $warehouse->name }}</a>
                                                    <span class="badge badge-light-{{ $warehouse->status == 'Active' ? 'success' : 'danger' }} fw-bolder ms-2 fs-8 py-1 px-3">{{ $warehouse->status }}</span>
                                                </div>
                                                <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                                                    <span class="d-flex align-items-center text-gray-400 me-5 mb-2">
                                                        <span class="svg-icon svg-icon-4 me-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path opacity="0.3" d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z" fill="currentColor" />
                                                                <path d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z" fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                        {{ $warehouse->address ?? 'Alamat tidak tersedia' }}
                                                    </span>
                                                    <span class="d-flex align-items-center text-gray-400 me-5 mb-2">
                                                        <span class="svg-icon svg-icon-4 me-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path d="M6 21C6 21.6 6.4 22 7 22H17C17.6 22 18 21.6 18 21V20H6V21Z" fill="currentColor" />
                                                                <path opacity="0.3" d="M17 2H7C6.4 2 6 2.4 6 3V20H18V3C18 2.4 17.6 2 17 2Z" fill="currentColor" />
                                                                <path d="M12 4C11.4 4 11 4.4 11 5V8H13V5C13 4.4 12.6 4 12 4Z" fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                        {{ $warehouse->code }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="d-flex my-4">
                                                <a href="{{ route('admin.warehouse.index') }}" class="btn btn-sm btn-light me-2">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <path d="M9.60001 11H21C21.6 11 22 11.4 22 12C22 12.6 21.6 13 21 13H9.60001V11Z" fill="currentColor" />
                                                            <path opacity="0.3" d="M9.6 20V4L2.3 11.3C1.9 11.7 1.9 12.3 2.3 12.7L9.6 20Z" fill="currentColor" />
                                                        </svg>
                                                    </span>Kembali
                                                </a>
                                                <a href="#" class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#kt_modal_edit_warehouse">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor" />
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor" />
                                                        </svg>
                                                    </span>Edit
                                                </a>
                                            </div>
                                        </div>
                                        <div class="separator separator-dashed border-dark my-10"></div>

                                        <div class="d-flex flex-wrap flex-stack">
                                            <div class="d-flex flex-column flex-grow-1 pe-8">
                                                <div class="d-flex flex-wrap">
                                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{ $totalStock }}" data-kt-countup-prefix="">0</div>
                                                        </div>
                                                        <div class="fw-bold fs-6 text-gray-400">Total Stok Gudang</div>
                                                    </div>

                                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{ $totalProducts }}">0</div>
                                                        </div>
                                                        <div class="fw-bold fs-6 text-gray-400">Total Produk</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Begin::Stock Items Table -->
                        <div class="card shadow-sm mt-6">
                            <div class="card-header border-0 pt-6">
                                <div class="card-title">
                                    <h3 class="fw-bolder">Daftar Stok Produk</h3>
                                </div>
                                <div class="card-toolbar">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <input type="text" id="kt_table_search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari Produk" />
                                    </div>
                                </div>
                            </div>

                            <div class="card-body pt-0">
                                <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="kt_table_stock">
                                    <thead>
                                        <tr class="text-start text-gray-900 fw-bolder fs-7 text-uppercase gs-0">
                                            <th class="text-center min-w-200px">Nama Produk</th>

                                            @if ($isProductionWarehouse)
                                            <th class="text-center min-w-100px">Kategori</th>
                                            @else
                                            <th class="text-center min-w-100px">Barcode</th>
                                            @endif

                                            @if ($isProductionWarehouse)
                                            <th class="text-center min-w-100px">Stok</th>
                                            <th class="text-center min-w-100px">Satuan</th>
                                            <th class="text-center min-w-100px">Cones</th>
                                            @else
                                            <th class="text-center min-w-100px">Stok Pack</th>
                                            <th class="text-center min-w-100px">Stok Pcs</th>
                                            <th class="text-center min-w-100px">Satuan</th>
                                            @endif

                                            
                                            <th class="text-center text-end min-w-70px">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-bold text-gray-600">
                                        @forelse ($stocks as $stock)
                                        <tr>
                                            <td class="text-center">{{ $stock->product_name }}</td>

                                            @if ($isProductionWarehouse)
                                            <td class="text-center"><span class="badge badge-light-success">{{ $stock->product->type ?? '-' }}</span></td>
                                            @else
                                            <td class="text-center"><span class="badge badge-light-success">{{ $stock->product->barcode ?? '-' }}</span></td>
                                            @endif

                                            @if ($isProductionWarehouse)
                                            <td class="text-center">{{ number_format($stock->qty, 0, '', '') }}</td>
                                            <td class="text-center"><span class="badge badge-light-success">{{ $stock->product->id_uom ?? '-' }}</span></td>
                                            <td class="text-center">{{ number_format($stock->cones_quantity, 0, '', '') }}</td>
                                            @else
                                            <td class="text-center">{{ number_format($stock->current_quantity_pack, 0, '', '') }}</td>
                                            <td class="text-center">{{ number_format($stock->current_quantity_pcs, 0, '', '') }}</td>
                                            <td class="text-center"><span class="badge badge-light-success">{{ $stock->product->id_uom ?? '-' }}</span></td>
                                            @endif

                                            
                                            <td class="text-end">
                                                <a href="#" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1" data-bs-toggle="tooltip" title="Lihat Detail">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="currentColor" />
                                                            <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="{{ $isProductionWarehouse ? 6 : 7 }}" class="text-center text-muted">Tidak ada stok produk tersedia</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- End::Stock Items Table -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize countup.js for animated counters
    var KTCountUp = function() {
        var elements;

        var init = function() {
            elements = document.querySelectorAll('[data-kt-countup="true"]');

            if (elements) {
                elements.forEach(function(element) {
                    var options = {};

                    var value = element.getAttribute('data-kt-countup-value');
                    value = parseFloat(value.replace(/,/g, ''));

                    var prefix = element.getAttribute('data-kt-countup-prefix');
                    var suffix = element.getAttribute('data-kt-countup-suffix');

                    options = {
                        startVal: 0
                        , duration: 2
                        , prefix: prefix ? prefix : ''
                        , suffix: suffix ? suffix : ''
                        , decimals: 0
                    };

                    var count = new countUp.CountUp(element, value, options);

                    count.start();
                });
            }
        }

        return {
            init: function() {
                init();
            }
        };
    }();

    // Initialize DataTable
    var KTStockTable = function() {
        var table;

        var init = function() {
            // Set up the datatable
            table = $('#kt_table_stock').DataTable({
                "info": false
                , 'order': []
                , "pageLength": 10
                , "lengthChange": true
                , "searching": true
                , "ordering": true
            });

            // Search functionality
            $('#kt_table_search').on('keyup', function() {
                table.search($(this).val()).draw();
            });
        }

        return {
            init: function() {
                init();
            }
        };
    }();

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTCountUp.init();
        KTStockTable.init();
    });

</script>
@endpush
