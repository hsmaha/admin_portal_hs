<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentorshipRegis extends Model
{
    use HasFactory;

    protected $fillable = [
       
        "first_name",
        "last_name",
        "email",
        "mobile_number",
        "province_id",
        "NIC",
        "institute",
        "semester",
        "address",
        "source_of_visit",
        "study_level",
        "date_of_birth",
        
    ];
    
}
