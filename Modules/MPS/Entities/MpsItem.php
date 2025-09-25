<?php

namespace Modules\MPS\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MpsItem extends Model
{
    use HasFactory;

    protected $table = 't_mnf_mps_items';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'mps_id',
        'artikel',
        'category',
        'kebutuhan',
        'min_stock',
        'berat_gr',
        'jenis_benang',
        'benang_warna',
        'acuan_berat',
        'benang_berat',
        'spx_pth',
        'spx_htm',
        'krt_pth',
        'krt_htm',
        'hangtag',
        'hanger',
        'plastik',
        'pack',
        'struk',
        'penjepit_alumunium',
    ];

    protected $casts = [
        'kebutuhan' => 'integer',
        'min_stock' => 'integer',
        'berat_gr' => 'decimal:2',
        'acuan_berat' => 'decimal:2',
        'benang_berat' => 'decimal:2',
        'spx_pth' => 'decimal:2',
        'spx_htm' => 'decimal:2',
        'krt_pth' => 'decimal:2',
        'krt_htm' => 'decimal:2',
        'hangtag' => 'integer',
        'hanger' => 'integer',
        'plastik' => 'integer',
        'pack' => 'integer',
        'struk' => 'integer',
    ];

    public function mps()
    {
        return $this->belongsTo(MasterProductionSchedule::class, 'mps_id');
    }

    public function template()
    {
        return $this->belongsTo(MpsTemplate::class, 'artikel', 'artikel_code');
    }

    // Method untuk recalculate values (backward compatibility)
    public function recalculateValues()
    {
        $template = MpsTemplate::where('artikel_code', $this->artikel)->first();
        
        if ($template) {
            $calculatedValues = $template->getCalculatedValues($this->kebutuhan);
            
            $this->acuan_berat = $calculatedValues['acuan_berat'];
            $this->benang_berat = $calculatedValues['benang_berat'];
            $this->spx_pth = $calculatedValues['spx_pth'];
            $this->spx_htm = $calculatedValues['spx_htm'];
            $this->krt_pth = $calculatedValues['krt_pth'];
            $this->krt_htm = $calculatedValues['krt_htm'];
        }
    }

    // Relationship dengan Product
    public function product()
    {
        return $this->belongsTo(Product::class, 'artikel', 'name');
    }

    // Mutator untuk menghitung acuan berat otomatis
    public function setKebutuhanAttribute($value)
    {
        $this->attributes['kebutuhan'] = $value;
        $this->calculateAcuanBerat();
    }

    // Mutator untuk menghitung benang berat otomatis
    public function setAcuanBeratAttribute($value)
    {
        $this->attributes['acuan_berat'] = $value;
        $this->calculateBenangBerat();
        $this->calculateSpxKrt();
    }

    // Method untuk menghitung acuan berat
    private function calculateAcuanBerat()
    {
        if ($this->berat_gr && $this->kebutuhan) {
            // Rumus: ((berat_gr * 25.2) * kebutuhan) / 1000
            $this->attributes['acuan_berat'] = (($this->berat_gr * 25.2) * $this->kebutuhan) / 1000;
        }
    }

    // Method untuk menghitung benang berat
    private function calculateBenangBerat()
    {
        if ($this->acuan_berat) {
            // Rumus: acuan_berat / 100 * 75
            $this->attributes['benang_berat'] = ($this->acuan_berat / 100) * 75;
        }
    }

    // Method untuk menghitung SPX dan KRT
    private function calculateSpxKrt()
    {
        if ($this->acuan_berat) {
            // SPX PTH = acuan_berat / 100 * 20
            $this->attributes['spx_pth'] = ($this->acuan_berat / 100) * 20;
            
            // SPX HTM = acuan_berat / 100 * 20
            $this->attributes['spx_htm'] = ($this->acuan_berat / 100) * 20;
            
            // KRT PTH = acuan_berat / 100 * 5
            $this->attributes['krt_pth'] = ($this->acuan_berat / 100) * 5;
            
            // KRT HTM = acuan_berat / 100 * 5
            $this->attributes['krt_htm'] = ($this->acuan_berat / 100) * 5;
        }
    }
}
