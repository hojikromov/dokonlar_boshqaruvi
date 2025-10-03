<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filial extends Model
{
    protected $table = 'filiallar';

    protected $fillable = [
        'name',
        'address',   
    ];
 
    public function users()
    {
        return $this->hasMany(User::class, 'branch_id');
    }   
}    
                         