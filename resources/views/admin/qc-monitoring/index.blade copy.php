
@extends('layouts.app')
@section('title')Rekap Monitoring QC @endsection
@section('subtitle')Monitoring QC @endsection
@section('menuUtama')Rekap Monitoring @endsection
@section('menuItem')Monitoring QC @endsection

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
                            <h3 class="card-title">Monitoring QC</h3>
                        </div>
                        <div class="col-auto">
                            <div class="btn-list">
                                <a href="{{ route('qc-monitoring.create') }}" class="btn btn-primary">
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
                    <form method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="month" class="form-select">
                                    @foreach($months as $key => $month)
                                        <option value="{{ $key }}" {{ $currentMonth == $key ? 'selected' : '' }}>
                                            {{ $month }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="year" class="form-select">
                                    @for($year = now()->year - 2; $year <= now()->year + 1; $year++)
                                        <option value="{{ $year }}" {{ $currentYear == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('qc-monitoring.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Work Order</th>
                                    <th>Knit</th>
                                    <th>Saldo Awal</th>
                                    <th>Masuk</th>
                                    <th>Proses</th>
                                    <th>Sisa</th>
                                    <th>DZ</th>
                                    <th>Keterangan</th>
                                    <th>PIC QC</th>
                                    <th>Shift</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @forelse($groupedData as $date => $items)
                                    @foreach($items as $item)
                                        <tr>
                                            <td>{{ $no++ }}</td>
                                            <td>{{ Carbon\Carbon::parse($item->tanggal_monitoring)->format('d/m/Y') }}</td>
                                            <td>{{ $item->work_order_code }}</td>
                                            <td class="text-end">{{ number_format($item->knit_qty, 2) }}</td>
                                            <td class="text-end">{{ number_format($item->saldo_awal, 2) }}</td>
                                            <td class="text-end">{{ number_format($item->masuk_qty, 2) }}</td>
                                            <td class="text-end">{{ number_format($item->proses_qty, 2) }}</td>
                                            <td class="text-end">{{ number_format($item->sisa_qty, 2) }}</td>
                                            <td class="text-end">{{ number_format($item->dz_qty, 2) }}</td>
                                            <td>{{ $item->keterangan }}</td>
                                            <td>{{ $item->pic_qc }}</td>
                                            <td class="text-center">{{ $item->shift }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('qc-monitoring.edit', $item->id) }}" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" 
                                                          action="{{ route('qc-monitoring.destroy', $item->id) }}" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center">Tidak ada data untuk bulan ini</td>
                                    </tr>
                                @endforelse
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
            <form action="{{ route('qc-monitoring.print') }}" method="GET" target="_blank">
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
    // Initialize DataTable if needed
    // $('.table').DataTable({
    //     responsive: true,
    //     pageLength: 25
    // });
});
</script>
@endpush