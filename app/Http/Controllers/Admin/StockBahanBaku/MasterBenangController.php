<?php

namespace App\Http\Controllers\Admin\StockBahanBaku;

use App\Http\Controllers\Controller;
use App\Models\StockBenang\MasterBenang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterBenangController extends Controller
{
    public function index()
    {
        $masterBenangs = MasterBenang::orderBy('jenis_benang')
            ->orderBy('warna')
            ->paginate(20);

        return view('master-benang.index', compact('masterBenangs'));
    }

    public function create()
    {
        $jenisBenangs = MasterBenang::select('jenis_benang')
            ->distinct()
            ->orderBy('jenis_benang')
            ->pluck('jenis_benang');

        $suppliers = MasterBenang::select('supplier')
            ->distinct()
            ->orderBy('supplier')
            ->pluck('supplier');

        return view('master-benang.create', compact('jenisBenangs', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_benang' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'supplier' => 'required|string|max:255',
        ]);

        // Check for duplicates
        $exists = MasterBenang::where('jenis_benang', $request->jenis_benang)
            ->where('warna', $request->warna)
            ->where('supplier', $request->supplier)
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Kombinasi jenis benang, warna, dan supplier sudah ada');
        }

        MasterBenang::create($request->all());

        return redirect()->route('master-benang.index')
            ->with('success', 'Master benang berhasil ditambahkan');
    }

    public function show(MasterBenang $masterBenang)
    {
        $stockHistory = $masterBenang->stockDetails()
            ->with('header')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('master-benang.show', compact('masterBenang', 'stockHistory'));
    }

    public function edit(MasterBenang $masterBenang)
    {
        $jenisBenangs = MasterBenang::select('jenis_benang')
            ->distinct()
            ->orderBy('jenis_benang')
            ->pluck('jenis_benang');

        $suppliers = MasterBenang::select('supplier')
            ->distinct()
            ->orderBy('supplier')
            ->pluck('supplier');

        return view('master-benang.edit', compact('masterBenang', 'jenisBenangs', 'suppliers'));
    }

    public function update(Request $request, MasterBenang $masterBenang)
    {
        $request->validate([
            'jenis_benang' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'supplier' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        // Check for duplicates (excluding current record)
        $exists = MasterBenang::where('jenis_benang', $request->jenis_benang)
            ->where('warna', $request->warna)
            ->where('supplier', $request->supplier)
            ->where('id', '!=', $masterBenang->id)
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Kombinasi jenis benang, warna, dan supplier sudah ada');
        }

        $masterBenang->update($request->all());

        return redirect()->route('master-benang.index')
            ->with('success', 'Master benang berhasil diupdate');
    }

    public function destroy(MasterBenang $masterBenang)
    {
        // Check if master benang is used in stock details
        if ($masterBenang->stockDetails()->exists()) {
            return redirect()->route('master-benang.index')
                ->with('error', 'Master benang tidak dapat dihapus karena sudah digunakan dalam laporan stock');
        }

        $masterBenang->delete();

        return redirect()->route('master-benang.index')
            ->with('success', 'Master benang berhasil dihapus');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        $masterBenangs = MasterBenang::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('jenis_benang', 'like', "%{$query}%")
                    ->orWhere('warna', 'like', "%{$query}%")
                    ->orWhere('supplier', 'like', "%{$query}%");
            })
            ->limit(20)
            ->get();

        return response()->json($masterBenangs->map(function ($benang) {
            return [
                'id' => $benang->id,
                'text' => $benang->full_name
            ];
        }));
    }
}
