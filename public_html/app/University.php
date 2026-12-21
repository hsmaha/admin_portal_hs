<?php

namespace App;

use App\Course;
use App\Country;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use HasSlug, SoftDeletes;

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    protected $fillable = ['title','rank','user_id','country_id','about','logo','category','agency_code','agreement'
    ,'account_manager','manager_email','manager_whatsapp','international_office','login_id','login_password','agent_commision','apply_link','website_link','medium','fees','apply_website'];
    // protected $appends = ['visits'];
    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

    public function courses()
    {
        return $this->hasMany(\App\Course::class);
    }

    public function applications()
    {
        return $this->hasMany(\App\Application::class);
    }
    public function visagrants()
    {
        return $this->hasMany(\App\Enquiry::class);
    }

    // public function activecourse()
    // {
    //     return $this->hasMany(\App\Course::class);
    // }

    

  
}
