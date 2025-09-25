@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Daftar Nama PIC</h1>
    </div>

@php
    function renderPIC($order, $process) {
        $filtered = $order->planMachines->where('process_name', $process)->take(3);
        $labels = ['A', 'B', 'C'];
        if ($filtered->isEmpty()) {
            return '<span style="color:red;">Tidak Ada PIC</span>';
        }

        $html = '<div style="display: grid; gap: 2px;">';
        foreach ($filtered as $index => $pm) {
            $html .= '<div style="display: flex; gap: 5px;"><strong>' . $labels[$index] . '.</strong> <span>' . $pm->pic . '</span></div>';
        }
        $html .= '</div>';
        return $html;
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data PIC</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <style>
        body { padding-left: 20px; font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: center; }
        th { background-color: white; color: black; }
        tbody tr:nth-child(odd) { background-color: #f9f9f9; }
        tbody tr:nth-child(even) { background-color: #dcdcdc; }
        .search-container { display: flex; justify-content: flex-end; margin-bottom: 10px; }
        .btn { padding: 4px 6px; font-size: 11px; }
    </style>
</head>
<body>

    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search..." style="padding: 5px; width: 200px;">
    </div>

    <table id="picTable" class="display">
        <thead>
            <tr>
                <th>No.</th>
                <th>SPK</th>
                <th>PIC Knitting</th>
                <th>PIC QC</th>
                <th>PIC Sewing</th>
                <th>PIC Setting</th>
                <th>PIC Lipatan</th>
                <th>PIC Packing</th>
                <th>Jumlah Perencanaan</th>
                <th>Jumlah Actual</th>
                <th>BS A Qty</th>
                <th>BS B Qty</th>
                <th>BS C Qty</th>
                <th>Majun Gram</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                @php
                    $steps = ['Knitting', 'QC', 'Sewing', 'Setting', 'Lipatan', 'Packing'];
        
                    // Mapping manual untuk nama kolom PIC per proses
                    $stepColumnMap = [
                        'Knitting' => 'pic',
                        'QC' => 'pic_qc',
                        'Sewing' => 'pic_sewing',
                        'Setting' => 'pic_setting',
                        'Lipatan' => 'pic_lipatan',
                        'Packing' => 'pic_packing',
                    ];
        
                    // Ambil ID manufacture_plan dari relasi atau langsung
                    $manufacturePlanId = $order->manufacture_plan_id ?? ($order->manufacturePlan->id ?? null);
        
                    // Ambil data PIC dari controller
                    $processes = $groupedPicData[$manufacturePlanId] ?? collect();
                @endphp
        
                <tr>
                    <td>{{ $loop->iteration }}</td>
        
                    {{-- SPK --}}
                    <td>
                        @if ($order->manufacturePlan)
                            {{ $order->manufacturePlan->code }}
                        @else
                            <span style="color: red;">Tidak Ada SPK</span>
                        @endif
                    </td>
        
                    {{-- Nama PIC per proses --}}
                    @foreach ($steps as $step)
                        <td>
                            @if ($processes->isNotEmpty())
                                @php
                                    $picColumn = $stepColumnMap[$step] ?? null;
                                    $picNames = $picColumn ? $processes->pluck($picColumn)->filter()->values() : collect();
                                @endphp
                                @if ($picNames->isNotEmpty())
                                    <ol style="padding-left: 20px; margin: 0;">
                                        @foreach ($picNames as $picName)
                                            <li>{{ $picName }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    <span style="color: red;">-</span>
                                @endif
                            @else
                                <span style="color: red;">-</span>
                            @endif
                        </td>
                    @endforeach
        
                    {{-- Totalan --}}
                    <td>{{ number_format($order->total_qty_plan, 2) }}</td>
                    <td>{{ number_format($order->total_actual_qty, 2) }}</td>
                    <td>{{ number_format($orders->sum('total_bs_a_qty'), 2) }}</td>
                    <td>{{ number_format($orders->sum('total_bs_b_qty'), 2) }}</td>
                    <td>{{ number_format($orders->sum('total_bs_c_qty'), 2) }}</td>
                    <td>{{ number_format($orders->sum('total_majun_gram'), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        
    </table>

    <script>
        $(document).ready(function() {
            var table = $('#picTable').DataTable({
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
