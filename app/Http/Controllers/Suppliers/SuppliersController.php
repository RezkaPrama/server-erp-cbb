<?php

namespace App\Http\Controllers\Suppliers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Suppliers\m_suppliers;

class SuppliersController extends Controller
{
    
    public function index()
    {
        return view('admin/suppliers.create');
    }

    
    public function store(Request $request)
    {
        
        $m_suppliers = [
            'id_jenis_toko'=>$request->input('id_jenis_toko'),
            'register'=>$request->input('register'),
            'nama'=>$request->input('nama'),
            'alamat'=>$request->input('alamat'),
            'idkota'=>$request->input('idkota'),
            'kode_cab'=>$request->input('kode_cab'),
            'telepon'=>$request->input('telepon'),
            'telepon_pemilik'=>$request->input('telepon_pemilik'),
            'kode_rayon'=>$request->input('kode_rayon'),
            'top'=>$request->input('top'),
            'nama_pemilik'=>$request->input('nama_pemilik'),
            'kecamatan'=>$request->input('kecamatan'),
            'status'=>$request->input('status'),
            'blokir'=>$request->input('blokir'),
            'ktp'=>$request->input('ktp'),
            'kelurahan'=>$request->input('kelurahan'),
            'provinsi'=>$request->input('provinsi'),
        ];

        $m_suppliers = m_suppliers::create($m_suppliers);
        return redirect()->route('suppliers.detail')->with('success','Data Berhasil Disimpan');
    }

   
    public function show()
    {
        return view('admin/suppliers.detail')->with('m_suppliers',m_suppliers::all());
    }


    public function edit(string $id)
    {
        return view('admin/suppliers.edit')->with('m_suppliers',m_suppliers::find($id));

    }

  
    public function update(Request $request, string $id)
    {
        $m_suppliers = [
            'id_jenis_toko'=>$request->input('id_jenis_toko'),
            'register'=>$request->input('register'),
            'nama'=>$request->input('nama'),
            'alamat'=>$request->input('alamat'),
            'idkota'=>$request->input('idkota'),
            'kode_cab'=>$request->input('kode_cab'),
            'telepon'=>$request->input('telepon'),
            'telepon_pemilik'=>$request->input('telepon_pemilik'),
            'kode_rayon'=>$request->input('kode_rayon'),
            'top'=>$request->input('top'),
            'nama_pemilik'=>$request->input('nama_pemilik'),
            'kecamatan'=>$request->input('kecamatan'),
            'status'=>$request->input('status'),
            'blokir'=>$request->input('blokir'),
            'ktp'=>$request->input('ktp'),
            'kelurahan'=>$request->input('kelurahan'),
            'provinsi'=>$request->input('provinsi'),
        ];

        $m_suppliers = m_suppliers::where('id',$id)->update($m_suppliers);
        return redirect()->route('suppliers.detail')->with('success','Data Berhasil Diubah');
    }

   
    public function destroy(string $id)
    {
        $m_suppliers = m_suppliers::where('id',$id)->delete();
        return redirect()->route('suppliers.detail')->with('success','Data Berhasil Dihapus');
    }
}
