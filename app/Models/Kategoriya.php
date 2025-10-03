<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategoriya extends Model
{
    protected $table = 'kategoriyalar';

    protected $fillable = ['name'];
        
    public function tovarlar()
    {
        return $this->hasMany(Tovar::class, 'category_id');
    }
}  
           