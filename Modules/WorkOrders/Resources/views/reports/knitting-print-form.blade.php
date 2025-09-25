<!-- resources/views/workorders/knitting-print-form.blade.php -->
@extends('layouts.app')
@section('title')Laporan Produksi Knitting @endsection
@section('subtitle')Laporan Harian @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Laporan Knitting @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    @include('partials.toolbar')
    
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-print me-2"></i>
                        Print Laporan Produksi Knitting per PIC
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('workorders.knitting.print-report') }}" method="POST" target="_blank">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label required">Tanggal Mulai</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="end_date" class="form-label required">Tanggal Akhir</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="pic" class="form-label required">PIC</label>
                                <select class="form-select @error('pic') is-invalid @enderror" id="pic" name="pic" required>
                                    <option value="">-- Pilih PIC --</option>
                                    <option value="all" {{ old('pic') == 'all' ? 'selected' : '' }}>
                                        <strong>🖨️ SEMUA PIC </strong>
                                    </option>
                                    <optgroup label="PIC Individual">
                                        @foreach($picList as $picName)
                                            <option value="{{ $picName }}" {{ old('pic') == $picName ? 'selected' : '' }}>
                                                {{ $picName }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                </select>
                                @error('pic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Pilih "Semua PIC" untuk mencetak laporan terpisah untuk setiap PIC yang memiliki data pada periode tersebut
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-end mt-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-print me-2"></i>
                                Print Laporan
                            </button>
                            <a href="{{ route('workorders.knitting.report') }}" class="btn btn-secondary ms-2">
                                <i class="fas fa-arrow-left me-2"></i>
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Set default dates
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    
    if (!$('#start_date').val()) {
        $('#start_date').val(firstDay.toISOString().split('T')[0]);
    }
    
    if (!$('#end_date').val()) {
        $('#end_date').val(today.toISOString().split('T')[0]);
    }
    
    // Validation
    $('#end_date').change(function() {
        const startDate = new Date($('#start_date').val());
        const endDate = new Date($(this).val());
        
        if (endDate < startDate) {
            alert('Tanggal akhir tidak boleh lebih kecil dari tanggal mulai');
            $(this).focus();
        }
    });
});
</script>
@endpush