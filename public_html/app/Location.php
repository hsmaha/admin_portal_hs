<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'url', 'phone1','phone2', 'mobile1','mobile2', 'address', 'city', 'postal_code', 'email', 'latitude', 'longitude', 'openings','google_map_link'];
}
