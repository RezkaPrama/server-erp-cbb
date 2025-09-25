<?php

namespace Modules\MPS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MpsTemplateIsockMuslim extends Model
{
    use HasFactory;

    protected $table = 't_mnf_mps_isock_muslim_templates';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'artikel_code',
        'kebutuhan_default',
        'min_stock_default',
        'berat_gr',
        'jenis_benang',
        'acuan_berat',
        'benang_warna',
        'benang_berat',
        'spx_pth',
        'spx_htm',
        'krt_pth',
        'krt_htm',
        'category',
        'sku',
        'hangtag',
        'hanger',
        'plastik',
        'pack',
        'struk',
        'penjepit_alumunium',
        'is_active'
    ];

    protected $casts = [
        'berat_gr' => 'decimal:2',
        'acuan_berat' => 'decimal:2',
        'benang_berat' => 'decimal:2',
        'spx_pth' => 'decimal:2',
        'spx_htm' => 'decimal:2',
        'krt_pth' => 'decimal:2',
        'krt_htm' => 'decimal:2',
        'is_active' => 'boolean',
        'hangtag' => 'decimal:2',
        'hanger' => 'decimal:2',
        'plastik' => 'decimal:2',
        'pack' => 'decimal:2',
        'struk' => 'decimal:2'
    ];

    public function getCalculatedValues($kebutuhan)
    {
        // Hitung nilai berdasarkan kebutuhan yang diinput user
        $ratio = $kebutuhan / $this->kebutuhan_default;
        
        return [
            'acuan_berat' => $this->acuan_berat * $ratio,
            'benang_berat' => $this->benang_berat * $ratio,
            'spx_pth' => $this->spx_pth ? $this->spx_pth * $ratio : null,
            'spx_htm' => $this->spx_htm ? $this->spx_htm * $ratio : null,
            'krt_pth' => $this->krt_pth ? $this->krt_pth * $ratio : null,
            'krt_htm' => $this->krt_htm ? $this->krt_htm * $ratio : null,
        ];
    }
}
