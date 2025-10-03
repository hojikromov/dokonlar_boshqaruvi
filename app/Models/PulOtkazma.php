<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PulOtkazma extends Model
{
    protected $table = 'pul_otkazma';

    protected $fillable = [
        'type',
        'branch_id',
        'supplier_id',
        'amount',  
        'description',
    ];

    public function filial()
    {
        return $this->belongsTo(Filial::class, 'branch_id');
    }

    public function taminotchi()
    {
        return $this->belongsTo(Taminotchi::class, 'supplier_id');
    }
}
   