<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Enquiry extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'country', 'mobile_number', 'email', 'process_status', 'social_source',
        'last_qualification', 'study_sponsor', 'year_completion', 'source_of_visit', 'province_id','branch_id',
        'is_done_ielts', 'study_destination', 'total_fees','waveoff','discount','reason','token', 'user_id', 'target_status', 'visa_status','enrollment_number','reference_number','payment_date','swift_copy','target_update','visa_date','status','councelor_commission', 'visa_copy','commission_amount',
        'address', 'university_id','other_university', 'intake', 'program', 'program_study', 'is_agent_enquiry', 'pathway', 'country_id', 'student_id','pasport_number','date_of_birth','agent_details','agent_id','counselling_mode',
        'event_id'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    public $casts = [
        'total_fees' => 'decimal:2', 
        'remaining_fees' => 'decimal:2', 
        'total_collected_fees' => 'decimal:2', 
        'is_agent_enquiry' => 'boolean',
        'is_payment_cleared' => 'boolean',
        'is_payment_waived' => 'boolean'
    ];

    protected $appends = ['name'];
    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function getRemainingFeesAttribute()
    {
        // $totalFeesCollected = 0;
        // foreach ($this->payments as $fees) {
        //     $totalFeesCollected += $fees->amount;
        // }
        // $totalReamaining = $this->total_fees - $totalFeesCollected;
        // if ($totalReamaining == 0) {
        //     return 0;
        // }

        // return round($totalReamaining, 2);

        if ($this->payments_sum_amount) {
            $remainingAmount =  $this->total_fees - $this->payments_sum_amount;
            if($remainingAmount == 0){
              return 0;
             }else{
                if($this->waveoff != ""){
                    return 0;
      
                }else if($this->discount != ""){
              return $remainingAmount - $this->discount;

                }else{
                    return $remainingAmount;
                }
            }
          }
    }

    public function getTotalCollectedFeesAttribute()
    {
        $totalFeesCollected = 0;
        foreach ($this->payments as $fees) {
            $totalFeesCollected += round($fees->amount, 2);
        }

        return round($totalFeesCollected, 2);
    }

    public function getDuesStatusAttribute()
    {
      if($this->is_payment_cleared){
        return 'Payment Cleared';
      }elseif($this->is_payment_waived){
        return 'Payment Waived';
      }elseif($this->waveoff){
        return 'Payment Cleared';
      }else{
        if ($this->payments_sum_amount) {
            $remainingAmount =  $this->total_fees - $this->payments_sum_amount;
            if($remainingAmount == 0){
              return 'Payment Cleared';
            }else{
              return $remainingAmount;
            }
          }  else {
            return 'No Payment';
          }
      }
    }

    public function getPaymentClearStatusAttribute()
    {
   
        if ($this->payments_sum_amount) {
            $remainingAmount =  $this->total_fees - $this->payments_sum_amount;
            if($remainingAmount == 0){
              return true;
            }else{
              return false;
            }
          }
      }

    public function event()
    {
        return $this->belongsTo(\App\Event::class);
    }

    public function province()
    {
        return $this->belongsTo(\App\Province::class);
    }
    public function branch()
    {
        return $this->belongsTo(\App\Branch::class);
    }
    public function qrcode()
    {
        return $this->belongsTo(\App\QRCode::class);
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

    public function remarks()
    {
        return $this->hasMany(\App\EnquiryRemark::class, 'enquiry_id');
    }

    public function payments()
    {
        return $this->hasMany(\App\Payment::class, 'enquiry_id');
    }

    public function creditCardLogs()
    {
        return $this->hasMany(\App\CreditCardLog::class, 'enquiry_id');
    }

    public function activities()
    {
        return $this->hasMany(\App\EnquiryActivityLog::class, 'enquiry_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'enquiry_id');
    }
    public function scopeVisaStatus($query, $status)
    {
        if ($status == 'all') {
            return $query
            ->where('visa_status', '!=', 'Visa Grant')
            ->where('visa_status', '!=', 'Visa Reject');
        } else {
            return $query->where('visa_status', $status);
        }
    }

    public function scopeLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Get all of the comments for the Enquiry.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function latestApplication()
    {
        return $this->hasOne(\App\Application::class);
    }

    public function scopeApplyFilters($query, Request $request)
    {
        $user = auth()->user();
        $intakeMonth = false;
        $isCounselor = $user->hasRole('Counselor');
        $operationManager = $user->hasRole('Operations Manager');
        $eventId = $request->event_id;
        if ($request->filled('intake_month')) {
            $intakeMonth = true;
        }

if ($request->filled('grant_permission')) {
    switch ($request->grant_permission) {
        case 'branch_leads_view':
            if ($request->filled('branch')) {
                $branches = str_contains($request->branch, ',')
                    ? explode(',', $request->branch)
                    : [$request->branch];

                $query->whereIn('branch_id', $branches)
                ->whereDate('created_at', '>', '2022-01-01');
            }
            break;

        case 'user_leads_view':
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            } else {
                $query->where('user_id', auth()->id());
            }
            break;

        case 'grand_leads_view':
            // No restriction needed
            break;

        // Add more permissions as needed
    }
}
        $query->when($request->search, function ($query, $search)  {
            $query->search($search);
        })
        // ->when($isCounselor, function ($query, $role) use ($user) {
        //     $query->where('user_id', $user->id);
        // })
        // ->when($request->grant_permission, function ($query, $grant_permission) use ($request){
        //     if($grant_permission === "branch_leads_view"){

        //     if (str_contains($request->branch, ',', )) {
        //         $branches = explode(',', $request->branch);
        //     } else {
        //         $branches = [$request->branch];
        //     }

        //     $query->where(function ($query) use ($branches) {
        //         $query->whereIn('branch_id', $branches)
        //    })
        //                ->where('created_at', '>', '2022-01-01');
        //     ->orWhere('user_id', $request->user_id);
        // }

        //     // $query->whereIn('province_id', $regions)->orWhere('user_id',$request->user_id);
        // })
        ->when($request->region, function ($query, $region) {
            if (str_contains($region, ',', )) {
                $regions = explode(',', $region);
            } else {
                $regions = [$region];
            }
            if($region == 11){
                $query->where('branch_id', 4);
            }else if($region == 12)
            {
                $query->where ('branch_id', 3);
            }else{
                $query->whereIn('province_id', $regions);
            }
           

        })
        ->when($request->location, function ($query, $location) {
            $query->location($location);
        })
        ->when($request->event_id, function ($query, $eventId) {
            $query->with('event')->where('event_id', $eventId);
        })
        ->when($request->type, function ($query, $type) {
            $query->where('type', $type);
        })
        ->when($request->program, function ($query, $program) {
            $query->where('program', $program);
        })
        ->when($request->pathway, function ($query, $pathway) {
            $query->where('pathway', $pathway);
        })
        ->when($request->country_id, function ($query, $countryId) {
            $query->where('country_id', $countryId);
        })
        ->when($request->university, function ($query, $universityId) {
            $query->where('university_id', $universityId);
        })
        ->when($request->social_source, function ($query, $social_source) {
            if ($social_source == 'Website') {
                $query->whereNull('social_source');
            } else {
                $query->where('social_source', $social_source);
            }
        })
        ->when($request->user_id, function ($query, $userId) {
            $query->where('user_id', $userId);
        })
        // only target leads
        ->when($request->is_target_leads, function ($query, $userId) {
            $query
                ->where('target_status', '!=', 'Withdraw')
                ->where('target_status', '!=', 'Visit Visa')
                ->where('target_status', '!=', 'Deferred');
        })

        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        })
        ->when($request->start_ttdate, function ($query, $startDate) use ($request){
            $query->whereDate('payment_date', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('payment_date', '<=', date('Y-m-d', strtotime($request->end_ttdate)));
        })
        ->when($request->lead_status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->when($request->target_status, function ($query, $targetStatus) {
            $query->where('target_status', $targetStatus);
        })
        ->when($request->visa_status, function ($query, $visaStatus) {
            $query->with('university:id,title')->visaStatus($visaStatus);
        })
        ->when($request->process_status, function ($query, $status) {
            if(is_array($status)){
                $query->whereIn('process_status', $status);
            }else{
                $query->where('process_status', $status);
            } 
        })
       ->when($request->target_id, function ($query, $targetId) {
           $query->whereHas('target_enquiry', function ($query) use ($targetId) {
               $query->where('target_id', $targetId);
           });
       })
       ->when($request->counselor_status, function ($query, $status) {
            $query->counselorAssignedStatus($status);
        })
        ->when($intakeMonth, function ($query, $intakeMonthStatus) use ($request) {
            $intakeMonth = $request->intake_month;
            $query->whereHas('target_enquiry', function ($query) use ($intakeMonth) {
                $query->where('intake_month', $intakeMonth);
            });
        })
       ->when($request->intake_year, function ($query, $intakeYear) {
           $query->whereHas('target_enquiry', function ($query) use ($intakeYear) {
               $query->where('intake_year', $intakeYear);
           });
       })->when($request->updated_start_date, function ($query, $startDate) use ($request) {
           $query->whereHas('activities', function ($query) use ($request) {
               $query->whereDate('date', '>=', date('Y-m-d', strtotime($request->updated_start_date)));
               $query->whereDate('date', '<=', date('Y-m-d', strtotime($request->updated_end_date)));
           });
       });

       return $query;
    }

    public function scopeSearch($query, $search)
{
    $query->where(function ($q) use ($search) {

        // Map region IDs to region names
        $regionMap = [
            '1' => 'Islamabad',
            '2' => 'Lahore',
            '3' => 'DHA Karachi',
            '4' => 'Gulshan Karachi',
        ];

        // Try to detect region ID if search term matches region name
        $regionId = null;
        foreach ($regionMap as $id => $name) {
            if (stripos($name, $search) !== false) {
                $regionId = $id;
                break;
            }
        }

        $q->where('id', 'like', "%{$search}%")
          ->orWhere('first_name', 'like', "%{$search}%")
          ->orWhere('last_name', 'like', "%{$search}%")
          ->orWhere(\DB::raw("concat(first_name, ' ', last_name)"), 'like', "%{$search}%")
          ->orWhere('email', 'like', "%{$search}%")
          ->orWhere('mobile_number', 'like', "%{$search}%")
          ->orWhere('status', 'like', "%{$search}%")
          ->orWhere('source_of_visit', 'like', "%{$search}%")
          ->orWhere('social_source', 'like', "%{$search}%");

        // Add region match
        if ($regionId) {
            $q->orWhere('branch_id', $regionId);
        }
    });

    return $query;
}

    //  public function scopeSearch($query, $search){
    //     // $query->where(\DB::raw("concat(first_name, ' ', last_name)"), 'LIKE', "%".$search."%")
    //     // ->orWhere('id', 'like', '%'.$search.'%');
    //    $query->where(function ($q) use ($search) {
    //         $q->where('id', 'like', "%{$search}%")
    //           ->orWhere('first_name', 'like', "%{$search}%")
    //           ->orWhere('last_name', 'like', "%{$search}%")
    //           ->orWhere(\DB::raw("concat(first_name, ' ', last_name)"), 'like', "%{$search}%")
    //           ->orWhere('email', 'like', "%{$search}%")
    //           ->orWhere('mobile_number', 'like', "%{$search}%")
    //           ->orWhere('status','like', "%{$search}%")
    //           ->orWhere('source_of_visit',"%{$search}")
    //           ->orWhere('social_source',"%{$search}");
    //         //   dd($query->toSql(), $query->getBindings());

    //     });
    //     return $query;
    // }

    public function scopeCounselorAssignedStatus($query, $status)
    {
        if($status == 'assigned'){
            // $query->where
            $query->where('user_id', '!=', 0);
            $query->orWhereNotNull('user_id');
        }
        if($status == 'unassigned'){
            $query->where('user_id', '==', 0);
            $query->orWhereNull('user_id');
        }
    }

    public function scopeUserRoleCondition($query)
    {
        $user = auth()->user();
        $role = $user->load('roles');
        $roleName = $role->roles->first()->name;
        $query->when(in_array($roleName, ['SubAdmin', 'Branch Manager']), function ($query) {
            $query->where('province_id', auth()->user()->province_id);
        })
       ->when(in_array($roleName, ['Counselor']), function ($query) {
           $query->where('user_id', auth()->id());
       });
    }

    public function scopeTargetFilterLeads($query, $targetId)
    {
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getMobileNumberAttribute($value)
    {
        $countryCode = '92';
        $mobile = '';
        if (\Str::startsWith($value, '+')) {
            $mobile = $countryCode.substr($value, 3);
        } elseif (\Str::startsWith($value, '92')) {
            $mobile = $countryCode.substr($value, 2);
        } elseif (\Str::startsWith($value, '0')) {
            $mobile = $countryCode.substr($value, 1);
        }else{
            $mobile = $countryCode.$value;
        }

        return $mobile;
    }

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($item) {
            $item->activities()->delete();
            $item->target_enquiry()->delete();
            $item->remarks()->delete();
            $item->payments()->delete();
            $item->creditCardLogs()->delete();
        });
    }
}
