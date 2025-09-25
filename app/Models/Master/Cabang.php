<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    use HasFactory;

    protected $table = 'm_cabang';
    protected $primaryKey = 'kode_cab';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kode_cab', 'cabang', 'update_date', 'create_by', 'create_date', 'update_by'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'kode_cab', 'kode_cab');
    }
}
