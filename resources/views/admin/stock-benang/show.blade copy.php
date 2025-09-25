@extends('layouts.app')
@section('title')
    View Laporan Stock Benang
@endsection
@section('subtitle')
    Detail Report Stock Benang
@endsection
@section('menuUtama')
    Manufacture
@endsection
@section('menuItem')
    Stock Benang
@endsection

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Toolbar-->
                @include('partials.toolbar')
                <!--end::Toolbar-->
                @include('utils.alerts')
                <form id="kt_mps_create_form" class="form d-flex flex-column flex-lg-row"
                    action="{{ route('master-production-schedule.store') }}" method="POST">
                    @csrf

                    <!--begin::Main column-->
                    <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                        <!--begin::Template selection-->
                        <div class="card shadow-lg card-flush py-4">

                            <div class="card-header">
                                <div class="card-title">
                                    <h2>Detail Laporan Stock Benang - {{ $header->tanggal_laporan->format('d/m/Y') }} </h2>
                                    <div>
                                        @if ($header->status == 'draft')
                                            <form action="{{ route('stock-benang.finalize', $header->id) }}" method="POST"
                                                style="display: inline;">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-success"
                                                    onclick="return confirm('Finalisasi laporan ini?')">
                                                    <i class="fas fa-check"></i> Finalisasi
                                                </button>
                                            </form>
                                            <a href="{{ route('stock-benang.edit', $header->id) }}" class="btn btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        @endif
                                        <a href="{{ route('stock-benang.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Tanggal Laporan:</strong><br>
                                            {{ $header->tanggal_laporan->format('d/m/Y') }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Status:</strong><br>
                                            <span
                                                class="badge badge-{{ $header->status == 'final' ? 'success' : 'warning' }} badge-lg">
                                                {{ ucfirst($header->status) }}
                                            </span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Dibuat Oleh:</strong><br>
                                            {{ $header->created_by }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Tanggal Dibuat:</strong><br>
                                            {{ $header->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                    @if ($header->keterangan)
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <strong>Keterangan:</strong><br>
                                                {{ $header->keterangan }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>


                        </div>

                        {{-- Stock Details by Jenis Benang --}}
                        @foreach ($groupedDetails as $jenisBerang => $details)
                            <div class="card shadow mb-4">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h4>{{ $jenisBerang }}</h2>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm">
                                            <thead class="bg-light">
                                                <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                                    <th>No</th>
                                                    <th>Warna</th>
                                                    <th>Supplier</th>
                                                    <th class="text-center">Stok Awal<br><small>Cones | KG</small></th>
                                                    <th class="text-center">Masuk Supplier<br><small>Cones | KG</small>
                                                    </th>
                                                    <th class="text-center">Pengeluaran<br><small>Cones | KG</small>
                                                    </th>
                                                    <th class="text-center">Stok Akhir<br><small>Cones | KG</small></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $totalStokAwalCones = 0;
                                                    $totalStokAwalKg = 0;
                                                    $totalMasukCones = 0;
                                                    $totalMasukKg = 0;
                                                    $totalKeluarCones = 0;
                                                    $totalKeluarKg = 0;
                                                    $totalStokAkhirCones = 0;
                                                    $totalStokAkhirKg = 0;
                                                @endphp

                                                @foreach ($details as $detail)
                                                    @php
                                                        $totalStokAwalCones += $detail->stok_awal_cones;
                                                        $totalStokAwalKg += $detail->stok_awal_kg;
                                                        $totalMasukCones += $detail->masuk_supplier_cones;
                                                        $totalMasukKg += $detail->masuk_supplier_kg;
                                                        $totalKeluarCones += $detail->pengeluaran_cones;
                                                        $totalKeluarKg += $detail->pengeluaran_kg;
                                                        $totalStokAkhirCones += $detail->stok_akhir_cones;
                                                        $totalStokAkhirKg += $detail->stok_akhir_kg;
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $detail->masterBenang->warna }}</td>
                                                        <td>{{ $detail->masterBenang->supplier }}</td>
                                                        <td class="text-center">
                                                            {{ number_format($detail->stok_awal_cones) }} |
                                                            {{ number_format($detail->stok_awal_kg, 2) }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ number_format($detail->masuk_supplier_cones) }} |
                                                            {{ number_format($detail->masuk_supplier_kg, 2) }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ number_format($detail->pengeluaran_cones) }} |
                                                            {{ number_format($detail->pengeluaran_kg, 2) }}
                                                        </td>
                                                        <td
                                                            class="text-center font-weight-bold {{ $detail->stok_akhir_cones < 0 || $detail->stok_akhir_kg < 0 ? 'text-danger' : '' }}">
                                                            {{ number_format($detail->stok_akhir_cones) }} |
                                                            {{ number_format($detail->stok_akhir_kg, 2) }}
                                                        </td>
                                                    </tr>
                                                @endforeach

                                                {{-- Subtotal --}}
                                                <tr class="bg-light font-weight-bold">
                                                    <td colspan="3" class="text-right">TOTAL {{ $jenisBerang }}:
                                                    </td>
                                                    <td class="text-center">
                                                        {{ number_format($totalStokAwalCones) }} |
                                                        {{ number_format($totalStokAwalKg, 2) }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ number_format($totalMasukCones) }} |
                                                        {{ number_format($totalMasukKg, 2) }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ number_format($totalKeluarCones) }} |
                                                        {{ number_format($totalKeluarKg, 2) }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ number_format($totalStokAkhirCones) }} |
                                                        {{ number_format($totalStokAkhirKg, 2) }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Grand Total --}}
                        <div class="card shadow mb-4 border-primary">
                            <div class="card-header bg-primary text-white">
                                <div class="card-title">
                                    <h4 class="m-0 font-weight-bold text-white">GRAND TOTAL</h2>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <h4 class="text-primary">
                                            {{ number_format($header->details->sum('stok_awal_cones')) }}</h4>
                                        <small>Total Stok Awal (Cones)</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-success">
                                            {{ number_format($header->details->sum('masuk_supplier_cones')) }}</h4>
                                        <small>Total Masuk (Cones)</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-danger">
                                            {{ number_format($header->details->sum('pengeluaran_cones')) }}</h4>
                                        <small>Total Keluar (Cones)</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-info">
                                            {{ number_format($header->details->sum('stok_akhir_cones')) }}</h4>
                                        <small>Total Stok Akhir (Cones)</small>
                                    </div>
                                </div>
                                <hr>
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <h4 class="text-primary">
                                            {{ number_format($header->details->sum('stok_awal_kg'), 2) }}</h4>
                                        <small>Total Stok Awal (KG)</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-success">
                                            {{ number_format($header->details->sum('masuk_supplier_kg'), 2) }}</h4>
                                        <small>Total Masuk (KG)</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-danger">
                                            {{ number_format($header->details->sum('pengeluaran_kg'), 2) }}</h4>
                                        <small>Total Keluar (KG)</small>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-info">
                                            {{ number_format($header->details->sum('stok_akhir_kg'), 2) }}</h4>
                                        <small>Total Stok Akhir (KG)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Template selection-->
                    </div>
                    <!--end::Main column-->
                </form>
            </div>
        </div>
    </div>
@endsection
