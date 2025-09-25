@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Edit Hutang @endsection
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
                        <h3>Edit Data Hutang</h3>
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
                    <form action="{{ route('daftar-hutang.update', $debt->id) }}" method="POST" id="form-debt">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Supplier</label>
                                    <select class="form-select form-select-solid" id="supplier_id" name="supplier_id" required {{ $debt->purchase ? 'disabled' : '' }}>
                                        <option value="">Pilih Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ $debt->purchase && $debt->purchase->supplier_id == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($debt->purchase)
                                        <input type="hidden" name="supplier_id" value="{{ $debt->purchase->supplier_id }}">
                                    @endif
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Pembelian</label>
                                    <select class="form-select form-select-solid" id="purchase_id" name="purchase_id" required>
                                        <option value="">Pilih Pembelian</option>
                                        @foreach($purchases as $purchase)
                                            <option value="{{ $purchase->id }}" data-amount="{{ $purchase->total_amount }}" 
                                                {{ $debt->purchase_id == $purchase->id ? 'selected' : '' }}>
                                                {{ $purchase->code }} - {{ date('d-m-Y', strtotime($purchase->order_date)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('purchase_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Jumlah Hutang</label>
                                    <input type="number" class="form-control form-control-solid" name="amount" id="amount" step="0.01" value="{{ $debt->amount }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Tanggal Jatuh Tempo</label>
                                    <input type="date" class="form-control form-control-solid" name="due_date" value="{{ date('Y-m-d', strtotime($debt->due_date)) }}" required>
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Status</label>
                                    <select class="form-select form-select-solid" name="status" required>
                                        <option value="unpaid" {{ $debt->status == 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                                        <option value="partial" {{ $debt->status == 'partial' ? 'selected' : '' }}>Sebagian</option>
                                        <option value="paid" {{ $debt->status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label class="required fs-6 fw-bold mb-2">Akun COA</label>
                                    <select class="form-select form-select-solid" name="coa_id" required>
                                        <option value="">Pilih Akun COA</option>
                                        @foreach($coas as $coa)
                                            <option value="{{ $coa->id_coa }}" {{ $debt->coa_id == $coa->id_coa ? 'selected' : '' }}>
                                                {{ $coa->code }} - {{ $coa->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('coa_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary" id="btn-submit">
                                <span class="indicator-label">Update</span>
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
        
        // Handle supplier change
        // $('#supplier_id').on('change', function() {
        //     const supplierId = $(this).val();
            
        //     if (supplierId) {
        //         // Filter purchases by supplier
        //         $.ajax({
        //             url: "{{ route('api.purchases.by.supplier') }}",
        //             method: "GET",
        //             data: { supplier_id: supplierId },
        //             success: function(response) {
        //                 $('#purchase_id').empty();
        //                 $('#purchase_id').append('<option value="">Pilih Pembelian</option>');
                        
        //                 response.forEach(function(purchase) {
        //                     $('#purchase_id').append(
        //                         `<option value="${purchase.id}" data-amount="${purchase.total_amount}">
        //                             ${purchase.code} - ${purchase.order_date}
        //                         </option>`
        //                     );
        //                 });
        //             },
        //             error: function(xhr) {
        //                 console.error(xhr.responseText);
        //             }
        //         });
        //     } else {
        //         $('#purchase_id').empty();
        //         $('#purchase_id').append('<option value="">Pilih Pembelian</option>');
        //     }
        // });
        
        // Handle purchase change
        $('#purchase_id').on('change', function() {
            const amount = $(this).find(':selected').data('amount');
            if (amount) {
                $('#amount').val(amount);
            }
        });
        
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
@endpush