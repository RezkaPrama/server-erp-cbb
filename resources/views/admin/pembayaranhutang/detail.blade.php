@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Pembayaran Hutang</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembayaran Hutang</title>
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
        <i class="fa fa-plus"></i> Input Pembayaran Hutang
    </button>
    
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">Proses Pembayaran</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if (session('succcess'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('pembayaranhutang.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                      <label for="nama_user" class="form-label">Nama User</label>
                      <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="mb-3">
                      <label for="tanggal_bayar" class="form-label">Tanggal Bayar</label>
                      <input type="date" class="form-control" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar') }}">
                    </div>
                    <div class="mb-3">
                        <label for="debts_id" class="form-label">Pilih Transaksi</label>
                        <select name="debts_id" id="debts_id" class="form-select" required>
                            <option value="">-- Pilih Transaksi --</option>
                            @foreach ($debts as $debt)
                            <option value="{{ $debt->id }}" 
                                    data-amount="{{ $debt->amount }}">
                                {{ optional($debt->purchase)->reference ?? '-' }} -
                                {{ optional($debt->purchase->supplier)->supplier_name ?? 'Unknown' }} -
                                Rp. {{ number_format($debt->amount, 0, ',', '.') }} -
                                {{ $debt->status }}
                            </option>
                            @endforeach
                        </select>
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
                        <input type="text" class="form-control" id="jumlah_bayar_format" class="form-control" required>
                        <input type="hidden" id="jumlah_bayar" name="jumlah_bayar">
                    </div>
                    <div class="mb-3">
                        <label for="sisa_bayar" class="form-label">Sisa Bayar</label>
                        <input type="text" class="form-control" id="sisa_bayar_format" class="form-control" required>
                        <input type="hidden" id="sisa_bayar" name="sisa_bayar">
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
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa fa-undo"></i> Tutup </button>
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
                <th style="text-align: center;">Reference</th>
                <th style="text-align: center;">Nama Supplier</th>
                <th style="text-align: center;">Metode Pembayaran</th>
                <th style="text-align: center;">Hutang</th>
                <th style="text-align: center;">Jumlah Bayar</th>
                <th style="text-align: center;">Sisa Bayar</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Keterangan</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($m_pembayaran_hutang as $pembayaran)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pembayaran->user ? $pembayaran->user->name : '-' }}</td>                                        
                <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d F Y') }}</td>
                <td>{{ $pembayaran->debts->purchase->reference ?? '-' }}</td>
                <td>
                    {{ optional(optional($pembayaran->debts->purchase)->supplier)->supplier_name ?? '-' }}
                </td>
                <td>{{ $pembayaran->metode_pembayaran }}</td>

                {{-- Hutang (Amount) --}}
                <td>
                    @if($pembayaran->debts)
                        Rp. {{ number_format($pembayaran->debts->amount, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>

                {{-- Jumlah Bayar --}}
                <td>
                    Rp. {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                </td>

                {{-- Sisa Bayar --}}
                <td>
                    @if($pembayaran->debts)
                        Rp. {{ number_format($pembayaran->debts->amount - $pembayaran->jumlah_bayar, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>

                <td>
                    @if($pembayaran->status == 'Lunas')
                        <span class="btn btn-success btn-sm">Lunas</span>
                    @elseif($pembayaran->status == 'Pending')
                        <span class="btn btn-danger btn-sm">Pending</span>
                    @elseif($pembayaran->status == 'Dibatalkan')
                        <span class="btn btn-warning btn-sm">Dibatalkan</span>
                    @else
                        <span class="btn btn-secondary btn-sm">{{ ucfirst($pembayaran->status) }}</span>
                    @endif
                </td> 
                <td>{{ $pembayaran->keterangan }}</td>
                <td>              
                    <a href="{{ route('pembayaranhutang.edit', $pembayaran->id) }}" class="btn btn-warning"><i class="fa fa-pen"></i></a>
                    <a href="{{ route('pembayaranhutang.tampil', $pembayaran->id) }}" class="btn btn-danger"><i class="fa fa-eye"></i></a>
                    <form action="{{ route('pembayaranhutang.hapus', $pembayaran->id) }}" method="POST" id="delete-form-{{ $pembayaran->id }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDelete({{ $pembayaran->id }})" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>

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
</body>
</html>
</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
    const debtsSelect = document.querySelector('select[name="debts_id"]');
    const jumlahBayarFormatInput = document.getElementById('jumlah_bayar_format');
    const jumlahBayarInput = document.getElementById('jumlah_bayar');
    const sisaBayarFormatInput = document.getElementById('sisa_bayar_format');
    const sisaBayarInput = document.getElementById('sisa_bayar');

    function hitungSisaBayar() {
        const selectedOption = debtsSelect.options[debtsSelect.selectedIndex];
        const totalAmount = parseFloat(selectedOption.getAttribute('data-amount')) || 0;

        const jumlahBayarValue = jumlahBayarFormatInput.value.replace(/\./g, '').replace('Rp ', '').trim();
        const jumlahBayar = parseFloat(jumlahBayarValue) || 0;

        const sisaBayar = totalAmount - jumlahBayar;

        jumlahBayarInput.value = jumlahBayar;
        sisaBayarInput.value = sisaBayar >= 0 ? sisaBayar : 0;

        sisaBayarFormatInput.value = formatRupiah(sisaBayar >= 0 ? sisaBayar : 0);
    }

    debtsSelect.addEventListener('change', hitungSisaBayar);

    jumlahBayarFormatInput.addEventListener('input', function () {
        let value = jumlahBayarFormatInput.value.replace(/[^\d]/g, ''); // Hanya ambil angka
        if (value === '') value = '0';
        jumlahBayarFormatInput.value = formatRupiah(value);
        hitungSisaBayar();
    });

    function formatRupiah(angka) {
        angka = angka.toString().replace(/\D/g, '');
        const number = parseInt(angka, 10) || 0;

        return 'Rp ' + number.toLocaleString('id-ID');
    }
});

        document.addEventListener('DOMContentLoaded', function () {
            const debtsSelect = document.getElementById('debts_id');
            const jumlahBayarInput = document.getElementById('jumlah_bayar');
            const sisaBayarInput = document.getElementById('sisa_bayar');
    
            function hitungSisaBayar() {
                const selectedOption = debtsSelect.options[debtsSelect.selectedIndex];
                const totalAmount = parseFloat(selectedOption.getAttribute('data-amount')) || 0;
                const jumlahBayar = parseFloat(jumlahBayarInput.value) || 0;
    
                const sisaBayar = totalAmount - jumlahBayar;
                sisaBayarInput.value = sisaBayar >= 0 ? sisaBayar : 0;
            }
    
            debtsSelect.addEventListener('change', hitungSisaBayar);
            jumlahBayarInput.addEventListener('input', hitungSisaBayar);
        });

    </script>
@endsection

