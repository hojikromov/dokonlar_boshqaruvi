<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SotuvDetal extends Model
{
    protected $table = 'sotuv_detallar';

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',    
        'unit_price',
        'total_amount',     
    ];

    public function sotuv()
    {
        return $this->belongsTo(Sotuv::class, 'sale_id');
    }

    public function product()
    {
        return $this->belongsTo(Tovar::class, 'product_id');
    }
}
