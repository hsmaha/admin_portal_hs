<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingPaymentsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount', 'total_amount', 'date_range', 'description', 'user_id', 'bank_id', 'title','card_holder_name','card_last_digits'
    ];

    public function bank()
    {
        return $this->belongsTo(\App\Bank::class);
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
      
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        });
     
    }


    public static function boot(){

        parent::boot();

        static::creating(function($item){
            $item->user_id = auth()->id();
        });
    }
}
