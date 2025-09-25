@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Detail Pembayaran Hutang @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Daftar Hutang @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Card-->
            <div class="card shadow-lg">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Detail Pembayaran Hutang</h3>
                    </div>
                    <div class="card-toolbar">
                        {{-- <a href="{{ route('debt-payments.payment', $payment->debt_id) }}" class="btn btn-secondary"> --}}
                        <a href="{{ route('list-bayar-hutang.index') }}" class="btn btn-secondary">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                </svg>
                            </span>
                            Kembali
                        </a>
                        
                        @if($journal)
                        <a href="{{ route('journals.show', $journal->id) }}" class="btn btn-primary ms-2">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor"/>
                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                </svg>
                            </span>
                            Lihat Jurnal
                        </a>
                        @endif
                        
                        <a href="#" onclick="window.print()" class="btn btn-success ms-2">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M17 17H7V15H17V17Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M17 9H7V13H17V9Z" fill="currentColor"/>
                                    <path d="M21 9H3C2.4 9 2 8.6 2 8V5C2 4.4 2.4 4 3 4H21C21.6 4 22 4.4 22 5V8C22 8.6 21.6 9 21 9ZM5 5.5C4.7 5.5 4.5 5.7 4.5 6C4.5 6.3 4.7 6.5 5 6.5C5.3 6.5 5.5 6.3 5.5 6C5.5 5.7 5.3 5.5 5 5.5ZM8 5.5C7.7 5.5 7.5 5.7 7.5 6C7.5 6.3 7.7 6.5 8 6.5C8.3 6.5 8.5 6.3 8.5 6C8.5 5.7 8.3 5.5 8 5.5Z" fill="currentColor"/>
                                    <path d="M19 9L19 22L5 22L5 9L19 9Z" fill="currentColor"/>
                                </svg>
                            </span>
                            Cetak
                        </a>
                    </div>

                    <!-- Detail Pembayaran -->
                    <div class="mb-6 print-section">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-5 mb-5">
                            <div>
                                <h3 class="fw-bold mb-0">BUKTI PEMBAYARAN HUTANG</h3>
                                <p class="text-gray-600">No. Ref: {{ $payment->reference_no ?? 'DEBT-PAY-'.$payment->id }}</p>
                            </div>
                            <div class="text-end">
                                <h4 class="fw-bold mb-0">
                                    @if($payment->debt->status == 'unpaid')
                                        <span class="badge badge-light-danger">Belum Dibayar</span>
                                    @elseif($payment->debt->status == 'partial')
                                        <span class="badge badge-light-warning">Dibayar Sebagian</span>
                                    @elseif($payment->debt->status == 'paid')
                                        <span class="badge badge-light-success">Lunas</span>
                                    @endif
                                </h4>
                                <p class="text-gray-600">Tanggal: {{ date('d-m-Y', strtotime($payment->payment_date)) }}</p>
                            </div>
                        </div>

                        <!-- Info Supplier & Hutang -->
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-3">Informasi Supplier</h5>
                                <p class="mb-1"><strong>Nama    :</strong> {{ $payment->debt->purchase->supplier->nama ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Alamat  :</strong> {{ $payment->debt->purchase->supplier->alamat ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Telepon :</strong> {{ $payment->debt->purchase->supplier->telepon ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Owner   :</strong> {{ $payment->debt->purchase->supplier->nama_pemilik ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-3">Informasi Hutang</h5>
                                <p class="mb-1"><strong>No. Pembelian       :</strong> {{ $payment->debt->purchase->reference ?? 'N/A' }}</p>
                                <p class="mb-1"><strong>Tanggal Pembelian   :</strong> {{ $payment->debt->purchase ? date('d-m-Y', strtotime($payment->debt->purchase->order_date)) : 'N/A' }}</p>
                                <p class="mb-1"><strong>Total Hutang        :</strong> Rp {{ number_format($payment->debt->amount, 0, ',', '.') }}</p>
                                <p class="mb-1"><strong>Jatuh Tempo         :</strong> {{ date('d-m-Y', strtotime($payment->debt->due_date)) }}</p>
                            </div>
                        </div>

                        <!-- Detail Pembayaran -->
                        <div class="table-responsive mb-5">
                            <table class="table table-rounded border border-gray-800 gy-7 gs-7">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-800">
                                        <th colspan="2" class="text-center">DETAIL PEMBAYARAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td width="30%"><strong>Jumlah Pembayaran</strong></td>
                                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Metode Pembayaran</strong></td>
                                        <td>
                                            @if($payment->payment_method == 'cash')
                                                <span class="badge badge-light-success">Tunai</span>
                                            @elseif($payment->payment_method == 'transfer')
                                                <span class="badge badge-light-primary">Transfer Bank</span>
                                            @elseif($payment->payment_method == 'check')
                                                <span class="badge badge-light-info">Cek/Giro</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sumber Dana</strong></td>
                                        <td>{{ $payment->chartOfAccount->name ?? '' }} - {{ $payment->chartOfAccount->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Biaya Admin</strong></td>
                                        <td>Rp {{ number_format($payment->admin_fee, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>No. Referensi</strong></td>
                                        <td>{{ $payment->reference_no ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Catatan</strong></td>
                                        <td>{{ $payment->notes ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Petugas</strong></td>
                                        <td>{{ $payment->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Input</strong></td>
                                        <td>{{ date('d-m-Y H:i', strtotime($payment->created_at)) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Ringkasan Hutang -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Catatan
                                    <p class="fs-6 text-gray-700">
                                        Pembayaran ini telah dicatat dalam sistem. Jika ada pertanyaan atau masalah, 
                                        silakan hubungi bagian IT perusahaan.
                                    </p>
                                </div>
                                {{-- <h5 class="fw-bold mb-3">Catatan</h5>
                                <p class="fs-6 text-gray-700">
                                    Pembayaran ini telah dicatat dalam sistem. Jika ada pertanyaan atau masalah, 
                                    silakan hubungi bagian keuangan perusahaan.
                                </p> --}}
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-4 bg-light-primary">
                                    <h5 class="fw-bold mb-3">Ringkasan Hutang</h5>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Total Hutang:</span>
                                        <span class="fw-bold">Rp {{ number_format($payment->debt->amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Total Terbayar:</span>
                                        <span class="fw-bold">Rp {{ number_format($payment->debt->paid_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Sisa Hutang:</span>
                                        <span class="fw-bold">Rp {{ number_format($payment->debt->remaining_amount, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    

                    <!-- Journal Entry Section -->
                    @if($journal && $journalDetails)
                    <div class="mt-8">
                        <h4 class="fw-bold mb-4">Jurnal Entry</h4>
                        <div class="table-responsive">
                            <table class="table table-rounded border gy-7 gs-7">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                                        <th>No. Jurnal</th>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $journal->journal_number }}</td>
                                        <td>{{ date('d-m-Y', strtotime($journal->date)) }}</td>
                                        <td>{{ $journal->description }}</td>
                                        <td>
                                            @if($journal->status == 'Draft')
                                                <span class="badge badge-light-warning">Draft</span>
                                            @elseif($journal->status == 'Posted')
                                                <span class="badge badge-light-success">Posted</span>
                                            @elseif($journal->status == 'Void')
                                                <span class="badge badge-light-danger">Void</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="table-responsive mt-4">
                            <table class="table table-rounded border gy-7 gs-7">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                                        <th>Akun</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Kredit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($journalDetails as $detail)
                                    <tr>
                                        <td>{{ $detail->account->account_number }} - {{ $detail->account->account_name }}</td>
                                        <td>{{ $detail->description ?? '-' }}</td>
                                        <td class="text-end">{{ $detail->debit > 0 ? 'Rp '.number_format($detail->debit, 0, ',', '.') : '-' }}</td>
                                        <td class="text-end">{{ $detail->credit > 0 ? 'Rp '.number_format($detail->credit, 0, ',', '.') : '-' }}</td>
                                    </tr>
                                    @endforeach
                                    <tr class="fw-bold bg-light">
                                        <td colspan="2" class="text-end">Total</td>
                                        <td class="text-end">Rp {{ number_format($journalDetails->sum('debit'), 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($journalDetails->sum('credit'), 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Signature Section for Printing -->
                    <div class="d-none d-print-block mt-8">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <p class="mb-5">Dibuat Oleh,</p>
                                    <p class="mt-5">________________</p>
                                    <p>( {{ $payment->user->name ?? 'Staff Keuangan' }} )</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <p class="mb-5">Disetujui Oleh,</p>
                                    <p class="mt-5">________________</p>
                                    <p>( Manager Keuangan )</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <p class="mb-5">Diterima Oleh,</p>
                                    <p class="mt-5">________________</p>
                                    <p>( {{ $payment->debt->purchase->supplier->name ?? 'Supplier' }} )</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>
@endsection

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .card, .card * {
            visibility: visible;
        }
        .card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .card-toolbar, .no-print {
            display: none !important;
        }
        .print-section {
            break-inside: avoid;
        }
    }
    .badge {
        font-size: 0.85rem;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Tidak ada yang perlu dijalankan saat ini
    });
</script>
@endpush
```