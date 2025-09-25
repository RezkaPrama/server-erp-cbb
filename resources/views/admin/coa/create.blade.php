@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
  
    <div class="mb-13 text-center">
        <h1 class="mb-3">Input Coa</h1>
    </div>


    <form class="row g-3" action="{{ route('coa.simpan') }}" method="POST">
        @csrf
        <div class="col-md-6">
          <label for="idcoakategori" class="form-label"><span class="required">Id Coa Kategori</span></label>
          <input type="number" name="id_coa_category" id="id_coa_category" value="{{ old('id_coa_category') }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="parentid" class="form-label"><span class="required">Parent ID</span></label>
            <input type="text" name="parent_id" id="parent_id" value="{{ old('parent_id') }}" class="form-control">
          </div>
        <div class="col-12">
          <label for="code" class="form-label"><span class="required">Code</span></label>
          <input type="text" name="code" class="form-control" value="{{ old('code') }}">
        </div>
        <div class="col-12">
          <label for="namacoa" class="form-label"><span class="required">Nama Coa</span></label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>
        <div class="col-md-4">
          <label for="deskripsi" class="form-label"><span class="required">Deskripsi</span></label>
          <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}">
        </div>
        
        <div class="col-md-4">
          <label for="balance" class="form-label"><span class="required">Balance</span></label>
          <input type="number" name="balance" value="{{ old('balance') }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label for="status" class="form-label"><span class="required">Status</span></label>
            <select id="inputState" class="form-select">
              <option selected>Select...</option>
              <option value="Draft">Draft</option>
              <option value="Aktif">Aktif</option>          
          </select>
          </div>
        
        <div class="col-12">
          <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Simpan </button>
          <button type="reset" class="btn btn-danger"><i class="fas fa-undo"></i> Reset </button>
        </div>
      </form>
</div>
@endsection


