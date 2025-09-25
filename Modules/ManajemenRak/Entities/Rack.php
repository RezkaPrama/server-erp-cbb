<?php

namespace Modules\ManajemenRak\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rack extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_rack';
    
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'serial_number',
        'type_rack',
        'size_rack',
        'brand_rack',
        'production_year',
        'equipment',
        'quota',
        'status',
        'approval',
        'photo',
        'is_active',
        'fixing'
    ];
    
       
    /**
     * Define relationship with rack history.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function histories()
    {
        return $this->hasMany(RackHistory::class, 'rack_id');
    }
    
    /**
     * Get the latest history record for this rack.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function latestHistory()
    {
        return $this->hasOne(RackHistory::class, 'rack_id')
                    ->latest('date_transfer');
    }
    
    /**
     * Define relationship with supplier.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    // public function supplier()
    // {
    //     return $this->belongsTo(Supplier::class, 'supplier_id');
    // }
    
    /**
     * Scope a query to get active racks.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
    
    /**
     * Scope a query to filter racks by status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
