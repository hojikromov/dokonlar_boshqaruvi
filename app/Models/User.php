<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{

    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'username',
        'password', 
        'role',
        'oylik_maosh',
        'branch_id',
    ];
   
    protected $hidden = ['password'];

    public function filial()
    {   
        return $this->belongsTo(Filial::class, 'branch_id');
    }
}    
                