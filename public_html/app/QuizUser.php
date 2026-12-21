<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizUser extends Model
{
    use HasFactory;
    protected $primaryKey = 'u_id'; 
    protected $fillable = [
     'full_name',
     'phone',
     'email',
     'nic',
     'city',
     'last_qualification',
     'institute',
     'instagram_handle',
     'created_at',
     'updated_at'
    ];
     public function responses()
    {
       return $this->hasMany(QuizResponse::class, 'user_id', 'u_id');
    }
}
