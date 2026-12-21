<?php
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incentive_Approve extends Model
{
    use HasFactory;
    protected $fillable = [
        'inc_id',
        'std_id',	
        'std_name',
        'booking_amt',
        'total_amt_recv',
        'country',
        'uid',
        'inc_amt',
        'inc_month_year',
        'createdat',
        'payment_mode',
        'bank',
        'created_at',
        'updated_at',
        'adj_amount',
'purpose',
        'reason',
    ];
}