<?php
namespace App;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CounselorWhatsappLead extends Model
{
    use HasFactory;

    protected $primaryKey = 'wl_id';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile_number',
        'last_qualification',
        'study_destination',
        'user_id',
        'province_id',
        'branch_id',
        'social_source',
        'type',
        'descrp'
    ];
    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }
     public function province()
    {
        return $this->belongsTo(\App\Province::class);
    }
    public function branch()
    {
        return $this->belongsTo(\App\Branch::class);
    }
    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function scopeApplyFilters($query, Request $request)
    {
        $query->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('wl_id', 'LIKE', "%{$search}%")
                  ->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%")
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('mobile_number', 'LIKE', "%{$search}%")
                        ->orWhere('last_qualification', 'LIKE', "%{$search}%")
                        ->orWhere('study_destination', 'LIKE', "%{$search}%");
            });
        })
         ->when($request->region, function ($query, $region) {
            $query->where('branch_id', $region);
        })
         ->when($request->user_id, function ($query, $user_id) {
            $groupMap = [
                14 => [14, 71, 72],
                23 => [23, 49, 73, 82],
                18 => [18, 43, 74],
                75 => [75, 51, 61, 65, 70],
            ];
            $ids = $groupMap[(int) $user_id] ?? [$user_id];
            $query->whereIn('user_id', $ids);
        })
        ->when($request->study_destination, function ($query, $study_destination) {
            $query->where('study_destination', $study_destination);
        })
        ->when($request->leadtype, function ($query, $leadtype) {
            $query->where('type', $leadtype);
        })
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        });
        // $query->when($request->search, function ($query, $search)  {
        //     $query->search($search);
        // });

    }
    public function getNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}