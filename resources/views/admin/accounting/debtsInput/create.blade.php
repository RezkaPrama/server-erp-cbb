@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Tambah Hutang @endsection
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
                        <h3>Tambah Data Hutang</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('input-hutang.index') }}" class="btn btn-secondary">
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
                    <form action="{{ route('input-hutang.store') }}" method="POST" id="form-debt">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <!-- Vendor Field -->
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Vendor</label>
                                    <input type="text" class="form-control form-control-solid" name="vendor" value="{{ old('vendor') }}" required>
                                    @error('vendor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- COA Field -->
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Akun Perkiraan</label>
                                    <select class="form-select form-select-solid" data-control="select2" name="coa_id" id="coa_id" required>
                                        <option value="">Pilih Akun Perkiraan</option>
                                        @foreach($coas as $coa)
                                        <option value="{{ $coa->id_coa }}" {{ old('coa_id') == $coa->id_coa ? 'selected' : '' }}>
                                            {{ $coa->code }} - {{ $coa->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Akun COA</div>
                                    @error('coa_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Cost Center (Department) Field -->
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Cost Center</label>
                                    <select class="form-select form-select-solid" data-control="select2" name="dept_id" id="dept_id" required>
                                        <option value="">Pilih Cost Center</option>
                                        @foreach($departements as $dept)
                                        <option value="{{ $dept->iddept }}" {{ old('dept_id') == $dept->iddept ? 'selected' : '' }}>
                                            {{ $dept->iddept }} - {{ $dept->departement }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('dept_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Amount Field -->
                                {{-- <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Jumlah Hutang</label>
                                    <input type="number" class="form-control form-control-solid" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" required>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                            <div class="form-group">
                                <label class="required fs-6 fw-bold mb-2">Jumlah Hutang</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control  @error('amount') is-invalid @enderror" id="amount_display" placeholder="0" required>
                                    <input type="hidden" id="amount" name="amount" value="{{ old('amount') }}">
                                </div>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description Field -->
                            <div class="form-group">
                                <label class="fs-6 fw-bold mb-2">Deskripsi</label>
                                <textarea class="form-control form-control-solid" name="desc" rows="3">{{ old('desc') }}</textarea>
                                @error('desc')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <!-- Input Date Field -->
                            <div class="form-group">
                                <label class="required fs-6 fw-bold mb-2">Tanggal Input</label>
                                <input type="date" class="form-control form-control-solid" name="input_date" id="input_date" value="{{ old('input_date', date('Y-m-d')) }}" required>
                                @error('input_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- TOP (Terms of Payment) Field -->
                            <div class="form-group">
                                <label class="required fs-6 fw-bold mb-2">TOP (Terms of Payment)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-control-solid" name="top_days" id="top_days" value="{{ old('top_days', 30) }}" min="0" required>
                                    <span class="input-group-text">hari</span>
                                </div>
                                <div class="form-text">Jumlah hari untuk pembayaran</div>
                                @error('top_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Due Date Field (Auto calculated) -->
                            <div class="form-group">
                                <label class="required fs-6 fw-bold mb-2">Tanggal Jatuh Tempo</label>
                                <input type="date" class="form-control form-control-solid" name="due_date" id="due_date" value="{{ old('due_date') }}" readonly required>
                                {{-- <div class="form-text">Otomatis dihitung berdasarkan Tanggal Input + TOP</div> --}}
                                @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Field -->
                            <div class="form-group">
                                <label class="required fs-6 fw-bold mb-2">Status</label>
                                <select class="form-select form-select-solid" data-control="select2" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="unpaid" {{ old('status', 'unpaid') == 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                                    <option value="partial" {{ old('status') == 'partial' ? 'selected' : '' }}>Sebagian</option>
                                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary" id="btn-submit">
                        <span class="indicator-label">Simpan</span>
                        <span class="indicator-progress">Menyimpan...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                </div>
                </form>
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

        // Initialize Select2 for all select elements
        $('[data-control="select2"]').select2({
            placeholder: function() {
                return $(this).data('placeholder') || 'Pilih...';
            }
            , allowClear: true
        });

        // Auto calculate due date based on input date and TOP
        function calculateDueDate() {
            const inputDate = document.getElementById('input_date').value;
            const topDays = parseInt(document.getElementById('top_days').value) || 0;

            if (inputDate) {
                const date = new Date(inputDate);
                date.setDate(date.getDate() + topDays);

                // Format date to YYYY-MM-DD
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const formattedDate = `${year}-${month}-${day}`;

                document.getElementById('due_date').value = formattedDate;
            }
        }

        // Event listeners for auto calculation
        document.getElementById('input_date').addEventListener('change', calculateDueDate);
        document.getElementById('top_days').addEventListener('input', calculateDueDate);

        // Calculate due date on page load if values exist
        calculateDueDate();

        // Form submission handling
        const form = document.getElementById('form-debt');
        const submitButton = document.getElementById('btn-submit');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Disable button to prevent multiple submissions
            submitButton.setAttribute('data-kt-indicator', 'on');
            submitButton.disabled = true;

            // Submit form
            this.submit();
        });
    });

</script>

<script>
    $(document).ready(function() {

        // Format angka ke rupiah (tanpa Rp prefix)
        function formatRupiah(angka) {
            var number_string = angka.replace(/[^,\d]/g, '').toString()
                , split = number_string.split(',')
                , sisa = split[0].length % 3
                , rupiah = split[0].substr(0, sisa)
                , ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }

        // Event listener untuk input payment amount display
        $('#amount_display').on('keyup', function(e) {
            var value = this.value;

            // Format tampilan
            this.value = formatRupiah(value);

            // Simpan nilai asli (hanya angka) ke hidden input
            var rawValue = value.replace(/[^0-9]/g, '');
            $('#amount').val(rawValue);
        });

        // Set nilai awal jika ada old value
        var oldValue = $('#amount').val();
        if (oldValue) {
            $('#amount_display').val(formatRupiah(oldValue));
        }

        // Tambahan: Format angka saat focus out
        $('#amount_display').on('blur', function() {
            var value = $(this).val();
            if (value) {
                $(this).val(formatRupiah(value));
            }
        });
    });

</script>
@endpush
