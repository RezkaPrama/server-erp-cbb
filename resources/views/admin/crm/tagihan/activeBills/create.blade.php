@extends('layouts.app')
@section('title')Penagihan @endsection
@section('subtitle')Tambah Tagihan Aktif @endsection
@section('menuUtama')Crm @endsection
@section('menuItem')Penagihan @endsection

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

    .calculated-field {
        background-color: #e9ecef;
        font-weight: bold;
        color: #495057;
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
            <form id="kt_modal_add_customer_form" action="{{ route('activeBills.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-2 shadow-lg">
                                <div class="card-header">
                                    <h3 class="card-title">Form Tambah Tagihan</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-success">Aktif</span>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <!-- Regional Select -->
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label class="required fs-6 fw-bold mb-2">Regional</label>
                                                <select class="form-select" data-control="select2" name="regional" id="regional" required>
                                                    <option value="">Pilih Regional...</option>
                                                    <option value="TIMUR" {{ old('regional') == 'TIMUR' ? 'selected' : '' }}>TIMUR</option>
                                                    <option value="TENGAH" {{ old('regional') == 'TENGAH' ? 'selected' : '' }}>TENGAH</option>
                                                    <option value="BARAT" {{ old('regional') == 'BARAT' ? 'selected' : '' }}>BARAT</option>
                                                    <option value="PUSAT" {{ old('regional') == 'PUSAT' ? 'selected' : '' }}>PUSAT</option>
                                                </select>
                                                @error('regional')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>  

                                        <!-- Cabang Select - Will be populated based on Regional -->
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label class="required fs-6 fw-bold mb-2">Cabang</label>
                                                <select class="form-select" data-control="select2" name="cabang" id="cabang" required disabled>
                                                    <option value="">Pilih Cabang...</option>
                                                </select>
                                                <small class="text-muted">Pilih regional terlebih dahulu</small>
                                                @error('cabang')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Rayon Select - Will be populated based on Cabang -->
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label class="required fs-6 fw-bold mb-2">Rayon</label>
                                                <select class="form-select" data-control="select2" name="rayon" id="rayon" required disabled>
                                                    <option value="">Pilih Rayon...</option>
                                                </select>
                                                <small class="text-muted">Pilih cabang terlebih dahulu</small>
                                                @error('rayon')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modified PIC Penagihan Section -->
                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <!-- Jenis PIC Penagihan -->
                                            <div class="form-group">
                                                <label class="required fs-6 fw-bold mb-2">Jenis PIC Penagihan</label>
                                                <select class="form-select" data-control="select2" name="jenis_pic_penagihan" id="jenis_pic_penagihan" required>
                                                    <option value="">Pilih Jenis PIC...</option>
                                                    <option value="ASUP" {{ old('jenis_pic_penagihan') == 'ASUP' ? 'selected' : '' }}>ASUP</option>
                                                    <option value="SALES" {{ old('jenis_pic_penagihan') == 'SALES' ? 'selected' : '' }}>SALES</option>
                                                </select>
                                            </div>

                                            <!-- PIC Penagihan User -->
                                            <div class="form-group mt-4">
                                                <label class="required fs-6 fw-bold mb-2">PIC Penagihan</label>
                                                <select class="form-select" data-control="select2" name="pic_penagihan" id="pic_penagihan" required disabled>
                                                    <option value="">Pilih PIC Penagihan...</option>
                                                </select>
                                                <small class="text-muted">Pilih jenis PIC terlebih dahulu</small>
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
                                <h3 class="card-title">Informasi Pengiriman</h3>
                            </div>
                            <div class="card-body">

                                <!-- Modified: Simplified delivery info -->
                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label class="required fs-6 fw-bold mb-2">Tanggal Sampai di Toko</label>
                                            <input type="date" class="form-control" placeholder="Tanggal" name="tanggal_sampai_di_toko" id="tanggal_sampai_di_toko" value="{{ old('tanggal_sampai_di_toko', date('Y-m-d')) }}" required />
                                        </div>
                                    </div>
                                    <!-- Hidden fields for auto-generated month and year -->
                                    <input type="hidden" name="bulan_sampai_di_toko" id="bulan_sampai_di_toko" />
                                    <input type="hidden" name="tahun_sampai_di_toko" id="tahun_sampai_di_toko" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card shadow-lg">
                            <div class="card-header">
                                <h3 class="card-title">Informasi Transaksi</h3>
                            </div>
                            <div class="card-body">

                                <!-- Purchase Header -->
                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label class="required fs-6 fw-bold mb-2">Jenis Transaksi</label>
                                            <select class="form-select form-select-solid" data-control="select2" name="jenis_transaksi" id="jenis_transaksi">
                                                <option value="">Pilih Jenis Transaksi...</option>
                                                <option value="PUTUS">PUTUS</option>
                                                <option value="RETURNABLE">RETURNABLE</option>
                                                <option value="KONSINYASI">KONSINYASI</option>
                                                {{-- <option value="COUNTER">COUNTER</option>
                                                <option value="COUNTER NON SPG">COUNTER NON SPG</option> --}}
                                            </select>
                                        </div>
                                    </div>

                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label class="required fs-6 fw-bold mb-2" for="id_cust">Pelanggan</label>
                                            <select class="form-select" data-control="select2" name="id_cust" id="id_cust" required>
                                                <option value="">Pilih Pelanggan...</option>
                                                @foreach ($customer as $item)
                                                <option value="{{ $item->idcust }}">{{ $item->idcust }} - {{ $item->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group" style="display: none;">
                                            <label class="required fs-6 fw-bold mb-2">Kode Pelanggan</label>
                                            <input type="text" class="form-control" placeholder="Kode Pelanggan" name="kode_pelanggan" id="kode_pelanggan" value="{{ old('kode_pelanggan') }}" required />
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label class="required fs-6 fw-bold mb-2">Nama Pelanggan</label>
                                            <input type="text" class="form-control" placeholder="Nama Pelanggan" name="nama_pelanggan" id="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required />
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
                                <h3 class="card-title">Informasi Faktur</h3>
                            </div>
                            <div class="card-body">

                                <div class="mb-7">
                                    <h3 class="fw-bolder text-dark mb-5">Informasi Faktur</h3>
                                    <div class="row g-9 mb-7">
                                        <!-- Modified: DateTime for invoice date -->
                                        <div class="form-group">
                                            <label class="required fs-6 fw-bold mb-2">Tanggal Faktur</label>
                                            <input type="date" class="form-control" placeholder="Tanggal Faktur" name="tanggal_faktur" id="tanggal_faktur" value="{{ old('tanggal_faktur', date('Y-m-d')) }}" required />
                                        </div>
                                        <!-- Hidden fields for auto-generated month and year -->
                                        <input type="hidden" name="bulan_faktur" id="bulan_faktur" />
                                        <input type="hidden" name="tahun_faktur" id="tahun_faktur" />
                                        
                                        <div class="col-md-4 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">No. Faktur</label>
                                            <input type="text" class="form-control" placeholder="No. Faktur" name="no_faktur" value="{{ old('no_faktur') }}" required />
                                        </div>
                                    </div>
                                    
                                    <!-- Modified: New fields for Total Brutto, Diskon1, Diskon2, and calculated Netto -->
                                    <div class="row g-9 mb-7">
                                        <div class="col-md-3 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">Total Brutto</label>
                                            <input type="number" step="0.01" class="form-control" placeholder="Total Brutto" name="total_brutto" id="total_brutto" value="{{ old('total_brutto', 0) }}" required />
                                        </div>
                                        <div class="col-md-3 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">Diskon 1</label>
                                            <input type="number" step="0.01" class="form-control" placeholder="Diskon 1" name="diskon1" id="diskon1" value="{{ old('diskon1', 0) }}" required />
                                        </div>
                                        <div class="col-md-3 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">Diskon 2</label>
                                            <input type="number" step="0.01" class="form-control" placeholder="Diskon 2" name="diskon2" id="diskon2" value="{{ old('diskon2', 0) }}" required />
                                        </div>
                                        <div class="col-md-3 fv-row">
                                            <label class="fs-6 fw-bold mb-2 text-success">Total Netto (Auto)</label>
                                            <input type="text" class="form-control calculated-field" placeholder="0.00" id="total_netto" readonly />
                                            <small class="text-muted">Brutto - Diskon1 - Diskon2</small>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-9 mb-7">
                                        <div class="col-md-6 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">TOP (Hari)</label>
                                            <input type="number" class="form-control" placeholder="TOP" name="top" id="top" value="{{ old('top', 0) }}" required />
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2 text-success">Due Date (Auto)</label>
                                            <input type="text" class="form-control calculated-field" placeholder="Tanggal Sampai + TOP" id="due_date_display" readonly />
                                            <small class="text-muted">Tanggal Sampai di Toko + TOP (hari)</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-dotted separator-content border-dark my-15"><span class="h5">Status Faktur</span></div>

                                <div class="mb-7">
                                    <div class="row g-9 mb-7">
                                        <div class="col-md-6 fv-row">
                                            <label class="required fs-6 fw-bold mb-2">Penanggung jawab Faktur</label>
                                            <select class="form-select form-select-solid" name="status_faktur" required>
                                                <option value="">Pilih Status Faktur</option>
                                                <option value="ASUP">ASUP</option>
                                                <option value="CABANG">CABANG</option>
                                                <option value="PUSAT">PUSAT</option>
                                                <option value="SALES">SALES</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 fv-row">
                                            <label class="fs-6 fw-bold mb-2">Keterangan</label>
                                            <textarea class="form-control" placeholder="Keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="reset" class="btn btn-light me-3" data-kt-customers-modal-action="cancel">Batal</button>
                                    <button type="submit" class="btn btn-primary" data-kt-customers-modal-action="submit">
                                        <span class="indicator-label">Simpan</span>
                                        <span class="indicator-progress">Mohon tunggu...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
    const getBranchesUrl = "{{ route('admin.branches.byRegional') }}";
    const getRayonsUrl = "{{ route('admin.rayons.byBranch') }}";
    const getCustomer = "{{ route('admin.customers.get') }}";
    const getUser = "{{ route('users.getPicPenagihan') }}";
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Define API endpoints
        const getBranchesUrl = "{{ route('admin.branches.byRegional') }}";
        const getRayonsUrl = "{{ route('admin.rayons.byBranch') }}";
        
        // Initialize selects
        const regionalSelect = $('#regional');
        const cabangSelect = $('#cabang');
        const rayonSelect = $('#rayon');

        // Initialize all selects as disabled except regional
        cabangSelect.prop('disabled', true);
        rayonSelect.prop('disabled', true);

        // Regional change handler
        regionalSelect.on('change', function() {
            const selectedRegional = $(this).val();
            
            console.log('Regional selected:', selectedRegional);
            
            // Reset dependent selects
            cabangSelect.empty().append('<option value="">Pilih Cabang...</option>');
            rayonSelect.empty().append('<option value="">Pilih Rayon...</option>');
            
            // Reset PIC Penagihan if ASUP was selected (since it depends on rayon)
            const jenisPic = $('#jenis_pic_penagihan').val();
            if (jenisPic === 'ASUP') {
                $('#pic_penagihan').empty().append('<option value="">Pilih PIC Penagihan...</option>');
            }
            
            if (selectedRegional) {
                // Enable cabang select and show loading
                cabangSelect.prop('disabled', false);
                cabangSelect.empty().append('<option value="">Loading...</option>');
                
                // Disable rayon select
                rayonSelect.prop('disabled', true);
                
                // Get branches for selected regional
                $.ajax({
                    url: getBranchesUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    data: {
                        regional: selectedRegional
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Branches response:', response);
                        
                        // Clear loading state
                        cabangSelect.empty().append('<option value="">Pilih Cabang...</option>');
                        
                        if (response.success && response.data && response.data.length > 0) {
                            // Add branches to select
                            $.each(response.data, function(index, branch) {
                                const branchText = branch.code ? 
                                    `${branch.name} (${branch.code})` : 
                                    branch.name;
                                cabangSelect.append(`<option value="${branch.id_branch}">${branchText}</option>`);
                            });
                            
                            console.log('Added', response.data.length, 'branches');
                            
                            // Show success notification
                            showNotification(`${response.data.length} cabang ditemukan untuk regional ${selectedRegional}`, 'info');
                            
                        } else {
                            cabangSelect.append('<option value="" disabled>Tidak ada cabang tersedia</option>');
                            showNotification('Tidak ada cabang untuk regional yang dipilih', 'warning');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading branches:', xhr.responseText);
                        
                        cabangSelect.empty().append('<option value="">Error loading data</option>');
                        
                        let errorMessage = 'Gagal mengambil data cabang';
                        if (xhr.status === 404) {
                            errorMessage = 'Route tidak ditemukan untuk mengambil data cabang';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error saat mengambil data cabang';
                        }
                        
                        showNotification(errorMessage, 'error');
                    }
                });
            } else {
                // Disable both cabang and rayon if no regional selected
                cabangSelect.prop('disabled', true);
                rayonSelect.prop('disabled', true);
            }
            
            // Trigger select2 refresh
            cabangSelect.select2('destroy').select2({
                placeholder: 'Pilih Cabang...',
                allowClear: true
            });
        });

        // Cabang change handler
        cabangSelect.on('change', function() {
            const selectedBranch = $(this).val();
            
            console.log('Branch selected:', selectedBranch);
            
            // Reset rayon select
            rayonSelect.empty().append('<option value="">Pilih Rayon...</option>');
            
            // Reset PIC Penagihan if ASUP was selected
            const jenisPic = $('#jenis_pic_penagihan').val();
            if (jenisPic === 'ASUP') {
                $('#pic_penagihan').empty().append('<option value="">Pilih PIC Penagihan...</option>');
            }
            
            if (selectedBranch) {
                // Enable rayon select and show loading
                rayonSelect.prop('disabled', false);
                rayonSelect.empty().append('<option value="">Loading...</option>');
                
                // Get rayons for selected branch
                $.ajax({
                    url: getRayonsUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json'
                    },
                    data: {
                        id_branch: selectedBranch
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Rayons response:', response);
                        
                        // Clear loading state
                        rayonSelect.empty().append('<option value="">Pilih Rayon...</option>');
                        
                        if (response.success && response.data && response.data.length > 0) {
                            // Add rayons to select
                            $.each(response.data, function(index, rayon) {
                                rayonSelect.append(`<option value="${rayon.name}">${rayon.name}</option>`);
                            });
                            
                            console.log('Added', response.data.length, 'rayons');
                            
                            // Show success notification
                            showNotification(`${response.data.length} rayon ditemukan`, 'info');
                            
                        } else {
                            rayonSelect.append('<option value="" disabled>Tidak ada rayon tersedia</option>');
                            showNotification('Tidak ada rayon untuk cabang yang dipilih', 'warning');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading rayons:', xhr.responseText);
                        
                        rayonSelect.empty().append('<option value="">Error loading data</option>');
                        
                        let errorMessage = 'Gagal mengambil data rayon';
                        if (xhr.status === 404) {
                            errorMessage = 'Route tidak ditemukan untuk mengambil data rayon';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error saat mengambil data rayon';
                        }
                        
                        showNotification(errorMessage, 'error');
                    }
                });
            } else {
                // Disable rayon if no branch selected
                rayonSelect.prop('disabled', true);
            }
            
            // Trigger select2 refresh
            rayonSelect.select2('destroy').select2({
                placeholder: 'Pilih Rayon...',
                allowClear: true
            });
        });

        // Rayon change handler - triggers PIC update if ASUP is selected
        rayonSelect.on('change', function() {
            const rayonValue = $(this).val();
            const jenisPic = $('#jenis_pic_penagihan').val();
            
            console.log('Rayon selected:', rayonValue);
            
            // If ASUP is already selected, refresh the PIC list
            if (jenisPic === 'ASUP' && rayonValue) {
                $('#jenis_pic_penagihan').trigger('change');
            }
        });
        
        // Input validation visual feedback
        const form = document.getElementById('kt_modal_add_customer_form');
        const inputs = form.querySelectorAll('input, textarea, select');

        // PIC Penagihan handling
        const jenisPicSelect = document.getElementById('jenis_pic_penagihan');
        const picPenagihanSelect = document.getElementById('pic_penagihan');

        // Initialize select2 for both selects
        $('#jenis_pic_penagihan').select2({
            placeholder: 'Pilih Jenis PIC...',
            allowClear: true
        });

        $('#pic_penagihan').select2({
            placeholder: 'Pilih PIC Penagihan...',
            allowClear: true
        });

        // Modified: Handle jenis PIC change - SALES shows all sales
        $('#jenis_pic_penagihan').on('change', function() {
            const selectedJenis = $(this).val();
            const picSelect = $('#pic_penagihan');
            const rayonSelect = document.getElementById('rayon').value;
            
            console.log('Selected jenis:', selectedJenis); // Debug log
            
            // Clear previous options
            picSelect.empty().append('<option value="">Pilih PIC Penagihan...</option>');
            
            if (selectedJenis) {
                // Enable the select
                picSelect.prop('disabled', false);
                picSelect.next('.select2-container').removeClass('select2-container--disabled');
                
                // Show loading state
                picSelect.empty().append('<option value="">Loading...</option>');
                picSelect.select2('destroy').select2({
                    placeholder: 'Loading...',
                    allowClear: true
                });
                
                console.log('Making AJAX request to:', getUser);
                console.log('Request data:', { jenis: selectedJenis });
                
                // Modified: For SALES, don't send rayon filter to get all sales
                const requestData = {
                    jenis: selectedJenis
                };
                
                // Only add rayon filter for ASUP
                if (selectedJenis === 'ASUP') {
                    requestData.rayon = rayonSelect;
                }
                
                // Get users based on selected jenis
                $.ajax({
                    url: getUser,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    data: requestData,
                    dataType: 'json',
                    success: function(response) {
                        console.log('AJAX Success:', response); // Debug log
                        
                        // Clear loading and reset select2
                        picSelect.empty().append('<option value="">Pilih PIC Penagihan...</option>');
                        
                        if (response.success && response.data && response.data.length > 0) {
                            // Add users to select
                            $.each(response.data, function(index, user) {
                                const displayText = user.nip ? 
                                    `${user.name} - ${user.nip}` : 
                                    user.name;
                                picSelect.append(`<option value="${user.id}">${displayText}</option>`);
                            });
                            
                            console.log('Added', response.data.length, 'users to select');
                            
                            // Reinitialize select2
                            picSelect.select2('destroy').select2({
                                placeholder: 'Pilih PIC Penagihan...',
                                allowClear: true
                            });
                            
                        } else {
                            console.log('No data found or empty response');
                            picSelect.append('<option value="" disabled>Tidak ada data PIC tersedia</option>');
                            picSelect.select2('destroy').select2({
                                placeholder: 'Tidak ada data tersedia',
                                allowClear: true
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error Details:', {
                            status: xhr.status,
                            statusText: xhr.statusText,
                            responseText: xhr.responseText,
                            error: error,
                            url: getUser,
                            requestData: requestData
                        });
                        
                        // Try to parse error response
                        let errorDetails = '';
                        try {
                            const errorResponse = JSON.parse(xhr.responseText);
                            errorDetails = errorResponse.message || errorResponse.error || '';
                        } catch (e) {
                            errorDetails = xhr.responseText;
                        }
                        
                        console.error('Error details:', errorDetails);
                        
                        // Reset select
                        picSelect.empty().append('<option value="">Error loading data</option>');
                        picSelect.select2('destroy').select2({
                            placeholder: 'Error loading data',
                            allowClear: true
                        });
                        
                        let errorMessage = 'Gagal mengambil data PIC Penagihan!';
                        
                        // More specific error messages
                        if (xhr.status === 404) {
                            errorMessage = 'Route tidak ditemukan. Periksa konfigurasi route.';
                        } else if (xhr.status === 500) {
                            errorMessage = `Server error: ${errorDetails}`;
                        } else if (xhr.status === 422) {
                            errorMessage = 'Data yang dikirim tidak valid.';
                        } else if (xhr.status === 0) {
                            errorMessage = 'Tidak dapat terhubung ke server.';
                        }
                        
                        Swal.fire({
                            title: 'Error',
                            text: errorMessage,
                            icon: 'error',
                            toast: true,
                            showConfirmButton: false,
                            position: 'top-end',
                            timer: 5000
                        });
                    }
                });
            } else {
                // Disable the select if no jenis selected
                picSelect.prop('disabled', true);
                picSelect.next('.select2-container').addClass('select2-container--disabled');
                picSelect.select2('destroy').select2({
                    placeholder: 'Pilih jenis PIC terlebih dahulu',
                    allowClear: true
                });
            }
        });

        // select customer
        // Initialize customer select2
        const customerSelect = $('#id_cust');
        customerSelect.select2({
            placeholder: 'Pilih Pelanggan',
            allowClear: true
        });

        // Handle customer change
        customerSelect.on('change', function() {
            const selectedCustomerId = $(this).val();
            if (selectedCustomerId) {
                // Get customer details
                $.ajax({
                    url: getCustomer,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        idcust: selectedCustomerId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Fill customer details
                            $('#kode_pelanggan').val(response.data.idcust);
                            $('#nama_pelanggan').val(response.data.nama);
                        } else {
                            Swal.fire({
                                text: 'Data pelanggan tidak ditemukan!',
                                icon: 'warning',
                                toast: true,
                                showConfirmButton: false,
                                position: 'top-end',
                                timer: 3000
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        Swal.fire({
                            text: 'Gagal mengambil data pelanggan!',
                            icon: 'error',
                            toast: true,
                            showConfirmButton: false,
                            position: 'top-end',
                            timer: 3000
                        });
                    }
                });
            }
        });

        // Modified: Auto-generate month and year for delivery date
        function updateDeliveryMonthYear() {
            const dateInput = document.getElementById('tanggal_sampai_di_toko').value;
            if (dateInput) {
                const date = new Date(dateInput);
                const months = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                
                document.getElementById('bulan_sampai_di_toko').value = months[date.getMonth()];
                document.getElementById('tahun_sampai_di_toko').value = date.getFullYear();
            }
        }

        // Modified: Auto-generate month and year for invoice date
        function updateInvoiceMonthYear() {
            const dateInput = document.getElementById('tanggal_faktur').value;
            if (dateInput) {
                const date = new Date(dateInput);
                const months = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                
                document.getElementById('bulan_faktur').value = months[date.getMonth()];
                document.getElementById('tahun_faktur').value = date.getFullYear();
            }
        }

        // Calculate Total Netto automatically
        function calculateNetto() {
            // Get discount values
            const totalBrutto = parseFloat(document.getElementById('total_brutto').value) || 0;
            const diskon1 = parseFloat(document.getElementById('diskon1').value) || 0;
            const diskon2 = parseFloat(document.getElementById('diskon2').value) || 0;
            
            // Calculate discounts step by step
            const discount1 = (totalBrutto * diskon1) / 100;
            const afterDisc1 = totalBrutto - discount1;
            
            // Discount 2: percentage from amount after discount 1
            const discount2 = (afterDisc1 * diskon2) / 100;
            const afterDisc2 = afterDisc1 - discount2;

            document.getElementById('total_netto').value = afterDisc2.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Calculate Due Date automatically
        function calculateDueDate() {
            const tanggalSampai = document.getElementById('tanggal_sampai_di_toko').value;
            const top = parseInt(document.getElementById('top').value) || 0;
            
            if (tanggalSampai && top > 0) {
                const date = new Date(tanggalSampai);
                date.setDate(date.getDate() + top);
                
                const options = {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                
                document.getElementById('due_date_display').value = date.toLocaleDateString('id-ID', options);
            } else {
                document.getElementById('due_date_display').value = '';
            }
        }

        // Add event listeners for date changes
        document.getElementById('tanggal_sampai_di_toko').addEventListener('change', function() {
            updateDeliveryMonthYear();
            calculateDueDate();
        });

        document.getElementById('tanggal_faktur').addEventListener('change', updateInvoiceMonthYear);

        // Add event listeners for calculation
        document.getElementById('total_brutto').addEventListener('input', calculateNetto);
        document.getElementById('diskon1').addEventListener('input', calculateNetto);
        document.getElementById('diskon2').addEventListener('input', calculateNetto);
        document.getElementById('top').addEventListener('input', calculateDueDate);

        // Initialize calculations on page load
        updateDeliveryMonthYear();
        updateInvoiceMonthYear();
        calculateNetto();
        calculateDueDate();

        // Input validation visual feedback
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });

        // Enhanced Select2 initialization for better UX
        $('.form-select[data-control="select2"]').each(function() {
            const placeholder = $(this).find('option:first').text() || 'Pilih...';
            $(this).select2({
                placeholder: placeholder,
                allowClear: true,
                width: '100%'
            });
        });

        // Form submission handling
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate required fields
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            });

            // Hierarchical validation
            const regional = regionalSelect.val();
            const cabang = cabangSelect.val();
            const rayon = rayonSelect.val();
            
            if (!regional) {
                regionalSelect.addClass('is-invalid');
                isValid = false;
                showNotification('Pilih regional terlebih dahulu', 'error');
            }
            
            if (!cabang) {
                cabangSelect.addClass('is-invalid');
                isValid = false;
                showNotification('Pilih cabang terlebih dahulu', 'error');
            }
            
            if (!rayon) {
                rayonSelect.addClass('is-invalid');
                isValid = false;
                showNotification('Pilih rayon terlebih dahulu', 'error');
            }

            // Special validation for PIC Penagihan
            const jenisPic = document.getElementById('jenis_pic_penagihan').value;
            const picPenagihan = document.getElementById('pic_penagihan').value;
            
            if (!jenisPic) {
                document.getElementById('jenis_pic_penagihan').classList.add('is-invalid');
                isValid = false;
            }
            
            if (!picPenagihan) {
                document.getElementById('pic_penagihan').classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                Swal.fire({
                    title: 'Validasi Error',
                    text: 'Mohon lengkapi semua field yang wajib diisi termasuk Regional, Cabang, dan Rayon!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Show loading state
            const submitBtn = document.querySelector('[data-kt-customers-modal-action="submit"]');
            const submitBtnLabel = submitBtn.querySelector('.indicator-label');
            const submitBtnProgress = submitBtn.querySelector('.indicator-progress');
            
            submitBtn.disabled = true;
            submitBtnLabel.style.display = 'none';
            submitBtnProgress.style.display = 'inline-block';

            // Add calculated values to form before submission
            const totalNettoValue = document.getElementById('total_netto').value.replace(/[^\d.-]/g, '');
            const hiddenNettoInput = document.createElement('input');
            hiddenNettoInput.type = 'hidden';
            hiddenNettoInput.name = 'total_netto';
            hiddenNettoInput.value = totalNettoValue;
            form.appendChild(hiddenNettoInput);

            // Submit form
            this.submit();
        });

        // Form reset handler - enhanced to handle hierarchical selects
        document.querySelector('[data-kt-customers-modal-action="cancel"]').addEventListener('click', function() {
            // Reset all fields
            form.reset();
            
            // Reset validation classes
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.classList.remove('is-valid', 'is-invalid');
            });
            
            // Reset hierarchical selects in proper order
            regionalSelect.val(null).trigger('change');
            
            // These will be reset by the regional change event, but let's be explicit
            cabangSelect.empty().append('<option value="">Pilih Cabang...</option>').prop('disabled', true);
            rayonSelect.empty().append('<option value="">Pilih Rayon...</option>').prop('disabled', true);
            
            // Reset PIC selects
            $('#jenis_pic_penagihan').val(null).trigger('change');
            $('#pic_penagihan').val(null).trigger('change').prop('disabled', true);
            
            // Reset customer selects
            $('#id_cust').val(null).trigger('change');
            
            // Reset calculated fields
            document.getElementById('total_netto').value = '';
            document.getElementById('due_date_display').value = '';
            
            // Reset dates to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_sampai_di_toko').value = today;
            document.getElementById('tanggal_faktur').value = today;
            
            // Update auto-generated fields
            updateDeliveryMonthYear();
            updateInvoiceMonthYear();
            
            // Refresh all select2 instances
            $('.form-select[data-control="select2"]').each(function() {
                const placeholder = $(this).find('option:first').text() || 'Pilih...';
                $(this).select2('destroy').select2({
                    placeholder: placeholder,
                    allowClear: true,
                    width: '100%'
                });
            });
            
            showNotification('Form telah direset', 'info');
        });

        console.log('Hierarchical filtering initialized successfully');
    });

    // Number input formatting function
    function formatNumberInput(input) {
        input.addEventListener('input', function() {
            let value = this.value.replace(/[^\d.-]/g, '');
            if (value !== '') {
                // Ensure it's a valid number
                const num = parseFloat(value);
                if (!isNaN(num)) {
                    this.value = num;
                }
            }
        });
    }

    // Apply number formatting to numeric inputs when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Get elements and apply formatting
        const totalBruttoInput = document.getElementById('total_brutto');
        const diskon1Input = document.getElementById('diskon1');
        const diskon2Input = document.getElementById('diskon2');
        const topInput = document.getElementById('top');

        if (totalBruttoInput) formatNumberInput(totalBruttoInput);
        if (diskon1Input) formatNumberInput(diskon1Input);
        if (diskon2Input) formatNumberInput(diskon2Input);
        if (topInput) formatNumberInput(topInput);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+S to save
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                const submitBtn = document.querySelector('[data-kt-customers-modal-action="submit"]');
                if (submitBtn) submitBtn.click();
            }
            
            // Escape to cancel
            if (e.key === 'Escape') {
                const cancelBtn = document.querySelector('[data-kt-customers-modal-action="cancel"]');
                if (cancelBtn) cancelBtn.click();
            }
        });

        // Prevent form submission on Enter key for specific fields
        const preventEnterSubmit = ['regional', 'cabang', 'rayon', 'jenis_pic_penagihan', 'pic_penagihan', 'id_cust'];
        preventEnterSubmit.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                    }
                });
            }
        });

        console.log('Form initialization completed successfully');
    });
</script>

<script>
    // Additional utility functions
    function showNotification(message, type = 'success') {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                text: message,
                icon: type,
                toast: true,
                showConfirmButton: false,
                position: 'top-end',
                timer: 3000,
                timerProgressBar: true
            });
        } else {
            console.log('Notification:', message, 'Type:', type);
        }
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2
        }).format(amount);
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    // Global error handler for AJAX requests
    $(document).ready(function() {
        $(document).ajaxError(function(event, xhr, settings, error) {
            if (xhr.status !== 422) { // Don't show error for validation errors
                console.error('AJAX Error:', {
                    url: settings.url,
                    status: xhr.status,
                    error: error,
                    response: xhr.responseText
                });
                
                showNotification('Terjadi kesalahan pada server. Silakan coba lagi.', 'error');
            }
        });
    });

    // Show loading overlay for long-running operations
    function showLoading(show = true) {
        if (show) {
            $('body').append('<div id="loading-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; justify-content: center; align-items: center;"><div class="spinner-border text-light" role="status"><span class="sr-only">Loading...</span></div></div>');
        } else {
            $('#loading-overlay').remove();
        }
    }
</script>
@endpush