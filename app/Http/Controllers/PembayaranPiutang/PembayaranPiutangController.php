<?php

namespace App\Http\Controllers\PembayaranPiutang;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PembayaranPiutang\m_pembayaran_piutang;
use App\Models\Piutang\t_acc_piutang;
use Illuminate\Support\Facades\Auth;

class PembayaranPiutangController extends Controller
{
    public function index()
    {   
        return view('admin/pembayaranpiutang.datapiutang');
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
       
            // Simpan ke tabel m_pembayaran_piutang
            m_pembayaran_piutang::create([
                'tanggal_bayar'     => $request->tanggal_bayar,
                'no_piutang'        => $request->no_piutang,
                'no_penjualan'         => $request->no_penjualan,
                'netto'             => $request->netto,
                'metode_pembayaran' => $request->metode_pembayaran,
                'jumlah_bayar'      => $request->jumlah_bayar,
                'sisa_bayar'        => $request->sisa_bayar,
                'status'            => $request->status,
                'keterangan'        => $request->keterangan,
                'nama_user'         => auth()->user()->name,
            ]);
    
            DB::commit();
    
            return redirect()->route('pembayaranpiutang.detail')->with('success', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show()
    {
        return view('admin/pembayaranpiutang.datapiutang')->with('m_pembayaran_piutang',m_pembayaran_piutang::all());
    }

    
    public function edit(string $id)
    {
        return view('admin/pembayaranpiutang.edit')->with('m_pembayaran_piutang',m_pembayaran_piutang::find($id));
    }

    public function tampil(string $id)
    {
        return view('admin/pembayaranpiutang.tampil')->with('m_pembayaran_piutang',m_pembayaran_piutang::find($id));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'sisa_bayar' => 'nullable|numeric',
            'status' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        $jumlah_bayar = str_replace(['Rp. ', '.'], '', $request->jumlah_bayar);
        $sisa_bayar = str_replace(['Rp. ', '.'], '', $request->sisa_bayar);

        
        $m_pembayaran_piutang = [
            'user_id' => Auth::id(),
            'no_penjualan'=>$request->input('no_penjualan'),
            'netto'=>$request->input('netto'),
            'metode_pembayaran'=>$request->input('metode_pembayaran'),
            'jumlah_bayar'=>$request->input('jumlah_bayar'),
            'sisa_bayar' => $request->sisa_bayar != '' ? $request->sisa_bayar : null,
            'status'=>$request->input('status'),
            'tanggal_bayar'=>$request->input('tanggal_bayar'),
            'keterangan'=>$request->input('keterangan'),
        ];
        $m_pembayaran_piutang = m_pembayaran_piutang::where('id',$id)->update($m_pembayaran_piutang);
        return redirect()->route('pembayaranpiutang.datapiutang')->with('success','Pembayaran Piutang Berhasil Diubah');
    }

    public function destroy(string $id)
    {
        $m_pembayaran_piutang = m_pembayaran_piutang::where('id',$id)->delete();
        return redirect()->route('pembayaranpiutang.datapiutang')->with('success','Pembayaran Piutang Berhasil Dihapus');
    }

    public function dataPiutang()
    {
        // Ambil semua data pembayaran piutang
        $m_pembayaran_piutang = m_pembayaran_piutang::with('user')->get();

        return view('admin/pembayaranpiutang.datapiutang', compact('m_pembayaran_piutang'));
    }

    public function getPiutang(Request $request)
    {
        $piutang = t_acc_piutang::where('no_piutang', $request->no_piutang)->first();

        if ($piutang) {
            return response()->json([
                'no_penjualan' => $piutang->no_penjualan,
                'netto' => $piutang->netto
            ]);
        }

        return response()->json([], 404);
    }
}



    

