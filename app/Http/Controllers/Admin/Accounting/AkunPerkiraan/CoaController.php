<?php

namespace App\Http\Controllers\Admin\Accounting\AkunPerkiraan;

use App\Http\Controllers\Controller;
use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\CoaCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CoaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('akun perkiraan.index'), 403);
    //     // Cek apakah request melalui AJAX (dari datatable)
    //     if ($request->ajax()) {
    //         $query = ChartOfAccount::with('category');
    //         // Filter kategori jika ada
    //         if ($request->filled('category')) {
    //             $query->where('id_coa_category', $request->category);
    //         }
    //         // Filter status
    //         if ($request->filled('status')) {
    //             $query->where('status', $request->status);
    //         }

    //         // Tambahkan pengurutan default berdasarkan id_coa_category secara ASC
    //         $query->orderBy('id_coa_category', 'ASC');
    //         // $query->orderBy('description', 'ASC');

    //         return DataTables::of($query)
    //             ->addIndexColumn()
    //             ->addColumn('category_name', function ($coa) {
    //                 return $coa->category->name ?? '-';
    //             })
    //             ->addColumn('status_badge', function ($coa) {
    //                 return $coa->status === 'Aktif'
    //                     ? '<span class="badge bg-success">Aktif</span>'
    //                     : '<span class="badge bg-warning">Draft</span>';
    //             })
    //             ->addColumn('parent_name', function ($coa) {
    //                 return $coa->parent ? $coa->parent->name : '-';
    //             })
    //             ->addColumn('balance_formatted', function ($coa) {
    //                 return number_format($coa->balance, 2, ',', '.');
    //             })
    //             ->addColumn('action', function ($coa) {
    //                 $actionBtn = '<div class="d-inline-flex">';
    //                 $actionBtn .= '<a href="' . route('coa.edit', $coa->id_coa) . '" class="btn btn-warning btn-sm me-2">';
    //                 $actionBtn .= '<i class="fa fa-edit"></i></a>';
    //                 $actionBtn .= '<form action="' . route('coa.destroy', $coa->id_coa) . '" method="POST" class="delete-form d-inline">';
    //                 $actionBtn .= csrf_field() . method_field('DELETE');
    //                 $actionBtn .= '<button type="button" class="btn btn-danger btn-sm delete-btn">';
    //                 $actionBtn .= '<i class="fa fa-trash"></i></button></form>';
    //                 $actionBtn .= '</div>';
    //                 return $actionBtn;
    //             })
    //             ->rawColumns(['action', 'status_badge'])
    //             // Tambahkan orderColumn untuk id_coa_category agar bisa diurutkan melalui DataTables
    //             ->orderColumn('id_coa_category', function ($query, $order) {
    //                 $query->orderBy('id_coa_category', $order);
    //             })
    //             ->make(true);
    //     }

    //     // Kembalikan view biasa jika bukan AJAX
    //     $categories = CoaCategory::all();
    //     return view('admin.accounting.coa.index', compact('categories'));
    // }

    public function index(Request $request)
    {
        abort_if(Gate::denies('akun perkiraan.index'), 403);

        // Cek apakah request melalui AJAX (dari datatable)
        if ($request->ajax()) {
            $query = ChartOfAccount::with('category');
            // Filter kategori jika ada
            if ($request->filled('category')) {
                $query->where('id_coa_category', $request->category);
            }
            // Filter status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            // Tambahkan pengurutan default berdasarkan id_coa_category secara ASC
            $query->orderBy('id_coa_category', 'ASC');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('category_name', function ($coa) {
                    return $coa->category->name ?? '-';
                })
                ->addColumn('status_badge', function ($coa) {
                    return $coa->status === 'Aktif'
                        ? '<span class="badge bg-success">Aktif</span>'
                        : '<span class="badge bg-warning">Draft</span>';
                })
                ->addColumn('parent_name', function ($coa) {
                    return $coa->parent ? $coa->parent->name : '-';
                })
                ->addColumn('balance_formatted', function ($coa) {
                    return number_format($coa->balance, 2, ',', '.');
                })
                ->addColumn('action', function ($coa) {
                    $actionBtn = '<div class="d-inline-flex">';
                    $actionBtn .= '<a href="' . route('coa.edit', $coa->id_coa) . '" class="btn btn-warning btn-sm me-2">';
                    $actionBtn .= '<i class="fa fa-edit"></i></a>';
                    $actionBtn .= '<form action="' . route('coa.destroy', $coa->id_coa) . '" method="POST" class="delete-form d-inline">';
                    $actionBtn .= csrf_field() . method_field('DELETE');
                    $actionBtn .= '<button type="button" class="btn btn-danger btn-sm delete-btn">';
                    $actionBtn .= '<i class="fa fa-trash"></i></button></form>';
                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->rawColumns(['action', 'status_badge'])
                ->orderColumn('id_coa_category', function ($query, $order) {
                    $query->orderBy('id_coa_category', $order);
                })
                ->make(true);
        }

        // Kembalikan view biasa jika bukan AJAX
        $categories = CoaCategory::all();

        // Hitung summary untuk total by kategori akun
        $categorySummary = DB::table('m_coa')
            ->join('m_coa_category', 'm_coa.id_coa_category', '=', 'm_coa_category.id_coa_category')
            ->select('m_coa_category.id_coa_category', 'm_coa_category.name', DB::raw('SUM(m_coa.balance) as total_balance'))
            ->groupBy('m_coa_category.id_coa_category', 'm_coa_category.name')
            ->orderBy('m_coa_category.name')
            ->get();

        // Hitung grand total
        $grandTotal = DB::table('m_coa')->sum('balance');

        return view('admin.accounting.coa.index', compact('categories', 'categorySummary', 'grandTotal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(Gate::denies('akun perkiraan.create'), 403);
        $categories = CoaCategory::all();

        $parents = ChartOfAccount::where('status', 'Aktif')
            ->where('description', '!=', 'Header')
            ->where(function ($query) {
                $query->whereRaw("code NOT LIKE '%-%'")
                    ->orWhereRaw("code REGEXP '^[0-9]+$'");
            })
            ->orderBy('code', 'asc')
            ->get();

        return view('admin.accounting.coa.create', compact('categories', 'parents'));
    }

    public function getParentsByCategory(Request $request)
    {
        $categoryId = $request->input('category_id');

        if (!$categoryId) {
            return response()->json([
                'success' => false,
                'message' => 'ID kategori tidak valid'
            ]);
        }

        $parents = ChartOfAccount::where('id_coa_category', $categoryId)
            ->where('status', 'Aktif')
            ->orderBy('code', 'asc')
            ->get(['id_coa', 'code', 'name']);

        return response()->json([
            'success' => true,
            'parents' => $parents
        ]);
    }

    public function generateCode(Request $request)
    {
        $categoryId = $request->input('category_id');
        $parentId = $request->input('parent_id');

        if (!$categoryId) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori harus dipilih'
            ]);
        }

        try {
            // Cek apakah ada parent
            if ($parentId) {
                $parentAccount = ChartOfAccount::find($parentId);
                if (!$parentAccount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Parent akun tidak ditemukan'
                    ]);
                }

                // Jika parent ada, cari kode dengan prefix yang sama
                $baseCode = $parentAccount->code;

                // Cek apakah ini adalah kode dengan format dash
                if (strpos($baseCode, '-') !== false) {
                    // Ini sudah format dash, cari kode terakhir dengan prefix yang sama
                    $prefix = $baseCode;
                    $lastAccount = ChartOfAccount::where('code', 'LIKE', $prefix . '-%')
                        ->orWhere('code', $prefix)
                        ->orderByRaw('CONVERT(SUBSTRING_INDEX(code, "-", -1), SIGNED) DESC')
                        ->first();
                } else {
                    // Format biasa, tambahkan dash
                    $prefix = $baseCode;
                    $lastAccount = ChartOfAccount::where('code', 'LIKE', $prefix . '-%')
                        ->orderByRaw('CONVERT(SUBSTRING_INDEX(code, "-", -1), SIGNED) DESC')
                        ->first();
                }

                if ($lastAccount) {
                    $lastCode = $lastAccount->code;
                    // Cek jika kode menggunakan format dash
                    if (strpos($lastCode, '-') !== false) {
                        $parts = explode('-', $lastCode);
                        $lastNumber = intval(end($parts));
                        $newNumber = $lastNumber + 1;
                        $newCode = $prefix . '-' . $newNumber;
                    } else {
                        // Jika parent belum memiliki sub, buat sub pertama
                        $newCode = $prefix . '-1';
                    }
                } else {
                    // Belum ada sub akun, buat yang pertama
                    $newCode = $prefix . '-1';
                }
            } else {
                // Jika tidak ada parent, buat kode berdasarkan kategori
                $category = CoaCategory::find($categoryId);
                if (!$category) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kategori tidak ditemukan'
                    ]);
                }

                // Cari kode terakhir untuk kategori ini
                $lastAccount = ChartOfAccount::where('id_coa_category', $categoryId)
                    ->whereNull('parent_id')
                    ->orderBy('code', 'desc')
                    ->first();

                if ($lastAccount) {
                    // Cek format kode (dengan dash atau tidak)
                    if (strpos($lastAccount->code, '-') !== false) {
                        // Jika kode dengan dash, ambil prefix dan tambahkan nomor
                        $parts = explode('-', $lastAccount->code);
                        $prefix = $parts[0];
                        $lastNumber = intval(end($parts));
                        $newNumber = $lastNumber + 1;
                        $newCode = $prefix . '-' . $newNumber;
                    } else {
                        // Kode tanpa dash, increment langsung
                        $newCode = intval($lastAccount->code) + 1;
                    }
                } else {
                    // Belum ada akun untuk kategori ini, buat kode awal sesuai ID kategori
                    // Misalnya kategori ID 1 = 1000, ID 2 = 2000, dsb
                    $newCode = ($categoryId * 1000);
                }
            }

            return response()->json([
                'success' => true,
                'code' => $newCode
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate kode: ' . $e->getMessage()
            ]);
        }
    }

    public function store(Request $request)
    {
        abort_if(Gate::denies('akun perkiraan.create'), 403);

        $validator = Validator::make($request->all(), [
            'id_coa_category' => 'required|exists:m_coa_category,id_coa_category',
            'parent_id' => 'nullable|exists:m_coa,id_coa',
            'code' => 'required|string|max:100|unique:m_coa,code',
            'name' => 'required|string|max:255',
            'status' => 'required|in:Draft,Aktif',
            'description' => 'nullable|string',
            'normal_balance' => 'required|in:Debit,Kredit',
            'balance' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Format saldo awal
            $balance = $request->balance;
            if (is_string($balance)) {
                $balance = str_replace('.', '', $balance);
                $balance = str_replace(',', '.', $balance);
            }

            // Create COA
            $coa = new ChartOfAccount();
            $coa->id_coa_category = $request->id_coa_category;
            $coa->parent_id = $request->parent_id ?: null;
            $coa->code = $request->code;
            $coa->name = $request->name;
            $coa->status = $request->status;
            $coa->description = $request->description;
            $coa->normal_balance = $request->normal_balance;
            $coa->balance = $balance;
            $coa->created_by = auth()->user()->username;
            $coa->save();

            DB::commit();

            return redirect()->route('coa.index')
                ->with('success', 'Akun perkiraan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function storeCategoryAjax(Request $request)
    {
        abort_if(Gate::denies('akun perkiraan.create'), 403);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:m_coa_category,name',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $category = new CoaCategory();
            $category->name = $request->name;
            $category->description = $request->description;
            $category->created_by = auth()->user()->username;
            $category->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
                'category' => $category
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkCodeExists(Request $request)
    {
        $code = $request->input('code');

        $exists = ChartOfAccount::where('code', $code)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    public function generateParentCode(Request $request)
    {
        $categoryId = $request->input('category_id');

        if (!$categoryId) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori harus dipilih'
            ]);
        }

        try {
            // Get the base code for the category (e.g., if category id is 6, base code would be 6000)
            $baseCode = $categoryId * 1000;

            // Find the highest code for this category with pattern like 6010, 6020, etc.
            // We'll look for parent accounts in this category
            $lastParent = ChartOfAccount::where('id_coa_category', $categoryId)
                ->where('description', 'Header')
                ->where('code', 'REGEXP', '^' . $categoryId . '[0-9]{3}$')
                ->orderBy('code', 'desc')
                ->first();

            if ($lastParent) {
                // Extract the number and increase by 10
                $lastCode = intval($lastParent->code);
                $newCode = $lastCode + 10;
            } else {
                // If no parent accounts yet, create the first one with base + 10
                $newCode = $baseCode + 10;
            }

            return response()->json([
                'success' => true,
                'code' => (string)$newCode
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate kode: ' . $e->getMessage()
            ]);
        }
    }

    public function storeParentAjax(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:m_coa,code',
            'normal_balance' => 'required|in:Debit,Kredit',
            'id_coa_category' => 'required|exists:m_coa_category,id_coa_category',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create the parent account
            $parent = new ChartOfAccount();
            $parent->id_coa_category = $request->id_coa_category;
            $parent->code = $request->code;
            $parent->name = $request->name;
            $parent->normal_balance = $request->normal_balance;
            $parent->description = 'Header'; // Always set description to 'Header' for parent accounts
            $parent->status = 'Aktif';
            $parent->balance = 0.00;
            $parent->created_by = auth()->user()->username ?? 'system';
            $parent->save();

            return response()->json([
                'success' => true,
                'message' => 'Parent akun berhasil ditambahkan',
                'parent' => $parent
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan parent akun: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort_if(Gate::denies('akun perkiraan.show'), 403);

        $coa = ChartOfAccount::with('category', 'parent')->findOrFail($id);
        return view('admin.accounting.coa.show', compact('coa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort_if(Gate::denies('akun perkiraan.edit'), 403);

        $coa = ChartOfAccount::findOrFail($id);
        $categories = CoaCategory::all();
        $parents = ChartOfAccount::where('id_coa', '!=', $id)
            ->where('status', 'Aktif')
            ->orderBy('code', 'asc')
            ->get();

        return view('admin.accounting.coa.edit', compact('coa', 'categories', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'id_coa_category' => 'required|exists:m_coa_category,id_coa_category',
    //         'code' => 'required|unique:m_coa,code,' . $id . ',id_coa',
    //         'name' => 'required|string|max:255',
    //         'normal_balance' => 'required|string',
    //         'status' => 'required|in:Draft,Aktif',
    //     ]);

    //     $coa = ChartOfAccount::findOrFail($id);
    //     $coa->id_coa_category = $request->id_coa_category;
    //     $coa->parent_id = $request->parent_id ?: null;
    //     $coa->code = $request->code;
    //     $coa->name = $request->name;
    //     $coa->status = $request->status;
    //     $coa->description = $request->description;
    //     $coa->normal_balance = $request->normal_balance;
    //     $coa->balance = $request->balance ?: 0.00;
    //     $coa->updated_by = Auth::user()->name;
    //     $coa->save();

    //     return redirect()->route('coa.index')->with('success', 'Akun perkiraan berhasil diperbarui');
    // }

    public function update(Request $request, $id)
    {
        abort_if(Gate::denies('akun perkiraan.edit'), 403);

        $coa = ChartOfAccount::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_coa_category' => 'required|exists:m_coa_category,id_coa_category',
            'parent_id' => 'nullable|exists:m_coa,id_coa',
            'code' => 'required|string|max:100|unique:m_coa,code,' . $id . ',id_coa',
            'name' => 'required|string|max:255',
            'status' => 'required|in:Draft,Aktif',
            'description' => 'nullable|string',
            'normal_balance' => 'required|in:Debit,Kredit',
            'balance' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Check if parent is not the account itself
            if ($request->parent_id == $id) {
                return redirect()->back()
                    ->with('error', 'Akun tidak dapat dijadikan parent untuk dirinya sendiri')
                    ->withInput();
            }

            // Format saldo awal
            $balance = $request->balance;
            if (is_string($balance)) {
                $balance = str_replace('.', '', $balance);
                $balance = str_replace(',', '.', $balance);
            }

            // Update COA
            $coa->id_coa_category = $request->id_coa_category;
            $coa->parent_id = $request->parent_id ?: null;
            $coa->code = $request->code;
            $coa->name = $request->name;
            $coa->status = $request->status;
            $coa->description = $request->description;
            $coa->normal_balance = $request->normal_balance;
            $coa->balance = $balance;
            $coa->updated_by = auth()->user()->username;
            $coa->save();

            DB::commit();

            return redirect()->route('coa.index')
                ->with('success', 'Akun perkiraan berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('akun perkiraan.delete'), 403);

        try {
            $coa = ChartOfAccount::findOrFail($id);

            // Check if this COA is used as parent
            $hasChildren = ChartOfAccount::where('parent_id', $id)->exists();
            if ($hasChildren) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun ini tidak dapat dihapus karena digunakan sebagai parent oleh akun lain'
                ]);
            }

            // Check if this COA is used in transactions
            // Note: Adjust this logic based on your transaction tables
            $isUsedInTransactions = false; // This should be replaced with actual checks

            if ($isUsedInTransactions) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun ini tidak dapat dihapus karena sudah digunakan dalam transaksi'
                ]);
            }

            $coa->delete();

            return response()->json([
                'success' => true,
                'message' => 'Akun perkiraan berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function print(Request $request)
    {

        $query = ChartOfAccount::with('category', 'parent');

        // Filter kategori jika ada
        if ($request->filled('category')) {
            $query->where('id_coa_category', $request->category);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $accounts = $query->orderBy('code', 'asc')->get();
        $categories = CoaCategory::all();

        // Get filter data for report header
        $category_filter = $request->filled('category') ? CoaCategory::find($request->category)->name : 'Semua';
        $status_filter = $request->filled('status') ? $request->status : 'Semua';

        return view('admin.accounting.coa.print', compact('accounts', 'categories', 'category_filter', 'status_filter'));
    }
}
