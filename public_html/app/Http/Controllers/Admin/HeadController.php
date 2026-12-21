<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Expense;
use App\EmpLoan;
use App\SalaryExpense;
use App\StdComIncome;
use App\RemitAgainstCom;
use App\HsReconciliation;
use App\RemitAgainstMarket;
use App\EmpAllowance;
use App\AnnualBonus;
use App\ExpoExpense;
use App\MiscAllowance;
use App\HeadList;
use Storage;
use App\RegistrationRefund;
use App\StdRefund;
use App\Branch;
use App\User;
use App\Slider;
use App\Enquiry;
use App\EmployeeTarget;
use App\TargetStatus;
use App\VisaLetter;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\HSReconImport;
use App\Mail\MentorshiplistMail;
use Illuminate\Support\Facades\Mail;

class HeadController extends Controller
{
    //
    public function getRemitAgainstCom(){
        
    }
    public function getExpenses(Request $request){
       $exps= Expense::where('heads',$request->type)->get();
       return response()->json([
        'status'=>200,
        'data'=>$exps,
       ]);

    }
    public function showExpense($id){
        $exp= Expense::where('exp_id',$id)->first();
        return response()->json([
            'status'=>200,
            'data'=>$exp
           ]);
    }
    public function UpdateExpense($id ,Request $request){
        if($id != ""){
            Expense::where('exp_id',$id)->update([
                'region'=>$request->province_id,
                'amount'=>$request->expenseAmount,
                'description'=>$request->expenseDesc
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Updated Successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteExpense($id){
        if($id != ""){
            $delExp=Expense::where('exp_id',$id)->delete();
            if($delExp == 1){
                    return response()->json([
                        'status'=>200,
                        'message'=>"Deleted successfully"
                       ]);
            }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Something went wrong"
                       ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function AddHeadExp(Request $request){
        Expense::create([
            'heads'=>$request->heads,
            'region'=>$request->province_id,
            'amount'=>$request->expenseAmount,
            'description'=>$request->expenseDesc
        ]);

        return response()->json([
            'status'=>200,
            'message'=>"Added successfully"
        ]);
    }

    public function AddSalaryExp(Request $request){
        SalaryExpense::create([
            'user'=>$request->user,
            'amount'=>$request->expenseAmount,
            'description'=>$request->expenseDesc
        ]);

        return response()->json([
            'status'=>200,
            'message'=>"Added successfully"
        ]);
    }
    public function getSalaryExp(){
        $exps= SalaryExpense::get();
        return response()->json([
         'status'=>200,
         'data'=>$exps,
        ]);
    }
    public function UpdateSalaryExpense(Request $request, $id){
        if($id != ""){
            SalaryExpense::where('sal_id',$id)->update([
                'amount'=>$request->expenseAmount,
                'description'=>$request->expenseDesc
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Updated Successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteSalaryExpense($id){
        if($id != ""){
            $delExp=SalaryExpense::where('sal_id',$id)->delete();
            if($delExp == 1){
                    return response()->json([
                        'status'=>200,
                        'message'=>"Deleted successfully"
                       ]);
            }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Something went wrong"
                       ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function getStdComIncome(){
        $stdComInc= StdComIncome::with('country:id,name')->get();
        return response()->json([
         'status'=>200,
         'data'=>$stdComInc,
        ]);
    }
    public function AddStdComInc(Request $request){
        StdComIncome::create([
            'agent'=>$request->agent,
            'country_id'=>$request->country,
            'university'=>$request->university,
            'amount'=>$request->expenseAmount,
            'description'=>$request->expenseDesc
        ]);
        return response()->json([
            'status'=>200,  
            'message'=>"Added successfully"
        ]);
    }

    public function UpdateStdComInc(Request $request, $id){
        if($id != ""){
            StdComIncome::where('income_id',$id)->update([
                'agent'=>$request->agent,
                'country_id'=>$request->country,
                'university'=>$request->university,
                'amount'=>$request->expenseAmount,
                'description'=>$request->expenseDesc
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Updated Successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteStdComInc($id){
        if($id != ""){
            $delExp=StdComIncome::where('income_id',$id)->delete();
            if($delExp == 1){
                    return response()->json([
                        'status'=>200,
                        'message'=>"Deleted successfully"
                       ]);
            }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Something went wrong"
                       ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function getRemitCom(){
        $getAgainstCom=RemitAgainstCom::with('country:id,name')->get();
        return response()->json([
            'status'=>200,
            'data'=> $getAgainstCom
        ]);
    }

    public function AddRemittance(Request $request){
        RemitAgainstCom::create([
            'country_id'=>$request->country,
            'university'=>$request->university,
            'amount'=>$request->expenseAmount,
            'description'=>$request->expenseDesc
        ]);
        return response()->json([
            'status'=>200,
            'message'=>"Added successfully"
        ]);
    }

    public function UpdateRemitCom(Request $request, $id){
        if($id != ""){
            RemitAgainstCom::where('remit_com_id',$id)->update([
                'country_id'=>$request->country,
                'university'=>$request->university,
                'amount'=>$request->expenseAmount,
                'description'=>$request->expenseDesc
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Updated Successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteRemitCom($id){
        if($id != ""){
            $delExp=RemitAgainstCom::where('remit_com_id',$id)->delete();
            if($delExp == 1){
                    return response()->json([
                        'status'=>200,
                        'message'=>"Deleted successfully"
                       ]);
            }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Something went wrong"
                       ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function getRemitAgainstMarket(){
        $getAgainstMarket=RemitAgainstMarket::with('country:id,name')->get();
        return response()->json([
            'status'=>200,
            'data'=> $getAgainstMarket
        ]);
    }

    public function AddRemitMarket(Request $request){
        RemitAgainstMarket::create([
            'country_id'=>$request->country,
            'university'=>$request->university,
            'amount'=>$request->expenseAmount,
            'description'=>$request->expenseDesc
        ]);
        return response()->json([
            'status'=>200,
            'message'=>"Added successfully"
        ]);
    }

    public function UpdateRemitMarket(Request $request, $id){
        if($id != ""){
            RemitAgainstMarket::where('remit_mar_id',$id)->update([
                'country_id'=>$request->country,
                'university'=>$request->university,
                'amount'=>$request->expenseAmount,
                'description'=>$request->expenseDesc
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Updated Successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteRemitMarket($id){
        if($id != ""){
            $delExp=RemitAgainstMarket::where('remit_mar_id',$id)->delete();
            if($delExp == 1){
                    return response()->json([
                        'status'=>200,
                        'message'=>"Deleted successfully"
                       ]);
            }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Something went wrong"
                       ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function AddCompanyBook(Request $request){
        $file = $request->file('file');
        if ($file !== null) {
                    $filename = $file->getClientOriginalName();
                    Storage::disk('public')->put('company_book/'.$filename, file_get_contents($file));
                    // return response()->json([
                    //             'status'=>200,
                    //             'img'=>$filename
                    //            ]);
                    $reqData=$request->input();
                    if(isset($reqData)){
                        HsReconciliation::create([
                            'cheque_no'=>$request->cheque_no,
                            'bank_name'=>$request->bank_name,
                            'amount'=>$request->amount,
                            'description'=>$request->description,
                            'type'=>$request->type,
                            'attachment'=>$filename,
                            'posting_date'=>$request->posting_date,
                            'bank_cat'=>$request->bank_cat,
                            'head_name'=>$request->head_cat,
                        ]);
                        return response()->json([
                            'status'=>200,
                            'message'=>"Data has been created successfully"
                        ]);
                        
                    }else{
                        return response()->json([
                            'status'=>403,
                            'message'=>"Invalid Data"
                        ]);
                    }
        }else{
            $reqData=$request->input();
            if(isset($reqData)){
                HsReconciliation::create([
                    'cheque_no'=>$request->cheque_no,
                    'bank_name'=>$request->bank_name,
                    'amount'=>$request->amount,
                    'description'=>$request->description,
                    'type'=>$request->type,
                    'attachment'=>"No Attachment",
                    'posting_date'=>$request->posting_date,
                    'bank_cat'=>$request->bank_cat,
                    'head_name'=>$request->head_cat,
                ]);
                return response()->json([
                    'status'=>200,
                    'message'=>"Data has been created successfully"
                ]);
                
            }else{
                return response()->json([
                    'status'=>403,
                    'message'=>"Invalid Data"
                ]);
            }
            }
    }

    public function getCompanyBook(Request $request){
       $hsRecon= HsReconciliation::select("*")->with('branch')->applyFilters($request)->orderBy('posting_date')->get();
       
       return response()->json([
        'status'=>200,
        "initialBalanceDubai"=>66839751.54,
        "initialBalanceFaysal"=>0,
        'data'=>$hsRecon
        
       ]);
    }

    public function UpdateRecord(Request $request, $id){
        
        if($id != ""){
            if ($request->isChecked === "true") {
                $file = $request->file('file');
                $filename = $file->getClientOriginalName();
                Storage::disk('public')->put('company_book/'.$filename, file_get_contents($file));
                    HsReconciliation::where('recan_id',$id)->update([
                        'cheque_no'=>$request->cheque_no,
                        'bank_name'=>$request->bank_name,
                        'amount'=>$request->amount,
                        'description'=>$request->description,
                        'type'=>$request->type,
                        'posting_date'=>$request->posting_date,
                        'attachment'=>$filename,
                    ]);
            return response()->json([
                'status'=>200,
                'message'=>"Data has been updated successfully"
               ]);
               
            }else{
                HsReconciliation::where('recan_id',$id)->update([
                    'cheque_no'=>$request->cheque_no,
                    'bank_name'=>$request->bank_name,
                    'amount'=>$request->amount,
                    'description'=>$request->description,
                    'type'=>$request->type,
                    'posting_date'=>$request->posting_date,
                    'attachment'=>$request->attachment,
                ]);
                return response()->json([
                    'status'=>200,
                    'message'=>"Data has been updated successfully"
                   ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteRecan($id){
        if($id != ""){
            HsReconciliation::where('recan_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Data has been deleted successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }
    public function getAllowance(Request $request){
       $empAllowance= EmpAllowance::where('allow_type',$request->type)->get();

       return response()->json([
        'status'=>200,
        'data'=>$empAllowance
       ]);
    }

    public function AddAllowance(Request $request){
        if($request->emp_id != ""){
            EmpAllowance::create([
                'emp_id'=>$request->emp_id,
                'emp_name'=>$request->emp_name,
                'allowance'=>$request->allowance,
                'allow_type'=>$request->type,
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Record has been added successfully"
            ]);
        }else{
            return response()->json([
                    'status'=>403,
                    'message'=>"Employee ID can't be empty"
                ]);
        }

    }

    public function UpdateAllowance(Request $request, $id){
        if($id != ""){
            EmpAllowance::where('allow_id',$id)->update([
                'allowance'=>$request->allowance,
            ]);

            return response()->json([
                'status'=>200,
                'message'=>"Data has been updated successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteAllow($id){
        if($id != ""){
            EmpAllowance::where('allow_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Data has been deleted successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    } 
    public function getAnnualBonus(){
        $annualbonus= AnnualBonus::get();
 
        return response()->json([
         'status'=>200,
         'data'=>$annualbonus,
         
        ]);
     }
    public function AddAnnualBonus(Request $request){
        if($request->emp_id != ""){
            AnnualBonus::create([
                'emp_id'=>$request->emp_id,
                'emp_name'=>$request->emp_name,
                'bonus'=>$request->bonus,
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Record has been added successfully"
            ]);
        }else{
            return response()->json([
                    'status'=>403,
                    'message'=>"Employee ID can't be empty"
                ]);
        }

    }


    public function UpdateAnnualBonus(Request $request, $id){
        if($id != ""){
            AnnualBonus::where('bonus_id',$id)->update([
                'bonus'=>$request->bonus,
            ]);

            return response()->json([
                'status'=>200,
                'message'=>"Data has been updated successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteBonus($id){
        if($id != ""){
            AnnualBonus::where('bonus_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Data has been deleted successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    } 

    public function getExpoExpenses(){
        $expoExpenses= ExpoExpense::with('branch')->orderBy('exp_id','desc')->get();

        return response()->json([
         'status'=>200,
         'data'=>$expoExpenses,
        ]);
     }
    public function AddExpoExpense(Request $request){
        if($request->amount != ""){
            ExpoExpense::create([
                'title'=>$request->title,
                'region'=>$request->region,
                'event_date'=>$request->event_date,
                'amount'=>$request->amount,
                'description'=>$request->description,
                'created_by'=>auth()->id(),
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Record has been added successfully"
            ]);
        }else{
            return response()->json([
                    'status'=>403,
                    'message'=>"Amount can't be empty"
                ]);
        }

    }

    public function UpdateExpoExpense(Request $request, $id){
        if($id != ""){
            ExpoExpense::where('exp_id',$id)->update([
                'title'=>$request->title,
                'region'=>$request->region,
                'event_date'=>$request->event_date,
                'amount'=>$request->amount,
                'description'=>$request->description,
            ]);

            return response()->json([
                'status'=>200,
                'message'=>"Data has been updated successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteExpoExpense($id){
        if($id != ""){
            ExpoExpense::where('exp_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Data has been deleted successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function getMiscAllowance(){
        $miscAllowance= MiscAllowance::get();
 
        return response()->json([
         'status'=>200,
         'data'=>$miscAllowance
        ]);
     }

     public function AddMiscAllowance(Request $request){
        if($request->emp_id != ""){

            $file = $request->file('file');
            if ($file !== null) {
                        $filename = $file->getClientOriginalName();
                        Storage::disk('public')->put('company_book/'.$filename, file_get_contents($file));
                        
                        $reqData=$request->input();
                        if(isset($reqData)){
                            MiscAllowance::create([
                                'emp_id'=>$request->emp_id,
                                'emp_name'=>$request->emp_name,
                                'amount'=>$request->amount,
                                'description'=>$request->description,
                                'attachment'=>$filename,
                            ]);
                            
                            return response()->json([
                                'status'=>200,
                                'message'=>"Data has been created successfully"
                            ]);
                            
                        }else{
                            return response()->json([
                                'status'=>403,
                                'message'=>"Invalid Data"
                            ]);
                        }
            }else{
                $reqData=$request->input();
                if(isset($reqData)){
                    MiscAllowance::create([
                        'emp_id'=>$request->emp_id,
                        'emp_name'=>$request->emp_name,
                        'amount'=>$request->amount,
                        'description'=>$request->description,
                        'attachment'=>"No Attachment",
                    ]);
                    return response()->json([
                        'status'=>200,
                        'message'=>"Data has been created successfully"
                    ]);
                    
                }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Invalid Data"
                    ]);
                }
                }

        }else{
            return response()->json([
                    'status'=>403,
                    'message'=>"Employee ID can't be empty"
                ]);
        }

    }

    public function UpdateMiscRecord(Request $request, $id){
        
        if($id != ""){
            if ($request->isChecked === "true") {
                $file = $request->file('file');
                $filename = $file->getClientOriginalName();
                Storage::disk('public')->put('company_book/'.$filename, file_get_contents($file));
                    MiscAllowance::where('misc_id',$id)->update([
                        'amount'=>$request->amount,
                        'description'=>$request->description,
                        'attachment'=>$filename,
                    ]);
            return response()->json([
                'status'=>200,
                'message'=>"Data has been updated successfully"
               ]);

               
            }else{
                MiscAllowance::where('misc_id',$id)->update([
                    'amount'=>$request->amount,
                    'description'=>$request->description,
                    'attachment'=>$request->attachment,
                ]);
                return response()->json([
                    'status'=>200,
                    'message'=>"Data has been updated successfully"
                   ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    }

    public function DeleteMiscAllowance($id){
        if($id != ""){
            MiscAllowance::where('misc_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Data has been deleted successfully"
               ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
               ]);
        }
    } 

    public function AddEmpLoan(Request $request){
        EmpLoan::create([
            
            'emp_id'=>$request->emp_id,
            'emp_name'=>$request->emp_name,
            'loan_period'=>$request->loan_period,
            'loan_amount'=>$request->loan,
            'recovered_amount'=>$request->recovered,
            'recovery_amount'=>$request->recovery,
        ]);
        return response()->json([
            'status'=>200,
            'message'=>"Data has been created successfully"
           ]);
    }

    public function getEmpLoan(Request $request)
    {
        $emploan=EmpLoan::get();
        return response()->json([
            'status'=>200,
            'data'=>$emploan
           ]);
    }

    public function getUserloan($id){
        $loan=EmpLoan::where('emp_id',$id)->latest()->first();
        if($loan){
            $balance=$loan->loan_amount - $loan->recovered_amount;
            if($balance != 0){
                return response()->json([
                    'status'=>200,
                    'data'=>$loan
                   ]);
            }else{
                return response()->json([
                    'status'=>200,
                    'data'=>0,
                   ]);
            }

        }else{
            return response()->json([
                'status'=>200,
                'data'=>0,
                
               ]);
        }
    }
    public function getUAllow($id){
        $previousMonthDate = \Carbon\Carbon::now()->subMonth();
        $previousMonth = $previousMonthDate->month;
        $previousMonthYear = $previousMonthDate->year;

    // Fetch allowances for the given emp_id, last month, and current year
    $allowance = EmpAllowance::where('emp_id', $id)
        ->whereMonth('created_at', $previousMonth)
        ->whereYear('created_at', $previousMonthYear)
        ->get();
        return response()->json([
            'status'=>200,
            'data'=>$allowance,
           ]);
    }

    public function getUBonus($id){
        $previousMonthDate = \Carbon\Carbon::now()->subMonth();
        $previousMonth = $previousMonthDate->month;
        $previousMonthYear = $previousMonthDate->year;
    
       $bonus= AnnualBonus::where('emp_id',$id)
       ->whereMonth('created_at', $previousMonth)
       ->whereYear('created_at', $previousMonthYear)
       ->get();
       return response()->json([
        'status'=>200,
        'data'=>$bonus,
       ]);
    }
    public function getMiscAllow($id){
        $previousMonthDate = \Carbon\Carbon::now()->subMonth();
        $previousMonth = $previousMonthDate->month;
        $previousMonthYear = $previousMonthDate->year; 
        
        $miscAllow = MiscAllowance::where('emp_id', $id)
        ->whereMonth('created_at', $previousMonth)
        ->whereYear('created_at', $previousMonthYear)
        ->get();
        
        $sum=0;
        if(isset($miscAllow)){
            foreach($miscAllow as $allow){
                $sum+=$allow->amount;
                }
                }
                return response()->json([
                    'status'=>200,
                    'data'=>$sum,
                    ]);
   //     $previousMonth =\Carbon\Carbon::now()->subMonth()->month;
   //     $currentYear =\Carbon\Carbon::now()->year;
   
   //    $miscAllow= MiscAllowance::where('emp_id',$id)
   //    ->whereMonth('created_at', $previousMonth)
   //    ->whereYear('created_at', $currentYear)
   //    ->get();
     }

     public function getRegisRefund(){

         $refund=RegistrationRefund::get();

         return response()->json([
            'status'=>200,
            'data'=>$refund,
            ]);
     }
     public function getEmpRefund($id){

        $total_refund=StdRefund::where('emp_id',$id)->get();
        $sum=0;
        foreach($total_refund as $refund){
            $sum+=$refund->amount;
        }
 
        return response()->json([
           'status'=>200,
           'data'=>$sum,
           ]);
    }
   
    public function AddEmpRefund(Request $request){
        RegistrationRefund::create([
            'emp_id'=>$request->emp_id,
            'emp_name'=>$request->emp_name,
            'total_refund'=>$request->totalRefund,
            'type'=>$request->RefundType,	
            'refund_amount'=>$request->DeductAmount,
            'refund_balance'=>0,
        ]);
        return response()->json([
            'status'=>200,
            'message'=>"Added Successfully",
            ]);
    }

    public function getURegisRefund($id){
        $urefund=RegistrationRefund::where('emp_id',$id)->orderBy('created_at', 'DESC')->first();
        $refund_amount=0;

        if(isset($urefund)){
            if($urefund->total_refund != $urefund->refund_balance )
            $refund_amount= $urefund->refund_amount;
            
        }
            return response()->json([
                'status'=>200,
                'data'=> $refund_amount,
                ]);
        
    }
    public function getExtraDeduct($id){
            return response()->json([
                'status'=>200,
                'data'=>0
               ]);
        
    }
    public function CreateHead(Request $request){
        HeadList::create([
            'name'=>$request->headName
        ]);

        return response()->json([
            'status'=>200,
            'message'=>"Head Added Successfully"
        ]);
    }
     
    public function getHead(Request $request){

        $headList=HeadList::get();

        return response()->json([
            'status'=>200,
            'data'=>$headList,

        ]);
    }

    public function UpdateHeadList(Request $request,$id){
         
        HeadList::where('head_id',$id)->update([
            'name'=>$request->headName
        ]);

        return response()->json([
            'status'=>200,
            'message'=>"Updated successfully",

        ]);
    }

    public function DeleteHead($id){

        HeadList::where('head_id',$id)->delete();

        return response()->json([
            'status'=>200,
            'message'=>"Deleted successfully",

        ]);
    }

    public function getBranches(){
        $branches = Branch::select('id', 'name')
                ->get()
                ->map(function ($branch) {
                    return [
                        'id' => $branch->id,
                        'name' => $branch->name,
                    ];
                });

            return response()->json([
                'status' => 200,
                'data' => $branches
            ]);
    }

    public function getUserByBranch($id){
        $users=User::where('branch_id',$id)->where('status',1)->get();

        return response()->json([
            'status'=>200,
            'data'=>$users
        ]);
    }

    public function getReport($id){

        $users=User::where('id',$id)->where('status',1)->first();
        // if($user->role_id == 12){
            
        // }
        return response()->json([
            'status'=>200,
            'data'=>[12000,2000,1500,4000,1220],
            'categories'=>["follow up","status","ABC","xyz","applications"],
            'target'=>true,
            'master'=>true
        ]);
    }

    public function createSlide(Request $request){
        if($request){
            Slider::create([
                'content'=> $request->body,
                'slid_order'=>  $request->order,
            ]);

        }
        return response()->json([
            'status'=>200,
            'message'=>"Added"
        ]);
    }
    public function getSlider(){
        // $ab=Slider::orderBy('slid_order')->orderBy('created_at', 'desc')->take(3)->get();
        
            $records = Slider::orderBy('slid_order')
            ->orderBy('created_at', 'desc')
            ->get();
            $filtered = $records->groupBy('slid_order')
            ->map(function ($group) {
                return $group->take(1); 
            })
            ->flatten()
            ->take(3); 
        return response()->json([
            'status'=>200,
            'data'=>$filtered
        ]);
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $path = $file->store('uploads', 'public'); // Save file to 'public/uploads'
            $url = Storage::url($path);

            return response()->json([
                'uploaded' => true,
                'url' => $url,
            ]);
        }
        return response()->json(['uploaded' => false], 400);
    }

    public function createTargetAlert(Request $request){
        if($request){
            EmployeeTarget::create([
                'user_id'=>$request->user_id,
                'body'=>$request->body,
                'deadline'=>$request->deadline,
                'status'=>1,
                'progress'=>0,
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Added Successfylly"
            ]);
        }
    }

    public function getTargetAlert(){
        $empTarget=EmployeeTarget::with('user')->get();
        
        return response()->json([
            'status'=>200,
            'data'=>$empTarget
        ]);
    }

    public function getSingleTargAlert($id){
        $empTargets=EmployeeTarget::with('user')->where('user_id',$id)->get();
        
        return response()->json([
            'status'=>200,
            'data'=>$empTargets
        ]);
    }

    public function updateNotifStatus($id,Request $request){
        if($request->status ==1){
            $empTargets=EmployeeTarget::where('id',$id)->update([
                'status'=>0
            ]);

        }else if($request->status == 0){
            $empTargets=EmployeeTarget::where('id',$id)->update([
                'status'=>1
            ]);
        }

        return response()->json([
            'status'=>200,
            'message'=>"Updated Successfully"
        ]);
    }

    public function updateUNotif($id){
        EmployeeTarget::where('id',$id)->update([
            'progress'=>1
        ]);
        return response()->json([
            'status'=>200,
            'message'=>"Updated Successfully"
        ]);
    }

    public function AnnualTarget(Request $request)
    {
        // $filter = json_decode($request->query('filter', '[]'), true);
        // return $request;
        $today = Carbon::now();
        
        if ($today->month >= 4) {
            $startDate = Carbon::create($today->year, 4, 1)->startOfDay();
            $endDate = Carbon::create($today->year + 1, 3, 31)->endOfDay();
        } else {
            $startDate = Carbon::create($today->year - 1, 4, 1)->startOfDay();
            $endDate = Carbon::create($today->year, 3, 31)->endOfDay();
        }
        
        $data = Enquiry::with(['user','applications','payments','university'])
            ->where('process_status', '!=', 'None')
            ->where('branch_id',$request->branch_id)
            ->where('user_id', '!=', 34)
            ->whereBetween('updated_at', [$startDate, $endDate]);
        $data->orderBy('updated_at', 'desc');
        $finalData = $data->applyFilters($request);
        return response()->json($finalData->get());
    }

    public function target_status(){
        $target_status=TargetStatus::get();

        return response()->json($target_status);
    }

    public function getVisaLetter(){
        $visaLetters=VisaLetter::get();

        return $visaLetters;
    }

    public function getbalances(){
        
    }

    public function DataImport(Request $request)
    {
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'mimes:xlsx, csv, xls'],
            ]);

            Excel::import(new HSReconImport(), $request->file('file'), null, \Maatwebsite\Excel\Excel::XLSX);
            return response()->json([
                'status' => true,
                'message' => 'Successfully Imported.',
                ]);
                }
                }
                public function storeBalance(Request $request){
                    $date=$request->date;
                    }
                    
                    
    public function UpdateLoanStatus(Request $request,$id){
                if($request->status != ""){
                    EmpLoan::where('loan_id',$id)->update([
                        'status'=>$request->status
                    ]);
                     return response()->json([
                        'status' => 200,
                        'message' => "Status Updated Successfully",
                  ]);
                }else{
                      return response()->json([
                        'status' => 403,
                        'message' => "Status can't be null",
                  ]);
               }
        }

        public function getActiveLoan(){
            $activeloan=EmpLoan::with('employee')->where('status',1)->get();
            
             return response()->json([
                        'status' => 200,
                        'data' => $activeloan
                  ]);
        }

    public function MentorshipEmail(Request $request){
        
    $students = [
        ['name' => 'Hassan', 'email' => 'hassanrafiq760@gmail.com'],
        ['name' => 'Rayyan', 'email' => 'sara@example.com'],
        ['name' => 'Ahmed', 'email' => 'ahmedakber110@gmail.com'],
        ['name' => 'Zeeshan', 'email' => 'shaykhzeeshanrauf@gmail.com'],
        ['name' => 'hanzala', 'email' => 'ihanzala823@gmail.com'],
        ['name' => 'Manave', 'email' => 'Manaveraj2006@gmail.com'],
        ['name' => 'Zuhaib', 'email' => 'zuhaibodhano@gmail.com'],
        ['name' => 'Muntaha', 'email' => 'muntahasohail06@gmail.com'],
        ['name' => 'Ali', 'email' => 'mohammadalishah949@gmail.com'],
        ['name' => 'Umair', 'email' => 'umairahmed0127@gmail.com'],
        ['name' => 'Mohib', 'email' => 'amohib486@gmail.com'],
        ['name' => 'Nadir', 'email' => 'nadir.tajfood@gmail.com'],
        ['name' => 'Ayaan', 'email' => 'ayaanibrahim31@gmail.com'],
        ['name' => 'Anas', 'email' => 'annaahmed089@gmail.com'],
        ['name' => 'Abdul samad', 'email' => 'ziasamad54@gmail.com'],
        ['name' => 'Mustafain', 'email' => 'contact.mustafain@gmail.com'],

    ];

    // foreach ($students as $student) {
    //     Mail::to($student['email'])->send(new MentorshiplistMail($student['name']));
    //     sleep(2); // delay 2 seconds between emails (helps avoid spam/limits)
    // }

    return "Emails sent successfully!";
        // $email=$request->email;
        // $name=$request->name;
        // Mail::to($request->email)->send(new MentorshiplistMail($name));

    }

} 