@extends('layouts.app')
@section('title')Akses Menu @endsection
@section('subtitle')List Akses Menu @endsection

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
            <div class="card card-flush">
                <!--begin::Card header-->
                <div class="card-header mt-6">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1 me-5">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                            <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <input type="text" name="q" data-kt-permissions-table-filter="search" class="form-control form-control-solid w-250px ps-15" placeholder="Cari Akses Menu" />
                        </div>
                        <!--end::Search-->
                    </div>
                    <!--end::Card title-->
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <button type="button" class="btn btn-light-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_permission">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen035.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="5" fill="currentColor" />
                                    <rect x="10.8891" y="17.8033" width="12" height="2" rx="1" transform="rotate(-90 10.8891 17.8033)" fill="currentColor" />
                                    <rect x="6.01041" y="10.9247" width="12" height="2" rx="1" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->Tambah Akses Menu</button>
                        <!--end::Button-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="kt_permissions_table">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                <th class="min-w-125px">Menu </th>
                                <th class="min-w-250px">Akses Menu</th>
                                {{-- <th class="min-w-125px">Created Date</th> --}}
                                <th class="text-end min-w-100px">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600">
                            @foreach($permissions as $menuName => $menuPermissions)
                            <tr>
                                <td>{{ ucfirst($menuName) }} Menu</td>
                                <td>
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
                                </td>

                                <td class="text-end">
                                    @can('permissions.index')
                                    <button class="btn btn-icon btn-active-light-primary w-30px h-30px me-3" data-bs-toggle="modal" data-bs-target="#kt_modal_update_permission">

                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="currentColor" />
                                                <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                    </button>
                                    @endcan
                                    <button class="btn btn-icon btn-active-light-primary w-30px h-30px" data-kt-permissions-table-filter="delete_row">

                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor" />
                                                <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor" />
                                                <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- <div style="text-align: center; margin-top: 20px;">
                        {{ $permission->links("vendor.pagination.bootstrap-5") }}
                </div> --}}
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->

        <!--begin::Modals-->
        <div class="modal fade" id="kt_modal_add_permission" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="fw-bolder">Tambah Akses Menu</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg>...</svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                        <form id="kt_modal_add_permission_form" class="form" method="POST">
                            @csrf
                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold form-label mb-2">
                                    <span class="required">Nama Menu</span>
                                </label>
                                <input class="form-control form-control-solid" placeholder="Enter Nama Menu" name="permission_name" />
                            </div>

                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold form-label mb-2">Aksi</label>
                                <div class="d-flex flex-column">
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="index" />
                                        <span class="form-check-label">Index (View)</span>
                                    </label>
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="create" />
                                        <span class="form-check-label">Create</span>
                                    </label>
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="edit" />
                                        <span class="form-check-label">Edit</span>
                                    </label>
                                    <label class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="delete" />
                                        <span class="form-check-label">Delete</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Tambahan Custom Actions -->
                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold form-label mb-2">Custom Actions</label>
                                <div id="custom-actions-container">
                                    <!-- Container untuk custom actions -->
                                </div>
                                <button type="button" class="btn btn-light-primary btn-sm mt-3" id="add-custom-action">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor" />
                                            <rect x="6" y="11" width="12" height="2" rx="1" fill="currentColor" />
                                        </svg>
                                    </span>
                                    Tambah Custom Action
                                </button>
                            </div>

                            <div class="text-center pt-15">
                                <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary" id="kt_modal_add_permission_submit">
                                    <span class="indicator-label">Simpan</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Modal - Add permissions-->

        <!--begin::Modal - Update permissions-->
        <div class="modal fade" id="kt_modal_update_permission" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="fw-bolder">Update Akses Menu</h2>
                        <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                            <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                <svg>
                                    <!-- warning icon --></svg>
                            </span>
                            <div class="d-flex flex-stack flex-grow-1">
                                <div class="fw-bold">
                                    <div class="fs-6 text-gray-700">
                                        <strong class="me-1">Perhatian!</strong>Dengan mengedit nama izin, Anda dapat merusak fungsionalitas izin sistem. Pastikan Anda benar-benar yakin sebelum melanjutkan.</div>
                                </div>
                            </div>
                        </div>

                        <form id="kt_modal_update_permission_form" class="form" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="current_menu" id="current_menu">

                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold form-label mb-2">
                                    <span class="required">Nama Menu</span>
                                </label>
                                <input class="form-control form-control-solid" placeholder="Enter menu name" name="new_name" id="update_menu_name" />
                            </div>

                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold form-label mb-2">Default Actions</label>
                                <div class="d-flex flex-column">
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="index" id="update_action_index" />
                                        <span class="form-check-label">Index (View)</span>
                                    </label>
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="create" id="update_action_create" />
                                        <span class="form-check-label">Create</span>
                                    </label>
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="edit" id="update_action_edit" />
                                        <span class="form-check-label">Edit</span>
                                    </label>
                                    <label class="form-check form-check-custom form-check-solid mb-2">
                                        <input class="form-check-input" type="checkbox" name="actions[]" value="delete" id="update_action_delete" />
                                        <span class="form-check-label">Delete</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Custom Actions Section -->
                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-bold form-label mb-2">Custom Actions</label>
                                <div id="update-custom-actions-container">
                                    <!-- Existing custom actions will be loaded here -->
                                </div>
                                <button type="button" class="btn btn-light-primary btn-sm mt-3" id="update-add-custom-action">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="11" y="18" width="12" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor" />
                                            <rect x="6" y="11" width="12" height="2" rx="1" fill="currentColor" />
                                        </svg>
                                    </span>
                                    Tambah Custom Action
                                </button>
                            </div>

                            <div class="text-center pt-15">
                                <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary" id="kt_modal_update_permission_submit">
                                    <span class="indicator-label">Update</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="modal fade" id="kt_modal_update_permission" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <!--begin::Modal content-->
                    <div class="modal-content">
                        <!--begin::Modal header-->
                        <div class="modal-header">
                            <!--begin::Modal title-->
                            <h2 class="fw-bolder">Update Permission</h2>
                            <!--end::Modal title-->
                            <!--begin::Close-->
                            <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-permissions-modal-action="close">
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
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                            <!--begin::Notice-->
                            <!--begin::Notice-->
                            <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                                <!--begin::Icon-->
                                <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
                                <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor" />
                                        <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor" />
                                        <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                                <!--end::Icon-->
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack flex-grow-1">
                                    <!--begin::Content-->
                                    <div class="fw-bold">
                                        <div class="fs-6 text-gray-700">
                                            <strong class="me-1">Warning!</strong>By editing the permission name, you might break the system permissions functionality. Please ensure you're absolutely certain before proceeding.</div>
                                    </div>
                                    <!--end::Content-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Notice-->
                            <!--end::Notice-->
                            <!--begin::Form-->
                            <form id="kt_modal_update_permission_form" class="form" action="#">
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="fs-6 fw-bold form-label mb-2">
                                        <span class="required">Permission Name</span>
                                        <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="popover" data-bs-trigger="hover" data-bs-html="true" data-bs-content="Permission names is required to be unique."></i>
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input class="form-control form-control-solid" placeholder="Enter a permission name" name="permission_name" />
                                    <!--end::Input-->
                                </div>
                                <!--end::Input group-->
                                <!--begin::Actions-->
                                <div class="text-center pt-15">
                                    <button type="reset" class="btn btn-light me-3" data-kt-permissions-modal-action="cancel">Discard</button>
                                    <button type="submit" class="btn btn-primary" data-kt-permissions-modal-action="submit">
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
            </div> --}}
        <!--end::Modal - Update permissions-->
        <!--end::Modals-->

    </div>
    <!--end::Container-->
