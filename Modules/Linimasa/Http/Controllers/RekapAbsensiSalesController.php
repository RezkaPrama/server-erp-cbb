<?php

namespace Modules\Linimasa\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class RekapAbsensiSalesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('linimasa::rekap-absen-sales.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function getSales(Request $request)
    {
        $search = $request->input('q', '');
        $position_name = auth()->user()->position_name ?? '';
        $id_employee = auth()->user()->id_employee ?? '';

        // Mulai query dengan join ke tabel m_employee
        $query = User::query()
            ->join('m_employee', 'users.id_employee', '=', 'm_employee.id')
            ->where('m_employee.iddept', '=', 'D-007');

        // Add search condition
        if (!empty($search)) {
            $query->where('users.name', 'like', "%{$search}%");
        }

        // Filter based on position
        if ($position_name == 'ASUP') {
            $query->where('users.supervisor_id', $id_employee);
        } elseif ($position_name == 'RSM') {
            $query->where('users.rsm_id', $id_employee);
        }

        $sales = $query->select('users.id as id_user', 'users.name')->get();

        return response()->json($sales);
    }

    /**
     * Get recap data for calendar view
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRecap(Request $request)
    {
        $salesmanId = $request->query('salesman_id');

        $locations = DB::table('t_crm_locations_sales as t_sales')
            ->select([
                DB::raw('MAX(t_sales.salesman_id) as salesman_id'),
                't_sales.date',
                DB::raw('DATE_FORMAT(MIN(t_sales.timestamp_checkin), "%H:%i") as timestamp_checkin'),
                DB::raw('DATE_FORMAT(MAX(t_sales.timestamp_checkout), "%H:%i") as timestamp_checkout'),
                DB::raw('MAX(t_sales.name_store) as name_store'),
                DB::raw('MAX(t_sales.address_store) as address_store'),
                DB::raw('MAX(t_sales.result) as result'),
                DB::raw('MAX(t_sales.latitude) as latitude'),
                DB::raw('MAX(t_sales.longitude) as longitude'),
                DB::raw('MAX(m_employee.nama) AS employee_name')
            ])
            ->leftJoin('users', 't_sales.salesman_id', '=', 'users.id')
            ->leftJoin('m_employee', 'users.id_employee', '=', 'm_employee.id')
            ->where('t_sales.salesman_id', $salesmanId)
            ->whereNotNull('t_sales.latitude')
            ->where('t_sales.latitude', '!=', '')
            ->whereNotNull('t_sales.longitude')
            ->where('t_sales.longitude', '!=', '')
            ->groupBy('t_sales.date')
            ->orderBy('t_sales.date', 'ASC')
            ->get();

        // Format data for FullCalendar
        $events = [];
        foreach ($locations as $location) {
            $events[] = [
                'title' => $location->employee_name,
                'start' => $location->date,
                'extendedProps' => [
                    'employee_name' => $location->employee_name,
                    'timestamp_checkin' => $location->timestamp_checkin,
                    'timestamp_checkout' => $location->timestamp_checkout,
                    'salesman_id' => $location->salesman_id,
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'result' => $location->result,
                ],
                'backgroundColor' => '#4CAF50', // You can customize colors based on conditions if needed
                'borderColor' => '#4CAF50',
            ];
        }

        return response()->json($events);
    }

    /**
     * Get data for DataTables
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function getData(Request $request)
    {
        $salesmanId = $request->query('salesman_id');

        if (!$salesmanId) {
            return response()->json(['data' => []]);
        }

        $data = DB::table('t_crm_locations_sales as t_sales')
            ->select([
                DB::raw('MAX(t_sales.id) as id'), // Using MAX to get one consistent ID per date
                DB::raw('MAX(t_sales.salesman_id) as salesman_id'),
                't_sales.date',
                DB::raw('DATE_FORMAT(MIN(t_sales.timestamp_checkin), "%H:%i") as timestamp_checkin'),
                DB::raw('DATE_FORMAT(MAX(t_sales.timestamp_checkout), "%H:%i") as timestamp_checkout'),
                DB::raw('MAX(m_employee.nama) AS employee_name')
            ])
            ->leftJoin('users', 't_sales.salesman_id', '=', 'users.id')
            ->leftJoin('m_employee', 'users.id_employee', '=', 'm_employee.id')
            ->where('t_sales.salesman_id', $salesmanId)
            // You can add date filters if needed
            ->groupBy('t_sales.date')
            ->orderBy('t_sales.date', 'DESC')
            ->get();

        return response()->json(['data' => $data]);
    }
    // public function getData(Request $request)
    // {
    //     $salesmanId = $request->query('salesman_id');

    //     if (!$salesmanId) {
    //         return response()->json(['data' => []]);
    //     }

    //     $data = DB::table('t_crm_locations_sales as t_sales')
    //         ->select([
    //             't_sales.id',
    //             't_sales.salesman_id',
    //             't_sales.date',
    //             DB::raw('DATE_FORMAT(MIN(t_sales.timestamp_checkin), "%H:%i") as timestamp_checkin'),
    //             DB::raw('DATE_FORMAT(MAX(t_sales.timestamp_checkout), "%H:%i") as timestamp_checkout'),
    //             'm_employee.nama AS employee_name'
    //         ])
    //         ->leftJoin('users', 't_sales.salesman_id', '=', 'users.id')
    //         ->leftJoin('m_employee', 'users.id_employee', '=', 'm_employee.id')
    //         ->where('t_sales.salesman_id', $salesmanId)
    //         // You can add date filters if needed
    //         ->groupBy('t_sales.date')
    //         ->orderBy('t_sales.date', 'DESC')
    //         ->get();

    //     return response()->json(['data' => $data]);
    // }
}
