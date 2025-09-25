@extends('layouts.app')
@section('title')Laporan Produksi Knitting @endsection
@section('subtitle')Laporan Harian @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Laporan Knitting @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            
            <!-- Summary Cards -->
            <div class="row g-5 g-xl-8 mb-5" id="summaryCards">
                <div class="col-xl-3">
                    <div class="card card-xl-stretch">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-5">
                                    <span class="symbol-label bg-light-primary">
                                        <i class="fas fa-clipboard-list text-primary fs-2x"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">Total Work Order</a>
                                    <div class="fw-bold text-muted fs-7" id="totalWO">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3">
                    <div class="card card-xl-stretch">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-5">
                                    <span class="symbol-label bg-light-success">
                                        <i class="fas fa-boxes text-success fs-2x"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">Total Qty Produksi</a>
                                    <div class="fw-bold text-muted fs-7" id="totalQty">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3">
                    <div class="card card-xl-stretch">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-5">
                                    <span class="symbol-label bg-light-warning">
                                        <i class="fas fa-weight text-warning fs-2x"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">Total BS (Kg)</a>
                                    <div class="fw-bold text-muted fs-7" id="totalBS">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3">
                    <div class="card card-xl-stretch">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-5">
                                    <span class="symbol-label bg-light-info">
                                        <i class="fas fa-clock text-info fs-2x"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">Rata-rata Durasi</a>
                                    <div class="fw-bold text-muted fs-7" id="avgDuration">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Laporan Produksi Knitting Harian
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light btn-sm" id="btnRefresh">
                            <i class="fas fa-sync-alt me-1"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-success btn-sm" id="btnExport">
                            <i class="fas fa-file-excel me-1"></i> Export Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="mb-5">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ date('Y-m-01') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="machine_filter" class="form-label">Mesin</label>
                                <input type="text" class="form-control" id="machine_filter" name="machine_filter" placeholder="Filter mesin...">
                            </div>
                            <div class="col-md-3">
                                <label for="pic_filter" class="form-label">PIC</label>
                                <input type="text" class="form-control" id="pic_filter" name="pic_filter" placeholder="Filter PIC...">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="button" id="btnApplyFilter" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Terapkan Filter
                                </button>
                                <button type="button" id="btnResetFilter" class="btn btn-secondary ms-2">
                                    <i class="fas fa-undo me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered table-hover gy-5 gs-7 border rounded w-100" id="reportTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                    <th class="text-center">No</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Shift</th>
                                    <th class="text-center">Waktu Mulai</th>
                                    <th class="text-center">Waktu Selesai</th>
                                    <th class="text-center">Durasi</th>
                                    <th class="text-center">Kode WO</th>
                                    <th class="text-center">No SPK</th>
                                    <th class="text-center">Produk</th>
                                    <th class="text-center">Warna</th>
                                    <th class="text-center">PIC</th>
                                    <th class="text-center">Mesin</th>
                                    <th class="text-center">Qty Rencana</th>
                                    <th class="text-center">Qty Produksi</th>
                                    <th class="text-center">BS A</th>
                                    <th class="text-center">BS B</th>
                                    <th class="text-center">BS C</th>
                                    <th class="text-center">Total BS</th>
                                    <th class="text-center">Majun (gr)</th>
                                    <th class="text-center">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded by DataTables -->
                            </tbody>
                            <tfoot>
                                <tr class="fw-bolder text-dark">
                                    <th colspan="13" class="text-end">Total:</th>
                                    <th class="text-center" id="totalQtyFooter">0</th>
                                    <th class="text-center" id="totalBSAFooter">0</th>
                                    <th class="text-center" id="totalBSBFooter">0</th>
                                    <th class="text-center" id="totalBSCFooter">0</th>
                                    <th class="text-center" id="totalBSFooter">0</th>
                                    <th class="text-center" id="totalMajunFooter">0</th>
                                    <th></th>
                                </tr>
                            </tfoot>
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
$(document).ready(function() {
    let reportTable = $('#reportTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 25,
        ajax: {
            url: "{{ route('workorders.knitting.report.data') }}",
            type: "GET",
            data: function(d) {
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
                d.machine_filter = $('#machine_filter').val();
                d.pic_filter = $('#pic_filter').val();
                return d;
            }
        },
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle'
            },
            {
                data: 'process_date',
                name: 'process_date',
                className: 'text-center align-middle'
            },
            {
                data: 'shift',
                name: 'shift',
                className: 'text-center align-middle'
            },
            {
                data: 'start_time',
                name: 'start_time',
                className: 'text-center align-middle'
            },
            {
                data: 'end_time',
                name: 'end_time',
                className: 'text-center align-middle'
            },
            {
                data: 'duration',
                name: 'duration',
                className: 'text-center align-middle'
            },
            {
                data: 'work_order_code',
                name: 'work_order_code',
                className: 'text-center align-middle'
            },
            {
                data: 'spk_code',
                name: 'spk_code',
                className: 'text-center align-middle'
            },
            {
                data: 'product_name',
                name: 'product_name',
                className: 'align-middle'
            },
            {
                data: 'color',
                name: 'color',
                className: 'text-center align-middle'
            },
            {
                data: 'pic',
                name: 'pic',
                className: 'text-center align-middle'
            },
            {
                data: 'machine_name',
                name: 'machine_name',
                className: 'text-center align-middle'
            },
            {
                data: 'qty_plan',
                name: 'qty_plan',
                className: 'text-end align-middle'
            },
            {
                data: 'processed_qty',
                name: 'processed_qty',
                className: 'text-end align-middle'
            },
            {
                data: 'bs_a_qty',
                name: 'bs_a_qty',
                className: 'text-end align-middle'
            },
            {
                data: 'bs_b_qty',
                name: 'bs_b_qty',
                className: 'text-end align-middle'
            },
            {
                data: 'bs_c_qty',
                name: 'bs_c_qty',
                className: 'text-end align-middle'
            },
            {
                data: 'total_bs',
                name: 'total_bs',
                className: 'text-end align-middle'
            },
            {
                data: 'majun_gram',
                name: 'majun_gram',
                className: 'text-end align-middle'
            },
            {
                data: 'notes',
                name: 'notes',
                className: 'align-middle',
                render: function(data) {
                    return data ? data.substring(0, 50) + (data.length > 50 ? '...' : '') : '-';
                }
            }
        ],
        order: [[1, 'desc'], [3, 'desc']], // Sort by date then time
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>'
            }
        },
        footerCallback: function(row, data, start, end, display) {
            var api = this.api();
            
            // Calculate totals
            var totalQty = api.column(13, {page: 'current'}).data().reduce(function(a, b) {
                return parseFloat(a) + parseFloat(b.replace(/,/g, '') || 0);
            }, 0);
            
            var totalBSA = api.column(14, {page: 'current'}).data().reduce(function(a, b) {
                return parseFloat(a) + parseFloat(b.replace(/,/g, '') || 0);
            }, 0);
            
            var totalBSB = api.column(15, {page: 'current'}).data().reduce(function(a, b) {
                return parseFloat(a) + parseFloat(b.replace(/,/g, '') || 0);
            }, 0);
            
            var totalBSC = api.column(16, {page: 'current'}).data().reduce(function(a, b) {
                return parseFloat(a) + parseFloat(b.replace(/,/g, '') || 0);
            }, 0);
            
            var totalBS = totalBSA + totalBSB + totalBSC;
            
            var totalMajun = api.column(18, {page: 'current'}).data().reduce(function(a, b) {
                return parseFloat(a) + parseFloat(b.replace(/,/g, '') || 0);
            }, 0);
            
            // Update footer
            $('#totalQtyFooter').html(totalQty.toLocaleString());
            $('#totalBSAFooter').html(totalBSA.toFixed(2));
            $('#totalBSBFooter').html(totalBSB.toFixed(2));
            $('#totalBSCFooter').html(totalBSC.toFixed(2));
            $('#totalBSFooter').html(totalBS.toFixed(2));
            $('#totalMajunFooter').html(totalMajun.toFixed(2));
        },
        drawCallback: function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    // Load summary data
    function loadSummary() {
        $.ajax({
            url: "{{ route('workorders.knitting.report.summary') }}",
            type: "GET",
            data: {
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val()
            },
            success: function(response) {
                $('#totalWO').text(response.total_wo || '0');
                $('#totalQty').text((response.total_qty || 0).toLocaleString());
                
                const totalBS = (parseFloat(response.total_bs_a || 0) + 
                                parseFloat(response.total_bs_b || 0) + 
                                parseFloat(response.total_bs_c || 0)).toFixed(2);
                $('#totalBS').text(totalBS + ' Kg');
                
                $('#avgDuration').text(response.avg_duration_formatted || '00:00');
            },
            error: function() {
                console.log('Error loading summary data');
            }
        });
    }

    // Event handlers
    $('#btnApplyFilter').click(function() {
        reportTable.draw();
        loadSummary();
    });

    $('#btnResetFilter').click(function() {
        $('#start_date').val('{{ date("Y-m-01") }}');
        $('#end_date').val('{{ date("Y-m-d") }}');
        $('#machine_filter').val('');
        $('#pic_filter').val('');
        reportTable.draw();
        loadSummary();
    });

    $('#btnRefresh').click(function() {
        reportTable.ajax.reload();
        loadSummary();
    });

    $('#btnExport').click(function() {
        const params = new URLSearchParams({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            machine_filter: $('#machine_filter').val(),
            pic_filter: $('#pic_filter').val()
        });
        
        window.location.href = "{{ route('workorders.knitting.report.export') }}?" + params.toString();
    });

    // Auto refresh every 5 minutes
    setInterval(function() {
        if (!document.hidden) {
            reportTable.ajax.reload(null, false);
            loadSummary();
        }
    }, 300000);

    // Initial load
    loadSummary();
});
</script>
@endpush