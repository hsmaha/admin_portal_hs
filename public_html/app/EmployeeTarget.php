<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class EmployeeTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'body',
        'deadline',
        'status',
        'progress',
        'created_at',
        'updated_at'
    ];
    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }
}