@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Pembayaran Hutang @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Pembayaran Hutang @endsection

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
                    <h3 class="card-title">Form Pembayaran Hutang</h3>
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

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-10" role="alert" style="display: block;">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mt-10" role="alert" style="display: block;">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="display: block;">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <!-- Begin :: Debt Dropdown Selection -->
                    <div class="debt-selection mb-5 mt-10">
                        <h4 class="mb-3">Pilih Daftar Hutang</h4>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select id="debt-select" class="form-select form-select-solid" data-control="select2">
                                        <option value="">Pilih Data Hutang</option>
                                        @foreach($debt as $debtItem)
                                        @if($debtItem->status != 'paid')
                                        @if($debtItem->purchase_id)
                                        <option value="{{ $debtItem->id }}">
                                            {{ $debtItem->purchase->reference ?? '-' }} - {{ $debtItem->purchase->supplier->nama ?? '-' }} - Rp {{ number_format($debtItem->amount, 0, ',', '.') }}
                                        </option>
                                        @else
                                        <option value="{{ $debtItem->id }}">
                                            {{ $debtItem->desc ?? '-' }} - {{ $debtItem->vendor ?? '-' }} - Rp {{ number_format($debtItem->amount, 0, ',', '.') }}
                                        </option>
                                        @endif
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End :: Debt Dropdown Selection -->

                    <div id="debt-details-container" style="display: none;">
                        <!-- Debt Information Section - Will be loaded via AJAX -->
                        <div class="debt-info" id="debt-info">
                            <h4 class="mb-10">Informasi Hutang</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 label">Referensi</div>
                                        <div class="col-md-8" id="purchase-code">: -</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 label">Supplier</div>
                                        <div class="col-md-8" id="supplier-name">: -</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 label">Tanggal PO</div>
                                        <div class="col-md-8" id="order-date">: -</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-4 label">Jumlah Hutang</div>
                                        <div class="col-md-8" id="debt-amount">: -</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 label">Jatuh Tempo</div>
                                        <div class="col-md-8" id="due-date">: -</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 label">Status</div>
                                        <div class="col-md-8" id="debt-status">: -</div>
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
                                        <span class="text-muted fw-bold d-block amount" id="total-debt">Rp 0</span>
                                    </div>
                                </div>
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
                                        <span class="text-muted fw-bold d-block amount" id="paid-amount">Rp 0</span>
                                    </div>
                                </div>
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
                                        <span class="text-muted fw-bold d-block amount" id="remaining-amount">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Form -->
                        <div class="payment-form">
                            <h4 class="mb-4">Form Pembayaran</h4>
                            <form id="payment-form" action="{{ route('form-debt-payments.process-payment') }}" method="POST">
                                {{-- <form id="payment-form" action="{{ route('form-debt-payments.process-payment') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menyimpan pembayaran ini?');"> --}}
                                @csrf
                                <input type="hidden" name="debt_id" id="debt_id" value="">

                                <div class="row mb-3">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Akun Perkiraan</label>
                                        <select class="form-select form-select-solid" data-control="select2" name="coa_id" required>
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
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="text" class="form-control @error('payment_amount') is-invalid @enderror" id="payment_amount_display" placeholder="0" required>
                                                <input type="hidden" id="payment_amount" name="payment_amount" value="{{ old('payment_amount') }}">
                                            </div>
                                            @error('payment_amount')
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
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="text" class="form-control @error('admin_fee') is-invalid @enderror" id="admin_fee_display" placeholder="0">
                                        <input type="hidden" id="admin_fee" name="admin_fee" value="{{ old('admin_fee', 0) }}">
                                    </div>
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
    const getDetailHutang = "{{ route('form-debt-payments.get-details') }}";

