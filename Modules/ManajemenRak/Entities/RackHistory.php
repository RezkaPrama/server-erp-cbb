<?php

namespace Modules\ManajemenRak\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ManajemenRak\Entities\Rack as EntitiesRack;

class RackHistory extends Model
{
    use HasFactory;

    protected $table = 'm_rack_history'; 
    protected $primaryKey = 'id'; 
    public $timestamps = false;

    protected $fillable = [
        'rack_id',
        'id_contact',
        'code_customer',
        'store',
        'date_transfer',
        'salesman_id',
        'latitude',
        'longitude',
        'photo_rack',
        'timestamp'
    ];

    public function rack()
    {
        return $this->belongsTo(EntitiesRack::class, 'rack_id', 'id');
    }

     /**
     * Define relationship with salesman (assuming User model).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function salesman()
    {
        return $this->belongsTo(User::class, 'salesman_id');
    }

    public static function getRakHistory($id)
    {
        return self::where('rack_id', $id)
            ->orderBy('timestamp', 'ASC')
            ->get();
    }
    
    public static function getLocationsTimeline($id)
    {
        return self::where('rack_id', $id)
            ->orderBy('timestamp', 'ASC')
            ->get();
    }
}
