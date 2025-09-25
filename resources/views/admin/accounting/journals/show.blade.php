@extends('layouts.app')
@section('title')Detail Jurnal Umum @endsection
@section('subtitle')Lihat Detail @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<style>
    .badge {
        padding: 0.5em 0.8em;
        margin-left: 0.5rem;
    }
    .badge-warning {
        background-color: #ffc107;
        color: black;
    }
    .badge-success {
        background-color: #28a745;
        color: white;
    }
    .badge-danger {
        background-color: #dc3545;
        color: white;
    }
    .details-table th {
        width: 200px;
    }
</style>
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->
            @include('utils.alerts')
            
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg mb-5">
                        <div class="card-header">
                            <h3 class="card-title">Detail Jurnal #{{ $journal->id }}</h3>
                            <div class="card-toolbar">
                                <span class="badge badge-{{ $journal->status == 'Draft' ? 'warning' : ($journal->status == 'Posted' ? 'success' : 'danger') }}">{{ $journal->status }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless details-table">
                                <tr>
                                    <th>Nomor Jurnal</th>
                                    <td>{{ $journal->id }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ \Carbon\Carbon::parse($journal->date)->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Referensi</th>
                                    <td>{{ $journal->reference ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $journal->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge badge-{{ $journal->status == 'Draft' ? 'warning' : ($journal->status == 'Posted' ? 'success' : 'danger') }}">
                                            {{ $journal->status }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Dibuat Oleh</th>
                                    <td>{{ $journal->creator->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Diperbarui Oleh</th>
                                    <td>{{ $journal->updater->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>{{ \Carbon\Carbon::parse($journal->created_at)->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Diperbarui</th>
                                    <td>{{ \Carbon\Carbon::parse($journal->updated_at)->format('d F Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header">
                            <h3 class="card-title">Entri Jurnal</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
                                    <thead class="thead-dark">
                                        <tr class="bg-dark text-start text-muted fw-bolder fs-7 gs-0">
                                            <th>Kode Akun</th>
                                            <th>Nama Akun</th>
                                            <th>Deskripsi</th>
                                            <th class="text-end">Debit</th>
                                            <th class="text-end">Kredit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($journal->details as $detail)
                                        <tr>
                                            <td>{{ $detail->account->code }}</td>
                                            <td>{{ $detail->account->name }}</td>
                                            <td>{{ $detail->description }}</td>
                                            <td class="text-end">{{ number_format($detail->debit, 2, ',', '.') }}</td>
                                            <td class="text-end">{{ number_format($detail->credit, 2, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="fw-bold">
                                            <td colspan="3" class="text-end">Total:</td>
                                            <td class="text-end">{{ number_format($journal->details->sum('debit'), 2, ',', '.') }}</td>
                                            <td class="text-end">{{ number_format($journal->details->sum('credit'), 2, ',', '.') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div class="mt-5">
                                <a href="{{ route('journals.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                                
                                @if($journal->status == 'Draft')
                                <a href="{{ route('journals.edit', $journal->id) }}" class="btn btn-primary">
                                    Edit Jurnal <i class="bi bi-pencil"></i>
                                </a>
                                
                                <a href="{{ route('journals.post', $journal->id) }}" class="btn btn-success"
                                   onclick="return confirm('Anda yakin ingin posting jurnal ini? Setelah diposting, jurnal tidak dapat diubah.')">
                                    Posting Jurnal <i class="bi bi-arrow-up-circle"></i>
                                </a>
                                @endif
                                
                                @if($journal->status == 'Posted')
                                <a href="{{ route('journals.void', $journal->id) }}" class="btn btn-danger"
                                   onclick="return confirm('Anda yakin ingin membatalkan (void) jurnal ini? Tindakan ini akan membalikkan semua transaksi.')">
                                    Void Jurnal <i class="bi bi-x-circle"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection