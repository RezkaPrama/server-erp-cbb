@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Input Supplier</h1>
    </div>


    <form class="row g-3" action="{{ route('suppliers.ubah', $m_suppliers->id) }}" method="POST">
        @csrf
        <div class="col-md-6">
          <label for="idjenistoko" class="form-label"><span class="required">Id Jenis Toko</span></label>
          <input type="text" name="id_jenis_toko" class="form-control" value="{{ $m_suppliers->id_jenis_toko }}">
        </div>
        <div class="col-md-6">
          <label for="register" class="form-label"><span class="required">Register</span></label>
          <input type="text" name="register" class="form-control" value="{{ $m_suppliers->register }}">
        </div>
        <div class="col-md-6">
            <label for="namasupplier" class="form-label"><span class="required">Nama Supplier</span></label>
            <input type="text" name="nama" class="form-control" value="{{ $m_suppliers->nama }}">
        </div>
        <div class="col-md-6">
          <label for="idkota" class="form-label"><span class="required">ID Kota</span></label>
          <input type="text" name="idkota" class="form-control" value="{{ $m_suppliers->idkota }}">
      </div>
          <div class="col-md-6">
            <label for="kodecabang" class="form-label"><span class="required">Kode Cabang</span></label>
            <input type="text" name="kode_cab" class="form-control" value="{{ $m_suppliers->kode_cab }}">
          </div>
          <div class="col-md-6">
            <label for="inputPassword4" class="form-label"><span class="required">Telepon</span></label>
            <input type="text" name="telepon" class="form-control" value="{{ $m_suppliers->telepon }}">
          </div>
        <div class="col-12">
          <label for="teleponpemilik" class="form-label"><span class="required">Telepon Pemilik</span></label>
          <input type="text" name="telepon_pemilik" class="form-control" value="{{ $m_suppliers->telepon_pemilik }}">
        </div>
        <div class="col-12">
          <label for="inputAddress2" class="form-label"><span class="required">Kode Rayon</span></label>
          <input type="text" name="kode_rayon" class="form-control" value="{{ $m_suppliers->kode_rayon  }}">
        </div>
        <div class="col-12">
            <label for="top" class="form-label"><span class="required">TOP</span></label>
            <input type="text" name="top" class="form-control" value="{{ $m_suppliers->top }}">
          </div>
          <div class="col-12">
            <label for="inputAddress2" class="form-label"><span class="required">Nama Pemilik</span></label>
            <input type="text" name="nama_pemilik" class="form-control" value="{{ $m_suppliers->nama_pemilik }}">
          </div>
          <div class="col-12">
            <label for="kecamatan" class="form-label"><span class="required">Kecamatan</span></label>
            <input type="text" name="kecamatan" class="form-control" value="{{ $m_suppliers->kecamatan }}">
          </div>
          <div class="col-12">
            <label for="status" class="form-label"><span class="required">Status</span></label>
            <input type="text" name="status" class="form-control" value="{{ $m_suppliers->status }}">
          </div>
        <div class="col-md-4">
          <label for="blokir" class="form-label">Blokir</label>
          <input type="text" name="blokir" class="form-control" value="{{ $m_suppliers->blokir }}">
        </div>
        
        <div class="col-md-4">
          <label for="inputZip" class="form-label">KTP</label>
          <input type="number" name="ktp" class="form-control" value="{{ $m_suppliers->ktp }}">
        </div>
        <div class="col-md-4">
            <label for="inputZip" class="form-label">Kelurahan</label>
            <input type="text" name="kelurahan" class="form-control" value="{{ $m_suppliers->kelurahan }}">
          </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label"><span class="required">Provinsi</span></label>
            <input class="form-control" type="text" name="provinsi" value="{{  $m_suppliers->provinsi }}" rows="3"></input>
          </div>
        
        <div class="col-12">
            <a href="{{ url('/admin/suppliers_show') }}" class="btn btn-warning"><i class="fas fa-undo"></i> Kembali </a>
            <button type="submit" class="btn btn-success"><i class="fas fa-pen"></i> Ubah </button>
          </div>
      </form>
</div>
@endsection


