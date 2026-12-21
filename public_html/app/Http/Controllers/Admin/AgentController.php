<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Agent;
use App\Enquiry;
use App\Application;
use App\AgentCommission;
use App\AgentPayment;
use App\Country;
use App\AgentEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Mail\AgentCommissionSlip;
use App\Mail\PromotionEmail;
use Image;
use Storage;


class AgentController extends Controller
{
    //
//     public function store(Request $request){
//         $validator = $this->validate($request, [
//             'agent_name' => 'required|string',
//             'nic_number' => 'required|string',
//             'company_name' => 'required|string',
//             'agent_branch' => 'required|string',
//             'email' => 'required|string',
//             'mobile' => 'required',
//             'address'=> 'required',
//         ],
//         [
//             'required' => 'Please fill in the :attribute field'
//         ]
//     );
//     $agent=Agent::create([
//     'agent_name'=>$request->agent_name,
//     'nic'=>$request->nic_number,
//     'company_name'=>$request->company_name,
//     'agent_branch'=>$request->agent_branch,
//     'email'=>$request->email,
//     'mobile'=>$request->mobile,
//     'secondary_email'=>$request->secondary_email,
//     'address'=>$request->address,
//     'status'=>$request->status
//    ]);
//         return response()->json([
//         'status'=>200,
//         'data'=>$agent,
//         'message'=>'Agent has been added successfully'
//         ]);

//     }

