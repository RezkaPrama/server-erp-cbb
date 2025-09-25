<?php

namespace App\Http\Controllers\Bank;

use Illuminate\Http\Request;
use App\Models\Bank\m_bank;
use App\Http\Controllers\Controller;

class BankController extends Controller
{
    
    public function index()
    {
        return view('admin/bank.create');
    }

   
    public function store(Request $request)
    {
        $m_bank = [
            'rekening'=>$request->input('rekening'),
            'cabang'=>$request->input('cabang'),
            'atas_nama'=>$request->input('atas_nama'),
        ];

        $m_bank = m_bank::create($m_bank);
        return redirect()->route('bank.detail')->with('success','Nomor Rekening Berhasil Disimpan');
    }

   
    public function tampil(string $id)
    {
        return view('admin/bank.tampil')->with('m_bank',m_bank::find($id));
    }

    public function show()
    {
        return view('admin/bank.detail')->with('m_bank',m_bank::all());
    }

    
    public function edit(string $id)
    {
        return view('admin/bank.edit')->with('m_bank',m_bank::find($id));
    }

    
    public function update(Request $request, string $id)
    {
        $m_bank = [
            'rekening'=>$request->input('rekening'),
            'cabang'=>$request->input('cabang'),
            'atas_nama'=>$request->input('atas_nama'),
        ];

        $m_bank = m_bank::where('id', $id)->update($m_bank);
        return redirect()->route('bank.detail')->with('success','Nomor Rekening Berhasil Diubah');
    }

    
    public function destroy(string $id)
    {
        $m_bank = m_bank::where('id', $id)->delete();
        return redirect()->route('bank.detail')->with('success','Nomor Rekening Berhasil Dihapus');
    }
}
