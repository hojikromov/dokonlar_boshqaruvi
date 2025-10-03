<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MainOmbor extends Model
{
    protected $table = 'main_ombor';

    protected $fillable = [
        'product_id',
        'quantity',
    ];

    public function product()
    {
        return $this->belongsTo(Tovar::class, 'product_id');
    }
}              
                        