</script>
<script>
   $(document).ready(function() {
        // Show alerts that might be hidden with display:none
        $('.alert').show();

        // Debt select change handler
        $('#debt-select').on('change', function() {
            const debtId = $(this).val();
            if (debtId) {
                // Show debt details container
                $('#debt-details-container').show();
                
                // Set debt ID in form
                $('#debt_id').val(debtId);
                
                // Fetch debt details and populate the form
                $.ajax({
                    url: getDetailHutang,
                    type: "GET",
                    data: { debt_id: debtId },
                    dataType: "json",
                    success: function(response) {
                        // Populate debt information
                        console.log('Debt details retrieved:', response);
                        
                        // Check if debt has purchase_id or not
                        if(response.purchase_id && response.purchase) {
                            // For debts with associated purchase
                            $('#purchase-code').html(': ' + (response.purchase.reference || '-'));
                            $('#supplier-name').html(': ' + (response.purchase.supplier ? response.purchase.supplier.nama : '-'));
                            $('#order-date').html(': ' + (response.purchase.order_date ? formatDate(response.purchase.order_date) : '-'));
                            
                            // Set reference number if available
                            $('input[name="reference_no"]').val(response.purchase.reference || '');
                        } else {
                            // For manual debts without purchase
                            $('#purchase-code').html(': ' + (response.desc || '-'));
                            $('#supplier-name').html(': ' + (response.vendor || '-'));
                            $('#order-date').html(': -');
                            
                            // Clear reference number
                            $('input[name="reference_no"]').val('');
                        }
                        
                        // Format currency
                        $('#debt-amount').html(': Rp ' + formatNumber(response.amount));
                        $('#due-date').html(': ' + formatDate(response.due_date));
                        
                        // Set status badge
                        let statusBadge = '';
                        if(response.status === 'unpaid') {
                            statusBadge = '<span class="badge badge-light-danger">Belum Dibayar</span>';
                        } else if(response.status === 'partial') {
                            statusBadge = '<span class="badge badge-light-warning">Dibayar Sebagian</span>';
                        } else if(response.status === 'paid') {
                            statusBadge = '<span class="badge badge-light-success">Lunas</span>';
                        }
                        $('#debt-status').html(': ' + statusBadge);
                        
                        // Update summary boxes
                        $('#total-debt').text('Rp ' + formatNumber(response.amount));
                        $('#paid-amount').text('Rp ' + formatNumber(response.paid_amount));
                        const remainingAmount = response.amount - response.paid_amount;
                        $('#remaining-amount').text('Rp ' + formatNumber(remainingAmount));
                        
                        // Store raw value in data attribute for easier comparison
                        $('#remaining-amount').data('raw-value', remainingAmount);
                        
                        // If debt is paid, hide payment form
                        if(response.status === 'paid') {
                            $('.payment-form').hide();
                        } else {
                            $('.payment-form').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching debt details:", error);
                        alert("Terjadi kesalahan saat mengambil data hutang.");
                    }
                });
            } else {
                // Hide debt details container if no debt is selected
                $('#debt-details-container').hide();
            }
        });

        // Format angka ke rupiah (tanpa Rp prefix)
        function formatRupiah(angka) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }

        // Event listener untuk input payment amount display
        $('#payment_amount_display').on('keyup', function(e) {
            var value = this.value;
            
            // Format tampilan
            this.value = formatRupiah(value);
            
            // Simpan nilai asli (hanya angka) ke hidden input
            var rawValue = value.replace(/[^0-9]/g, '');
            $('#payment_amount').val(rawValue);
        });

        // Event listener untuk input admin fee display
        $('#admin_fee_display').on('keyup', function(e) {
            var value = this.value;
            
            // Format tampilan
            this.value = formatRupiah(value);
            
            // Simpan nilai asli (hanya angka) ke hidden input
            var rawValue = value.replace(/[^0-9]/g, '');
            $('#admin_fee').val(rawValue);
        });

        // Set nilai awal jika ada old value
        var oldValue = $('#payment_amount').val();
        if (oldValue) {
            $('#payment_amount_display').val(formatRupiah(oldValue));
        }

        // Set nilai awal jika ada old value untuk admin fee
        var oldAdminFeeValue = $('#admin_fee').val();
        if (oldAdminFeeValue) {
            $('#admin_fee_display').val(formatRupiah(oldAdminFeeValue));
        }

        // Tambahan: Format angka saat focus out
        $('#payment_amount_display').on('blur', function() {
            var value = $(this).val();
            if (value) {
                $(this).val(formatRupiah(value));
            }
        });

        // Format angka saat focus out untuk admin fee
        $('#admin_fee_display').on('blur', function() {
            var value = $(this).val();
            if (value) {
                $(this).val(formatRupiah(value));
            }
        });

        // Form submission handling
        $('#payment-form').on('submit', function(e) {
            // Make sure debt_id has been set
            if (!$('#debt_id').val()) {
                e.preventDefault();
                alert('Silakan pilih data hutang terlebih dahulu!');
                return false;
            }
            
            // Validate payment amount
            const paymentAmount = parseFloat($('#payment_amount').val());
            if (isNaN(paymentAmount) || paymentAmount <= 0) {
                e.preventDefault();
                alert('Jumlah pembayaran harus lebih dari 0!');
                return false;
            }
            
            // Get remaining amount from data attribute (raw value)
            const remainingAmount = parseFloat($('#remaining-amount').data('raw-value'));
            
            console.log('Payment validation:', {
                paymentAmount: paymentAmount,
                remainingAmount: remainingAmount,
                comparison: paymentAmount <= remainingAmount ? 'VALID' : 'EXCEEDS LIMIT'
            });
            
            // Check payment doesn't exceed remaining amount
            if (paymentAmount > remainingAmount) {
                e.preventDefault();
                alert('Jumlah pembayaran tidak boleh melebihi sisa hutang (Rp ' + $('#remaining-amount').text().replace('Rp ', '') + ')');
                return false;
            }
            
            console.log('Form submission passed validation, submitting...');
            return true;
        });
        
        // Helper function to format date
        function formatDate(dateString) {
            if (!dateString) return '-';
            
            const date = new Date(dateString);
            // Check if date is valid
            if (isNaN(date.getTime())) return '-';
            
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            
            return `${day}-${month}-${year}`;
        }
        
        // Helper function to format number to currency format
        function formatNumber(number) {
            return parseFloat(number).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
    });
</script>
@endpush
