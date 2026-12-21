<?php

namespace App;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasSlug;

    protected $fillable = ['name','start_date', 'end_date','budget','comments'];
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }


    public function enquires()
    {
        return $this->hasMany(\App\Enquiry::class, 'event_id');
    }
}
