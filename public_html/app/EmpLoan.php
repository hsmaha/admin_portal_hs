<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'emp_name',
        'loan_period',
        'loan_amount',
        'recovered_amount',
        'recovery_amount',
        'status',
        'created_at',
        'updated_at'
    ];
   
}
 