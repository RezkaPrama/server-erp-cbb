@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Daftar Merk</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Merk</title>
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
        <i class="fa fa-plus"></i> Tambah Merk
    </button>
    
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">Tambah Merk</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('merk.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                      <label for="idmerk" class="form-label">ID Merk</label>
                      <input type="text" class="form-control" id="idmerk" name="idmerk" value="{{ old('idmerk') }}">
                    </div>
                    <div class="mb-3">
                      <label for="merk" class="form-label">Merk</label>
                      <input type="text" class="form-control" id="merk" name="merk" value="{{ old('merk') }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> Tutup </button>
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
                <th style="text-align: center;">ID Merk</th>
                <th style="text-align: center;">Merk</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($m_merk as $m_merk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m_merk->idmerk }}</td>
                <td>{{ $m_merk->merk }}</td>
                <td>
                                     
                    <a href="{{ route('merk.edit', $m_merk->id) }}" class="btn btn-warning"><i class="fa fa-pen"></i></a>
                    <a href="{{ route('merk.hapus', $m_merk->id) }}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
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

