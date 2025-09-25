<?php

namespace App\Http\Controllers\MPlanMachine;

use App\Http\Controllers\Controller;
use App\Models\MPlanMachine\m_plan_machine;
use Illuminate\Http\Request;

class MPlanMachineController extends Controller
{
    public function index()
    {
        return view('admin/knitting.edit')->with('m_plan_machine',m_plan_machine::all());
    }

    public function update(Request $request)
    {
        $request->validate([
            'work_order_code' => 'required|string|exists:t_work_orders,work_order_code',
            'pic_id' => 'required|integer|exists:m_plan_machine_assignments,pic_id',
            'field' => 'required|string',
            'value' => 'required|numeric',
        ]);

        // Update data di m_plan_machine_assignments
        $assignment = m_plan_machine::where('pic_id', $request->pic_id)
            ->where('work_order_code', $request->work_order_code)
            ->first();

        if ($assignment) {
            $assignment->update([$request->field => $request->value]);
        } else {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Data berhasil diperbarui']);
    }


}
