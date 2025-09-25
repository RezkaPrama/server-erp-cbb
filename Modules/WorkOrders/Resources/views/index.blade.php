@extends('layouts.app')
@section('title'){{ $status ? ucfirst($status) : 'Semua' }} @endsection
@section('subtitle')Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem'){{ $status ? ucfirst($status) : 'Semua' }} Work Order @endsection

@push('styles')
<style>
    /* Tambahkan di file CSS Anda atau di bagian style */
    .timeline {
        position: relative;
        padding: 0;
        list-style: none;
        margin-bottom: 30px;
    }

    .timeline:before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #e9ecef;
        left: 31px;
        margin: 0;
        border-radius: 2px;
    }

    .timeline>li {
        position: relative;
        margin-right: 0;
        margin-bottom: 15px;
    }

    .timeline>li:before,
    .timeline>li:after {
        content: " ";
        display: table;
    }

    .timeline>li:after {
        clear: both;
    }

    .timeline>li>.timeline-item {
        margin-left: 60px;
        margin-right: 15px;
        background: #fff;
        border-radius: 0.25rem;
        padding: 10px;
        position: relative;
        box-shadow: 0 0 10px 0 rgba(0, 0, 0, .1);
    }

    .timeline>li>.timeline-item>.time {
        color: #999;
        float: right;
        padding: 10px;
        font-size: 12px;
    }

    .timeline>li>.timeline-item>.timeline-header {
        margin: 0;
        color: #555;
        border-bottom: 1px solid #f4f4f4;
        padding: 10px;
        font-size: 16px;
        font-weight: 600;
    }

    .timeline>li>.timeline-item>.timeline-body,
    .timeline>li>.timeline-item>.timeline-footer {
        padding: 10px;
    }

    .timeline>li>.fa,
    .timeline>li>.fas,
    .timeline>li>.far,
    .timeline>li>.fab,
    .timeline>li>.glyphicon,
    .timeline>li>.ion {
        width: 30px;
        height: 30px;
        font-size: 15px;
        line-height: 30px;
        position: absolute;
        color: #fff;
        background: #6777ef;
        border-radius: 50%;
        text-align: center;
        left: 18px;
        top: 0;
    }

    .timeline-inverse>li>.timeline-item {
        background: #f8f9fa;
        border: 1px solid #ddd;
        box-shadow: none;
    }

    .timeline-inverse>li>.timeline-item>.timeline-header {
        border-bottom-color: #ddd;
    }

    .timeline>li.timeline-completed>.fa,
    .timeline>li.timeline-completed>.fas,
    .timeline>li.timeline-completed>.far,
    .timeline>li.timeline-completed>.fab,
    .timeline>li.timeline-completed>.glyphicon,
    .timeline>li.timeline-completed>.ion {
        background: #28a745;
    }

    .timeline>li.timeline-current>.fa,
    .timeline>li.timeline-current>.fas,
    .timeline>li.timeline-current>.far,
    .timeline>li.timeline-current>.fab,
    .timeline>li.timeline-current>.glyphicon,
    .timeline>li.timeline-current>.ion {
        background: #007bff;
    }

    .timeline>li.timeline-pending>.fa,
    .timeline>li.timeline-pending>.fas,
    .timeline>li.timeline-pending>.far,
    .timeline>li.timeline-pending>.fab,
    .timeline>li.timeline-pending>.glyphicon,
    .timeline>li.timeline-pending>.ion {
        background: #6c757d;
    }

    .timeline-badge {
        display: inline-block;
        min-width: 10px;
        padding: 3px 7px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        background-color: #6c757d;
        border-radius: 10px;
        margin-left: 5px;
    }

    .timeline-badge-success {
        background-color: #28a745;
    }

    .timeline-badge-warning {
        background-color: #ffc107;
    }

    .timeline-badge-danger {
        background-color: #dc3545;
    }

    .timeline-badge-info {
        background-color: #17a2b8;
    }

    .process-step {
        display: inline-block;
        position: relative;
        text-align: center;
        width: 16%;
    }

    .process-step-line {
        background-color: #e9ecef;
        height: 3px;
        left: 58%;
        position: absolute;
        top: 25px;
        width: 85%;
        z-index: 1;
    }

    .process-step-circle {
        background-color: #e9ecef;
        border-radius: 50%;
        color: #fff;
        display: inline-block;
        height: 50px;
        line-height: 50px;
        margin: 0 auto;
        position: relative;
        text-align: center;
        width: 50px;
        z-index: 2;
    }

    .process-step:last-child .process-step-line {
        display: none;
    }

    .process-step.completed .process-step-circle {
        background-color: #28a745;
    }

    .process-step.current .process-step-circle {
        background-color: #007bff;
    }

    .process-step.completed .process-step-line {
        background-color: #28a745;
    }

    .process-step-icon {
        font-size: 20px;
    }

