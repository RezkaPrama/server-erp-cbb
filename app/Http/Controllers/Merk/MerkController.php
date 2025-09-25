<?php

namespace App\Http\Controllers\Merk;

use App\Models\Merk\m_merk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MerkController extends Controller
{
    
    public function index()
    {
        return view('admin/merk.create');
    }

   
    public function store(Request $request)
    {
        $m_merk = [
            'idmerk'=>$request->input('idmerk'),
            'merk'=>$request->input('merk'),
        ];

        $m_merk = m_merk::create($m_merk);
        return redirect()->route('merk.detail')->with('success','Data Berhasil Disimpan');
    }

    public function show()
    {
        return view('admin/merk.detail')->with('m_merk',m_merk::all());
    }

   
    public function edit(string $id)
    {
        return view('admin/merk.edit')->with('m_merk',m_merk::find($id));

    }

  
    public function update(Request $request, string $id)
    {
        $m_merk = [
            'idmerk'=>$request->input('idmerk'),
            'merk'=>$request->input('merk'),
        ];

        $m_merk = m_merk::where('id',$id)->update($m_merk);
        return redirect()->route('merk.detail')->with('success','Data Berhasil Diubah');
    }

   
    public function destroy(string $id)
    {
        $m_merk = m_merk::where('id',$id)->delete();
        return redirect()->route('merk.detail')->with('success','Data Berhasil Dihapus');
    }
}
