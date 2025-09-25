<?php

namespace App\Http\Controllers\Coa;

use App\Models\Coa\m_coa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CoaController extends Controller
{
    
    public function index()
    {
        return view('admin/coa.create');
    }

   
    public function store(Request $request)
    {
        $m_coa = [
            'id_coa_category'=>$request->input('id_coa_category'),
            'parent_id'=>$request->input('parent_id'),
            'code'=>$request->input('code'),
            'name'=>$request->input('name'),
            'status'=>$request->input('status'),
            'description'=>$request->input('description'),
            'balance'=>$request->input('balance'),
        ];

        $m_coa = m_coa::create($m_coa);
        return redirect()->route('coa.detail')->with('success','Data Berhasil Disimpan');
    }

 
    public function show()
    {
      return view('admin/coa.detail')->with('m_coa',m_coa::all());
    }

   
    public function edit(string $id_coa)
    {
        return view('admin/coa.edit')->with('m_coa',m_coa::find($id_coa));
    }

  
    public function update(Request $request, string $id_coa)
    {
        $m_coa = [
            'id_coa_category'=>$request->input('id_coa_category'),
            'parent_id'=>$request->input('parent_id'),
            'code'=>$request->input('code'),
            'name'=>$request->input('name'),
            'status'=>$request->input('status'),
            'description'=>$request->input('description'),
            'balance'=>$request->input('balance'),
        ];

        $m_coa = m_coa::where('id_coa',$id_coa)->update($m_coa);
        return redirect()->route('coa.detail')->with('success','Data Berhasil Diubah');
    }

  
    public function destroy(string $id_coa)
    {
        $m_coa = m_coa::where('id_coa',$id_coa)->delete();
        return redirect()->route('coa.detail')->with('success','Data Berhasil Dihapus');
    }
}
