<?php

namespace Modules\Linimasa\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\Linimasa\Entities\CustomerMapping;

class TrackingMappingSalesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        abort_if(Gate::denies('report sales.index'), 403);
        $googleMapsApiKey = config('services.google.maps.api_key');

        return view('linimasa::mapping.index', compact('googleMapsApiKey'));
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
     * Display a listing of the resource.
     * @return Renderable
     */
    public function get_locations_for_map(Request $request)
    {
        $salesman_id = $request->query('salesman_id');
        $date_from = $request->query('date_from');
        $date_to = $request->query('date_to');

        $locations = $this->get_filtered_locations($salesman_id, $date_from, $date_to);

        return response()->json($locations);
    }

    public function get_filtered_locations($salesman_id = null, $date_from = null, $date_to = null)
    {
        $query = DB::table('t_crm_locations_sales')
            ->select('*')
            ->whereNotNull('latitude')
            ->where('latitude', '!=', '')
            ->whereNotNull('longitude')
            ->where('longitude', '!=', '')
            ->orderBy('timestamp_checkin', 'ASC');

        if ($salesman_id) {
            $query->where('salesman_id', $salesman_id);
        }

        if ($date_from && $date_to) {
            $query->where('date', '>=', $date_from)
                ->where('date', '<=', $date_to);
        } elseif ($date_from) {
            $query->where('date', '>=', $date_from);
        } elseif ($date_to) {
            $query->where('date', '<=', $date_to);
        }

        return $query->get();
    }

    /**
     * Get mapping data for sales locations
     *
     * @return \Illuminate\Http\Response
     */
    public function getMapping()
    {
        $locations = (new CustomerMapping())->getMapping();
        return response()->json($locations);
    }
}
