@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Daftar Kategori</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Kategori</title>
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
    
    <a href="{{ url('/admin/produk_create') }}" class="btn btn-success"><i class="fa fa-plus"></i>
    Tambah Produk
    </a>

    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
    </div>
    
    <table id="qcTable" class="display">
        <thead>
            <tr>
                <th style="text-align: center;">No.</th>
                <th style="text-align: center;">Barcode</th>
                <th style="text-align: center;">Nama</th>
                <th style="text-align: center;">Harga Beli</th>
                <th style="text-align: center;">Harga Jual</th>
                <th style="text-align: center;">Tipe</th>
                <th style="text-align: center;">Kategori</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($m_product as $m_product)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $m_product->barcode }}</td>
                <td align="center">{{ $m_product->name }}</td>
                <td align="center">Rp. {{ number_format($m_product->price_buy, 0, ',', '.') }}</td>
                <td align="center">Rp. {{ number_format($m_product->price_sell, 0, ',', '.') }}</td>                
                <td align="center">{{ $m_product->type }}</td>
                <td align="center">{{ $m_product->kategori }}</td>
                <td align="center">
                    @if ($m_product->status == 'Active')
                    <span class="badge bg-primary text-dark">Active</span>
                    @elseif($m_product->status == 'Non Active')
                    <span class="badge bg-danger text-dark">Non Active</span>
                    @elseif($m_product->status == 'Inactive')
                    <span class="badge bg-primary text-dark">Inactive</span>
                    @endif
                </td>
                <td>
                                     
                    <a href="{{ route('produk.edit', $m_product->id) }}" class="btn btn-warning"><i class="fa fa-pen"></i></a>
                    <a href="{{ route('produk.hapus', $m_product->id) }}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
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
</body>
</html>
</div>
@endsection

