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
                    <div class="form-group mb-4">
                        <button type="submit" class="btn btn-primary">Update Role <i class="bi bi-check"></i></button>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Role Name <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="name" required value="{{ $role->name }}">
                            </div>

                            <hr>

                            <div class="form-group ">
                                <label for="permissions">Hak Akses Menu <span class="text-danger">*</span></label>
                            </div>

                            <div class="form-group mb-lg-4">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="select-all">
                                    <label class="custom-control-label" for="select-all">Semua Akses</label>
                                </div>
                            </div>

                            <div class="row">
                                @foreach($permissions as $group => $groupPermissions)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card h-100 border-0 shadow">
                                        <div class="card-header">
                                            {{ ucwords(str_replace('_', ' ', $group)) }}
                                        </div>
                                        <div class="card-body">
                                            @foreach($groupPermissions as $permission)
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" 
                                                    class="custom-control-input permission-group" 
                                                    id="{{ $permission->name }}" 
                                                    name="permissions[]" 
                                                    value="{{ $permission->name }}"
                                                    {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="{{ $permission->name }}">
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