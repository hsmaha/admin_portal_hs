<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HsReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_cat',
        'cheque_no',
        'region',
        'head_name',
        'debited',
        'credited',
        'description',
        'posting_date',
        'attachment',
        'created_at',
        'updated_at'
    ];
    public function branch()
    {
        return $this->belongsTo(\App\Branch::class, 'region', 'id');
    }
    public function scopeApplyFilters($query, $request)
    {
        // Apply filters based on request parameters
      
		if ($request->has('head_name')) {
            $query->where('head_name', $request->input('head_name'));
        }
        $query->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        })
        ->when($request->poststart_date, function ($query, $startDate) use ($request) {
            $query->whereDate('posting_date', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('posting_date', '<=', date('Y-m-d', strtotime($request->postend_date)));
        })
        ->when($request->type, function ($query, $type) use ($request) {
            if ($request->input('type') === "Debit") {
                $query->whereNotNull('debited')->where('debited', '!=', "");
            }else if($request->input('type') === "Credit"){
                $query->whereNotNull('credited')->where('credited', '!=', "");
            }
        })
        ->when($request->bank_cat, function ($query, $cat) use ($request) {
            $query->where('bank_cat', $request->input('bank_cat'));
        })
        ->when($request->region, function ($query, $cat) use ($request) {
            $query->where('region', $request->input('region'));
        });
        return $query;
            
    }
}
 