@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Edit Merk</h1>
    </div>
    <form action="{{ route('merk.ubah', $m_merk->id ) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="idmerk" class="form-label">ID Merk</label>
            <input type="text" name="idmerk" value="{{ $m_merk->idmerk }}" class="form-control">
          </div>
          <div class="mb-3">
            <label for="merk" class="form-label">Merk</label>
            <input type="text" name="merk" class="form-control" value="{{ $m_merk->merk }}">
          </div>

          <div class="text-left">
            <a href="{{ url('/admin/merk_show') }}" class="btn btn-warning"><i class="fa fa-undo"></i>Kembali</a>
            <button type="submit" class="btn btn-success"><i class="fa fa-pen"></i>Ubah</button>
        </div>
    </form>

</div>
@endsection


