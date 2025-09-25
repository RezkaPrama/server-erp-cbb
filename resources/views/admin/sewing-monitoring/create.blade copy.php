@extends('layouts.app')
@section('title')Tambah Rekap Monitoring Sewing @endsection
@section('subtitle')Monitoring Sewing @endsection
@section('menuUtama')Rekap Monitoring @endsection
@section('menuItem')Monitoring Sewing @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">Tambah Rekap Monitoring Sewing</h3>
                    {{-- <div class="card-tools">
                        <a href="{{ route('sewing-monitoring.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div> --}}
                </div>

                <form action="{{ route('sewing-monitoring.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_monitoring">Tanggal Monitoring</label>
                                    <input type="date" class="form-control @error('tanggal_monitoring') is-invalid @enderror" id="tanggal_monitoring" name="tanggal_monitoring" value="{{ old('tanggal_monitoring', date('Y-m-d')) }}" required>
                                    @error('tanggal_monitoring')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="periode">Periode</label>
                                    <input type="text" class="form-control @error('periode') is-invalid @enderror" id="periode" name="periode" value="{{ old('periode', strtoupper(date('F Y'))) }}" placeholder="Contoh: JUNI 2025" required>
                                    @error('periode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4>Detail Monitoring</h4>
                            <button type="button" class="btn btn-primary" onclick="addRow()">
                                <i class="fas fa-plus"></i> Tambah Baris
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="monitoring-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th rowspan="2" class="text-center align-middle">No</th>
                                        <th colspan="2" class="text-center">Saldo Awal Bagus</th>
                                        <th colspan="2" class="text-center">Masuk dari QC Produksi</th>
                                        <th colspan="2" class="text-center">Dikerjakan Sewing Produksi</th>
                                        <th colspan="2" class="text-center">Sisa/Penumpukan (Saldo Akhir)</th>
                                        <th colspan="4" class="text-center">Keterangan</th>
                                        <th rowspan="2" class="text-center align-middle">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Sisa Bagus</th>
                                        <th class="text-center">Wudhu</th>
                                        <th class="text-center">BS Sewing</th>
                                        <th class="text-center">QC</th>
                                    </tr>
                                </thead>
                                <tbody id="monitoring-tbody">
                                    <!-- Rows will be added dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('sewing-monitoring.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
    let rowIndex = 0;

        function addRow() {
            rowIndex++;
            const tbody = document.getElementById('monitoring-tbody');
            const row = document.createElement('tr');

            row.innerHTML = `
                <td class="text-center">${rowIndex}</td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][saldo_awal_bagus]"></td>
                <td><input type="text" class="form-control form-control-sm" name="details[${rowIndex}][saldo_awal_bagus_unit]" placeholder="Dz"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][masuk_dari_qc_produksi]"></td>
                <td><input type="text" class="form-control form-control-sm" name="details[${rowIndex}][masuk_dari_qc_unit]" placeholder="Pcs"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][dikerjakan_sewing_produksi]"></td>
                <td><input type="text" class="form-control form-control-sm" name="details[${rowIndex}][dikerjakan_sewing_unit]" placeholder="Pcs"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][sisa_penumpukan_saldo_akhir]"></td>
                <td><input type="text" class="form-control form-control-sm" name="details[${rowIndex}][sisa_penumpukan_unit]" placeholder="Pcs"></td>
                <td><input type="text" class="form-control form-control-sm" name="details[${rowIndex}][keterangan]" placeholder="Keterangan"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][wudhu]"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][bs_sewing]"></td>
                <td><input type="number" step="0.01" class="form-control form-control-sm" name="details[${rowIndex}][qc]"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
                <input type="hidden" name="details[${rowIndex}][no_urut]" value="${rowIndex}">
            `;

            tbody.appendChild(row);
        }

        function removeRow(button) {
            const row = button.closest('tr');
            row.remove();
            updateRowNumbers();
        }

        function updateRowNumbers() {
            const rows = document.querySelectorAll('#monitoring-tbody tr');
            rows.forEach((row, index) => {
                const numberCell = row.querySelector('td:first-child');
                numberCell.textContent = index + 1;

                // Update input names
                const inputs = row.querySelectorAll('input');
                inputs.forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace(/\[\d+\]/, `[${index + 1}]`);
                    }
                });
            });
            rowIndex = rows.length;
        }

        // Add first row when page loads
        document.addEventListener('DOMContentLoaded', function() {
            addRow();
        });

</script>
@endpush
