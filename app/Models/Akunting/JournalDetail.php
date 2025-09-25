<?php

namespace App\Models\Akunting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalDetail extends Model
{
    use HasFactory;

    protected $table = 't_accounting_journal_details';
    protected $primaryKey = 'id';

    protected $fillable = [
        'journal_id', 'id_coa', 'description', 'debit', 'credit'
    ];
    
    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
    
    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'id_coa', 'id_coa');
    }
}
