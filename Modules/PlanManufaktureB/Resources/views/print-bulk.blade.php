<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>SPK Kaos Kaki Bulk Print</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            background-color: white;
        }

        .container {
            width: 100%;
            max-width: 190mm;
            /* A4 width minus margins */
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 3px;
            text-align: center;
            font-size: 10px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        h3 {
            margin: 8px 0 5px 0;
            font-size: 12px;
        }

        /* Two column layout */
        .column-layout {
            width: 100%;
            display: table;
            table-layout: fixed;
        }

        .left-column {
            display: table-cell;
            width: 48%;
            padding-right: 2%;
            vertical-align: top;
        }

        .right-column {
            display: table-cell;
            width: 48%;
            padding-left: 2%;
            vertical-align: top;
        }

        /* New layout for specifications section */
        .specs-layout {
            width: 100%;
            display: table;
            table-layout: fixed;
            margin-bottom: 10px;
        }

        .specs-column {
            display: table-cell;
            width: 58%;
            vertical-align: top;
        }

        .image-column {
            display: table-cell;
            width: 32%;
            vertical-align: top;
            text-align: center;
        }

        .specs-image {
            max-width: 100%;
            height: auto;
            margin-top: 10px;
        }

        .sketch-box {
            border: 1px solid #000;
            height: 140px;
            text-align: center;
            line-height: 140px;
            margin-bottom: 10px;
        }

        .signature {
            margin-top: 20px;
        }

        .keterangan {
            border-top: 1px dotted #000;
            margin-top: 5px;
            padding-top: 5px;
            font-style: italic;
        }

        /* Ensure consistent rendering */
        .break-avoid {
            page-break-inside: avoid;
        }

        /* Style for the shift table */
        .shift-table td {
            height: 18px;
            /* Increased height for shift table cells */
        }

        /* Page break untuk bulk print */
        .page-break {
            page-break-before: always;
        }

        .qr-code-container {
            text-align: center;
            padding: 10px;
        }

        .qr-code-container img {
            max-width: 80px;
            max-height: 80px;
            margin-bottom: 5px;
        }

        .qr-code-container a {
            display: block;
            font-size: 9px;
            color: #000;
            text-decoration: none;
        }

        .text-center {
            text-align: center;
        }

    </style>
</head>

<body>
    <!-- Loop untuk setiap plan -->
    @foreach($planData as $planIndex => $data)
        @php
            $plan = $data['plan'];
            $machineAssignments = $data['machineAssignments'];
            $bomSpk = $data['bomSpk'];
            $bomMaterials = $data['bomMaterials'];
            $karet1 = $data['karet1'];
            $bodi1 = $data['bodi1'];
            $bodi2 = $data['bodi2'];
            $qtyPerMachine = $data['qtyPerMachine'];
            $workOrdersByMachine = $data['workOrdersByMachine'];
        @endphp

        <!-- Page break kecuali untuk plan pertama -->
        @if($planIndex > 0)
            <div class="page-break"></div>
        @endif

        <!-- Loop untuk setiap machine dalam plan -->
        @foreach($machineAssignments as $machineId => $assignments)
            @if(!$loop->first)
                <div class="page-break"></div>
            @endif

            <div class="container">
                <div class="column-layout break-avoid">
                    <!-- Left Column -->
                    <div class="left-column">
                        <div class="header">
                            <h2>KARTU SPK KAOS KAKI</h2>
                            <p>No: {{ $plan->code }}</p>
                        </div>

                        <!-- New specs layout with image -->
                        <div class="specs-layout">
                            <!-- Image Column -->
                            <div class="image-column">
                                <div style="border: 1px solid #000; height: 120px; display: flex; align-items: center; justify-content: center;">
                                    <span>Spesifikasi Kaos Kaki</span>
                                </div>
                            </div>

                            <!-- Specifications Column -->
                            <div class="specs-column">
                                <table>
                                    <tr>
                                        <th colspan="2">1. KARET</th>
                                        <th colspan="2"></th>
                                    </tr>
                                    <tr>
                                        <td>TINGGI</td>
                                        <td>{{ $karet1->tinggi ?? ($bomSpk->karet_1_panjang_HT_168 ?? ($bomSpk->karet_1_panjang_DK_168 ?? '0')) }} Cm</td>
                                        <td>PUTARAN</td>
                                        <td>{{ $karet1->putaran ?? ($bomSpk->karet_1_putaran_HT_168 ?? ($bomSpk->karet_1_putaran_DK_168 ?? '0')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>LEBAR</td>
                                        <td>{{ $karet1->lebar ?? ($bomSpk->karet_1_lebar_HT_168 ?? ($bomSpk->karet_1_lebar_DK_168 ?? '0')) }} Cm</td>
                                        <td>TARIKAN</td>
                                        <td>{{ $karet1->tarikan ?? ($bomSpk->karet_1_tarikan_HT_168 ?? ($bomSpk->karet_1_tarikan_DK_168 ?? '0')) }} Cm</td>
                                    </tr>
                                </table>
                                <table>
                                    <tr>
                                        <th colspan="2">2. BODI 1</th>
                                        <th colspan="2"></th>
                                    </tr>
                                    <tr>
                                        <td>TINGGI</td>
                                        <td>{{ $bodi1->tinggi ?? ($bomSpk->body_1_panjang_HT_168 ?? ($bomSpk->body_1_panjang_DK_168 ?? '0')) }} Cm</td>
                                        <td>PUTARAN</td>
                                        <td>{{ $bodi1->putaran ?? ($bomSpk->body_1_putaran_HT_168 ?? ($bomSpk->body_1_putaran_DK_168 ?? '0')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>LEBAR</td>
                                        <td>{{ $bodi1->lebar ?? ($bomSpk->body_1_lebar_HT_168 ?? ($bomSpk->body_1_lebar_DK_168 ?? '0')) }} Cm</td>
                                        <td>TARIKAN</td>
                                        <td>{{ $bodi1->tarikan ?? ($bomSpk->body_1_tarikan_HT_168 ?? ($bomSpk->body_1_tarikan_DK_168 ?? '0')) }} Cm</td>
                                    </tr>
                                </table>
                                <table>
                                    <tr>
                                        <th colspan="2">3. BODI 2</th>
                                        <th colspan="2"></th>
                                    </tr>
                                    <tr>
                                        <td>TINGGI</td>
                                        <td>{{ $bodi2->tinggi ?? ($bomSpk->body_2_panjang_HT_168 ?? ($bomSpk->body_2_panjang_DK_168 ?? '0')) }} Cm</td>
                                        <td>PUTARAN</td>
                                        <td>{{ $bodi2->putaran ?? ($bomSpk->body_2_putaran_HT_168 ?? ($bomSpk->body_2_putaran_DK_168 ?? '0')) }}</td>
                                    </tr>
                                    <tr>
                                        <td>LEBAR</td>
                                        <td>{{ $bodi2->lebar ?? ($bomSpk->body_2_lebar_HT_168 ?? ($bomSpk->body_2_lebar_DK_168 ?? '0')) }} Cm</td>
                                        <td>TARIKAN</td>
                                        <td>{{ $bodi2->tarikan ?? ($bomSpk->body_2_tarikan_HT_168 ?? ($bomSpk->body_2_tarikan_DK_168 ?? '0')) }} Cm</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <h3>SKETSA MODEL</h3>
                        <div class="sketch-box">
                            SPANDEK CHARMOR
                        </div>

                        <!-- Display QR Codes and Work Order Links -->
                        @if(isset($workOrdersByMachine[$machineId]) && !empty($workOrdersByMachine[$machineId]))
                            @foreach($workOrdersByMachine[$machineId] as $wo)
                            <div class="sketch-box">
                                <div class="qr-code-container">
                                    <img src="data:image/png;base64,{{ $wo->qrcode_base64 }}" alt="QR Code">
                                    <a href="#">{{ $wo->work_order_code }}</a>
                                </div>
                            </div>
                            @endforeach
                        @endif

                        <div class="keterangan">
                            KETERANGAN:
                        </div>

                        <div class="signature">
                            <p>KA. PRODUKSI</p>
                            <br>
                            <p>________________</p>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="right-column">
                        <h3>4. BAHAN BAKU</h3>
                        <table>
                            <thead>
                                <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                    <th colspan="2" class="border-bottom">Bahan Dasar</th>
                                    <th rowspan="2" class="align-middle border-bottom border-end w-200px">Warna</th>
                                    <th rowspan="2" class="align-middle border-bottom border-end w-200px">Jumlah</th>
                                </tr>
                                <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                    <th class="ps-2">Jenis</th>
                                    <th>Ukuran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($bomMaterials->count() > 0)
                                    @foreach($bomMaterials as $material)
                                        <!-- SPANDEX 1 -->
                                        @if(isset($material->spandex_1) && $material->spandex_1)
                                        <tr>
                                            <td>SPANDEX</td>
                                            <td></td>
                                            <td>{{ $material->spandex_1 }}</td>
                                            <td>{{ $material->qty_spandex_1 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- SPANDEX 2 -->
                                        @if(isset($material->spandex_2) && $material->spandex_2)
                                        <tr>
                                            <td>SPANDEX</td>
                                            <td></td>
                                            <td>{{ $material->spandex_2 }}</td>
                                            <td>{{ $material->qty_spandex_2 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- KARET -->
                                        @if(isset($material->karet) && $material->karet)
                                        <tr>
                                            <td>KARET</td>
                                            <td></td>
                                            <td>{{ $material->karet }}</td>
                                            <td>{{ $material->qty_karet ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- PE 1 -->
                                        @if(isset($material->pe_1) && $material->pe_1)
                                        <tr>
                                            <td>PE</td>
                                            <td></td>
                                            <td>{{ $material->pe_1 }}</td>
                                            <td>{{ $material->qty_pe_1 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- PE 2 -->
                                        @if(isset($material->pe_2) && $material->pe_2)
                                        <tr>
                                            <td>PE</td>
                                            <td></td>
                                            <td>{{ $material->pe_2 }}</td>
                                            <td>{{ $material->qty_pe_2 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- PE 3 -->
                                        @if(isset($material->pe_3) && $material->pe_3)
                                        <tr>
                                            <td>PE</td>
                                            <td></td>
                                            <td>{{ $material->pe_3 }}</td>
                                            <td>{{ $material->qty_pe_3 ?? '' }}</td>
                                        </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data bahan dasar</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        <table>
                            <thead>
                                <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                    <th colspan="2" class="border-bottom">Bahan Corak</th>
                                    <th rowspan="2" class="align-middle border-bottom border-end w-200px">Warna</th>
                                    <th rowspan="2" class="align-middle border-bottom border-end w-200px">Jumlah</th>
                                </tr>
                                <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                    <th class="ps-2">Jenis</th>
                                    <th>Ukuran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($bomMaterials->count() > 0)
                                    @foreach($bomMaterials as $material)
                                        <!-- NYLON 1 -->
                                        @if(isset($material->nylon_1) && $material->nylon_1)
                                        <tr>
                                            <td>NYLON</td>
                                            <td></td>
                                            <td>{{ $material->nylon_1 }}</td>
                                            <td>{{ $material->qty_nylon_1 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- NYLON SKC 1 -->
                                        @if(isset($material->nylon_skc_1) && $material->nylon_skc_1)
                                        <tr>
                                            <td>NYLON SKC</td>
                                            <td></td>
                                            <td>{{ $material->nylon_skc_1 }}</td>
                                            <td>{{ $material->qty_nylon_skc_1 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- NYLON SKC 2 -->
                                        @if(isset($material->nylon_skc_2) && $material->nylon_skc_2)
                                        <tr>
                                            <td>NYLON SKC</td>
                                            <td></td>
                                            <td>{{ $material->nylon_skc_2 }}</td>
                                            <td>{{ $material->qty_nylon_skc_2 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- NYLON SKC 3 -->
                                        @if(isset($material->nylon_skc_3) && $material->nylon_skc_3)
                                        <tr>
                                            <td>NYLON SKC</td>
                                            <td></td>
                                            <td>{{ $material->nylon_skc_3 }}</td>
                                            <td>{{ $material->qty_nylon_skc_3 ?? '' }}</td>
                                        </tr>
                                        @endif

                                        <!-- NYLON SKC 4 -->
                                        @if(isset($material->nylon_skc_4) && $material->nylon_skc_4)
                                        <tr>
                                            <td>NYLON SKC</td>
                                            <td></td>
                                            <td>{{ $material->nylon_skc_4 }}</td>
                                            <td>{{ $material->qty_nylon_skc_4 ?? '' }}</td>
                                        </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data bahan corak</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        <table>
                            <tr>
                                <td>PO Tgl</td>
                                <td>{{ $plan->date }}</td>
                                <td>Jenis MC</td>
                                <td>{{ $assignments->first()->mesin->mesinLine->type_mc ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Target Selesai</td>
                                <td>{{ $plan->planned_date }}</td>
                                <td>No. MC</td>
                                <td>{{ $assignments->first()->mesin->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Artikel</td>
                                <td>{{ $plan->details->first()->product->name ?? '-' }}</td>
                                <td>Qty</td>
                                <td>{{ $qtyPerMachine }}</td>
                            </tr>
                            <tr>
                                <td>Target</td>
                                <td>{{ number_format($assignments->first()->mesin->mesinLine->target ?? 0, 0) }}</td>
                                <td>Rpm</td>
                                <td>{{ $assignments->first()->mesin->mesinLine->rpm ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>File</td>
                                <td colspan="3">
                                    @if($bomMaterials->count() > 0 && isset($bomMaterials->first()->file))
                                        {{ $bomMaterials->first()->file }}
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <!-- Shift table with increased cell height and width -->
                        <table class="shift-table" style="width: 100%;">
                            <tr>
                                <td style="width: 10%;">Tgl</td>
                                <td class="text-center" style="width: 15%;">Warna</td>
                                @php
                                    // Get PICs for this machine sorted by pic_order
                                    $pics = $assignments->sortBy('pic_order')->take(3);
                                    $pic1 = $pics->where('pic_order', 1)->first()->pic ?? 'PIC Shift I';
                                    $pic2 = $pics->where('pic_order', 2)->first()->pic ?? 'PIC Shift II';
                                    $pic3 = $pics->where('pic_order', 3)->first()->pic ?? 'PIC Shift III';
                                @endphp

                                <td class="text-center" style="width: 20%;">{{ $pic1 }}</td>
                                <td class="text-center" style="width: 18%;">{{ $pic2 }}</td>
                                <td class="text-center" style="width: 18%;">{{ $pic3 }}</td>
                                <td class="text-center" style="width: 19%;">Jumlah</td>
                            </tr>
                            <tr>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                            </tr>
                            <tr>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                            </tr>
                            <!-- Additional empty rows for shifts -->
                            @for($i = 0; $i < 8; $i++)
                            <tr>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                                <td style="height: 20px;"></td>
                            </tr>
                            @endfor
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    <!-- Optional: Add print button for testing -->
    <script>
        
        // Print function for manual trigger
        function printDocument() {
            window.print();
        }
    </script>
</body>
</html>