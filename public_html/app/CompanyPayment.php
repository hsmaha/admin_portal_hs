<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CompanyPayment extends Model
{
    protected $fillable = [
        'com_id',
        'enq_id',
        'rate_today',
        'pay_rupees',
        'installment',
        'paid_tuition_fee',
        'currency'	
    ];
}