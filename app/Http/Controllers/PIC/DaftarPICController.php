<?php

namespace App\Http\Controllers\PIC;

use Illuminate\Http\Request;
use App\Models\PIC\m_daftar_pic;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

use App\Models\WorkOrders\t_work_orders;
use App\Models\MPlanMachine\m_plan_machine;

class DaftarPICController extends Controller
{
   
    public function index()
    {
        return view('admin/pic.detail');
    }
        
    public function show()
    {
        // Ambil data dari tabel m_plan_machine berdasarkan manufacture_plan_id
            $picData = DB::table('m_plan_machine')
            ->select('plan_id', 'pic', 'pic_qc', 'pic_sewing', 'pic_setting', 'pic_lipatan', 'pic_packing')
            ->get();
        

        // Kelompokkan data berdasarkan plan_id
        $groupedPicData = $picData->groupBy('plan_id');

        // Ambil semua order dan pass data ke view
        $orders = t_work_orders::all();  // Sesuaikan dengan cara mengambil data order
        
        return view('admin/pic.detail', compact('orders', 'groupedPicData'));
    }

        
        

   
}
