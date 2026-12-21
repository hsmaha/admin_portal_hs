<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'enquiry_id',
        'transaction_mode',
        'commission_mode',
        'commission',
        'bank_id',
        'tuition_fees_currency',
        'commission',
        'commission_after_tax',
        'commission_in_rupees',
        'commission_rupees_tax',
        'commission_in_rupees_after_tax',
        'payer_type',
        'user_id',
        'payer_details',
        'commission_tax_percent',
    ];

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function university()
    {
        return $this->belongsTo(University::class, 'university_id');
    }

    public function commission()
    {
        return $this->belongsTo(Commission::class, 'commission_id');
    }
    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function scopeApplyFilters($query, $request)
    {
        $query
       
            ->when($request->enquiry_id, function ($query, $enquiryId) {
                $query->where('enquiry_id', $enquiryId);
            })
            ->when($request->is_agent_commission, function ($query, $type) {
                $query->whereHas('enquiry', function ($query) use ($type) {
                    $query->where('is_agent_enquiry', 1);
                });
            })
            ->when($request->is_hs_commission, function ($query, $type) {
                $query->whereHas('enquiry', function ($query) use ($type) {
                    $query->where('is_agent_enquiry', 0);
                });
            })
            ->when($request->start_date, function ($query, $startDate) use ($request) {
                $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
                $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
            });
            
    }

    protected static function booted()
    {
        static::creating(function ($item) {
            $item->user_id = auth()->id();
        });
    }
}
