@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Pembayaran Hutang @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Daftar Hutang @endsection

@push('styles')
<style>
    .form-group {
        margin-bottom: 1rem;
    }
    .invalid-feedback {
        display: block;
    }
    .debt-info {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .debt-info h4 {
        margin-bottom: 15px;
        color: #5E6278;
    }
    .debt-info .row {
        margin-bottom: 10px;
    }
    .debt-info .label {
        font-weight: bold;
    }
    .payment-history {
        margin-top: 20px;
    }
    .payment-form {
        margin-top: 20px;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 5px;
    }
    .summary-box {
        background-color: #f1f1f1;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .summary-box .amount {
        font-size: 1.2rem;
        font-weight: bold;
        color: #3f4254;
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
                        <h3>Pembayaran Hutang</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('daftar-hutang.index') }}" class="btn btn-secondary">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                </svg>
                            </span>
                            Kembali
                        </a>
                    </div>
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!-- Debt Information Section -->
                    <div class="debt-info">
                        <h4>Informasi Hutang</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4 label">Kode Pembelian</div>
                                    <div class="col-md-8">: {{ $debt->purchase->code ?? 'N/A' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 label">Supplier</div>
                                    <div class="col-md-8">: {{ $debt->purchase->supplier->name ?? 'N/A' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 label">Tanggal PO</div>
                                    <div class="col-md-8">: {{ $debt->purchase ? date('d-m-Y', strtotime($debt->purchase->order_date)) : 'N/A' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4 label">Jumlah Hutang</div>
                                    <div class="col-md-8">: Rp {{ number_format($debt->amount, 0, ',', '.') }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 label">Jatuh Tempo</div>
                                    <div class="col-md-8">: {{ date('d-m-Y', strtotime($debt->due_date)) }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 label">Status</div>
                                    <div class="col-md-8">: 
                                        @if($debt->status == 'unpaid')
                                            <span class="badge badge-light-danger">Belum Dibayar</span>
                                        @elseif($debt->status == 'partial')
                                            <span class="badge badge-light-warning">Dibayar Sebagian</span>
                                        @elseif($debt->status == 'paid')
                                            <span class="badge badge-light-success">Lunas</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Summary -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="summary-box">
                                <h6 class="text-gray-800">Total Hutang</h6>
                                <div class="amount">Rp {{ number_format($debt->amount, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-box">
                                <h6 class="text-gray-800">Sudah Dibayar</h6>
                                <div class="amount">Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-box">
                                <h6 class="text-gray-800">Sisa Hutang</h6>
                                <div class="amount">Rp {{ number_format($debt->amount - $debt->paid_amount, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    @if($debt->status != 'paid')
                    <!-- Payment Form -->
                    <div class="payment-form">
                        <h4 class="mb-4">Form Pembayaran</h4>
                        <form action="{{ route('debts.process-payment', $debt->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="debt_id" value="{{ $debt->id }}">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Tanggal Pembayaran</label>
                                        <input type="date" class="form-control @error('payment_date') is-invalid @enderror" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                        @error('payment_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Jumlah Pembayaran</label>
                                        <input type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $debt->amount - $debt->paid_amount) }}" required>
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Metode Pembayaran</label>
                                        <select class="form-select @error('payment_method') is-invalid @enderror" name="payment_method" required>
                                            <option value="" selected disabled>Pilih Metode Pembayaran</option>
                                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Tunai</option>
                                            <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                            <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Cek/Giro</option>
                                        </select>
                                        @error('payment_method')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Referensi Pembayaran</label>
                                        <input type="text" class="form-control @error('reference_no') is-invalid @enderror" name="reference_no" value="{{ old('reference_no') }}" placeholder="No. Referensi/Transaksi">
                                        @error('reference_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Biaya Admin Bank</label>
                                <input type="number" class="form-control @error('admin_fee') is-invalid @enderror" 
                                    name="admin_fee" value="{{ old('admin_fee', 0) }}" step="0.01">
                                @error('admin_fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Catatan</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3" placeholder="Catatan pembayaran">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-end">
                                <button type="reset" class="btn btn-light me-3">Reset</button>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">Simpan Pembayaran</span>
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif

                    <!-- Payment History -->
                    <div class="payment-history">
                        <h4 class="mb-4">Riwayat Pembayaran</h4>
                        
                        @if(count($debt->payments) > 0)
                        <table class="table table-rounded table-striped border gy-7 gs-7">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Referensi</th>
                                    <th>Catatan</th>
                                    <th>Petugas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($debt->payments as $index => $payment)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ date('d-m-Y', strtotime($payment->payment_date)) }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if($payment->payment_method == 'cash')
                                            <span class="badge badge-light-success">Tunai</span>
                                        @elseif($payment->payment_method == 'transfer')
                                            <span class="badge badge-light-primary">Transfer Bank</span>
                                        @elseif($payment->payment_method == 'check')
                                            <span class="badge badge-light-info">Cek/Giro</span>
                                        @endif
                                    </td>
                                    <td>{{ $payment->reference_no ?? '-' }}</td>
                                    <td>{{ $payment->notes ?? '-' }}</td>
                                    <td>{{ $payment->user->name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('debt-payments.show', $payment->id) }}" class="btn btn-icon btn-light-primary btn-sm me-1" title="Detail">
                                            <span class="svg-icon svg-icon-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M15.43 8.56949L10.744 15.1395C10.6422 15.282 10.5804 15.453 10.5804 15.6291C10.5804 16.0097 10.891 16.3203 11.2716 16.3203C11.4266 16.3203 11.5708 16.2689 11.6894 16.1851L15.4837 13.1865C15.9644 12.7983 15.9644 12.0683 15.4837 11.6802L13.5974 10.1105C13.273 9.8461 12.8055 9.84547 12.4811 10.1105L11.2716 11.0195C10.9371 11.2839 10.9371 11.7936 11.2716 12.058L12.0365 12.6637C12.2109 12.8032 12.2109 13.0748 12.0365 13.2143L10.744 14.1573C10.5804 14.2834 10.3357 14.2834 10.1722 14.1573L8.69049 13.0172C8.39297 12.7863 8.39297 12.34 8.69049 12.1091L15.43 8.56949Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                        </a>
                                        {{-- <a href="#" class="btn btn-icon btn-light-danger btn-sm delete-payment" data-id="{{ $payment->id }}" title="Hapus">
                                            <span class="svg-icon svg-icon-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor" />
                                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor" />
                                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                        </a> --}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <div class="alert alert-info">
                            Belum ada riwayat pembayaran untuk hutang ini.
                        </div>
                        @endif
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
    $(document).ready(function() {
        // Delete payment confirmation
        // $('.delete-payment').on('click', function(e) {
        //     e.preventDefault();
            
        //     const paymentId = $(this).data('id');
            
        //     Swal.fire({
        //         title: 'Apakah Anda yakin?',
        //         text: "Pembayaran yang sudah dihapus tidak dapat dikembalikan!",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#3085d6',
        //         cancelButtonColor: '#d33',
        //         confirmButtonText: 'Ya, hapus!',
        //         cancelButtonText: 'Batal'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             // Create and submit form for deletion
        //             const form = document.createElement('form');
        //             form.method = 'POST';
        //             form.action = "{{ route('debts.payment') }}/" + paymentId;
        //             form.innerHTML = `
        //                 @csrf
        //                 @method('DELETE')
        //             `;
        //             document.body.appendChild(form);
        //             form.submit();
        //         }
        //     });
        // });

        // Format currency input
        $('input[name="amount"]').on('input', function() {
            const value = $(this).val();
            if(value > {{ $debt->amount - $debt->paid_amount }}) {
                $(this).val({{ $debt->amount - $debt->paid_amount }});
            }
        });
    });
</script>
@endpush