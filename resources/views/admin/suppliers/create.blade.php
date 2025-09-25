@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Input Supplier</h1>
    </div>


    <form class="row g-3" action="{{ route('suppliers.simpan') }}" method="POST">
        @csrf
        <div class="col-md-6">
          <label for="idjenistoko" class="form-label"><span class="required">Id Jenis Toko</span></label>
          <input type="text" name="id_jenis_toko" class="form-control" value="{{ old('id_jenis_toko') }}">
        </div>
        <div class="col-md-6">
          <label for="register" class="form-label"><span class="required">Register</span></label>
          <input type="text" name="register" class="form-control" value="{{ old('register') }}">
        </div>
        <div class="col-md-6">
            <label for="namasupplier" class="form-label"><span class="required">Nama Supplier</span></label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
        </div>
          <div class="col-md-6">
            <label for="idkota" class="form-label"><span class="required">Alamat</span></label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
          </div>
          <div class="col-md-6">
            <label for="kodecabang" class="form-label"><span class="required">Kode Cabang</span></label>
            <input type="text" name="kode_cab" class="form-control" value="{{ old('kode_cab') }}">
          </div>
          <div class="col-md-6">
            <label for="inputPassword4" class="form-label"><span class="required">Telepon</span></label>
            <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}">
          </div>
        <div class="col-12">
          <label for="teleponpemilik" class="form-label"><span class="required">Telepon Pemilik</span></label>
          <input type="text" name="telepon_pemilik" class="form-control" value="{{ old('telepon_pemilik') }}">
        </div>
        
        <div class="col-12">
          <label for="inputAddress2" class="form-label"><span class="required">Kode Rayon</span></label>
          <input type="text" name="kode_rayon" class="form-control" value="{{ old('kode_rayon') }}">
        </div>
        <div class="col-12">
            <label for="top" class="form-label"><span class="required">TOP</span></label>
            <input type="text" name="top" class="form-control" value="{{ old('top') }}">
          </div>
          <div class="col-12">
            <label for="inputAddress2" class="form-label"><span class="required">Nama Pemilik</span></label>
            <input type="text" name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik') }}">
          </div>
          <div class="col-12">
            <label for="kecamatan" class="form-label"><span class="required">Kecamatan</span></label>
            <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}">
          </div>
          <div class="col-12">
            <label for="status" class="form-label"><span class="required">Status</span></label>
            <input type="text" name="status" class="form-control" value="{{ old('status') }}">
          </div>
        <div class="col-md-4">
          <label for="blokir" class="form-label">Blokir<span class="required"></span></label>
          <input type="text" name="blokir" class="form-control" value="{{ old('blokir') }}">
        </div>
        
        <div class="col-md-4">
          <label for="inputZip" class="form-label">KTP<span class="required"></span></label>
          <input type="number" name="ktp" class="form-control" value="{{ old('ktp') }}">
        </div>
        <div class="col-md-4">
            <label for="inputZip" class="form-label">Kelurahan<span class="required"></span></label>
            <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan') }}">
        </div>
        <div class="col-md-12">
          <label for="inputZip" class="form-label">Provinsi<span class="required"></span></label>
          <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi') }}">
      </div>
        
        
        <div class="col-12">
          <button type="reset" class="btn btn-danger"><i class="fas fa-undo"></i> Reset </button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Simpan </button>
          </div>
      </form>
</div>
@endsection


