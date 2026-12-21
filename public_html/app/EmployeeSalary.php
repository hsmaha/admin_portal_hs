<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalary extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'basic_salary',
        'income_tax_deduction',
        'annual_tax',
        'created_at',
        'updated_at'
    ];
    public function user()
    {
        return $this->belongsTo(\App\HsEmployee::class, 'emp_id', 'emp_id');
    }
}
 