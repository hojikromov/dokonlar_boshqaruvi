<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OylikTolov extends Model
{
    protected $table = 'oylik_tolovlar';

    protected $fillable = [
        'user_id',
        'branch_id',
        'amount',      
        'description',         
    ];       

    public function user()   
    {
        return $this->belongsTo(User::class, 'user_id');
    }                         
    
    public function filial()              
    {    
        return $this->belongsTo(Filial::class, 'branch_id');
    }        
}
         