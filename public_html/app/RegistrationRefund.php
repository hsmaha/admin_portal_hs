<?php
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'emp_name',
        'total_refund',
        'type',	
        'refund_amount',
        'refund_balance',
        'created_at',
        'updated_at'
    ];
}
