<?php

namespace App\Models\Akunting;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    use HasFactory;

    protected $table = 't_accounting_journals';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'journal_number', 'date', 'description', 
        'reference', 'status', 'created_by', 'posted_at', 'updated_at'
    ];
    
    protected $dates = ['date'];
    
    public function details()
    {
        return $this->hasMany(JournalDetail::class);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    
    public function getTotalDebitAttribute()
    {
        return $this->details->sum('debit');
    }
    
    public function getTotalCreditAttribute()
    {
        return $this->details->sum('credit');
    }
}
