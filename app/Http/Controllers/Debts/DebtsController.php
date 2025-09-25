<?php

namespace App\Http\Controllers\Debts;

use App\Http\Controllers\Controller;
use App\Models\Debts\Debts;
use Illuminate\Http\Request;

class DebtsController extends Controller
{
    public function show()
    {
        $debts = Debts::with('purchase')->get();
        return view('admin/debts.detail', compact('debts'));
    }
}
