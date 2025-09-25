@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Work Order Knitting</h1>
    </div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Knitting</title>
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

<body>
    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
    </div>
    
    <table id="knittingTable" class="display">
        <thead>
            <tr>
                <th style="text-align: center;">No.</th>
                <th style="text-align: center;">Work Order Code</th>
                <th style="text-align: center;">SPK</th>
                <th style="text-align: center;">PIC</th>
                <th style="text-align: center;">QR Code</th>
                <th style="text-align: center;">Mesin</th>
                <th style="text-align: center;">Jumlah Perencanaan</th>
                <th style="text-align: center;">Jumlah Actual</th>
                <th style="text-align: center;">Sisa Perencanaan</th>
                <th style="text-align: center;">BS A Qty</th>
                <th style="text-align: center;">BS B Qty</th>
                <th style="text-align: center;">BS C Qty</th>
                <th style="text-align: center;">Majun Gram</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center;">Detail</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($m_work_order_knitting as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->work_order_code }}</td>
                <td>
                    @if ($order->manufacturePlan)
                        {{ $order->manufacturePlan->code }}
                    @else
                        <span style="color: red;">Tidak Ada SPK</span>
                    @endif
                </td>   
               
                <td>
                    @if ($order->planMachines->where('work_order_id', $order->id)->isNotEmpty())
                        <div class="machine-pic-container">
                            @foreach ($order->planMachines->where('work_order_id', $order->id) as $index => $planMachine) 
                                <div class="machine-pic-item">
                                    <strong>{{ $index + 1 }}.</strong> 
                                    <span>{{ $planMachine->pic ?? 'N/A' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <span style="color: red;">Tidak Ada PIC</span>
                    @endif
                </td>
                <td>
                    <div class="qr-code-container">
                        {!! QrCode::size(100)->generate($order->work_order_code) !!}
                    </div>
                </td>
               
                <td>
                    @if ($order->planMachines->where('work_order_id', $order->id)->isNotEmpty())
                        @php
                            $firstMachine = $order->planMachines->where('work_order_id', $order->id)->first();
                        @endphp
                        @if($firstMachine && $firstMachine->machine)
                            {{ $firstMachine->machine->name ?? 'N/A' }}
                        @else
                            <span style="color: red;">Tidak Ada Data Mesin</span>
                        @endif
                    @else
                        <span style="color: red;">Tidak Ada Mesin</span>
                    @endif
                </td>
                <td>{{ number_format($order->total_qty_plan, 2) }}</td>
                <td>{{ number_format($order->total_actual_qty, 2) }}</td>
                
                <td>
                    <strong>{{ number_format($order->total_qty_plan - $order->total_actual_qty, 2) }}</strong>
                </td>
                <td>{{ number_format($order->total_bs_a_qty, 2) }}</td>
                <td>{{ number_format($order->total_bs_b_qty, 2) }}</td>
                <td>{{ number_format($order->total_bs_c_qty, 2) }}</td>
                <td>{{ number_format($order->total_majun_gram, 2) }}</td>
                <td>
                    @if(request()->routeIs('knitting.detail')) 
                        <span class="badge bg-success">Knitting</span>
                    @else
                        {{ $order->status }}
                    @endif
                </td> 
                <!--<td>
                    <a href="{{ route('knitting.perencanaan', $order->id) }}" data-id="{{ $order->id }}" class="btn btn-warning">
                        <i class="fa fa-book"></i>
                    </a>
                </td>-->
                <td>
                    <a href="{{ route('knitting.view', $order->id) }}" data-id="{{ $order->id }}" class="btn btn-primary">
                        <i class="fa fa-eye"></i>
                    </a>
                </td>

                <td class="text-center">
                    @if ($order->total_actual_qty > 0)
                        <div class="d-flex flex-column align-items-center">
                            <span class="badge bg-primary mb-1">Sudah Diinput</span>
                            <a href="{{ route('knitting.perbaharui', $order->id) }}" class="btn btn-sm btn-success">
                                <i class="fa fa-pen"></i> Edit
                            </a>
                        </div>
                    @else
                        <a href="{{ route('knitting.edit', $order->id) }}" class="btn btn-danger">
                            <i class="fa fa-pen"></i> Input
                        </a>
                    @endif
                </td>
                
                                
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