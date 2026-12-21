<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'salary_month',
        'date',
        'basic_salary',
        'extra_duty',
        'incentive',
        'late_deduction',
        'less_deduction',
        'additional_amount',
        'commission',
        'gross_payable',
        'income_tax_deduction',
        'total_amount',
    ];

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
            ->when($request->user_id, function ($query, $userId) {
                $query->where('user_id', $userId);
            })
            ->when($request->start_date, function ($query, $startDate) use ($request) {
                $query->rangeDate($request);
            });
    }

    /**
     * Get the user that owns the SalaryInvoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeRangeDate($query, $request)
    {
        return $query
            ->whereDate('created_at', '>=', date('Y-m-d', strtotime($request->start_date)))
            ->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
    }
}
