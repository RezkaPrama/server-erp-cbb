<?php

namespace Modules\Linimasa\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Modules\Linimasa\Entities\CrmLocationSales;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use DateTime;
use Illuminate\Support\Facades\Log;

class LinimasaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        abort_if(Gate::denies('linimasa.index'), 403);
        $googleMapsApiKey = config('services.google.maps.api_key');

        return view('linimasa::index', compact('googleMapsApiKey'));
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

    public function getLocationsForMap(Request $request)
    {
        $salesman_id = $request->input('salesman_id');
        $date = $request->input('date');

        $locations = CrmLocationSales::where('salesman_id', $salesman_id)
            ->whereDate('timestamp_checkin', $date)
            ->orderBy('timestamp_checkin', 'ASC')
            ->get();

        return response()->json($locations);
    }
    
    public function exportExcel(Request $request)
    {
        // Get parameters from request
        $salesman_id = $request->input('salesman_id');
        $date = $request->input('date');

        // Validate input
        if (empty($salesman_id) || empty($date)) {
            return back()->with('error', 'Salesman ID and date are required');
        }

        // Fetch user data
        $user_data = User::find($salesman_id);
        if (!$user_data) {
            return back()->with('error', 'Salesman not found');
        }

        // Fetch location data
        $locations = CrmLocationSales::where('salesman_id', $salesman_id)
            ->whereDate('timestamp_checkin', $date)
            ->orderBy('timestamp_checkin', 'ASC')
            ->get();

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set up document properties
        $spreadsheet->getProperties()
            ->setCreator('Sales App CBB')
            ->setLastModifiedBy('Sales App CBB')
            ->setTitle('Laporan Kunjungan Harian')
            ->setSubject('Laporan Kunjungan Harian')
            ->setDescription('Laporan Kunjungan Harian yang dihasilkan oleh Sales App CBB')
            ->setKeywords('office 2007 openxml php')
            ->setCategory('Report');

        // Add header
        $sheet->setCellValue('A1', 'DATA KUNJUNGAN HARIAN')
            ->setCellValue('A2', 'SALES EXECUTIVE');

        // Add salesman info
        $sheet->setCellValue('A4', 'NAMA SALES')
            ->setCellValue('B4', ': ' . $user_data->username ?? $user_data->name)
            ->setCellValue('A5', 'TANGGAL')
            ->setCellValue('B5', ': ' . date('l, d F Y', strtotime($date)));

        // Add table headers
        $headers = [
            'A' => 'NO',
            'B' => 'WAKTU',
            'C' => 'NAMA TOKO',
            'D' => 'LOKASI',
            'E' => 'TUJUAN',
            'F' => 'HASIL',
            'G' => 'JUMLAH ORDER(LUSIN/RUPIAH)',
            'H' => 'JUMLAH TAGIHAN(LUSIN/RUPIAH)',
            'I' => 'INSENTIF EFFECTIVE CALL',
            'J' => 'DURASI',
            'K' => 'JARAK KE TOKO BERIKUTNYA'
        ];

        $row = 7;
        foreach ($headers as $col => $header) {
            $sheet->setCellValue($col . $row, $header);
        }

        // Initialize totals
        $row = 8;
        $total_visits = 0;
        $successful_visits = 0;
        $failed_visits = 0;
        $total_duration = 0;
        $total_distance = 0;
        $total_order_quantity = 0;
        $total_bill_quantity = 0;

        // Add data rows
        foreach ($locations as $i => $location) {
            $placeName = $this->getPlaceName($location->latitude, $location->longitude);

            // Calculate duration if checkout time exists
            $duration = '';
            if (!empty($location->timestamp_checkout)) {
                $checkin = new DateTime($location->timestamp_checkin);
                $checkout = new DateTime($location->timestamp_checkout);
                $interval = $checkin->diff($checkout);
                $duration = $interval->format('%H:%I:%S');

                // Add to total duration
                $total_duration += $interval->h * 3600 + $interval->i * 60 + $interval->s;
            }

            // Calculate distance to next location
            $distance = '';
            if (isset($locations[$i + 1])) {
                $next_location = $locations[$i + 1];
                $distance = $this->calculateDistance(
                    floatval($location->latitude),
                    floatval($location->longitude),
                    floatval($next_location->latitude),
                    floatval($next_location->longitude)
                );
                $total_distance += $distance;
            }

            // Add row data
            $sheet->setCellValue('A' . $row, $i + 1)
                ->setCellValue('B' . $row, date('H:i', strtotime($location->timestamp_checkin)))
                ->setCellValue('C' . $row, $location->name_store)
                ->setCellValue('D' . $row, $placeName)
                ->setCellValue('E' . $row, $location->purpose)
                ->setCellValue('F' . $row, $location->result)
                ->setCellValue('G' . $row, $location->order_quantity)
                ->setCellValue('H' . $row, $location->bill_quantity)
                ->setCellValue('I' . $row, '-')
                ->setCellValue('J' . $row, $duration)
                ->setCellValue('K' . $row, $distance ? number_format($distance, 2) . ' km' : '');

            // Update totals
            $total_visits++;
            if ($location->result == 'ok') {
                $successful_visits++;
            } else {
                $failed_visits++;
            }

            // Add to order and bill totals
            $total_order_quantity += floatval($location->order_quantity ?? 0);
            $total_bill_quantity += floatval($location->bill_quantity ?? 0);

            $row++;
        }

        // Format total duration
        $total_hours = floor($total_duration / 3600);
        $total_minutes = floor(($total_duration % 3600) / 60);
        $total_seconds = $total_duration % 60;
        $formatted_total_duration = sprintf("%02d:%02d:%02d", $total_hours, $total_minutes, $total_seconds);

        // Calculate working hours and transitions
        $first_checkin = null;
        $last_checkout = null;
        $transition_duration = 0;

        if (count($locations) > 0) {
            // Get first checkin
            $first_checkin = new DateTime($locations[0]->timestamp_checkin);

            // Find last checkout
            foreach ($locations as $location) {
                if (!empty($location->timestamp_checkout)) {
                    $last_checkout = new DateTime($location->timestamp_checkout);
                }
            }

            // Calculate transition durations
            for ($i = 0; $i < count($locations) - 1; $i++) {
                $current_checkout = !empty($locations[$i]->timestamp_checkout)
                    ? new DateTime($locations[$i]->timestamp_checkout)
                    : null;
                $next_checkin = new DateTime($locations[$i + 1]->timestamp_checkin);

                if ($current_checkout) {
                    $transition = $current_checkout->diff($next_checkin);
                    $transition_seconds = $transition->h * 3600 + $transition->i * 60 + $transition->s;
                    $transition_duration += $transition_seconds;
                }
            }
        }

        // Format total working hours
        $working_hours = '';
        $working_duration_seconds = 0;
        if ($first_checkin && $last_checkout) {
            $working_interval = $first_checkin->diff($last_checkout);
            $working_duration_seconds = $working_interval->h * 3600 + $working_interval->i * 60 + $working_interval->s;
            $working_hours = sprintf(
                "%02d:%02d:%02d",
                $working_interval->h,
                $working_interval->i,
                $working_interval->s
            );
        }

        // Format transition duration
        $transition_hours = floor($transition_duration / 3600);
        $transition_minutes = floor(($transition_duration % 3600) / 60);
        $transition_seconds = $transition_duration % 60;
        $formatted_transition_duration = sprintf(
            "%02d:%02d:%02d",
            $transition_hours,
            $transition_minutes,
            $transition_seconds
        );

        // Calculate percentage of effective time
        $effective_time_percentage = 0;
        if ($working_duration_seconds > 0) {
            $effective_time = $total_duration;
            $effective_time_percentage = ($effective_time / $working_duration_seconds) * 100;
        }

        // Add summary
        $summary_row = $row + 2;
        $summary_data = [
            ['Total Kunjungan Toko', $total_visits, 'Toko'],
            ['Total Hasil Order', $successful_visits, 'Toko'],
            ['Total Kunjungan Gagal', $failed_visits, 'Toko'],
            ['Total Jam Kerja', $working_hours, '(dari checkin pertama sampai checkout terakhir)'],
            ['Total Durasi Kunjungan', $formatted_total_duration, '(total waktu di dalam toko)'],
            ['Total Durasi Transisi', $formatted_transition_duration, '(total waktu perpindahan antar toko)'],
            ['Total Jarak Tempuh', number_format($total_distance, 2) . ' km'],
            ['Persentase Waktu Efektif', number_format($effective_time_percentage, 2) . '%', '(waktu kunjungan/total jam kerja)'],
            ['Rata-rata Jarak per Kunjungan', ($total_visits > 0) ? number_format($total_distance / $total_visits, 2) . ' km' : '0 km'],
            ['Total Jumlah Order', number_format($total_order_quantity, 2) . ' Lusin'],
            ['Total Jumlah Tagihan', 'Rp ' . number_format($total_bill_quantity, 0, ',', '.')]
        ];

        foreach ($summary_data as $index => $data) {
            $row_num = $summary_row + $index;
            $sheet->setCellValue('A' . $row_num, $data[0]);
            $sheet->setCellValue('B' . $row_num, $data[1]);
            if (isset($data[2])) {
                $sheet->setCellValue('C' . $row_num, $data[2]);
                // Style untuk keterangan
                $sheet->getStyle('C' . $row_num)->getFont()->setItalic(true);
                $sheet->getStyle('C' . $row_num)->getFont()->setSize(9);
            }
        }

        // Set column widths
        $columnWidths = [
            'A' => 20,  // NO
            'B' => 10, // WAKTU
            'C' => 20, // NAMA TOKO
            'D' => 90, // LOKASI
            'E' => 15, // TUJUAN
            'F' => 35, // HASIL
            'G' => 25, // JUMLAH ORDER
            'H' => 25, // JUMLAH TAGIHAN
            'I' => 15, // INSENTIF
            'J' => 15,  // DURASI
            'K' => 25  // JARAK
        ];

        foreach ($columnWidths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Adjust column width for notes
        $sheet->getColumnDimension('C')->setWidth(40);

        // Set header styles
        $headerStyle = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E6B8B7',
                ],
            ],
        ];
        $sheet->getStyle('A7:K7')->applyFromArray($headerStyle);

        // Set title styles
        $titleStyle = [
            'font' => [
                'bold' => true,
                'size' => 14
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];
        $sheet->getStyle('A1:A2')->applyFromArray($titleStyle);
        $sheet->mergeCells('A1:J1');
        $sheet->mergeCells('A2:J2');

        // Set up borders for the table
        $tableBorderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A7:K' . ($row - 1))->applyFromArray($tableBorderStyle);

        // Set up the file for download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
        $filename = 'Daily_Visit_Report_' . ($user_data->username ?? $user_data->name) . '_' . date('Y-m-d', strtotime($date)) . '.xls';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371; // Earth's radius in km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $R * $c;
    }

    private function getPlaceName($lat, $lng)
    {
        // API key should be stored in .env file for better security
        $apiKey = config('services.google_maps.api_key', 'AIzaSyAWcpk60mpLJ03wMja5iURMiPXCkoix6LY');
        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$lat},{$lng}&key={$apiKey}";

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->get($url);
            $result = json_decode($response->getBody());

            if ($result && $result->status === 'OK') {
                return $result->results[0]->formatted_address;
            }
        } catch (\Exception $e) {
            // Log error
            Log::error('Google Maps API error: ' . $e->getMessage());
        }

        return "Location at $lat, $lng";
    }
}
