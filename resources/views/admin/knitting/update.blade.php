@extends('layouts.app')
@section('content')

@section('styles')
<style>
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }
    
    #knittingTable {
        min-width: 1200px; /* Adjust this value based on your total table width */
        width: 100%;
        table-layout: auto;
    }
    
    /* Make sure the table header stays visible when scrolling horizontally */
    #knittingTable thead th {
        position: sticky;
        top: 0;
        background-color: #198754;
        z-index: 1;
    }
</style>
@endsection

<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">

    <div class="mb-13 text-center">
        <h1 class="mb-3">Perbaharui Proses Knitting</h1>
    </div>

    <div class="row">
        <div class="col-6">
            <label for="">Kode :</label>
            <input type="text" class="form-control" value="{{ $order->work_order_code }}" readonly>
        </div>

        <div class="col-6">
            <label for="">Nama Produk :</label>
            @if ($order->details->isNotEmpty())
            @foreach ($order->details as $detail)
            <input type="text" class="form-control" value="{{ $detail->product_name }}" readonly>
            @endforeach
            @else
            <input type="text" class="form-control" value="Tidak Ada Produk" readonly>
            @endif
        </div>

    </div>
    <br>
    <div class="row">
        <div class="col">
            <label for="">Tanggal Mulai Knitting :</label>
            <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($order->knitting_start_date)->translatedFormat('l, d F Y') }}" readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai Knitting :</label>
            <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($order->knitting_end_date)->translatedFormat('l, d F Y') }}" readonly>
        </div>
    </div>

    <br>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanQc" class="btn btn-primary">Proses Knitting</button>
    </div>

    <form id="formQc" action="{{ route('knitting.proses') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $order->production_plan_id }}">
        <input type="hidden" name="work_order_id" value="{{ $order->id }}">
        <input type="hidden" name="work_order_code" value="{{ $order->work_order_code }}">

        <div>
            <div class="table-responsive" style="overflow-x: auto; max-width: 100%; width: 100%;">
                <table class="table table-bordered mt-3" id="knittingTable" style="min-width: 1200px;">
                    <thead style="background-color: #198754; color: white;">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">SPK</th>
                            <th class="text-center">PIC</th>
                            <th class="text-center">Tanggal Knitting</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Ukuran</th>
                            <th class="text-center">Actual Qty Knitting</th>
                            <th class="text-center">BS A Qty Knitting</th>
                            <th class="text-center">BS B Qty Knitting</th>
                            <th class="text-center">BS C Qty Knitting</th>
                            <th class="text-center">Majun Gram Knitting</th>
                        </tr>
                    </thead>
                    <tbody id="knittingTableBody">
                        {{-- @foreach ($order->planMachines->take(3) as $index => $pic) --}}
                        @foreach ($order->planMachines->where('work_order_id', $order->id) as $index => $pic)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                            <td>
                                <input type="hidden" name="plan_machine_id[]" value="{{ $pic->id }}">
                                <input type="text" name="pic[{{ $pic->id }}]" class="form-control" value="{{ $pic->pic }}" readonly>
                            </td>
                            <td><input type="date" class="form-control" name="tanggal_knitting[{{ $pic->id }}]" value="{{ $pic->tanggal_knitting }}"></td>
                            <td>{{ $order->manufacturePlan->status ?? 'Tidak Ada Status' }}</td>
                            <td class="text-center align-middle">
                                @php
                                $product_id = null;
                                if ($order && $order->details && $order->details->count() > 0) {
                                $product_id = $order->details->first()->id_product;
                                }
    
                                $ukuran = isset($productSizes[$product_id]) ? $productSizes[$product_id] : 'N/A';
                                @endphp
                                <input type="hidden" name="ukuran[{{ $pic->id }}]" value="{{ $ukuran }}">
                                {{ $ukuran }}
                            </td>
                            <td><input type="number" step="0.01" name="actual_qty_knitting[{{ $pic->id }}]" class="form-control text-end actual_qty_knitting" placeholder="0.00" value="{{ $pic->actual_qty_knitting ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_a_qty[{{ $pic->id }}]" class="form-control text-end bs_a_qty" placeholder="0.00" value="{{ $pic->bs_a_qty ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_b_qty[{{ $pic->id }}]" class="form-control text-end bs_b_qty" placeholder="0.00" value="{{ $pic->bs_b_qty ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_c_qty[{{ $pic->id }}]" class="form-control text-end bs_c_qty" placeholder="0.00" value="{{ $pic->bs_c_qty ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="majun_gram[{{ $pic->id }}]" class="form-control text-end majun_gram" placeholder="0.00" value="{{ $pic->majun_gram ?? '0.00' }}"></td>
                        </tr>
                        @endforeach
                        <tr class="fw-bold text-center table-secondary" id="totalRow">
                            <td colspan="6" class="text-end"><strong>Total:</strong></td>
                            <td><input type="text" id="total_actual_qty" name="total_actual_qty" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_a_qty" name="total_bs_a_qty" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_b_qty" name="total_bs_b_qty" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_c_qty" name="total_bs_c_qty" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_majun_gram" name="total_majun_gram" class="form-control text-end fw-bold" readonly></td>
                        </tr>
                    </tbody>
                </table>
            </div>
    
            <a href="{{ url('/admin/knitting_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali </a>
            <button type="button" id="addRow" class="btn btn-warning"><i class="fa fa-plus"></i> Tambah Data </button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-pen"></i> Update </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    const getAdditionalMachines = "{{ route('knitting.getAdditionalMachines') }}";
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("btnSelesaikanQc").addEventListener("click", function() {
        const workOrderId = {{ $order->id }};
        
        // Fetch data from t_perencanaan
        fetch("{{ route('knitting.getPerencanaan') }}?work_order_id=" + workOrderId, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.perencanaan) {
                // Update the form fields with data from t_perencanaan if needed
                data.perencanaan.forEach(item => {
                    const machineId = item.machine_id;
                    const fieldActualQty = document.querySelector(`input[name="actual_qty_knitting[${machineId}]"]`);
                    if (fieldActualQty) {
                        fieldActualQty.value = item.actual_qty_knitting || '0.00';
                    }
                    // Update other fields as needed
                });
            }
            
            // Show the form after fetching data
            document.getElementById("formQc").style.display = "block";
            this.style.display = "none";
            calculateAllTotals();
        })
        .catch(error => {
            console.error('Error fetching perencanaan data:', error);
            // Show the form anyway even if fetch fails
            document.getElementById("formQc").style.display = "block";
            this.style.display = "none";
            calculateAllTotals();
        });
    });

    function calculateTotal(className, totalId) {
        let total = 0;
        document.querySelectorAll("." + className).forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById(totalId).value = total.toFixed(2);
    }

    function calculateAllTotals() {
        calculateTotal("actual_qty_knitting", "total_actual_qty");
        calculateTotal("bs_a_qty", "total_bs_a_qty");
        calculateTotal("bs_b_qty", "total_bs_b_qty");
        calculateTotal("bs_c_qty", "total_bs_c_qty");
        calculateTotal("majun_gram", "total_majun_gram");
    }

    const qtyFields = ["actual_qty_knitting", "bs_a_qty", "bs_b_qty", "bs_c_qty", "majun_gram"];

    // Add event listeners to existing fields
    function addInputListeners() {
        qtyFields.forEach(className => {
            document.querySelectorAll("." + className).forEach(input => {
                input.addEventListener("input", calculateAllTotals);
            });
        });
    }

    addInputListeners();

    // Add Row Button Click Handler
    document.getElementById("addRow").addEventListener("click", function() {
        const workOrderId = {{ $order->id }};
        const url = getAdditionalMachines + "?work_order_id=" + workOrderId + "&new_row=true";

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server Error:', text);
                    throw new Error('Network response was not ok');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.machines && data.machines.length > 0) {
                console.log('Response data:', data);

                const rowCount = document.querySelectorAll('#knittingTableBody tr:not(#totalRow)').length;
                const tbody = document.getElementById('knittingTableBody');
                const totalRow = document.getElementById('totalRow');

                data.machines.forEach((machine, index) => {
                    const newRow = document.createElement('tr');
                    const position = rowCount + index + 1;

                    // Safely access properties with nullish coalescing
                    const machineId = machine.id || '';
                    const machinePic = machine.pic || '';
                    const machineUkuran = machine.ukuran || 'N/A';
                    const actualQty = machine.actual_qty_knitting || '0.00';
                    const bsAQty = machine.bs_a_qty || '0.00';
                    const bsBQty = machine.bs_b_qty || '0.00';
                    const bsCQty = machine.bs_c_qty || '0.00';
                    const majunGram = machine.majun_gram || '0.00';

                    newRow.innerHTML = `
                        <td class="text-center">${position}</td>
                        <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                        <td>
                            <input type="hidden" name="plan_machine_id[]" value="${machineId}">
                            <input type="text" name="pic[${machineId}]" class="form-control" value="${machinePic}">
                        </td>
                        <td><input type="date" class="form-control" name="tanggal_knitting[${machineId}]" required value="${new Date().toISOString().split('T')[0]}"></td>
                        <td>{{ $order->manufacturePlan->status ?? 'Tidak Ada Status' }}</td>
                        <td class="text-center align-middle">
                            <input type="hidden" name="ukuran[${machineId}]" value="${machineUkuran}">
                            ${machineUkuran}
                        </td>
                        <td><input type="number" step="0.01" name="actual_qty_knitting[${machineId}]" class="form-control text-end actual_qty_knitting" placeholder="0.00" value="${actualQty}"></td>
                        <td><input type="number" step="0.01" name="bs_a_qty[${machineId}]" class="form-control text-end bs_a_qty" placeholder="0.00" value="${bsAQty}"></td>
                        <td><input type="number" step="0.01" name="bs_b_qty[${machineId}]" class="form-control text-end bs_b_qty" placeholder="0.00" value="${bsBQty}"></td>
                        <td><input type="number" step="0.01" name="bs_c_qty[${machineId}]" class="form-control text-end bs_c_qty" placeholder="0.00" value="${bsCQty}"></td>
                        <td><input type="number" step="0.01" name="majun_gram[${machineId}]" class="form-control text-end majun_gram" placeholder="0.00" value="${majunGram}"></td>
                    `;

                    tbody.insertBefore(newRow, totalRow);
                });

                addInputListeners();
                calculateAllTotals();
            } else {
                console.log('Response data (no machines):', data);
                alert('Tidak ada mesin tambahan yang tersedia.');
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            alert('Terjadi kesalahan saat mengambil data mesin tambahan. Silakan cek console untuk detail.');
        });
    });

    // Calculate totals on page load
    calculateAllTotals();
});

</script> 
@endpush