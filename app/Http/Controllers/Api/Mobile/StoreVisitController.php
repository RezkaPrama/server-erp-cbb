<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Modules\Linimasa\Entities\CrmLocationSales;

class StoreVisitController extends Controller
{
    /**
     * Check-in to store
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    // public function checkIn(Request $request)
    // {
    //     // Validasi input
    //     $validator = Validator::make($request->all(), [
    //         'latitude' => 'required',
    //         'longitude' => 'required',
    //         'timestamp_checkin' => 'required',
    //         'salesman_id' => 'required',
    //         'name_store' => 'required',
    //         'purpose' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation error',
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     try {
    //         // Buat record baru
    //         $data = [
    //             'name_store' => $request->name_store,
    //             'latitude' => $request->latitude,
    //             'longitude' => $request->longitude,
    //             'timestamp_checkin' => $request->timestamp_checkin,
    //             'salesman_id' => $request->salesman_id,
    //             'purpose' => $request->purpose,
    //             'date' => date('Y-m-d'),
    //             'timestamp_checkout' => null,
    //             'address_store' => null,
    //             'result' => null,
    //         ];

    //         $locationSales = CrmLocationSales::create($data);

    //         return response()->json([
    //             'message' => 'Absen Sign in Toko Berhasil',
    //             'code' => 200,
    //             'status' => 'success',
    //             'data' => [
    //                 'id' => $locationSales->id
    //             ]
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to check in: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function checkIn(Request $request)
    {
        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric', 
                'timestamp_checkin' => 'required',
                'name_store' => 'required|string|max:255',
                'purpose' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error', 
                    'errors' => $validator->errors()
                ], 422);
            }

            // Ambil user yang sedang login melalui JWT
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Cek apakah user sedang check-in di toko lain
            $activeVisit = CrmLocationSales::where('salesman_id', $user->id)
                ->whereNull('timestamp_checkout')
                ->whereDate('date', now()->toDateString())
                ->first();

            if ($activeVisit) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda masih memiliki kunjungan aktif di toko lain. Silakan checkout terlebih dahulu.',
                    'active_visit' => [
                        'id' => $activeVisit->id,
                        'store_name' => $activeVisit->name_store,
                        'checkin_time' => $activeVisit->timestamp_checkin
                    ]
                ], 400);
            }

            // Buat record baru
            $data = [
                'name_store' => $request->name_store,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'timestamp_checkin' => $request->timestamp_checkin,
                'salesman_id' => $user->id, // Gunakan ID dari JWT token
                'purpose' => $request->purpose,
                'date' => now()->toDateString(),
                'timestamp_checkout' => null,
                'address_store' => $request->address_store ?? null,
                'result' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $locationSales = CrmLocationSales::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Absen Sign in Toko Berhasil',
                'code' => 200,
                'status' => 'success',
                'data' => [
                    'id' => $locationSales->id,
                    'store_name' => $locationSales->name_store,
                    'checkin_time' => $locationSales->timestamp_checkin,
                    'salesman_id' => $locationSales->salesman_id
                ]
            ], 200);

        } catch (Exception $e) {
            // Log error untuk debugging
            Log::error('Store Check-in Error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'request_data' => $request->all(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to check in',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    // public function checkOut(Request $request)
    // {
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'visit_id' => 'required|exists:crm_location_sales,id',
    //             'timestamp_checkout' => 'required',
    //             'result' => 'required|string',
    //             'latitude' => 'required|numeric',
    //             'longitude' => 'required|numeric',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation error',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         $user = Auth::user();
    //         $visit = CrmLocationSales::where('id', $request->visit_id)
    //             ->where('salesman_id', $user->id)
    //             ->first();

    //         if (!$visit) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Visit record not found or unauthorized'
    //             ], 404);
    //         }

    //         if ($visit->timestamp_checkout) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Visit already checked out'
    //             ], 400);
    //         }

    //         $visit->update([
    //             'timestamp_checkout' => $request->timestamp_checkout,
    //             'result' => $request->result,
    //             'checkout_latitude' => $request->latitude,
    //             'checkout_longitude' => $request->longitude,
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Checkout berhasil',
    //             'data' => [
    //                 'id' => $visit->id,
    //                 'checkout_time' => $visit->timestamp_checkout
    //             ]
    //         ], 200);

    //     } catch (Exception $e) {
    //         Log::error('Store Check-out Error: ' . $e->getMessage(), [
    //             'user_id' => Auth::id(),
    //             'request_data' => $request->all()
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to check out',
    //             'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
    //         ], 500);
    //     }
    // }

    // public function checkStatus()
    // {
    //     try {
    //         $user = Auth::user();
            
    //         $activeVisit = CrmLocationSales::where('salesman_id', $user->id)
    //             ->whereNull('timestamp_checkout')
    //             ->whereDate('date', now()->toDateString())
    //             ->first();

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'has_active_visit' => $activeVisit ? true : false,
    //                 'active_visit' => $activeVisit ? [
    //                     'id' => $activeVisit->id,
    //                     'store_name' => $activeVisit->name_store,
    //                     'checkin_time' => $activeVisit->timestamp_checkin,
    //                     'purpose' => $activeVisit->purpose
    //                 ] : null
    //             ]
    //         ], 200);

    //     } catch (Exception $e) {
    //         Log::error('Check Status Error: ' . $e->getMessage());
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to check status'
    //         ], 500);
    //     }
    // }

    // public function getVisitHistory(Request $request)
    // {
    //     try {
    //         $user = Auth::user();
    //         $page = $request->get('page', 1);
    //         $limit = $request->get('limit', 10);

    //         $visits = CrmLocationSales::where('salesman_id', $user->id)
    //             ->orderBy('date', 'desc')
    //             ->orderBy('timestamp_checkin', 'desc')
    //             ->paginate($limit);

    //         return response()->json([
    //             'success' => true,
    //             'data' => $visits
    //         ], 200);

    //     } catch (Exception $e) {
    //         Log::error('Get Visit History Error: ' . $e->getMessage());
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to get visit history'
    //         ], 500);
    //     }
    // }

    /**
     * Check-out from store
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkOut(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:t_crm_locations_sales,id',
            'name_store' => 'required',
            // 'address_store' => 'required',
            'result' => 'required',
            'timestamp_checkout' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update data
            $data = [
                'name_store' => $request->name_store,
                'address_store' => $request->address_store,
                'result' => $request->result,
                'order_quantity' => $request->order_quantity,
                'bill_quantity' => $request->bill_quantity,
                'timestamp_checkout' => $request->timestamp_checkout,
            ];

            $locationSales = CrmLocationSales::findOrFail($request->id);
            $locationSales->update($data);

            return response()->json([
                'message' => 'Absen Sign out Toko Berhasil',
                'code' => 200,
                'status' => 'success',
                'data' => [
                    'name_store' => $request->name_store
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check out: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get store visit history
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getVisitHistory(Request $request)
    {
        try {
            $user = Auth::user();
            $query = CrmLocationSales::where('salesman_id', $user->id);

            // Filter by date range
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('date', [$request->start_date, $request->end_date]);
            }

            // Filter by store name
            if ($request->has('name_store')) {
                $query->where('name_store', 'like', '%' . $request->name_store . '%');
            }

            // Filter by purpose
            if ($request->has('purpose')) {
                $query->where('purpose', $request->purpose);
            }

            $visits = $query->orderBy('date', 'desc')
                ->orderBy('timestamp_checkin', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $visits,
                'message' => 'Store visit history retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve visit history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check status absen salesman
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    // public function checkStatus(Request $request)
    // {
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'salesman_id' => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation error',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         $salesmanId = $request->salesman_id;
    //         $date = date('Y-m-d');

    //         // Gunakan model untuk mengecek status
    //         $locationSales = new CrmLocationSales();
    //         $status = $locationSales->checkStatus($salesmanId, $date);
    //         $visitCount = $locationSales->getVisitCount($salesmanId, $date);

    //         return response()->json([
    //             'success' => true,
    //             'status' => $status,
    //             'visit_count' => $visitCount
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to check status: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Check status of salesman store visits
     * Endpoint: GET /api/store-visit/check-status
     */
    public function checkStatus(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                'salesman_id' => 'required|string'
            ]);

            $salesmanId = $request->salesman_id;
            $today = Carbon::today()->toDateString();

            // Get today's visits for the salesman
            $todayVisits = DB::table('t_crm_locations_sales')
                ->where('salesman_id', $salesmanId)
                ->where('date', $today)
                ->orderBy('timestamp_checkin', 'desc')
                ->get();

            $visitCount = $todayVisits->count();

            // Check for incomplete visit (checked in but not checked out)
            $incompleteVisit = $todayVisits->where('timestamp_checkin', '!=', null)
                ->where('timestamp_checkout', null)
                ->first();

            $response = [
                'success' => true,
                'visit_count' => $visitCount,
                'has_incomplete_visit' => !is_null($incompleteVisit),
                'current_visit_id' => null,
                'name_store' => null,
                'address_store' => null,
                'checkin_time' => null,
                'today_visits' => []
            ];

            // If there's an incomplete visit, include its details
            if ($incompleteVisit) {
                $response['current_visit_id'] = $incompleteVisit->id;
                $response['name_store'] = $incompleteVisit->name_store;
                $response['address_store'] = $incompleteVisit->address_store;
                $response['checkin_time'] = $incompleteVisit->timestamp_checkin;
            }

            // Include today's visits summary
            $response['today_visits'] = $todayVisits->map(function ($visit) {
                return [
                    'id' => $visit->id,
                    'name_store' => $visit->name_store,
                    'address_store' => $visit->address_store,
                    'timestamp_checkin' => $visit->timestamp_checkin,
                    'timestamp_checkout' => $visit->timestamp_checkout,
                    'is_complete' => !is_null($visit->timestamp_checkout),
                    'purpose' => $visit->purpose,
                    'result' => $visit->result
                ];
            })->values();

            return response()->json($response, 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get salesman visit statistics
     * Endpoint: GET /api/store-visit/statistics
     */
    public function getStatistics(Request $request)
    {
        try {
            $request->validate([
                'salesman_id' => 'required|string',
                'date_from' => 'nullable|date',
                'date_to' => 'nullable|date'
            ]);

            $salesmanId = $request->salesman_id;
            $dateFrom = $request->date_from ?? Carbon::now()->startOfMonth()->toDateString();
            $dateTo = $request->date_to ?? Carbon::now()->endOfMonth()->toDateString();

            $query = DB::table('t_crm_locations_sales')
                ->where('salesman_id', $salesmanId)
                ->whereBetween('date', [$dateFrom, $dateTo]);

            $totalVisits = $query->count();
            $completedVisits = $query->whereNotNull('timestamp_checkout')->count();
            $incompleteVisits = $query->whereNull('timestamp_checkout')
                ->whereNotNull('timestamp_checkin')
                ->count();

            return response()->json([
                'success' => true,
                'statistics' => [
                    'total_visits' => $totalVisits,
                    'completed_visits' => $completedVisits,
                    'incomplete_visits' => $incompleteVisits,
                    'completion_rate' => $totalVisits > 0 ? round(($completedVisits / $totalVisits) * 100, 2) : 0,
                    'date_range' => [
                        'from' => $dateFrom,
                        'to' => $dateTo
                    ]
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get visit history
     * Endpoint: GET /api/store-visit/history
     */
    public function getHistory(Request $request)
    {
        try {
            $request->validate([
                'salesman_id' => 'required|string',
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:100',
                'date_from' => 'nullable|date',
                'date_to' => 'nullable|date'
            ]);

            $salesmanId = $request->salesman_id;
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 15;
            $dateFrom = $request->date_from;
            $dateTo = $request->date_to;

            $query = DB::table('t_crm_locations_sales')
                ->where('salesman_id', $salesmanId)
                ->orderBy('date', 'desc')
                ->orderBy('timestamp_checkin', 'desc');

            if ($dateFrom) {
                $query->where('date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $query->where('date', '<=', $dateTo);
            }

            $total = $query->count();
            $visits = $query->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $visits,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                    'has_more' => $page < ceil($total / $perPage)
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch history',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
