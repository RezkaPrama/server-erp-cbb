@extends('layouts.app')
@section('title')Tambah Akun Perkiraan @endsection
@section('subtitle')Tambah Akun Perkiraan Baru @endsection
@section('menuUtama')Keuangan @endsection
@section('menuItem')Akun Perkiraan @endsection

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
                <div class="card-header mb-10">
                    <h3 class="card-title">Tambah Akun Perkiraan Baru</h3>
                    <div class="card-toolbar">
                        <a href="{{ route('coa.index') }}" class="btn btn-sm btn-light-primary">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="6" y="11" width="13" height="2" rx="1" fill="currentColor">
                                    </rect>
                                    <path
                                        d="M8.56569 11.4343L12.75 7.25C13.1642 6.83579 13.1642 6.16421 12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75L5.70711 11.2929C5.31658 11.6834 5.31658 12.3166 5.70711 12.7071L11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25C13.1642 17.8358 13.1642 17.1642 12.75 16.75L8.56569 12.5657C8.25327 12.2533 8.25327 11.7467 8.56569 11.4343Z"
                                        fill="currentColor"></path>
                                </svg>
                            </span>Kembali
                        </a>
                    </div>
                </div>

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <form action="{{ route('coa.store') }}" method="POST" id="coa-form">
                        @csrf
                        <div class="row mb-6">
                            <div class="col-md-6">
                                {{-- <div class="card bg-light mb-6"> --}}
                                    <div class="card mb-6">
                                        <div class="card-body">
                                            <h4 class="mb-10">Informasi Akun</h4>

                                            {{-- <div class="input-group mb-10">
                                                <label class="form-label required">Kategori Akun</label>
                                                <div class="input-group">
                                                    <select name="id_coa_category" id="id_coa_category"
                                                        class="form-select form-select-solid @error('id_coa_category') is-invalid @enderror"
                                                        data-control="select2" data-placeholder="Pilih Kategori">
                                                        <option value="">Pilih Kategori</option>
                                                        @foreach($categories as $category)
                                                        <option value="{{ $category->id_coa_category }}">{{
                                                            $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-toggle="modal" data-bs-target="#kt_modal_add_category">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                @error('id_coa_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div> --}}

                                            <div class="form-group mb-5">
                                                <label for="id_coa_category">Kategori Akun :</label>
                                                <div class="row">
                                                    <div class="col-lg-10">
                                                        {{-- <select id="id_coa_category"
                                                            class="form-select @error('id_coa_category') is-invalid @enderror"
                                                            data-placeholder="Pilih Type Mesin" name="id_coa_category">
                                                            <option value="">Pilih Kategori...</option>
                                                            @foreach($categories as $category)
                                                            <option value="{{ $category->id_coa_category }}">{{
                                                                $category->name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <select class="form-select form-select-solid" data-control="select2" name="id_coa_category" id="id_coa_category" required>
                                                            <option value="">Pilih Kategori...</option>
                                                            @foreach($categories as $category)
                                                            <option value="{{ $category->id_coa_category }}">{{
                                                                $category->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('id_coa_category')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#kt_modal_add_category">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Parent Akun -->
                                            {{-- <div class="input-group mb-10">
                                                <label class="form-label">Parent Akun</label>
                                                <select name="parent_id" id="parent_id"
                                                    class="form-select form-select-solid @error('parent_id') is-invalid @enderror"
                                                    data-control="select2"
                                                    data-placeholder="Pilih Parent Akun (opsional)">
                                                    <option value="">-- Tidak Ada Parent --</option>
                                                    @foreach($parents as $parent)
                                                    <option value="{{ $parent->id_coa }}">{{ $parent->code }} - {{
                                                        $parent->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('parent_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div> --}}

                                            <!-- Parent Akun -->
                                            <div class="input-group mb-10">
                                                <label class="form-label">Parent Akun</label>
                                                <div class="row">
                                                    <div class="col-lg-10">
                                                        <select name="parent_id" id="parent_id"
                                                            class="form-select form-select-solid @error('parent_id') is-invalid @enderror"
                                                            data-control="select2"
                                                            data-placeholder="Pilih Parent Akun (opsional)">
                                                            <option value="">-- Tidak Ada Parent --</option>
                                                            @foreach($parents as $parent)
                                                            <option value="{{ $parent->id_coa }}">{{ $parent->code }} - {{ $parent->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('parent_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <button type="button" class="btn btn-secondary" id="add_parent_btn"
                                                            data-bs-toggle="modal" data-bs-target="#kt_modal_add_parent">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Kode Akun -->
                                            <div class="input-group mb-10">
                                                <label class="form-label required">Kode Akun</label>
                                                <div class="input-group">
                                                    <input type="text" name="code" id="code"
                                                        class="form-control form-control-solid @error('code') is-invalid @enderror"
                                                        placeholder="Masukkan kode akun" value="{{ old('code') }}">
                                                    <button type="button" id="generate-code"
                                                        class="btn btn-secondary">Generate</button>
                                                </div>
                                                @error('code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Kode akun harus unik dan sesuai dengan format
                                                    yang ditentukan.</div>
                                            </div>

                                            <!-- Nama Akun -->
                                            <div class="input-group mb-10">
                                                <label class="form-label required">Nama Akun</label>
                                                <input type="text" name="name"
                                                    class="form-control form-control-solid @error('name') is-invalid @enderror"
                                                    placeholder="Masukkan nama akun" value="{{ old('name') }}">
                                                @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    {{-- <div class="card bg-light mb-6"> --}}
                                        <div class="card mb-6">
                                            <div class="card-body">
                                                <h4 class="mb-4">Detail Akun</h4>

                                                <!-- Saldo Normal -->
                                                <div class="mb-4">
                                                    <label class="form-label required">Saldo Normal</label>
                                                    <div class="d-flex">
                                                        <div class="form-check form-check-custom form-check-solid me-5">
                                                            <input class="form-check-input" type="radio"
                                                                name="normal_balance" value="Debit" {{
                                                                old('normal_balance')=='Debit' ? 'checked' : '' }}
                                                                id="normal_balance_debit">
                                                            <label class="form-check-label"
                                                                for="normal_balance_debit">Debit</label>
                                                        </div>
                                                        <div class="form-check form-check-custom form-check-solid">
                                                            <input class="form-check-input" type="radio"
                                                                name="normal_balance" value="Kredit" {{
                                                                old('normal_balance')=='Kredit' ? 'checked' : '' }}
                                                                id="normal_balance_kredit">
                                                            <label class="form-check-label"
                                                                for="normal_balance_kredit">Kredit</label>
                                                        </div>
                                                    </div>
                                                    @error('normal_balance')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Saldo Awal -->
                                                <div class="mb-4">
                                                    <label class="form-label">Saldo Awal</label>
                                                    <input type="text" name="balance"
                                                        class="form-control form-control-solid @error('balance') is-invalid @enderror"
                                                        placeholder="0.00" value="{{ old('balance', '0.00') }}"
                                                        id="balance">
                                                    @error('balance')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">Masukkan saldo awal jika ada. Gunakan format
                                                        angka tanpa pemisah ribuan (contoh: 1000000.00).</div>
                                                </div>

                                                <!-- Status -->
                                                <div class="mb-4">
                                                    <label class="form-label required">Status</label>
                                                    <select name="status"
                                                        class="form-select form-select-solid @error('status') is-invalid @enderror">
                                                        <option value="Aktif" {{ old('status')=='Aktif' ? 'selected'
                                                            : '' }}>Aktif</option>
                                                        <option value="Draft" {{ old('status')=='Draft' ? 'selected'
                                                            : '' }}>Draft</option>
                                                    </select>
                                                    @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- Deskripsi -->
                                                <div class="mb-4">
                                                    <label class="form-label">Deskripsi</label>
                                                    <textarea name="description"
                                                        class="form-control form-control-solid @error('description') is-invalid @enderror"
                                                        rows="3"
                                                        placeholder="Masukkan deskripsi akun (opsional)">{{ old('description') }}</textarea>
                                                    @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="reset" class="btn btn-light me-3">Reset</button>
                                    <button type="submit" class="btn btn-primary">
                                        <span class="indicator-label">Simpan</span>
                                        <span class="indicator-progress">Menyimpan...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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

<!-- Modal Tambah Kategori -->
<div class="modal fade" tabindex="-1" id="kt_modal_add_category">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori Akun</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="svg-icon svg-icon-2x">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                transform="rotate(-45 6 17.3137)" fill="currentColor"></rect>
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                fill="currentColor"></rect>
                        </svg>
                    </span>
                </div>
            </div>

            <form id="kt_modal_add_category_form" class="form">
                <div class="modal-body">
                    <div class="mb-10">
                        <label class="form-label required">Nama Kategori</label>
                        <input type="text" id="category_name" class="form-control form-control-solid"
                            placeholder="Masukkan nama kategori" required>
                    </div>
                    <div class="mb-10">
                        <label class="form-label">Deskripsi</label>
                        <textarea id="category_description" class="form-control form-control-solid" rows="3"
                            placeholder="Masukkan deskripsi kategori (opsional)"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="kt_modal_add_category_submit" class="btn btn-primary">
                        <span class="indicator-label">Simpan</span>
                        <span class="indicator-progress">Menyimpan...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Parent Akun -->
<div class="modal fade" tabindex="-1" id="kt_modal_add_parent">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Parent Akun</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="svg-icon svg-icon-2x">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                transform="rotate(-45 6 17.3137)" fill="currentColor"></rect>
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                fill="currentColor"></rect>
                        </svg>
                    </span>
                </div>
            </div>

            <form id="kt_modal_add_parent_form" class="form">
                <div class="modal-body">
                    <div class="mb-10">
                        <label class="form-label required">Nama Akun</label>
                        <input type="text" id="parent_name" class="form-control form-control-solid"
                            placeholder="Masukkan nama parent akun" required>
                    </div>
                    <div class="mb-10">
                        <label class="form-label required">Kode Akun</label>
                        <div class="input-group">
                            <input type="text" id="parent_code" class="form-control form-control-solid" 
                                placeholder="Kode akun" required>
                            <button type="button" id="generate-parent-code" class="btn btn-secondary">Generate</button>
                        </div>
                        <div class="form-text">Kode akan otomatis dibuat berdasarkan kategori yang dipilih</div>
                    </div>
                    <div class="mb-10">
                        <label class="form-label required">Saldo Normal</label>
                        <div class="d-flex">
                            <div class="form-check form-check-custom form-check-solid me-5">
                                <input class="form-check-input" type="radio" name="parent_normal_balance" 
                                    value="Debit" checked id="parent_normal_balance_debit">
                                <label class="form-check-label" for="parent_normal_balance_debit">Debit</label>
                            </div>
                            <div class="form-check form-check-custom form-check-solid">
                                <input class="form-check-input" type="radio" name="parent_normal_balance" 
                                    value="Kredit" id="parent_normal_balance_kredit">
                                <label class="form-check-label" for="parent_normal_balance_kredit">Kredit</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="kt_modal_add_parent_submit" class="btn btn-primary">
                        <span class="indicator-label">Simpan</span>
                        <span class="indicator-progress">Menyimpan...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // URL constants
        const getParentUrl = "{{ route('coa.get-parents-by-category') }}";
        const generateCodeUrl = "{{ route('coa.generate-code') }}";
        const storeAjaxUrl = "{{ route('coa.category.store-ajax') }}";
        const checkCodeUrl = "{{ route('coa.check-code') }}";
        const generateParentCodeUrl = "{{ route('coa.generate-parent-code') }}";
        const storeParentAjaxUrl = "{{ route('coa.parent.store-ajax') }}";
        
        // Initialize Select2
        $('#id_coa_category, #parent_id').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        // Load parent data when category changes
        $('#id_coa_category').on('change', function() {
            const categoryId = $(this).val();
            if (categoryId) {
                loadParentAccounts(categoryId);
                // Juga generate kode saat kategori berubah
                generateCode();
            } else {
                // Reset parent dropdown jika kategori kosong
                $('#parent_id').empty().append('<option value="">-- Tidak Ada Parent --</option>').trigger('change');
                $('#code').val('');
            }
        });

         // Parent Account Modal Functions
         $('#add_parent_btn').on('click', function() {
            // Pre-populate with current category
            const categoryId = $('#id_coa_category').val();
            if (!categoryId) {
                toastr.error('Silahkan pilih kategori terlebih dahulu');
                return false;
            }
            
            // Clear modal form
            $('#parent_name').val('');
            $('#parent_code').val('');
            $('#parent_normal_balance_debit').prop('checked', true);
            
            // Generate parent code
            generateParentCode(categoryId);
        });
        
        // Generate parent code button
        $('#generate-parent-code').on('click', function() {
            const categoryId = $('#id_coa_category').val();
            if (categoryId) {
                generateParentCode(categoryId);
            } else {
                toastr.error('Silahkan pilih kategori terlebih dahulu');
            }
        });
        
        // Function to generate parent code
        function generateParentCode(categoryId) {
            $.ajax({
                url: generateParentCodeUrl,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    category_id: categoryId
                },
                success: function(response) {
                    if (response.success) {
                        $('#parent_code').val(response.code);
                    } else {
                        toastr.error(response.message || 'Gagal generate kode parent');
                    }
                },
                error: function(xhr) {
                    console.error("Error generating parent code:", xhr);
                    toastr.error('Terjadi kesalahan saat generate kode parent');
                }
            });
        }
        
        // Check if code exists when typing
        $('#parent_code').on('change', function() {
            const code = $(this).val();
            if (code) {
                checkCodeExists(code);
            }
        });
        
        // Function to check if code exists
        function checkCodeExists(code) {
            $.ajax({
                url: checkCodeUrl,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    code: code
                },
                success: function(response) {
                    if (response.exists) {
                        toastr.error('Kode ' + code + ' sudah digunakan. Silahkan gunakan kode lain.');
                        $('#parent_code').addClass('is-invalid');
                    } else {
                        $('#parent_code').removeClass('is-invalid');
                    }
                },
                error: function(xhr) {
                    console.error("Error checking code:", xhr);
                }
            });
        }
        
        // Save parent account
        $('#kt_modal_add_parent_submit').on('click', function() {
            const button = $(this);
            const form = $('#kt_modal_add_parent_form');
            const parentName = $('#parent_name').val();
            const parentCode = $('#parent_code').val();
            const parentNormalBalance = $('input[name="parent_normal_balance"]:checked').val();
            const categoryId = $('#id_coa_category').val();
            
            // Validate inputs
            if (!parentName.trim()) {
                toastr.error('Nama parent akun harus diisi');
                return;
            }
            
            if (!parentCode.trim()) {
                toastr.error('Kode parent akun harus diisi');
                return;
            }
            
            if (!categoryId) {
                toastr.error('Kategori harus dipilih terlebih dahulu');
                return;
            }
            
            // Disable button and show loading state
            button.attr('data-kt-indicator', 'on');
            button.prop('disabled', true);
            
            // First check if code exists
            $.ajax({
                url: checkCodeUrl,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    code: parentCode
                },
                success: function(response) {
                    if (response.exists) {
                        toastr.error('Kode ' + parentCode + ' sudah digunakan. Silahkan gunakan kode lain.');
                        button.removeAttr('data-kt-indicator');
                        button.prop('disabled', false);
                    } else {
                        // If code doesn't exist, proceed with saving
                        saveParentAccount();
                    }
                },
                error: function(xhr) {
                    console.error("Error checking code:", xhr);
                    button.removeAttr('data-kt-indicator');
                    button.prop('disabled', false);
                    toastr.error('Terjadi kesalahan saat memeriksa kode');
                }
            });
            
            // Function to save parent account
            function saveParentAccount() {
                $.ajax({
                    url: storeParentAjaxUrl,
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id_coa_category: categoryId,
                        name: parentName,
                        code: parentCode,
                        normal_balance: parentNormalBalance
                    },
                    success: function(response) {
                        if (response.success) {
                            // Add parent to dropdown and select it
                            const newOption = new Option(
                                response.parent.code + ' - ' + response.parent.name, 
                                response.parent.id_coa, 
                                true, 
                                true
                            );
                            $('#parent_id').append(newOption).trigger('change');
                            
                            // Close modal and show success message
                            $('#kt_modal_add_parent').modal('hide');
                            toastr.success(response.message || 'Parent akun berhasil ditambahkan');
                            
                            // Generate code for the main form again
                            generateCode();
                        } else {
                            toastr.error(response.message || 'Gagal menambahkan parent akun');
                        }
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON?.errors || {};
                        let errorMessage = 'Terjadi kesalahan saat menyimpan parent akun';
                        
                        if (errors.code) {
                            errorMessage = errors.code[0];
                        } else if (errors.name) {
                            errorMessage = errors.name[0];
                        }
                        
                        toastr.error(errorMessage);
                    },
                    complete: function() {
                        // Reset button state
                        button.removeAttr('data-kt-indicator');
                        button.prop('disabled', false);
                    }
                });
            }
        });

        // Function to load parent accounts based on category
        function loadParentAccounts(categoryId) {
            $.ajax({
                url: getParentUrl,
                type: 'GET',
                data: {
                    category_id: categoryId
                },
                success: function(response) {
                    
                    // Reset dan isi ulang dropdown parent
                    const parentSelect = $('#parent_id');
                    parentSelect.empty();
                    parentSelect.append('<option value="">-- Tidak Ada Parent --</option>');

                    if (response.success && response.parents && response.parents.length > 0) {
                        $.each(response.parents, function(index, parent) {
                            parentSelect.append(new Option(parent.code + ' - ' + parent.name, parent.id_coa));
                        });
                    }

                    parentSelect.trigger('change');
                },
                error: function(xhr) {
                    console.error("Error loading parent accounts:", xhr);
                    toastr.error('Gagal memuat data parent akun');
                }
            });
        }

        // Initialize Cleave for currency formatting
        new Cleave('#balance', {
            numeral: true,
            numeralThousandsGroupStyle: 'thousand',
            numeralDecimalMark: ',',
            delimiter: '.'
        });

        // When parent changes, also generate code
        $('#parent_id').on('change', function() {
            generateCode();
        });

        // Button to manually generate code
        $('#generate-code').on('click', function() {
            generateCode();
        });

        // Function to generate code based on category and parent
        function generateCode() {
            const categoryId = $('#id_coa_category').val();
            const parentId = $('#parent_id').val();

            if (!categoryId) {
                return;
            }

            $.ajax({
                url: generateCodeUrl,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    category_id: categoryId,
                    parent_id: parentId
                },
                success: function(response) {
                    console.log(response);
                    
                    if (response.success) {
                        $('#code').val(response.code);
                    } else {
                        console.error("Error generating code:", response.message);
                        toastr.error(response.message || 'Gagal generate kode');
                    }
                },
                error: function(xhr) {
                    console.error("AJAX error generating code:", xhr);
                    toastr.error('Terjadi kesalahan saat generate kode');
                }
            });
        }

        // Form validation
        const form = document.getElementById('coa-form');

        form.addEventListener('submit', function(e) {
            let isValid = true;

            // Validate category
            if (!$('#id_coa_category').val()) {
                toastr.error('Kategori akun harus dipilih');
                isValid = false;
            }

            // Validate code
            if (!$('#code').val()) {
                toastr.error('Kode akun harus diisi');
                isValid = false;
            }

            // Validate name
            if ($('input[name="name"]').val().trim() === '') {
                toastr.error('Nama akun harus diisi');
                isValid = false;
            }

            // Validate normal balance
            if (!$('input[name="normal_balance"]:checked').val()) {
                toastr.error('Saldo normal harus dipilih');
                isValid = false;
            }

            // If form is invalid, prevent submission
            if (!isValid) {
                e.preventDefault();
                return false;
            }

            // Show loading indicator
            const submitButton = form.querySelector('[type="submit"]');
            submitButton.setAttribute('data-kt-indicator', 'on');
            submitButton.disabled = true;

            // Continue with form submission
            return true;
        });
    });

     // Tambahkan kode untuk modal kategori
     $('#kt_modal_add_category_submit').on('click', function() {
        const button = $(this);
        const form = $('#kt_modal_add_category_form');
        const categoryName = $('#category_name').val();
        const categoryDescription = $('#category_description').val();

        if (!categoryName.trim()) {
            toastr.error('Nama kategori harus diisi');
            return;
        }

        // Disable button and show loading state
        button.attr('data-kt-indicator', 'on');
        button.prop('disabled', true);

        // AJAX request to save category
        $.ajax({
            url: storeAjax
            , type: 'POST'
            , data: {
                _token: "{{ csrf_token() }}"
                , name: categoryName
                , description: categoryDescription
            }
            , success: function(response) {
                if (response.success) {
                    // Add option to select
                    const newOption = new Option(response.category.name, response.category.id_coa_category, true, true);
                    $('#id_coa_category').append(newOption).trigger('change');

                    // Reset modal form
                    form[0].reset();

                    // Close modal
                    $('#kt_modal_add_category').modal('hide');

                    // Show success message
                    toastr.success(response.message || 'Kategori berhasil ditambahkan');
                } else {
                    toastr.error(response.message || 'Gagal menambahkan kategori');
                }
            }
            , error: function(xhr) {
                const errors = xhr.responseJSON?.errors || {};
                let errorMessage = 'Terjadi kesalahan saat menyimpan kategori';

                if (errors.name) {
                    errorMessage = errors.name[0];
                }

                toastr.error(errorMessage);
            }
            , complete: function() {
                // Reset button state
                button.removeAttr('data-kt-indicator');
                button.prop('disabled', false);
            }
        });
    });
</script>
@endpush