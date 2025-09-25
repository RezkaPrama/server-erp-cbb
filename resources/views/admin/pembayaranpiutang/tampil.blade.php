@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Detail Pembayaran Piutang</h1>
    </div>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="modal-body">
      <form action="{{ route('pembayaranpiutang.lihat', $piutangs->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="" class="form-label">Nama User</label>
            <input type="text" class="form-control" value="">
          </div>
          <div class="mb-3">
            <label for="tgl_terima" class="form-label">Tanggal Terima</label>
            <input type="date" class="form-control" id="tgl_terima" name="tgl_terima" value="{{ $piutangs->tgl_terima }}" readonly>
          </div>
          <div class="mb-3">
              <label for="no_piutang" class="form-label">No Piutang</label>
              <input type="text" class="form-control" id="no_piutang" name="no_piutang" placeholder="Diisi Menggunakan Nomor Piutang" value="{{ $piutangs->no_piutang }}" readonly>
          </div>
          <div class="mb-3">
              <label for="no_faktur" class="form-label">No Faktur</label>
              <input type="text" class="form-control" id="no_faktur" name="no_faktur" value="{{ $piutangs->no_faktur }}" readonly>
          </div>
          <div class="mb-3">
              <label for="tgl_input_penjualan" class="form-label">Tanggal Input Penjualan</label>
              <input type="text" class="form-control" name="tgl_input_penjualan" id="tgl_input_penjualan" value="{{ $piutangs->tgl_input_penjualan }}" readonly>
          </div>
          <div class="mb-3">
            <label for="periode" class="form-label">Periode</label>
            <input type="text" class="form-control" id="periode" name="periode" value="{{ $piutangs->periode }}" readonly>
          </div>
          <div class="mb-3">
            <label for="idemployee" class="form-label">ID Employee</label>
            <input type="text" class="form-control" id="idemployee" name="idemployee" value="{{ $piutangs->idemployee }}" readonly>
          </div>
          <div class="mb-3">
            <label for="id_cust" class="form-label">ID Cust</label>
            <input type="text" class="form-control" id="id_cust" name="id_cust" value="{{ $piutangs->id_cust }}" readonly>
          </div>
          <div class="mb-3">
            <label for="j_transaksi" class="form-label">Jenis Transaksi</label>
            <input type="text" class="form-control" id="j_transaksi" name="j_transaksi" value="{{ $piutangs->j_transaksi }}" readonly>
          </div>
          <div class="mb-3">
              <label for="bruto" class="form-label">Bruto</label>
              <input type="text" class="form-control" id="bruto" name="bruto" value="{{ $piutangs->bruto }}" readonly>
          </div>
          <div class="mb-3">
            <label for="diskon1" class="form-label">Diskon1</label>
            <input type="text" class="form-control" id="diskon1" name="diskon1" value="{{ $piutangs->diskon1 }}" readonly>
          </div>
          <div class="mb-3">
            <label for="diskon2" class="form-label">Diskon2</label>
            <input type="text" class="form-control" id="diskon2" name="diskon2" value="{{ $piutangs->diskon2 }}" readonly>
          </div>
          <div class="mb-3">
            <label for="netto" class="form-label">Netto</label>
            <input type="text" class="form-control" id="netto" name="netto" value="{{ $piutangs->netto }}" readonly>
          </div>
          <div class="mb-3">
            <label for="hpp" class="form-label">HPP</label>
            <input type="text" class="form-control" id="hpp" name="hpp" value="{{ $piutangs->hpp }}" readonly>
          </div>
          <div class="mb-3">
            <label for="stpiutang" class="form-label">STPiutang</label>
            <input type="text" class="form-control" id="stpiutang" name="stpiutang" value="{{ $piutangs->stpiutang }}" readonly>
          </div>
          <div class="modal-footer">
            <a href="{{ url('/admin/pembayaranpiutang_show') }}" class="btn btn-warning"><i class="fa fa-undo"></i>Kembali</a>
          </div>
        </form>
  </div>

</div>
@endsection


