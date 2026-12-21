<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Application extends Model
{
    protected $fillable = ['external_uni_id', 'enquiry_id', 'university_id', 'country_id',
        'counselor_id', 'date', 'pathways', 'operation_manager_id', 'program', 'intake', 'status',
        'program_study', 'piority', 'agent_details', 'province_id', 'user_id',
    ];

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }
    

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

    public function university()
    {
        return $this->belongsTo(University::class, 'university_id');
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function operation()
    {
        return $this->belongsTo(User::class, 'operation_manager_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function province()
    {
        return $this->belongsTo(\App\Province::class);
    }

    public function scopeUserRoleCondition($query)
    {
        $user = auth()->user();
        $role = $user->load('roles');
        $roleName = $role->roles->first()->name;
        $query->when(in_array($roleName, ['Operations Manager', 'Senior Operations Manager','Branch Manager']), function ($query) {
            $query->where('province_id', auth()->user()->province_id);
        })
       ->when(in_array($roleName, ['Counselor']), function ($query) {
        //    $query->where('counselor_id', auth()->id());
       });
    }
    public function scopeSearch($query, $term)
                {
                    $term = trim($term);

                    return $query->where(function ($q) use ($term) {
                        $q->orWhereHas('enquiry', function ($student) use ($term) {
                            $student->where('id', 'LIKE', "%{$term}%")
                                    ->orWhere('first_name', 'LIKE', "%{$term}%")
                                    ->orWhere('last_name', 'LIKE', "%{$term}%")
                                    ->orWhere('email', 'LIKE', "%{$term}%")
                                     ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$term}%");
                        })
                        ->orWhereHas('university', function ($uni) use ($term) {
                            $uni->where('title', 'LIKE', "%{$term}%");
                        });
                    });
                }
    public function scopeApplyFilters($query, Request $request)
    {
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }
        $query->when($request->branch, function ($query, $branchId) {
            $query->whereHas('enquiry', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        })
        ->when($request->logged_user_id, function ($query, $counselorId) {
            $query->where('user_id', $counselorId);
        })
        ->when($request->counselor_id, function ($query, $counselorId) {
            $query->whereHas('enquiry', function($query) use ($counselorId){
                $query->where('user_id', $counselorId);
            });
        })
        ->when($request->agent_id, function ($query, $agentId) {
            $query->whereHas('enquiry', function ($query) use ($agentId) {
                $query->where('agent_id', $agentId);
            });
        })
        ->when($request->country_id, function ($query, $countryId) {
            $query->where('country_id', $countryId);
        })
        ->when($request->university_id, function ($query, $universityId) {
            $query->where('university_id', $universityId);
        })
        ->when($request->operation_manager_id, function ($query, $operationId) {
            $query->where('operation_manager_id', $operationId);
        })
        ->when($request->program, function ($query, $program) {
            $query->where('program', $program);
        })
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        })
        ->when($request->enquiry_id, function ($query, $enquiryId) {
            $query->where('enquiry_id', $enquiryId);
        })
        ->when($request->pathways, function ($query, $pathways) {
            $query->where('pathways', $pathways);
        })
        ->when($request->piority, function ($query, $piority) {
            $query->where('piority', $piority);
        })
        ->when($request->intake, function ($query, $intake) {
            $query->where('intake', $intake);
        })
        ->when($request->region, function ($query, $region) {
            if (str_contains($region, ',', )) {
                $regions = explode(',', $region);
            } else {
                $regions = [$region];
            }
            $query->whereIn('province_id', $regions);
        });
    }
    
    // Example of applying status or other filters first
    
    // ✅ Add search logic
   //  if ($request->filled('search')) {
   //      $searchTerm = $request->input('search');
   //      $query->where(function ($q) use ($searchTerm) {
   //          $q->where('id', $searchTerm)
   //          ->orWhereHas('enquiry', function ($subQ) use ($searchTerm) {
   //              $subQ->where('first_name', 'LIKE', "%{$searchTerm}%")
   //              ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
   //              ->orWhere('email', 'LIKE', "%{$searchTerm}%")
   //              ->orWhere('mobile_number', 'LIKE', "%{$searchTerm}%");
   //             });
   //         });
   //     }
                    
               

}
