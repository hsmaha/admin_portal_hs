<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WalkinLead extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'mobile',
        'email',
        'qualification',
        'destination',
        'region',
        'user_id',
        'source_of_visit',
        'status',
        'added_by',
];
    public function province()
    {
        return $this->belongsTo(\App\Province::class,'region', 'id');
    // return $this->belongsTo(\App\Country::class, 'country_id', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(\App\Branch::class,'region', 'id');
    }
    
    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function target_enquiry()
    {
        return $this->hasOne(TargetEnquiry::class, 'enquiry_id');
    }

    public function university()
    {
        return $this->belongsTo(\App\University::class);
    }

    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }
  public function scopeApplyFilters($query, $filters)
{
    $user = auth()->user();
    $permissions = $user->getAllPermissions()->pluck('name')->toArray();

    if (in_array('branch_walkin_leads', $permissions) && !in_array('user_walkin_leads', $permissions)) {
        $query->where('region', $user->branch_id);
    } elseif (in_array('user_walkin_leads', $permissions)) {
        $query->where('user_id', $user->id);
    }
    $query->when(!empty($filters['start_date']), function ($query) use ($filters) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($filters['start_date'] ?? '')));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($filters['end_date'] ?? '')));
        });
    
    if (!empty($filters['search'])) {
        $query->where(function ($q) use ($filters) {
            $q->where('first_name', 'like', "%{$filters['search']}%")
              ->orWhere('last_name', 'like', "%{$filters['search']}%")
              ->orWhere('email', 'like', "%{$filters['search']}%")
              ->orWhere('mobile', 'like', "%{$filters['search']}%");
        });
    }

    return $query;
}
}
 