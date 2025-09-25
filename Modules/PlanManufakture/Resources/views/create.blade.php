@extends('layouts.app')
@section('title')Perencanaan Produksi @endsection
@section('subtitle')List Perencanaan Produksi @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Perencanaan Produksi @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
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
            <form id="plan-form" action="{{ route('planmanufakture.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-0 shadow-lg">

                                <div class="card-header">
                                    <h3 class="card-title">Form Perencanaan Produksi</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-warning">Draft</span>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <!-- Purchase Header -->
                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="code">No SPK <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="code" id="code" required readonly>
                                            </div>
                                        </div>

                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="date">Tanggal <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-solid" placeholder="Pick date rage" id="date_plan" />
                                                {{-- <input type="date" class="form-control" name="date" id="date_plan" required value="{{ now()->format('Y-m-d') }}"> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="type">Tipe </label>
                                                <select class="form-select form-select-solid" data-control="select2" name="type" id="type" required>
                                                    <option value="">Pilih Tipe </option>
                                                    <option value="Online">Online</option>
                                                    <option value="Offline">Offline</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="warehouse">Toko Online </label>
                                                <select class="form-select form-select-solid" data-control="select2" name="warehouse" id="warehouse" required>
                                                    <option value="">Pilih Toko Online </option>
                                                    <option value="Fatiya">Fatiya</option>
                                                    <option value="Salma">Salma</option>
                                                    <option value="Hawra">Hawra</option>
                                                    <option value="Iloyya">Iloyya</option>
                                                    <option value="Ame">Ame</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div id="search-results" class="position-absolute mt-1 w-100" style="z-index: 999;"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card shadow-lg">
                            <div class="card-header">
                                <h3 class="card-title">Detail Artikel</h3>
                            </div>

                            <div class="card-body">

                                <div class="mb-10" data-select2-id="select2-data-115-leu7">
                                    <label for="" class="form-label">Artikel</label>
                                    <div class="input-group flex-nowrap">
                                        <span class="input-group-text">
                                            <i class="bi bi-bookmarks-fill fs-4"></i>
                                        </span>
                                        <div class="flex-grow-1" data-select2-id="select2-data-114-tbo6">
                                            <select class="form-select rounded-start-0 select2-hidden-accessible" data-control="select2" name="product_id" id="product_id" data-placeholder="Pilih Artikel" data-select2-id="select2-data-22-nx5e" tabindex="-1" aria-hidden="true">
                                                <option value="">Pilih Artikel</option>
                                                @foreach($product as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <!--end::Default example-->
                                </div>

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label for="" class="form-label">Mesin</label>
                                            <select class="form-select form-select-lg form-select-solid select2-hidden-accessible" data-control="select2" name="mc_id" id="mc_id" data-placeholder="Pilih Mesin" data-allow-clear="true" multiple="" data-select2-id="select2-data-44-l126" tabindex="-1" aria-hidden="true">
                                                @foreach($mesin as $item)
                                                <option value=""></option>
                                                <option value="{{ $item->id }}" data-select2-id="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                @include('partials.detail-plan')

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
                                                <li>Verifikasi Direktur Produksi</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Simpan Pengajuan <i class="bi bi-check"></i>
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
    const generateSPK = "{{ route('admin.planmanufakture.generateFaktur') }}";
    const getDetails = "{{ route('admin.plan.get-product-details') }}";
    const getBomDetail = "{{ route('admin.plan.get-bom-details') }}";
    const getProcess = "{{ route('admin.plan.get-process') }}";
    const getMaterial = "{{ route('admin.plan.get-bom-material') }}";
    const getSpecifications = "{{ route('admin.plan.specifications') }}";

</script>

<script src="{{ asset('assets/js/custom/plan/create.js') }}"></script>
@endpush
