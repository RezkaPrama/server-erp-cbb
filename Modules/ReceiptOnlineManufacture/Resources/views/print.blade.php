<!DOCTYPE html>
<html>
<head>
    <title>Penerimaan</title>
    <meta charset="UTF-8">
    <meta name=description content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <style>
        * {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            padding: 25px;
            padding-top: 43px;
        }

        .header {
            text-align: center;
            margin-bottom: 2px;
        }

        .header h1 {
            font-size: 14px;
            margin: 1px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .customer-info {
            margin-bottom: 3px;
        }

        .customer-info td {
            padding: 0px 1px;
            line-height: 1.2;
        }

        .customer-info td[width="50%"] {
            text-align: right;
        }

        .customer-info .text-end {
            text-align: right;
            padding-left: 20px;
        }

        .items {
            margin: 3px 0;
        }

        .items td,
        .items th {
            padding: 1px;
            font-size: 11px;
            line-height: 1.1;
            border: 1px solid black;
        }

        .items thead th {
            border: 1px solid black;
        }

        .items tbody td {
            border: 1px solid black;
        }

        .items tfoot td {
            border: none;
            padding: 2px;
            font-size: 11px;
        }

        .items tfoot tr {
            border-top: 1px solid black;
        }

        /* .items th:nth-child(3),
        .items td:nth-child(3) {
            width: 20%;
            word-wrap: break-word;
        } */

        /* .items th:nth-child(5),
        .items td:nth-child(5) {
            width: 5%;
            word-wrap: break-word;
        } */

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .text-end {
            text-align: right !imsendrtant;
        }

        .totals {
            margin-top: 3px;
        }

        .totals td {
            padding: 1px;
            font-size: 11px;
            line-height: 1.2;
        }

        .signatures {
            margin-top: 3px;
        }

        .signatures td {
            width: 33.33%;
            padding-top: 1px;
            font-size: 11px;
            line-height: 1.2;
            vertical-align: top;
            /* Added to align content to top */
        }

        .signature-label {
            display: block;
            margin-bottom: 25px;
        }

        .signature-line {
            display: block;
        }

        .note {
            font-style: italic;
            font-size: 10px;
        }

        @page {
            size: A5 potrait;
            margin: 3mm;
        }

        @media print {

            html,
            body {
                width: 148mm;
                height: 210mm;
            }

            .container {
                max-height: 200mm;
                sendsition: relative;
            }

            .items {
                max-height: 120mm;
                overflow: hidden;
            }

            .items tr {
                page-break-inside: avoid;
            }

            .totals {
                sendsition: relative;
                margin-top: 2mm;
            }

            .signatures {
                sendsition: relative;
                margin-top: 2mm;
                bottom: 0;
            }
        }

    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>PENERIMAAN</h1>
        </div>

        <table class="customer-info">
            <tr>
                <td width="15%">Tanggal</td>
                <td width="35%">: <?= date($send->tgl_terima) ?></td>
                <td width="50%" class="text-end"><strong>Kepada Yth,</strong></td>
            </tr>
            <tr>
                <td>No Penerimaan</td>
                <td>: <?= $send->no_penerimaan ?? '-' ?></td>
                <td rowspan="3" class="text-end"><?= $send->customer->nama ?? '-' ?><br><?= $send->customer->alamat ?? '-' ?></td>
            </tr>
            {{-- <tr>
                <td>No PO</td>
                <td>: <?= $send->no_po ?? '-' ?></td>
            </tr>
            <tr>
                <td>Sales</td>
                <td>: <?= $send->employee->nama ?? '-' ?></td>
            </tr>
            <tr>
                <td>J.Trans</td>
                <td>: <?= $send->j_transaksi ?? '-' ?></td>
                <td rowspan="3" class="text-end"><?= $send->customer->idkota ?? ', ' ?><br><?= $send->id_cust ?? '-' ?></td>
            </tr> --}}
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Artikel</th>
                    <th>Pack</th>
                    <th>Hrg/Pck</th>
                    <th>Hrg/Ps</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @php
                $total = 0;
                $max_rows = 23;
                @endphp
                @if($send->details->isNotEmpty())
                @foreach($send->details as $i => $item)
                @php $total += $item->sub_total ?? 0; @endphp
                <tr>
                    <td class="text-center" style="width: 30px;">{{ $i + 1 }}</td>
                    <td class="text-left">{{ $item->barcode ?? '-' }}</td>
                    <td class="text-left">{{ $item->product_name ?? '-' }}</td>
                    <td class="text-center">{{ $item->quantity_pack ?? 0 }}</td>
                    <td class="text-right">{{ number_format($item->price_pack ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->price_pcs ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->sub_total ?? 0, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data.</td>
                </tr>
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td width="60%" colspan="3" class="text-left">
                        Note: Term of Payment: <span class="note">Harap Pembayaran ditransfer</span>
                    </td>
                    <td class="text-center"><strong>{{ $send->total_pack ?? 0 }}</strong></td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        </table>

        {{-- <tbody>
            @php
            $total = 0;
            $max_rows = 23; // Batas maksimal row
            @endphp

            @if($send->details->isNotEmpty())
            @foreach($send->details->take($max_rows) as $i => $item)
            @php $total += $item->sub_total ?? 0; @endphp
            <tr>
                <td class="text-center" style="width: 30px;">{{ $i + 1 }}</td> <!-- Lebar kolom No diperkecil -->
        <td class="text-left">{{ $item->barcode ?? '-' }}</td>
        <td class="text-left">{{ $item->product_name ?? '-' }}</td>
        <td class="text-center">{{ $item->quantity_pack ?? 0 }}</td>
        <td class="text-right">{{ number_format($item->price_pack ?? 0, 0, ',', '.') }}</td>
        <td class="text-right">{{ number_format($item->price_pcs ?? 0, 0, ',', '.') }}</td>
        <td class="text-right">{{ number_format($item->sub_total ?? 0, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="7" class="text-center">Tidak ada data.</td>
        </tr>
        @endif
        </tbody> --}}

        <table class="totals" style="width: 100%; margin-top: 20px;">
            <tr>
                <td width="60%" class="text-left">

                </td>
                <td width="40%" class="text-right">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 5px 10px; font-weight: bold;">Bruto</td>
                            <td style="padding: 5px 10px; font-weight: bold;">:</td>
                            <td style="padding: 5px 10px; text-align: right; font-weight: bold;">
                                {{ number_format($send->bruto_amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; font-weight: bold;">Diskon</td>
                            <td style="padding: 5px 10px; font-weight: bold;">: {{ $send->discount_percentage ?? '0' }}%</td>
                            <td style="padding: 5px 10px; text-align: right; font-weight: bold;">
                                {{ number_format($send->discount_amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 10px; font-weight: bold;">Netto</td>
                            <td style="padding: 5px 10px; font-weight: bold;">:</td>
                            <td style="padding: 5px 10px; text-align: right; font-weight: bold;">
                                {{ number_format($send->netto_amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="signatures" style="width: 100%; margin-top: 20px;">
            <tr>
                <td width="60%" class="text-left">
                    <strong><span class="note">Pembayaran Transfer</span>:</strong> {{ $send->remarks ?? '-' }}
                </td>
                <td width="40%" class="text-right">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td><span class="text-center signature-label">Penerima,</span></td>
                            <td><span class="text-center signature-label">Pengirim,</span></td>
                            <td><span class="text-center signature-label">Hormat kami,</span></td>
                        </tr>
                        <tr>
                            <td><span class="text-center signature-line">(_____________)</span></td>
                            <td><span class="text-center signature-line">(_____________)</span></td>
                            <td><span class="text-center signature-line">(_____________)</span></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