</style>
@endpush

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
                        Monitoring Work Order {{ $status ? ucfirst($status) : '' }}
                    </h5>
                    <div>
                        @if(!$status || $status == 'draft')
                        <a href="{{ route('work-orders.create') }}" class="btn btn-primary btn-sm {{ auth()->user()->cannot('work-orders.create') ? 'disabled' : '' }}">
                            <i class="fas fa-plus-circle mr-1"></i> Buat Work Order Baru
                        </a>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Area -->
                    <div class="mb-5">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Semua Status</option>
                                    @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" {{ $request->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $request->start_date ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $request->end_date ?? '' }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-primary me-2" id="filterBtn">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <button type="button" class="btn btn-secondary" id="resetBtn">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Legend Explanation -->
                    <div class="mb-4">
                        <h6 class="mb-2">Keterangan Status Proses:</h6>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-cogs text-primary me-1"></i>
                                <span>Knitting</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-search text-primary me-1"></i>
                                <span>Quality Control</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-cut text-primary me-1"></i>
                                <span>Sewing</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-sliders-h text-primary me-1"></i>
                                <span>Setting</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-folder text-primary me-1"></i>
                                <span>Lipatan</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-box text-primary me-1"></i>
                                <span>Packing</span>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-circle text-muted me-1"></i> Belum Diproses
                                <i class="fas fa-circle text-primary ms-3 me-1"></i> Sedang Diproses
                                <i class="fas fa-circle text-success ms-3 me-1"></i> Selesai Diproses
                            </small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="workOrderTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th class="text-center" width="5%">No</th>
                                    <th class="text-center" width="8%">Aksi</th>
                                    <th class="text-center" width="10%">No SPK</th>
                                    {{-- <th class="text-center" width="15%">Kode Work Order</th> --}}
                                    <th class="text-center" width="8%">QR Code</th>
                                    <th class="text-center" width="10%">Mesin</th>
                                    <th class="text-center" width="10%">PIC</th>
                                    <th class="text-center" width="10%">Total Qty Rencana</th>
                                    <th class="text-center" width="8%">Status</th>
                                    <th class="text-center" width="15%">Progress</th>
                                    <th class="text-center" width="8%">Tanggal Mulai</th>
                                    <th class="text-center" width="8%">Tanggal Selesai</th>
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

