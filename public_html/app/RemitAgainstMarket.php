<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemitAgainstMarket extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'university',
        'amount',
        'description',
        'created_at',
        'updated_at',
    ];
    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }
}
