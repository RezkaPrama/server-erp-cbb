<?php

namespace App\Http\Controllers\QrCode;

use Endroid\QrCode\QrCode;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\WorkOrders\t_work_orders;

class QrCodeController extends Controller
{
    public function generateQrCode($id)
    {
        // Ambil data work order berdasarkan ID
        $workOrder = t_work_orders::find($id);

        if (!$workOrder) {
            return abort(404, 'Work Order tidak ditemukan.');
        }

        // Generate QR Code dari work_order_code
        $qrCode = QrCode::size(200)->generate($workOrder->qr_code);

        return view('qrcode', compact('qrCode', 'workOrder'));
    }
}
