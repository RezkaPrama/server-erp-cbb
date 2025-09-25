@extends('layouts.app')
@section('title')Group Pengguna @endsection
@section('subtitle')List Group Pengguna @endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Row-->
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-5 g-xl-9">
                @foreach ($roles as $no => $role)

                <div class="col-md-4">
                    <div class="card card-flush h-md-100 shadow-lg">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>{{ $role->name }}</h2>
                            </div>
                        </div>
                        <div class="card-body pt-1">
                            <div class="fw-bolder text-gray-600 mb-5">Total users dengan Group Pengguna ini: {{ $role->userCount }}</div>
                            <div class="d-flex flex-column text-gray-800">
                                @foreach($permissions as $menuName => $menuPermissions)
                                <div class="d-flex align-items-center py-2">
                                    <span class="bullet bg-primary me-3"></span>{{ ucfirst($menuName) }} Menu
                                    <div class="d-flex flex-wrap">
                                        @foreach($menuPermissions as $permission)
                                        @php
                                        $action = explode('.', $permission->name)[1];
                                        $isDefaultAction = in_array($action, ['index', 'create', 'edit', 'delete']);
                                        $badgeClass = $isDefaultAction ? 'badge-light-primary' : 'badge-light-info';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} fs-7 m-1">{{ ucfirst($action) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                                {{-- @foreach($role->getPermissionNames() as $permission)
                                <div class="d-flex align-items-center py-2">
                                    <span class="bullet bg-primary me-3"></span>{{ $permission }}
                            </div>
                            @endforeach --}}
                            <div class='d-flex align-items-center py-2'>
                                <span class='bullet bg-primary me-3'></span>
                                <em>load more...</em>
                            </div>
                        </div>
                    </div>
                    <!--end::Card body-->
                    <!--begin::Card footer-->
                    <div class="card-footer flex-wrap pt-0">
                        <a href="{{ route('admin.role.show', $role->id) }}" class="btn btn-light btn-active-primary my-1 me-2">
                            View Role
                        </a>
                        
                        @can('roles.edit')
                        <a href="{{ route('admin.role.edit', $role->id) }}" class="btn btn-light btn-active-light-primary my-1">
                            <i class="bi bi-pencil-square"></i> Edit Role
                        </a>
                        {{-- <button type="button" class="btn btn-light btn-active-light-primary my-1" data-bs-toggle="modal" data-bs-target="#kt_modal_update_role" data-role-id="{{ $role->id }}" data-role-permissions="{{ json_encode($role->rolePermissions) }}">
                            Edit Role
                        </button> --}}
                        @endcan
                    </div>
                    <!--end::Card footer-->
                </div>
            </div>

            @endforeach

            <!--begin::Add new card-->
            @can('roles.create')
            <div class="ol-md-4">
                <div class="card h-md-100">
                    <div class="card-body d-flex flex-center">
                        <a href="{{ route('admin.role.create') }}" type="button" class="btn btn-clear d-flex flex-column flex-center">

                            <img src="{{ asset('assets/media/illustrations/sketchy-1/4.png') }}" alt="" class="mw-100 mh-150px mb-7" />
                            <div class="fw-bolder fs-3 text-gray-600 text-hover-primary">Tambah Group Pengguna</div>
                        </a>
                        {{-- <button type="button" class="btn btn-clear d-flex flex-column flex-center" data-bs-toggle="modal" data-bs-target="#kt_modal_add_role">

                            <img src="{{ asset('assets/media/illustrations/sketchy-1/4.png') }}" alt="" class="mw-100 mh-150px mb-7" />
                            <div class="fw-bolder fs-3 text-gray-600 text-hover-primary">Tambah Group Pengguna</div>
                        </button> --}}
                    </div>
                </div>
            </div>
            @endcan

            <!--begin::Add new card-->
        </div>
        <!--end::Row-->

        <div style="text-align: center">
            {{$roles->links("vendor.pagination.bootstrap-5")}}
        </div>

        <!--begin::Modals-->
        <!--begin::Modal - Add role-->
        <div class="modal fade" id="kt_modal_add_role" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-750px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="fw-bolder">Tambah Group Pengguna</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-roles-modal-action="close">
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body scroll-y mx-lg-5 my-7">
                        {{-- <form id="kt_modal_add_role_form" class="form" action="#"> --}}
                        <form action="{{ route('admin.role.store') }}" method="POST" enctype="multipart/form-data" class="form">
                            @csrf
                            <!--begin::Scroll-->
                            <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_role_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_role_header" data-kt-scroll-wrappers="#kt_modal_add_role_scroll" data-kt-scroll-offset="300px">
                                <div class="fv-row mb-10">
                                    <label class="fs-5 fw-bolder form-label mb-2">
                                        <span class="required">Nama Group Pengguna</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama Role" class="form-control form-control-solid @error('title') is-invalid @enderror">
                                    @error('name')
                                    <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="fv-row">
                                    <!--begin::Label-->
                                    <label class="fs-5 fw-bolder form-label mb-2">Akses Menu</label>
                                    <!--end::Label-->
                                    <!--begin::Table wrapper-->
                                    <div class="table-responsive">
                                        <!--begin::Table-->
                                        <table class="table align-middle table-row-dashed fs-6 gy-5">
                                            <tbody class="text-gray-600 fw-bold">
                                                <tr>
                                                    <td class="text-gray-800">Administrator Akses
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Memungkinkan akses penuh ke sistem"></i>
                                                    </td>
                                                    <td>
                                                        <label class="form-check form-check-custom form-check-solid me-9">
                                                            <input class="form-check-input" type="checkbox" id="kt_roles_select_all" />
                                                            <span class="form-check-label" for="kt_roles_select_all">Select all</span>
                                                        </label>
                                                    </td>
                                                </tr>
                                                @foreach($permissions as $menuName => $menuPermissions)
                                                <tr>
                                                    <td class="text-gray-800">{{ ucfirst($menuName) }} Menu</td>
                                                    <td>
                                                        <div class="d-flex">
                                                            @php
                                                            $hasIndex = $menuPermissions->contains(function($permission) {
                                                            return str_contains($permission->name, '.index');
                                                            });
                                                            $hasCreate = $menuPermissions->contains(function($permission) {
                                                            return str_contains($permission->name, '.create');
                                                            });
                                                            $hasEdit = $menuPermissions->contains(function($permission) {
                                                            return str_contains($permission->name, '.edit');
                                                            });
                                                            $hasDelete = $menuPermissions->contains(function($permission) {
                                                            return str_contains($permission->name, '.delete');
                                                            });
                                                            @endphp

                                                            @if($hasIndex)
                                                            <label class="form-check form-check-sm form-check-custom form-check-solid me-5 me-lg-20">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $menuName }}.index" />
                                                                <span class="form-check-label">Read</span>
                                                            </label>
                                                            @endif

                                                            @if($hasCreate)
                                                            <label class="form-check form-check-sm form-check-custom form-check-solid me-5 me-lg-20">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $menuName }}.create" />
                                                                <span class="form-check-label">Create</span>
                                                            </label>
                                                            @endif

                                                            @if($hasEdit)
                                                            <label class="form-check form-check-sm form-check-custom form-check-solid me-5 me-lg-20">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $menuName }}.edit" />
                                                                <span class="form-check-label">Write</span>
                                                            </label>
                                                            @endif

                                                            @if($hasDelete)
                                                            <label class="form-check form-check-sm form-check-custom form-check-solid">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $menuName }}.delete" />
                                                                <span class="form-check-label">Delete</span>
                                                            </label>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <!--end::Table-->
                                    </div>
                                    <!--end::Table wrapper-->
                                </div>
                                <!--end::Permissions-->
                            </div>
                            <!--end::Scroll-->
                            <!--begin::Actions-->
                            <div class="text-center pt-15">
                                <button type="reset" class="btn btn-light me-3" data-kt-roles-modal-action="cancel">Discard</button>
                                <button type="submit" class="btn btn-primary" data-kt-roles-modal-action="submit">
                                    <span class="indicator-label">Submit</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Add role-->

        <!--begin::Modal - Update role-->
        <div class="modal fade" id="kt_modal_update_role" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-750px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="modal-header">
                        <!--begin::Modal title-->
                        <h2 class="fw-bolder">Edit Group Pengguna</h2>
                        <!--end::Modal title-->
                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-roles-modal-action="close">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </div>
                        <!--end::Close-->
                    </div>
                    <!--end::Modal header-->
                    <!--begin::Modal body-->
                    <div class="modal-body scroll-y mx-5 my-7">
                        <!--begin::Form-->
                        {{-- <form id="kt_modal_update_role_form" class="form" action="#"> --}}
                        <form action="{{ route('admin.role.update', $role->id) }}" method="POST" enctype="multipart/form-data" class="form">
                            @csrf
                            @method('PUT')
                            <!--begin::Scroll-->
                            <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_update_role_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_update_role_header" data-kt-scroll-wrappers="#kt_modal_update_role_scroll" data-kt-scroll-offset="300px">
                                <div class="fv-row mb-10">
                                    <label class="fs-5 fw-bolder form-label mb-2">
                                        <span class="required">Nama Group Pengguna</span>
                                    </label>
                                    <input type="hidden" name="id" value="{{ old('id', $role->id) }}" class="form-control form-control-solid">
                                    <input type="text" name="name" value="{{ old('name', $role->name) }}" placeholder="Masukkan Nama Group Pengguna" class="form-control form-control-solid @error('title') is-invalid @enderror">
                                    @error('name')
                                    <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="fv-row">
                                    <label class="fs-5 fw-bolder form-label mb-2">Akses Menu</label>
                                    <div class="table-responsive">
                                        <table class="table align-middle table-row-dashed fs-6 gy-5">
                                            <tbody class="text-gray-600 fw-bold">
                                                <tr>
                                                    <td class="text-gray-800">Administrator Akses
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Memungkinkan akses penuh ke sistem"></i>
                                                    </td>
                                                    <td>
                                                        <label class="form-check form-check-custom form-check-solid me-9">
                                                            <input class="form-check-input" type="checkbox" id="kt_roles_select_all" />
                                                            <span class="form-check-label" for="kt_roles_select_all">Select all</span>
                                                        </label>
                                                    </td>
                                                </tr>

                                                @foreach($permissions as $menuName => $menuPermissions)
                                                <tr>
                                                    <td class="text-gray-800">{{ ucfirst($menuName) }} Menu</td>
                                                    <td>
                                                        <div class="d-flex">
                                                            @if($menuPermissions->contains(function($permission) {
                                                            return str_contains($permission->name, '.index');
                                                            }))
                                                            <label class="form-check form-check-sm form-check-custom form-check-solid me-5 me-lg-20">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $menuName }}.index" data-role-permissions="{{ json_encode($role->rolePermissions) }}" />
                                                                <span class="form-check-label">Read</span>
                                                            </label>
                                                            @endif

                                                            @if($menuPermissions->contains(function($permission) {
                                                            return str_contains($permission->name, '.create');
                                                            }))
                                                            <label class="form-check form-check-sm form-check-custom form-check-solid me-5 me-lg-20">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $menuName }}.create" data-role-permissions="{{ json_encode($role->rolePermissions) }}" />
                                                                <span class="form-check-label">Create</span>
                                                            </label>
                                                            @endif

                                                            <!-- Repeat for edit and delete permissions -->
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!--end::Scroll-->
                            <!--begin::Actions-->
                            <div class="text-center pt-15">
                                <button type="reset" class="btn btn-light me-3" data-kt-roles-modal-action="cancel">Discard</button>
                                <button type="submit" class="btn btn-primary" data-kt-roles-modal-action="submit">
                                    <span class="indicator-label">Update</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Update role-->
    </div>
    <!--end::Container-->
