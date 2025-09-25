<?php

namespace Modules\Linimasa\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmLocationSales extends Model
{
    use HasFactory;

    protected $table = 't_crm_locations_sales';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'salesman_id',
        'id_contact',
        'name_store',
        'address_store',
        'result',
        'date',
        'latitude',
        'longitude',
        'distance',
        'timestamp_checkin',
        'timestamp_checkout',
        'purpose',
        'order_quantity',
        'bill_quantity',
        'insentif_effective_call',
    ];

    protected $casts = [
        'date' => 'date',
        'timestamp_checkin' => 'datetime',
        'timestamp_checkout' => 'datetime',
        'distance' => 'double',
        'insentif_effective_call' => 'integer'
    ];

    /**
     * Check status absen salesman pada tanggal tertentu
     * 
     * @param string $salesmanId
     * @param string $date format Y-m-d
     * @return array
     */
    // public function checkStatus($salesmanId, $date)
    // {
    //     // Cek apakah ada record dengan status check-in
    //     $checkIn = $this->where('salesman_id', $salesmanId)
    //         ->where('date', $date)
    //         ->whereNotNull('timestamp_checkin')
    //         ->orderBy('timestamp_checkin', 'desc')
    //         ->first();

    //     if (!$checkIn) {
    //         return [
    //             'code' => 404,
    //             'msg' => 'Belum ada absen hari ini'
    //         ];
    //     }

    //     // Cek apakah sudah check-out
    //     if ($checkIn->timestamp_checkout === null) {
    //         return [
    //             'code' => 200,
    //             'msg' => 'Sedang dalam kunjungan',
    //             'location_id' => $checkIn->id,
    //             'name_store' => $checkIn->name_store
    //         ];
    //     } else {
    //         return [
    //             'code' => 201,
    //             'msg' => 'Kunjungan selesai',
    //             'location_id' => $checkIn->id,
    //             'name_store' => $checkIn->name_store
    //         ];
    //     }
    // }

    public function checkStatus($salesman_id, $date)
    {
        $visit = $this->where('salesman_id', $salesman_id)
            ->whereDate('date', $date)
            ->whereNotNull('timestamp_checkin')
            ->whereNull('timestamp_checkout')
            ->first();

        if ($visit) {
            return [
                'status' => 'checked_in',
                'current_visit' => $visit
            ];
        }

        $hasVisits = $this->where('salesman_id', $salesman_id)
            ->whereDate('date', $date)
            ->exists();

        return [
            'status' => $hasVisits ? 'available' : 'not_started',
            'current_visit' => null
        ];
    }

    /**
     * Get jumlah kunjungan untuk salesman pada tanggal tertentu
     */
    public function getVisitCount($salesman_id, $date)
    {
        return $this->where('salesman_id', $salesman_id)
            ->whereDate('date', $date)
            ->count();
    }

    /**
     * Get data kunjungan untuk salesman pada tanggal tertentu
     */
    public function getVisitData($salesman_id, $date)
    {
        return $this->select('id', 'name_store', 'timestamp_checkin', 'timestamp_checkout')
            ->where('salesman_id', $salesman_id)
            ->whereDate('date', $date)
            ->get();
    }

    /**
     * Get current active visit (yang sudah checkin tapi belum checkout)
     */
    public function getCurrentActiveVisit($salesman_id, $date)
    {
        return $this->where('salesman_id', $salesman_id)
            ->whereDate('date', $date)
            ->whereNotNull('timestamp_checkin')
            ->whereNull('timestamp_checkout')
            ->first();
    }

    /**
     * Get last visit untuk salesman pada tanggal tertentu
     */
    public function getLastVisit($salesman_id, $date)
    {
        return $this->where('salesman_id', $salesman_id)
            ->whereDate('date', $date)
            ->orderBy('timestamp_checkin', 'desc')
            ->first();
    }

    /**
     * Mendapatkan jumlah kunjungan salesman pada tanggal tertentu
     * 
     * @param string $salesmanId
     * @param string $date format Y-m-d
     * @return int
     */
    // public function getVisitCount($salesmanId, $date)
    // {
    //     return $this->where('salesman_id', $salesmanId)
    //         ->where('date', $date)
    //         ->whereNotNull('timestamp_checkin')
    //         ->count();
    // }
    // public function getVisitCount($salesman_id, $date)
    // {
    //     $this->db->select('id, name_store');
    //     $this->db->where('salesman_id', $salesman_id);
    //     $this->db->where('DATE(date)', $date);
    //     $query = $this->db->get('t_locations_sales');

    //     return $query->num_rows();
    // }
}
