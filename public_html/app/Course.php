<?php

namespace App;

use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Course extends Model
{
    use HasSlug;

    protected $fillable = ['start_date'];
    // protected $appends = ['visits'];
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }
    public function university()
    {
        return $this->belongsTo(\App\University::class);
    }
    public function study_level()
    {
        return $this->belongsTo(\App\StudyLevel::class);
    }

    public function category()
    {
        return $this->belongsTo(\App\Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(\App\Category::class);
    }


    public function isExpired()
    {
        if ($this->start_date < date('Y-m-d')) {
            return true;
        }
        return false;
    }

    // public function getImageAttribute($value)
    // {
    //     if($value !== null){
    //         return asset('uploads/courses/'.$value);
    //     }
    // }
}
