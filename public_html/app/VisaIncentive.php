<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VisaIncentive extends Model
{
    use HasFactory;
    protected $fillable = [
        'amount',
        'purpose',
        'enquiry_id',
        'user_id',
        'country_id',
        'incentive_month_year',
        'image',
        'status',
        'reason',
        'refund_status',
        
    ];
    public function enquiry()
    {
        return $this->belongsTo(\App\Enquiry::class);
    }
    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

    public function payment()
    {
        return $this->belongsTo(\App\Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }
   

    public function scopeApplyFilters($query, $request)
    {
        $query
        ->when($request->emp_id, function ($query, $userId) {
            $query->where('user_id', $userId);
        });
    } 
}