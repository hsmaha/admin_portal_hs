<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class InterviewHistory extends Model
{
    use HasFactory;	
    
    protected $fillable = [
        'enquiry_id',
        'meeting_date',
        'attended_date',
        'meeting_mode',
        'meeting_details',
        'attachment',
        'duration',
        'confirmation',
        "confirmed_at"
    ];

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

     public function scopeApplyFilters($query, Request $request){

        
        $query->when($request->enquiry_id, function ($query, $enquiryId) {
            $query->where('enquiry_id', $enquiryId);
        });
        return $query;  
     }  
}