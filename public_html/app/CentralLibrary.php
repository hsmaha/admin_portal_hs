<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentralLibrary extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'country_id',
        'university_id',
        'deadline',
        'amount_or_percentage',
        'interview',
        'category',
        'visa_fee',
        'bio_metrics',
        'nhs',
        'insurance',
        'service',
        'tuition_fees',
        'gdl',
        'test_name',
        'program',
        'pathways',
        'description',
        'picture',
        'library_title',
        'test_price',
        'attachments'
    ];

    public $timestamps = false;

    public $table = 'central_library';

    public $casts = ['attachments' => 'array'];

    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }
    public function university()
    {
        return $this->belongsTo(\App\University::class);
    }
}
