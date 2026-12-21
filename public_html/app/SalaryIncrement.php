<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryIncrement extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'effective_month',
        'previous_salary',
        'new_salary',
        'increment_amount',
        'increment_percent',
        'previous_monthly_tax',
        'new_monthly_tax',
        'previous_annual_tax',
        'new_annual_tax',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'previous_salary' => 'float',
        'new_salary' => 'float',
        'increment_amount' => 'float',
        'increment_percent' => 'float',
        'previous_monthly_tax' => 'float',
        'new_monthly_tax' => 'float',
        'previous_annual_tax' => 'float',
        'new_annual_tax' => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(HsEmployee::class, 'emp_id', 'emp_id');
    }
}
