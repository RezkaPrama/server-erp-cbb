<?php

namespace App\Http\Controllers\PembayaranHutang;

use App\Http\Controllers\Controller;
use App\Models\Debts\Debts;
use App\Models\PembayaranHutang\m_pembayaran_hutang;
use App\Models\Piutang\t_acc_piutang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranHutangController extends Controller
{
    public function index()
    {
        $piutangs = t_acc_piutang::limit(10)->get(); 
        $debts = Debts::with('purchase.supplier')->get(); // Menggunakan model Eloquent     
  
        $debts = Debts::where('status', 'unpaid')->get(); // Hutang yang belum dibayar
        $m_pembayaran_hutang = m_pembayaran_hutang::with('debts.purchase')->get();
        return view('admin/pembayaranhutang.detail', compact('debts', 'm_pembayaran_hutang','piutangs'));
    }

   
    public function create()
    {
        
        $debts = Debts::where('status', 'unpaid')->get(); // Hutang yang belum dibayar
        return view('admin/pembayaranhutang.detail', compact('debts'));
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'debts_id' => 'required|exists:debts,id',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'sisa_bayar' => 'nullable|numeric',
            'status' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        $jumlah_bayar = str_replace(['Rp. ', '.'], '', $request->jumlah_bayar);
        $sisa_bayar = str_replace(['Rp. ', '.'], '', $request->sisa_bayar);

        
        $m_pembayaran_hutang = [
            'user_id' => Auth::id(),
            'debts_id' => $request->input('debts_id'),
            'metode_pembayaran'=>$request->input('metode_pembayaran'),
            'jumlah_bayar'=>$request->input('jumlah_bayar'),
            'sisa_bayar' => $request->sisa_bayar != '' ? $request->sisa_bayar : null,
            'status'=>$request->input('status'),
            'tanggal_bayar'=>$request->input('tanggal_bayar'),
            'keterangan'=>$request->input('keterangan'),
        ];

        $m_pembayaran_hutang = m_pembayaran_hutang::create($m_pembayaran_hutang);
        return redirect()->route('pembayaran.detail')->with('success','Pembayaran Berhasil Dilakukan');
    }

    public function show()
    {
        $debts = Debts::where('status', 'unpaid')->get();
        $m_pembayaran_hutang = m_pembayaran_hutang::all();
    
        return view('admin/pembayaranhutang.detail', compact('debts', 'm_pembayaran_hutang'));
    }

   
    public function edit(string $id)
    {
        $m_pembayaran_hutang = m_pembayaran_hutang::findOrFail($id); // pastikan ini objek, bukan string
        $debts = Debts::with('purchase')->get();
        return view('admin/pembayaranhutang.edit', compact('m_pembayaran_hutang', 'debts'));
    }

    public function tampil(string $id)
    {
        $m_pembayaran_hutang = m_pembayaran_hutang::findOrFail($id); // pastikan ini objek, bukan string
        $debts = Debts::with('purchase')->get();
        return view('admin/pembayaranhutang.tampil', compact('m_pembayaran_hutang', 'debts'));    }

    
    public function update(Request $request, string $id)
    {
        $request->validate([
            'debts_id' => 'required|exists:debts,id',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'sisa_bayar' => 'nullable|numeric',
            'status' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        $jumlah_bayar = str_replace(['Rp. ', '.'], '', $request->jumlah_bayar);
        $sisa_bayar = str_replace(['Rp. ', '.'], '', $request->sisa_bayar);

        
        $m_pembayaran_hutang = [
            'debts_id' => $request->input('debts_id'),
            'metode_pembayaran'=>$request->input('metode_pembayaran'),
            'jumlah_bayar'=>$request->input('jumlah_bayar'),
            'sisa_bayar' => $request->sisa_bayar != '' ? $request->sisa_bayar : null,
            'status'=>$request->input('status'),
            'tanggal_bayar'=>$request->input('tanggal_bayar'),
            'keterangan'=>$request->input('keterangan'),
        ];

        $m_pembayaran_hutang = m_pembayaran_hutang::where('id', $id)->update($m_pembayaran_hutang);
        return redirect()->route('pembayaran.detail')->with('success','Pembayaran Berhasil Diubah');
    }

  
    public function destroy(string $id)
    {
        $m_pembayaran_hutang = m_pembayaran_hutang::where('id', $id)->delete();
        return redirect()->route('pembayaran.detail')->with('success','Pembayaran Berhasil Dihapus');
    }

    public function laporan()
    {
        return view('pembayaran.laporan')->with('m_pembayaran_hutang',m_pembayaran_hutang::all());
    }

    public function export(Request $request)
    {
        $request->validate([
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
        ]);

        //return Excel::download(new PembayaranHutangController($request->periode_awal, $request->periode_akhir), 'laporan_pembayaran.xlsx');
    }

    // API untuk mengambil semua data berdasarkan pencarian
    public function searchPiutangs(Request $request)
    {
        $query = $request->input('q'); // Ambil input pencarian

        // Cari berdasarkan no_piutang atau no_faktur
        $piutangs = t_acc_piutang::where('no_piutang', 'LIKE', "%{$query}%")
            ->orWhere('no_faktur', 'LIKE', "%{$query}%")
            ->limit(50) // Batasi hasil agar tidak terlalu banyak
            ->get();

        return response()->json($piutangs);
    }

  
}
