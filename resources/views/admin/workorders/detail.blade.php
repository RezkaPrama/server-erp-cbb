@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Work Order Table</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Order Table</title>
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
        .quantity-header {
            font-weight: bold;
            text-align: center;
        }
        td:first-child {
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="title"></div>
    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
    </div>
    <table id="workOrderTable" class="display">
        <thead>
            <tr>
                <th rowspan="2" style="vertical-align: middle; text-align: center;">No.</th>
                <th class="quantity-header" colspan="7" style="text-align: center; vertical-align: middle;">Quantity</th>
                <th rowspan="2" style="vertical-align: middle; text-align: center;">Status</th>
                <th rowspan="2" style="vertical-align: middle; text-align: center;">Aksi</th>
            </tr>
            <tr>
                <th style="vertical-align: middle; text-align: center;">Total</th>
                <th style="vertical-align: middle; text-align: center;">Knitting </th>
                <th style="vertical-align: middle; text-align: center;">QC </th>
                <th style="vertical-align: middle; text-align: center;">Sewing </th>
                <th style="vertical-align: middle; text-align: center;">Setting </th>
                <th style="vertical-align: middle; text-align: center;">Lipatan </th>
                <th style="vertical-align: middle; text-align: center;">Packing </th>
            </tr>
        </thead>
        <tbody>
         
            @foreach ($t_work_orders as $t_work_orders )
                
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ number_format($t_work_orders->total_qty_plan, 2) }}</td>
                <td>{{ number_format($t_work_orders->actual_qty_knitting, 2) }}</td>
                <td>{{ number_format($t_work_orders->actual_qty_qc, 2) }}</td>
                <td>{{ number_format($t_work_orders->actual_qty_sewing, 2) }}</td>
                <td>{{ number_format($t_work_orders->actuathl_qty_setting, 2) }}</td>
                <td>{{ number_format($t_work_orders->actual_qty_lipatan, 2) }}</td>
                <td>{{ number_format($t_work_orders->actual_qty_packing, 2) }}</td>
                <td>{{ $t_work_orders->status }}</td>
                <td>   
                <button class="btn btn-danger"><i class="fa fa-trash"></i></button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            var table = $('#workOrderTable').DataTable({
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