    public function addAgent(Request $request)
    {
        // $data = $request->except(['avatar']);
        $data=$request->all();
        if ($request->image_change == true) {
            $imageName = $this->uploadPhoto($request);
            // $data = array_merge($data, ['avatar' => $imageName]);
            $agent = Agent::create([
                'company_name'=>$request->company_name,
                'agent_name'=>$request->agent_name,
                'agent_email'=>$request->agent_email,
                'nic_number'=>$request->nic_number,
                'manager_name'=>$request->manager_name,
                'manager_email'=>$request->manager_email,
                'mobile'=>$request->mobile,
                'secondary_contact_person'=>$request->secondary_contact_person,
                'secondary_contact_number'=>$request->secondary_contact_number,
                'company_city'=>$request->company_city, 
                'category'=>$request->office_cat,
                'address'=>$request->address,
                'bank_name'=>$request->bank_name,
                'account_title'=>$request->account_title,
                'account_number'=>$request->account_number,
                'bank_city'=>$request->bank_city,
                'bank_address'=>$request->bank_address,
                'name'=>$request->name,
                'ofkin_mobile'=>$request->ofkin_mobile,
                'email_address'=>$request->email_address,
                'relation'=>$request->relation,
                'ofkin_nic'=>$request->ofkin_nic,
                'avatar'=>$imageName,
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Agent has been stored"
            
            ]);
        }else{
            $agent = Agent::create([
                'company_name'=>$request->company_name,
                'agent_name'=>$request->agent_name,
                'agent_email'=>$request->agent_email,
                'nic_number'=>$request->nic_number,
                'manager_name'=>$request->manager_name,
                'manager_email'=>$request->manager_email,
                'mobile'=>$request->mobile,
                'secondary_contact_person'=>$request->secondary_contact_person,
                'secondary_contact_number'=>$request->secondary_contact_number,
                'category'=>$request->office_cat,
                'company_city'=>$request->company_city,
                'address'=>$request->address,
                'bank_name'=>$request->bank_name,
                'account_title'=>$request->account_title,
                'account_number'=>$request->account_number,
                'bank_city'=>$request->bank_city,
                'bank_address'=>$request->bank_address,
                'name'=>$request->name,
                'ofkin_mobile'=>$request->ofkin_mobile,
                'email_address'=>$request->email_address,
                'relation'=>$request->relation,
                'ofkin_nic'=>$request->ofkin_nic,
                'avatar'=>"agentIcon.jpg",
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Agent has been stored"
            
            ]);
        }

        // $data['province_id'] = implode(',', $request->all()['province_id']);
    }
    public function editAgent(Request $request,$id){
        // $data = $request->except(['avatar']);
        $data=$request->all();
        if ($request->image_change == true) {
            $imageName = $this->uploadPhoto($request);
            // $data = array_merge($data, ['avatar' => $imageName]);
            $agent = Agent::where('ag_id',$id)->update([
                'company_name'=>$request->company_name,
                'agent_name'=>$request->agent_name,
                'agent_email'=>$request->agent_email,
                'nic_number'=>$request->nic_number,
                'manager_name'=>$request->manager_name,
                'manager_email'=>$request->manager_email,
                'mobile'=>$request->mobile,
                'secondary_contact_person'=>$request->secondary_contact_person,
                'secondary_contact_number'=>$request->secondary_contact_number,
                'company_city'=>$request->company_city, 
                'category'=>$request->category,
                'address'=>$request->address,
                'bank_name'=>$request->bank_name,
                'account_title'=>$request->account_title,
                'account_number'=>$request->account_number,
                'bank_city'=>$request->bank_city,
                'bank_address'=>$request->bank_address,
                'name'=>$request->name,
                'ofkin_mobile'=>$request->ofkin_mobile,
                'email_address'=>$request->email_address,
                'relation'=>$request->relation,
                'ofkin_nic'=>$request->ofkin_nic,
                'avatar'=>$imageName,
                'status'=>$request->status

            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Agent has been Updated"
            
            ]);
        }else{
            $agent = Agent::where('ag_id',$id)->update([
                'company_name'=>$request->company_name,
                'agent_name'=>$request->agent_name,
                'agent_email'=>$request->agent_email,
                'nic_number'=>$request->nic_number,
                'manager_name'=>$request->manager_name,
                'manager_email'=>$request->manager_email,
                'mobile'=>$request->mobile,
                'secondary_contact_person'=>$request->secondary_contact_person,
                'secondary_contact_number'=>$request->secondary_contact_number,
                'category'=>$request->category,
                'company_city'=>$request->company_city,
                'address'=>$request->address,
                'bank_name'=>$request->bank_name,
                'account_title'=>$request->account_title,
                'account_number'=>$request->account_number,
                'bank_city'=>$request->bank_city,
                'bank_address'=>$request->bank_address,
                'name'=>$request->name,
                'ofkin_mobile'=>$request->ofkin_mobile,
                'email_address'=>$request->email_address,
                'relation'=>$request->relation,
                'ofkin_nic'=>$request->ofkin_nic,
                'avatar'=>$request->avatar,
                'status'=>$request->status
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Agent has been Updated"
            
            ]);
    }
}
    public function uploadPhoto(Request $request, $user = false)
    {
        $image = $request->avatar;
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace('data:image/jpg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = str_random(10).'.'.'jpg';
        $photo = Image::make(base64_decode($image))->encode();
        Storage::disk('public')->put('admin/'.$imageName, $photo);
        if ($user != null) {
            Storage::disk('public')->delete('admin/'.$user->avatar);
        }

        return $imageName;
    }

    public function agentlist($id){
        $agents=Agent::where('status',$id)->get();
        

        $app_agent = DB::table('agents')
            ->leftJoin(DB::raw('(SELECT agent_id, COUNT(*) as total_rows FROM enquiries GROUP BY agent_id) as t2'), 'agents.ag_id', '=', 't2.agent_id')
            ->select('agents.*', 't2.total_rows')
            ->where('status',$id)
            ->get();
        return response()->json([
            'status'=>200,
            'data'=>$app_agent
        ]);

    }

    public function getSingleAgent($id){
        $agent=Agent::where('ag_id',$id)->get();

        return response()->json([
            'status'=>200,
            "data"=>$agent,
            'message'=>"agent get"
        ]);
    }
    public function deleteAgent($id){
        if($id != ""){
            Agent::where('ag_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Agent record has been deleted"
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"Agent ID should be provided"
            ]);
        }
    }
      
    public function allAgents(){
        $allagent=Agent::where('status','1')->get();

        // return $allagent;
        return response()->json([
            'status'=>200,
            'data'=>$allagent
        ]);
    }

