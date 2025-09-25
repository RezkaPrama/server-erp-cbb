<?php

namespace App\Http\Controllers\Admin\Accounting\Journal;

use App\Http\Controllers\Controller;
use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\Journal;
use App\Models\Akunting\JournalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;

class JournalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('jurnal umum.index'), 403);

        // Cek apakah request melalui AJAX (dari datatable)
        if ($request->ajax()) {
            $query = Journal::with('creator');

            // Filter tanggal
            if ($request->filled('date_from') && $request->filled('date_to')) {
                $query->whereBetween('date', [$request->date_from, $request->date_to]);
            }

            // Filter status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('creator_name', function ($journal) {
                    return $journal->creator->name ?? '-';
                })
                ->addColumn('status_badge', function ($journal) {
                    return $journal->status === 'Posted'
                        ? '<span class="badge bg-success">Posted</span>'
                        : '<span class="badge bg-warning">Draft</span>';
                })
                // ->addColumn('action', function ($journal) {
                //     $actionBtn = '<div class="d-inline-flex">';
                //     $actionBtn .= '<a href="' . route('journals.edit', $journal->id) . '" class="btn btn-warning btn-sm me-2">';
                //     $actionBtn .= '<i class="ph-pencil"></i></a>';
                //     $actionBtn .= '<form action="' . route('journals.destroy', $journal->id) . '" method="POST" class="delete-form">';
                //     $actionBtn .= csrf_field() . method_field('DELETE');
                //     $actionBtn .= '<button type="button" class="btn btn-danger btn-sm delete-btn">';
                //     $actionBtn .= '<i class="ph-trash"></i></button></form>';
                //     $actionBtn .= '</div>';
                //     return $actionBtn;
                // })
                ->addColumn('action', function ($journal) {
                    $actionBtn = '<div class="d-inline-flex">';

                    // Tombol Show/Detail
                    $actionBtn .= '<a href="' . route('journals.show', $journal->id) . '" class="btn btn-info btn-sm me-2">';
                    $actionBtn .= '<i class="ph-eye"></i></a>';

                    // Tombol Edit - hanya ditampilkan jika status Draft
                    if ($journal->status == 'Draft') {
                        $actionBtn .= '<a href="' . route('journals.edit', $journal->id) . '" class="btn btn-warning btn-sm me-2">';
                        $actionBtn .= '<i class="ph-pencil"></i></a>';
                    }

                    // Tombol Post - hanya ditampilkan jika status Draft
                    if ($journal->status == 'Draft') {
                        $actionBtn .= '<a href="' . route('journals.post', $journal->id) . '" class="btn btn-success btn-sm me-2 post-btn" data-id="' . $journal->id . '">';
                        $actionBtn .= '<i class="ph-arrow-circle-up"></i></a>';
                    }

                    // Tombol Void - hanya ditampilkan jika status Posted
                    if ($journal->status == 'Posted') {
                        $actionBtn .= '<a href="' . route('journals.void', $journal->id) . '" class="btn btn-danger btn-sm me-2 void-btn" data-id="' . $journal->id . '">';
                        $actionBtn .= '<i class="ph-x-circle"></i></a>';
                    }

                    // Tombol Delete - hanya untuk Draft
                    if ($journal->status == 'Draft') {
                        $actionBtn .= '<form action="' . route('journals.destroy', $journal->id) . '" method="POST" class="delete-form d-inline">';
                        $actionBtn .= csrf_field() . method_field('DELETE');
                        $actionBtn .= '<button type="button" class="btn btn-danger btn-sm delete-btn">';
                        $actionBtn .= '<i class="ph-trash"></i></button></form>';
                    }

                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->rawColumns(['action', 'status_badge'])
                ->make(true);
        }

        // Kembalikan view biasa jika bukan AJAX
        return view('admin.accounting.journals.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(Gate::denies('jurnal umum.create'), 403);

        $accounts = ChartOfAccount::where('status', 'Aktif')
            ->orderBy('code')
            ->get();

        return view('admin.accounting.journals.create', compact('accounts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            // 'accounts' => 'required|array',
            // 'accounts.*.id_coa' => 'required|exists:chart_of_accounts,id_coa',
            // 'accounts.*.description' => 'nullable|string|max:255',
            // 'accounts.*.debit' => 'required|numeric|min:0',
            // 'accounts.*.credit' => 'required|numeric|min:0',
        ]);

        // Hitung total debit dan kredit
        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($request->accounts as $account) {
            $totalDebit += floatval($account['debit']);
            $totalCredit += floatval($account['credit']);
        }

        // Validasi balance
        if ($totalDebit != $totalCredit) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['balance' => 'Total debit dan kredit harus sama (balance).']);
        }

        DB::beginTransaction();
        try {
            // Generate journal number
            $todayDate = date('Ymd');
            $latestJournal = Journal::where('journal_number', 'like', "JV-{$todayDate}%")
                ->orderBy('journal_number', 'desc')
                ->first();

            $sequenceNumber = '0001';
            if ($latestJournal) {
                $lastSeqNumber = substr($latestJournal->journal_number, -4);
                $sequenceNumber = str_pad((int)$lastSeqNumber + 1, 4, '0', STR_PAD_LEFT);
            }

            $journalNumber = "JV-{$todayDate}-{$sequenceNumber}";

            $journal = Journal::create([
                'journal_number' => $journalNumber,
                'date' => $request->date,
                'description' => $request->description,
                'reference' => $request->reference,
                // 'status' => $request->has('draft') ? 'Draft' : 'Posted',
                'status' => 'Draft',
                'created_by' => Auth::id(),
            ]);

            foreach ($request->accounts as $account) {
                if ($account['debit'] > 0 || $account['credit'] > 0) {
                    JournalDetail::create([
                        'journal_id' => $journal->id,
                        'id_coa' => $account['id_coa'],
                        'description' => $account['description'] ?? null,
                        'debit' => $account['debit'],
                        'credit' => $account['credit']
                    ]);

                    // Update account balance if journal is posted
                    if ($journal->status == 'Posted') {
                        $coa = ChartOfAccount::find($account['id_coa']);
                        $categoryName = $coa->category->name ?? '';

                        // Logic for updating balance based on account type
                        // For assets and expenses, debit increases balance
                        // For liabilities, equity, and income, credit increases balance
                        if (in_array($categoryName, ['Aset', 'Biaya', 'Beban'])) {
                            $coa->balance = $coa->balance + $account['debit'] - $account['credit'];
                        } else {
                            $coa->balance = $coa->balance + $account['credit'] - $account['debit'];
                        }

                        $coa->save();
                    }
                }
            }

            DB::commit();
            return redirect()->route('journals.index')
                ->with('success', 'Jurnal berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['message' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $journal = Journal::with(['details.account.category', 'creator'])
            ->findOrFail($id);

        return view('admin.accounting.journals.show', compact('journal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort_if(Gate::denies('jurnal umum.edit'), 403);

        $journal = Journal::with('details.account')->findOrFail($id);

        // Hanya jurnal draft yang bisa diedit
        if ($journal->status != 'Draft') {
            return redirect()->route('journals.show', $id)
                ->with('error', 'Jurnal yang sudah diposting tidak dapat diedit');
        }

        $accounts = ChartOfAccount::where('status', 'Aktif')
            ->orderBy('code')
            ->get();

        return view('admin.accounting.journals.edit', compact('journal', 'accounts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $journal = Journal::findOrFail($id);

        // Hanya jurnal draft yang bisa diupdate
        if ($journal->status != 'Draft') {
            return redirect()->route('journals.show', $id)
                ->with('error', 'Jurnal yang sudah diposting tidak dapat diubah');
        }

        $this->validate($request, [
            'date' => 'required|date',
            'description' => 'required|string',
            'accounts' => 'required|array',
            'accounts.*.id_coa' => 'required|exists:m_coa,id_coa',
            'accounts.*.debit' => 'required|numeric|min:0',
            'accounts.*.credit' => 'required|numeric|min:0',
        ]);

        // Validasi total debit = total kredit
        $totalDebit = collect($request->accounts)->sum('debit');
        $totalCredit = collect($request->accounts)->sum('credit');

        if ($totalDebit != $totalCredit) {
            return back()->withErrors(['balance' => 'Total debit harus sama dengan total kredit'])
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $journal->update([
                'date' => $request->date,
                'description' => $request->description,
                'reference' => $request->reference,
                'status' => $request->has('post') ? 'Posted' : 'Draft',
                'updated_by' => Auth::id(),
            ]);

            // Hapus detail jurnal lama
            JournalDetail::where('journal_id', $journal->id)->delete();

            // Buat detail jurnal baru
            foreach ($request->accounts as $account) {
                if ($account['debit'] > 0 || $account['credit'] > 0) {
                    JournalDetail::create([
                        'journal_id' => $journal->id,
                        'id_coa' => $account['id_coa'],
                        'description' => $account['description'] ?? null,
                        'debit' => $account['debit'],
                        'credit' => $account['credit']
                    ]);

                    // Update account balance if journal is posted
                    if ($request->has('post')) {
                        $coa = ChartOfAccount::find($account['id_coa']);
                        $categoryName = $coa->category->name ?? '';

                        // Logic for updating balance
                        if (in_array($categoryName, ['Aset', 'Biaya', 'Beban'])) {
                            $coa->balance = $coa->balance + $account['debit'] - $account['credit'];
                        } else {
                            $coa->balance = $coa->balance + $account['credit'] - $account['debit'];
                        }

                        $coa->save();
                    }
                }
            }

            DB::commit();
            return redirect()->route('journals.index')
                ->with('success', 'Jurnal berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['message' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $journal = Journal::findOrFail($id);

        // Hanya jurnal draft yang bisa dihapus
        if ($journal->status != 'Draft') {
            return redirect()->route('journals.index')
                ->with('error', 'Jurnal yang sudah diposting tidak dapat dihapus');
        }

        $journal->delete();

        return redirect()->route('journals.index')
            ->with('success', 'Jurnal berhasil dihapus');
    }

    // public function post($id)
    // {
    //     $journal = Journal::with('details.account.category')->findOrFail($id);

    //     if ($journal->status != 'Draft') {
    //         return redirect()->route('journals.show', $id)
    //             ->with('error', 'Jurnal sudah diposting sebelumnya');
    //     }

    //     DB::beginTransaction();
    //     try {
    //         // Update status jurnal
    //         $journal->status = 'Posted';
    //         $journal->updated_by = Auth::id();
    //         $journal->save();

    //         // Update saldo akun
    //         foreach ($journal->details as $detail) {
    //             $coa = $detail->account;
    //             $categoryName = $coa->category->name ?? '';

    //             // Logic for updating balance
    //             if (in_array($categoryName, ['Aset', 'Biaya', 'Beban'])) {
    //                 $coa->balance = $coa->balance + $detail->debit - $detail->credit;
    //             } else {
    //                 $coa->balance = $coa->balance + $detail->credit - $detail->debit;
    //             }

    //             $coa->save();
    //         }

    //         DB::commit();
    //         return redirect()->route('journals.show', $id)
    //             ->with('success', 'Jurnal berhasil diposting');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->route('journals.show', $id)
    //             ->with('error', 'Gagal posting jurnal: ' . $e->getMessage());
    //     }
    // }

    public function post($id)
    {
        $journal = Journal::with('details.account')->findOrFail($id);

        // Cek status jurnal
        if ($journal->status != 'Draft') {
            return redirect()->route('journals.show', $id)
                ->with('error', 'Jurnal sudah diposting sebelumnya');
        }

        // Validasi keseimbangan jurnal
        $totalDebit = $journal->details->sum('debit');
        $totalCredit = $journal->details->sum('credit');

        if ($totalDebit != $totalCredit) {
            return redirect()->route('journals.show', $id)
                ->with('error', 'Jurnal tidak seimbang. Total Debit: ' . number_format($totalDebit, 2) . ', Total Credit: ' . number_format($totalCredit, 2));
        }

        DB::beginTransaction();
        try {
            // Update status jurnal
            $journal->status = 'Posted';
            $journal->posted_at = now(); // Tambahkan tanggal posting jika ada kolom ini
            $journal->updated_by = Auth::id();
            $journal->save();

            // Update saldo akun berdasarkan normal balance
            foreach ($journal->details as $detail) {
                $coa = $detail->account;
                $normalBalance = $coa->normal_balance ? trim($coa->normal_balance) : '';

                if ($normalBalance == 'Debit') {
                    // Untuk akun dengan normal balance Debit: Asset, Expense
                    $coa->balance = $coa->balance + ($detail->debit - $detail->credit);
                } elseif ($normalBalance == 'Credit') {
                    // Untuk akun dengan normal balance Credit: Liability, Equity, Revenue
                    $coa->balance = $coa->balance + ($detail->credit - $detail->debit);
                } elseif ($normalBalance == 'Debit/Credit') {
                    // Untuk akun campuran seperti PPN Masukan
                    // Logic khusus jika diperlukan
                    $coa->balance = $coa->balance + ($detail->debit - $detail->credit);
                }

                $coa->updated_at = now();
                $coa->save();
            }

            DB::commit();
            return redirect()->route('journals.show', $id)
                ->with('success', 'Jurnal berhasil diposting');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('journals.show', $id)
                ->with('error', 'Gagal posting jurnal: ' . $e->getMessage());
        }
    }

    public function void($id)
    {
        $journal = Journal::with('details.account.category')->findOrFail($id);

        if ($journal->status != 'Posted') {
            return redirect()->route('journals.show', $id)
                ->with('error', 'Hanya jurnal yang sudah diposting yang dapat divoid');
        }

        DB::beginTransaction();
        try {
            // Balikan efek jurnal pada saldo akun
            foreach ($journal->details as $detail) {
                $coa = $detail->account;
                $categoryName = $coa->category->name ?? '';

                // Reverse the effect on balance
                if (in_array($categoryName, ['Aset', 'Biaya', 'Beban'])) {
                    $coa->balance = $coa->balance - $detail->debit + $detail->credit;
                } else {
                    $coa->balance = $coa->balance - $detail->credit + $detail->debit;
                }

                $coa->save();
            }

            // Update status jurnal
            $journal->status = 'Void';
            $journal->updated_by = Auth::id();
            $journal->save();

            DB::commit();
            return redirect()->route('journals.show', $id)
                ->with('success', 'Jurnal berhasil divoid');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('journals.show', $id)
                ->with('error', 'Gagal void jurnal: ' . $e->getMessage());
        }
    }
}
