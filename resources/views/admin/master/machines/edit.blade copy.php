@extends('layouts.app')
@section('title')Edit Mesin @endsection
@section('subtitle')Mesin @endsection
@section('menuUtama')Master Data @endsection
@section('menuItem')Edit Mesin @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        Edit Mesin
                    </h5>
                </div>

                <div class="card-body">
                    <form id="edit-row-form" enctype="multipart/form-data" method="post" action="{{ route('admin.mesin.update', $mesin->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-group mb-2">
                                    <label for="name" class="control-label">Nama Mesin</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required value="{{ old('name', $mesin->name) }}">
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group mb-4">
                                    <label for="id_proses" class="control-label"> Proses Pengerjaan :</label>
                                    <select class="form-select @error('id_proses') is-invalid @enderror" name="id_proses" required>
                                        <option value="">Pilih Proses ...</option>
                                        @foreach ($process as $row)
                                        <option value="{{ $row->id_process }}" {{ old('id_proses', $mesin->id_proses) == $row->id_process ? 'selected' : '' }}>{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_proses')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4 mb-3">
                                <div class="form-group">
                                    <label for="type_mc">Type Mesin :</label>
                                    <div class="row">
                                        <div class="col-lg-10">
                                            <select id="type-mc-select" class="form-select @error('type_mc') is-invalid @enderror" data-placeholder="Pilih Type Mesin" name="type_mc">
                                                <option value="">Pilih Type Mesin...</option>
                                                @foreach ($machine_type as $row)
                                                <option value="{{ $row->id }}" {{ old('type_mc', $mesin->id_mc_line) == $row->id ? 'selected' : '' }}>{{ $row->type_mc }}</option>
                                                @endforeach
                                            </select>
                                            @error('type_mc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-lg-2">
                                            <button type="button" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#addTypeMc">
                                                <i class="ph-plus-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="status" class="control-label"> Status :</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                        <option value="">Pilih Status ...</option>
                                        <option value="Aktif" {{ old('status', $mesin->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="Tidak Aktif" {{ old('status', $mesin->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-8 ms-lg-auto text-end">
                                <a href="{{ route('admin.mesin.index') }}" type="button" class="btn btn-primary waves-effect me-2">
                                    <i class="icon-circle-left2 me-2"></i> Batal
                                </a>

                                <button type="submit" name="save" class="btn btn-success">
                                    <i class="icon-checkmark-circle me-2"></i> Simpan Perubahan
                                    <span class="ph-check ms-1"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="addTypeMc" tabindex="-1" role="dialog" aria-labelledby="addTypeMcLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addTypeMcLabel">Tambah Type Mesin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addEquipForm">
                                <div class="form-group mb-3">
                                    <label for="equip-type_mc" class="col-form-label">Type Mesin:</label>
                                    <input type="text" class="form-control" id="equip-type_mc" name="type_mc">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="equip-volume_month" class="col-form-label">Volume / Bulan :</label>
                                    <input type="number" class="form-control" id="equip-volume_month" name="volume_month">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="equip-volume_day" class="col-form-label">Volume / hari :</label>
                                    <input type="number" class="form-control" id="equip-volume_day" name="volume_day">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="equip-capacity" class="col-form-label">Kapasitas :</label>
                                    <input type="number" class="form-control" id="equip-capacity" name="capacity">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="target" class="col-form-label">Target :</label>
                                    <input type="number" class="form-control" id="target" name="target">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="rpm" class="col-form-label">Rpm :</label>
                                    <input type="number" class="form-control" id="rpm" name="rpm">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="ukuran" class="col-form-label">Ukuran :</label>
                                    <input type="text" class="form-control" id="ukuran" name="ukuran">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="akronim_product" class="col-form-label">Sku Index Artikel :</label>
                                    <input type="text" class="form-control" id="akronim_product" name="akronim_product">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="saveTypeMcButton">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize select2
        $('.form-select').select2({
            width: '100%'
        });

        // Sweet Alert initialization
        const Toast = Swal.mixin({
            toast: true
            , position: 'top-end'
            , showConfirmButton: false
            , timer: 3000
            , timerProgressBar: true
        });

        const form = document.getElementById('edit-row-form');

        // Add custom validation classes and feedback elements
        const requiredInputs = form.querySelectorAll('[required]');
        requiredInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });

        // Handle machine type adding
        $('#saveTypeMcButton').click(function() {
            var machineTypeData = {
                type_mc: $('#equip-type_mc').val()
                , volume_month: $('#equip-volume_month').val()
                , volume_day: $('#equip-volume_day').val()
                , capacity: $('#equip-capacity').val()
                , rpm: $('#rpm').val()
                , target: $('#target').val()
                , ukuran: $('#ukuran').val()
                , akronim_product: $('#akronim_product').val()
                , _token: "{{ csrf_token() }}"
            };

            $.ajax({
                type: 'POST'
                , url: "{{ route('admin.machines.addType') }}"
                , data: machineTypeData
                , success: function(response) {
                    if (response && response.id) {
                        // Add new option to select
                        var newOption = new Option(response.type_mc, response.id, true, true);
                        $('#type-mc-select').append(newOption).trigger('change');

                        // Close modal and reset form
                        $('#addTypeMc').modal('hide');
                        $('#addEquipForm')[0].reset();

                        Toast.fire({
                            icon: 'success'
                            , title: 'Type Mesin berhasil ditambahkan'
                        });
                    } else {
                        Toast.fire({
                            icon: 'error'
                            , title: 'Gagal menambahkan Type Mesin'
                        });
                    }
                }
                , error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan, silahkan coba lagi.';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    }

                    Toast.fire({
                        icon: 'error'
                        , title: errorMessage
                    });
                }
            });
        });

        // Validate form before submission
        $('#edit-row-form').submit(function(e) {
            var isValid = true;

            if (!$('input[name="name"]').val()) {
                $('input[name="name"]').addClass('is-invalid');
                isValid = false;
            }

            if (!$('select[name="id_proses"]').val()) {
                $('select[name="id_proses"]').addClass('is-invalid');
                isValid = false;
            }

            if (!$('select[name="type_mc"]').val()) {
                $('select[name="type_mc"]').addClass('is-invalid');
                isValid = false;
            }

            if (!$('select[name="status"]').val()) {
                $('select[name="status"]').addClass('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                Toast.fire({
                    icon: 'error'
                    , title: 'Harap isi semua field yang wajib diisi'
                });
            }
        });

        // Clear invalid state on input
        $('input, select').on('change keyup', function() {
            $(this).removeClass('is-invalid');
        });
    });
</script>
@endpush