<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MiscAllowance extends Model
{
    use HasFactory;
    protected $fillable = [
        'emp_id',
        'emp_name',
        'amount',
        'description',
        'attachment',
        'created_at',
        'updated_at'
    ];
  

}