    public function fetchAgentEnq(Request $request){
        $ag_id=$request->ag_id;
        $uni_id=$request->uni_id;
        $agentEnq = Enquiry::where('agent_id',$ag_id)
        ->whereHas('applications', function ($query) use($uni_id){
        $query->where('university_id', $uni_id);
    })
    ->get();

        // $agentEnq = Application::join('enquiries', 'applications.enquiry_id', '=', 'enquiries.id')
        // ->where('enquiries.agent_id', '=', $request->ag_id)
        // ->where('applications.university_id', '=', $request->uni_id)                                                                                                                                )
        // ->select('enquiries.*', 'applications.university_id')
        // ->get();
        // $agentEnq=Enquiry::where('agent_id',$id)->get();

        // $agentComm=AgentCommission::get();
        // if(count($agentEnq) > 0){

            return response()->json([
                'status'=>200,
                'data'=>$agentEnq
            ]);
        // }else{
        //     return response()->json([
        //         'status'=>200,
        //         'data'=>["no record found"]
        //     ]);
        // }
    }
    public function addAgentComm(Request $request){
        $std=Enquiry::where('id',$request->enquiry_id)->first();
        $agent=Agent::where('ag_id',$request->agent_id)->first();
        $country=Country::where('id',$request->country_id)->first();
       
        if(isset($std)){
            
            AgentCommission::create([
            'ag_id'=>$request->agent_id,
            'ag_name'=>$agent->agent_name,
            'country_id'=>$request->country_id,
            'country'=>$country->name,
            'institute'=>$request->university_id,
            'student_name'=>$std->first_name." ".$std->last_name,
            'std_id'=>$request->enquiry_id,
            'fee_acc_country'=>$request->fee_country,
            'currency'=>$request->currency,
            'rate'	=>$request->fee_rate,
            'comm_due'=>$request->commission_due_on_fee,
            'comm_due_acc_country'=>$request->comm_due_acc_currency,
            'pending_dues'=>$request->comm_due_acc_currency,
            'company_share'=>$request->company_share,
            'uni_id'=>$request->university_std,
            // 'comm_due_acc_rupee'=>$request->comm_due_on_rupees,
            // 'image'=>$fileName,
            'note'=>$request->note
            ]);
    
            return response()->json([
                'status'=>200,
                'message'=>'Record Added'
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>'Student is note registered'
            ]);
        }
    }
     public function getAgentComm(){
        $dataagent = DB::table('agent_commissions')
        ->leftJoin(DB::raw('(SELECT com_id, COUNT(*) as total_rows FROM agent_payments GROUP BY com_id) as t2'), 'agent_commissions.id', '=', 't2.com_id')
        ->select('agent_commissions.*', 't2.total_rows')
        ->get();
        return response()->json([
            'status'=>200,
            'data'=>$dataagent,
            'message'=>'record found'
        ]);
     
        // $data=AgentCommission::get();

        // return response()->json([
        //     'status'=>200,
        //     'data'=>$data,
        //     'message'=>'record found'
        // ]);
     }
     public function getAgentCommRecord(){
        // $data=AgentCommission::where('pending_dues','!=',0)->get();


        $dataagent = DB::table('agent_commissions')
        ->leftJoin(DB::raw('(SELECT com_id, COUNT(*) as total_rows FROM agent_payments GROUP BY com_id) as t2'), 'agent_commissions.id', '=', 't2.com_id')
        ->select('agent_commissions.*', 't2.total_rows')
        ->where('pending_dues','!=',0)
        ->get();
        return response()->json([
            'status'=>200,
            'data'=>$dataagent,
            'message'=>'record found'
        ]);
     }
     public function currencies(){
        $curr=['AED','USD', 'EUR','JPY','GBP','CHF', 'CAD','AUD', 'CNY', 'INR', 'RUB', 'KRW', 'BRL', 'ZAR', 'MXN', 'HKD', 'SGD', 'NZD', 'SEK', 'DKK'];
        return response()->json([
            'status'=>200,
            'data'=>$curr,
            'message'=>'Record found'
        ]);
     }
     public function updatePayment(Request $request,$id){
        if($id != ""){
            $data=AgentCommission::where('id',$id)->first();
            $totalDues=$request->dues - $request->paying_comm;
            AgentCommission::where('id',$id)->update([
                'pending_dues'=>$totalDues
            // 'payment_type'=>$request->paydetails,
            // 'bank_name'=>$request->bank_name,
            // 'check_num'=>$request->check_num,
            // 'receive_cash'=>$request->cash_rece,
            // 'image'=>$fileName,
            ]);
            AgentPayment::create([
                'com_id'=>$id,
                'student_name'=>$data->student_name,
                'std_id'=>$data->std_id,
                'uni_id'=>$data->institute,
                'payment_type'=>$request->paydetails,
                'rate_today'=>$request->rate_today,
                'pay_rupees'=>$request->paying_rupee,
                'installment'=>$request->installment,
                'bank_name'=>$request->bank_name,
                'check_num'=>$request->check_num,
                'payment_acc_country'=>$request->paying_comm,
                'company_share'=>$data->company_share,
                'image'=>"",
                'currency'=>$request->currency
            ]);




            // if($request->paydetails != "Cash"){
            //     $file = $request->file('image');
            //     $fileName = time().rand(111, 9999).".".$file->getClientOriginalExtension();
            //     Storage::disk('public')->put('payments/'.$fileName, file_get_contents($file));
            //     AgentCommission::where('id',$id)->update([
            //         'pending_dues'=>$totalDues
            //     // 'payment_type'=>$request->paydetails,
            //     // 'bank_name'=>$request->bank_name,
            //     // 'check_num'=>$request->check_num,
            //     // 'receive_cash'=>$request->cash_rece,
            //     // 'image'=>$fileName,
            //     ]);
            //     AgentPayment::create([
            //         'com_id'=>$id,
            //         'student_name'=>$data->student_name,
            //         'std_id'=>$data->std_id,
            //         'uni_id'=>$data->institute,
            //         'payment_type'=>$request->paydetails,
            //         'rate_today'=>$request->rate_today,
            //         'pay_rupees'=>$request->paying_rupee,
            //         'installment'=>$request->installment,
            //         'bank_name'=>$request->bank_name,
            //         'check_num'=>$request->check_num,
            //         'payment_acc_country'=>$request->paying_comm,
            //         'currency'=>$request->currency,
            //         'company_share'=>$data->company_share,
            //         'image'=>$fileName,
            //     ]);
            // }else{
            //     AgentCommission::where('id',$id)->update([
            //         'pending_dues'=>$totalDues
            //     // 'payment_type'=>$request->paydetails,
            //     // 'bank_name'=>$request->bank_name,
            //     // 'check_num'=>$request->check_num,
            //     // 'receive_cash'=>$request->cash_rece,
            //     // 'image'=>$fileName,
            //     ]);
            //     AgentPayment::create([
            //         'com_id'=>$id,
            //         'student_name'=>$data->student_name,
            //         'std_id'=>$data->std_id,
            //         'uni_id'=>$data->institute,
            //         'payment_type'=>$request->paydetails,
            //         'rate_today'=>$request->rate_today,
            //         'pay_rupees'=>$request->paying_rupee,
            //         'installment'=>$request->installment,
            //         'bank_name'=>$request->bank_name,
            //         'check_num'=>$request->check_num,
            //         'payment_acc_country'=>$request->paying_comm,
            //         'company_share'=>$data->company_share,
            //         'image'=>"",
            //     ]);
            // }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>'ID should be provided'
            ]);
        }
     }
     public function deleteCom($id){
        AgentCommission::where('id',$id)->delete();
        return response()->json([
            'status'=>200,
            'message'=>"Record deleted"
        ]);
     }
     public function Agentdues($id){
        $due=0;
        $payDue=AgentPayment::where('com_id',$id)->get();
        $tuition=AgentCommission::where('id',$id)->first();
        $countCom=count($payDue);
        if(count($payDue) >0){
            foreach($payDue as $p){
                $due+= $p->payment_acc_country;
            }
            $finalDue= $tuition->comm_due_acc_country - $due;
            return response()->json([
                'status'=>200,
                'data'=> $finalDue,
                'countCom'=> $countCom
            ]);
     }else{
        $finalDue= $tuition->comm_due_acc_country - $due;
        return response()->json([
            'status'=>200,
            'data'=> $finalDue,
            'countCom'=> $countCom
        ]);
     }
    }
    public function AllPaidComm(){
        // $paid=AgentPayment::get();
        $paid = DB::table('agent_payments')
        ->leftJoin(DB::raw('(SELECT id,ag_id,ag_name,institute,uni_id,pending_dues,country FROM agent_commissions) as t2'), 'agent_payments.com_id','=','t2.id')
        ->select('agent_payments.*','t2.ag_id', 't2.ag_name','t2.institute','t2.uni_id','t2.pending_dues','t2.country')
        ->get();
        return response()->json([
            'status'=>200,
            'data'=> $paid
        ]);
    }

    public function editAgentComm(Request $request,$id){
        $std=Enquiry::where('id',$request->enquiry_id)->first();
        $agent=Agent::where('ag_id',$request->agent_id)->first();
        $country=Country::where('id',$request->country_id)->first();
       
        $editRecord=AgentCommission::where('id',$id)->update([
            'ag_id'=>$request->agent_id,
            'ag_name'=>$agent->agent_name,
            'country_id'=>$request->country_id,
            'country'=>$country->name,
            'institute'=>$request->university_id,
            'student_name'=>$std->first_name." ".$std->last_name,
            'std_id'=>$request->enquiry_id,
            'fee_acc_country'=>$request->fee_country,
            'currency'=>$request->currency,
            'rate'	=>$request->fee_rate,
            'comm_due'=>$request->commission_due_on_fee,
            'comm_due_acc_country'=>$request->comm_due_acc_currency,
            // 'pending_dues'=>$request->comm_due_acc_currency,
            'company_share'=>$request->company_share,
            'uni_id'=>$request->university_std,
            // 'comm_due_acc_rupee'=>$request->comm_due_on_rupees,
            // 'image'=>$fileName,
            'note'=>$request->note
        ]);
        if($editRecord == 1){
            return response()->json([
                'status'=>200,
                'message'=>"Record has been updated"
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"Something went wrong"
            ]);
        }
       
    }

    public function sendComSlip(Request $request){
        $paiddata=$request->paySlip;
        $agent=$request->agent_email;
        // $paiddata1=json_encode($paiddata);
        $totalpkr=$request->totalpkr;
        $taxpkr=0.01*$totalpkr;
        $totalpkr_with_tax=$totalpkr - $taxpkr;
        $totalCurr=$request->totalCurr;
        $taxcurr=0.01*$totalCurr;
        $totalCurr_with_tax=$totalCurr - $taxcurr;
        $currency=$request->currency;
        $Allids=[];
        $agentName="";
        $uni="";
        $bank_name=$request->bank_name;
        $check_num=$request->check_num;
        $dataArray = json_decode($paiddata, true);
        foreach($dataArray as $row){
            $Allids[]=$row['id'];

            $ag=Agent::where('ag_id',$row['ag_id'])->first();
            $agentName=$ag->company_name;
            $uni=$row['institute'];
        }
        $ref_no="HS/".$agentName."/".$uni."/Commission-".date('F d, Y');
        if(count($dataArray) > 0){
            $email=AgentEmail::where('email',$agent)->first();
            if(!isset($email)){
                AgentEmail::create([
                    'email'=>$agent
                ]);
            }
            foreach($dataArray as $row){
                $Allids[]=$row['id'];
                if($request->paydetails != "Cash"){
                    $file = $request->file('image');
                    $fileName = time().rand(111, 9999).".".$file->getClientOriginalExtension();
                    Storage::disk('public')->put('payments/'.$fileName, file_get_contents($file));
                    
                    $agentPay=AgentPayment::where('id',$row['id'])->update([
                        'payment_type'=>$request->paydetails,
                        'bank_name'=>$request->bank_name,
                        'check_num'=>$request->check_num,
                        'image'=>$fileName,
                    ]);
                    // if($agentPay == 1){
                    //     $pdf = App::make('dompdf.wrapper');
                    //     $view = view('pages.agent_commission_slip',compact(
                    //             'currency',
                    //             'totalCurr',
                    //             'totalpkr',
                    //             'ref_no',
                    //             'dataArray',
                    //             'agentName',
                    //             ))->render();
                    //             $pdf->loadHTML($view);
                    //             $pdfData = $pdf->output();
                    //             $pdfsData[0]['pdf'] = $pdfData;
                    //             $pdfsData[0]['name'] = $ref_no;
                                
                    //             Mail::to([
                    //                 $agent,
                    //                 // 'karachi4@hsconsultants.net',
                    //                 'hs.mahakhan@gmail.com'
                    //                 ])->send(new AgentCommissionSlip($pdfsData,$ref_no));
                                    
                    //             }
                }else{
                    $agentPay=AgentPayment::where('id',$row['id'])->update([
                        'payment_type'=>$request->paydetails,
                        'bank_name'=>$request->bank_name,
                        'check_num'=>$request->check_num,
                        'image'=>"",
                    ]);
                   
                }
            }
            if($agentPay == 1){
                $pdf = App::make('dompdf.wrapper');
                $view = view('pages.agent_commission_slip',compact(
                        'totalpkr_with_tax',
                        'totalCurr_with_tax',
                        'bank_name',
                        'check_num',
                        'currency',
                        'totalCurr',
                        'totalpkr',
                        'ref_no',
                        'dataArray',
                        'agentName',
                        ))->render();
                        $pdf->loadHTML($view);
                        $pdfData = $pdf->output();
                        $pdfsData[0]['pdf'] = $pdfData;
                        $pdfsData[0]['name'] = $ref_no;
                        
                        Mail::to($agent)
                        ->cc([
                            // 'hs.mahakhan@gmail.com'
                            'humail@hsconsultants.net',
                        'contact@hsconsultants.net',
                        'nomanmeo@gmail.com']
                        )->send(new AgentCommissionSlip($pdfsData,$ref_no));
                        
                    }
            }
        }
        public function EmailList(){
            $emails=AgentEmail::get();
    
            return response()->json([
                'status'=>200,
                'data'=> $emails
            ]);
        }
        public function emailCompose(Request $request){
            $sender=$request->sender;
            $email_agent=$request->email;
            $check=$request->check;
            $file = $request->file('image');
            $fileName = time().rand(111, 9999).".".$file->getClientOriginalExtension();
            $email_subject=$request->subject;
            
            Storage::disk('public')->put('assets/'.$fileName, file_get_contents($file));
            // $path=Storage::disk('public')->get('/storage/app/public/'.$image_path);
            // Storage::disk('public')->put('admin/'.$imageName, $photo);
            $agent_emails=Agent::get();
            // $agent_emails=['hs.mahakhan@gmail.com','humail@hsconsultants.net'];
            $emailContent = $request->input('content');
            $htmlContent = '<img src="https://hsconsultants.net/storage/assets/'.$fileName.'" >'; // This should be the HTML content from your Vue component
            
            // return "Email sent successfully";
            if($check === 'true'){
                foreach($agent_emails as $email){
                    Mail::to($email->agent_email)
                        ->send(new PromotionEmail($emailContent,$htmlContent,$email_subject,$sender));
                    }
                return "Email sent successfully";
            }else{
                Mail::to($email_agent)
                        ->send(new PromotionEmail($emailContent,$htmlContent,$email_subject,$sender));
                return "Email sent successfully";
            }

        }

                // view('pages.agent_commission_slip', compact(
                //     'paiddata',
                //     'agent',
                //     ))->render();
                    // return response()->json([
                    //     'status'=>200,
                    //     'message'=>$view,
                    //     "data"=>$data,
                    //     'agent'=>$agent
                    // ]);
    
}

        
    //     $sql = "
    //     SELECT *,
    //         count(enquiries.id) AS total
    //     FROM `agents`
    //     LEFT JOIN `enquiries`
    //         ON `enquiries`.`id` = `agents`.`id`
    //     WHERE `status` = $id
    //     GROUP by `agents`.`ag_id`
    // ";
    
    // $query = Agent::hydrate(
    //     DB::select( $sql )
    // );

    // foreach($payDue as $d){
    //     $pattern = '/(\d+)(?:\D|$)/';
    //    $data=`$d->fee_acc_country`;
    //     // Find all matches of non-decimal amounts in the input string
    //     preg_match($pattern, $data,$matches);
    // return $matches;
    //     // Initialize the sum variable
    //     // $totalDues = 0;
    
    //     // Loop through the matches and add the numeric values
    //     foreach ($matches[1] as $match) {
    //         $totalDues += intval($match); // Convert the match to an integer and add to the sum
    //         // $totalDues+=$matches[1];
    //     }
    
        // return $sum;
    
        // return $d->fee_acc_country;