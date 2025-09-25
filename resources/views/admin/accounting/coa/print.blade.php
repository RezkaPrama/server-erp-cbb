@extends('layouts.print')
@section('title')Cetak Akun Perkiraan @endsection

@section('styles')
<style>
    body {
        font-family: 'Arial', sans-serif;
        font-size: 12px;
        line-height: 1.4;
    }
    .header {
        text-align: center;
        margin-bottom: 20px;
    }
    .header h2 {
        margin-bottom: 5px;
    }
    .company-name {
        font-size: 1.5em;
        font-weight: bold;
    }
    .report-title {
        font-size: 1.2em;
        font-weight: bold;
        margin-top: 10px;
    }
    .filter-info {
        margin: 15px 0;
        border: 1px solid #ddd;
        padding: 8px;
        border-radius: 4px;
        background-color: #f9f9f9;
    }
    .filter-info p {
        margin: 5px 0;
    }
    table.report-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    table.report-table th, 
    table.report-table td {
        border: 1px solid #ddd;
        padding: 6px;
    }
    table.report-table th {
        background-color: #f2f2f2;
        text-align: center;
        font-weight: bold;
    }
    .text-right {
        text-align: right;
    }
    .text-center {
        text-align: center;
    }
    .child-row {
        background-color: #f9f9f9;
    }
    .child-row td:nth-child(2) {
        padding-left: 20px;
    }
    .footer {
        margin-top: 30px;
        text-align: right;
    }
    .print-info {
        font-size: 10px;
        color: #666;
        margin-top: 30px;
        text-align: center;
    }
    @media print {
        .no-print {
            display: none;
        }
        .page-break {
            page-break-after: always;
        }
    }
</style>
@endsection

@section('content')
<div class="header">
    {{-- <div class="company-name">{{ config('app.name', 'Company') }}</div> --}}
    <div class="company-name">Citra Baru Busana</div>
    <div class="report-title">DAFTAR AKUN PERKIRAAN</div>
    <div>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</div>
</div>

<div class="filter-info">
    <p><strong>Filter:</strong></p>
    <p>Kategori: {{ $category_filter }}</p>
    <p>Status: {{ $status_filter }}</p>
</div>

<table class="report-table">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="15%">Kode</th>
            <th width="35%">Nama Akun</th>
            <th width="15%">Tipe Akun</th>
            {{-- <th width="10%">Saldo Normal</th> --}}
            <th width="20%">Saldo</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @foreach($accounts as $account)
            <tr class="{{ $account->parent ? 'child-row' : '' }}">
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $account->code }}</td>
                <td>
                    @if($account->parent)
                            {{ $account->name }}
                    @else
                        {{ $account->name }}
                    @endif
                </td>
                <td class="text-center">{{ $account->category->name ?? '-' }}</td>
                {{-- <td class="text-center">{{ $account->normal_balance }}</td> --}}
                <td class="text-right">{{ number_format($account->balance, 2, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>Total Akun: {{ $accounts->count() }}</p>
</div>

<div class="print-info">
    * Laporan ini dicetak melalui sistem pada {{ now()->format('d/m/Y H:i') }}
</div>

<div class="no-print" style="margin-top: 20px; text-align: center;">
    <button onclick="window.print()" class="btn btn-primary">Cetak</button>
    <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
</div>
@endsection