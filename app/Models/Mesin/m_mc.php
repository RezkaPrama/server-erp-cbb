<?php

namespace App\Models\Mesin;

use App\Models\TypeMesin\m_mc_line;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_mc extends Model
{
    use HasFactory;
    protected $table = 'm_mc';
    protected $fillable = ['id_mc_line', 'id_proses', 'name', 'status'];

    public function mcLine()
    {
        return $this->belongsTo(m_mc_line::class, 'id_mc_line', 'id');
    }

    public function machine()
    {
        return $this->belongsTo(m_mc::class, 'machine_id', 'id');
    }
}
