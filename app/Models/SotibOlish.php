<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SotibOlish extends Model
{
    protected $table = 'sotib_olish';

    protected $fillable = [
        'supplier_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_amount',
    ];                                               

    public function taminotchi()
    {
        return $this->belongsTo(Taminotchi::class, 'supplier_id');
    }

    public function product()      
    {
        return $this->belongsTo(Tovar::class, 'product_id');
    }
}
