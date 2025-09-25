<?php

namespace App\Models\Master;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_departement';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'iddept';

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
        'iddept',
        'departement',
        'akronim',
        'update_date',
        'create_by',
        'create_date',
        'update_by',
    ];

    const CREATED_AT = 'create_date';
    const UPDATED_AT = 'update_date';

    /**
     * Get the users for the department.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'iddept', 'iddept');
    }

    /**
     * Get the positions for the department.
     */
    public function positions()
    {
        return $this->hasMany(Jabatan::class, 'iddept', 'iddept');
    }
}
