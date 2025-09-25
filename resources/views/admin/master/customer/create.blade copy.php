@extends('layouts.app')
@section('title')Pelanggan @endsection
@section('subtitle')Tambah Pelanggan @endsection
@section('menuUtama')Master @endsection
@section('menuItem')Pelanggan @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->
            @include('utils.alerts')
            <form id="kt_modal_add_customer_form" action="{{ route('admin.customer.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-2 shadow-lg">
                                <div class="card-header">
                                    <h3 class="card-title">Form Tambah Pelanggan</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-success">Aktif</span>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-md-6">
                                            <!--begin::Form Group-->
                                            <div class="mb-5">
                                                <label class="form-label required">Nama Pelanggan</label>
                                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama Pelanggan" required>
                                                @error('nama')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <!--end::Form Group-->

                                            <!--begin::Form Group-->
                                            <div class="mb-5">
                                                <label class="form-label required">Alamat</label>
                                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                                                @error('alamat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <!--end::Form Group-->

                                            <!--begin::Form Group-->
                                            <div class="mb-5">
                                                <label class="form-label required">Jenis Toko</label>
                                                <select name="id_jenis_toko" data-control="select2" class="form-select @error('id_jenis_toko') is-invalid @enderror" required>
                                                    <option value="">Pilih Jenis Toko</option>
                                                    @foreach($jenisTokos as $jenis)
                                                    <option value="{{ $jenis->id }}" {{ old('id_jenis_toko') == $jenis->id ? 'selected' : '' }}>
                                                        {{ $jenis->nama }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('id_jenis_toko')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <!--end::Form Group-->

                                            <!--begin::Form Group-->
                                            {{-- <div class="mb-5">
                                            <label class="form-label required">Kota</label>
                                            <select name="idkota" class="form-select @error('idkota') is-invalid @enderror" required>
                                                <option value="">Pilih Kota</option>
                                                @foreach($kotas as $kota)
                                                    <option value="{{ $kota->id }}" {{ old('idkota') == $kota->id ? 'selected' : '' }}>
                                            {{ $kota->nama }}
                                            </option>
                                            @endforeach
                                            </select>
                                            @error('idkota')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div> --}}
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Kecamatan</label>
                                            <input type="text" name="kecamatan" class="form-control @error('kecamatan') is-invalid @enderror" value="{{ old('kecamatan') }}" placeholder="Masukkan kecamatan">
                                            @error('kecamatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Kelurahan</label>
                                            <input type="text" name="kelurahan" class="form-control @error('kelurahan') is-invalid @enderror" value="{{ old('kelurahan') }}" placeholder="Masukkan kelurahan">
                                            @error('kelurahan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Provinsi</label>
                                            <input type="text" name="provinsi" class="form-control @error('provinsi') is-invalid @enderror" value="{{ old('provinsi') }}" placeholder="Masukkan provinsi">
                                            @error('provinsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label required">Cabang</label>
                                            <select name="cabang" class="form-select @error('cabang') is-invalid @enderror" data-control="select2" required>
                                                <option value="">Pilih Cabang</option>
                                                @foreach($cabangs as $cabang)
                                                <option value="{{ $cabang->name }}" {{ old('cabang') == $cabang->name ? 'selected' : '' }}>
                                                    {{ $cabang->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('cabang')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Rayon</label>
                                            <select name="rayon" class="form-select @error('rayon') is-invalid @enderror" data-control="select2">
                                                <option value="">Pilih Rayon</option>
                                                @foreach($rayons as $rayon)
                                                <option value="{{ $rayon->name }}" {{ old('rayon') == $rayon->name ? 'selected' : '' }}>
                                                    {{ $rayon->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @error('rayon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Upload Foto KTP (Required)-->
                                        <div class="mb-5">
                                            <label class="form-label required">Foto KTP</label>
                                            <input type="file" name="foto_ktp" class="form-control @error('foto_ktp') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg" required>
                                            <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB</div>
                                            @error('foto_ktp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <!-- Preview Image -->
                                            <div class="mt-3" id="foto_ktp_preview" style="display: none;">
                                                <img id="foto_ktp_img" src="" alt="Preview KTP" class="img-fluid rounded border" style="max-height: 200px;">
                                            </div>
                                        </div>
                                        <!--end::Upload Foto KTP-->

                                        <!--begin::Upload Foto Toko (Optional)-->
                                        <div class="mb-5">
                                            <label class="form-label">Foto Toko</label>
                                            <input type="file" name="foto_toko" class="form-control @error('foto_toko') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg">
                                            <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB</div>
                                            @error('foto_toko')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <!-- Preview Image -->
                                            <div class="mt-3" id="foto_toko_preview" style="display: none;">
                                                <img id="foto_toko_img" src="" alt="Preview Toko" class="img-fluid rounded border" style="max-height: 200px;">
                                            </div>
                                        </div>
                                        <!--end::Upload Foto Toko-->

                                        <!--begin::Upload Foto Survey (Required)-->
                                        <div class="mb-5">
                                            <label class="form-label required">Foto Survey</label>
                                            <input type="file" name="foto_survey" class="form-control @error('foto_survey') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg" required>
                                            <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB</div>
                                            @error('foto_survey')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <!-- Preview Image -->
                                            <div class="mt-3" id="foto_survey_preview" style="display: none;">
                                                <img id="foto_survey_img" src="" alt="Preview Survey" class="img-fluid rounded border" style="max-height: 200px;">
                                            </div>
                                        </div>
                                        <!--end::Upload Foto Survey-->
                                    </div>

                                    <!-- Right Column -->
                                    <div class="col-md-6">
                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Nama Pemilik</label>
                                            <input type="text" name="nama_pemilik" class="form-control @error('nama_pemilik') is-invalid @enderror" value="{{ old('nama_pemilik') }}" placeholder="Masukkan nama pemilik">
                                            @error('nama_pemilik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">No. KTP</label>
                                            <input type="text" name="ktp" class="form-control @error('ktp') is-invalid @enderror" value="{{ old('ktp') }}" placeholder="Masukkan nomor KTP">
                                            @error('ktp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Telepon</label>
                                            <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon') }}" placeholder="Masukkan nomor telepon">
                                            @error('telepon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Telepon Pemilik</label>
                                            <input type="text" name="telepon_pemilik" class="form-control @error('telepon_pemilik') is-invalid @enderror" value="{{ old('telepon_pemilik') }}" placeholder="Masukkan telepon pemilik">
                                            @error('telepon_pemilik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                                <option value="AKTIF" {{ old('status') == 'AKTIF' ? 'selected' : '' }}>AKTIF</option>
                                                <option value="TIDAK AKTIF" {{ old('status') == 'TIDAK AKTIF' ? 'selected' : '' }}>TIDAK AKTIF</option>
                                                <option value="PENDING" {{ old('status') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                            </select>
                                            @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Blokir</label>
                                            <input type="text" name="blokir" class="form-control @error('blokir') is-invalid @enderror" value="{{ old('blokir', 'BLOKIR ORDER TIDAK AKTIF') }}" placeholder="Status blokir">
                                            @error('blokir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <!-- Checkboxes -->
                                        <div class="mb-5">
                                            <label class="form-label">Pengaturan Pelanggan</label>
                                            <div class="d-flex flex-wrap gap-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="putus" id="putus" {{ old('putus') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="putus">Putus</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="retunable" id="retunable" {{ old('retunable') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="retunable">Returnable</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="counter" id="counter" {{ old('counter') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="counter">Counter</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="konsinyasi" id="konsinyasi" {{ old('konsinyasi') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="konsinyasi">Konsinyasi</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!--begin::Form Group-->
                                        <div class="mb-5">
                                            <label class="form-label">Keterangan</label>
                                            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" placeholder="Masukkan keterangan tambahan">{{ old('keterangan') }}</textarea>
                                            @error('keterangan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Form Group-->

                                        <div class="maps-container">
                                            <div class="maps-input-group">
                                                <div class="maps-input-wrapper">
                                                    <!--begin::Form Group-->
                                                    <div class="mb-5">
                                                        <label class="form-label">Latitude</label>
                                                        <input type="text" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude') }}" placeholder="Masukkan latitude" readonly>
                                                        @error('latitude')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <!--end::Form Group-->
                                                </div>

                                                <div class="maps-input-wrapper">
                                                    <!--begin::Form Group-->
                                                    <div class="mb-5">
                                                        <label class="form-label">Longitude</label>
                                                        <input type="text" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude') }}" placeholder="Masukkan longitude" readonly>
                                                        @error('longitude')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <!--end::Form Group-->
                                                </div>

                                                <button class="btn btn-flex btn-primary px-6 maps-button" id="openMapsBtn">
                                                    <span class="svg-icon svg-icon-2x">
                                                        <svg class="maps-icon" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    </span>
                                                    <span class="d-flex flex-column align-items-start ms-2">
                                                        {{-- <span class="fs-3 fw-bolder">Pilih</span> --}}
                                                        <span class="fs-7">PilihLokasi</span>
                                                    </span>
                                                </button>

                                                {{-- <button type="button" id="openMapsBtn" class="maps-button">
                                                    <svg class="maps-icon" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Pilih Lokasi
                                                </button> --}}
                                            </div>
                                        </div>
                                        <!-- Tambahkan input untuk informasi lokasi (opsional) -->
                                        <div class="mb-5">
                                            <label class="form-label">Informasi Lokasi</label>
                                            <input type="text" id="locationInfo" class="form-control" placeholder="Informasi alamat akan muncul di sini" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('admin.customer.index') }}" class="btn btn-light-primary me-2">
                                        <i class="ki-duotone ki-arrow-left fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Kembali
                                    </a>
                                    <button type="reset" class="btn btn-light-secondary me-2">
                                        <i class="ki-duotone ki-arrows-circle fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ki-duotone ki-check fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Maps (Tambahkan sebelum @endsection) -->
                <div id="mapsModal" class="maps-modal">
                    <div class="maps-modal-content">
                        <div class="maps-modal-header">
                            <h3 class="maps-modal-title">Pilih Lokasi Toko</h3>
                            <span class="maps-close">&times;</span>
                        </div>
                        <div class="maps-modal-body">
                            <div class="maps-search-container">
                                <input type="text" id="searchInput" class="maps-search-input" placeholder="Cari lokasi (contoh: Jl. Merdeka Jakarta)">
                            </div>
                            <div id="map"></div>
                            <div class="maps-loading" id="mapsLoading">
                                <div>Memuat peta...</div>
                            </div>
                        </div>
                        <div class="maps-modal-footer">
                            <div class="maps-coordinates">
                                <span id="selectedCoordinates">Klik pada peta untuk memilih lokasi</span>
                            </div>
                            <div class="maps-footer-buttons">
                                <button type="button" id="cancelLocationBtn" class="maps-btn maps-btn-secondary">Batal</button>
                                <button type="button" id="confirmLocationBtn" class="maps-btn maps-btn-primary" disabled>Konfirmasi Lokasi</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const getRayonsUrl = "{{ route('admin.rayons.byBranch') }}";
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Image preview functionality
        function setupImagePreview(inputId, previewId, imgId) {
            const input = document.querySelector(`input[name="${inputId}"]`);
            const preview = document.getElementById(previewId);
            const img = document.getElementById(imgId);

            if (input && preview && img) {
                input.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        // Validate file type
                        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                        if (!validTypes.includes(file.type)) {
                            alert('Format file tidak valid. Gunakan JPG, JPEG, atau PNG');
                            this.value = '';
                            preview.style.display = 'none';
                            return;
                        }

                        // Validate file size (2MB)
                        if (file.size > 2 * 1024 * 1024) {
                            alert('Ukuran file terlalu besar. Maksimal 2MB');
                            this.value = '';
                            preview.style.display = 'none';
                            return;
                        }

                        // Show preview
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            img.src = e.target.result;
                            preview.style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    } else {
                        preview.style.display = 'none';
                    }
                });
            }
        }

        // Setup image previews
        setupImagePreview('foto_ktp', 'foto_ktp_preview', 'foto_ktp_img');
        setupImagePreview('foto_toko', 'foto_toko_preview', 'foto_toko_img');
        setupImagePreview('foto_survey', 'foto_survey_preview', 'foto_survey_img');

        // Custom validation function
        function validateForm() {
            const form = document.getElementById('kt_modal_add_customer_form');
            let isValid = true;

            // Clear previous error messages
            const errorMessages = form.querySelectorAll('.invalid-feedback');
            errorMessages.forEach(error => error.remove());

            const invalidElements = form.querySelectorAll('.is-invalid');
            invalidElements.forEach(element => element.classList.remove('is-invalid'));

            // Validation rules
            const validationRules = {
                nama: {
                    required: true,
                    minlength: 2,
                    message: {
                        required: "Nama customer wajib diisi",
                        minlength: "Nama customer minimal 2 karakter"
                    }
                },
                alamat: {
                    required: true,
                    minlength: 5,
                    message: {
                        required: "Alamat wajib diisi",
                        minlength: "Alamat minimal 5 karakter"
                    }
                },
                id_jenis_toko: {
                    required: true,
                    message: {
                        required: "Jenis toko wajib dipilih"
                    }
                },
                kode_cab: {
                    required: true,
                    message: {
                        required: "Cabang wajib dipilih"
                    }
                },
                foto_ktp: {
                    required: true,
                    message: {
                        required: "Foto KTP wajib diupload"
                    }
                },
                foto_survey: {
                    required: true,
                    message: {
                        required: "Foto Survey wajib diupload"
                    }
                },
                ktp: {
                    minlength: 16,
                    maxlength: 16,
                    digits: true,
                    message: {
                        minlength: "Nomor KTP harus 16 digit",
                        maxlength: "Nomor KTP harus 16 digit",
                        digits: "Nomor KTP hanya boleh berisi angka"
                    }
                },
                telepon: {
                    minlength: 10,
                    maxlength: 15,
                    message: {
                        minlength: "Nomor telepon minimal 10 digit",
                        maxlength: "Nomor telepon maksimal 15 digit"
                    }
                },
                telepon_pemilik: {
                    minlength: 10,
                    maxlength: 15,
                    message: {
                        minlength: "Nomor telepon pemilik minimal 10 digit",
                        maxlength: "Nomor telepon pemilik maksimal 15 digit"
                    }
                },
                latitude: {
                    number: true,
                    message: {
                        number: "Latitude harus berupa angka"
                    }
                },
                longitude: {
                    number: true,
                    message: {
                        number: "Longitude harus berupa angka"
                    }
                }
            };

            // Validate each field
            Object.keys(validationRules).forEach(fieldName => {
                const field = form.querySelector(`[name="${fieldName}"]`);
                if (!field) return;

                const rules = validationRules[fieldName];
                let value = field.value ? field.value.trim() : '';
                let fieldValid = true;
                let errorMessage = '';

                // For file inputs, check if file is selected
                if (field.type === 'file') {
                    value = field.files.length > 0 ? 'file_selected' : '';
                }

                // Required validation
                if (rules.required && !value) {
                    fieldValid = false;
                    errorMessage = rules.message.required;
                }

                // Minlength validation
                if (fieldValid && rules.minlength && value.length > 0 && value.length < rules.minlength) {
                    fieldValid = false;
                    errorMessage = rules.message.minlength;
                }

                // Maxlength validation
                if (fieldValid && rules.maxlength && value.length > rules.maxlength) {
                    fieldValid = false;
                    errorMessage = rules.message.maxlength;
                }

                // Digits validation
                if (fieldValid && rules.digits && value && !/^\d+$/.test(value)) {
                    fieldValid = false;
                    errorMessage = rules.message.digits;
                }

                // Number validation
                if (fieldValid && rules.number && value && isNaN(value)) {
                    fieldValid = false;
                    errorMessage = rules.message.number;
                }

                // Show error if validation failed
                if (!fieldValid) {
                    isValid = false;
                    field.classList.add('is-invalid');

                    // Create error message element
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = errorMessage;
                    field.parentNode.appendChild(errorDiv);
                }
            });

            return isValid;
        }

        // Form submission validation
        const form = document.getElementById('kt_modal_add_customer_form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                }
            });

            // Real-time validation on input change
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateForm();
                });
            });
        }

        // Dependent dropdown - Rayon based on Cabang
        const cabangSelect = document.querySelector('select[name="kode_cab"]');
        if (cabangSelect) {
            cabangSelect.addEventListener('change', function() {
                const kodeCab = this.value;
                const rayonSelect = document.querySelector('select[name="kode_rayon"]');

                if (kodeCab && rayonSelect) {
                    // Show loading state
                    rayonSelect.innerHTML = '<option value="">Loading...</option>';
                    rayonSelect.disabled = true;

                    // Make AJAX request
                    fetch(`${getRayonsUrl}?kode_cab=${encodeURIComponent(kodeCab)}`, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            // Clear and populate rayon select
                            rayonSelect.innerHTML = '<option value="">Pilih Rayon</option>';

                            data.forEach(rayon => {
                                const option = document.createElement('option');
                                option.value = rayon.kode;
                                option.textContent = rayon.nama;
                                rayonSelect.appendChild(option);
                            });

                            rayonSelect.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error fetching rayons:', error);
                            rayonSelect.innerHTML = '<option value="">Error loading data</option>';
                            rayonSelect.disabled = false;

                            // Show error message if toastr is available
                            if (typeof toastr !== 'undefined') {
                                toastr.error('Gagal memuat data rayon');
                            }
                        });
                } else if (rayonSelect) {
                    // Reset rayon select when no cabang is selected
                    rayonSelect.innerHTML = '<option value="">Pilih Rayon</option>';
                    rayonSelect.disabled = false;
                }
            });
        }

        // Get current location
        const getLocationBtn = document.getElementById('get-location');
        if (getLocationBtn) {
            getLocationBtn.addEventListener('click', function() {
                if (navigator.geolocation) {
                    // Show loading state
                    this.disabled = true;
                    this.textContent = 'Getting location...';

                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            // Success callback - get coordinates
                            const latitude = position.coords.latitude;
                            const longitude = position.coords.longitude;

                            // Fill the input fields
                            const latInput = document.querySelector('input[name="latitude"]');
                            const lngInput = document.querySelector('input[name="longitude"]');

                            if (latInput && lngInput) {
                                latInput.value = latitude.toFixed(6);
                                lngInput.value = longitude.toFixed(6);
                            }

                            // Reset button state
                            getLocationBtn.disabled = false;
                            getLocationBtn.textContent = 'Get Location';

                            // Show success message
                            if (typeof toastr !== 'undefined') {
                                toastr.success('Lokasi berhasil didapatkan');
                            }
                        },
                        function(error) {
                            // Error callback
                            let errorMessage = 'Gagal mendapatkan lokasi: ';
                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    errorMessage += "Permission denied";
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    errorMessage += "Position unavailable";
                                    break;
                                case error.TIMEOUT:
                                    errorMessage += "Request timeout";
                                    break;
                                default:
                                    errorMessage += "Unknown error";
                                    break;
                            }

                            // Reset button state
                            getLocationBtn.disabled = false;
                            getLocationBtn.textContent = 'Get Location';

                            // Show error message
                            if (typeof toastr !== 'undefined') {
                                toastr.error(errorMessage);
                            } else {
                                alert(errorMessage);
                            }
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 60000
                        }
                    );
                } else {
                    // Geolocation not supported
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Geolocation tidak didukung browser ini');
                    } else {
                        alert('Geolocation tidak didukung browser ini');
                    }
                }
            });
        }

        // Phone number formatting
        function formatPhoneNumber(input) {
            // Remove all non-digits
            let value = input.value.replace(/\D/g, '');

            // Limit to 15 digits
            if (value.length > 15) {
                value = value.slice(0, 15);
            }

            // Format the number (add spaces for readability)
            if (value.length > 4) {
                value = value.replace(/(\d{4})(\d{4})(\d{0,7})/, '$1-$2-$3');
            }

            input.value = value;
        }

        // Apply phone formatting to phone inputs
        const phoneInputs = document.querySelectorAll('input[name="telepon"], input[name="telepon_pemilik"]');
        phoneInputs.forEach(input => {
            input.addEventListener('input', function() {
                formatPhoneNumber(this);
            });
        });

        // KTP number formatting and validation
        const ktpInput = document.querySelector('input[name="ktp"]');
        if (ktpInput) {
            ktpInput.addEventListener('input', function() {
                // Remove all non-digits
                let value = this.value.replace(/\D/g, '');

                // Limit to 16 digits
                if (value.length > 16) {
                    value = value.slice(0, 16);
                }

                // Format with spaces for readability
                if (value.length > 0) {
                    value = value.replace(/(\d{4})(\d{4})(\d{4})(\d{0,4})/, '$1-$2-$3-$4');
                    value = value.replace(/-$/, ''); // Remove trailing dash
                }

                this.value = value;
            });

            // Validate KTP on blur
            ktpInput.addEventListener('blur', function() {
                const ktpValue = this.value.replace(/\D/g, '');
                if (ktpValue.length > 0 && ktpValue.length !== 16) {
                    this.classList.add('is-invalid');

                    // Remove existing error message
                    const existingError = this.parentNode.querySelector('.invalid-feedback');
                    if (existingError) {
                        existingError.remove();
                    }

                    // Add error message
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Nomor KTP harus 16 digit';
                    this.parentNode.appendChild(errorDiv);
                } else {
                    this.classList.remove('is-invalid');
                    const existingError = this.parentNode.querySelector('.invalid-feedback');
                    if (existingError) {
                        existingError.remove();
                    }
                }
            });
        }

        // File size and type validation enhancement
        function validateFileUpload(input, maxSize = 2) {
            const file = input.files[0];
            if (!file) return true;

            const maxSizeBytes = maxSize * 1024 * 1024; // Convert MB to bytes
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];

            // Check file type
            if (!validTypes.includes(file.type)) {
                input.setCustomValidity('Format file tidak valid. Gunakan JPG, JPEG, atau PNG');
                return false;
            }

            // Check file size
            if (file.size > maxSizeBytes) {
                input.setCustomValidity(`Ukuran file terlalu besar. Maksimal ${maxSize}MB`);
                return false;
            }

            input.setCustomValidity('');
            return true;
        }

        // Apply file validation to all file inputs
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                validateFileUpload(this, 2);
            });
        });

        // Form reset functionality
        const resetBtn = document.querySelector('button[type="reset"]');
        if (resetBtn) {
            resetBtn.addEventListener('click', function(e) {
                e.preventDefault();

                if (confirm('Yakin ingin mereset semua data? Semua inputan akan dikosongkan.')) {
                    // Clear form
                    form.reset();

                    // Clear validation classes
                    const invalidElements = form.querySelectorAll('.is-invalid');
                    invalidElements.forEach(element => element.classList.remove('is-invalid'));

                    // Clear error messages
                    const errorMessages = form.querySelectorAll('.invalid-feedback');
                    errorMessages.forEach(error => error.remove());

                    // Hide image previews
                    const previews = form.querySelectorAll('[id$="_preview"]');
                    previews.forEach(preview => preview.style.display = 'none');

                    // Show success message
                    if (typeof toastr !== 'undefined') {
                        toastr.info('Form berhasil direset');
                    }
                }
            });
        }
    });
