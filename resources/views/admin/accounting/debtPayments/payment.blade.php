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
                <div class="card-header">
                    <h3 class="card-title">Pembayaran Hutang</h3>
                    <div class="card-toolbar">
                        <a href="{{ route('debt-payments.index') }}" class="btn btn-secondary">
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
                        <h4 class="mb-10">Informasi Hutang</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4 label">Kode Pembelian</div>
                                    <div class="col-md-8">: {{ $debt->purchase->reference ?? 'N/A' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 label">Supplier</div>
                                    <div class="col-md-8">: {{ $debt->purchase->supplier->nama ?? 'N/A' }}</div>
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
                            
                            <div class="d-flex align-items-center bg-light-warning rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-warning me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"></path>
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-gray-800 text-hover-primary fs-6">Total Hutang</a>
                                    <span class="text-muted fw-bold d-block amount">Rp {{ number_format($debt->amount, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- <div class="summary-box">
                                <h6 class="text-gray-800">Total Hutang</h6>
                                <div class="amount">Rp {{ number_format($debt->amount, 0, ',', '.') }}</div>
                            </div> --}}
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center bg-light-success rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-success me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"></path>
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-gray-800 text-hover-primary fs-6">Sudah Dibayar</a>
                                    <span class="text-muted fw-bold d-block amount">Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            {{-- <div class="summary-box">
                                <h6 class="text-gray-800">Sudah Dibayar</h6>
                                <div class="amount">Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</div>
                            </div> --}}
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center bg-light-info rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-info me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"></path>
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="fw-bolder text-gray-800 text-hover-primary fs-6">Sisa Hutang</a>
                                    <span class="text-muted fw-bold d-block amount">Rp {{ number_format($debt->amount - $debt->paid_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            {{-- <div class="summary-box">
                                <h6 class="text-gray-800">Sisa Hutang</h6>
                                <div class="amount">Rp {{ number_format($debt->amount - $debt->paid_amount, 0, ',', '.') }}</div>
                            </div> --}}
                        </div>
                    </div>

                    @if($debt->status != 'paid')
                    <!-- Payment Form -->
                    <div class="payment-form">
                        <h4 class="mb-4">Form Pembayaran</h4>
                        <form action="{{ route('debt-payments.process-payment', $debt->id) }}" method="POST">
                        {{-- <form action="{{ route('debts.process-payment', $debt->id) }}" method="POST"> --}}
                            @csrf
                            <input type="hidden" name="debt_id" value="{{ $debt->id }}">
                            
                            <div class="row mb-3">
                                <div class="form-group mb-3">
                                    <label class="form-label">Akun Perkiraan</label>
                                    <select class="form-select form-select-solid @error('coa_id') is-invalid @enderror" data-control="select2" name="coa_id" required>
                                        <option value="" selected disabled>Pilih Akun</option>
                                        @foreach($coas as $account)
                                            <option value="{{ $account->id_coa }}" {{ old('coa_id') == $account->id_coa ? 'selected' : '' }}>
                                                {{ $account->code }} - {{ $account->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('coa_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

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
                                        <input type="number" class="form-control @error('payment_amount') is-invalid @enderror" name="payment_amount" value="{{ old('payment_amount', $debt->amount - $debt->paid_amount) }}" required>
                                        {{-- <input type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $debt->amount - $debt->paid_amount) }}" required> --}}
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
                                        <select class="form-select form-select-solid @error('payment_method') is-invalid @enderror" data-control="select2" name="payment_method" required>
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

                    
                </div>
                <!--end::Card body-->
            </div>

            <div class="card shadow-lg mt-5">
                
                <!--begin::Card header-->
                <div class="card-header">
                    <h3 class="card-title">Riwayat Pembayaran</h3>
                    
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    
                    <!-- Payment History -->
                    <div class="payment-history">
                        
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
                                    <th>Admin</th>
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
                                                    <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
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