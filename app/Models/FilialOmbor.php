<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilialOmbor extends Model
{
    protected $table = 'filial_ombor';

    protected $fillable = [
        'branch_id',  
        'product_id',      
        'quantity',
    ];    
   
    public function filial()
    {
        return $this->belongsTo(Filial::class, 'branch_id');
    }        
    
    public function product()  
    {
        return $this->belongsTo(Tovar::class, 'product_id');
    }             
}        