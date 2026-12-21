<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incentive extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'enquiry_id',
        'adjust_desc',
        'adjust_status',
        'adj_amt',
        'status',
        'country_id',
        'payment_id',
        'purpose',
        'amount',
        'image',
        'type',
        'incentive_month_year',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'status' => 'boolean'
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

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    
    public function scopeApplyFilters($query, $request)
    {
        $query
        ->when($request->user_id, function ($query, $userId) {
            $query->where('user_id', $userId);
        })
        ->when($request->type, function ($query, $type) {
            $query->where('type', $type);
        })
       
        ->when($request->country_id, function ($query, $countryId) {
            $query->where('country_id', $countryId);
        })
        ->when($request->refund_status, function ($query, $refundStatus) {
            $query->where('refund_status', $refundStatus);
        })
        // only target leads
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        });
     
    }

}
