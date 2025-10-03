<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tovar extends Model
{
    protected $table = 'tovarlar';

    protected $fillable = [
        'name',
        'category_id',
        'supplier_id',
        'buy_price',
        'sell_price',           
    ];    

    public function kategoriya()
    {   
        return $this->belongsTo(Kategoriya::class, 'category_id');
    }
     
    public function taminotchi()
    {
        return $this->belongsTo(Taminotchi::class, 'supplier_id');
    }
}
  