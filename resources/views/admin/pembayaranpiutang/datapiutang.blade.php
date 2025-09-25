@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Data Pembayaran Piutang</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tabel Pembayaran</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <style>
        body {
            padding-left: 20px;
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: white;
            color: black;
        }
        tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }
        tbody tr:nth-child(even) {
            background-color: #dcdcdc;
        }
        .dataTables_wrapper {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .dataTables_length,
        .dataTables_filter,
        .dataTables_paginate {
            margin-bottom: 10px;
        }
        .dataTables_info {
            padding: 5px 0;
            font-size: 14px;
            text-align: left;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }
        .search-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }
        .pagination {
            display: flex;
            justify-content: flex-end;
        }
        .btn {
            padding: 4px 6px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
        <i class="fa fa-plus"></i> Input Pembayaran Piutang
    </button>
    
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">Proses Pembayaran</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="modal-body">
                <form action="{{ route('pembayaranpiutang.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                      <label for="" class="form-label">Nama User</label>
                      <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="mb-3">
                      <label for="tanggal_bayar" class="form-label">Tanggal Bayar</label>
                      <input type="date" class="form-control" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar') }}">
                    </div>
                    <div class="mb-3">
                        <label for="no_piutang" class="form-label">No Piutang</label>
                        <input type="text" class="form-control" id="no_piutang" name="no_piutang" placeholder="Diisi Menggunakan Nomor Piutang" value="{{ old('no_piutang') }}">
                    </div>
                    <div class="mb-3">
                        <label for="no_penjualan" class="form-label">No Faktur</label>
                        <input type="text" class="form-control" id="no_penjualan" name="no_penjualan" value="{{ old('no_penjualan') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="netto" class="form-label">Netto</label>
                        <input type="text" class="form-control" id="netto_format" value="{{ old('netto') }}" readonly>
                        <input type="hidden" class="form-control" id="netto" name="netto">
                    </div>
                    <div class="mb-3">
                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-select">
                            <option value=""></option>
                            <option value="Cash">Cash</option>
                            <option value="Giro">Giro</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_bayar" class="form-label">Jumlah Bayar</label>
                        <input type="text" class="form-control" id="jumlah_bayar_format" value="{{ old('jumlah_bayar') }}">
                        <input type="hidden" class="form-control" id="jumlah_bayar" name="jumlah_bayar">
                    </div>
                    <div class="mb-3">
                        <label for="sisa_bayar" class="form-label">Sisa Bayar</label>
                        <input type="text" class="form-control" id="sisa_bayar_format" value="{{ old('sisa_bayar') }}" readonly>
                        <input type="hidden" class="form-control" id="sisa_bayar" name="sisa_bayar">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value=""></option>
                            <option value="Lunas">Lunas</option>
                            <option value="Pending">Pending</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" value="{{ old('keterangan') }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fa fa-undo"></i> Tutup </button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-check">  </i>  Simpan </button>
                    </div>
                  </form>
            </div>
         
        </div>
        </div>
    </div>
    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
    </div>
    
    <table id="qcTable" class="display">
        <thead>
            <tr>
                <th style="text-align: center;">No.</th>
                <th style="text-align: center;">Nama User</th>
                <th style="text-align: center;">Tanggal Bayar</th>
                <th style="text-align: center;">Metode Pembayaran</th>
                <th style="text-align: center;">Piutang</th>
                <th style="text-align: center;">Jumlah Bayar</th>
                <th style="text-align: center;">Sisa Bayar</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Keterangan</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($m_pembayaran_piutang as $key => $m_pembayaran_piutang)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ auth()->user()->name }}</td>                                        
                    <td>{{ \Carbon\Carbon::parse($m_pembayaran_piutang->tanggal_bayar)->translatedFormat('d F Y') }}</td>
                    <td>{{ $m_pembayaran_piutang->metode_pembayaran }}</td>
                    <td>{{ 'Rp. ' . number_format($m_pembayaran_piutang->netto, 0, ',', '.') }}</td>
                    <td>{{ 'Rp. ' . number_format($m_pembayaran_piutang->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ 'Rp. ' . number_format($m_pembayaran_piutang->sisa_bayar, 0, ',', '.') }}</td>
                    <td>{{ $m_pembayaran_piutang->status }}</td>
                    <td>{{ $m_pembayaran_piutang->keterangan }}</td>
                    <td>
                        <a href="{{ url('/pembayaranpiutang_edit/'.$m_pembayaran_piutang->id) }}" class="btn btn-warning"><i class="fa fa-pen"></i></a>
                        <a href="{{ url('/pembayaranpiutang_tampil/'.$m_pembayaran_piutang->id) }}" class="btn btn-primary"><i class="fa fa-eye"></i></a>
        
                        <form action="{{ route('pembayaranpiutang.hapus', $m_pembayaran_piutang->id) }}" method="POST" id="delete-form-{{ $m_pembayaran_piutang->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete({{ $m_pembayaran_piutang->id }})" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
        
        
    </table>

    <script>
        $(document).ready(function() {
            var table = $('#qcTable').DataTable({
                "paging": true,
                "searching": true,
                "info": true
            });
            
            $('#searchBox').on('keyup', function () {
                table.search(this.value).draw();
            });
        });
    </script>
  <script>
    $(document).ready(function() {
    // Saat No Piutang diinput, ambil data faktur & netto
    $('#no_piutang').on('input', function() {
        let noPiutang = $(this).val();
        if (noPiutang.length > 0) {
            $.ajax({
                url: "{{ route('pembayaranpiutang.getpiutang') }}",
                type: "GET",
                data: { no_piutang: noPiutang },
                dataType: "json",
                success: function(response) {
                    $('#no_penjualan').val(response.no_penjualan);
                    $('#netto').val(response.netto);
                    $('#netto_format').val(formatRupiah(response.netto));

                    // Tampilkan sisa bayar sesuai netto awal
                    $('#sisa_bayar').val(response.netto);
                    $('#sisa_bayar_format').val(formatRupiah(response.netto));
                },
                error: function() {
                    $('#no_penjualan, #netto, #netto_format, #sisa_bayar, #sisa_bayar_format').val('');
                }
            });
        } else {
            $('#no_penjualan, #netto, #netto_format, #sisa_bayar, #sisa_bayar_format').val('');
        }
    });

    // Hitung Sisa Bayar Saat Jumlah Bayar Diinput
    $('#jumlah_bayar_format').on('input', function() {
        let jumlahBayar = $(this).val().replace(/\D/g, ''); // Ambil angka saja
        let netto = $('#netto').val(); // Ambil netto

        jumlahBayar = parseInt(jumlahBayar) || 0;
        netto = parseInt(netto) || 0;

        let sisaBayar = netto - jumlahBayar;

        $('#jumlah_bayar').val(jumlahBayar);
        $('#jumlah_bayar_format').val(formatRupiah(jumlahBayar));

        $('#sisa_bayar').val(sisaBayar);
        $('#sisa_bayar_format').val(formatRupiah(sisaBayar));

        // Jangan ubah status otomatis, biarkan user memilih sendiri
    });


    function formatRupiah(angka) {
        if (!angka) return '';
        let number_string = angka.toString().replace(/\D/g, ''),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        return rupiah ? 'Rp ' + rupiah : '';
    }
});
</script>

</body>
</html>
</div>
@endsection

