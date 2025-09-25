@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="container text-center">
        <h2>Form Input Perencanaan QC</h2>

        <form id="dynamicForm" action="{{ route('pembayaranpiutang.simpan') }}" method="POST">
            @csrf            
            <table id="formTable" class="table table-bordered">
                <thead style="background-color: #007bff; color: white;">
                    <tr>
                        <th><strong>No.</strong></th>
                        <th style="width: 40%;">Work Order Code</th>
                        <th style="width: 20%;">Tanggal Perencanaan</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 15%;">Ukuran</th>
                        <th style="width: 20%;">Actual Qty QC</th>
                        <th><strong>Aksi</strong></th>
                    </tr>
                </thead>
                <tbody id="qcBody">
                    @foreach($t_work_orders as $index => $workOrder)
                    <tr>
                        <td class="row-number">{{ $index + 1 }}</td>
                        <td>
                            <input type="text" name="work_order_code[]" class="form-control text-center" value="{{ $workOrder->work_order_code }}" readonly>
                        </td>
                        <td>
                            <input type="text" name="tanggal_perencanaan_display[]" class="form-control text-center tanggal-perencanaan-display" readonly>
                            <input type="hidden" name="tanggal_perencanaan[]" class="tanggal-perencanaan">
                        </td>
                        <td class="text-center">
                            <input type="text" name="status[]" class="form-control text-center" value="QC" readonly>
                        </td>
                        <td class="text-center align-middle ukuran-cell" data-ukuran="{{ $productSizes['body2'] }} x {{ $productSizes['body1'] }}">
                            {{ $productSizes['body2'] }} x {{ $productSizes['body1'] }}
                        </td>                        
                        <td>
                            <input type="number" step="0.01" name="qc[]" class="form-control qc-input text-center" placeholder="0.00" required>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger removeRow"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right"><strong>Total:</strong></td>
                        <td><input type="text" id="totalQC" class="form-control text-center" readonly></td>
                        <td></td>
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

            function formatTanggal(tanggal) {
                let bulanNama = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                let tgl = tanggal.getDate();
                let bln = bulanNama[tanggal.getMonth()];
                let thn = tanggal.getFullYear();
                return `${tgl} ${bln} ${thn}`;
            }

            function setDefaultDate() {
                let today = new Date();
                let todayFormatted = today.toISOString().split('T')[0];
                let todayDisplay = formatTanggal(today);
                
                $(".tanggal-perencanaan").val(todayFormatted);
                $(".tanggal-perencanaan-display").val(todayDisplay);
            }

            function updateTotal() {
                let total = 0;
                $(".qc-input").each(function() {
                    let val = parseFloat($(this).val()) || 0;
                    total += val;
                });

                $("#totalQC").val(total.toFixed(2));
                $("#totalActualQty").val(total.toFixed(2));
            }

            function updateRowNumbers() {
                $("#formTable tbody tr").each(function(index) {
                    $(this).find(".row-number").text(index + 1);
                });
            }

            $("#dynamicForm").on("submit", function() {
                $(".tanggal-perencanaan").each(function() {
                    if (!$(this).val()) {
                        let defaultTanggal = new Date().toISOString().split('T')[0];
                        $(this).val(defaultTanggal);
                    }
                });
            });

            $(document).on("input", ".qc-input", function() {
                updateTotal();
            });

            $(document).on("click", ".removeRow", function(){
                $(this).closest("tr").remove();
                updateRowNumbers();
                updateTotal();
            });

            $(document).on("click", "#addRow", function(){
                let rowCount = $("#formTable tbody tr").length + 1;

                let defaultTanggal = $(".tanggal-perencanaan").first().val();
                let defaultTanggalDisplay = $(".tanggal-perencanaan-display").first().val();
                let workOrderCode = $("input[name='work_order_code[]']").first().val();
                let ukuranText = $(".ukuran-cell").first().data("ukuran");

                let newRow = `
                    <tr>
                        <td class="row-number">${rowCount}</td>
                        <td><input type="text" name="work_order_code[]" class="form-control text-center" value="${workOrderCode}" readonly></td>
                        <td>
                            <input type="text" name="tanggal_perencanaan_display[]" class="form-control text-center tanggal-perencanaan-display" value="${defaultTanggalDisplay}" readonly>
                            <input type="hidden" name="tanggal_perencanaan[]" class="tanggal-perencanaan" value="${defaultTanggal}">
                        </td>
                        <td class="text-center">
                            <input type="text" name="status[]" class="form-control text-center" value="QC" readonly>
                        </td>
                        <td class="text-center align-middle ukuran-cell" data-ukuran="${ukuranText}">
                            ${ukuranText}
                        </td>
                        <td><input type="number" step="0.01" name="qc[]" class="form-control qc-input text-center" placeholder="0.00" required></td>
                        <td><button type="button" class="btn btn-danger removeRow"><i class="fa fa-trash"></i></button></td>
                    </tr>
                `;

                $("#formTable tbody").append(newRow);
                updateRowNumbers();
            });

            // Inisialisasi saat load
            setDefaultDate();
            updateTotal();
        });
    </script>
</div>
@endsection