<!-- Modal Preview Work Order Progress -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Detail Progress Work Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="previewModalBody">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
                        , {
                            data: 'action'
                            , name: 'action'
                            , orderable: false
                            , searchable: false
                            , className: 'text-center'
                        }
                        // , {
                        //     data: 'spk_code'
                        //     , name: 'spk_code'
                        // }
                        ,{
                            data: 'spk_code',
                            name: 'spk_code',
                            className: 'text-center align-middle',
                            render: function(data, type, row) {
                                if (!data || data === 'N/A') return 'N/A';
                                return data.slice(0, -2); // hilangkan 2 karakter terakhir
                            }
                        }

                        // , {
                        //     data: 'work_order_code'
                        //     , name: 'work_order_code'
                        // }
                        , {
                            data: 'qrcode'
                            , name: 'qrcode'
                            , orderable: false
                            , searchable: false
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
                            data: 'progress_icons'
                            , name: 'progress_icons'
                            , orderable: false
                            , searchable: false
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

                    // Initialize preview buttons
                    initPreviewButtons();
                });
            }

            // Initialize preview buttons
            const initPreviewButtons = function() {
                const previewButtons = document.querySelectorAll('.preview-work-order');

                previewButtons.forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();

                        const url = this.getAttribute('href');
                        const modal = document.getElementById('previewModal');
                        const modalBody = document.getElementById('previewModalBody');
                        const modalTitle = document.getElementById('previewModalLabel');

                        // Show loading
                        modalBody.innerHTML = `
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        `;

                        // Open modal
                        const bsModal = new bootstrap.Modal(modal);
                        bsModal.show();

                        // Fetch data
                        fetch(url)
                            .then(response => response.json())
                            .then(data => {
                                modalTitle.textContent = 'Detail Progress Work Order: ' + data.work_order_code;

                                let content = `
                                    <div class="mb-4">
                                        <div class="row mb-3">
                                            <div class="col-md-4 fw-bold">Kode Work Order:</div>
                                            <div class="col-md-8">${data.work_order_code}</div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4 fw-bold">SPK:</div>
                                            <div class="col-md-8">${data.spk_code}</div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4 fw-bold">Mesin:</div>
                                            <div class="col-md-8">${data.machine}</div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4 fw-bold">Status:</div>
                                            <div class="col-md-8">${data.status_html}</div>
                                        </div>
                                    </div>
                                    
                                    <h6 class="fw-bold mb-3">Progress Produksi:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Proses</th>
                                                    <th>Quantity</th>
                                                    <th>BS A</th>
                                                    <th>BS B</th>
                                                    <th>BS C</th>
                                                    <th>Majun (gram)</th>
                                                    <th>PIC</th>
                                                </tr>
                                            </thead>
                                            <tbody>`;

                                // Add data for each process
                                const processes = ['knitting', 'qc', 'sewing', 'setting', 'lipatan', 'packing'];

                                processes.forEach(process => {
                                    const qty_field = `actual_qty_${process}`;
                                    const bs_a_field = `bs_a_qty_${process}`;
                                    const bs_b_field = `bs_b_qty_${process}`;
                                    const bs_c_field = `bs_c_qty_${process}`;
                                    const majun_field = `majun_gram_${process}`;
                                    const pic_field = `pic_${process}`;

                                    content += `
                                        <tr>
                                            <td>${process.charAt(0).toUpperCase() + process.slice(1)}</td>
                                            <td>${data[qty_field] ?? '-'}</td>
                                            <td>${data[bs_a_field] ?? '-'}</td>
                                            <td>${data[bs_b_field] ?? '-'}</td>
                                            <td>${data[bs_c_field] ?? '-'}</td>
                                            <td>${data[majun_field] ?? '-'}</td>
                                            <td>${data[pic_field] ?? '-'}</td>
                                        </tr>
                                    `;
                                });

                                content += `
                                            </tbody>
                                        </table>
                                    </div>
                                `;

                                // Add notes if available
                                if (data.note) {
                                    content += `
                                        <div class="mt-4">
                                            <h6 class="fw-bold">Catatan:</h6>
                                            <p>${data.note}</p>
                                        </div>
                                    `;
                                }

                                modalBody.innerHTML = content;
                            })
                            .catch(error => {
                                modalBody.innerHTML = `
                                    <div class="alert alert-danger">
                                        Terjadi kesalahan saat memuat data. Silakan coba lagi.
                                    </div>
                                `;
                                console.error('Error:', error);
                            });
                    });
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
