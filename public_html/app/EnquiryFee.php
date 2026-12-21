<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EnquiryFee extends Model
{
    //
    protected $fillable = ['amount','date','enquiry_id','purpose'];

    public function enquiry()
    {
        return $this->belongsTo(\App\Enquiry::class);
    }

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function getDateAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function scopeRangeDate($query,$request)
    {
        return $query
        ->whereDate('created_at', '>=', date('Y-m-d', strtotime($request->start_date)))
        ->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
    }

}
