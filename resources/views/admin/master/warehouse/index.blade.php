@extends('layouts.app')
@section('title')Manajemen Gudang @endsection
@section('subtitle')List Gudang @endsection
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
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex align-items-center mb-2">
                                                    <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">Menu List Gudang & Stock</a>
                                                    <a href="#">
                                                        <span class="svg-icon svg-icon-1 svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                                <path d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z" fill="#00A3FF" />
                                                                <path class="permanent" d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z" fill="white" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="d-flex my-4">
                                                <a href="#" class="btn btn-sm btn-light me-2" id="kt_user_follow_button">
                                                    <span class="svg-icon svg-icon-3 d-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <path opacity="0.3" d="M10 18C9.7 18 9.5 17.9 9.3 17.7L2.3 10.7C1.9 10.3 1.9 9.7 2.3 9.3C2.7 8.9 3.29999 8.9 3.69999 9.3L10.7 16.3C11.1 16.7 11.1 17.3 10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor" />
                                                            <path d="M10 18C9.7 18 9.5 17.9 9.3 17.7C8.9 17.3 8.9 16.7 9.3 16.3L20.3 5.3C20.7 4.9 21.3 4.9 21.7 5.3C22.1 5.7 22.1 6.30002 21.7 6.70002L10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                    <span class="indicator-label">Detail</span>
                                                    <span class="indicator-progress">Please wait...
                                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="separator separator-dashed border-dark my-10"></div>

                                        <div class="d-flex flex-wrap flex-stack">
                                            <div class="d-flex flex-column flex-grow-1 pe-8">
                                                <div class="d-flex flex-wrap">
                                                    <div class="border border-gray-900 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{ number_format($warehouses->sum('total_stock'), 0, '', '') }}" data-kt-countup-prefix="">0</div>
                                                        </div>
                                                        <div class="fw-bold fs-6 text-gray-400">Stok Semua Gudang</div>
                                                    </div>

                                                    <div class="border border-gray-900 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-primary me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{ number_format($warehouses->count(), 0, '', '') }}">0</div>
                                                        </div>
                                                        <div class="fw-bold fs-6 text-gray-400">Total Gudang</div>
                                                    </div>

                                                    <div class="border border-gray-900 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="{{ $warehouses->sum('total_products') }}" data-kt-countup-prefix="">0</div>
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
                        
                        <div class="d-flex flex-wrap flex-stack mb-6">
                            <h3 class="fw-bolder my-2">List Gudang</h3>
                            <div class="d-flex flex-wrap my-2">
                                <a href="#" class="btn btn-primary btn-sm disabled" data-bs-toggle="modal" data-bs-target="#kt_modal_create_warehouse">Tambah Gudang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Begin::Row Warehouses -->
            <div class="row g-6 g-xl-9 mt-10">
                @foreach ($warehouses as $warehouse)
                <div class="col-md-6 col-xxl-4">
                    <div class="card shadow-lg">
                        <div class="card-body d-flex flex-center flex-column p-9">
                            <div class="symbol symbol-65px symbol-circle mb-5">
                                <img src="{{ asset('assets\media\illustrations\cbb\warehouse.png') }}" alt="image">
                                <div class="bg-{{ $warehouse->status == 'Active' ? 'success' : 'danger' }} position-absolute rounded-circle translate-middle start-100 top-100 border border-4 border-white h-15px w-15px ms-n3 mt-n3"></div>
                            </div>
                            
                            <a href="#" class="fs-4 text-gray-800 text-hover-primary fw-bolder mb-0">{{ $warehouse->name }}</a>
                            <div class="fw-bold text-gray-400 mb-6">{{ $warehouse->code }}</div>
                            
                            <div class="d-flex flex-center flex-wrap mb-5">
                                <div class="border border-dashed rounded min-w-125px py-3 px-4 mx-3 mb-3">
                                    <div class="fs-6 fw-bolder text-gray-800">{{ number_format($warehouse->total_stock, 0, '', '') }}</div>
                                    <div class="fw-bold text-gray-700">Total Stok</div>
                                </div>
                                
                                <div class="border border-dashed rounded min-w-125px py-3 px-4 mx-3 mb-3">
                                    <div class="fs-6 fw-bolder text-gray-800">{{ $warehouse->total_products }}</div>
                                    <div class="fw-bold text-gray-700">Jumlah Produk</div>
                                </div>
                            </div>
                            
                            <a href="{{ route('admin.warehouse.show', $warehouse->id_warehouse) }}" class="btn btn-sm btn-light-primary">
                                <span class="svg-icon svg-icon-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M10 18C9.7 18 9.5 17.9 9.3 17.7L2.3 10.7C1.9 10.3 1.9 9.7 2.3 9.3C2.7 8.9 3.29999 8.9 3.69999 9.3L10.7 16.3C11.1 16.7 11.1 17.3 10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor"></path>
                                        <path d="M10 18C9.7 18 9.5 17.9 9.3 17.7C8.9 17.3 8.9 16.7 9.3 16.3L20.3 5.3C20.7 4.9 21.3 4.9 21.7 5.3C22.1 5.7 22.1 6.30002 21.7 6.70002L10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor"></path>
                                    </svg>
                                </span>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- End::Row Warehouses -->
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
                        startVal: 0,
                        duration: 2,
                        prefix: prefix ? prefix : '',
                        suffix: suffix ? suffix : '',
                        decimals: 0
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

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTCountUp.init();
    });
</script>
@endpush