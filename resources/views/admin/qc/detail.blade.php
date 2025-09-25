@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Work Order QC</h1>
    </div>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daftar Data QC</title>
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

        <div class="search-container">
            <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
        </div>

        <table id="qcTable" class="display">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Work Order Code</th>
                    <th>QR Code</th>
                    <th>Jumlah Perencanaan</th>
                    <th>Perencanaan</th>
                    <th>Sisa Perencanaan</th>
                    <th>BS A Qty</th>
                    <th>BS B Qty</th>
                    <th>BS C Qty</th>
                    <th>Majun Gram</th>
                    <th>Status</th>
                    <th>Detail</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($m_work_order_qc as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->work_order_code }}</td>
                    <td>{!! QrCode::size(100)->generate($order->work_order_code) !!}</td>
                    <td>{{ number_format($order->total_qty_plan, 2) }}</td>
                    <td>{{ number_format($order->total_actual_qty_qc, 2) }}</td>
                    <td><strong>{{ number_format($order->total_qty_plan - $order->total_actual_qty_qc, 2) }}</strong></td>
                    <td>{{ number_format($order->total_bs_a_qty_qc, 2) }}</td>
                    <td>{{ number_format($order->total_bs_b_qty_qc, 2) }}</td>
                    <td>{{ number_format($order->total_bs_c_qty_qc, 2) }}</td>
                    <td>{{ number_format($order->total_majun_gram_qc, 2) }}</td>
                    <td>
                        @if(request()->routeIs('qc.detail')) 
                            <span class="badge bg-success">QC</span>
                        @else
                            {{ $order->status }}
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('qc.view', $order->id) }}" class="btn btn-primary">
                            <i class="fa fa-eye"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        @if ($order->total_actual_qty_qc > 0)
                            <div class="d-flex flex-column align-items-center">
                                <span class="badge bg-primary mb-1">Sudah Diinput</span>
                                <a href="{{ route('qc.perbaharui', $order->id) }}" class="btn btn-sm btn-success">
                                    <i class="fa fa-pen"></i> Edit
                                </a>
                            </div>
                        @else
                            <a href="{{ route('qc.edit', $order->id) }}" class="btn btn-danger">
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
