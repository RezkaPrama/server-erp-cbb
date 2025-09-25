@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Edit Jurnal @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<style>
    .position-relative {
        position: relative;
    }

    #search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        margin-top: 5px;
    }

    .list-group-item-action:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    .spinner-border {
        width: 1.5rem;
        height: 1.5rem;
    }

    /* Add shadow on focus */
    #product-search:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }

    /* Style badges */
    .badge {
        padding: 0.5em 0.8em;
        margin-left: 0.5rem;
    }

    .badge-info {
        background-color: #17a2b8;
        color: white;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
    }

    .badge-warning {
        background-color: #ffc107;
        color: black;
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
            <form id="purchase-form" action="{{ route('journals.update', $journal->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-0 shadow-lg">

                                <div class="card-header">
                                    <h3 class="card-title">Edit Jurnal Umum</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-{{ $journal->status == 'Draft' ? 'warning' : ($journal->status == 'Posted' ? 'success' : 'danger') }}">{{ $journal->status }}</span>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="date">Tanggal <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="date" required value="{{ $journal->date }}">
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid mt-10">
                                            <div class="form-group">
                                                <label>Referensi</label>
                                                <input type="text" class="form-control" name="reference" id="reference" value="{{ $journal->reference }}">
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid mt-10">
                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <input type="text" class="form-control" name="description" id="description" value="{{ $journal->description }}">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card shadow-lg">
                            <div class="card-header">
                                <h3 class="card-title">Detail Akun</h3>
                            </div>
                            <div class="card-body">

                                @error('balance')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror

                                <div class="table-responsive">
                                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="journal-details">
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-start text-muted fw-bolder fs-7 gs-0">
                                                <th width="35%">Akun</th>
                                                <th width="30%">Deskripsi</th>
                                                <th>Debit</th>
                                                <th>Kredit</th>
                                                <th width="5%"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($journal->details as $index => $detail)
                                            <tr class="detail-row">
                                                <td>
                                                    <select class="form-select form-select-solid account-select" data-control="select2" name="accounts[{{ $index }}][id_coa]" required {{ $journal->status != 'Draft' ? 'disabled' : '' }}>
                                                        <option value="">Pilih Akun...</option>
                                                        @foreach ($accounts as $account)
                                                        <option value="{{ $account->id_coa }}" data-nama="{{ $account->code }}" {{ $detail->id_coa == $account->id_coa ? 'selected' : '' }}>
                                                            {{ $account->code }} - {{ $account->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    @if($journal->status != 'Draft')
                                                    <input type="hidden" name="accounts[{{ $index }}][id_coa]" value="{{ $detail->id_coa }}">
                                                    @endif
                                                </td>
                                                <td>
                                                    <input type="text" name="accounts[{{ $index }}][description]" class="form-control" value="{{ $detail->description }}" {{ $journal->status != 'Draft' ? 'readonly' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="number" name="accounts[{{ $index }}][debit]" step="0.01" min="0" class="form-control debit-amount" value="{{ $detail->debit }}" required {{ $journal->status != 'Draft' ? 'readonly' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="number" name="accounts[{{ $index }}][credit]" step="0.01" min="0" class="form-control credit-amount" value="{{ $detail->credit }}" required {{ $journal->status != 'Draft' ? 'readonly' : '' }}>
                                                </td>
                                                <td>
                                                    @if($journal->status == 'Draft')
                                                    <button type="button" class="btn btn-danger btn-sm remove-row">X</button>
                                                    @else
                                                    <span class="badge badge-info">{{ $detail->id }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach

                                            @if(count($journal->details) == 0)
                                            <tr class="detail-row">
                                                <td>
                                                    <select class="form-select form-select-solid account-select" data-control="select2" name="accounts[0][id_coa]" required>
                                                        <option value="">Pilih Akun...</option>
                                                        @foreach ($accounts as $account)
                                                        <option value="{{ $account->id_coa }}" data-nama="{{ $account->code }}">
                                                            {{ $account->code }} - {{ $account->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="accounts[0][description]" class="form-control">
                                                </td>
                                                <td>
                                                    <input type="number" name="accounts[0][debit]" step="0.01" min="0" class="form-control debit-amount" value="0" required>
                                                </td>
                                                <td>
                                                    <input type="number" name="accounts[0][credit]" step="0.01" min="0" class="form-control credit-amount" value="0" required>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm remove-row">X</button>
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2">
                                                    @if($journal->status == 'Draft')
                                                    <button type="button" class="btn btn-success btn-sm" id="add-row">Tambah Akun</button>
                                                    @endif
                                                </td>
                                                <td>Total: <span id="total-debit">0.00</span></td>
                                                <td>Total: <span id="total-credit">0.00</span></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="text-end">
                                                    Status: <span id="total-status" class="fw-bold text-danger">Tidak Balance</span>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            @if($journal->status == 'Draft')
                                            Mengedit Jurnal umum akan melalui proses verifikasi oleh:
                                            <ul class="mb-0 mt-2">
                                                <li>Verifikasi Direktur Akunting</li>
                                                <li>Verifikasi Akunting</li>
                                            </ul>
                                            @else
                                            Jurnal dengan status {{ $journal->status }} tidak dapat diubah. Anda hanya dapat melihat detailnya.
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <a href="{{ route('journals.show', $journal->id) }}" class="btn btn-secondary">Kembali</a>

                                    @if($journal->status == 'Draft')
                                    <button type="submit" class="btn btn-primary">
                                        Simpan Perubahan <i class="bi bi-check"></i>
                                    </button>
                                    @endif

                                    @if($journal->status == 'Draft')
                                    <button type="button" id="post-journal-btn" class="btn btn-success">
                                        Posting Jurnal <i class="bi bi-arrow-up-circle"></i>
                                    </button>
                                    @endif

                                    @if($journal->status == 'Posted')
                                    <button type="button" id="void-journal-btn" class="btn btn-danger">
                                        Void Jurnal <i class="bi bi-x-circle"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="post-journal-form" action="{{ route('journals.post', $journal->id) }}" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

<form id="void-journal-form" action="{{ route('journals.void', $journal->id) }}" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        $('#post-journal-btn').on('click', function() {
            Swal.fire({
                title: 'Konfirmasi Posting',
                text: "Anda yakin ingin posting jurnal ini? Setelah diposting, jurnal tidak dapat diubah.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, posting!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#post-journal-form').submit();
                }
            });
        });

        $('#void-journal-btn').on('click', function() {
            Swal.fire({
                title: 'Konfirmasi Pembatalan',
                text: "Anda yakin ingin membatalkan (void) jurnal ini? Tindakan ini akan membalikkan semua transaksi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, batalkan!',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#void-journal-form').submit();
                }
            });
        });

        // Hiding the arrows from number inputs with CSS
        $('<style type="text/css">\
        input[type="number"]::-webkit-inner-spin-button,\
        input[type="number"]::-webkit-outer-spin-button {\
            -webkit-appearance: none;\
            margin: 0;\
        }\
        input[type="number"] {\
            -moz-appearance: textfield;\
        }\
    </style>').appendTo('head');

        // Format number as rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency'
                , currency: 'IDR'
                , minimumFractionDigits: 0
                , maximumFractionDigits: 2
            }).format(angka);
        }

        // Format input fields to rupiah
        function formatInputToRupiah() {
            $('.debit-amount, .credit-amount').each(function() {
                $(this).on('focus', function() {
                    // Remove currency formatting when focused
                    $(this).val($(this).val().replace(/[^\d.-]/g, ''));
                }).on('blur', function() {
                    // Add currency formatting when blurred
                    if ($(this).val() !== '' && parseFloat($(this).val()) > 0) {
                        const numVal = parseFloat($(this).val());
                        $(this).val(numVal.toFixed(2));
                    }
                });
            });
        }

        // Call format on page load
        formatInputToRupiah();

        // Tambah baris baru
        $('#add-row').click(function() {
            let rowCount = $('.detail-row').length;
            let newRow = $('.detail-row:first').clone();

            // Reset all values and select2
            newRow.find('.select2-container').remove();

            newRow.find('input, select').each(function() {
                let name = $(this).attr('name');
                name = name.replace(/\[\d+\]/, '[' + rowCount + ']');
                $(this).attr('name', name);

                // Clear all values
                if ($(this).is('select')) {
                    $(this).val('').removeClass('select2-hidden-accessible');
                } else {
                    $(this).val('');
                }
            });

            // Reset values to 0 for debit and credit
            newRow.find('.debit-amount, .credit-amount').val(0);
            newRow.find('.debit-amount, .credit-amount').prop('readonly', false);

            $('#journal-details tbody').append(newRow);

            // Re-initialize select2 for new row
            newRow.find('.account-select').select2();

            // Re-initialize rupiah format for new inputs
            formatInputToRupiah();

            calculateTotals();
        });

        // Hapus baris
        $(document).on('click', '.remove-row', function() {
            if ($('.detail-row').length > 1) {
                $(this).closest('tr').remove();
                calculateTotals();
            }
        });

        // Account select change handler
        $(document).on('change', '.account-select', function() {
            const selectedOption = $(this).find('option:selected');
            const row = $(this).closest('tr');

            // Auto-fill description with account name
            if (selectedOption.val()) {
                const accountName = selectedOption.text().split(' - ')[1];
                row.find('input[name$="[description]"]').val(accountName);

                // Get the normal balance from the server using AJAX
                $.ajax({
                    url: '/api/accounts/' + selectedOption.val() + '/normal-balance'
                    , type: 'GET'
                    , success: function(response) {
                        const normalBalance = response.normal_balance;

                        // Enable/disable fields based on normal balance
                        if (normalBalance === 'Debit') {
                            row.find('.debit-amount').prop('readonly', false);
                            row.find('.credit-amount').prop('readonly', true).val(0);
                        } else if (normalBalance === 'Credit') {
                            row.find('.credit-amount').prop('readonly', false);
                            row.find('.debit-amount').prop('readonly', true).val(0);
                        } else {
                            // If normal balance is not set, enable both
                            row.find('.debit-amount, .credit-amount').prop('readonly', false);
                        }

                        calculateTotals();
                    }
                    , error: function() {
                        // If error, enable both fields
                        row.find('.debit-amount, .credit-amount').prop('readonly', false);
                    }
                });
            }
        });

        // Hitung total debit dan kredit
        $(document).on('input', '.debit-amount, .credit-amount', function() {
            calculateTotals();
        });

        function calculateTotals() {
            let totalDebit = 0;
            let totalCredit = 0;

            $('.debit-amount').each(function() {
                totalDebit += parseFloat($(this).val() || 0);
            });

            $('.credit-amount').each(function() {
                totalCredit += parseFloat($(this).val() || 0);
            });

            // Display totals as rupiah
            $('#total-debit').text(formatRupiah(totalDebit));
            $('#total-credit').text(formatRupiah(totalCredit));

            // Cek apakah total debit dan kredit sudah balance
            if (totalDebit === totalCredit && totalDebit > 0) {
                $('#total-status').removeClass('text-danger').addClass('text-success').text('Balance');
            } else {
                $('#total-status').removeClass('text-success').addClass('text-danger').text('Tidak Balance');
            }
        }

        // Validasi: hanya bisa isi salah satu debit atau kredit per baris
        $(document).on('input', '.debit-amount', function() {
            if (parseFloat($(this).val() || 0) > 0) {
                $(this).closest('tr').find('.credit-amount').val(0);
            }
            calculateTotals();
        });

        $(document).on('input', '.credit-amount', function() {
            if (parseFloat($(this).val() || 0) > 0) {
                $(this).closest('tr').find('.debit-amount').val(0);
            }
            calculateTotals();
        });

        // Form validation before submit
        $('#purchase-form').on('submit', function(e) {
            let totalDebit = 0;
            let totalCredit = 0;

            $('.debit-amount').each(function() {
                totalDebit += parseFloat($(this).val() || 0);
            });

            $('.credit-amount').each(function() {
                totalCredit += parseFloat($(this).val() || 0);
            });

            // Check if debit equals credit
            if (totalDebit !== totalCredit) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error'
                    , title: 'Validasi Gagal'
                    , text: 'Total debit dan kredit harus balance!'
                    , confirmButtonText: 'OK'
                });
                return false;
            }

            return true;
        });

        // Inisialisasi
        calculateTotals();
    });

</script>
@endpush
