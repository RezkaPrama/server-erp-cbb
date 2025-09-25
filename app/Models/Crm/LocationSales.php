<?php

namespace App\Models\Crm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationSales extends Model
{
    use HasFactory;

    protected $table = 't_crm_locations_sales';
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
        'insentif_effective_call'
    ];
}
