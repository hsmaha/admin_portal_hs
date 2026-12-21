<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    protected $fillable = [
        'amount', 
        'date', 
        'enquiry_id', 
        'purpose', 
        'payment_mode', 
        'user_id',
        'description',
        'bank_id',
        'country_id',
        'installment',
        "university_cat",
        "uni_cat_paymode",
        'consent_confirm'
    ];

    protected $dates = ['date'];

    public function enquiry()
    {
        return $this->belongsTo(\App\Enquiry::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function bank()
    {
        return $this->belongsTo(\App\Bank::class);
    }

    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function getDateAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function scopepaymentMode($query, $paymentMode)
    {
        return $query->when($paymentMode, function ($when_query, $paymentMode) {
            $when_query->where('payment_mode', $paymentMode);
        });
    }

    public function scopeApplyFilter($query, $request)
    {
        $user = auth()->user();

    $hasUserView = $user->hasPermissionTo('user_payments_view');
    $hasBranchView = $user->hasPermissionTo('branch_payments_view');
    $hasGrandView = $user->hasPermissionTo('grand_payments_view');

    return $query
        ->when(!$hasUserView && !$hasBranchView && !$hasGrandView, function ($query) {
            // Deny everything by adding a condition that's always false
            $query->whereRaw('1 = 0');
        })
        ->paymentMode($request->payment_mode)
        ->when($request->user_id, function ($query, $userId) {
            $query->whereHas('enquiry', function ($query2) use ($userId) {
                $query2->where('user_id', $userId);
            });
        })
        ->when($hasUserView && !$hasBranchView && !$hasGrandView, function ($query) use ($user) {
            $query->whereHas('enquiry', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        })
        ->when($hasBranchView && !$hasGrandView, function ($query) use ($user, $request) {
            $regions = $user->branch_id;
            $query->whereHas('enquiry', function ($q) use ($regions) {
                $q->where('branch_id', $regions);
            });
        })
        ->when($request->start_date, function ($query) use ($request) {
            $query->rangeDate($request);
        });
        // $user = auth()->user();
        // $isCounselor = $user->hasRole('Counselor');
        // return $query->paymentMode($request->payment_mode)
        //     ->when($request->user_id, function ($query, $userId) {
        //         $query->whereHas('enquiry', function ($query2) use ($userId) {
        //             $query2->where('user_id', $userId);
        //         });
        //     })
        //     ->when($isCounselor, function ($query, $role) use ($user) {
        //         $query->whereHas('enquiry', function ($query2) use ($user) {
        //             $query2->where('user_id', $user->id);
        //         });
        //     })
        //     ->when($request->region, function ($query, $region) {
        //         if (str_contains($region, ',', )) {
        //             $regions = explode(',', $region);
        //         } else {
        //             $regions = [$region];
        //         }
        //         $query->whereHas('enquiry', function ($query2) use ($regions) {
        //             $query2->whereIn('province_id', $regions);
        //         });
        //     })
        //     ->when($request->start_date, function ($query) use ($request) {
        //         $query->rangeDate($request);
        //     });
    }

    public function scopeRangeDate($query, $request)
    {
        return $query
            ->whereDate('created_at', '>=', date('Y-m-d', strtotime($request->start_date)))
            ->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
    }
    public function scopeCurrentMonthTotal($query)
    {
        return $query->whereYear('created_at', date('Y')) 
                     ->whereMonth('created_at', date('m'))
                     ->sum('amount');
    }
}
