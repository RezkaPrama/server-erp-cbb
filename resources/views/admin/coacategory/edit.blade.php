@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Edit Coa Category</h1>
    </div>
    <form action="{{ route('coacategory.ubah', $m_coacategory->id_coa_category ) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="idkategori" class="form-label">Nama Coa Category</label>
            <input type="text" name="name" value="{{ $m_coacategory->name }}" class="form-control">
          </div>
          <div class="mb-3">
            <label for="kategori" class="form-label">Deskripsi</label>
            <input type="text" name="description" class="form-control" value="{{ $m_coacategory->description }}">
          </div>

          <div class="text-left">
            <a href="{{ url('/admin/coacategory_show') }}" class="btn btn-warning"><i class="fa fa-undo"></i>Kembali</a>
            <button type="submit" class="btn btn-success"><i class="fa fa-pen"></i>Ubah</button>
        </div>
    </form>

</div>
@endsection


