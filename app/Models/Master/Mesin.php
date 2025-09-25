<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    use HasFactory;

    protected $table = 'm_mc';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_mc_line',
        'id_proses',
        'name',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public function mesinLine()
    {
        return $this->belongsTo(MesinLine::class, 'id_mc_line');
    }

    public function process()
    {
        return $this->belongsTo(BomProcess::class, 'id_proses');
    }
}
