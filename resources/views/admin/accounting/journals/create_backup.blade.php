@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Tambah Pengajuan @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
{{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css"> --}}
{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> --}}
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
            <form id="purchase-form" action="{{ route('journals.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-0 shadow-lg">

                                <div class="card-header">
                                    <h3 class="card-title">Buat Jurnal Umum Baru</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-warning">Draft</span>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="date">Tanggal <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="date" required value="{{ now()->format('Y-m-d') }}">
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid mt-10">
                                            <div class="form-group">
                                                <label>Referensi</label>
                                                <input type="text" class="form-control" name="reference" id="reference" value="{{ old('reference') }}">
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid mt-10">
                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <input type="text" class="form-control" name="description" id="description" value="{{ old('description') }}">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- <div id="search-results" class="position-absolute mt-1 w-100" style="z-index: 999;"></div> --}}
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

                                <!-- Purchase Header -->
                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">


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
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2">
                                                        <button type="button" class="btn btn-success btn-sm" id="add-row">Tambah Akun</button>
                                                    </td>
                                                    <td>Total: <span id="total-debit">0.00</span></td>
                                                    <td>Total: <span id="total-credit">0.00</span></td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            Menambah Jurnal umum akan melalui proses verifikasi oleh:
                                            <ul class="mb-0 mt-2">
                                                <li>Verifikasi Direktur Akunting</li>
                                                <li>Verifikasi Akunting</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <a href="{{ route('journals.index') }}" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-primary">
                                        Buat Jurnal <i class="bi bi-check"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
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

        // Initialize select2 without recreating select2
        // function initializeSelect2() {
        //     $('.account-select').each(function() {
        //         if (!$(this).hasClass('select2-hidden-accessible')) {
        //             $(this).select2();
        //         }
        //     });
        // }

        // Initial select2 init
        // initializeSelect2();

        // Check if we can add more rows
        function canAddMoreRows() {
            return $('.detail-row').length < 2;
        }

        // Update visibility of add row button
        function updateAddRowButtonVisibility() {
            if (canAddMoreRows()) {
                $('#add-row').show();
            } else {
                $('#add-row').hide();
            }
        }

        // Call on page load
        updateAddRowButtonVisibility();

        // Tambah baris baru
        $('#add-row').click(function() {
            if (!canAddMoreRows()) {
                return;
            }

            let rowCount = $('.detail-row').length;
            let newRow = $('.detail-row:first').clone();

            // Reset all values and select2
            newRow.find('.select2-container').remove();

            newRow.find('input, select').each(function() {
                let name = $(this).attr('name');
                name = name.replace('[0]', '[' + rowCount + ']');
                $(this).attr('name', name);

                // Clear all values
                if ($(this).is('select')) {
                    $(this).val('').removeClass('select2-hidden-accessible');
                } else {
                    $(this).val('');
                }
            });

            newRow.find('.debit-amount, .credit-amount').val(0);
            newRow.find('.debit-amount, .credit-amount').prop('disabled', false);

            $('#journal-details tbody').append(newRow);

            // Re-initialize select2 for new row
            newRow.find('.account-select').select2();

            // Re-initialize rupiah format for new inputs
            formatInputToRupiah();

            calculateTotals();
            autoBalanceNewRow();

            // Update button visibility
            updateAddRowButtonVisibility();
        });

        // Hapus baris
        $(document).on('click', '.remove-row', function() {
            if ($('.detail-row').length > 1) {
                $(this).closest('tr').remove();
                calculateTotals();
                updateAddRowButtonVisibility();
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

            if (totalDebit === totalCredit && totalDebit > 0) {
                $('#submit-btn').prop('disabled', false);
            } else {
                $('#submit-btn').prop('disabled', true);
            }
        }

        // Function to automatically balance the new row
        function autoBalanceNewRow() {
            // Only balance if this is at least the second row
            if ($('.detail-row').length > 1) {
                let totalDebit = 0;
                let totalCredit = 0;

                // Calculate current totals (excluding the last row)
                $('.detail-row:not(:last)').each(function() {
                    totalDebit += parseFloat($(this).find('.debit-amount').val() || 0);
                    totalCredit += parseFloat($(this).find('.credit-amount').val() || 0);
                });

                // Determine the difference
                const difference = totalDebit - totalCredit;
                const lastRow = $('.detail-row:last');

                // If debit is greater, put the difference in credit of the new row
                if (difference > 0) {
                    lastRow.find('.credit-amount').val(difference.toFixed(2));
                    lastRow.find('.debit-amount').val(0);
                }
                // If credit is greater, put the difference in debit of the new row
                else if (difference < 0) {
                    lastRow.find('.debit-amount').val(Math.abs(difference).toFixed(2));
                    lastRow.find('.credit-amount').val(0);
                }

                calculateTotals();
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

        // Inisialisasi
        calculateTotals();
    });

</script>
@endpush
