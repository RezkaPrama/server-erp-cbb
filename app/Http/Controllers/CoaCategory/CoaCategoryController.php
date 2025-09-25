<?php

namespace App\Http\Controllers\CoaCategory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CoaCategory\m_coacategory;

class CoaCategoryController extends Controller
{

    public function index()
    {
        return view('admin/coacategory.create');
    }

   
    public function store(Request $request)
    {
        $m_coacategory = [
            'name'=>$request->input('name'),
            'description'=>$request->input('description'),
        ];

        $m_coacategory = m_coacategory::create($m_coacategory);
        return redirect()->route('coacategory.detail')->with('success','Data Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('admin/coacategory.detail')->with('m_coacategory',m_coacategory::all());
    }

   
    public function edit(string $id_coa_category)
    {
        return view('admin/coacategory.edit')->with('m_coacategory',m_coacategory::find($id_coa_category));
    }

   
    public function update(Request $request, string $id_coa_category)
    {
        
        $m_coacategory = [
            'name'=>$request->input('name'),
            'description'=>$request->input('description'),
        ];

        $m_coacategory = m_coacategory::where('id_coa_category', $id_coa_category)->update($m_coacategory);
        return redirect()->route('coacategory.detail')->with('success','Data Berhasil Diubah');
    }

 
    public function destroy(string $id_coa_category)
    {
        $m_coacategory = m_coacategory::where('id_coa_category', $id_coa_category)->delete();
        return redirect()->route('coacategory.detail')->with('success','Data Berhasil Dihapus');
    }
}
