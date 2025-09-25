@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
  
        <div class="mb-13 text-center">
            <h1 class="mb-3">Input Merk</h1>
        </div>
     
            <form action="{{ route('merk.simpan') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <span class="required d-block text-start ms-1">Id Merk</span>
                    <input type="idmerk" name="idmerk" value="{{ old('idmerk') }}" class="form-control" id="idkategori">
                </div>

                <div class="mb-3">
                    <span class="required d-block text-start ms-1">Merk</span>
                    <input type="text" class="form-control" id="merk" name="merk" value="{{ old('merk') }}">
                </div>

                    <div class="col-12 d-flex justify-content-start">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Simpan </button>
                        <button type="reset" class="btn btn-danger"><i class="fas fa-undo"></i> Reset </button>
                    </div>

              </form>
</div>
@endsection


