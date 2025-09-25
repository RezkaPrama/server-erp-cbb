@extends('layouts.app')
@section('title')Knitting Process @endsection
@section('subtitle')Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Knitting Process @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    {{-- <h5 class="card-title">
                        Proses Knitting - Work Orders
                    </h5> --}}
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Proses Knitting - Work Orders
                    </h5>
                    <div class="d-flex gap-2">
                        {{-- <button type="button" class="btn btn-light btn-sm" id="btnRefresh">
                            <i class="fas fa-sync-alt me-1"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-success btn-sm" id="btnExport">
                            <i class="fas fa-file-excel me-1"></i> Export Excel
                        </button> --}}
                        <a href="{{ route('workorders.knitting.print-form') }}" class="btn btn-success btn-sm">
                            <span class="menu-icon"><i class="fas fa-print"></i></span>
                            <span class="menu-title">Print Report per PIC</span>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Begin: Filter Form -->
                    <div class="mb-5">
                        <div class="accordion" id="accordionSearchFilter">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        <i class="fas fa-search me-2"></i> Filter Pencarian
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionSearchFilter">
                                    <div class="accordion-body">
                                        <form id="searchForm" class="row g-3">
                                            <div class="col-md-3">
                                                <label for="search_work_order_code" class="form-label">Kode Work Order</label>
                                                <input type="text" class="form-control" id="search_work_order_code" name="search_work_order_code" placeholder="Cari kode work order...">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="search_spk_code" class="form-label">No SPK</label>
                                                <input type="text" class="form-control" id="search_spk_code" name="search_spk_code" placeholder="Cari No SPK...">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="search_machine" class="form-label">Mesin</label>
                                                <input type="text" class="form-control" id="search_machine" name="search_machine" placeholder="Cari mesin...">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="search_status" class="form-label">Status</label>
                                                <select class="form-select" id="search_status" name="search_status">
                                                    <option value="">Semua Status</option>
                                                    <option value="pending">Pending</option>
                                                    <option value="in_progress">In Progress</option>
                                                    <option value="completed">Complete Knitting</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_availability" class="form-label">Ketersediaan Material</label>
                                                <select class="form-select" id="search_availability" name="search_availability">
                                                    <option value="">Semua</option>
                                                    <option value="available">Ada Material</option>
                                                    <option value="waiting">Menunggu Material</option>
                                                    <option value="partial">Sebagian Material</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_progress" class="form-label">Progress</label>
                                                <select class="form-select" id="search_progress" name="search_progress">
                                                    <option value="">Semua Progress</option>
                                                    <option value="not_started">Belum Mulai (0%)</option>
                                                    <option value="in_progress">Dalam Progress (1-99%)</option>
                                                    <option value="completed">Selesai (100%)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <!-- Kosong untuk spacing -->
                                            </div>
                                            <div class="col-12 mt-4">
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" id="btnReset" class="btn btn-light me-2">
                                                        <i class="fas fa-redo me-1"></i> Reset
                                                    </button>
                                                    <button type="button" id="btnSearch" class="btn btn-primary">
                                                        <i class="fas fa-search me-1"></i> Cari
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End: Filter Form -->

                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered table-hover gy-5 gs-7 border rounded w-100" id="knittingTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th class="text-center">No</th>
                                    <th class="text-center">No SPK</th>
                                    <th class="text-center">QR Code</th>
                                    <th class="text-center">Artikel</th>
                                    <th class="text-center">Mesin</th>
                                    <th class="text-center">PIC</th>
                                    <th class="text-center">Total Qty Rencana</th>
                                    <th class="text-center">Qty Diproses</th>
                                    <th class="text-center">Qty Available</th>
                                    {{-- <th class="text-center">Qty Ditransfer</th> --}}
                                    {{-- <th class="text-center">Sisa Qty</th> --}}
                                    <th class="text-center">Progress</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded by DataTables -->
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
$(document).ready(function() {
    let knittingTable = $('#knittingTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('workorders.knitting') }}",
            type: "GET",
            data: function(d) {
                // Filter existing
                d.search_work_order_code = $('#search_work_order_code').val();
                d.search_spk_code = $('#search_spk_code').val();
                d.search_machine = $('#search_machine').val();
                
                // TAMBAHAN BARU - Filter untuk partial flow
                d.search_status = $('#search_status').val();
                d.search_availability = $('#search_availability').val();
                d.search_progress = $('#search_progress').val();
                
                return d;
            }
        }, // PERBAIKAN: Tambah comma di sini
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle'
            },
            {
                data: 'spk_code',
                name: 'spk_code',
                className: 'text-center align-middle',
                render: function(data, type, row) {
                    if (!data || data === 'N/A') return 'N/A';
                    return data.slice(0, -2); // hilangkan 2 karakter terakhir
                }
            },
            {
                data: 'qrcode',
                name: 'qrcode',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'product_name',
                name: 'product_name',
                className: 'text-center align-middle'
            },
            {
                data: 'machine',
                name: 'machine',
                className: 'text-center align-middle'
            },
            {
                data: 'pic',
                name: 'pic',
                className: 'text-center align-middle'
            },
            {
                data: 'total_qty_plan',
                name: 'total_qty_plan',
                className: 'text-center align-middle',
                render: function(data, type, row) {
                    return data ? parseInt(data).toLocaleString() : '0';
                }
            },
            {
                data: 'actual_qty_knitting',
                name: 'actual_qty_knitting',
                className: 'text-center align-middle',
                render: function(data, type, row) {
                    // data sudah dihitung dari controller sebagai totalQty
                    const totalQty = parseFloat(data) || 0;
                    return totalQty.toLocaleString('id-ID', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            },
            // {
            //     data: 'actual_qty_knitting',
            //     name: 'actual_qty_knitting',
            //     className: 'text-center align-middle',
            //     render: function(data, type, row) {
            //         return data ? parseInt(data).toLocaleString() : '0';
            //     }
            // },
            {
                data: 'qty_available_for_knitting',
                name: 'qty_available_for_knitting',
                className: 'text-center align-middle',
                render: function(data, type, row) {
                    const available = data ? parseInt(data) : 0;
                    let badgeClass = 'badge-light-secondary';
                    
                    if (available > 0) {
                        badgeClass = 'badge-light-success';
                    } else if (available === 0 && row.status !== 'completed') {
                        badgeClass = 'badge-light-warning';
                    }
                    
                    return `<span class="badge ${badgeClass}">${available.toLocaleString()}</span>`;
                }
            },
            // {
            //     data: 'qty_transferred',
            //     name: 'qty_transferred',
            //     className: 'text-center align-middle',
            //     render: function(data, type, row) {
            //         return data ? parseInt(data).toLocaleString() : '0';
            //     }
            // },
            // {
            //     data: 'remaining_qty',
            //     name: 'remaining_qty',
            //     className: 'text-center align-middle',
            //     render: function(data, type, row) {
            //         return data ? parseInt(data).toLocaleString() : '0';
            //     }
            // },
            {
                data: null,
                name: 'progress',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle',
                render: function(data, type, row) {
                    const totalPlan = parseInt(row.total_qty_plan) || 0;
                    const processed = parseInt(row.actual_qty_knitting) || 0;
                    const transferred = parseInt(row.qty_transferred) || 0;
                    
                    if (totalPlan === 0) return '<small class="text-muted">No Plan</small>';
                    
                    const processedPercentage = (processed / totalPlan) * 100;
                    const transferredPercentage = (transferred / totalPlan) * 100;
                    
                    return `
                        <div class="progress bg-secondary" style="height: 20px; margin-bottom: 2px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: ${processedPercentage}%" 
                                 title="Diproses: ${processed.toLocaleString()}">
                            </div>
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: ${transferredPercentage}%" 
                                 title="Ditransfer: ${transferred.toLocaleString()}">
                            </div>
                        </div>
                        <small class="text-muted" style="display:none;">${processedPercentage.toFixed(1)}% / ${transferredPercentage.toFixed(1)}%</small>
                    `;
                }
            },
            {
                data: 'status',
                name: 'status',
                className: 'text-center align-middle'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                className: 'text-center align-middle'
            }
        ],
        order: [[0, 'asc']],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>'
            }
        },
        drawCallback: function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    // Auto refresh functionality
    let autoRefreshInterval;

    $('#btnExport').click(function() {
        const params = new URLSearchParams({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            machine_filter: $('#machine_filter').val(),
            pic_filter: $('#pic_filter').val()
        });
        
        window.location.href = "{{ route('workorders.knitting.report.export') }}?" + params.toString();
    });
    
    function startAutoRefresh() {
        autoRefreshInterval = setInterval(function() {
            knittingTable.ajax.reload(null, false);
        }, 30000); // Refresh setiap 30 detik
    }
    
    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    }
    
    // Start auto refresh
    startAutoRefresh();
    
    // Stop auto refresh when page is not visible
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            stopAutoRefresh();
        } else {
            startAutoRefresh();
        }
    });

    // Check material availability
    function checkMaterialAvailability() {
        $.ajax({
            url: "{{ route('workorders.knitting.check-availability') }}",
            type: "GET",
            dataType: 'json',
            success: function(response) {
                if (response.newMaterialAvailable && response.count > 0) {
                    showNotification('success', 'Material Baru Tersedia!', 
                        `${response.count} work order memiliki material baru yang bisa diproses.`);
                    knittingTable.ajax.reload();
                }
            },
            error: function(xhr, status, error) {
                console.log('Error checking material availability:', error);
            }
        });
    }
    
    // Check material availability setiap 2 menit
    setInterval(checkMaterialAvailability, 120000);

    // Function untuk show notification
    function showNotification(type, title, message) {
        if (typeof toastr !== 'undefined') {
            toastr[type](message, title);
        } else {
            alert(title + ': ' + message);
        }
    }

    // Event handlers - PERBAIKAN: Hapus duplicate handlers
    $('#btnSearch').on('click', function() {
        knittingTable.draw();
    });

    $('#searchForm input').keypress(function(e) {
        if (e.which == 13) {
            e.preventDefault();
            knittingTable.draw();
        }
    });

    $('#search_status, #search_availability, #search_progress').on('change', function() {
        knittingTable.draw();
    });

    $('#btnReset').on('click', function() {
        $('#searchForm')[0].reset();
        $('#search_status, #search_availability, #search_progress').val('').trigger('change');
        knittingTable.draw();
    });

    // Quick action handlers
    $(document).on('click', '.btn-start-process', function() {
        const workOrderId = $(this).data('id');
        const workOrderCode = $(this).data('code');
        
        if (confirm(`Mulai proses knitting untuk Work Order: ${workOrderCode}?`)) {
            updateKnittingStatus(workOrderId, 'start_process');
        }
    });

    $(document).on('click', '.btn-update-progress', function() {
        const workOrderId = $(this).data('id');
        showUpdateProgressModal(workOrderId);
    });

    // Function untuk update knitting status
    function updateKnittingStatus(workOrderId, action) {
        $.ajax({
            url: "{{ route('workorders.knitting.batch-process') }}",
            type: "POST",
            data: {
                work_order_ids: [workOrderId],
                action: action,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', 'Berhasil!', 'Status berhasil diupdate.');
                    knittingTable.ajax.reload();
                } else {
                    showNotification('error', 'Gagal!', response.message || 'Terjadi kesalahan.');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showNotification('error', 'Error!', response?.message || 'Terjadi kesalahan sistem.');
            }
        });
    }

    // Function untuk show update progress modal
    function showUpdateProgressModal(workOrderId) {
        const processedQty = prompt('Masukkan jumlah yang telah diproses:');
        
        if (processedQty && !isNaN(processedQty) && parseFloat(processedQty) > 0) {
            updateProgress(workOrderId, parseFloat(processedQty));
        }
    }

    // Function untuk update progress
    function updateProgress(workOrderId, processedQty) {
        $.ajax({
            url: `{{ url('workorders') }}/${workOrderId}/update-knitting-progress`,
            type: "POST",
            data: {
                processed_qty: processedQty,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', 'Berhasil!', 'Progress berhasil diupdate.');
                    knittingTable.ajax.reload();
                } else {
                    showNotification('error', 'Gagal!', response.message || 'Terjadi kesalahan.');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showNotification('error', 'Error!', response?.message || 'Terjadi kesalahan sistem.');
            }
        });
    }
});
</script>
@endpush