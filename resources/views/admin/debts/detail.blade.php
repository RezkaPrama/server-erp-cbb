@extends('layouts.app')
@section('title') @endsection
@section('subtitle')Hutang @endsection
@section('menuUtama')Daftar Hutang @endsection
@section('menuItem')Hutang Keseluruhan @endsection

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
                        Daftar Total Hutang 
                    </h5>
                    {{-- <div>
                        <a href="{{ route('admin.mesin.create') }}" class="btn btn-primary">
                            <i class="ph-plus-circle me-1"></i> Tambah Mesin
                        </a>
                    </div> --}}
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="machineTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th width="5%">No</th>
                                    <th width="10%">Kode Pembelian</th>
                                    <th width="10%">Jumlah Date P.O</th>
                                    <th width="10%">Jumlah Hutang</th>
                                    <th width="10%">TOP</th>
                                    <th width="20%">Due Date</th>
                                    <th width="20%">Aging (Hari) </th>
                                    <th width="10%">Hutang Jatuh Tempo</th>
                                    <th width="15%">Rata-rata Aging(Hari)</th>
                                    <th width="10%">Rata-rata Aging(Hari)</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($debts as $debt)
                                    @php
                                        $documentDate = optional($debt->purchase->received_at ?? $debt->purchase->purchase_date ?? $debt->created_at);
                                        $termOfPayment = $debt->purchase->term_of_payment ?? 30;
                                        $dueDate = $documentDate->copy()->addDays($termOfPayment);
                                        $today = \Carbon\Carbon::now();
                                        $aging = $today->diffInDays($dueDate, false) * -1;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $debt->purchase->reference ?? '-' }}</td>
                                        <td>{{ $documentDate->format('d F Y') }}</td>
                                        <td>Rp. {{ number_format($debt->amount, 0, ',', '.') }}</td>
                                        <td>{{ $dueDate->format('d F Y') }}</td>
                                        <td>
                                            {{ $aging >= 0 ? $aging . ' hari' : 'Belum Jatuh Tempo (' . abs($aging) . ' hari lagi)' }}
                                        </td>
                                        <td>Rp. {{ number_format($totalHutangJatuhTempo, 0, ',', '.') }}</td>
                                        <td>{{ $averageAging }} Hari</td>
                                        <td>{{ $termOfPayment }} Hari</td>
                                        <td>
                                            @if($debt->status == 'unpaid')
                                                <span class="btn btn-danger btn-sm">{{ ucfirst($debt->status) }}</span>
                                            @elseif($debt->status == 'paid')
                                                <span class="btn btn-success btn-sm">{{ ucfirst($debt->status) }}</span>
                                            @else
                                                <span class="btn btn-secondary btn-sm">{{ ucfirst($debt->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Data Tidak Ada</td>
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
