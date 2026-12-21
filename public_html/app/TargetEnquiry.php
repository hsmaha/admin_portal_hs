<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetEnquiry extends Model
{
    use HasFactory;

    protected $fillable = ['intake_year', 'intake_month','target_id','enquiry_id','user_id'];

    protected $appends = ['intake_month_name'];


    public function target()
    {
        return $this->belongsTo(Target::class, 'target_id');
    }

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }
    
    public function getIntakeMonthNameAttribute(){
            return date("F", mktime(0, 0, 0, $this->intake_month + 1, 10));
    }
}