</script>

<script>
    // Enhanced Google Maps JavaScript Functions

    // Global variables for Google Maps
    let map;
    let marker;
    let selectedLat = null;
    let selectedLng = null;
    let geocoder;
    let searchBox;
    let placesService;

    // Modal elements - Using safe element selection
    function getModalElements() {
        return {
            modal: document.getElementById('mapsModal'),
            openBtn: document.getElementById('openMapsBtn'),
            closeBtn: document.querySelector('.maps-close'),
            cancelBtn: document.getElementById('cancelLocationBtn'),
            confirmBtn: document.getElementById('confirmLocationBtn'),
            coordinatesDisplay: document.getElementById('selectedCoordinates'),
            loadingDiv: document.getElementById('mapsLoading'),
            latInput: document.getElementById('latitude'),
            lngInput: document.getElementById('longitude'),
            locationInfoInput: document.getElementById('locationInfo'),
            searchInput: document.getElementById('searchInput')
        };
    }

    // Initialize Google Maps - Called by Google Maps API
    function initMap() {
        console.log('Initializing Google Maps...');
        
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(initializeGoogleMaps, 200);
            });
        } else {
            initializeGoogleMaps();
        }
    }

    function initializeGoogleMaps() {
        const elements = getModalElements();
        
        // Check if required elements exist
        if (!elements.modal) {
            console.warn('Maps modal not found. Maps functionality will be disabled.');
            return;
        }

        // Check if Google Maps API is fully loaded
        if (typeof google === 'undefined' || 
            !google.maps || 
            !google.maps.places || 
            !google.maps.places.SearchBox) {
            console.error('Google Maps API not fully loaded');
            if (elements.loadingDiv) {
                elements.loadingDiv.innerHTML = '<div style="color: red; padding: 20px;"><strong>Error:</strong> Google Maps API not loaded properly<br><small>Please refresh the page</small></div>';
            }
            return;
        }

        try {
            // Default location (Jakarta, Indonesia)
            const defaultLocation = {
                lat: -6.2088,
                lng: 106.8456
            };

            // Create map
            const mapElement = document.getElementById('map');
            if (!mapElement) {
                console.error('Map container element not found');
                return;
            }

            map = new google.maps.Map(mapElement, {
                zoom: 13,
                center: defaultLocation,
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true,
                zoomControl: true,
                mapTypeControlOptions: {
                    style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
                    position: google.maps.ControlPosition.TOP_CENTER
                },
                zoomControlOptions: {
                    position: google.maps.ControlPosition.RIGHT_CENTER
                },
                streetViewControlOptions: {
                    position: google.maps.ControlPosition.RIGHT_CENTER
                }
            });

            // Initialize services
            geocoder = new google.maps.Geocoder();
            placesService = new google.maps.places.PlacesService(map);

            // Initialize search box if search input exists
            if (elements.searchInput) {
                searchBox = new google.maps.places.SearchBox(elements.searchInput);

                // Bias the SearchBox results towards current map's viewport
                map.addListener('bounds_changed', () => {
                    if (searchBox && map.getBounds()) {
                        searchBox.setBounds(map.getBounds());
                    }
                });

                // Listen for the event fired when the user selects a prediction
                searchBox.addListener('places_changed', handlePlacesChanged);

                // Handle search input enter key
                elements.searchInput.addEventListener('keypress', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        performTextSearch(this.value.trim());
                    }
                });

                // Add search button functionality
                const searchButton = document.createElement('button');
                searchButton.innerHTML = '<i class="fas fa-search"></i>';
                searchButton.className = 'maps-search-btn';
                searchButton.type = 'button';
                searchButton.onclick = () => performTextSearch(elements.searchInput.value.trim());
                
                // Style the search button
                searchButton.style.cssText = `
                    position: absolute;
                    right: 10px;
                    top: 50%;
                    transform: translateY(-50%);
                    background: #667eea;
                    color: white;
                    border: none;
                    border-radius: 6px;
                    width: 40px;
                    height: 36px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: background 0.3s ease;
                `;
                
                // Make search container relative for absolute positioning
                const searchContainer = elements.searchInput.parentElement;
                searchContainer.style.position = 'relative';
                searchContainer.appendChild(searchButton);
                
                // Add padding to input to make room for button
                elements.searchInput.style.paddingRight = '55px';
            }

            // Add click listener to map
            map.addListener('click', function(event) {
                placeMarker(event.latLng);
            });

            // Setup modal event listeners
            setupModalEventListeners();

            // Try to get user's current location
            getCurrentLocation();

            // Hide loading
            if (elements.loadingDiv) {
                elements.loadingDiv.style.display = 'none';
            }

            console.log('Google Maps initialized successfully');

        } catch (error) {
            console.error('Error initializing Google Maps:', error);
            if (elements.loadingDiv) {
                elements.loadingDiv.innerHTML = `
                    <div style="color: red; padding: 20px; text-align: center;">
                        <strong>Error initializing maps:</strong><br>
                        ${error.message}<br>
                        <small>Please refresh the page and try again</small>
                    </div>
                `;
            }
        }
    }

    function handlePlacesChanged() {
        const places = searchBox.getPlaces();

        if (places.length == 0) {
            return;
        }

        // Clear out the old marker
        if (marker) {
            marker.setMap(null);
        }

        // For each place, get the location
        const bounds = new google.maps.LatLngBounds();
        places.forEach((place) => {
            if (!place.geometry || !place.geometry.location) {
                console.log("Returned place contains no geometry");
                return;
            }

            // Create marker with animation
            marker = new google.maps.Marker({
                position: place.geometry.location,
                map: map,
                title: place.name,
                draggable: true,
                animation: google.maps.Animation.DROP
            });

            // Update selected coordinates
            selectedLat = place.geometry.location.lat();
            selectedLng = place.geometry.location.lng();
            updateCoordinatesDisplay();
            
            const elements = getModalElements();
            if (elements.confirmBtn) {
                elements.confirmBtn.disabled = false;
            }

            // Add drag listener to marker
            marker.addListener('dragend', function(event) {
                selectedLat = event.latLng.lat();
                selectedLng = event.latLng.lng();
                updateCoordinatesDisplay();
                reverseGeocode(selectedLat, selectedLng);
            });

            // Add click listener to marker for info window
            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <div style="padding: 10px;">
                        <strong>${place.name || 'Lokasi Dipilih '}</strong><br>
                        <small>Lat: ${selectedLat.toFixed(6)}, Lng: ${selectedLng.toFixed(6)}</small><br>
                        <em>Drag untuk menyesuaikan posisi</em>
                    </div>
                `
            });

            marker.addListener('click', function() {
                infoWindow.open(map, marker);
            });

            if (place.geometry.viewport) {
                bounds.union(place.geometry.viewport);
            } else {
                bounds.extend(place.geometry.location);
            }
        });
        
        map.fitBounds(bounds);
        
        // Reverse geocode to get address
        if (selectedLat && selectedLng) {
            reverseGeocode(selectedLat, selectedLng);
        }
    }

    function performTextSearch(query) {
        if (!query || !placesService) return;

        const request = {
            query: query,
            fields: ['name', 'geometry', 'formatted_address']
        };

        placesService.textSearch(request, (results, status) => {
            if (status === google.maps.places.PlacesServiceStatus.OK && results.length > 0) {
                const place = results[0];
                const location = place.geometry.location;

                map.setCenter(location);
                map.setZoom(16);
                placeMarker(location, place.name);
            } else {
                console.log('No results found or search failed:', status);
                // Show user-friendly message
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Lokasi tidak ditemukan. Coba kata kunci yang lebih spesifik.');
                }
            }
        });
    }

    function setupModalEventListeners() {
        const elements = getModalElements();

        // Open modal
        if (elements.openBtn) {
            elements.openBtn.addEventListener('click', function() {
                if (elements.modal) {
                    elements.modal.style.display = 'block';
                    document.body.style.overflow = 'hidden'; // Prevent background scrolling
                    
                    if (elements.loadingDiv) {
                        elements.loadingDiv.style.display = 'block';
                    }

                    // Trigger map resize and load existing coordinates
                    setTimeout(() => {
                        if (map) {
                            google.maps.event.trigger(map, 'resize');
                            
                            // If there are existing coordinates, show them
                            if (elements.latInput && elements.lngInput && 
                                elements.latInput.value && elements.lngInput.value) {
                                const existingLocation = {
                                    lat: parseFloat(elements.latInput.value),
                                    lng: parseFloat(elements.lngInput.value)
                                };
                                
                                if (!isNaN(existingLocation.lat) && !isNaN(existingLocation.lng)) {
                                    map.setCenter(existingLocation);
                                    map.setZoom(16);
                                    placeMarker(existingLocation, 'Current Location');
                                }
                            }
                        }
                        
                        if (elements.loadingDiv) {
                            elements.loadingDiv.style.display = 'none';
                        }

                        // Focus on search input
                        if (elements.searchInput) {
                            elements.searchInput.focus();
                        }
                    }, 500);
                }
            });
        }

        // Close modal
        if (elements.closeBtn) {
            elements.closeBtn.addEventListener('click', function() {
                closeModal();
            });
        }

        // Cancel button
        if (elements.cancelBtn) {
            elements.cancelBtn.addEventListener('click', function() {
                closeModal();
            });
        }

        // Confirm button
        if (elements.confirmBtn) {
            elements.confirmBtn.addEventListener('click', function() {
                if (selectedLat && selectedLng) {
                    const elements = getModalElements();
                    
                    console.log('Setting coordinates:', selectedLat, selectedLng); // Debug log
                    console.log('Input elements found:', elements.latInput, elements.lngInput); // Debug log
                    
                    if (elements.latInput && elements.lngInput) {
                        // Remove readonly temporarily to set values
                        elements.latInput.removeAttribute('readonly');
                        elements.lngInput.removeAttribute('readonly');
                        
                        // Set values with high precision
                        elements.latInput.value = selectedLat.toFixed(8);
                        elements.lngInput.value = selectedLng.toFixed(8);
                        
                        // Add readonly back
                        elements.latInput.setAttribute('readonly', 'readonly');
                        elements.lngInput.setAttribute('readonly', 'readonly');

                        // Trigger change and input events for validation and other listeners
                        elements.latInput.dispatchEvent(new Event('change', { bubbles: true }));
                        elements.lngInput.dispatchEvent(new Event('change', { bubbles: true }));
                        elements.latInput.dispatchEvent(new Event('input', { bubbles: true }));
                        elements.lngInput.dispatchEvent(new Event('input', { bubbles: true }));

                        // Visual feedback
                        elements.latInput.style.backgroundColor = '#d4edda';
                        elements.lngInput.style.backgroundColor = '#d4edda';
                        
                        setTimeout(() => {
                            elements.latInput.style.backgroundColor = '';
                            elements.lngInput.style.backgroundColor = '';
                        }, 2000);
                        
                        console.log('Values set:', elements.latInput.value, elements.lngInput.value); // Debug log
                    }

                    closeModal();

                    // Show success message with coordinates
                    if (typeof toastr !== 'undefined') {
                        toastr.success(`Lokasi berhasil dipilih:<br>Lat: ${selectedLat.toFixed(6)}<br>Lng: ${selectedLng.toFixed(6)}`, 'Koordinat Tersimpan', {
                            timeOut: 5000,
                            extendedTimeOut: 2000
                        });
                    }
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Silakan pilih lokasi terlebih dahulu');
                    } else {
                        alert('Silakan pilih lokasi terlebih dahulu');
                    }
                }
            });
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === elements.modal) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && elements.modal && elements.modal.style.display === 'block') {
                closeModal();
            }
        });
    }

    function closeModal() {
        const elements = getModalElements();
        if (elements.modal) {
            elements.modal.style.display = 'none';
            document.body.style.overflow = ''; // Restore scrolling
        }
        
        // Don't reset selection when closing, so user can reopen and see previous selection
        if (elements.searchInput) {
            elements.searchInput.blur();
        }
    }

    function placeMarker(location, title = 'Selected Location') {
        // Remove existing marker
        if (marker) {
            marker.setMap(null);
        }

        // Create new marker with animation
        marker = new google.maps.Marker({
            position: location,
            map: map,
            draggable: true,
            title: title,
            animation: google.maps.Animation.DROP
        });

        // Update coordinates
        selectedLat = location.lat();
        selectedLng = location.lng();
        updateCoordinatesDisplay();
        
        const elements = getModalElements();
        if (elements.confirmBtn) {
            elements.confirmBtn.disabled = false;
        }

        // Create info window
        const infoWindow = new google.maps.InfoWindow({
            content: `
                <div style="padding: 10px; min-width: 200px;">
                    <strong>${title}</strong><br>
                    <small>Latitude: ${selectedLat.toFixed(8)}</small><br>
                    <small>Longitude: ${selectedLng.toFixed(8)}</small><br>
                    <em style="color: #666;">Drag marker to adjust position</em>
                </div>
            `
        });

        // Show info window initially
        infoWindow.open(map, marker);

        // Add click listener to marker
        marker.addListener('click', function() {
            infoWindow.open(map, marker);
        });

        // Add drag listener
        marker.addListener('dragend', function(event) {
            selectedLat = event.latLng.lat();
            selectedLng = event.latLng.lng();
            updateCoordinatesDisplay();
            
            // Update info window content
            infoWindow.setContent(`
                <div style="padding: 10px; min-width: 200px;">
                    <strong>Updated Lokasi</strong><br>
                    <small>Latitude: ${selectedLat.toFixed(8)}</small><br>
                    <small>Longitude: ${selectedLng.toFixed(8)}</small><br>
                    <em style="color: #666;">Position Diperbaharui</em>
                </div>
            `);
            
            reverseGeocode(selectedLat, selectedLng);
        });

        // Add drag start animation
        marker.addListener('dragstart', function() {
            if (infoWindow) {
                infoWindow.close();
            }
        });

        // Reverse geocode to get address
        reverseGeocode(selectedLat, selectedLng);
    }

    function updateCoordinatesDisplay() {
        const elements = getModalElements();
        if (elements.coordinatesDisplay && selectedLat && selectedLng) {
            elements.coordinatesDisplay.innerHTML = `
                <div style="padding: 10px; background: #f8f9fa; border-radius: 6px; margin: 10px 0;">
                    <strong>Koordinat Terpilih:</strong><br>
                    <span style="font-family: monospace;">
                        Latitude: ${selectedLat.toFixed(8)}<br>
                        Longitude: ${selectedLng.toFixed(8)}
                    </span>
                </div>
            `;
        }
    }

    function reverseGeocode(lat, lng) {
        if (!geocoder) return;

        const latlng = { lat: lat, lng: lng };
        
        geocoder.geocode({ location: latlng }, (results, status) => {
            if (status === 'OK') {
                if (results[0]) {
                    const elements = getModalElements();
                    if (elements.locationInfoInput) {
                        elements.locationInfoInput.value = results[0].formatted_address;
                    }
                    
                    // Update coordinates display with address
                    if (elements.coordinatesDisplay) {
                        elements.coordinatesDisplay.innerHTML = `
                            <div style="padding: 10px; background: #f8f9fa; border-radius: 6px; margin: 10px 0;">
                                <strong>Koordinat Terpilih:</strong><br>
                                <span style="font-family: monospace;">
                                    Latitude: ${lat.toFixed(8)}<br>
                                    Longitude: ${lng.toFixed(8)}
                                </span><br>
                                <small style="color: #666; margin-top: 8px; display: block;">
                                    <strong>Alamat:</strong> ${results[0].formatted_address}
                                </small>
                            </div>
                        `;
                    }
                } else {
                    console.log('No results found for reverse geocoding');
                }
            } else {
                console.log('Geocoder failed due to: ' + status);
            }
        });
    }

    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    
                    if (map) {
                        map.setCenter(userLocation);
                        map.setZoom(15);
                        
                        // Show user location with different icon
                        const userMarker = new google.maps.Marker({
                            position: userLocation,
                            map: map,
                            title: 'Your Location',
                            icon: {
                                url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #4285f4;"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>'
                                ),
                                scaledSize: new google.maps.Size(30, 30),
                                anchor: new google.maps.Point(15, 15)
                            }
                        });
                        
                        const userInfoWindow = new google.maps.InfoWindow({
                            content: `
                                <div style="padding: 8px;">
                                    <strong>Lokasi Anda</strong><br>
                                    <small>Lat: ${userLocation.lat.toFixed(6)}<br>
                                    Lng: ${userLocation.lng.toFixed(6)}</small>
                                </div>
                            `
                        });
                        
                        userMarker.addListener('click', function() {
                            userInfoWindow.open(map, userMarker);
                        });
                    }
                    
                    console.log('User location detected and centered');
                },
                function(error) {
                    console.log('Geolocation error:', error.message);
                    // Don't show error to user, just use default location
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000 // 5 minutes
                }
            );
        }
    }

    // Utility functions for external use
    function getSelectedCoordinates() {
        if (selectedLat && selectedLng) {
            return {
                latitude: selectedLat,
                longitude: selectedLng
            };
        }
        return null;
    }

    function setMapCenter(lat, lng, zoom = 15) {
        if (map && !isNaN(lat) && !isNaN(lng)) {
            const location = { lat: parseFloat(lat), lng: parseFloat(lng) };
            map.setCenter(location);
            map.setZoom(zoom);
            placeMarker(location, 'Set Location');
        }
    }

    function clearMapSelection() {
        if (marker) {
            marker.setMap(null);
            marker = null;
        }
        selectedLat = null;
        selectedLng = null;
        
        const elements = getModalElements();
        if (elements.coordinatesDisplay) {
            elements.coordinatesDisplay.innerHTML = '';
        }
        if (elements.confirmBtn) {
            elements.confirmBtn.disabled = true;
        }
    }

    // Export functions for external access
    window.mapsAPI = {
        getSelectedCoordinates,
        setMapCenter,
        clearMapSelection,
        placeMarker: (lat, lng, title) => {
            if (!isNaN(lat) && !isNaN(lng)) {
                placeMarker({ lat: parseFloat(lat), lng: parseFloat(lng) }, title);
            }
        }
    };
</script>

<!-- Load Google Maps API -->
<script async defer 
    src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initMap">
</script>

<style>
    /* Enhanced Maps Modal Styles */
    .maps-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
    }

    .maps-modal-content {
        background-color: #fefefe;
        margin: 1% auto;
        padding: 0;
        border-radius: 12px;
        width: 95%;
        max-width: 1200px;
        height: 95%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .maps-modal-header {
        padding: 20px 25px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px 12px 0 0;
        min-height: 70px;
    }

    .maps-modal-header h3 {
        margin: 0;
        color: white;
        font-size: 20px;
        font-weight: 600;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .maps-close {
        color: rgba(255, 255, 255, 0.8);
        font-size: 32px;
        font-weight: bold;
        cursor: pointer;
        border: none;
        background: rgba(255, 255, 255, 0.1);
        padding: 5px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .maps-close:hover,
    .maps-close:focus {
        color: white;
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    .maps-search-container {
        padding: 20px 25px;
        border-bottom: 1px solid #eee;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .maps-search-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e1e5e9;
        border-radius: 10px;
        font-size: 16px;
        outline: none;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .maps-search-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .maps-container {
        flex: 1;
        position: relative;
        overflow: hidden;
        min-height: 500px; /* Tinggi minimum yang lebih besar */
    }

    #map {
        width: 100%;
        height: 100%;
        min-height: 500px; /* Pastikan map memiliki tinggi minimum */
    }

    .maps-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        backdrop-filter: blur(10px);
    }

    .maps-loading .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 0 auto 15px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .maps-modal-footer {
        padding: 25px;
        border-top: 1px solid #eee;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 0 0 12px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        min-height: 80px;
    }

    .selected-coordinates {
        color: #495057;
        font-size: 14px;
        font-family: 'SF Mono', 'Monaco', 'Inconsolata', 'Roboto Mono', monospace;
        background: white;
        padding: 12px 18px;
        border-radius: 8px;
        border: 2px solid #e9ecef;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        font-weight: 500;
    }

    .maps-modal-buttons {
        display: flex;
        gap: 12px;
    }

    .maps-btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        transition: all 0.3s ease;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .maps-btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .maps-btn-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .maps-btn-primary:disabled {
        background: #6c757d;
        cursor: not-allowed;
        opacity: 0.6;
        transform: none;
        box-shadow: none;
    }

    .maps-btn-secondary {
        background: #6c757d;
        color: white;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .maps-btn-secondary:hover {
        background: #545b62;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
    }

    /* Enhanced Location Buttons */
    .location-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 15px;
    }

    .get-location-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .get-location-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    }

    .get-location-btn:disabled {
        background: #6c757d;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .open-maps-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
    }

    .open-maps-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(23, 162, 184, 0.4);
    }

    .open-maps-btn i,
    .get-location-btn i {
        font-size: 16px;
    }

    /* Enhanced Location Input Group */
    .location-input-group {
        display: flex;
        gap: 15px;
        align-items: end;
        background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #e1e8f0;
        margin-bottom: 20px;
    }

    .location-input-group .form-group {
        flex: 1;
    }

    .location-input-group input[readonly] {
        background-color: #f8f9fa;
        border: 2px solid #e9ecef;
        color: #495057;
        font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .maps-modal-content {
            width: 98%;
            height: 98%;
            margin: 1% auto;
        }
        
        .maps-container {
            min-height: 450px;
        }
        
        #map {
            min-height: 450px;
        }
    }

    @media (max-width: 768px) {
        .maps-modal-content {
            border-radius: 8px;
        }

        .maps-modal-header {
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
            min-height: 60px;
        }

        .maps-modal-header h3 {
            font-size: 18px;
        }

        .maps-search-container {
            padding: 15px 20px;
        }

        .maps-search-input {
            padding: 12px 16px;
            font-size: 15px;
        }

        .maps-container {
            min-height: 400px;
        }
        
        #map {
            min-height: 400px;
        }

        .maps-modal-footer {
            padding: 20px;
            flex-direction: column;
            align-items: stretch;
            min-height: auto;
        }

        .selected-coordinates {
            text-align: center;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .maps-modal-buttons {
            justify-content: center;
        }

        .maps-btn {
            flex: 1;
            min-width: 120px;
            padding: 10px 20px;
        }

        .location-input-group {
            flex-direction: column;
            align-items: stretch;
            padding: 15px;
        }

        .location-buttons {
            justify-content: center;
            margin-top: 15px;
        }

        .get-location-btn,
        .open-maps-btn {
            flex: 1;
            justify-content: center;
            min-width: 140px;
        }
    }

    @media (max-width: 480px) {
        .maps-modal-content {
            width: 100%;
            height: 100%;
            margin: 0;
            border-radius: 0;
        }

        .maps-modal-header {
            border-radius: 0;
        }

        .maps-container {
            min-height: 350px;
        }
        
        #map {
            min-height: 350px;
        }

        .maps-modal-buttons {
            flex-direction: column;
        }

        .maps-btn {
            width: 100%;
            margin-bottom: 8px;
        }

        .location-buttons {
            flex-direction: column;
        }

        .get-location-btn,
        .open-maps-btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }

    /* Custom Google Maps Controls */
    .gm-style .gm-style-iw-c {
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }

    .gm-style .gm-style-iw-t::after {
        background: linear-gradient(45deg, #fff 50%, transparent 50%);
    }

    /* Map marker animation */
    .maps-marker-bounce {
        animation: bounce 0.6s ease-in-out;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-12px);
        }
        60% {
            transform: translateY(-6px);
        }
    }
</style>
@endpush
