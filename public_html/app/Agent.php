<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'agent_name',
        'agent_email',
        'nic_number',
        'manager_name',
        'manager_email',
        'mobile',
        'secondary_contact_person',
        'secondary_contact_number',
        'category',
        'company_city',
        'address',
        'branch_add',
        'bank_name',
        'account_title',
        'account_number',
        'bank_city',
        'bank_address',
        'name',
        'ofkin_mobile',
        'email_address',
        'relation',
        'ofkin_nic',
        'avatar',
        'status',
        'created_at',
        'updated_at'
    ];
}
