@extends('layouts.app')
@section('title')Edit Rekap Monitoring Sewing @endsection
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
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="card-title">Edit Data Monitoring Sewing</h3>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('sewing-monitoring.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <form action="{{ route('sewing-monitoring.update', $monitoring->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Monitoring <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           name="tanggal_monitoring" 
                                           class="form-control @error('tanggal_monitoring') is-invalid @enderror"
                                           value="{{ old('tanggal_monitoring', $monitoring->tanggal_monitoring->format('Y-m-d')) }}" 
                                           required>
                                    @error('tanggal_monitoring')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Saldo Awal Bagus <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           name="saldo_awal_bagus" 
                                           class="form-control @error('saldo_awal_bagus') is-invalid @enderror"
                                           value="{{ old('saldo_awal_bagus', $monitoring->saldo_awal_bagus) }}" 
                                           step="0.01" 
                                           min="0"
                                           required>
                                    @error('saldo_awal_bagus')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Masuk dari Qc Prod <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           name="masuk_dari_qc_produksi" 
                                           class="form-control @error('masuk_dari_qc_produksi') is-invalid @enderror"
                                           value="{{ old('masuk_dari_qc_produksi', $monitoring->masuk_dari_qc_produksi) }}" 
                                           step="0.01" 
                                           min="0"
                                           required>
                                    @error('masuk_dari_qc_produksi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">dikerjakan Sewing Prod <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           name="dikerjakan_sewing_produksi" 
                                           class="form-control @error('dikerjakan_sewing_produksi') is-invalid @enderror"
                                           value="{{ old('dikerjakan_sewing_produksi', $monitoring->dikerjakan_sewing_produksi) }}" 
                                           step="0.01" 
                                           min="0"
                                           required>
                                    @error('dikerjakan_sewing_produksi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Sisa Penumpukan (Saldo Akhir) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           name="sisa_penumpukan_saldo_akhir" 
                                           class="form-control @error('sisa_penumpukan_saldo_akhir') is-invalid @enderror"
                                           value="{{ old('sisa_penumpukan_saldo_akhir', $monitoring->sisa_penumpukan_saldo_akhir) }}" 
                                           step="0.01" 
                                           min="0"
                                           required>
                                    @error('sisa_penumpukan_saldo_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Wudhu</label>
                                    <input type="number" 
                                           name="wudhu" 
                                           class="form-control @error('wudhu') is-invalid @enderror"
                                           value="{{ old('wudhu', $monitoring->wudhu) }}" 
                                           step="0.01" 
                                           min="0">
                                    @error('wudhu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Bs Sewing</label>
                                    <input type="number" 
                                           name="bs_sewing" 
                                           class="form-control @error('bs_sewing') is-invalid @enderror"
                                           value="{{ old('bs_sewing', $monitoring->bs_sewing) }}" 
                                           step="0.01" 
                                           min="0">
                                    @error('bs_sewing')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Bs Qc</label>
                                    <input type="number" 
                                           name="qc" 
                                           class="form-control @error('qc') is-invalid @enderror"
                                           value="{{ old('qc', $monitoring->qc) }}" 
                                           step="0.01" 
                                           min="0">
                                    @error('qc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- <div class="mb-3">
                                    <label class="form-label">PIC QC</label>
                                    <input type="text" 
                                           name="pic_qc" 
                                           class="form-control @error('pic_qc') is-invalid @enderror"
                                           value="{{ old('pic_qc', $monitoring->pic_qc) }}" 
                                           maxlength="100">
                                    @error('pic_qc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> --}}

                                {{-- <div class="mb-3">
                                    <label class="form-label">Shift</label>
                                    <select name="shift" class="form-select @error('shift') is-invalid @enderror">
                                        <option value="">Pilih Shift</option>
                                        <option value="1" {{ old('shift', $monitoring->shift) == 1 ? 'selected' : '' }}>Shift 1</option>
                                        <option value="2" {{ old('shift', $monitoring->shift) == 2 ? 'selected' : '' }}>Shift 2</option>
                                        <option value="3" {{ old('shift', $monitoring->shift) == 3 ? 'selected' : '' }}>Shift 3</option>
                                    </select>
                                    @error('shift')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> --}}

                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="keterangan" 
                                              class="form-control @error('keterangan') is-invalid @enderror"
                                              rows="3"
                                              maxlength="255">{{ old('keterangan', $monitoring->keterangan) }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Read-only Sisa Qty (Auto calculated) -->
                                <div class="mb-3">
                                    <label class="form-label">Sisa Qty (Otomatis)</label>
                                    <input type="number" 
                                           id="sisa_qty_display"
                                           class="form-control" 
                                           readonly 
                                           value="{{ $monitoring->sisa_qty }}"
                                           style="background-color: #f8f9fa;">
                                    <small class="text-muted">Saldo Awal + Masuk - Proses</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update
                                </button>
                                <a href="{{ route('sewing-monitoring.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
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
$(document).ready(function() {
    // Auto calculate sisa qty
    function calculateSisa() {
        const saldoAwal = parseFloat($('input[name="saldo_awal_bagus"]').val()) || 0;
        const masuk = parseFloat($('input[name="masuk_dari_qc_produksi"]').val()) || 0;
        const proses = parseFloat($('input[name="dikerjakan_sewing_produksi"]').val()) || 0;
        
        const sisa = (saldoAwal + masuk) - proses;
        $('#sisa_qty_display').val(sisa.toFixed(2));
    }

    // Calculate on input change
    $('input[name="saldo_awal_bagus"], input[name="masuk_dari_qc_produksi"], input[name="dikerjakan_sewing_produksi"]').on('input', function() {
        calculateSisa();
    });

    // Initial calculation
    calculateSisa();
});
</script>
@endpush