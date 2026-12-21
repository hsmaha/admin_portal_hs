<?php
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StdRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_id',
        'emp_name',
        'amount',
        'incentive_date',
        'std_id',
        'std_name',
        'inc_id',
        'audit_date',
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
        ->when($request->emp_id, function ($query, $userId) {
            $query->where('emp_id', $userId);
        });
    }
}
 