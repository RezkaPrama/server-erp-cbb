@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Edit Kategori</h1>
    </div>
    <form action="{{ route('kategori.ubah', $m_kategori->id ) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="idkategori" class="form-label">ID Kategori</label>
            <input type="text" name="idkategori" value="{{ $m_kategori->idkategori }}" class="form-control">
          </div>
          <div class="mb-3">
            <label for="kategori" class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ $m_kategori->kategori }}">
          </div>

          <div class="text-left">
            <a href="{{ url('/admin/kategori_show') }}" class="btn btn-warning"><i class="fa fa-undo"></i>Kembali</a>
            <button type="submit" class="btn btn-success"><i class="fa fa-pen"></i>Ubah</button>
          </div>
    </form>

</div>
@endsection


