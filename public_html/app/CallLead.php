<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CallLead extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'country', 'mobile_number', 'email', 'process_status', 'social_source',
        'last_qualification', 'study_sponsor', 'year_completion', 'source_of_visit', 'province_id',
        'is_done_ielts', 'study_destination', 'total_fees','waveoff','discount','reason', 'user_id', 'target_status', 'visa_status','enrollment_number','reference_number','visa_date','councelor_commission', 'commission_amount',
        'address', 'university_id', 'intake', 'program', 'program_study', 'is_agent_enquiry', 'pathway', 'country_id', 'student_id','pasport_number','date_of_birth','agent_details','agent_id','counselling_mode',
        'event_id'
    ];
    public function event()
    {
        return $this->belongsTo(\App\Event::class);
    }

    public function province()
    {
        return $this->belongsTo(\App\Province::class);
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
    public function company_commissions()
    {
        return $this->hasOne(CompanyCommission::class, 'enq_id');
    }
    
    public function university()
    {
        return $this->belongsTo(\App\University::class);
    }

    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

} 