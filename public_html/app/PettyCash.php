<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCash extends Model
{
    use HasFactory;

    protected $fillable = ['amount', 'date','purpose','user_id', 'province_id','img'];

    // public function getDateAttribute($value)
    // {
    //     return date('M jS, Y', strtotime($value));
    // }

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function scopeApplyFilters($query, $request)
    {
        $query
        ->when($request->province_id, function($query, $provinceId){
            $query->where('province_id', $provinceId);
        })
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('date', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('date', '<=', date('Y-m-d', strtotime($request->end_date)));
        });
    }
}
