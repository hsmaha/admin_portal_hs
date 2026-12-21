<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnquiryActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['enquiry_id', 'activity', 'date', 'user_id', 'process_status'];

    /**
     * Get the enquiry that owns the EnquiryActivityLog.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function enquiry()
    {
        return $this->belongsTo(\App\Enquiry::class, 'enquiry_id');
    }

    public function scopeUserRoleCondition($query)
    {
        $user = auth()->user();
        $role = $user->load('roles');
        $roleName = $role->roles->first()->name;
        $query->when(in_array($roleName, ['SubAdmin', 'Branch Manager']), function ($query) {
            $query->whereHas('enquiry', function ($query) {
                $query->where('province_id', auth()->user()->province_id);
            });
        })
       ->when(in_array($roleName, ['Counselors']), function ($query) {
           $query->where('user_id', auth()->id());
       });
    }
}
