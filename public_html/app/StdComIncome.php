<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StdComIncome extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent',
        'university',
        'amount',
        'description',
        'country_id',
        'created_at',
        'updated_at',
    ];
    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }
}
