@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Riwayat Pembayaran Hutang @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Riwayat Pembayaran @endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    .debt-info {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    
    .debt-info h5 {
        color: #495057;
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    
    .info-label {
        font-weight: 500;
        color: #6c757d;
    }
    
    .info-value {
        font-weight: 600;
        color: #212529;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .payment-history-table {
        width: 100% !important;
    }
</style>
@endpush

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
                        <h3 class="card-title">Riwayat Pembayaran Hutang</h3>
                    </div>
                    <div class="card-toolbar">
                        <div class="d-flex gap-3">
                            <!-- Export PDF Button -->
                            <button type="button" class="btn btn-sm btn-success" id="exportPdfBtn">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </button>
                            
                            <a href="{{ route('debt-payments.index') }}" class="btn btn-sm btn-light">
                                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Hutang
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body">
                    <!-- Debt Information -->
                    <div class="debt-info">
                        <h5><i class="bi bi-info-circle"></i> Informasi Hutang</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-row">
                                    <span class="info-label">Referensi:</span>
                                    <span class="info-value">{{ $debt->purchase ? $debt->purchase->reference : '-' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Supplier:</span>
                                    <span class="info-value">{{ $debt->purchase && $debt->purchase->supplier ? $debt->purchase->supplier->nama : ($debt->vendor ?? '-') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Nama Akun:</span>
                                    <span class="info-value">{{ $debt->coa ? $debt->coa->name : '-' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Deskripsi:</span>
                                    <span class="info-value">{{ $debt->desc ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-row">
                                    <span class="info-label">Total Hutang:</span>
                                    <span class="info-value text-danger">Rp {{ number_format($debt->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Jumlah Dibayar:</span>
                                    <span class="info-value text-success">Rp {{ number_format($debt->paid_amount ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Sisa Hutang:</span>
                                    <span class="info-value text-warning">Rp {{ number_format($debt->remaining_amount ?? $debt->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Jatuh Tempo:</span>
                                    <span class="info-value">{{ \Carbon\Carbon::parse($debt->due_date)->format('d-m-Y') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Status :</span>
                                    <span class="info-value">
                                        @if($debt->status == 'unpaid')
                                            <span class="badge badge-light-danger">Belum Dibayar</span>
                                        @elseif($debt->status == 'partial')
                                            <span class="badge badge-light-warning">Sebagian</span>
                                        @elseif($debt->status == 'paid')
                                            <span class="badge badge-light-success">Lunas</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment History Table -->
                    <div class="mt-6">
                        <h5><i class="bi bi-clock-history"></i> Riwayat Pembayaran</h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded payment-history-table" id="payment-history-table">
                                <thead>
                                    <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Kode Pembayaran</th>
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Biaya Admin</th>
                                        <th class="text-center">Metode</th>
                                        <th class="text-center">Akun</th>
                                        <th class="text-center">Referensi</th>
                                        <th class="text-center">Catatan</th>
                                        <th class="text-center">Dibuat Oleh</th>
                                        <th class="text-center">Waktu Input</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                            </table>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        // Initialize DataTable
        const paymentHistoryTable = $('#payment-history-table').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: {
                url: "{{ route('payment-history-data', $debt->id) }}",
            },
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    data: 'payment_code',
                    name: 'payment_code',
                    className: 'text-center',
                    render: function(data) {
                        return data || '-';
                    }
                },
                {
                    data: 'payment_date_formatted',
                    name: 'payment_date',
                    className: 'text-center'
                },
                {
                    data: 'amount_formatted',
                    name: 'amount',
                    className: 'text-center'
                },
                {
                    data: 'admin_fee_formatted',
                    name: 'admin_fee',
                    className: 'text-center'
                },
                {
                    data: 'payment_method_formatted',
                    name: 'payment_method',
                    className: 'text-center'
                },
                {
                    data: 'coa_name',
                    name: 'coa_name',
                    className: 'text-center',
                    render: function(data) {
                        return data || '-';
                    }
                },
                {
                    data: 'reference_no',
                    name: 'reference_no',
                    className: 'text-center',
                    render: function(data) {
                        return data || '-';
                    }
                },
                {
                    data: 'notes',
                    name: 'notes',
                    className: 'text-center',
                    render: function(data) {
                        return data || '-';
                    }
                },
                {
                    data: 'user_name',
                    name: 'user_name',
                    className: 'text-center',
                    render: function(data) {
                        return data || '-';
                    }
                },
                {
                    data: 'created_at_formatted',
                    name: 'created_at',
                    className: 'text-center'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],
            order: [[2, 'desc']], // Sort by payment date descending
            pageLength: 10,
            responsive: true
        });

        // Export PDF functionality
        document.getElementById('exportPdfBtn').addEventListener('click', function() {
            // Show loading state
            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></i> Generating PDF...';
            btn.disabled = true;

            // Create URL for PDF export
            const exportUrl = "{{ route('debt-payment-history.export-pdf', $debt->id) }}";
            
            // Open PDF in new window
            window.open(exportUrl, '_blank');
            
            // Restore button state
            setTimeout(function() {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 2000);
        });

        // Delete payment function
        window.deletePayment = function(paymentId) {
            Swal.fire({
                text: "Apakah Anda yakin akan menghapus pembayaran ini?",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Tidak, batal",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then(function(result) {
                if (result.value) {
                    // Here you would implement the delete functionality
                    // This is just a placeholder
                    console.log('Delete payment with ID:', paymentId);
                    
                    // Example implementation:
                    /*
                    fetch(`/admin/accounting/debt-payments/delete-payment/${paymentId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                text: "Pembayaran berhasil dihapus!",
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: "Ok",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then(function() {
                                paymentHistoryTable.ajax.reload();
                            });
                        }
                    });
                    */
                }
            });
        };
    });
</script>
@endpush