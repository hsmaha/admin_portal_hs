<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnnualBonus extends Model
{
    use HasFactory;
    protected $fillable = [
        'emp_id',
        'emp_name',
        'bonus',
        'created_at',
        'updated_at'
    ];
  

}
