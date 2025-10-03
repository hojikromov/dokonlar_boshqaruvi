<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sotuv extends Model
{
    protected $table = 'sotuvlar';

    protected $fillable = [
        'branch_id',
        'user_id',
        'total_amount',
    ];

    public function filial()
    {
        return $this->belongsTo(Filial::class, 'branch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
   
    public function detallar()
    {
        return $this->hasMany(SotuvDetal::class, 'sale_id');
    }
}
 