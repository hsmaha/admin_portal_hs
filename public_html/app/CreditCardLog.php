<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditCardLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount', 'date', 'enquiry_id', 'purpose', 'user_id', 'is_student_payment',
        'bank_id', 'payment_for', 'full_name', 'contact_number', 'country_id',
        'university_id', 'currency', 'payment_received','billed_rate','exchange_rate','card_holder_name',
        'amount_in_pkr','profit'
    ];

    public $casts = ['is_student_payment' => 'boolean'];

    protected $appends = ['payment_log_type','name'];


    public function enquiry()
    {
        return $this->belongsTo(\App\Enquiry::class);
    }

    public function university()
    {
        return $this->belongsTo(\App\University::class);
    }

    public function country()
    {
        return $this->belongsTo(\App\Country::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }
    public function bank()
    {
        return $this->belongsTo(\App\Bank::class);
    }

    public function getCreatedAtAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function getDateAttribute($value)
    {
        return date('M jS, Y', strtotime($value));
    }

    public function getNameAttribute(){

        if($this->is_student_payment){
            return $this->enquiry->name;
        }else{
            return $this->full_name;
        }
    }

    public function getPaymentLogTypeAttribute(){

        if($this->is_student_payment){
            return 'Student Payment Log';
        }else{
            return 'Outside Payment Log';
        }
    }

    public function scopeApplyFilters($query, $request)
    {
        $query
        ->when($request->event_id, function ($query, $eventId) {
            $query->with('event')->where('event_id', $eventId);
        })
        ->when($request->payment_received, function ($query, $payment_received) {
            $query->where('payment_received', $payment_received);
        })
        ->when($request->bank_id, function ($query, $bankId) {
            $query->where('bank_id', $bankId);
        })
        ->when($request->payment_for, function ($query, $payment_for) {
            $query->where('payment_for', $payment_for);
        })
        ->when($request->country_id, function ($query, $countryId) {
            $query->where('country_id', $countryId);
        })
        ->when($request->university_id, function ($query, $universityId) {
            $query->where('university_id', $universityId);
        })
        // only target leads
        ->when($request->start_date, function ($query, $startDate) use ($request) {
            $query->whereDate('created_at', '>=', date('Y-m-d', strtotime($startDate)));
            $query->whereDate('created_at', '<=', date('Y-m-d', strtotime($request->end_date)));
        });
     
    }
}
