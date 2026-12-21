<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    protected $table = 'internships';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile_number',
        'city',
        'university',
        'degree_program',
        'year_of_study',
        'cgpa',
        'graduation_date',
        'department',
        'days_per_week',
        'has_experience',
        'experience_description',
        'skills',
        'skills_other',
        'languages',
        'why_hs',
        'learning_goals',
        'initiative_example',
        'cv_file',
        'portfolio_file',
        'source_of_visit',
        'status',
    ];

    protected $casts = [
        'skills' => 'array',
    ];
    protected $primaryKey = 'int_id';

    protected static $cityMap = [
        '1'  => 'Islamabad',
        '2'  => 'Lahore',
        '3'  => 'Karachi',
        '6'  => 'Faisalabad',
        '7'  => 'Gujranwala',
        '8'  => 'Sheikhupura',
        '9'  => 'Sialkot',
        '10' => 'Hyderabad',
    ];

    public function getCityAttribute($value)
    {
        return static::$cityMap[$value] ?? $value;
    }
}