</div>
<!--end::Post-->
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Template untuk custom action input
        const customActionTemplate = `
    <div class="custom-action-row d-flex align-items-center mb-2">
        <input type="text" class="form-control form-control-solid me-3" 
               name="custom_actions[]" placeholder="Enter custom action (e.g. maps, filter)" />
        <button type="button" class="btn btn-icon btn-light-danger remove-custom-action">
            <span class="svg-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor"/>
                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor"/>
                </svg>
            </span>
        </button>
    </div>
`;

        // Add custom action field
        $('#add-custom-action').on('click', function() {
            $('#custom-actions-container').append(customActionTemplate);
        });

        // Remove custom action field
        $(document).on('click', '.remove-custom-action', function() {
            $(this).closest('.custom-action-row').remove();
        });

        // Handle form submission
        $('#kt_modal_add_permission_form').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const customActions = [];

            // Collect custom actions
            $('input[name="custom_actions[]"]').each(function() {
                if ($(this).val().trim() !== '') {
                    customActions.push($(this).val().trim());
                }
            });

            // Merge default and custom actions
            const allActions = [
                ...formData.getAll('actions')
                , ...customActions
            ];

            // Update formData with all actions
            formData.delete('actions');
            allActions.forEach(action => {
                formData.append('actions[]', action);
            });

            $.ajax({
                url: "{{ route('admin.permissions.store') }}"
                , method: 'POST'
                , data: formData
                , processData: false
                , contentType: false
                , success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            text: response.message
                            , icon: "success"
                            , buttonsStyling: false
                            , confirmButtonText: "Ok, got it!"
                            , customClass: {
                                confirmButton: "btn btn-primary"
                            }
                        }).then(function() {
                            $('#kt_modal_add_permission').modal('hide');
                            location.reload();
                        });
                    }
                }
                , error: function(xhr) {
                    Swal.fire({
                        text: "Sorry, looks like there are some errors detected, please try again."
                        , icon: "error"
                        , buttonsStyling: false
                        , confirmButtonText: "Ok, got it!"
                        , customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    });
                }
            });
        });

        // script update akses menu

        // Template untuk custom action input (update)
        const updateCustomActionTemplate = (value = '') => `
    <div class="custom-action-row d-flex align-items-center mb-2">
        <input type="text" class="form-control form-control-solid me-3" 
               name="custom_actions[]" value="${value}" 
               placeholder="Enter custom action (e.g. maps, filter)" />
        <button type="button" class="btn btn-icon btn-light-danger remove-custom-action">
            <span class="svg-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor"/>
                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor"/>
                </svg>
            </span>
        </button>
    </div>
`;

        // Load data ke modal update
        $(document).on('click', '[data-bs-target="#kt_modal_update_permission"]', function() {
            const row = $(this).closest('tr');
            const menuName = row.find('td:first').text().replace(' Menu', '').toLowerCase();

            // Get all permissions for this menu
            const permissions = row.find('.badge').map(function() {
                return $(this).text().toLowerCase();
            }).get();

            // Set menu name
            $('#current_menu').val(menuName);
            $('#update_menu_name').val(menuName);

            // Reset default actions checkboxes
            $('#update_action_index, #update_action_create, #update_action_edit, #update_action_delete').prop('checked', false);

            // Clear existing custom actions
            $('#update-custom-actions-container').empty();

            // Set default actions and collect custom actions
            permissions.forEach(action => {
                if (['index', 'create', 'edit', 'delete'].includes(action)) {
                    $(`#update_action_${action}`).prop('checked', true);
                } else {
                    $('#update-custom-actions-container').append(updateCustomActionTemplate(action));
                }
            });
        });

        // Add custom action field in update modal
        $('#update-add-custom-action').on('click', function() {
            $('#update-custom-actions-container').append(updateCustomActionTemplate());
        });

        // Remove custom action field
        $(document).on('click', '.remove-custom-action', function() {
            $(this).closest('.custom-action-row').remove();
        });

        // Handle update form submission
        $('#kt_modal_update_permission_form').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const customActions = [];

            // Collect custom actions
            $('input[name="custom_actions[]"]').each(function() {
                if ($(this).val().trim() !== '') {
                    customActions.push($(this).val().trim());
                }
            });

            // Merge default and custom actions
            const allActions = [
                ...Array.from(formData.getAll('actions'))
                , ...customActions
            ];

            // Update formData with all actions
            formData.delete('actions');
            allActions.forEach(action => {
                formData.append('actions[]', action);
            });

            const currentMenu = $('#current_menu').val();

            $.ajax({
                url: `/admin/permissions/${currentMenu}`
                , method: 'POST'
                , data: formData
                , processData: false
                , contentType: false
                , success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            text: response.message
                            , icon: "success"
                            , buttonsStyling: false
                            , confirmButtonText: "Ok, got it!"
                            , customClass: {
                                confirmButton: "btn btn-primary"
                            }
                        }).then(function() {
                            $('#kt_modal_update_permission').modal('hide');
                            location.reload();
                        });
                    }
                }
                , error: function(xhr) {
                    Swal.fire({
                        text: "Sorry, looks like there are some errors detected, please try again."
                        , icon: "error"
                        , buttonsStyling: false
                        , confirmButtonText: "Ok, got it!"
                        , customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    });
                }
            });
        });

    });

</script>
@endpush
