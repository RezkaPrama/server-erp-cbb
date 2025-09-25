<?php

namespace App\Models\Master;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_jabatan';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'idjab';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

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
        'idjab',
        'iddept',
        'jabatan',
        'update_date',
        'create_by',
        'create_date',
        'update_by',
    ];

    /**
     * Get the users for the position.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'idjab', 'idjab');
    }

    /**
     * Get the department that the position belongs to.
     */
    public function department()
    {
        return $this->belongsTo(Departement::class, 'iddept', 'iddept');
    }
}
