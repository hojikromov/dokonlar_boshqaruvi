<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TovarOtkazma extends Model
{
    protected $table = 'tovar_otkazma';

    protected $fillable = [
        'branch_id',
        'product_id',       
        'quantity',
        'unit_price',
        'total_amount', 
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
