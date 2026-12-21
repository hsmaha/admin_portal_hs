<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'enq_id',
        'tuition_fee',
        'com_on_fee',
        'currency',
        'com_due_on_fee',
        'rate',
        'pending_dues',
        'created_at',
        'updated_at'
    ];
}