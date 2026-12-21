<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssetAssignment extends Model
{
    protected $fillable = [
        'asset_id',
        'hs_employee_id',
        'employee_name',
        'employee_email',
        'designation',
        'department',
        'branch',
        'assigned_date',
        'expected_return_date',
        'returned_at',
        'accessories_issued',
        'accessories_returned',
        'missing_accessories',
        'returned_condition',
        'remarks',
        'assigned_by',
        'returned_by',
        'policy_accepted',
        'policy_accepted_at',
        'policy_accepted_by',
        'policy_accepted_ip',
        'policy_accepted_user_agent',
    ];

    protected $casts = [
        'accessories_issued' => 'array',
        'accessories_returned' => 'array',
        'assigned_date' => 'date',
        'expected_return_date' => 'date',
        'returned_at' => 'datetime',
        'policy_accepted' => 'boolean',
        'policy_accepted_at' => 'datetime',
    ];

    protected $appends = ['duration_days'];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function hsEmployee()
    {
        return $this->belongsTo(HsEmployee::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function returnedBy()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function policyAcceptedBy()
    {
        return $this->belongsTo(User::class, 'policy_accepted_by');
    }

    public function documents()
    {
        return $this->hasMany(AssetDocument::class, 'assignment_id');
    }

    public function getDurationDaysAttribute()
    {
        $end = $this->returned_at ?? now();

        return $this->assigned_date->diffInDays($end);
    }
}
