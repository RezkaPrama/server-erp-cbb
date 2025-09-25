@extends('layouts.app')
@section('title')Group Pengguna @endsection
@section('subtitle')List Group Pengguna @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                @include('utils.alerts')
                <form action="{{ route('admin.role.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-5">
                        <button type="submit" class="btn btn-primary">Create Role <i class="bi bi-check"></i></button>
                    </div>
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Role Name <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="name" required>
                            </div>

                            <hr>

                            <div class="form-group mb-4">
                                <label for="permissions">
                                    <h3 class="card-title">Hak Akses Menu</h3>
                                </label>

                            </div>

                            <div class="form-group mb-lg-4">
                                <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4 custom-control custom-checkbox">
                                    <input class="form-check-input permission-group custom-control-input" type="checkbox" id="select-all" />
                                    <label class="form-check-label" for="select-all">
                                        Semua Akses
                                    </label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="separator separator-content border-dark my-15"><span class="w-250px fw-bolder">Menu Master</span></div>
                                <!-- Master Pegawai -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Master Pegawai</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.index" name="permissions[]" value="master employee.index" />
                                                <label class="form-check-label" for="master_pegawai.index">
                                                    View Pegawai
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.create" name="permissions[]" value="master employee.create" />
                                                <label class="form-check-label" for="master_pegawai.create">
                                                    Create Pegawai
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.edit" name="permissions[]" value="master employee.edit" />
                                                <label class="form-check-label" for="master_pegawai.edit">
                                                    Edit Pegawai
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.delete" name="permissions[]" value="master employee.delete" />
                                                <label class="form-check-label" for="master_pegawai.delete">
                                                    Delete Pegawai
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Master Pegawai -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Master Pegawai</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.index" name="permissions[]" value="master employee.index" />
                                                <label class="form-check-label" for="master_pegawai.index">
                                                    View Pegawai
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.create" name="permissions[]" value="master employee.create" />
                                                <label class="form-check-label" for="master_pegawai.create">
                                                    Create Pegawai
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.edit" name="permissions[]" value="master employee.edit" />
                                                <label class="form-check-label" for="master_pegawai.edit">
                                                    Edit Pegawai
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pegawai.delete" name="permissions[]" value="master employee.delete" />
                                                <label class="form-check-label" for="master_pegawai.delete">
                                                    Delete Pegawai
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Master Pelanggan -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Master Pelanggan</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pelanggan.index" name="permissions[]" value="master pelanggan.index" />
                                                <label class="form-check-label" for="master_pelanggan.index">
                                                    View Pelanggan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pelanggan.create" name="permissions[]" value="master pelanggan.create" />
                                                <label class="form-check-label" for="master_pelanggan.create">
                                                    Create Pelanggan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pelanggan.edit" name="permissions[]" value="master pelanggan.edit" />
                                                <label class="form-check-label" for="master_pelanggan.edit">
                                                    Edit Pelanggan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master_pelanggan.delete" name="permissions[]" value="master pelanggan.delete" />
                                                <label class="form-check-label" for="master_pelanggan.delete">
                                                    Delete Pelanggan
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Master Gudang -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Master Gudang</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master gudang.index" name="permissions[]" value="master gudang.index" />
                                                <label class="form-check-label" for="master gudang.index">
                                                    View Gudang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master gudang.create" name="permissions[]" value="master gudang.create" />
                                                <label class="form-check-label" for="master gudang.create">
                                                    Create Gudang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master gudang.edit" name="permissions[]" value="master gudang.edit" />
                                                <label class="form-check-label" for="master gudang.edit">
                                                    Edit Gudang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master gudang.delete" name="permissions[]" value="master gudang.delete" />
                                                <label class="form-check-label" for="master gudang.delete">
                                                    Delete Gudang
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Master BOM -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Master Bill of Materials</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="bill of materials.index" name="permissions[]" value="bill of materials.index" />
                                                <label class="form-check-label" for="bill of materials.index">
                                                    View BOM
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="bill of materials.import" name="permissions[]" value="bill of materials.import" />
                                                <label class="form-check-label" for="bill of materials.import">
                                                    Import BOM
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Master Mesin -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Master Mesin</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master mesin.index" name="permissions[]" value="master mesin.index" />
                                                <label class="form-check-label" for="master mesin.index">
                                                    View Mesin
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master mesin.create" name="permissions[]" value="master mesin.create" />
                                                <label class="form-check-label" for="master mesin.create">
                                                    Create Mesin
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master mesin.edit" name="permissions[]" value="master mesin.edit" />
                                                <label class="form-check-label" for="master mesin.edit">
                                                    Edit Mesin
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="master mesin.delete" name="permissions[]" value="master mesin.delete" />
                                                <label class="form-check-label" for="master mesin.delete">
                                                    Delete Mesin
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Users Management -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Users Management</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="users.index" name="permissions[]" value="users.index" />
                                                <label class="form-check-label" for="users.index">
                                                    View Users
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="users.create" name="permissions[]" value="users.create" />
                                                <label class="form-check-label" for="users.create">
                                                    Create Users
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="users.edit" name="permissions[]" value="users.edit" />
                                                <label class="form-check-label" for="users.edit">
                                                    Edit Users
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="users.delete" name="permissions[]" value="users.delete" />
                                                <label class="form-check-label" for="users.delete">
                                                    Delete Users
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Roles & Permissions -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Roles & Permissions</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="roles.index" name="permissions[]" value="roles.index" />
                                                <label class="form-check-label" for="roles.index">
                                                    View Roles
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="roles.create" name="permissions[]" value="roles.create" />
                                                <label class="form-check-label" for="roles.create">
                                                    Create Roles
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="roles.edit" name="permissions[]" value="roles.edit" />
                                                <label class="form-check-label" for="roles.edit">
                                                    Edit Roles
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="roles.delete" name="permissions[]" value="roles.delete" />
                                                <label class="form-check-label" for="roles.delete">
                                                    Delete Roles
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-content border-dark my-15"><span class="w-250px fw-bolder">Menu Manufaktur</span></div>
                                <!-- Pembelian Manufaktur -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Pembelian Manufaktur</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.index" name="permissions[]" value="pembelian manufaktur.index" />
                                                <label class="form-check-label" for="pembelian_manufaktur.index">
                                                    View Pembelian
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.create" name="permissions[]" value="pembelian manufaktur.create" />
                                                <label class="form-check-label" for="pembelian_manufaktur.create">
                                                    Create Pembelian
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.edit" name="permissions[]" value="pembelian manufaktur.edit" />
                                                <label class="form-check-label" for="pembelian_manufaktur.edit">
                                                    Edit Pembelian
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.delete" name="permissions[]" value="pembelian manufaktur.delete" />
                                                <label class="form-check-label" for="pembelian_manufaktur.delete">
                                                    Delete Pembelian
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.logistics_approval" name="permissions[]" value="pembelian manufaktur.logistics_approval" />
                                                <label class="form-check-label" for="pembelian_manufaktur.logistics_approval">
                                                    Approval Logistik
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.production_director_approval" name="permissions[]" value="pembelian manufaktur.production_director_approval" />
                                                <label class="form-check-label" for="pembelian_manufaktur.production_director_approval">
                                                    Approval Direksi Produksi
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pembelian_manufaktur.finance_director_approval" name="permissions[]" value="pembelian manufaktur.finance_director_approval" />
                                                <label class="form-check-label" for="pembelian_manufaktur.finance_director_approval">
                                                    Approval Direksi Keuangan
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Perencanaan Produksi -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Perencanaan Produksi</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="perencanaan manufaktur.index" name="permissions[]" value="perencanaan manufaktur.index" />
                                                <label class="form-check-label" for="perencanaan manufaktur.index">
                                                    View Perencanaan Produksi
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="perencanaan manufaktur.create" name="permissions[]" value="perencanaan manufaktur.create" />
                                                <label class="form-check-label" for="perencanaan manufaktur.create">
                                                    Create Perencanaan Produksi
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="perencanaan manufaktur.edit" name="permissions[]" value="perencanaan manufaktur.edit" />
                                                <label class="form-check-label" for="perencanaan manufaktur.edit">
                                                    Edit Perencanaan Produksi
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="perencanaan manufaktur.delete" name="permissions[]" value="perencanaan manufaktur.delete" />
                                                <label class="form-check-label" for="perencanaan manufaktur.delete">
                                                    Delete Perencanaan Produksi
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="perencanaan manufaktur.production_director_approval" name="permissions[]" value="perencanaan manufaktur.production_director_approval" />
                                                <label class="form-check-label" for="perencanaan manufaktur.production_director_approval">
                                                    Approval Direksi Produksi
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Work Order Knitting -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Work Order Knitting</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo knitting.index" name="permissions[]" value="wo knitting.index" />
                                                <label class="form-check-label" for="wo knitting.index">
                                                    View Work Order Knitting
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo knitting.edit" name="permissions[]" value="wo knitting.edit" />
                                                <label class="form-check-label" for="wo knitting.edit">
                                                    Edit Work Order Knitting
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo knitting.delete" name="permissions[]" value="wo knitting.delete" />
                                                <label class="form-check-label" for="wo knitting.delete">
                                                    Delete Work Order Knitting
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Work Order QC -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Work Order qc</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo qc.index" name="permissions[]" value="wo qc.index" />
                                                <label class="form-check-label" for="wo qc.index">
                                                    View Work Order qc
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo qc.edit" name="permissions[]" value="wo qc.edit" />
                                                <label class="form-check-label" for="wo qc.edit">
                                                    Edit Work Order qc
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo qc.delete" name="permissions[]" value="wo qc.delete" />
                                                <label class="form-check-label" for="wo qc.delete">
                                                    Delete Work Order qc
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Work Order Sewing -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Work Order sewing</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo sewing.index" name="permissions[]" value="wo sewing.index" />
                                                <label class="form-check-label" for="wo sewing.index">
                                                    View Work Order sewing
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo sewing.edit" name="permissions[]" value="wo sewing.edit" />
                                                <label class="form-check-label" for="wo sewing.edit">
                                                    Edit Work Order sewing
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo sewing.delete" name="permissions[]" value="wo sewing.delete" />
                                                <label class="form-check-label" for="wo sewing.delete">
                                                    Delete Work Order sewing
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Work Order Setting -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Work Order setting</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo setting.index" name="permissions[]" value="wo setting.index" />
                                                <label class="form-check-label" for="wo setting.index">
                                                    View Work Order setting
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo setting.edit" name="permissions[]" value="wo setting.edit" />
                                                <label class="form-check-label" for="wo setting.edit">
                                                    Edit Work Order setting
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo setting.delete" name="permissions[]" value="wo setting.delete" />
                                                <label class="form-check-label" for="wo setting.delete">
                                                    Delete Work Order setting
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Work Order Lipatan -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Work Order lipatan</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo lipatan.index" name="permissions[]" value="wo lipatan.index" />
                                                <label class="form-check-label" for="wo lipatan.index">
                                                    View Work Order lipatan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo lipatan.edit" name="permissions[]" value="wo lipatan.edit" />
                                                <label class="form-check-label" for="wo lipatan.edit">
                                                    Edit Work Order lipatan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo lipatan.delete" name="permissions[]" value="wo lipatan.delete" />
                                                <label class="form-check-label" for="wo lipatan.delete">
                                                    Delete Work Order lipatan
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Work Order Packing -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Work Order packing</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo packing.index" name="permissions[]" value="wo packing.index" />
                                                <label class="form-check-label" for="wo packing.index">
                                                    View Work Order packing
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo packing.edit" name="permissions[]" value="wo packing.edit" />
                                                <label class="form-check-label" for="wo packing.edit">
                                                    Edit Work Order packing
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="wo packing.delete" name="permissions[]" value="wo packing.delete" />
                                                <label class="form-check-label" for="wo packing.delete">
                                                    Delete Work Order packing
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Pengiriman Online-->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Pengiriman Barang Gudang Online</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman online.index" name="permissions[]" value="pengiriman online.index" />
                                                <label class="form-check-label" for="pengiriman online.index">
                                                    View Pengiriman Barang Gudang Online
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman online.create" name="permissions[]" value="pengiriman online.create" />
                                                <label class="form-check-label" for="pengiriman online.create">
                                                    Create Pengiriman Barang Gudang Online
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman online.edit" name="permissions[]" value="pengiriman online.edit" />
                                                <label class="form-check-label" for="pengiriman online.edit">
                                                    Edit Pengiriman Barang Gudang Online
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman online.delete" name="permissions[]" value="pengiriman online.delete" />
                                                <label class="form-check-label" for="pengiriman online.delete">
                                                    Delete Pengiriman Barang Gudang Online
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Penerimaan -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Penerimaan Barang Gudang Online</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan online.index" name="permissions[]" value="penerimaan online.index" />
                                                <label class="form-check-label" for="penerimaan online.index">
                                                    View Penerimaan Barang Gudang Online
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan online.create" name="permissions[]" value="penerimaan online.create" />
                                                <label class="form-check-label" for="penerimaan online.create">
                                                    Create Penerimaan Barang Gudang Online
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan online.edit" name="permissions[]" value="penerimaan online.edit" />
                                                <label class="form-check-label" for="penerimaan online.edit">
                                                    Edit Penerimaan Barang Gudang Online
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan online.delete" name="permissions[]" value="penerimaan online.delete" />
                                                <label class="form-check-label" for="penerimaan online.delete">
                                                    Delete Penerimaan Barang Gudang Online
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Qc Monitoring -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Qc Monitoring</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="qc monitoring.index" name="permissions[]" value="qc monitoring.index" />
                                                <label class="form-check-label" for="qc monitoring.index">
                                                    View Qc Monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="qc monitoring.create" name="permissions[]" value="qc monitoring.create" />
                                                <label class="form-check-label" for="qc monitoring.create">
                                                    Create Qc Monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="qc monitoring.edit" name="permissions[]" value="qc monitoring.edit" />
                                                <label class="form-check-label" for="qc monitoring.edit">
                                                    Edit Qc Monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="qc monitoring.delete" name="permissions[]" value="qc monitoring.delete" />
                                                <label class="form-check-label" for="qc monitoring.delete">
                                                    Delete Qc Monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="qc monitoring.print" name="permissions[]" value="qc monitoring.print" />
                                                <label class="form-check-label" for="qc monitoring.print">
                                                    Print Qc Monitoring
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- sewing monitoring -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Sewing monitoring</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sewing monitoring.index" name="permissions[]" value="sewing monitoring.index" />
                                                <label class="form-check-label" for="sewing monitoring.index">
                                                    View sewing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sewing monitoring.create" name="permissions[]" value="sewing monitoring.create" />
                                                <label class="form-check-label" for="sewing monitoring.create">
                                                    Create sewing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sewing monitoring.edit" name="permissions[]" value="sewing monitoring.edit" />
                                                <label class="form-check-label" for="sewing monitoring.edit">
                                                    Edit sewing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sewing monitoring.delete" name="permissions[]" value="sewing monitoring.delete" />
                                                <label class="form-check-label" for="sewing monitoring.delete">
                                                    Delete sewing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sewing monitoring.print" name="permissions[]" value="sewing monitoring.print" />
                                                <label class="form-check-label" for="sewing monitoring.print">
                                                    Print sewing monitoring
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                
                                <!-- setting monitoring -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Setting monitoring</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="setting monitoring.index" name="permissions[]" value="setting monitoring.index" />
                                                <label class="form-check-label" for="setting monitoring.index">
                                                    View setting monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="setting monitoring.create" name="permissions[]" value="setting monitoring.create" />
                                                <label class="form-check-label" for="setting monitoring.create">
                                                    Create setting monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="setting monitoring.edit" name="permissions[]" value="setting monitoring.edit" />
                                                <label class="form-check-label" for="setting monitoring.edit">
                                                    Edit setting monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="setting monitoring.delete" name="permissions[]" value="setting monitoring.delete" />
                                                <label class="form-check-label" for="setting monitoring.delete">
                                                    Delete setting monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="setting monitoring.print" name="permissions[]" value="setting monitoring.print" />
                                                <label class="form-check-label" for="setting monitoring.print">
                                                    Print setting monitoring
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Lipatan monitoring -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Lipatan monitoring</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="lipatan monitoring.index" name="permissions[]" value="lipatan monitoring.index" />
                                                <label class="form-check-label" for="lipatan monitoring.index">
                                                    View lipatan monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="lipatan monitoring.create" name="permissions[]" value="lipatan monitoring.create" />
                                                <label class="form-check-label" for="lipatan monitoring.create">
                                                    Create lipatan monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="lipatan monitoring.edit" name="permissions[]" value="lipatan monitoring.edit" />
                                                <label class="form-check-label" for="lipatan monitoring.edit">
                                                    Edit lipatan monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="lipatan monitoring.delete" name="permissions[]" value="lipatan monitoring.delete" />
                                                <label class="form-check-label" for="lipatan monitoring.delete">
                                                    Delete lipatan monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="lipatan monitoring.print" name="permissions[]" value="lipatan monitoring.print" />
                                                <label class="form-check-label" for="lipatan monitoring.print">
                                                    Print lipatan monitoring
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- packing monitoring -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">packing monitoring</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="packing monitoring.index" name="permissions[]" value="packing monitoring.index" />
                                                <label class="form-check-label" for="packing monitoring.index">
                                                    View packing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="packing monitoring.create" name="permissions[]" value="packing monitoring.create" />
                                                <label class="form-check-label" for="packing monitoring.create">
                                                    Create packing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="packing monitoring.edit" name="permissions[]" value="packing monitoring.edit" />
                                                <label class="form-check-label" for="packing monitoring.edit">
                                                    Edit packing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="packing monitoring.delete" name="permissions[]" value="packing monitoring.delete" />
                                                <label class="form-check-label" for="packing monitoring.delete">
                                                    Delete packing monitoring
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="packing monitoring.print" name="permissions[]" value="packing monitoring.print" />
                                                <label class="form-check-label" for="packing monitoring.print">
                                                    Print packing monitoring
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- report gudang bahan baku -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">report gudang bahan baku</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report gudang bahan baku.index" name="permissions[]" value="report gudang bahan baku.index" />
                                                <label class="form-check-label" for="report gudang bahan baku.index">
                                                    View report gudang bahan baku
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report gudang bahan baku.create" name="permissions[]" value="report gudang bahan baku.create" />
                                                <label class="form-check-label" for="report gudang bahan baku.create">
                                                    Create report gudang bahan baku
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report gudang bahan baku.edit" name="permissions[]" value="report gudang bahan baku.edit" />
                                                <label class="form-check-label" for="report gudang bahan baku.edit">
                                                    Edit report gudang bahan baku
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report gudang bahan baku.delete" name="permissions[]" value="report gudang bahan baku.delete" />
                                                <label class="form-check-label" for="report gudang bahan baku.delete">
                                                    Delete report gudang bahan baku
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report gudang bahan baku.print" name="permissions[]" value="report gudang bahan baku.print" />
                                                <label class="form-check-label" for="report gudang bahan baku.print">
                                                    Print report gudang bahan baku
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- rekomendasi gudang bahan baku -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Rekomendasi Artikel</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="rekomendasi benang.index" name="permissions[]" value="rekomendasi benang.index" />
                                                <label class="form-check-label" for="rekomendasi benang.index">
                                                    View Rekomendasi Artikel
                                                </label>
                                            </div>

                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-content border-dark my-15"><span class="w-250px fw-bolder">Menu CRM</span></div>

                                <!-- Sales Order -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">PO Sales</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.index" name="permissions[]" value="sales order.index" />
                                                <label class="form-check-label" for="sales order.index">
                                                    View Sales PO
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.create" name="permissions[]" value="sales order.create" />
                                                <label class="form-check-label" for="sales order.create">
                                                    Create Sales PO
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.edit" name="permissions[]" value="sales order.edit" />
                                                <label class="form-check-label" for="sales order.edit">
                                                    Edit Sales PO
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.delete" name="permissions[]" value="sales order.delete" />
                                                <label class="form-check-label" for="sales order.delete">
                                                    Delete Sales PO
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.asup_approval" name="permissions[]" value="sales order.asup_approval" />
                                                <label class="form-check-label" for="sales order.asup_approval">
                                                    Approval Asup
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.rsm_approval" name="permissions[]" value="sales order.rsm_approval" />
                                                <label class="form-check-label" for="sales order.rsm_approval">
                                                    Approval RSM
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.admin_approval" name="permissions[]" value="sales order.admin_approval" />
                                                <label class="form-check-label" for="sales order.admin_approval">
                                                    Approval Admin Cabang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="sales order.accounting_approval" name="permissions[]" value="sales order.accounting_approval" />
                                                <label class="form-check-label" for="sales order.accounting_approval">
                                                    Approval Akunting
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- LiniMasa -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Linimasa Sales</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="linimasa.index" name="permissions[]" value="linimasa.index" />
                                                <label class="form-check-label" for="linimasa.index">
                                                    View Linimasa Sales
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="linimasa.maps" name="permissions[]" value="linimasa.maps" />
                                                <label class="form-check-label" for="linimasa.maps">
                                                    Maps Linimasa Sales
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Rekap Absensi Sales -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Rekap Absensi Sales</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="rekap absensi sales.index" name="permissions[]" value="rekap absensi sales.index" />
                                                <label class="form-check-label" for="rekap absensi sales.index">
                                                    View Rekap Absensi Sales
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Report Sales -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Report Sales</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report sales.index" name="permissions[]" value="report sales.index" />
                                                <label class="form-check-label" for="report sales.index">
                                                    View Report Sales
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report sales.maps" name="permissions[]" value="report sales.maps" />
                                                <label class="form-check-label" for="report sales.maps">
                                                    Maps Report Sales
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="report sales.excel" name="permissions[]" value="report sales.excel" />
                                                <label class="form-check-label" for="report sales.excel">
                                                    Export Excel Report Sales
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Tracking Mapping Sales -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Tracking Mapping Sales</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="tracking mapping sales.index" name="permissions[]" value="tracking mapping sales.index" />
                                                <label class="form-check-label" for="tracking mapping sales.index">
                                                    View Tracking Mapping Sales
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="tracking mapping sales.maps" name="permissions[]" value="tracking mapping sales.maps" />
                                                <label class="form-check-label" for="tracking mapping sales.maps">
                                                    Maps Tracking Mapping Sales
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- List Send -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">List Penagihan</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="listSend.index" name="permissions[]" value="listSend.index" />
                                                <label class="form-check-label" for="listSend.index">
                                                    View List Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="listSend.create" name="permissions[]" value="listSend.create" />
                                                <label class="form-check-label" for="listSend.create">
                                                    Create List Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="listSend.edit" name="permissions[]" value="listSend.edit" />
                                                <label class="form-check-label" for="listSend.edit">
                                                    Edit List Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="listSend.delete" name="permissions[]" value="listSend.delete" />
                                                <label class="form-check-label" for="listSend.delete">
                                                    Delete List Penagihan
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- List Send -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Verifikasi Penagihan</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="payment verification.index" name="permissions[]" value="payment verification.index" />
                                                <label class="form-check-label" for="payment verification.index">
                                                    View Verifikasi Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="payment verification.create" name="permissions[]" value="payment verification.create" />
                                                <label class="form-check-label" for="payment verification.create">
                                                    Create Verifikasi Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="payment verification.edit" name="permissions[]" value="payment verification.edit" />
                                                <label class="form-check-label" for="payment verification.edit">
                                                    Edit Verifikasi Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="payment verification.delete" name="permissions[]" value="payment verification.delete" />
                                                <label class="form-check-label" for="payment verification.delete">
                                                    Delete Verifikasi Penagihan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="payment verification.verifikasi" name="permissions[]" value="payment verification.verifikasi" />
                                                <label class="form-check-label" for="payment verification.verifikasi">
                                                    Approval Verifikasi Penagihan
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-content border-dark my-15"><span class="w-250px fw-bolder">Menu Inventory</span></div>
                                <!-- Pengiriman -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Pengiriman Barang (Manual)</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman inventory.index" name="permissions[]" value="pengiriman inventory.index" />
                                                <label class="form-check-label" for="pengiriman inventory.index">
                                                    View Pengiriman Barang (Manual)
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman inventory.create" name="permissions[]" value="pengiriman inventory.create" />
                                                <label class="form-check-label" for="pengiriman inventory.create">
                                                    Create Pengiriman Barang (Manual)
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman inventory.edit" name="permissions[]" value="pengiriman inventory.edit" />
                                                <label class="form-check-label" for="pengiriman inventory.edit">
                                                    Edit Pengiriman Barang (Manual)
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="pengiriman inventory.delete" name="permissions[]" value="pengiriman inventory.delete" />
                                                <label class="form-check-label" for="pengiriman inventory.delete">
                                                    Delete Pengiriman Barang (Manual)
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Retur Pengiriman -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Retur Pengiriman Barang</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpengiriman inventory.index" name="permissions[]" value="returpengiriman inventory.index" />
                                                <label class="form-check-label" for="returpengiriman inventory.index">
                                                    View Retur Pengiriman Barang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpengiriman inventory.create" name="permissions[]" value="returpengiriman inventory.create" />
                                                <label class="form-check-label" for="returpengiriman inventory.create">
                                                    Create Retur Pengiriman Barang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpengiriman inventory.edit" name="permissions[]" value="returpengiriman inventory.edit" />
                                                <label class="form-check-label" for="returpengiriman inventory.edit">
                                                    Edit Retur Pengiriman Barang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpengiriman inventory.delete" name="permissions[]" value="returpengiriman inventory.delete" />
                                                <label class="form-check-label" for="returpengiriman inventory.delete">
                                                    Delete Retur Pengiriman Barang
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Penerimaan -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Penerimaan Barang (Manual)</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan inventory.index" name="permissions[]" value="penerimaan inventory.index" />
                                                <label class="form-check-label" for="penerimaan inventory.index">
                                                    View Penerimaan Barang (Manual)
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan inventory.create" name="permissions[]" value="penerimaan inventory.create" />
                                                <label class="form-check-label" for="penerimaan inventory.create">
                                                    Create Penerimaan Barang (Manual)
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan inventory.edit" name="permissions[]" value="penerimaan inventory.edit" />
                                                <label class="form-check-label" for="penerimaan inventory.edit">
                                                    Edit Penerimaan Barang (Manual)
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="penerimaan inventory.delete" name="permissions[]" value="penerimaan inventory.delete" />
                                                <label class="form-check-label" for="penerimaan inventory.delete">
                                                    Delete Penerimaan Barang (Manual)
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Retur Penerimaan -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Retur Penerimaan Barang</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpenerimaan inventory.index" name="permissions[]" value="returpenerimaan inventory.index" />
                                                <label class="form-check-label" for="returpenerimaan inventory.index">
                                                    View Retur Penerimaan Barang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpenerimaan inventory.create" name="permissions[]" value="returpenerimaan inventory.create" />
                                                <label class="form-check-label" for="returpenerimaan inventory.create">
                                                    Create Retur Penerimaan Barang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpenerimaan inventory.edit" name="permissions[]" value="returpenerimaan inventory.edit" />
                                                <label class="form-check-label" for="returpenerimaan inventory.edit">
                                                    Edit Retur Penerimaan Barang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="returpenerimaan inventory.delete" name="permissions[]" value="returpenerimaan inventory.delete" />
                                                <label class="form-check-label" for="returpenerimaan inventory.delete">
                                                    Delete Retur Penerimaan Barang
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Stock Opname Inventory -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">StockOpname</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname inventory.index" name="permissions[]" value="stockopname inventory.index" />
                                                <label class="form-check-label" for="stockopname inventory.index">
                                                    View StockOpname
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname inventory.create" name="permissions[]" value="stockopname inventory.create" />
                                                <label class="form-check-label" for="stockopname inventory.create">
                                                    Create StockOpname
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname inventory.edit" name="permissions[]" value="stockopname inventory.edit" />
                                                <label class="form-check-label" for="stockopname inventory.edit">
                                                    Edit StockOpname
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname inventory.delete" name="permissions[]" value="stockopname inventory.delete" />
                                                <label class="form-check-label" for="stockopname inventory.delete">
                                                    Delete StockOpname
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Stock Opname Manufacture -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">StockOpname Manufacture</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname manufacture.index" name="permissions[]" value="stockopname manufacture.index" />
                                                <label class="form-check-label" for="stockopname manufacture.index">
                                                    View StockOpname Manufacture</h3>
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname manufacture.create" name="permissions[]" value="stockopname manufacture.create" />
                                                <label class="form-check-label" for="stockopname manufacture.create">
                                                    Create StockOpname Manufacture</h3>
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname manufacture.edit" name="permissions[]" value="stockopname manufacture.edit" />
                                                <label class="form-check-label" for="stockopname manufacture.edit">
                                                    Edit StockOpname Manufacture</h3>
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname manufacture.delete" name="permissions[]" value="stockopname manufacture.delete" />
                                                <label class="form-check-label" for="stockopname manufacture.delete">
                                                    Delete StockOpname Manufacture</h3>
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Stock Opname Online -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">StockOpname Online</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname online.index" name="permissions[]" value="stockopname online.index" />
                                                <label class="form-check-label" for="stockopname online.index">
                                                    View StockOpname Online</h3>
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname online.create" name="permissions[]" value="stockopname online.create" />
                                                <label class="form-check-label" for="stockopname online.create">
                                                    Create StockOpname Online</h3>
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname online.edit" name="permissions[]" value="stockopname online.edit" />
                                                <label class="form-check-label" for="stockopname online.edit">
                                                    Edit StockOpname Online</h3>
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="stockopname online.delete" name="permissions[]" value="stockopname online.delete" />
                                                <label class="form-check-label" for="stockopname online.delete">
                                                    Delete StockOpname Online</h3>
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-content border-dark my-15"><span class="w-250px fw-bolder">Menu Akunting</span></div>

                                <!-- Jurnal umum -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Jurnal Umum</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="jurnal_umum.index" name="permissions[]" value="jurnal umum.index" />
                                                <label class="form-check-label" for="jurnal_umum.index">
                                                    View Jurnal Umum
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="jurnal_umum.create" name="permissions[]" value="jurnal umum.create" />
                                                <label class="form-check-label" for="jurnal_umum.create">
                                                    Create Jurnal Umum
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="jurnal_umum.edit" name="permissions[]" value="jurnal umum.edit" />
                                                <label class="form-check-label" for="jurnal_umum.edit">
                                                    Edit Jurnal Umum
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="jurnal_umum.delete" name="permissions[]" value="jurnal umum.delete" />
                                                <label class="form-check-label" for="jurnal_umum.delete">
                                                    Delete Jurnal Umum
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="jurnal_umum.finance_director_approval" name="permissions[]" value="jurnal umum.finance_director_approval" />
                                                <label class="form-check-label" for="jurnal_umum.finance_director_approval">
                                                    Approval Posting
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Akun Perkiraan -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Akun Perkiraan</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="akun_perkiraan.index" name="permissions[]" value="akun perkiraan.index" />
                                                <label class="form-check-label" for="akun_perkiraan.index">
                                                    View akun perkiraan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="akun_perkiraan.create" name="permissions[]" value="akun perkiraan.create" />
                                                <label class="form-check-label" for="akun_perkiraan.create">
                                                    Create akun perkiraan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="akun_perkiraan.edit" name="permissions[]" value="akun perkiraan.edit" />
                                                <label class="form-check-label" for="akun_perkiraan.edit">
                                                    Edit akun perkiraan
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="akun_perkiraan.delete" name="permissions[]" value="akun perkiraan.delete" />
                                                <label class="form-check-label" for="akun_perkiraan.delete">
                                                    Delete akun perkiraan
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Daftar Hutang -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Daftar Hutang</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="daftar hutang.index" name="permissions[]" value="daftar hutang.index" />
                                                <label class="form-check-label" for="daftar hutang.index">
                                                    View daftar hutang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="daftar hutang.create" name="permissions[]" value="daftar hutang.create" />
                                                <label class="form-check-label" for="daftar hutang.create">
                                                    Create daftar hutang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="daftar hutang.edit" name="permissions[]" value="daftar hutang.edit" />
                                                <label class="form-check-label" for="daftar hutang.edit">
                                                    Edit daftar hutang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="daftar hutang.delete" name="permissions[]" value="daftar hutang.delete" />
                                                <label class="form-check-label" for="daftar hutang.delete">
                                                    Delete daftar hutang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="daftar hutang.payment" name="permissions[]" value="daftar hutang.payment" />
                                                <label class="form-check-label" for="daftar hutang.payment">
                                                    Pembayaran hutang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="daftar hutang.aging" name="permissions[]" value="daftar hutang.aging" />
                                                <label class="form-check-label" for="daftar hutang.aging">
                                                    Aging Report
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Input Hutang -->
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card shadow-lg">
                                        <div class="card-header">
                                            <h3 class="card-title">Input Hutang</h3>
                                            <div class="card-toolbar">
                                                <button type="button" class="btn btn-sm btn-light">
                                                    Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="input hutang.index" name="permissions[]" value="input hutang.index" />
                                                <label class="form-check-label" for="input hutang.index">
                                                    View Input hutang
                                                </label>
                                            </div>

                                            <div class="form-check form-check-custom form-check-solid form-check-sm mb-lg-4">
                                                <input class="form-check-input permission-group" type="checkbox" id="input hutang.create" name="permissions[]" value="input hutang.create" />
                                                <label class="form-check-label" for="input hutang.create">
                                                    Create Input hutang
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>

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

        // Update "Select All" checkbox when individual permissions change
        $('.permission-group').change(function() {
            var allChecked = $('.permission-group:checked').length === $('.permission-group').length;
            $('#select-all').prop('checked', allChecked);
        });
    });

</script>
@endpush
