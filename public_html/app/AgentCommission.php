<?php
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentCommission extends Model
{
    use HasFactory;
    protected $fillable = [
      	'ag_id',
       	'ag_name',
		'country_id',
       	'country',
     	'institute',
      	'student_name',
      	'std_id',
       	'fee_acc_country',
		'currency',
       	'rate'	,
      	'comm_due',
       	'comm_due_acc_country',
		'pending_dues',
       'comm_due_acc_rupee',
	   'company_share',
	   'uni_id',
	   'image',
	   'note'
    ];
	public function scopeApplyFilters($query, $request)
    {
        // Apply filters based on request parameters
      
		if ($request->has('ag_name')) {
            $query->where('ag_name', $request->input('ag_name'));
        }

        // Add more filter conditions as needed...

        return $query;
            
    }

	
}