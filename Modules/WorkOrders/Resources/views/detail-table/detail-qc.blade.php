<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Input Per PIC QC</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_detail">
                <thead class="thead-dark">
                    <tr class="bg-dark text-white">
                        <th class="text-center align-middle">PIC</th>
                        <th class="text-center align-middle">Produk</th>
                        <th class="text-center align-middle">Ukuran</th>
                        <th class="text-center align-middle">Warna</th>
                        <th class="text-center align-middle">Target</th>
                        <th class="text-center align-middle">Jumlah Diproses</th>
                        <th class="text-center align-middle">BS A</th>
                        <th class="text-center align-middle">BS B</th>
                        <th class="text-center align-middle">BS C</th>
                        <th class="text-center align-middle">Majun (gram)</th>
                        <th class="text-center align-middle">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalProcessed = 0; @endphp
                    @foreach($machineAssignments as $index => $machine)
                    @php
                    // Get product name from work order details
                    $productName = '';
                    $workOrderId = $machine->work_id;

                    // Check if this is a transferred/partial workorder
                    $originalWorkOrderId = $workOrder->parent_id ?: $workOrder->id;

                    // First try to get product name from current workorder details
                    foreach($workOrder->workOrderDetails as $detail) {
                    if($detail->work_order_id == $workOrderId) {
                    $productName = $detail->product_name;
                    break;
                    }
                    }

                    // If not found and this is a child workorder, try to match with the parent
                    if(empty($productName) && $workOrder->parent_id) {
                    // Try to find product in parent workorder details
                    $parentWorkOrder = Modules\WorkOrders\Entities\WorkOrder::with('workOrderDetails')->find($workOrder->parent_id);
                    if($parentWorkOrder) {
                    foreach($parentWorkOrder->workOrderDetails as $detail) {
                    // Match either by work_id or by product characteristics
                    if($detail->work_order_id == $workOrderId ||
                    (isset($machine->product_id) && $detail->id_product == $machine->product_id)) {
                    $productName = $detail->product_name;
                    break;
                    }
                    }
                    }
                    }

                    // Default fallback
                    if(empty($productName)) {
                    $productName = 'Produk ' . ($index + 1);
                    }
                    @endphp
                    {{-- @php
                    // Get product name from work order details
                    $productName = '';
                    foreach($workOrder->workOrderDetails as $detail) {
                    if($detail->work_order_id == $machine->work_id) {
                    $productName = $detail->product_name;
                    break;
                    }
                    }
                    if(empty($productName)) {
                    $productName = 'Produk ' . ($index + 1);
                    }
                    @endphp --}}
                    <tr>
                        <td class="text-center align-middle">{{ $machine->pic ?? 'PIC ' . ($index + 1) }}</td>
                        <td class="text-center align-middle">{{ $productName }}</td>
                        <td class="text-center align-middle">
                            <input type="text" class="form-control" name="machine_assignments[{{ $index }}][size_qc]" value="{{ old('machine_assignments.' . $index . '.size_qc', $machine->size_qc ?? '') }}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="text" class="form-control" name="machine_assignments[{{ $index }}][color_qc]" value="{{ old('machine_assignments.' . $index . '.color_qc', $machine->color_qc ?? '') }}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control" name="machine_assignments[{{ $index }}][target_qc]" value="{{ old('machine_assignments.' . $index . '.target_qc', $machine->target_qc ?? 0) }}" min="0" step="0.01">
                        </td>
                        <td class="text-center align-middle">
                            <input type="hidden" name="machine_assignments[{{ $index }}][machine_id]" value="{{ $machine->id }}">
                            <input type="hidden" name="work_order_id" value="{{ $workOrder->id }}">
                            <input type="number" class="form-control machine-qty" name="machine_assignments[{{ $index }}][actual_qty_qc]" value="{{ old('machine_assignments.' . $index . '.actual_qty_qc', $machine->actual_qty_qc ?? 0) }}" min="0" step="0.1" data-index="{{ $index }}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-a-qty" name="machine_assignments[{{ $index }}][bs_a_qty_qc]" value="{{ old('machine_assignments.' . $index . '.bs_a_qty_qc', $machine->bs_a_qty_qc ?? 0) }}" min="0" step="0.1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-b-qty" name="machine_assignments[{{ $index }}][bs_b_qty_qc]" value="{{ old('machine_assignments.' . $index . '.bs_b_qty_qc', $machine->bs_b_qty_qc ?? 0) }}" min="0" step="0.1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-c-qty" name="machine_assignments[{{ $index }}][bs_c_qty_qc]" value="{{ old('machine_assignments.' . $index . '.bs_c_qty_qc', $machine->bs_c_qty_qc ?? 0) }}" min="0" step="0.1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control majun-gram" name="machine_assignments[{{ $index }}][majun_gram_qc]" value="{{ old('machine_assignments.' . $index . '.majun_gram_qc', $machine->majun_gram_qc ?? 0) }}" min="0" step="0.01">
                        </td>
                        <td class="text-center align-middle">
                            <input type="text" class="form-control" name="machine_assignments[{{ $index }}][note_qc]" value="{{ old('machine_assignments.' . $index . '.note_qc', $machine->note_qc ?? '') }}">
                        </td>
                    </tr>
                    @endforeach
                    <tr class="table-info">
                        <td class="text-center align-middle" colspan="5"><strong>Total</strong></td>
                        <td>
                            <input type="number" class="form-control" id="total_processed_qty" name="processed_qty" value="{{ old('processed_qty', 0) }}" step="0.1" readonly>
                        </td>
                        <td>
                            <input type="number" class="form-control" id="total_bs_a_qty" name="bs_a_qty" value="{{ old('bs_a_qty', 0) }}" step="0.1" readonly>
                        </td>
                        <td>
                            <input type="number" class="form-control" id="total_bs_b_qty" name="bs_b_qty" value="{{ old('bs_b_qty', 0) }}" step="0.1" readonly>
                        </td>
                        <td>
                            <input type="number" class="form-control" id="total_bs_c_qty" name="bs_c_qty" value="{{ old('bs_c_qty', 0) }}" step="0.1" readonly>
                        </td>
                        <td>
                            <input type="number" class="form-control" id="total_majun_gram" name="majun_gram" value="{{ old('majun_gram', 0) }}" step="0.01" readonly>
                        </td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-2">
                <small class="text-muted">Total yang diproses tidak boleh melebihi sisa qty ({{ $remainingQty }})</small>
            </div>
        </div>
    </div>
</div>