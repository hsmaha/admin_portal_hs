<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpoExpense extends Model
{
    use HasFactory;
    protected $primaryKey = 'exp_id';
    protected $fillable = [
        'title',
        'region',
        'event_date',
        'amount',
        'description',
        'created_by',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'region', 'id');
    }
}
