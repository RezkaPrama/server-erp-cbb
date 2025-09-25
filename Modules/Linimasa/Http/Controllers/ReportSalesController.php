<?php

namespace Modules\Linimasa\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use DateTime;
use DatePeriod;
use DateInterval;
use Illuminate\Support\Facades\Gate;

class ReportSalesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        abort_if(Gate::denies('report sales.index'), 403);
        $googleMapsApiKey = config('services.google.maps.api_key');

        return view('linimasa::report-sales.index', compact('googleMapsApiKey'));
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

    // public function get_filtered_locations($salesman_id = null, $date_from = null, $date_to = null)
    // {
    //     $query = DB::table('t_crm_locations_sales')
    //         ->select('*')
    //         ->whereNotNull('latitude')
    //         ->where('latitude', '!=', '')
    //         ->whereNotNull('longitude')
    //         ->where('longitude', '!=', '')
    //         ->orderBy('timestamp_checkin', 'ASC');

    //     if ($salesman_id) {
    //         $query->where('salesman_id', $salesman_id);
    //     }

    //     if ($date_from && $date_to) {
    //         $query->where('date', '>=', $date_from)
    //               ->where('date', '<=', $date_to);
    //     } elseif ($date_from) {
    //         $query->where('date', '>=', $date_from);
    //     } elseif ($date_to) {
    //         $query->where('date', '<=', $date_to);
    //     }

    //     return $query->get();
    // }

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

    public function export_excel(Request $request)
    {
        $salesman_id = $request->query('salesman_id');
        $date_from = $request->query('date_from');
        $date_to = $request->query('date_to');

        // Get sales data
        $locations_data = $this->get_filtered_locations($salesman_id, $date_from, $date_to);
        // Uncomment if you have this method
        // $salesman_info = $this->get_salesman_info($salesman_id);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(8);  // TGL
        $sheet->getColumnDimension('B')->setWidth(12); // JAM KERJA MASUK
        $sheet->getColumnDimension('C')->setWidth(12); // JAM KERJA KELUAR
        $sheet->getColumnDimension('D')->setWidth(15); // KUNJUNGAN TOKO
        $sheet->getColumnDimension('E')->setWidth(15); // BANYAK TOKO
        $sheet->getColumnDimension('F')->setWidth(12); // ORDER
        $sheet->getColumnDimension('G')->setWidth(12); // KEHADIRAN

        // Set title and headers
        $sheet->setCellValue('A1', 'REKAPITULASI ABSEN SALESMAN - BANDUNG');
        $sheet->setCellValue('A2', 'BULAN ' . strtoupper(date('F Y', strtotime($date_from))));

        // Set salesman name header
        $sheet->setCellValue('A4', 'TGL');
        $sheet->mergeCells('B4:G4');
        // $sheet->setCellValue('B4', strtoupper($salesman_info->name));

        // Set sub headers
        $sheet->setCellValue('B5', 'JAM KERJA');
        $sheet->setCellValue('D5', 'EFFECTIVITAS');
        $sheet->setCellValue('F5', 'ORDER');
        $sheet->setCellValue('G5', 'KEHADIRAN');

        // Set detailed headers
        $sheet->setCellValue('B6', 'MASUK');
        $sheet->setCellValue('C6', 'KELUAR');
        $sheet->setCellValue('D6', 'KUNJUNGAN TOKO');
        $sheet->setCellValue('E6', 'BANYAK TOKO');

        // Start row for data
        $row = 7;

        // Create array of all dates in the month
        $period = new DatePeriod(
            new DateTime($date_from),
            new DateInterval('P1D'),
            new DateTime($date_to . ' +1 day')
        );

        foreach ($period as $date) {
            $currentDate = $date->format('Y-m-d');
            $dayData = collect($locations_data)->filter(function ($item) use ($currentDate) {
                return $item->date == $currentDate;
            })->values()->all();

            // Write date
            $sheet->setCellValue('A' . $row, $date->format('d'));

            if (!empty($dayData)) {
                // Write check-in time
                if (!empty($dayData[0]->timestamp_checkin)) {
                    $sheet->setCellValue('B' . $row, date('H:i', strtotime($dayData[0]->timestamp_checkin)));
                }

                // Write check-out time
                $lastEntry = end($dayData);
                if (!empty($lastEntry->timestamp_checkout)) {
                    $sheet->setCellValue('C' . $row, date('H:i', strtotime($lastEntry->timestamp_checkout)));
                }

                // Write store visits count
                $sheet->setCellValue('D' . $row, count($dayData));

                // Write order count
                $orderCount = collect($dayData)->reduce(function ($carry, $item) {
                    return $carry + ($item->order_quantity > 0 ? 1 : 0);
                }, 0);
                $sheet->setCellValue('F' . $row, $orderCount);

                // Write attendance
                $sheet->setCellValue('G' . $row, 'HADIR');
            }

            $row++;
        }

        // Add totals row
        $lastRow = $row - 1;
        $sheet->setCellValue('A' . $row, 'POTONGAN :');
        $sheet->setCellValue('D' . $row, '0');
        $sheet->setCellValue('E' . $row, 'HARI');
        $sheet->setCellValue('F' . $row, 'JAM');

        // Add sanctions row
        $row++;
        $sheet->setCellValue('A' . $row, 'SANKSI :');
        $sheet->setCellValue('D' . $row, '-');
        $sheet->setCellValue('E' . $row, 'RIBU');

        // Styling
        $headerStyle = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];

        // Apply styles
        $sheet->getStyle('A1:G2')->applyFromArray($headerStyle);
        $sheet->getStyle('A4:G6')->applyFromArray($headerStyle);
        $sheet->getStyle('A4:G' . $lastRow)->applyFromArray($borderStyle);

        $writer = new Xlsx($spreadsheet);
        $filename = 'Sales_Report_' . date('F_Y', strtotime($date_from));

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
