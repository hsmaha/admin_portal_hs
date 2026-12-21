<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user',
        'amount',
        'description',
        'created_at',
        'updated_at',
    ];
}
