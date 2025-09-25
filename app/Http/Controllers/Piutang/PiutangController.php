<?php

namespace App\Http\Controllers\Piutang;

use App\Http\Controllers\Controller;
use App\Models\Piutang\t_acc_piutang;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PiutangController extends Controller
{
    public function show()
    {
        //Ambil tahun saat ini
        $currentYear = Carbon::now()->year;

        //Ambil data piutang dari tahun 2023 sampai sekarang
        $piutangs = t_acc_piutang::whereYear('tgl_terima', '>=', 2023)->get();

        //Hitung total piutang dari nilai netto
        $totalPiutang = $piutangs->sum('netto');

        return view('admin/piutang.detail', compact('piutangs', 'totalPiutang'));
    }
}
