<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    //

    protected $fillable = ['title', 'start_month', 'end_month','province_id','user_target','status','dashboard_active','year'];

    // cast
    protected $casts = [
        // 'start_month' => 'date:Y-m-d',
        // 'end_month' => 'date:Y-m-d',
        'status' => 'boolean',
        'dashboard_active' => 'boolean',
    ];
    

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

     /**
     * The enquiries that has the target.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function enquiries()
    {
        return $this->belongsToMany(Enquiry::class, 'targets_enquiries', 'target_id', 'enquiry_id');
    }

    public function target_enquiries()
    {
        return $this->hasMany(TargetEnquiry::class, 'target_id');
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
  
}
