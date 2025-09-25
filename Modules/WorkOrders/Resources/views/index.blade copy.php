@extends('layouts.app')
@section('title'){{ $status ? ucfirst($status) : 'Semua' }} @endsection
@section('subtitle')Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem'){{ $status ? ucfirst($status) : 'Semua' }} Work Order @endsection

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
                        Daftar Work Order {{ $status ? ucfirst($status) : '' }}
                    </h5>
                    <div>
                        @if(!$status || $status == 'draft')
                        <a href="{{ route('work-orders.create') }}" class="btn btn-primary btn-sm {{ auth()->user()->cannot('work-orders.create') ? 'disabled' : '' }}">
                            <i class="fas fa-plus-circle mr-1"></i> Buat Work Order Baru
                        </a>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="workOrderTable">
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                <th class="text-center" width="5%">No</th>
                                <th class="text-center" width="10%">No SPK</th>
                                <th class="text-center" width="15%">Kode Work Order</th>
                                <th class="text-center" width="8%">QR Code</th>
                                <th class="text-center" width="10%">Mesin</th>
                                <th class="text-center" width="10%">PIC</th>
                                <th class="text-center" width="10%">Total Qty Rencana</th>
                                <th class="text-center" width="8%">Status</th>
                                <th class="text-center" width="8%">Tanggal Mulai</th>
                                <th class="text-center" width="8%">Tanggal Selesai</th>
                                {{-- <th class="text-center" width="8%">Aksi</th> --}}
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
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        var KTDatatablesWorkOrderButtons = function() {
            // Shared variables
            var table;
            var datatable;

            // Private functions
            const initDatatable = function() {
                datatable = $(table).DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                    , ajax: {
                        url: "{{ route('work-orders.index') }}"
                        , data: function(d) {
                            d.status = $('#status').val();
                            d.start_date = $('#start_date').val();
                            d.end_date = $('#end_date').val();
                        }
                    }
                    , columns: [{
                            data: 'DT_RowIndex'
                            , name: 'DT_RowIndex'
                            , orderable: false
                            , searchable: false
                        }
                        // , {
                        //     data: 'action'
                        //     , name: 'action'
                        //     , orderable: false
                        //     , searchable: false
                        // }
                        , {
                            data: 'qrcode'
                            , name: 'qrcode'
                            , orderable: false
                            , searchable: false
                        }
                        , {
                            data: 'spk_code'
                            , name: 'spk_code'
                        }
                        , {
                            data: 'work_order_code'
                            , name: 'work_order_code'
                        }
                        , {
                            data: 'machine'
                            , name: 'machine'
                        }
                        , {
                            data: 'pic'
                            , name: 'pic'
                        }
                        , {
                            data: 'total_qty_plan'
                            , name: 'total_qty_plan'
                        }
                        , {
                            data: 'status'
                            , name: 'status'
                        }
                        , {
                            data: 'start_date'
                            , name: 'start_date'
                        }
                        , {
                            data: 'end_date'
                            , name: 'end_date'
                        }
                    ]
                    , 'order': []
                    , 'pageLength': 10
                });

                datatable.on('draw', function() {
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
                        document.querySelector('#start_date').value = '';
                        document.querySelector('#end_date').value = '';
                        datatable.ajax.reload();
                    });
                }
            }

            // Public methods
            return {
                init: function() {
                    table = document.querySelector('#workOrderTable');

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
            KTDatatablesWorkOrderButtons.init();
        });
    });

</script>
@endpush
