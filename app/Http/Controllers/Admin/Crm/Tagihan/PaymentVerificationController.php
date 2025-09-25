<?php

namespace App\Http\Controllers\Admin\Crm\Tagihan;

use App\Http\Controllers\Controller;
use App\Models\Akunting\PembayaranPiutang;
use App\Models\Crm\ActiveBills;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class PaymentVerificationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('payment verification.index'), 403);

    //     if ($request->ajax()) {
    //         $payments = DB::table('t_accounting_pembayaran_piutang as payment')
    //             ->join('t_crm_active_bills as bill', 'payment.no_piutang', '=', 'bill.id')
    //             ->select([
    //                 'payment.id',
    //                 'payment.no_bayar',
    //                 'payment.tgl_bayar',
    //                 'payment.no_piutang',
    //                 'payment.no_penjualan',
    //                 'bill.nama_pelanggan',
    //                 'bill.cabang',
    //                 'bill.pic_penagihan',
    //                 'payment.tunai',
    //                 'payment.transfer',
    //                 'payment.jml_giro',
    //                 'payment.jml_retur',
    //                 'payment.jml_cm',
    //                 'payment.jml_dm',
    //                 'payment.total',
    //                 'payment.jenis_pembayaran',
    //                 'payment.status_posting',
    //                 'payment.bukti_transfer'
    //             ]);

    //         $total_payments = $payments->sum('payment.total');

    //         $payments = $payments->get()
    //             ->map(function ($item) {
    //                 $item->total_rupiah = 'Rp ' . number_format($item->total, 0, ',', '.');
    //                 $item->tunai_rupiah = $item->tunai ? 'Rp ' . number_format($item->tunai, 0, ',', '.') : '-';
    //                 $item->transfer_rupiah = $item->transfer ? 'Rp ' . number_format($item->transfer, 0, ',', '.') : '-';
    //                 $item->giro_rupiah = $item->jml_giro ? 'Rp ' . number_format($item->jml_giro, 0, ',', '.') : '-';
    //                 $item->tanggal_formatted = Carbon::parse($item->tgl_bayar)->format('d-m-Y');

    //                 // Set status badge class
    //                 if ($item->status_posting == 'VERIFIED') {
    //                     $item->status_class = 'badge-light-success';
    //                 } elseif ($item->status_posting == 'PENDING') {
    //                     $item->status_class = 'badge-light-warning';
    //                 } else {
    //                     $item->status_class = 'badge-light-danger';
    //                 }

    //                 return $item;
    //             });

    //         return DataTables::of($payments)
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($payment) {
    //                 $actions = '<td class="text-end">';

    //                 $actions .= '
    //                 <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
    //                     Actions
    //                     <span class="svg-icon svg-icon-5 m-0">
    //                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                             <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
    //                         </svg>
    //                     </span>
    //                 </a>
    //                 <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

    //                 if (Auth::check() && Auth::user()->can('payment verification.index')) {
    //                     $actions .= '<div class="menu-item px-3">
    //                     <a href="' . route('payment-verification.show', $payment->id) . '" class="menu-link px-3">Detail</a>
    //                 </div>';
    //                 } else {
    //                     $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Detail</a>
    //                 </div>';
    //                 }

    //                 $actions .= '</div>';
    //                 $actions .= '</td>';
    //                 return $actions;
    //             })
    //             ->addColumn('bukti', function ($payment) {
    //                 if ($payment->bukti_transfer) {
    //                     return '<a href="' . asset('storage/' . $payment->bukti_transfer) . '" target="_blank" class="btn btn-sm btn-icon btn-light-primary">
    //                     <i class="fas fa-file-image"></i>
    //                 </a>';
    //                 }
    //                 return '-';
    //             })
    //             ->editColumn('payment_type', function ($payment) {
    //                 return '<span class="badge badge-light-info">' . $payment->jenis_pembayaran . '</span>';
    //             })
    //             // ->editColumn('no_penjualan', function ($payment) {
    //             //     return '<span class="badge badge-light-info">' . $payment->no_penjualan . '</span>';
    //             // })
    //             ->editColumn('status_posting', function ($payment) {
    //                 return '<span class="badge ' . $payment->status_class . '">' . $payment->status_posting . '</span>';
    //             })
    //             ->with(['total_payments' => 'Rp ' . number_format($total_payments, 0, ',', '.')])
    //             ->rawColumns(['action', 'bukti', 'status_posting', 'payment_type'])
    //             ->make(true);
    //     }

    //     return view('admin.crm.verification.payment.index');
    // }

    public function index(Request $request)
    {
        abort_if(Gate::denies('payment verification.index'), 403);

        if ($request->ajax()) {
            // PERBAIKAN 1: Join yang benar berdasarkan struktur database
            $payments = DB::table('t_accounting_pembayaran_piutang as payment')
                ->leftJoin('t_accounting_pembayaran_piutang_detail as detail', 'payment.no_bayar', '=', 'detail.no_bayar')
                ->leftJoin('t_crm_active_bills as bill', 'detail.active_bill_id', '=', 'bill.id')
                ->select([
                    'payment.id',
                    'payment.no_bayar',
                    'payment.tgl_bayar',
                    'payment.no_piutang',
                    'payment.no_penjualan',
                    'payment.tunai',
                    'payment.transfer',
                    'payment.jml_giro',
                    'payment.jml_retur',
                    'payment.jml_cm',
                    'payment.jml_dm',
                    'payment.total',
                    'payment.jenis_pembayaran',
                    'payment.status_posting',
                    'payment.bukti_transfer',
                    // PERBAIKAN 2: Ambil data pelanggan dari join yang benar
                    DB::raw('GROUP_CONCAT(DISTINCT bill.nama_pelanggan SEPARATOR ", ") as nama_pelanggan'),
                    DB::raw('GROUP_CONCAT(DISTINCT bill.cabang SEPARATOR ", ") as cabang'),
                    DB::raw('GROUP_CONCAT(DISTINCT bill.pic_penagihan SEPARATOR ", ") as pic_penagihan'),
                    DB::raw('COUNT(DISTINCT detail.id) as detail_count')
                ])
                ->groupBy([
                    'payment.id',
                    'payment.no_bayar',
                    'payment.tgl_bayar',
                    'payment.no_piutang',
                    'payment.no_penjualan',
                    'payment.tunai',
                    'payment.transfer',
                    'payment.jml_giro',
                    'payment.jml_retur',
                    'payment.jml_cm',
                    'payment.jml_dm',
                    'payment.total',
                    'payment.jenis_pembayaran',
                    'payment.status_posting',
                    'payment.bukti_transfer'
                ]);

            $total_payments = DB::table('t_accounting_pembayaran_piutang')->sum('total');

            $payments = $payments->get()
                ->map(function ($item) {
                    // PERBAIKAN 3: Query detail yang benar
                    $payment_details = DB::table('t_accounting_pembayaran_piutang_detail as detail')
                        ->join('t_crm_active_bills as bill_detail', 'detail.active_bill_id', '=', 'bill_detail.id')
                        ->where('detail.no_bayar', $item->no_bayar)
                        ->select([
                            'detail.id as detail_id',
                            'detail.active_bill_id',
                            'detail.no_faktur',
                            'detail.jumlah_bayar',
                            'detail.sisa_piutang',
                            'detail.status_faktur',
                            'bill_detail.nama_pelanggan',
                            'bill_detail.cabang',
                            'bill_detail.tanggal_sampai_di_toko',
                            'bill_detail.total',
                            'bill_detail.piutang_fisik'
                        ])
                        ->get();

                    $item->payment_details = $payment_details;
                    // PERBAIKAN 4: Gunakan detail_count dari query utama
                    $item->has_multiple_invoices = $item->detail_count > 1;

                    // Format currency
                    $item->total_rupiah = 'Rp ' . number_format($item->total ?? 0, 0, ',', '.');
                    $item->tunai_rupiah = $item->tunai ? 'Rp ' . number_format($item->tunai, 0, ',', '.') : '-';
                    $item->transfer_rupiah = $item->transfer ? 'Rp ' . number_format($item->transfer, 0, ',', '.') : '-';
                    $item->giro_rupiah = $item->jml_giro ? 'Rp ' . number_format($item->jml_giro, 0, ',', '.') : '-';

                    // PERBAIKAN 5: Handle null date
                    $item->tanggal_formatted = $item->tgl_bayar ? Carbon::parse($item->tgl_bayar)->format('d-m-Y') : '-';

                    // Set status badge class
                    switch ($item->status_posting) {
                        case 'VERIFIED':
                            $item->status_class = 'badge-light-success';
                            break;
                        case 'PENDING':
                            $item->status_class = 'badge-light-warning';
                            break;
                        default:
                            $item->status_class = 'badge-light-danger';
                            break;
                    }

                    return $item;
                });

            return DataTables::of($payments)
                ->addIndexColumn()
                ->addColumn('action', function ($payment) {
                    $actions = '<div class="text-end">';

                    $actions .= '
            <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                Actions
                <span class="svg-icon svg-icon-5 m-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                    </svg>
                </span>
            </a>
            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

                    if (Auth::check() && Auth::user()->can('payment verification.index')) {
                        $actions .= '<div class="menu-item px-3">
                <a href="' . route('payment-verification.show', $payment->id) . '" class="menu-link px-3">Detail</a>
            </div>';
                    } else {
                        $actions .= '<div class="menu-item px-3">
                <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Detail</a>
            </div>';
                    }

                    $actions .= '</div>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->addColumn('bukti', function ($payment) {
                    if ($payment->bukti_transfer) {
                        return '<a href="' . asset('storage/' . $payment->bukti_transfer) . '" target="_blank" class="btn btn-sm btn-icon btn-light-primary">
                <i class="fas fa-file-image"></i>
            </a>';
                    }
                    return '-';
                })
                ->addColumn('expand_details', function ($payment) {
                    if ($payment->has_multiple_invoices) {
                        return '<button class="btn btn-sm btn-icon btn-light-primary expand-details" data-id="' . $payment->id . '" data-no-bayar="' . $payment->no_bayar . '" title="Lihat Detail Faktur">
                    <i class="fas fa-plus"></i>
                </button>';
                    } else {
                        return '<span class="badge badge-light-secondary">1 Faktur</span>';
                    }
                })
                ->addColumn('invoice_summary', function ($payment) {
                    if ($payment->has_multiple_invoices) {
                        return '<span class="badge badge-light-info">' . $payment->detail_count . ' Faktur</span>';
                    } else {
                        $detail = $payment->payment_details->first();
                        return $detail ? $detail->no_faktur : '-';
                    }
                })
                ->editColumn('payment_type', function ($payment) {
                    return '<span class="badge badge-light-info">' . ($payment->jenis_pembayaran ?? '-') . '</span>';
                })
                ->editColumn('status_posting', function ($payment) {
                    return '<span class="badge ' . $payment->status_class . '">' . ($payment->status_posting ?? 'UNKNOWN') . '</span>';
                })
                ->with(['total_payments' => 'Rp ' . number_format($total_payments, 0, ',', '.')])
                ->rawColumns(['action', 'bukti', 'status_posting', 'payment_type', 'expand_details', 'invoice_summary'])
                ->make(true);
        }

        return view('admin.crm.verification.payment.index');
    }

    // Add new method to get payment details via AJAX
    public function getPaymentDetails(Request $request, $noBayar)
    {
        // Decode the URL parameter
        $noBayar = urldecode($noBayar);
        $payment_details = DB::table('t_accounting_pembayaran_piutang_detail as detail')
            ->join('t_crm_active_bills as bill', 'detail.active_bill_id', '=', 'bill.id')
            ->where('detail.no_bayar', $noBayar)
            ->select([
                'detail.no_faktur',
                'detail.jumlah_bayar',
                'detail.sisa_piutang',
                'detail.status_faktur',
                'bill.nama_pelanggan',
                'bill.cabang',
                'bill.tanggal_sampai_di_toko',
                'bill.total as total_piutang',
                'bill.piutang_fisik',
                'bill.no_faktur as no_faktur_bill',
                'bill.kode_pelanggan'
            ])
            ->get()
            ->map(function ($item) {
                // Format currency
                $item->jumlah_bayar_rupiah = 'Rp ' . number_format($item->jumlah_bayar, 0, ',', '.');
                $item->total_piutang_rupiah = 'Rp ' . number_format($item->total_piutang, 0, ',', '.');
                $item->sisa_piutang_rupiah = 'Rp ' . number_format($item->sisa_piutang, 0, ',', '.');
                $item->piutang_fisik_rupiah = 'Rp ' . number_format($item->piutang_fisik, 0, ',', '.');

                // Format date
                $item->tgl_faktur_formatted = Carbon::parse($item->tanggal_sampai_di_toko)->format('d-m-Y');

                return $item;
            });

        return response()->json($payment_details);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        abort_if(Gate::denies('payment verification.create'), 403);
        return view('admin.crm.verification.payment.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        abort_if(Gate::denies('payment verification.create'), 403);

        $request->validate([
            'no_bayar' => 'required|unique:t_accounting_pembayaran_piutang,no_bayar',
            'tgl_bayar' => 'required|date',
            'no_piutang' => 'required|exists:t_crm_active_bills,no_faktur',
            'jenis_pembayaran' => 'required',
            'total' => 'required|numeric|min:1',
            'bukti_transfer' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $payment = new PembayaranPiutang();
            $payment->no_bayar = $request->no_bayar;
            $payment->tgl_bayar = $request->tgl_bayar;
            $payment->no_piutang = $request->no_piutang;
            $payment->no_penjualan = $request->no_penjualan;
            $payment->periode = date('Ym', strtotime($request->tgl_bayar));
            $payment->id_employee = Auth::user()->id;
            $payment->tunai = $request->tunai ?? 0;
            $payment->transfer = $request->transfer ?? 0;
            $payment->nama_giro = $request->nama_giro;
            $payment->no_giro = $request->no_giro;
            $payment->tgl_jtempo = $request->tgl_jtempo;
            $payment->jml_giro = $request->jml_giro ?? 0;
            $payment->no_retur = $request->no_retur;
            $payment->jml_retur = $request->jml_retur ?? 0;
            $payment->jml_cm = $request->jml_cm ?? 0;
            $payment->jml_dm = $request->jml_dm ?? 0;
            $payment->total = $request->total;
            $payment->jenis_pembayaran = $request->jenis_pembayaran;
            $payment->status_posting = 'PENDING';
            $payment->create_by = Auth::user()->name;
            $payment->create_date = now();

            // Handle file upload
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $fileName = 'payment_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('payments', $fileName, 'public');
                $payment->bukti_transfer = $filePath;
            }

            $payment->save();

            // Update active bill status if needed
            $bill = ActiveBills::where('no_faktur', $request->no_piutang)->first();
            if ($bill && $request->total >= $bill->piutang_fisik) {
                $bill->status_faktur = 'PAID';
                $bill->save();
            }

            DB::commit();

            return redirect()->route('payment-verification.index')
                ->with('success', 'Pembayaran berhasil disimpan dan menunggu verifikasi.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        abort_if(Gate::denies('payment verification.index'), 403);

        $payment = DB::table('t_accounting_pembayaran_piutang as payment')
            ->leftJoin('t_accounting_pembayaran_piutang_detail as detail', 'payment.no_bayar', '=', 'detail.no_bayar')
            ->leftJoin('t_crm_active_bills as bill', 'detail.active_bill_id', '=', 'bill.id')
            ->select([
                'payment.*',
                'bill.nama_pelanggan',
                'bill.cabang',
                'bill.pic_penagihan',
                'bill.piutang_fisik',
                // Menambahkan detail pembayaran
                'detail.no_faktur',
                'detail.jumlah_bayar',
                'detail.sisa_piutang',
                'detail.status_faktur as detail_status_faktur'
            ])
            ->where('payment.id', $id)
            ->first();

        if (!$payment) {
            return redirect()->route('payment-verification.index')
                ->with('error', 'Pembayaran tidak ditemukan.');
        }

        // Jika Anda ingin mendapatkan semua detail pembayaran untuk payment ini
        $paymentDetails = DB::table('t_accounting_pembayaran_piutang_detail as detail')
            ->leftJoin('t_crm_active_bills as bill', 'detail.active_bill_id', '=', 'bill.id')
            ->select([
                'detail.*',
                'bill.nama_pelanggan',
                'bill.cabang',
                'bill.pic_penagihan',
                'bill.no_faktur as bill_no_faktur',
                'bill.total as bill_total',
                'bill.piutang_fisik'
            ])
            ->where('detail.no_bayar', $payment->no_bayar)
            ->get();

        return view('admin.crm.verification.payment.show', compact('payment', 'paymentDetails'));
    }

    /**
     * Update payment total
     */
    public function updateTotal(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'new_total' => 'required|numeric|min:0',
            'edit_reason' => 'required|string|max:255', // Uncomment validasi ini
        ]);

        try {
            // Temukan pembayaran
            $payment = DB::table('t_accounting_pembayaran_piutang')
                ->where('id', $id)
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembayaran tidak ditemukan'
                ], 404);
            }

            // Periksa status (hanya boleh update jika belum diposting atau ditolak)
            // if ($payment->status_posting == 'POSTING' || $payment->status_posting == 'REJECTED') {
            if ($payment->status_posting == 'POSTING') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat mengubah total pembayaran yang sudah diposting atau ditolak'
                ], 400);
            }

            // Simpan nilai total lama untuk log
            $oldTotal = $payment->total;
            $newTotal = $validated['new_total'];

            // Update total pembayaran
            DB::table('t_accounting_pembayaran_piutang')
                ->where('id', $id)
                ->update([
                    'total' => $newTotal,
                    'keterangan' => $request->input('edit_reason'), // Gunakan request input langsung
                    'update_by' => Auth::user()->username ?? Auth::user()->name ?? 'system',
                    'update_date' => Carbon::now()
                ]);

            // Catat log perubahan (optional, semua kode log dikomentari)
            /*
            DB::table('payment_edit_logs')->insert([
                'payment_id' => $id,
                'old_value' => $oldTotal,
                'new_value' => $newTotal,
                'reason' => $validated['edit_reason'],
                'edited_by' => Auth::user()->id,
                'edited_at' => Carbon::now()
            ]);
            */

            return response()->json([
                'success' => true,
                'message' => 'Total pembayaran berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            // Tambahkan log yang lebih detail untuk debugging
            Log::error('Error updating payment total: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui total pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function verify($id)
    // {
    //     abort_if(Gate::denies('payment verification.verifikasi'), 403);

    //     try {
    //         DB::table('t_accounting_pembayaran_piutang')
    //             ->where('id', $id)
    //             ->update([
    //                 'status_posting' => 'POSTING',
    //                 'update_by' => Auth::id(),
    //                 'update_date' => now(),
    //             ]);

    //         return response()->json(['success' => true]);
    //     } catch (\Exception $e) {
    //         return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    //     }
    // }

    public function verify($id)
    {
        abort_if(Gate::denies('payment verification.verifikasi'), 403);
        try {
            // Begin transaction
            DB::beginTransaction();

            // Get payment details
            $payment = DB::table('t_accounting_pembayaran_piutang')->where('id', $id)->first();

            if (!$payment) {
                return response()->json(['success' => false, 'message' => 'Payment not found'], 404);
            }

            // Update payment status
            DB::table('t_accounting_pembayaran_piutang')
                ->where('id', $id)
                ->update([
                    'status_posting' => 'POSTING',
                    'update_by' => Auth::id(),
                    'update_date' => now(),
                ]);

            // Get the invoice details
            $invoice = ActiveBills::where('no_faktur', $payment->no_penjualan)->first();

            if ($invoice) {
                // Calculate remaining amount
                $remainingAmount = $invoice->piutang_fisik - $payment->total;

                // Update the invoice status in active bills
                $invoice->piutang_fisik = $remainingAmount;
                if ($remainingAmount <= 0) {
                    $invoice->status = 'LUNAS';
                } else {
                    $invoice->status = 'SEBAGIAN';
                }

                $invoice->save();
            }

            // Commit transaction
            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Rollback transaction if something goes wrong
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        abort_if(Gate::denies('payment verification.verifikasi'), 403);

        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        try {
            DB::table('t_accounting_pembayaran_piutang')
                ->where('id', $id)
                ->update([
                    'status_posting' => 'REJECTED',
                    'update_by' => Auth::id(),
                    'update_date' => now(),
                    'reject_reason' => $request->reason,
                ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Verify payment
     * @param int $id
     * @return Renderable
     */
    // public function verify($id)
    // {
    //     abort_if(Gate::denies('payment verification.verify'), 403);

    //     DB::beginTransaction();

    //     try {
    //         $payment = PembayaranPiutang::findOrFail($id);
    //         $payment->status_posting = 'POSTING';
    //         $payment->update_by = Auth::user()->name;
    //         $payment->update_date = now();
    //         $payment->save();

    //         // Update active bill status
    //         $bill = ActiveBills::where('no_faktur', $payment->no_piutang)->first();
    //         if ($bill) {
    //             $bill->status_faktur = 'PAID';
    //             $bill->save();
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Pembayaran berhasil diverifikasi.'
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Reject payment
     * @param int $id
     * @return Renderable
     */
    // public function reject($id)
    // {
    //     abort_if(Gate::denies('payment verification.reject'), 403);

    //     DB::beginTransaction();

    //     try {
    //         $payment = PembayaranPiutang::findOrFail($id);
    //         $payment->status_posting = 'REJECTED';
    //         $payment->update_by = Auth::user()->name;
    //         $payment->update_date = now();
    //         $payment->save();

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Pembayaran ditolak.'
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }
}
