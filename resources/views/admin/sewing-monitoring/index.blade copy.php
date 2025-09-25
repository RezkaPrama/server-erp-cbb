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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Rekap Monitoring Sewing</h3>
                    <a href="{{ route('sewing-monitoring.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Data
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Periode</th>
                                    <th>Jumlah Item</th>
                                    <th>Total Saldo Awal</th>
                                    <th>Total Masuk QC</th>
                                    <th>Total Dikerjakan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monitorings as $index => $monitoring)
                                <tr>
                                    <td>{{ $monitorings->firstItem() + $index }}</td>
                                    <td>{{ $monitoring->tanggal_monitoring->format('d/m/Y') }}</td>
                                    <td>{{ $monitoring->periode }}</td>
                                    <td>{{ $monitoring->details->count() }} item</td>
                                    <td>{{ number_format($monitoring->details->sum('saldo_awal_bagus'), 2) }}</td>
                                    <td>{{ number_format($monitoring->details->sum('masuk_dari_qc_produksi'), 2) }}</td>
                                    <td>{{ number_format($monitoring->details->sum('dikerjakan_sewing_produksi'), 2) }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('sewing-monitoring.show', $monitoring->id) }}" class="btn btn-info btn-sm" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('sewing-monitoring.edit', $monitoring->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('sewing-monitoring.sewing-monitoring.print', $monitoring->id) }}" class="btn btn-success btn-sm" title="Print PDF" target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <form action="{{ route('sewing-monitoring.destroy', $monitoring->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $monitorings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

