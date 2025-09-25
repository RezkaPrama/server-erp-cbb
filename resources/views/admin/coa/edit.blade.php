@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
  
    <div class="mb-13 text-center">
        <h1 class="mb-3">Edit Coa</h1>
    </div>


    <form class="row g-3" action="{{ route('coa.ubah', $m_coa->id_coa) }}" method="POST">
        @csrf
        <div class="col-md-6">
          <label for="idcoakategori" class="form-label"><span class="required">Id Coa Kategori</span></label>
          <input type="number" name="id_coa_category" id="id_coa_category" value="{{ $m_coa->id_coa_category }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label for="parentid" class="form-label"><span class="required">Parent ID</span></label>
            <input type="text" name="parent_id" id="parent_id" value="{{ $m_coa->parent_id }}" class="form-control">
          </div>
        <div class="col-12">
          <label for="code" class="form-label"><span class="required">Code</span></label>
          <input type="text" name="code" class="form-control" value="{{ $m_coa->code }}">
        </div>
        <div class="col-12">
          <label for="namacoa" class="form-label"><span class="required">Nama Coa</span></label>
          <input type="text" name="name" class="form-control" value="{{ $m_coa->name }}">
        </div>
        <div class="col-md-4">
          <label for="inputCity" class="form-label"><span class="required">Deskripsi</span></label>
          <input type="text" class="form-control" name="description" value="{{ $m_coa->description }}">
        </div>
        
        <div class="col-md-4">
          <label for="balance" class="form-label"><span class="required">Balance</span></label>
          <input type="number" name="balance" value="{{ $m_coa->balance }}" class="form-control">
        </div>

        <div class="col-md-4">
          <label for="balance" class="form-label"><span class="required">Deskripsi</span></label>
          <select name="status" id="status" class="form-select">
            <option value="Draft" {{ $m_coa->status == 'Draft' ? 'selected' : '' }}>Draft</option>
            <option value="Aktif" {{ $m_coa->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        </select>
        </div>
    
        <div class="col-12">
          <a href="{{ url('/admin/coa_show') }}" class="btn btn-warning"><i class="fas fa-undo"></i> Kembali </a>
          <button type="submit" class="btn btn-success"><i class="fas fa-pen"></i> Ubah </button>
        </div>
      </form>
</div>
@endsection


