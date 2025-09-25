<?php

namespace Modules\ManajemenRak\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RackEquipment extends Model
{
    use HasFactory;

    protected $table = 'm_rack_equipment'; 
    protected $primaryKey = 'id'; 
    public $timestamps = false;

    protected $fillable = ['name'];
}
