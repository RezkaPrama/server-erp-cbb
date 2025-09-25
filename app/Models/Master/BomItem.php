<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BomItem extends Model
{
    use HasFactory;

    protected $table = 'm_bom_items';
    protected $guarded = ['id'];

    public function header()
    {
        return $this->belongsTo(BomHeader::class, 'bom_id');
    }
}
