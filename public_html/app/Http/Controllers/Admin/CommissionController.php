<?php

namespace App\Http\Controllers\Admin;

use App\Enquiry;
use App\CompanyCommission;
use App\CompanyPayment;
use App\Commission;
use App\AgentCommission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CommissionResource;
use App\Http\Resources\EnquiriesResources;
use App\Http\Requests\CommissionStoreRequest;
use App\TargetEnquiry;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Mail\CommissionInvoice;
use PDF;

use Illuminate\Support\Facades\DB;

class CommissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $commissions = Commission::query()
            ->with([
                'enquiry:id,first_name,last_name,user_id,program_study,pathway,university_id,country_id,agent_details,is_agent_enquiry',
                'enquiry.university:id,title',
                'enquiry.country:id,name',
                'enquiry.user:id,name',
                'bank',
            ])
            ->applyFilters($request)
            ->latest()
            ->get();

        return CommissionResource::collection($commissions);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CommissionStoreRequest $request)
    {

        Commission::create($request->validated());

        return response()->json(['status' => true, 'message' => 'Commission successfully added.']);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function show(Commission $commission)
    {
        return new CommissionResource($commission->load('enquiry:id,first_name,last_name,user_id,program_study,pathway,university_id,country_id,agent_details,is_agent_enquiry',
        'enquiry.university:id,title',
        'enquiry.country:id,name',
        'enquiry.user:id,name',
        'bank'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function update(CommissionStoreRequest $request, Commission $commission)
    {

        $commission->update($request->validated());
        return response()->json(['status' => true, 'message' => 'Commission successfully updated.']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function destroy(Commission $commission)
    {
        $commission->delete();
        return response()->json(['status' => true, 'message' => 'Commission successfully deleted.']);

    }

    public function commissionEnquiries(Request $request)
    {
        $enquiries = Enquiry::query()
            ->where(['process_status' => 'visa-center', 'visa_status' => 'Visa Grant'])
            // ->OrWhere(function ($query) {
            //     $query->OrWhere('process_status', 'target')
            //         ->where('target_status', 'Visit Visa');
            // })
            ->select(['id', 'first_name','last_name','country_id', 'university_id', 'program_study','process_status'])
            ->latest()
            ->get();

            return new EnquiriesResources($enquiries);
    }

    public function editRecord(Request $request){
        $enquiry=Enquiry::where('id',$request->id)->update([
            'user_id'=> $request->counselor_id,
            'university_id' =>$request->university_id,
            'pathway'=>$request->pathway,
            'program'=>$request->program,
            'program_study'=>$request->program_study,
            'country_id'=>$request->country_id,
            'province_id' =>$request->province_id,
            'student_id'=>$request->std_id,
            'pasport_number'=>$request->passport,
            'date_of_birth'=>$request->date_of_birth
        ]);

        if($enquiry == 1 ){
            TargetEnquiry::create([
                'enquiry_id'=>$request->id,
                'target_id'=>$request->target_name,
                'created_at'=>now(),
                'updated_at'=>now(),
                'intake_year'=>$request->intake_year,
                'intake_month'=>$request->intake_month_name,
                'user_id'=>'0'
            ]); 
            return response()->json([
                'status'=>200,
                'message'=>'Record has been updated'
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'data'=>$enquiry,
                'message'=>'something went wrong'
            ]);
        }
        
    }
    public function commission_invoice(Request $request,$id){
        $data=[];
       $plt=collect($request->data);
       $final=$plt->pluck('c_id');
        foreach($plt as $approved_data){
            $abs=collect($approved_data);
            if($abs->pluck('counselor_name').$abs->pluck('c_id') === $id) {
                    $data[]=$approved_data;
                }
            // $data[]=$approved_data;
           
            return $data;
        }
        
        return response()->json([
            'status'=>200,
            'data'=>$request->data,
            'data2'=>$data,
            'data3'=>$final
        ]);
        //         $pdf = App::make('dompdf.wrapper');
        //         $view = view('pages.commission_invoice')->render();
        //         $pdf->loadHTML($view);
        //         $pdfData = $pdf->output();
        //         $pdfsData['pdf'] = $pdfData;
        //         $pdfsData['name'] = 'name will';
             
        
        // Mail::to([
        //     // 'ahmed@hsconsultants.net',
        //     // 'mohsin@hsconsultants.net',
        //     'hs.mahakhan@gmail.com'
        //     // 'humail@hsconsultants.net',
        // ])->send(new CommissionInvoice($pdfData, date('F'),'mohsin'));
                // return view('pages.commission_invoice');
            }

    public function updateStaffCom(Request $request){
        if($request->enq_id != ""){
            $numberFromPercentage = (float) preg_replace('/[^0-9.]/', '', $request->rate);
            $final_comm=($request->com_due_on_fee * $numberFromPercentage)/100;
            CompanyCommission::create([
                'enq_id'=>$request->enq_id,
                'tuition_fee'=>$request->tuition_fee,
                'currency'=>$request->currency,
                'com_on_fee'=>$request->com_due_on_fee,
                'com_due_on_fee'=>$final_comm,
                'pending_dues'=>$final_comm,
                'rate'=>$request->rate,
            ]);
            
            Enquiry::where('id',$request->enq_id)->update([
                'councelor_commission'=>'true'
            ]);
            return response()->json([
                'status'=>200,
                'message'=>'successfully created'
            ]);
           
        }else{
            return response()->json([
                'status'=>403,
                'message'=>'Enquiry ID should be provided'
            ]);
        }
    }
    public function commPayments(){
        // $paid1 = DB::table('enquiries')
        // ->leftJoin(DB::raw('(SELECT * FROM company_commissions) as t2'), 'enquiries.id','=','t2.enq_id')
        // ->leftJoin(DB::raw(`(select * from users) as t3`),'enquiries.user_id','=','t3.id')
        // ->select('enquiries.*','t2.*','t3.*')
        // ->where('t2.pending_dues','!=',0)
        // ->get();

    $paid = DB::table('enquiries')
    ->join('company_commissions', 'enquiries.id', '=', 'company_commissions.enq_id')
    ->join('users', 'enquiries.user_id', '=', 'users.id')
    ->select('enquiries.*', 'company_commissions.*', 'users.name as counselor')
    ->where('company_commissions.pending_dues','!=',0)
    ->get();
        return $paid;
        

    }

    public function addComPayment(Request $request){
        $finaldues=$request->dues - $request->paid_tuition_fee;
        CompanyCommission::where('comp_id',$request->com_id)->update([
            'pending_dues'=> $finaldues 
        ]);
        CompanyPayment::create([
            'com_id'=>$request->com_id,
            'enq_id'=>$request->enq_id,
            'rate_today'=>$request->rate_today,
            'pay_rupees'=>$request->paying_rupee,
            'installment'=>$request->installment,
            'paid_tuition_fee'=>$request->paid_tuition_fee,
            'currency'=>$request->currency,
        ]);

        return response()->json([
            'status'=>200,
            'message'=>"Payment Added"
        ]);
    }
    public function CompCommissiondues($id){
        $due=0;
        $payDue=CompanyPayment::where('com_id',$id)->get();
        $tuition=CompanyCommission::where('comp_id',$id)->first();
        $countCom=count($payDue);
        if(count($payDue) >0){
            foreach($payDue as $p){
                $due+= $p->paid_tuition_fee;
            }
            $finalDue= $tuition->com_due_on_fee - $due;
            return response()->json([
                'status'=>200,
                'data'=> $finalDue,
                'countCom'=> $countCom
            ]);
     }else{
        $finalDue= $tuition->com_due_on_fee - $due;
        return response()->json([
            'status'=>200,
            'data'=> $finalDue,
            'countCom'=> $countCom
        ]);
     }
    }

    public function allPaidCommissions(){
        // $allpayments=CompanyPayment::get();
        $allpayments = DB::table('company_payments')
        ->join('enquiries', 'company_payments.enq_id', '=', 'enquiries.id')
        ->join('company_commissions', 'company_payments.com_id', '=', 'company_commissions.comp_id')
        ->select('company_payments.*','company_payments.id as pay_id','enquiries.first_name','enquiries.last_name', 'company_commissions.pending_dues', 'company_commissions.com_due_on_fee')
        ->get();
        return response()->json([
            'status'=>200,
            'data'=>$allpayments
        ]);
    }
    public function updateComData(Request $request,$id){
        
        $payments=CompanyPayment::where('com_id',$id)->get();
        if(count($payments)>0){
            $sumpayment=0;
            foreach($payments as $pay){
                $sumpayment+=$pay->paid_tuition_fee;
            }
            $finaldues=$request->com_due_on_fee-$sumpayment;

            $compcom=CompanyCommission::where('comp_id',$id)->update([
                'tuition_fee'=>$request->tuition_fee,
                'currency'=>$request->currency,
                'com_due_on_fee'=>$request->com_due_on_fee,
                'rate'=>$request->rate,
                'pending_dues'=>$finaldues
                ]);
                if($compcom == 1){
                    return response()->json([
                        'status'=>200,
                        'message'=>"updated successfully"
                    ]);
                }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"something went wrong"
                    ]);
                }
        }else{

            $compcom=CompanyCommission::where('comp_id',$id)->update([
            'tuition_fee'=>$request->tuition_fee,
            'currency'=>$request->currency,
            'com_due_on_fee'=>$request->com_due_on_fee,
            'rate'=>$request->rate,
            'pending_dues'=>$request->com_due_on_fee
            ]);
            
            if($compcom == 1){
                return response()->json([
                    'status'=>200,
                    'message'=>"updated successfully"
                ]);
            }else{
                return response()->json([
                    'status'=>403,
                    'message'=>"something went wrong"
                ]);
            }
        }

    }
    public function updateComPayment(Request $request,$id){
       $compay= CompanyPayment::where('id',$id)->update([
            'rate_today'=>$request->rate_today,
            'pay_rupees'=>$request->pay_rupees,
            'installment'=>$request->installment,
            'paid_tuition_fee'=>$request->paid_tuition_fee,
            'currency'=>$request->currency
            ]);
         if($compay == 1){
                return response()->json([
                    'status'=>200,
                    'message'=>"updated successfully"
                ]);
            }else{
                return response()->json([
                    'status'=>403,
                    'message'=>"something went wrong"
                ]);
            }
    }
    public function deleteComData($id){
        if($id != ""){
            $delData=CompanyPayment::where('com_id',$id)->get();
            if(count($delData) > 0){

                foreach($delData as $del){
                    $delDone=CompanyPayment::where('com_id',$id)->delete();
                }
                if($delDone ==1){
                    CompanyCommission::where('comp_id',$id)->delete();
                    return response()->json([
                        'status'=>200,
                        'message'=>"Successfully Deleted"
                    ]);
                }
            }else{
                CompanyCommission::where('comp_id',$id)->delete();
                return response()->json([
                    'status'=>200,
                    'message'=>"Successfully Deleted"
                ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
            ]);
        }
    }
    public function deleteComPayment($id){
        if($id != ""){
            $payment=CompanyPayment::where('id',$id)->first();
            $paidfee=$payment->paid_tuition_fee;
            $compCom=CompanyCommission::where('comp_id',$payment->com_id)->first();
            $finaldueNow=$compCom->pending_dues + $payment->paid_tuition_fee;
            $del= CompanyCommission::where('comp_id',$payment->com_id)->update([
                'pending_dues'=>$finaldueNow
            ]);
            if($del == 1){
                CompanyPayment::where('id',$id)->delete();
                return response()->json([
                    'status'=>200,
                    'message'=>"Successfully Deleted"
                ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
            ]);
        }
    }
    public function agentSummary(Request $request){
        $commonCurrency = 'PKR'; // Change this to your desired common currency
        $totalAmountsArr = [];
        // Retrieve the records and calculate amounts in the common currency
        // $records = DB::table('agent_payments')
        // ->join('agent_commissions', 'agent_payments.com_id', '=', 'agent_commissions.id')
        //     ->select('agent_commissions.ag_name','agent_commissions.company_share', 'agent_payments.rate_today','agent_commissions.student_name','agent_payments.pay_rupees','agent_commissions.std_id')
        //     ->applyFilters($request)
        //     ->get();

            $records =AgentCommission::join('agent_payments', 'agent_payments.com_id', '=', 'agent_commissions.id')
            ->select(
                'agent_commissions.ag_name',
                'agent_commissions.company_share',
                'agent_payments.rate_today',
                'agent_commissions.student_name',
                'agent_payments.pay_rupees',
                'agent_commissions.std_id'
            )
            ->applyFilters($request) // Apply filters based on request parameters
            ->get();
        // Calculate amounts in the common currency for each record
        foreach ($records as $record) {
        // Extract text and integers
        preg_match_all('/([a-zA-Z]+)|([0-9]+)/', $record->company_share, $matches);

        // Get text and integers from matches
        $text = implode('', $matches[1]);
        $numbers = implode('', $matches[2]);
        $convertedAmount = $numbers * $record->rate_today;
        $record->amount_in_common_currency = $convertedAmount;
        }

        // Calculate the total amount for each name
        $totalAmounts = $records->groupBy('ag_name')->map(function ($groupedRecords) {
            return $groupedRecords->sum('amount_in_common_currency');
        });
            $totals = DB::table('agent_commissions')
            ->join('agent_payments', 'agent_commissions.id', '=', 'agent_payments.com_id')
            ->select('agent_commissions.ag_name', DB::raw('SUM(agent_payments.pay_rupees) as total_amount'))
            ->groupBy('agent_commissions.ag_name')
            ->get();
            $string = "345AUD";

            $stringWithPercentage = "15";
            $numberFromPercentage = (float) preg_replace('/[^0-9.]/', '', $stringWithPercentage);
            // Extract text and integers
            preg_match_all('/([a-zA-Z]+)|([0-9]+)/', $string, $matches);

            // Get text and integers from matches
            $text = implode('', $matches[1]);
            $numbers = implode('', $matches[2]);
            foreach ($totalAmounts as $name => $totalAmount) {
                foreach($totals as $total_pay){
                    if($total_pay->ag_name === $name){
                        $totalAmountsArr[]=['ag_name'=>$name,'total_share'=>round($totalAmount,2),'total_pay'=>$total_pay->total_amount];
                    }
                }
            }
            // foreach($totalAmounts as $company_shar){
    
            //     $totalAmountsArr['name']
            // }
            return response()->json([
                'status'=>200,
                'agent_pay'=>$totals,
                'company_share'=> $totalAmounts,
                'final'=> $totalAmountsArr,
                'record'=>$records,
            ]);
    }

    public function generatePdf(Request $request)
    {
        $content = $request->input('content');
        $records = DB::table('agent_payments')
        ->join('agent_commissions', 'agent_payments.com_id', '=', 'agent_commissions.id')
            ->select('agent_commissions.ag_name','agent_commissions.company_share', 'agent_payments.rate_today','agent_commissions.student_name','agent_payments.pay_rupees','agent_commissions.std_id')
            ->get();
        // Use a PDF generation library, e.g., barryvdh/laravel-dompdf
        $pdf = PDF::loadView('pages.agent_summary', ['content' => $content, 'records'=> $records ]);

        return $pdf->download('generated.pdf');
    }
    
    public function deleteComm($id){

    }
}
