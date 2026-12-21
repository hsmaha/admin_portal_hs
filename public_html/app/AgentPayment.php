<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AgentPayment extends Model
{
    use HasFactory;
    protected $fillable = [
        'com_id',
        'student_name',
        'std_id',
        'uni_id',
        'payment_type',
        'rate_today',
        'pay_rupees',
        'installment',
        'bank_name',
        'check_num',
        'payment_acc_country',
        'currency',
        'company_share',
        'image',
    ];
    // public function scopeApplyFilters($query, $request)
    // {
    //     $query
	// 	->when($request->ag_name, function ($query, $agentName) {
                
	// 		$query->whereHas('agent_commission', function ($query) use ($agentName) {
	// 			$query->where('ag_name', $agentName);
	// 		});
			
	// 	});
            
    // }

}
