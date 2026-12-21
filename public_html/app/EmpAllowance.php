<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpAllowance extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'emp_name',
        'allowance',
        'allow_type',
        'created_at',
        'updated_at'
    ];
}
