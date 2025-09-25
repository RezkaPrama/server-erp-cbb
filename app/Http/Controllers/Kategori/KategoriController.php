<?php

namespace App\Http\Controllers\Kategori;

use Illuminate\Http\Request;
use App\Models\Kategori\m_kategori;
use App\Http\Controllers\Controller;

class KategoriController extends Controller
{
    
    public function index()
    {
        return view('admin/kategori.create');
    }

   
    public function store(Request $request)
    {
        $m_kategori = [
            'idkategori'=>$request->input('idkategori'),
            'kategori'=>$request->input('kategori'),
        ];

        $m_kategori = m_kategori::create($m_kategori);
        return redirect()->route('kategori.detail')->with('success','Data Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('admin/kategori.detail')->with('m_kategori', m_kategori::all());
    }

   
    public function edit(string $id)
    {
        return view('admin/kategori.edit')->with('m_kategori', m_kategori::find($id));
    }

  
    public function update(Request $request, string $id)
    {
        $m_kategori = [
            'idkategori'=>$request->input('idkategori'),
            'kategori'=>$request->input('kategori'),
        ];

        $m_kategori = m_kategori::where('id', $id)->update($m_kategori);
        return redirect()->route('kategori.detail')->with('success','Data Berhasil Diubah');
    }

   
    public function destroy(string $id)
    {
        $m_kategori = m_kategori::where('id',$id)->delete();
        return redirect()->route('kategori.detail')->with('success','Data Berhasil Dihapus');
    }
}
