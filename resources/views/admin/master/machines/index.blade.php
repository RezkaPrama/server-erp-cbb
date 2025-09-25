@extends('layouts.app')
@section('title'){{ $status ? $status : 'Semua' }} @endsection
@section('subtitle')Mesin @endsection
@section('menuUtama')Master Data @endsection
@section('menuItem'){{ $status ? $status : 'Semua' }} Mesin @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        Daftar Mesin {{ $status ? $status : '' }}
                    </h5>
                    <div>
                        <a href="{{ route('admin.mesin.create') }}" class="btn btn-primary">
                            <i class="ph-plus-circle me-1"></i> Tambah Mesin
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="mb-5">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    @foreach($statuses as $key => $value)
                                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button id="filterBtn" class="btn btn-primary me-2">Filter</button>
                                <button id="resetBtn" class="btn btn-secondary">Reset</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="machineTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th width="5%">No</th>
                                    <th width="20%">Nama Mesin</th>
                                    <th width="20%">Type Mesin</th>
                                    <th width="20%">Rpm</th>
                                    <th width="20%">Target</th>
                                    <th width="20%">Ukuran</th>
                                    <th width="20%">SKU Index </th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- DataTable will fill this -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        var KTDatatablesMachineButtons = function() {
            // Shared variables
            var table;
            var datatable;

            // Private functions
            const initDatatable = function() {
                datatable = $(table).DataTable({
                    processing: true,
                    serverSide: true,
                    scrollX: true,
                    ajax: {
                        url: "{{ route('admin.mesin.index') }}",
                        data: function(d) {
                            d.status = $('#status').val();
                        }
                    },
                    columns: [
                        {
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'machine_type',
                            name: 'machine_type'
                        },
                        {
                            data: 'rpm',
                            name: 'rpm'
                        },
                        {
                            data: 'target',
                            name: 'target'
                        },
                        {
                            data: 'ukuran',
                            name: 'ukuran'
                        },
                        {
                            data: 'sku',
                            name: 'sku',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'status_badge',
                            name: 'status',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    'order': [],
                    'pageLength': 10
                });

                datatable.on('draw', function() {
                    // Handle delete button clicks
                    $('.delete-btn').on('click', function() {
                        const form = $(this).closest('form');
                        
                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: "Data mesin akan dihapus permanen!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                    
                    if (typeof KTMenu !== 'undefined') {
                        KTMenu.createInstances();
                    }
                });
            }

            // Search Datatable
            const handleSearchDatatable = () => {
                const filterSearch = document.querySelector('[data-kt-filter="search"]');
                if (filterSearch) {
                    filterSearch.addEventListener('keyup', function(e) {
                        datatable.search(e.target.value).draw();
                    });
                }
            }

            // Filter functions
            const handleFilters = () => {
                // Filter button click
                const filterBtn = document.querySelector('#filterBtn');
                if (filterBtn) {
                    filterBtn.addEventListener('click', function() {
                        datatable.ajax.reload();
                    });
                }

                // Reset button click
                const resetBtn = document.querySelector('#resetBtn');
                if (resetBtn) {
                    resetBtn.addEventListener('click', function() {
                        document.querySelector('#status').value = '';
                        datatable.ajax.reload();
                    });
                }
            }

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#machineTable');

                    if (!table) {
                        return;
                    }

                    initDatatable();
                    handleSearchDatatable();
                    handleFilters();
                }
            };
        }();

        // On document ready
        KTUtil.onDOMContentLoaded(function() {
            KTDatatablesMachineButtons.init();
        });
        
        // Display success message if exists
        @if(session('success'))
            Swal.fire({
                text: "{{ session('success') }}",
                icon: "success",
                buttonsStyling: false,
                confirmButtonText: "Ok",
                customClass: {
                    confirmButton: "btn btn-primary"
                }
            });
        @endif
        
        // Display error message if exists
        @if(session('error'))
            Swal.fire({
                text: "{{ session('error') }}",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok",
                customClass: {
                    confirmButton: "btn btn-primary"
                }
            });
        @endif
    });
</script>
@endpush