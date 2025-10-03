<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taminotchi extends Model
{
    protected $table = 'taminotchilar';

    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    public function tovarlar()        
    {
        return $this->hasMany(Tovar::class, 'supplier_id');
    }                            
}   
                 