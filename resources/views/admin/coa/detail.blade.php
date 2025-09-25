@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Daftar Coa</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Coa</title>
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
        <i class="fa fa-plus"></i> Tambah Coa
    </button>
    
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl"> <!-- Tambahkan modal-xl -->
            <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">Tambah Coa</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row g-3" action="{{ route('coa.simpan') }}" method="POST">
                    @csrf
                    <div class="col-md-6">
                      <label for="idcoakategori" class="form-label"><span class="required">Id Coa Kategori</span></label>
                      <input type="number" name="id_coa_category" id="id_coa_category" value="{{ old('id_coa_category') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="parentid" class="form-label"><span class="required">Parent ID</span></label>
                        <input type="text" name="parent_id" id="parent_id" value="{{ old('parent_id') }}" class="form-control">
                      </div>
                    <div class="col-12">
                      <label for="code" class="form-label"><span class="required">Code</span></label>
                      <input type="text" name="code" class="form-control" value="{{ old('code') }}">
                    </div>
                    <div class="col-12">
                      <label for="namacoa" class="form-label"><span class="required">Nama Coa</span></label>
                      <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                    </div>
                    <div class="col-md-4">
                      <label for="deskripsi" class="form-label"><span class="required">Deskripsi</span></label>
                      <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}">
                    </div>
                    
                    <div class="col-md-4">
                      <label for="balance" class="form-label"><span class="required">Balance</span></label>
                      <input type="number" name="balance" value="{{ old('balance') }}" class="form-control">
                    </div>
            
                    <div class="col-md-4">
                        <label for="status" class="form-label"><span class="required">Status</span></label>
                        <select id="inputState" class="form-select">
                          <option selected>Select...</option>
                          <option value="Draft">Draft</option>
                          <option value="Aktif">Aktif</option>          
                      </select>
                      </div>
                    
                    <div class="col-12">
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
    
    <table id="coaTable" class="display">
        <thead>
            <tr>
                <th style="text-align: center;">No.</th>
                <th style="text-align: center;">ID Coa Category</th>
                <th style="text-align: center;">Parent ID</th>
                <th style="text-align: center;">Code</th>
                <th style="text-align: center;">Nama Coa</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Deskripsi</th>
                <th style="text-align: center;">Balance</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($m_coa as $m_coa)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m_coa->id_coa_category }}</td>
                <td>{{ $m_coa->parent_id }}</td>
                <td>{{ $m_coa->code }}</td>
                <td>{{ $m_coa->name }}</td>
                <td>
                    @if($m_coa->status == 'Aktif')
                    <span class="badge bg-success">Aktif</span>
                    @elseif($m_coa->status == 'Draft')
                    <span class="badge bg-danger">Draft</span>
                    @endif
                </td>
                <td>{{ $m_coa->description }}</td>
                <td>{{ $m_coa->balance }}</td>
                <td>
                    <a href="{{ route('coa.edit', $m_coa->id_coa) }}" class="btn btn-warning"><i class="fa fa-pen"></i></a>
                    <button class="btn btn-danger"><i class="fa fa-trash"></i></button>
                </td>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            var table = $('#coaTable').DataTable({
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

