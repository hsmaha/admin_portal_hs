<?php

namespace App;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;
use Illuminate\Foundation\Auth\User as Authenticatable;
 
class User extends Authenticatable
{
    use Notifiable;
    use HasApiTokens;
    use HasRoles;
    use HasPermissions;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'sur_name',
        'father_name',
        'email',
        'gender',
        'password',
        'hs_mobile',
        'personal_mobile',
        'designation',
        'joining_date',
        'ending_date',
        'education',
        'years_of_experience',
        'successful_visa',
        'granted_scholarship',
        'nic_number',
        'dob',
        'city',
        'about',
        'address',
        'expertise',
        'countries_expertise',
        'abroad_experience',
        'counseling_experience',
        'hs_consultants_experience',
        'status',
        'is_assigned',
        'avatar',
        'personal_email',
        'is_avatar_public',
        'province_id',
        'branch_id',
        'attendance_machine_id',
        'bank_name',
        'account_title',
        'account_number',
        'bank_city',
        'bank_address',
        'branch_manager_id'
    ];

    protected $guard_name = 'sanctum';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'expertise' => 'json',
        'countries_expertise' => 'json',
        'status' => 'boolean',
    ];

    /**
     * Hash password.
     *
     * @param $input
     */
    public function setPasswordAttribute($input)
    {
        if ($input) {
            $this->attributes['password'] = app('hash')->needsRehash($input) ? Hash::make($input) : $input;
        }
    }

    public function getAvatarAttribute($value)
    {
        if ($value) {
            return asset('storage/admin/'.$value);
        }
    }

    public function getProvinceIdAttribute($value)
    {
        return array_map('intval', explode(',', str_replace('"', '', $value)));
    }

    public function scopeActiveUsers($query)
    {
        return $query->where('status', 1);
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function unseenMssages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class, 'sender_id')->latestOfMany();
    }

   

    public function isUserDeActive(){
        if(!$this->status){
            return true;
        }
    }

    public function isTimeBetween($start_time, $end_time){
        $current_time = date('H:i:s');
        if($current_time >= $start_time || $current_time <= $end_time){
            return true;
        }
    }
  
}
