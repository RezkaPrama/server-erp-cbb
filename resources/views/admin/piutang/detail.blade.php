@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Data Piutang</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Data Piutang</title>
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
        .machine-pic-container {
            display: grid;
            gap: 5px;
            max-height: 150px;
            overflow-y: auto;
        }
        .machine-pic-item {
            display: flex;
            gap: 5px;
            align-items: center;
            border-bottom: 1px dashed #ccc;
            padding: 3px 0;
        }
        .machine-pic-item:last-child {
            border-bottom: none;
        }
        .qr-code-container {
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<table class="table table-bordered table-striped">
    <thead>
        <tr class="bg-primary text-center">
            <th class="text-center align-middle">Total Piutang Keseluruhan</th>
        </tr>
    </thead>
    <tbody>
        <tr class="text-center">
            <td>Rp. {{ number_format($totalPiutang, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>
        <body>
    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
    </div>
    
    <table id="knittingTable" class="display">
        <thead>
            <tr>
                <th style="text-align: center;">No.</th>
                <th style="text-align: center;">No Piutang</th>
                <th style="text-align: center;">No Faktur</th>
                <th style="text-align: center;">Tanggal Terima</th>
                <th style="text-align: center;">Periode</th>
                <th style="text-align: center;">Jenis Transaksi</th>
                <th style="text-align: center;">Bruto</th>
                <th style="text-align: center;">Netto</th>
                <th style="text-align: center;">HPP</th>
                <th style="text-align: center;">ST Piutang</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($piutangs as $key => $piutang)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $piutang->no_piutang }}</td>
                    <td>{{ $piutang->no_penjualan }}</td>
                    <td>{{ \Carbon\Carbon::parse($piutang->tgl_terima)->translatedFormat('d F Y') }}</td>
                    <td>{{ $piutang->periode }}</td>
                    <td>{{ $piutang->j_transaksi }}</td>
                    <td>Rp. {{ number_format($piutang->bruto, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($piutang->netto, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($piutang->hpp, 0, ',', '.') }}</td>
                    <td>{{ $piutang->stpiutang }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    

    <script>
        $(document).ready(function() {
            var table = $('#knittingTable').DataTable({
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