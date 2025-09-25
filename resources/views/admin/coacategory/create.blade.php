@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <!--begin:Form-->
    
        @csrf
        <!--begin::Heading-->
        <div class="mb-13 text-center">
            <!--begin::Title-->
            <h1 class="mb-3">Input Coa Category</h1>
            <!--end::Title-->
            <!--begin::Description-->
            <div class="text-muted fw-bold fs-5">
            <!--end::Description-->
        </div>
        <!--end::Heading-->
        <!--begin::Input group-->
        <form action="{{ route('coacategory.simpan') }}" method="POST">
            @csrf
        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Nama Coa Category</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control form-control-solid" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Deskripsi</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="description" class="form-control form-control-solid" value="{{ old('description') }}" />
        </div>

        <div class="text-center">
            <button type="reset" class="btn btn-danger"><i class="fa fa-undo"></i>Reset</button>
            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i>Simpan</button>
        </div>
        <!--end::Actions-->
    </form>
    <!--end:Form-->
</div>
@endsection


