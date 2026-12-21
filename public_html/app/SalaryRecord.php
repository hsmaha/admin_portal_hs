<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryRecord extends Model
{
    use HasFactory;

    protected $primaryKey = 'rec_id';

    protected $fillable = [
      
        'u_id',
        'salary_month',
        'uname',
        'uemail',
        'udesig',
        'bank_acc',
        'bank_name',
        'month_days',
        'present_days',
        'lates',
        'half_days',
        'pay_days',
        'sal_status',
        'leaves_taken',
        'leaves_allow',
        'extra_leave',
        'balance_leave',
        'basic_sal',
        'med_allownce',
        'spec_allownce',
        'incent',
        'comm',
        'annual_bonus',
        'misc',
        'income_tax',
        'annual_tax',
        'tax_ytd',
        'loan_Recov',
        'late_arriv',
        'leaves_deduc',
        'regis_refund',
        'gros_sal',
        'total_earn',
        'total_deduc',
        'loan_period',
        'loan_amount',
        'loan_recovered',
        'balance_loan',
        'net_sal', 
        'created_at',
        'updated_at',
    ];
}
