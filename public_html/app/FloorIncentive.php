<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloorIncentive extends Model
{
    use HasFactory;

    protected $fillable = [
        'inc_id',
        'enquiry_id',
        'payment_id',
        'incentive_claimed_on',
        'claimed_user_id',
        'claimed_user_name',
        'floor_inc_amount',
        'fl_inc_claimed_by_uid',
        'fl_inc_claimed_by_uname',
        'created_at',
        'updated_at'
    ];
    public function enquiry()
    {
        return $this->belongsTo(\App\Enquiry::class);
    }

    public function scopeApplyFilters($query, $request)
    {
        $query
        ->when($request->fl_inc_claimed_by_uid, function ($query, $userId) {
            $query->where('fl_inc_claimed_by_uid', $userId);
        });
    }
}
