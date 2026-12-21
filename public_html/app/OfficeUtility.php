<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeUtility extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount', 'date', 'utility_id', 'province_id', 'payment_mode',
        'bank_id',
    ];
    
    public function utility()
    {
        return $this->belongsTo(\App\Utility::class);
    }
    public function province()
    {
        return $this->belongsTo(\App\Province::class);
    }

    public function bank()
    {
        return $this->belongsTo(\App\Bank::class);
    }

    public function getDateAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function scopeApplyFilters($query, $request)
    {
        $query
        ->when($request->bank_id, function ($query, $bankId) {
            $query->where('bank_id', $bankId);
        })
        ->when($request->payment_mode, function ($query, $payment_mode) {
            $query->where('payment_mode', $payment_mode);
        })
      
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        });
     
    }
}
