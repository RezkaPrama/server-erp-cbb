@extends('layouts.app')
@section('title')Manajemen User @endsection
@section('subtitle')Edit User @endsection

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
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder text-dark">Edit User</span>
                            <span class="text-muted mt-1 fw-bold fs-7">Update informasi user</span>
                        </h3>
                    </div>
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Form-->
                    <form class="form" action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <label class="d-block fw-bold fs-6 mb-5">Gambar Profil User</label>
                            <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{ asset('assets/media/svg/avatars/blank.svg') }}')">
                                <div class="image-input-wrapper w-125px h-125px" style="background-image: url({{ $user->image ? url($user->image) : asset('assets/media/avatars/300-1.jpg') }});"></div>
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="bi bi-pencil-fill fs-7"></i>
                                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                                    <input type="hidden" name="avatar_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                            </div>
                            <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan Nama User" class="form-control form-control-solid mb-3 mb-lg-0 @error('name') is-invalid @enderror">

                            @error('name')
                            <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan Email" class="form-control form-control-solid mb-3 mb-lg-0 @error('email') is-invalid @enderror">

                            @error('email')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" placeholder="Masukkan Nama User" class="form-control form-control-solid mb-3 mb-lg-0 @error('username') is-invalid @enderror">

                            @error('username')
                            <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="fv-row mb-7">
                            <label class="fw-bold fs-6 mb-2">Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah password)</small></label>
                            <input type="password" name="password" placeholder="Masukkan password baru" class="form-control form-control-solid mb-3 mb-lg-0 @error('password') is-invalid @enderror">

                            @error('password')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label for="choices-single-specifications" class="form-label">Konfirmasi password</label>
                            <input type="password" name="password_confirmation" placeholder="Masukkan Konfirmasi Password" class="form-control form-control-solid mb-3 mb-lg-0">
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label class="fw-bold fs-6 mb-2">Employee</label>
                            <select name="id_employee" id="employee_select" class="form-select form-select-solid @error('id_employee') is-invalid @enderror">
                                <option value="">-- Select Employee --</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ old('id_employee', $user->id_employee) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->idemployee }} - {{ $employee->nama }}
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('id_employee')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="mb-7">
                            <label class="required fw-bold fs-6 mb-5">Group Pengguna</label>
                            @foreach ($roles as $role)
                            <div class='separator separator-dashed my-5' style="border-bottom-color: #14141f;"></div>
                            <div class="d-flex fv-row">
                                <div class="form-check form-check-custom form-check-solid">
                                    <input class="form-check-input me-3" type="radio" name="role[]" value="{{ $role->name }}" id="check-{{ $role->id }}" {{ in_array($role->name, $userRole) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="check-{{ $role->id }}">
                                        <div class="fw-bolder text-gray-800">{{ $role->name }}</div>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="text-center pt-15">
                            <a href="{{ route('admin.user.index') }}" class="btn btn-light me-3">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <span class="indicator-label">Update</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                    <!--end::Form-->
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
    $(document).ready(function() {
        // Inisialisasi Select2 pada dropdown employee
        $("#employee_select").select2({
            placeholder: "Cari Nama Pegawai",
            allowClear: true,
            width: '100%',
            dropdownParent: $("#employee_select").parent()
        });
    });
</script>

@endpush