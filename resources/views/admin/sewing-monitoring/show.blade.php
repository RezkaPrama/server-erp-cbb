@extends('layouts.app')

@section('title', 'Detail Rekap Monitoring Sewing')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">Detail Rekap Monitoring Sewing</h3>
                    <div class="card-tools">
                        <a href="{{ route('sewing-monitoring.print', $monitoring->id) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-print"></i> Print PDF
                        </a>
                        <a href="{{ route('sewing-monitoring.edit', $monitoring->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('sewing-monitoring.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Informasi Monitoring</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Tanggal Monitoring:</strong></td>
                                    <td>{{ $monitoring->tanggal_monitoring->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Periode:</strong></td>
                                    <td>{{ $monitoring->periode }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Item:</strong></td>
                                    <td>{{ $monitoring->details->count() }} item</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Ringkasan</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Total Saldo Awal:</strong></td>
                                    <td>{{ number_format($monitoring->details->sum('saldo_awal_bagus'), 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Masuk QC:</strong></td>
                                    <td>{{ number_format($monitoring->details->sum('masuk_dari_qc_produksi'), 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Dikerjakan:</strong></td>
                                    <td>{{ number_format($monitoring->details->sum('dikerjakan_sewing_produksi'), 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Sisa:</strong></td>
                                    <td>{{ number_format($monitoring->details->sum('sisa_penumpukan_saldo_akhir'), 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h5>Detail Data</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th rowspan="2" class="text-center align-middle">No</th>
                                    <th colspan="2" class="text-center">Saldo Awal Bagus</th>
                                    <th colspan="2" class="text-center">Masuk dari QC</th>
                                    <th colspan="2" class="text-center">Dikerjakan Sewing</th>
                                    <th colspan="2" class="text-center">Sisa/Penumpukan</th>
                                    <th colspan="4" class="text-center">Keterangan</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-center">Sisa Bagus</th>
                                    <th class="text-center">Wudhu</th>
                                    <th class="text-center">BS</th>
                                    <th class="text-center">QC</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monitoring->details as $detail)
                                <tr>
                                    <td class="text-center">{{ $detail->no_urut }}</td>
                                    <td class="text-right">{{ $detail->saldo_awal_bagus ? number_format($detail->saldo_awal_bagus, 2) : '-' }}</td>
                                    <td class="text-center">{{ $detail->saldo_awal_bagus_unit ?? '-' }}</td>
                                    <td class="text-right">{{ $detail->masuk_dari_qc_produksi ? number_format($detail->masuk_dari_qc_produksi, 2) : '-' }}</td>
                                    <td class="text-center">{{ $detail->masuk_dari_qc_unit ?? '-' }}</td>
                                    <td class="text-right">{{ $detail->dikerjakan_sewing_produksi ? number_format($detail->dikerjakan_sewing_produksi, 2) : '-' }}</td>
                                    <td class="text-center">{{ $detail->dikerjakan_sewing_unit ?? '-' }}</td>
                                    <td class="text-right">{{ $detail->sisa_penumpukan_saldo_akhir ? number_format($detail->sisa_penumpukan_saldo_akhir, 2) : '-' }}</td>
                                    <td class="text-center">{{ $detail->sisa_penumpukan_unit ?? '-' }}</td>
                                    <td class="text-right">{{ $detail->sisa_bagus ? number_format($detail->sisa_bagus, 2) : '-' }}</td>
                                    <td class="text-right">{{ $detail->wudhu ? number_format($detail->wudhu, 2) : '-' }}</td>
                                    <td class="text-right">{{ $detail->bs_sewing ? number_format($detail->bs_sewing, 2) : '-' }}</td>
                                    <td class="text-right">{{ $detail->qc ? number_format($detail->qc, 2) : '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center">Tidak ada data detail</td>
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
@endsection
