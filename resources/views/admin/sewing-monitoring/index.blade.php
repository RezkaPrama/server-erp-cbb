@extends('layouts.app')
@section('title')Rekap Monitoring Sewing @endsection
@section('subtitle')Monitoring Sewing @endsection
@section('menuUtama')Rekap Monitoring @endsection
@section('menuItem')Monitoring Sewing @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="card-title">Monitoring Sewing</h3>
                        </div>
                        <div class="col-auto">
                            <div class="btn-list">
                                <a href="{{ route('sewing-monitoring.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Tambah Data
                                </a>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#printModal">
                                    <i class="fas fa-print"></i> Print Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form id="filterForm" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="month" id="month" class="form-select">
                                    @foreach($months as $key => $month)
                                        <option value="{{ $key }}" {{ $currentMonth == $key ? 'selected' : '' }}>
                                            {{ $month }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="year" id="year" class="form-select">
                                    @for($year = now()->year - 2; $year <= now()->year + 1; $year++)
                                        <option value="{{ $year }}" {{ $currentYear == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="filterBtn" class="btn btn-primary">Filter</button>
                                <button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
                            </div>
                        </div>
                    </form>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="qcMonitoringTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Saldo Awal Bagus</th>
                                    <th>Masuk dari QC Prod</th>
                                    <th>dikerjakan Sewing Produksi</th>
                                    <th>sisa penumpukan saldo akhir</th>
                                    <th>sisa bagus</th>
                                    <th>wudhu</th>
                                    <th>bs Sewing</th>
                                    <th>bs Qc</th>
                                    <th>Keterangan</th>
                                    {{-- <th>PIC QC</th> --}}
                                    {{-- <th>Shift</th> --}}
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print Modal -->
<div class="modal fade" id="printModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Print Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('sewing-monitoring.print') }}" method="GET" target="_blank">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Bulan</label>
                        <select name="month" class="form-select" required>
                            @foreach($months as $key => $month)
                                <option value="{{ $key }}" {{ $currentMonth == $key ? 'selected' : '' }}>
                                    {{ $month }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <select name="year" class="form-select" required>
                            @for($year = now()->year - 2; $year <= now()->year + 1; $year++)
                                <option value="{{ $year }}" {{ $currentYear == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#qcMonitoringTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 25,
        ajax: {
            url: "{{ route('sewing-monitoring.index') }}",
            data: function (d) {
                d.month = $('#month').val();
                d.year = $('#year').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'tanggal_monitoring', name: 'tanggal_monitoring' },
            { data: 'saldo_awal_bagus', name: 'saldo_awal_bagus', className: 'text-end' },
            { data: 'masuk_dari_qc_produksi', name: 'masuk_dari_qc_produksi', className: 'text-end' },
            { data: 'dikerjakan_sewing_produksi', name: 'dikerjakan_sewing_produksi', className: 'text-end' },
            { data: 'sisa_penumpukan_saldo_akhir', name: 'sisa_penumpukan_saldo_akhir', className: 'text-end' },
            { data: 'sisa_bagus', name: 'sisa_bagus', className: 'text-end' },
            { data: 'wudhu', name: 'wudhu', className: 'text-end' },
            { data: 'bs_sewing', name: 'bs_sewing', className: 'text-end' },
            { data: 'qc', name: 'qc', className: 'text-end' },
            { data: 'keterangan', name: 'keterangan' },
            // { data: 'pic_qc', name: 'pic_qc' },
            // { data: 'shift', name: 'shift', className: 'text-center' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Tidak ada data yang cocok",
            emptyTable: "Tidak ada data untuk bulan ini",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });

    // Filter button event
    $('#filterBtn').click(function() {
        table.draw();
    });

    // Reset button event
    $('#resetBtn').click(function() {
        $('#month').val({{ now()->month }});
        $('#year').val({{ now()->year }});
        table.draw();
    });

    // Auto filter when dropdown changes
    $('#month, #year').change(function() {
        table.draw();
    });
});
</script>
@endpush