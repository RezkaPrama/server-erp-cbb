@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="container text-center">
        <h2>Form Input Perencanaan Knitting</h2>

        <form id="dynamicForm" action="{{ route('knitting.input') }}" method="POST">
            @csrf
            <input type="hidden" name="work_order_id" value="{{ $t_work_orders[0]->id ?? '' }}">
            
            <table id="formTable" class="table table-bordered">
                <thead style="background-color: #007bff; color: white;">
                    <tr>
                        <th><strong>No.</strong></th>
                        <th style="width: 30%;">Work Order Code</th>
                        <th style="width: 20%;">PIC</th>
                        <th style="width: 20%;">Tanggal Perencanaan</th>
                        <th>Status</th>
                        <th>Ukuran</th>
                        <th>Actual Qty Knitting</th>
                        <th>BS A Qty</th>
                        <th>BS B Qty</th>
                        <th>BS C Qty</th>
                        <th>Majun Gram</th>
                    </tr>
                </thead>
                <tbody id="knittingBody">
                    @foreach($machinePics as $index => $machinePic)
                    <tr data-machine-id="{{ $machinePic->machine_id ?? 'default' }}" data-row-group="1">
                        <td class="row-number">{{ $index + 1 }}</td>
                        <td>
                            <input type="text" name="work_order_code[]" class="form-control text-center" value="{{ $t_work_orders[0]->work_order_code ?? '' }}" readonly>
                            <input type="hidden" name="machine_id[]" value="{{ $machinePic->machine_id }}">
                            <input type="hidden" name="plan_machine_id[]" value="{{ $machinePic->id }}">
                        </td>
                        <td><input type="text" name="pic[]" class="form-control text-center" value="{{ $machinePic->pic }}" readonly></td>
                        <td>
                            <input type="text" name="tanggal_perencanaan_display[]" class="form-control text-center tanggal-perencanaan-display" readonly>
                            <input type="hidden" name="tanggal_perencanaan[]" class="tanggal-perencanaan">
                        </td>
                        <td class="text-center"><input type="text" name="status[]" class="form-control text-center" value="Knitting" readonly></td>
                        <td class="text-center align-middle ukuran-cell" data-ukuran="{{ $productSizes['body2'] }} x {{ $productSizes['body1'] }}">
                            {{ $productSizes['body2'] }} x {{ $productSizes['body1'] }}
                        </td>
                        <td><input type="number" step="0.01" name="knitting[]" class="form-control knitting-input text-center" value="{{ $machinePic->actual_qty_knitting ?? '0.00' }}" placeholder="0.00" required></td>
                        <td><input type="number" step="0.01" name="bs_a_qty[]" class="form-control bs-a-input text-center" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="bs_b_qty[]" class="form-control bs-b-input text-center" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="bs_c_qty[]" class="form-control bs-c-input text-center" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="majun_gram[]" class="form-control majun-input text-center" placeholder="0.00"></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right"><strong>Total:</strong></td>
                        <td><input type="text" id="totalKnitting" class="form-control text-center" readonly></td>
                        <td><input type="text" id="totalBsA" class="form-control text-center" readonly></td>
                        <td><input type="text" id="totalBsB" class="form-control text-center" readonly></td>
                        <td><input type="text" id="totalBsC" class="form-control text-center" readonly></td>
                        <td><input type="text" id="totalMajun" class="form-control text-center" readonly></td>
                    </tr>
                </tfoot>
            </table>

            <input type="hidden" id="totalActualQty" name="total_actual_qty">

            <button type="button" id="addRow" class="btn btn-success"><i class="fa fa-plus"></i> Tambah Baris </button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            const machinePics = @json($machinePics);
            let rowGroupCounter = 1;

            function formatTanggal(tanggal) {
                let bulanNama = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                return `${tanggal.getDate()} ${bulanNama[tanggal.getMonth()]} ${tanggal.getFullYear()}`;
            }

            function setDefaultDate() {
                let today = new Date();
                $(".tanggal-perencanaan").val(today.toISOString().split('T')[0]);
                $(".tanggal-perencanaan-display").val(formatTanggal(today));
            }

            function updateTotal() {
                let totalKnitting = 0, totalBsA = 0, totalBsB = 0, totalBsC = 0, totalMajun = 0;

                $(".knitting-input").each(function() {
                    totalKnitting += parseFloat($(this).val()) || 0;
                });
                $(".bs-a-input").each(function() {
                    totalBsA += parseFloat($(this).val()) || 0;
                });
                $(".bs-b-input").each(function() {
                    totalBsB += parseFloat($(this).val()) || 0;
                });
                $(".bs-c-input").each(function() {
                    totalBsC += parseFloat($(this).val()) || 0;
                });
                $(".majun-input").each(function() {
                    totalMajun += parseFloat($(this).val()) || 0;
                });

                $("#totalKnitting").val(totalKnitting.toFixed(2));
                $("#totalBsA").val(totalBsA.toFixed(2));
                $("#totalBsB").val(totalBsB.toFixed(2));
                $("#totalBsC").val(totalBsC.toFixed(2));
                $("#totalMajun").val(totalMajun.toFixed(2));
                $("#totalActualQty").val(totalKnitting.toFixed(2));
            }

            function updateRowNumbers() {
                $("#formTable tbody tr").each(function(index) {
                    $(this).find(".row-number").text(index + 1);
                });
            }

            $("#dynamicForm").on("submit", function() {
                $(".tanggal-perencanaan").each(function() {
                    if (!$(this).val()) {
                        $(this).val(new Date().toISOString().split('T')[0]);
                    }
                });
            });

            $(document).on("input", ".knitting-input, .bs-a-input, .bs-b-input, .bs-c-input, .majun-input", function() {
                updateTotal();
            });

            $(document).on("click", "#addRow", function(){
                rowGroupCounter++;
                let rowCount = $("#formTable tbody tr").length;
                let workOrderCode = $("input[name='work_order_code[]']").first().val();
                let ukuranText = $(".ukuran-cell").first().data("ukuran");
                let defaultTanggal = $(".tanggal-perencanaan").first().val();
                let defaultTanggalDisplay = $(".tanggal-perencanaan-display").first().val();

                machinePics.forEach((pic, index) => {
                    rowCount++;
                    let newRow = `
                        <tr data-machine-id="${pic.machine_id || 'default'}" data-row-group="${rowGroupCounter}">
                            <td class="row-number">${rowCount}</td>
                            <td>
                                <input type="text" name="work_order_code[]" class="form-control text-center" value="${workOrderCode}" readonly>
                                <input type="hidden" name="machine_id[]" value="${pic.machine_id || ''}">
                                <input type="hidden" name="plan_machine_id[]" value="${pic.id || ''}">
                            </td>
                            <td><input type="text" name="pic[]" class="form-control text-center" value="${pic.pic}" readonly></td>
                            <td>
                                <input type="text" name="tanggal_perencanaan_display[]" class="form-control text-center tanggal-perencanaan-display" value="${defaultTanggalDisplay}" readonly>
                                <input type="hidden" name="tanggal_perencanaan[]" class="tanggal-perencanaan" value="${defaultTanggal}">
                            </td>
                            <td class="text-center"><input type="text" name="status[]" class="form-control text-center" value="Knitting" readonly></td>
                            <td class="text-center align-middle ukuran-cell" data-ukuran="${ukuranText}">${ukuranText}</td>
                            <td><input type="number" step="0.01" name="knitting[]" class="form-control knitting-input text-center" placeholder="0.00" required></td>
                            <td><input type="number" step="0.01" name="bs_a_qty[]" class="form-control bs-a-input text-center" placeholder="0.00"></td>
                            <td><input type="number" step="0.01" name="bs_b_qty[]" class="form-control bs-b-input text-center" placeholder="0.00"></td>
                            <td><input type="number" step="0.01" name="bs_c_qty[]" class="form-control bs-c-input text-center" placeholder="0.00"></td>
                            <td><input type="number" step="0.01" name="majun_gram[]" class="form-control majun-input text-center" placeholder="0.00"></td>
                        </tr>
                    `;
                    $("#formTable tbody").append(newRow);
                });

                updateRowNumbers();
                updateTotal();
            });

            setDefaultDate();
            updateTotal();
        });
    </script>
</div>
@endsection