</div>
</div>

@endsection

@push('scripts')
<script>
    // Ketika modal dibuka
    document.addEventListener('DOMContentLoaded', function() {
        
        const modal = document.getElementById('kt_modal_update_role');

        modal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const roleId = button.getAttribute('data-role-id');
            const rolePermissions = JSON.parse(button.getAttribute('data-role-permissions'));

            // Update form action URL
            const form = modal.querySelector('form');
            form.action = form.action.replace(/\/\d+$/, `/${roleId}`);

            // Check permissions based on role
            const checkboxes = modal.querySelectorAll('.permission-checkbox');
            checkboxes.forEach(checkbox => {
                const permissionValue = checkbox.value;
                checkbox.checked = rolePermissions.includes(permissionValue);
            });

            // Update "Select all" checkbox
            const selectAllCheckbox = document.getElementById('kt_roles_select_all');
            const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
            selectAllCheckbox.checked = allChecked;
        });

        // Handle "Select all" functionality
        const selectAllCheckbox = document.getElementById('kt_roles_select_all');
        const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');

        selectAllCheckbox.addEventListener('change', function() {
            permissionCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        permissionCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allChecked = Array.from(permissionCheckboxes).every(cb => cb.checked);
                selectAllCheckbox.checked = allChecked;
            });
        });
    });

</script>
@endpush
