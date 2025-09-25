@extends('layouts.app')
@section('title')Tambah Rekap Monitoring QC @endsection
@section('subtitle')Monitoring QC @endsection
@section('menuUtama')Rekap Monitoring @endsection
@section('menuItem')Monitoring QC @endsection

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
                            <h3 class="card-title">Tambah Data Monitoring QC</h3>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('qc-monitoring.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <form action="{{ route('qc-monitoring.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Monitoring <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_monitoring" class="form-control @error('tanggal_monitoring') is-invalid @enderror" value="{{ old('tanggal_monitoring', date('Y-m-d')) }}" required>
                                    @error('tanggal_monitoring')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- <div class="mb-3">
                                    <label class="form-label">Work Order <span class="text-danger">*</span></label>
                                    <select name="work_order_id" 
                                            class="form-select @error('work_order_id') is-invalid @enderror" 
                                            required>
                                        <option value="">Pilih Work Order</option>
                                        @foreach($workOrders as $wo)
                                            <option value="{{ $wo->id }}" {{ old('work_order_id') == $wo->id ? 'selected' : '' }}>
                                {{ $wo->work_order_code }}
                                </option>
                                @endforeach
                                </select>
                                @error('work_order_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                            <div class="mb-3">
                                <label class="form-label">Knitting <span class="text-danger">*</span></label>
                                <input type="number" name="knit_qty" class="form-control @error('knit_qty') is-invalid @enderror" value="{{ old('knit_qty', 0) }}" step="0.01" min="0" required>
                                @error('knit_qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Saldo Awal <span class="text-danger">*</span></label>
                                <input type="number" name="saldo_awal" class="form-control @error('saldo_awal') is-invalid @enderror" value="{{ old('saldo_awal', $saldoAwal ?? 0) }}" step="0.01" min="0" required>
                                @if($saldoAwal > 0)
                                <small class="text-info">
                                    <i class="fas fa-info-circle"></i> Saldo awal diambil dari sisa qty data monitoring terakhir
                                </small>
                                @endif
                                @error('saldo_awal')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- <div class="mb-3">
                                <label class="form-label">Saldo Awal <span class="text-danger">*</span></label>
                                <input type="number" name="saldo_awal" class="form-control @error('saldo_awal') is-invalid @enderror" value="{{ old('saldo_awal', 0) }}" step="0.01" min="0" required>
                                @error('saldo_awal')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                            <div class="mb-3">
                                <label class="form-label">Qty Masuk <span class="text-danger">*</span></label>
                                <input type="number" name="masuk_qty" class="form-control @error('masuk_qty') is-invalid @enderror" value="{{ old('masuk_qty', 0) }}" step="0.01" min="0" required>
                                @error('masuk_qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Qty Proses <span class="text-danger">*</span></label>
                                <input type="number" name="proses_qty" class="form-control @error('proses_qty') is-invalid @enderror" value="{{ old('proses_qty', 0) }}" step="0.01" min="0" required>
                                @error('proses_qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            {{-- <div class="mb-3">
                                    <label class="form-label">DZ Qty</label>
                                    <input type="number" 
                                           name="dz_qty" 
                                           class="form-control @error('dz_qty') is-invalid @enderror"
                                           value="{{ old('dz_qty', 0) }}"
                            step="0.01"
                            min="0">
                            @error('dz_qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}
                        <div class="mb-3">
                            <label class="form-label">BS A</label>
                            <input type="number" name="bs_a_qty" class="form-control @error('bs_a_qty') is-invalid @enderror" value="{{ old('bs_a_qty', 0) }}" step="0.01" min="0">
                            @error('bs_a_qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">BS C</label>
                            <input type="number" name="bs_c_qty" class="form-control @error('bs_c_qty') is-invalid @enderror" value="{{ old('bs_c_qty', 0) }}" step="0.01" min="0">
                            @error('bs_c_qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Majun</label>
                            <input type="number" name="majun_gram" class="form-control @error('majun_gram') is-invalid @enderror" value="{{ old('majun_gram', 0) }}" step="0.01" min="0">
                            @error('majun_gram')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">PIC QC</label>
                            <input type="text" name="pic_qc" class="form-control @error('pic_qc') is-invalid @enderror" value="{{ old('pic_qc') }}" maxlength="100">
                            @error('pic_qc')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shift</label>
                            <select name="shift" class="form-select @error('shift') is-invalid @enderror">
                                <option value="">Pilih Shift</option>
                                <option value="1" {{ old('shift') == 1 ? 'selected' : '' }}>Shift 1</option>
                                <option value="2" {{ old('shift') == 2 ? 'selected' : '' }}>Shift 2</option>
                                <option value="3" {{ old('shift') == 3 ? 'selected' : '' }}>Shift 3</option>
                            </select>
                            @error('shift')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" maxlength="255">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Read-only Sisa Qty (Auto calculated) -->
                        <div class="mb-3">
                            <label class="form-label">Sisa Qty (Otomatis)</label>
                            <input type="number" id="sisa_qty_display" class="form-control" readonly value="0.00" style="background-color: #f8f9fa;">
                            <small class="text-muted">Saldo Awal + Masuk - Proses - BS A</small>
                        </div>
                    </div>
            </div>
        </div>

        <div class="card-footer">
            <div class="row">
                <div class="col">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('qc-monitoring.index') }}" class="btn btn-secondary">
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
            const saldoAwal = parseFloat($('input[name="saldo_awal"]').val()) || 0;
            const masuk = parseFloat($('input[name="masuk_qty"]').val()) || 0;
            const proses = parseFloat($('input[name="proses_qty"]').val()) || 0;
            const bs_a_qty = parseFloat($('input[name="bs_a_qty"]').val()) || 0;

            const sisa = (saldoAwal + masuk) - proses - bs_a_qty;
            $('#sisa_qty_display').val(sisa.toFixed(2));
        }

        // Calculate on input change
        $('input[name="saldo_awal"], input[name="masuk_qty"], input[name="proses_qty"], input[name="bs_a_qty"]').on('input', function() {
            calculateSisa();
        });

        // Initial calculation
        calculateSisa();
    });

</script>
@endpush
