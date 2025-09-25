@extends('layouts.app')
@section('title')Edit Group Pengguna @endsection
@section('subtitle')Edit Group Pengguna @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                @include('utils.alerts')
                <form action="{{ route('admin.role.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-5">
                        <button type="submit" class="btn btn-primary">Update Role <i class="bi bi-check"></i></button>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Role Name <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="name" required value="{{ $role->name }}">
                            </div>

                            <hr>

                            <div class="form-group mb-4">
                                <label for="permissions"><h3 class="card-title">Hak Akses Menu</h3></label>
                            </div>

                            <div class="form-group mb-lg-4">
                                <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4 custom-control custom-checkbox">
                                    <input class="form-check-input permission-group custom-control-input" type="checkbox" id="select-all"/>
                                    <label class="form-check-label" for="select-all">
                                        Semua Akses
                                    </label>
                                </div>
                            </div>

                            <div class="row">
                                @foreach($permissions as $group => $groupPermissions)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">{{ ucwords(str_replace('_', ' ', $group)) }}</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            @foreach($groupPermissions as $permission)
                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" 
                                                       type="checkbox" 
                                                       id="{{ $permission->name }}" 
                                                       name="permissions[]" 
                                                       value="{{ $permission->name }}"
                                                       {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="{{ $permission->name }}">
                                                    {{ ucwords(str_replace(['.', '_'], ' ', explode('.', $permission->name)[1] ?? $permission->name)) }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Handle "Select All" checkbox
        $('#select-all').click(function() {
            var checked = this.checked;
            $('input[type="checkbox"]').each(function() {
                this.checked = checked;
            });
        });

        // Update "Select All" checkbox state
        function updateSelectAllState() {
            var allChecked = $('.permission-group:checked').length === $('.permission-group').length;
            $('#select-all').prop('checked', allChecked);
        }

        // Initial state
        updateSelectAllState();

        // Update on individual permission change
        $('.permission-group').change(function() {
            updateSelectAllState();
        });
    });
</script>
@endpush