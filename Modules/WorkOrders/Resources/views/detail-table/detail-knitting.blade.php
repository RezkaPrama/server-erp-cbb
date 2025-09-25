<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Input Per PIC Mesin</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_detail">
                <thead class="thead-dark">
                    <tr class="bg-dark text-white">
                        <th class="text-center align-middle">PIC</th>
                        <th class="text-center align-middle">Mesin</th>
                        <th class="text-center align-middle">Jumlah Diproses</th>
                        <th class="text-center align-middle">BS A</th>
                        <th class="text-center align-middle">BS B</th>
                        <th class="text-center align-middle">BS C</th>
                        <th class="text-center align-middle">Majun (gram)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalProcessed = 0; @endphp
                    @foreach($machineAssignments as $index => $machine)
                    <tr>
                        <td class="text-center align-middle">{{ $machine->pic ?? 'PIC ' . ($index + 1) }}</td>
                        <td class="text-center align-middle">{{ $machine->machine_id }}</td>
                        <td class="text-center align-middle">
                            <input type="hidden" name="machine_assignments[{{ $index }}][machine_id]" value="{{ $machine->id }}">
                            <input type="hidden" name="work_order_id" value="{{ $workOrder->id }}">
                            <input type="number" class="form-control machine-qty" name="machine_assignments[{{ $index }}][actual_qty_knitting]" value="{{ old('machine_assignments.' . $index . '.actual_qty_knitting', $machine->actual_qty_knitting ?? 0) }}" min="0" step="0.1" data-index="{{ $index }}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-a-qty" name="machine_assignments[{{ $index }}][bs_a_qty]" value="{{ old('machine_assignments.' . $index . '.bs_a_qty', $machine->bs_a_qty ?? 0) }}" min="0" step="0.1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-b-qty" name="machine_assignments[{{ $index }}][bs_b_qty]" value="{{ old('machine_assignments.' . $index . '.bs_b_qty', $machine->bs_b_qty ?? 0) }}" min="0" step="0.1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-c-qty" name="machine_assignments[{{ $index }}][bs_c_qty]" value="{{ old('machine_assignments.' . $index . '.bs_c_qty', $machine->bs_c_qty ?? 0) }}" min="0" step="0.1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control majun-gram" name="machine_assignments[{{ $index }}][majun_gram]" value="{{ old('machine_assignments.' . $index . '.majun_gram', $machine->majun_gram ?? 0) }}" min="0" step="0.01">
                        </td>
                    </tr>
                    @endforeach
                    <tr class="table-info">
                        <td class="text-center align-middle" colspan="2"><strong>Total</strong></td>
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
                    </tr>
                </tbody>
            </table>
            <div class="mt-2">
                <small class="text-muted">Total yang diproses tidak boleh melebihi sisa qty ({{ $remainingQty }})</small>
            </div>
        </div>
    </div>
</div>