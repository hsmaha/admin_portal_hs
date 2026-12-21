<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ScholarshipLead extends Model
{
    protected $fillable = ['country_id', 'program_level', 'field_of_study', 'test_result', 'phone', 'email'];
}
