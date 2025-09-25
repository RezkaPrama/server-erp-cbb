@extends('layouts.app')
@section('title')Pegawai @endsection
@section('subtitle')Tambah Pegawai @endsection
@section('menuUtama')Master @endsection
@section('menuItem')Pegawai @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">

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
            <form id="purchase-form" action="{{ route('admin.employees.store') }}" method="POST">
                @csrf
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">

                                <!-- Purchase Header -->
                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label for="reference">ID Employee <span class="text-danger">*</span></label>
                                            <input type="text" name="idemployee" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label>Nama Karyawan</label>
                                            <input type="text" name="nama" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="date">No HP <span class="text-danger">*</span></label>
                                            <input type="text" name="telepon" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid" style="display: none">
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="Pending">Pending</option>
                                                <option value="Ordered">Ordered</option>
                                                <option value="Completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid" data-control="select2" name="payment_method" id="payment_method" required>
                                                <option value="">Pilih Metode Pembayaran</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Giro">Giro</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid" style="display: none;">
                                        <div class="form-group">
                                            <label for="paid_amount">Total yang Dibayar <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input id="paid_amount" type="number" class="form-control" name="paid_amount">
                                                <div class="input-group-append">
                                                    <button id="getTotalAmount" class="btn btn-primary" type="button">
                                                        <i class="bi bi-check-square"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="note">Catatan (Jika diperlukan)</label>
                                    <textarea name="note" id="note" rows="5" class="form-control"></textarea>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            Pengajuan akan melalui proses verifikasi oleh:
                                            <ul class="mb-0 mt-2">
                                                <li>Verifikasi Logistik</li>
                                                <li>Verifikasi Direktur Produksi</li>
                                                <li>Verifikasi Direktur Keuangan</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Buat Pengajuan <i class="bi bi-check"></i>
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
