@extends('layouts.app')
@section('title')Retur Pengiriman Barang @endsection
@section('subtitle')Tambah Retur Pengiriman @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')Pengiriman @endsection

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
            <form id="send-return-form" action="{{ route('send-return.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-2 shadow-lg">
                                <div class="card-header">
                                    <h3 class="card-title">Form Retur Pengiriman Barang gudang jadi</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-primary">In</span>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group input-group input-group-solid ">
                                                <label for="no_retur">No Retur <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input id="no_retur" type="text" class="form-control" name="no_retur" required readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="j_transaksi">Jenis Transaksi <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid" data-control="select2" name="j_transaksi" id="j_transaksi" required>
                                                    <option value="">Pilih Jenis Transaksi...</option>
                                                    <option value="PUTUS">PUTUS</option>
                                                    <option value="RETUNABLE">RETUNABLE</option>
                                                    <option value="KONSINYASI">KONSINYASI</option>
                                                    <option value="COUNTER">COUNTER</option>
                                                    <option value="COUNTER NON SPG">COUNTER NON SPG</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="jenis_barang">Jenis Barang<span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid" data-control="select2" name="jenis_barang" id="jenis_barang" required>
                                                    <option value="">Pilih Jenis Barang...</option>
                                                    <?php foreach ($j_barang as $jb): ?>
                                                    <option value="<?= $jb->id_jenis_barang ?>" data-nama="<?= $jb->nama_jenis_barang ?>"><?= $jb->nama_jenis_barang ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="tgl_terima">Tanggal Terima<span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="tgl_terima" required value="{{ now()->format('Y-m-d') }}">
                                            </div>
                                        </div>

                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="idemployee">Nama Sales <span class="text-danger">*</span></label>

                                                <select class="form-select form-select-solid" data-control="select2" name="idemployee" id="idemployee" required>
                                                    <option value="">Pilih Sales...</option>
                                                    <?php foreach ($employee as $item): ?>
                                                    <option value="<?= $item->idemployee ?>"><?= $item->nama ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>No Faktur</label>
                                                <select class="form-select form-select-solid" data-control="select2" name="no_faktur" id="no_faktur" required>
                                                    <option value="">Pilih Faktur...</option>
                                                    <?php foreach ($send as $item): ?>
                                                    <option value="{{ $item->no_faktur }}">
                                                        {{ $item->no_faktur }} - {{ moneyFormat($item->netto_amount) }}
                                                    </option>                                                    
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="separator separator-dashed border-dark my-10"></div>

                                    <div class="row mb-4">
                                        <div class="col-md-12">
                                            <div class="alert alert-info">
                                                <i class="bi bi-info-circle-fill me-2"></i>
                                                Pilih Pelanggan Data Pendukung otomatis terisi
                                                {{-- <ul class="mb-0 mt-2">
                                                    <li>Verifikasi Logistik</li>
                                                    <li>Verifikasi Direktur Produksi</li>
                                                    <li>Verifikasi Direktur Keuangan</li>
                                                </ul> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="id_cust">Pelanggan <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid" data-control="select2" name="id_cust" id="id_cust" required>
                                                    <option value="">Pilih Pelanggan...</option>
                                                    <?php foreach ($customer as $item): ?>
                                                    <option value="<?= $item->idcust ?>"><?= $item->idcust ?> - <?= $item->nama ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>Nama Pelanggan</label>
                                                <input type="Text" class="form-control" name="cust_name" id="cust_name">
                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>Alamat Pelanggan</label>
                                                <input type="Text" class="form-control" name="address_name" id="address_name">
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>RT/RW</label>
                                                <input type="Text" class="form-control" name="rt_rw" id="rt_rw">
                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>Desa/Kel</label>
                                                <input type="Text" class="form-control" name="kel" id="kel">
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>Kecamatan</label>
                                                <input type="Text" class="form-control" name="kec" id="kec">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>Kota/Kab</label>
                                                <input type="Text" class="form-control" name="kota_kab" id="kota_kab">
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label>Provinsi</label>
                                                <input type="Text" class="form-control" name="provinsi" id="provinsi">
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
                                <h3 class="card-title">Detail Artikel</h3>
                            </div>
                            <div class="card-body">

                                <!-- Purchase Header -->
                                @include('partials.scan-barcode')

                                @include('partials.detail-table-send')

                                <div class="form-group mb-4">
                                    <label for="note">Catatan (Jika diperlukan)</label>
                                    <textarea name="note" id="note" rows="5" class="form-control"></textarea>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Simpan <i class="bi bi-check"></i>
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
    const generateSendNumberUrl = "{{ route('admin.send-return.generateFaktur') }}";
    const getCustomer = "{{ route('admin.customers.get') }}";

</script>
<script src="{{ asset('assets/js/custom/send-return/create.js') }}"></script>
@endpush
