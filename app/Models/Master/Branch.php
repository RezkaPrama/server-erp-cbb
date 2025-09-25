<?php

namespace App\Models\Master;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_branch';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id_branch';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'id_parent',
        'address',
        'latitude',
        'longitude',
        'status',
        'code',
        'id_divisi',
        'phone',
        'email',
        'regional',
    ];

    /**
     * Get the users for the branch.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'branch_id', 'id_branch');
    }
}
