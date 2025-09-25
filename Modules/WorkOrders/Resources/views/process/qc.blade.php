@extends('layouts.app')
@section('title')QC Process @endsection
@section('subtitle')Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')QC Process @endsection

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
                        Proses QC - Work Orders (Per PIC)
                    </h5>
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
                                            <div class="col-md-4">
                                                <label for="search_work_order_code" class="form-label">Kode Work Order</label>
                                                <input type="text" class="form-control" id="search_work_order_code" name="search_work_order_code" placeholder="Cari kode work order...">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_spk_code" class="form-label">No SPK</label>
                                                <input type="text" class="form-control" id="search_spk_code" name="search_spk_code" placeholder="Cari No SPK...">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_pic" class="form-label">PIC Knitting</label>
                                                <input type="text" class="form-control" id="search_pic" name="search_pic" placeholder="Cari PIC Knitting...">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_machine" class="form-label">Mesin</label>
                                                <input type="text" class="form-control" id="search_machine" name="search_machine" placeholder="Cari mesin...">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_product_name" class="form-label">Nama Artikel</label>
                                                <input type="text" class="form-control" id="search_product_name" name="search_product_name" placeholder="Cari nama artikel/produk...">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_total_qty" class="form-label">Total dari Knitting</label>
                                                <input type="number" class="form-control" id="search_total_qty" name="search_total_qty" placeholder="Cari total actual knitting...">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="search_actual_qty_qc" class="form-label">Qty Sudah QC</label>
                                                <input type="number" class="form-control" id="search_actual_qty_qc" name="search_actual_qty_qc" placeholder="Cari qty sudah QC...">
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
                        <table class="table table-striped table-row-bordered table-hover gy-5 gs-7 border rounded w-100" id="qcTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th class="text-center">No</th>
                                    <th class="text-center">No SPK</th>
                                    <th class="text-center">Artikel</th>
                                    {{-- <th class="text-center">QR Code</th> --}}
                                    <th class="text-center">PIC Knitting</th>
                                    <th class="text-center">Mesin</th>
                                    <th class="text-center">Total dari Knitting</th>
                                    <th class="text-center">Qty Sudah Qc</th>
                                    <th class="text-center">Tersedia untuk QC</th>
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
        var qcTable = $('#qcTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('workorders.qc') }}",
                type: "GET",
                data: function(d) {
                    d.search_work_order_code = $('#search_work_order_code').val();
                    d.search_spk_code = $('#search_spk_code').val();
                    d.search_pic = $('#search_pic').val();
                    d.search_machine = $('#search_machine').val();
                    d.search_product_name = $('#search_product_name').val();
                    d.search_total_qty = $('#search_total_qty').val();
                    d.search_actual_qty_qc = $('#search_actual_qty_qc').val();
                    return d;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center align-middle' },
                { data: 'spk_code', name: 'spk_code', className: 'text-center align-middle' },
                { data: 'product_name', name: 'product_name', className: 'text-center align-middle' },
                // { data: 'qrcode', name: 'qrcode', orderable: false, searchable: false, className: 'text-center' },
                { data: 'pic', name: 'pic', className: 'text-center align-middle' },
                { data: 'machine_name', name: 'machine_name', className: 'text-center align-middle' },
                { data: 'actual_qty_knitting', name: 'actual_qty_knitting', className: 'text-center align-middle',
                  render: function(data, type, row) {
                      return data || 0;
                  }
                },
                { data: 'actual_qty_qc', name: 'actual_qty_qc', className: 'text-center align-middle',
                  render: function(data, type, row) {
                      return data || 0;
                  }
                },
                { data: 'available_from_knitting', name: 'available_from_knitting', className: 'text-center align-middle' },
                { data: 'status', name: 'status', className: 'text-center align-middle' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center align-middle' }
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
            },
            // Add error handling for DataTables
            error: function (xhr, error, thrown) {
                console.error('DataTables error:', error);
                alert('Terjadi kesalahan saat memuat data. Silakan refresh halaman atau hubungi administrator.');
            }
        });

        // Handle search button click
        $('#btnSearch').on('click', function() {
            qcTable.draw();
        });

        // Handle reset button click
        $('#btnReset').on('click', function() {
            $('#searchForm')[0].reset();
            qcTable.draw();
        });
    });
</script>
@endpush