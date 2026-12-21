<?php

namespace App\Http\Controllers\Admin;

use App\User;
use App\Enquiry;
use App\Incentive;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\IncentiveRequest;
use App\Http\Resources\IncentiveResource;
use App\Mail\IncentiveRequest as IncentiveRequestMail;
use App\Mail\MonthlyIncentiveSummary;
use App\Mail\MonthlyCommission;
use App\Mail\MonthlyIncentiveLink;
use App\Incentive_Approve;
use App\Mail\ApproveInvoice;
use App\Mail\ApprovevInvoice;
use App\Mail\ApprovePInvoice;
use App\Mail\DisciplinaryLetter;
use App\FloorIncentive;
use App\StdRefund;
use App\Payment;
use App\VisaIncentive;
use Illuminate\Support\Facades\Storage;

class IncentiveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       
        $date = \Carbon\Carbon::now();
        $lastmonthdate=$date->startOfMonth()->subMonth()->toDateTimeString(); // 2021-08-01 00:00:00
        $lastmonth=\Carbon\Carbon::parse($lastmonthdate)->translatedFormat('F');
        $created_lastmonth=\Carbon\Carbon::parse($lastmonthdate)->format('m');
        $created_lastyear=\Carbon\Carbon::parse($lastmonthdate)->format('Y');

        // Junior incentive evaluation window = previous two calendar months
        // (e.g. current month September -> July 1 .. August 31).
        $juniorRangeStart = \Carbon\Carbon::now()->subMonths(2)->startOfMonth();
        $juniorRangeEnd   = \Carbon\Carbon::now()->subMonth()->endOfMonth();
        $incentives = Incentive::with([

                'user:id,name,sur_name', 
                'enquiry.user:id,name',
                'payment.country', 
                'enquiry' => function($query){
                    $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
                    $query->withSum('payments', 'amount');
                },
            ])                                                                                 
            ->applyFilters($request)
            ->latest()
            ->get();

            $specificUserIds = [];

            // if ($request->has('user_id') && $request->user_id == '16') {
            //     $specificUserIds = [70, 61];
            // } else
            if ($request->has('user_id') && $request->user_id == '14') {
                $specificUserIds = [71,72];
            } elseif ($request->has('user_id') && $request->user_id == '23') {
                $specificUserIds = [49, 73, 82];
            }elseif($request->has('user_id') && $request->user_id == '18'){
                $specificUserIds = [43,74];
            }elseif($request->has('user_id') && $request->user_id == '75'){
                $specificUserIds = [51,61,65,70];
            }
            
            if (!empty($specificUserIds)) {
                $JuniorIncentives = Incentive::with([
                    'user:id,name,sur_name', 
                    'enquiry.user:id,name',
                    'payment.country', 
                    'enquiry' => function($query){
                        $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
                        $query->withSum('payments', 'amount');
                    },
                ])
                ->whereBetween('created_at', [$juniorRangeStart, $juniorRangeEnd])
                // Use whereIn to filter by multiple user IDs
                ->where('type',"Student Incentive")
                ->whereIn('user_id', $specificUserIds)
                ->where('status','=',1)
                ->latest()
                ->get();
            
                // Add the defined value field to the hardcoded data
                $JuniorIncentives->each(function ($incentive) {
                    $incentive->floor_inc = true; // Replace 'some_value' with your actual value
                });
            
                // Merge hardcoded data with main incentives collection
                $incentives = $JuniorIncentives->merge($incentives);
            }
            
            
        return new IncentiveResource($incentives);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(IncentiveRequest $request)
    {
        // store incentive
        Incentive::create($request->validated());
        return response()->json(['status' => true, 'message' => 'Incentive successfully added.']);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Incentive  $incentive
     * @return \Illuminate\Http\Response
     */
    public function show(Incentive $incentive)
    {
        //
        $incentive->load([
            'country',
            'user:id,name,sur_name',
            'enquiry:id,first_name,last_name,user_id', 
            'enquiry.user:id,name,personal_mobile',
        ]);
        return IncentiveResource::make($incentive);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Incentive  $incentive
     * @return \Illuminate\Http\Response
     */
    public function update(IncentiveRequest $request, Incentive $incentive)
    {
        //
        $incentive->update($request->validated());

        return response()->json(['status' => true, 'message' => 'Incentive successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Incentive  $incentive
     * @return \Illuminate\Http\Response
     */
    public function destroy(Incentive $incentive)
    {
        $incentive->delete();

        return response()->json(['status' => true, 'message' => 'Incentive successfully deleted.']);
    }

    public function requestIncentive(Request $request){

        $request->validate([
            'incentive_month_year' => 'required',
            'enquiryId' => 'required',
            'paymentId' => 'required',
        ]);

        $payment=Payment::where('enquiry_id',$request->enquiryId)->where('installment',"1st Installment")->first();
        $installmentCount = Payment::where('enquiry_id',$request->enquiryId)->get()->count();
        if($request->img != "no  image"){

            $incentive = Incentive::where([
                'type' => 'Student Incentive',
                'enquiry_id' => $request->enquiryId,
                ])->get()->count();

                if($incentive){

                    //   if($payment->country_id == 5){
                        if($payment->country_id == 5 && $payment->uni_cat_paymode === "half" && $incentive <=2){
                             Incentive::create([
                               'type' => 'Student Incentive',
                               'user_id' => auth()->id(),
                               'enquiry_id' => $request->enquiryId,
                               'payment_id' => $request->paymentId,
                               'purpose' => 'Public University Incentive',
                               'country_id'=> $payment->country_id,
                               'amount' => 20000,
                               'incentive_month_year' => $request->incentive_month_year,
                               'image'=>$request->img
                            ]);
                          return response()->json(['status' => true, 'message' => 'Incentive request successfully created.']);

                        }elseif($payment->country_id != 5){
                            // Registration ("Student Incentive") second-installment claim.
                            // Governed by the booking-amount tier + payment-history rules below,
                            // not by the Public University flat-amount logic above.
                            return $this->claimRemainingRegistrationIncentive($request);
                        }else{
                            return response()->json([
                                'status' => false,
                                'message' => 'You have already requested for incentive for this student.'
                            ], 500);

                        }
                }else if(auth()->id() == $request->uid){
                    if($payment->consent_confirm === 1){
                        if($payment->country_id == 5 && $payment->university_cat === "pub"){
                            if($payment->uni_cat_paymode === "half"){

                                Incentive::create( [
                               'type' => 'Student Incentive',
                               'user_id' => auth()->id(),
                               'enquiry_id' => $request->enquiryId,
                               'payment_id' => $request->paymentId,
                               'purpose' => 'Public University Incentive',
                               'country_id'=> $payment->country_id,
                               'amount' => 20000,
                               'incentive_month_year' => $request->incentive_month_year,
                               'image'=>$request->img
                            ]);

                            }else{
                                Incentive::create( [
                               'type' => 'Student Incentive',
                               'user_id' => auth()->id(),
                               'enquiry_id' => $request->enquiryId,
                               'payment_id' => $request->paymentId,
                               'purpose' => 'Public University Incentive',
                               'country_id'=>$payment->country_id,
                               'amount' => 40000,
                               'incentive_month_year' => $request->incentive_month_year,
                               'image'=>$request->img
                            ]);

                        }
                        return response()->json(['status' => true, 'message' => 'Incentive request successfully created.']);
                        }else{
                        // Registration ("Student Incentive") first-installment claim.
                        // Amount is tiered off the booking amount, and whether the full or
                        // half incentive is claimable depends on the amount received so far.
                        return $this->claimRegistrationIncentive($request);
                        }

                    }else{
                        return response()->json([
                            'status' => false,
                            'message' => 'The incentive can only be claimed once the Student Consent has been confirmed!'
                        ], 500);
                    }

                }else{
                    return response()->json([
                        'status' => false,
                        'message' => 'You are not authorized to claim incentive for this student.'
                    ], 500);
        }
    }else{
        return response()->json([
            'status' => false,
            'message' => 'Please Upload Snapshot of Receipt.'
        ], 500);
    }
}

    /**
     * Total registration incentive for a booking/registration amount, per the tiers below.
     * Returns null when the booking amount does not qualify for any tier.
     *
     *   >= 60,000            -> 13,000
     *   >= 50,000 and <60,000 -> 12,000
     *   >= 40,000 and <50,000 -> 10,000
     *   >= 30,000 and <40,000 -> 7,500
     *   <  30,000            -> not eligible
     */
    private function registrationClaimTierAmount($bookingAmount)
    {
        if ($bookingAmount >= 60000) {
            return 13000;
        }
        if ($bookingAmount >= 50000) {
            return 12000;
        }
        if ($bookingAmount >= 40000) {
            return 10000;
        }
        if ($bookingAmount >= 30000) {
            return 7500;
        }

        return null;
    }

    /**
     * First registration incentive claim for an enquiry (no prior "Student Incentive" claim
     * exists yet). The incentive tier comes from the booking amount (enquiry.total_fees); the
     * amount received so far (as of the payment being claimed against) decides whether the
     * counselor gets the full amount, half, or nothing.
     */
    private function claimRegistrationIncentive(Request $request)
    {
        $enquiry = Enquiry::find($request->enquiryId);
        $claimPayment = Payment::where('id', $request->paymentId)
            ->where('enquiry_id', $request->enquiryId)
            ->first();

        if (!$enquiry || !$claimPayment) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payment or enquiry.',
            ], 500);
        }

        $bookingAmount = (float) $enquiry->total_fees;
        $totalIncentive = $this->registrationClaimTierAmount($bookingAmount);

        if ($totalIncentive === null) {
            return response()->json([
                'status' => false,
                'message' => "Can't claim incentive. Booking amount is not according to criteria.",
            ], 500);
        }

        // Amount received against the booking fee as of the payment being claimed against,
        // using the actual payment history rather than a single installment's amount.
        $amountReceivedSoFar = (float) Payment::where('enquiry_id', $request->enquiryId)
            ->where('id', '<=', $claimPayment->id)
            ->sum('amount');

        if ($amountReceivedSoFar >= $bookingAmount) {
            $claimAmount = $totalIncentive;
        } elseif ($amountReceivedSoFar >= $bookingAmount * 0.5) {
            $claimAmount = $totalIncentive / 2;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Failed. Received amount should be at least half of the booking amount.',
            ], 500);
        }

        Incentive::create([
            'type' => 'Student Incentive',
            'user_id' => auth()->id(),
            'enquiry_id' => $request->enquiryId,
            'payment_id' => $request->paymentId,
            'purpose' => 'Student Incentive',
            'country_id' => $claimPayment->country_id,
            'amount' => $claimAmount,
            'incentive_month_year' => $request->incentive_month_year,
            'image' => $request->img,
        ]);

        return response()->json(['status' => true, 'message' => 'Incentive request successfully created.']);
    }

    /**
     * Remaining-half registration incentive claim. Only allowed when the first claim on this
     * enquiry was a half claim (not a full claim already) and the booking/registration dues
     * are now zero (i.e. this really is a two-installment payment, confirmed via the enquiry's
     * existing dues calculation rather than assuming the second payment always completes it).
     */
    private function claimRemainingRegistrationIncentive(Request $request)
    {
        $enquiry = Enquiry::withSum('payments', 'amount')->find($request->enquiryId);
        $claimPayment = Payment::where('id', $request->paymentId)
            ->where('enquiry_id', $request->enquiryId)
            ->first();

        if (!$enquiry || !$claimPayment) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid payment or enquiry.',
            ], 500);
        }

        $bookingAmount = (float) $enquiry->total_fees;
        $totalIncentive = $this->registrationClaimTierAmount($bookingAmount);

        if ($totalIncentive === null) {
            return response()->json([
                'status' => false,
                'message' => "Can't claim incentive. Booking amount is not according to criteria.",
            ], 500);
        }

        $claimedSoFar = (float) Incentive::where([
            'type' => 'Student Incentive',
            'purpose' => 'Student Incentive',
            'enquiry_id' => $request->enquiryId,
        ])->sum('amount');

        if ($claimedSoFar >= $totalIncentive) {
            return response()->json([
                'status' => false,
                'message' => 'You have already claimed incentive for this student.',
            ], 500);
        }

        // Reuse the enquiry's existing dues calculation (total_fees - payments received,
        // zeroed on waveoff, reduced by discount) instead of duplicating the formula.
        $remainingDues = (float) ($enquiry->remaining_fees ?? 0);

        if (round($remainingDues, 2) > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Remaining incentive can only be claimed once the booking amount dues are fully cleared.',
            ], 500);
        }

        $remainingClaim = $totalIncentive - $claimedSoFar;

        Incentive::create([
            'type' => 'Student Incentive',
            'user_id' => auth()->id(),
            'enquiry_id' => $request->enquiryId,
            'payment_id' => $request->paymentId,
            'purpose' => 'Student Incentive',
            'country_id' => $claimPayment->country_id,
            'amount' => $remainingClaim,
            'incentive_month_year' => $request->incentive_month_year,
            'image' => $request->img,
        ]);

        return response()->json(['status' => true, 'message' => 'Incentive request successfully created.']);
    }

    public function updateIncentiveStatus(Request $request){
        
        $incentive = Incentive::where([
            'id' => $request->id,
            ])->first();
            
        $incentive->status = $request->status;
        $incentive->update();

        return response()->json(['status' => true,'data'=>$request->id." ".$request->status, 'message' => 'Incentive successfully updated.']);

    }

    public function getIncentive(){
       $users = User::where('status', 1)->get();
        $pdfsData = [];
        $counter = 0;
        foreach ($users as $user) {

            $incentives = Incentive::with([
                'user:id,name,sur_name',
                'enquiry' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'is_agent_enquiry', 'agent_details', 'user_id','total_fees');
                    $query->withSum('payments', 'amount');
                },
                'enquiry.user:id,name',
                'payment.country:id,name',
                'payment',
                'payment.bank',
            ])

            ->whereMonth('created_at', date('m'))
            ->where(['user_id' => $user->id, 'type' => 'Student Incentive', 'status' => 0])
            ->latest()
            ->get();
             
            $visaincentives=VisaIncentive::with([
                'user:id,name,sur_name', 
                'enquiry.user:id,name',
                'payment.country', 
                'enquiry' => function($query){
                    $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
                    $query->withSum('payments', 'amount');
                },
            ])->latest()
            ->get();
            if (count($incentives) > 0) {
                $grandTotalVisaIncentive=$visaincentives->sum('amount');
                $grandIncentiveTotal = $incentives->sum('amount');
                $visaCenterEnquiries = $this->VisaCenterStatusEnquries('all', $user->id);
                $visaCenterGrantEnquiries = $this->VisaCenterStatusEnquries('Visa Grant', $user->id);

                $pdf = App::make('dompdf.wrapper');
                $view = view('invoices.monthly_incentive', compact(
                    'user',
                    'incentives',
                    'visaincentives',
                    'grandIncentiveTotal',
                    'grandTotalVisaIncentive',
                    'visaCenterEnquiries',
                    'visaCenterGrantEnquiries'
                ))->render();
                $pdf->loadHTML($view);
                $pdfData = $pdf->output();
                $pdfsData[$counter]['pdf'] = $pdfData;
                $pdfsData[$counter]['name'] = $user->name;
            }
            $counter++;
        } 

        Mail::to([
            // 'contact@hsconsultants.net',
            // 'contact@hsconsultants.net',
            // 'contact@hsconsultants.net',
            'hs.mahakhan@gmail.com',
            // 'humail@hsconsultants.net',
        ])->send(new MonthlyIncentiveSummary($pdfsData, date('F')));
    }



    public function VisaCenterStatusEnquries($status, $userId){

        $enquries = Enquiry::query()
        ->with([
            'country:id,name',
        ])
        ->where([
            'user_id'=> $userId,
            'process_status' => 'visa-center',
        ])
        ->withSum('payments', 'amount')
        ->whereHas('activities')
        ->visaStatus($status)
        ->latest()
        ->get()->filter(function($enquiry){
            if($enquiry->is_payment_cleared){
                // if($enquiry->total_fees == 0 && $enquiry->is_payment_cleared){
            
                return false;
            } elseif($enquiry->is_payment_waived){
                return false;
            }elseif($enquiry->waveoff){
                return false;
            }else{
                if($enquiry->payments_sum_amount != null){
                    $remainingAmount = $enquiry->total_fees - $enquiry->payments_sum_amount - $enquiry->discount;
                    if($remainingAmount > 0){
                        return true;
                    }
                }else{
                    return true;
                }
            }
        });
        return $enquries;
    }

    public function totalIncentives($id){
        $incentives = Incentive::with([
            'user:id,name,sur_name', 
            'enquiry.user:id,name',
            'payment.country',
            'enquiry' => function($query){
                $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
                // $query->where('user_id',$id);
                $query->withSum('payments', 'amount');
            },
        ])
        ->where('user_id',$id)
        // ->applyFilters($request)
        ->latest()
        ->get()->toArray();
    return new IncentiveResource($incentives);
    }
    public function currentMonth($id){
        $incentives = Incentive::with([
            'user:id,name,sur_name', 
            'enquiry.user:id,name',
            'payment.country',
            'enquiry' => function($query){
                $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
                // $query->where('user_id',$id);
                $query->withSum('payments', 'amount');
            },
        ])
        ->where('user_id',$id)
        ->whereMonth('created_at', date('m'))

        // ->applyFilters($request)
        ->latest()
        ->get()->toArray();

        return response()->json([
            'status'=>200,
            'data'=> $incentives
        ]);
    }
    public function councelorCommStatus(Request $request){
        $commission = Enquiry::where([
            'id' => $request->id,
        ])->first();
        if($request->status == 'true'){
            $commission->commission_amount = $request->amount;
            $commission->councelor_commission = $request->status;
            $com=$commission->update();
            
            return response()->json([
                'status'=>200,
                'data'=>$com." ".$request->id." ".$request->status,
                'message'=>'Status has been updated successfully'
            ]);
        }else{
            $commission->commission_amount = 0;
            $commission->councelor_commission = $request->status;
            $com=$commission->update();
            
            return response()->json([
                'status'=>200,
                'data'=>$com." ".$request->id." ".$request->status,
                'message'=>'Status has been updated successfully'
            ]);
        }
    }
    public function pdfgenerate(){
        $users = User::where('status', 1)->get();
        $pdfsData = [];
        $counter = 0;
        foreach ($users as $user) {
        $enquiries = Enquiry::query()
            ->with([
                'province',
                'country:id,name',
                'university:id,title',
                'user:id,name',
                'target_enquiry.target',
            ])
            ->withSum('payments', 'amount')
            ->where('visa_status','visa Grant')
            // ->where('process_status','visa-center')
            ->where('councelor_commission','false')
            ->where('user_id',$user->id)
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });
            if(count($enquiries) > 0){
                $pdf = App::make('dompdf.wrapper');
                $view = view('invoices.monthlycommission',['enquiries' => $enquiries]
                )->render();
                $pdf->loadHTML($view)->
                setPaper('a4', 'landscape');
                $pdfData = $pdf->output();
                $pdfsData[$counter]['pdf'] = $pdfData;
                $pdfsData[$counter]['name'] = $user->name;
            }
            $counter++;
        }

        Mail::to([
            // 'contact@hsconsultants.net',
            // 'contact@hsconsultants.net',
            'hs.mahakhan@gmail.com'
            // 'humail@hsconsultants.net',
        ])->send(new MonthlyCommission($pdfsData, date('F')));
    
}
public function pdfgeneratedata(){
     
    Mail::to([
        // 'contact@hsconsultants.net',
        // 'contact@hsconsultants.net',
        'hs.mahakhan@gmail.com'
        // 'humail@hsconsultants.net',
    ])->send(new MonthlyCommission(date('F')));
}

public function visaCenterLink(){ 
    $date = \Carbon\Carbon::now();
    $lastmonthdate=$date->startOfMonth()->subMonth()->toDateTimeString(); // 2021-08-01 00:00:00
    $lastmonth=\Carbon\Carbon::parse($lastmonthdate)->translatedFormat('F');
    Mail::to([
        // 'contact@hsconsultants.net',
        // 'contact@hsconsultants.net',
        // 'contact@hsconsultants.net',
        // 'hasnain@hsconsultants.net',
        'hs.mahakhan@gmail.com',
        // 'humail@hsconsultants.net',
    ])->send(new MonthlyIncentiveLink($lastmonth));
   
}
   public function adjustInc($id,Request $request){
    // Tag the approval row with the incentive's purpose so registration and
    // Public University incentives can be invoiced separately.
    $incentivePurpose = optional(Incentive::find($id))->purpose;
    $ince=Incentive_Approve::create([
        'std_id'=>$request->std_id,
        'std_name'=>$request->std_name,
        'booking_amt'=>$request->booking_amt,
        'total_amt_recv'=>$request->total_amt_recv,
        'uid'=>$request->uid,
        'country'=>$request->country,
        'inc_amt'=>$request->inc_amt,
        'inc_month_year'=>$request->inc_month_year,
        'purpose'=>$incentivePurpose,
        'createdat'=>$request->createdat,
        'payment_mode'=>$request->payment_mode,
        'bank'=>$request->bank,
        'adj_amount'=>$request->amount,
        'reason'=>$request->desc,
    ]);
    if(isset($ince)){
        $inc=Incentive::where('id',$id)->update([
            'adjust_status'=>'1',
            'adj_amt'=>$request->amount,
            'adjust_desc'=>$request->desc
        ]);
        if($inc == 1){
            return response()->json([
                'status'=>200,
                'message'=>"Record has been updated"
            ]);
        }
    }
    
   }
   public function approveInc($id,Request $request){
    $final_create=date('Y-m-d', strtotime($request->createdat));
    // Tag the approval row with the incentive's purpose so registration and
    // Public University incentives can be invoiced separately.
    $incentivePurpose = optional(Incentive::find($id))->purpose;
    $ince=Incentive_Approve::create([
        'std_id'=>$request->std_id,
        'std_name'=>$request->std_name,
        'booking_amt'=>$request->booking_amt,
        'total_amt_recv'=>$request->total_amt_recv,
        'uid'=>$request->uid,
        'country'=>$request->country,
        'inc_amt'=>$request->inc_amt,
        'inc_month_year'=>$request->inc_month_year,
        'purpose'=>$incentivePurpose,
        'createdat'=>$final_create,
        'payment_mode'=>$request->payment_mode,
        'bank'=>$request->bank,
        'adj_amount'=>$request->adj_amount,
        'reason'=>$request->reason,
    ]);
    
    if(isset($ince)){
        $inc=Incentive::where('id',$id)->update([
            'status'=>'1',
        ]);
        if($inc == 1){
            return response()->json([
                'status'=>200,
                // 'data'=>$ab,
                'message'=>"Record has been updated"
            ]);
        }

    }
   }
   public function Incinvoice($id){
    $now = \Carbon\Carbon::now();

    /*
    | New policy: the registration incentive is evaluated over the previous
    | TWO calendar months (e.g. current month September -> July + August).
    */
    $twoMonthStart = $now->copy()->subMonths(2)->startOfMonth();
    $twoMonthEnd   = $now->copy()->subMonth()->endOfMonth();

    $lastmonth = $twoMonthStart->translatedFormat('F')
        . ' - '
        . $twoMonthEnd->translatedFormat('F, Y');

    $user = User::where('id', $id)->first();

    /*
    | The invoice runs once per two-month cycle, and every incentive for the
    | period is approved during the current month. So we pull the approval
    | rows created this month (unchanged from the original behaviour) - just
    | the label and the rate below follow the new two-month policy.
    */
    $data = Incentive_Approve::where('uid', $id)
        ->whereMonth('created_at', $now->month)
        ->whereYear('created_at', $now->year)
        // Registration invoice only - Public University incentives are billed
        // through pIncinvoice(). Legacy rows with a null purpose are treated
        // as registration.
        ->where(function ($q) {
            $q->where('purpose', '!=', 'Public University Incentive')
              ->orWhereNull('purpose');
        })
        ->get();

    /*
    | Eligible per-registration rate for this counselor under the new policy
    | (10000 base, 12500 once 8+ registrations and 5+ students reached 50k).
    | Falls back to the 10000 base when the counselor is not eligible so the
    | already-approved rows are still valued sensibly.
    */
    $policy = $this->registrationIncentiveRate($id, $twoMonthStart, $twoMonthEnd);
    $eligibleRate = $policy['rate'] > 0 ? $policy['rate'] : 10000;

    /*
    | Total APPROVED incentive for this cycle, valued at the eligible rate
    | regardless of the raw stored amount (which is kept at the 10000 base).
    | Adjusted rows keep their own adjusted value and are excluded here, same
    | as before.
    */
    $approvedCount = 0;
    $baseTotal = 0;
    foreach ($data as $d) {
        if ($d->adj_amount < 0) {
            $approvedCount++;
            $baseTotal += $d->inc_amt;
        }
    }
    $total = $approvedCount * $eligibleRate;

    $pdf = App::make('dompdf.wrapper');
    $view = view('invoices.monthly_approved_inc', compact(
        'user',
        'data',
        'lastmonth',
        'total',
        'baseTotal',
        'eligibleRate',
        'policy'
        ))->render();
        $pdf->loadHTML($view);
        $pdfData = $pdf->output();
        $pdfsData[0]['pdf'] = $pdfData;
        $pdfsData[0]['name'] = $user->name;
    $username="$user->name $user->sur_name";
        
    
    Mail::to([
        $user->email,
        // 'contact@hsconsultants.net',
        // 'contact@hsconsultants.net',
        // 'karachi4@hsconsultants.net',
        'hs.mahakhan@gmail.com',
        // 'maha.proficient@gmail.com',
        // 'humail@hsconsultants.net',
    ])->send(new ApproveInvoice($username,$pdfsData,$lastmonth));
   }

   /**
    * Public University incentive invoice for a counselor.
    *
    * Separate from Incinvoice(): only "Public University Incentive" approval
    * rows are included and they are billed at their flat stored amount (no
    * registration-count eligibility rate).
    */
   public function pIncinvoice($id){
    $now = \Carbon\Carbon::now();

    // Same two-month evaluation window / label as the other invoices.
    $twoMonthStart = $now->copy()->subMonths(2)->startOfMonth();
    $twoMonthEnd   = $now->copy()->subMonth()->endOfMonth();

    $lastmonth = $twoMonthStart->translatedFormat('F')
        . ' - '
        . $twoMonthEnd->translatedFormat('F, Y');

    $user = User::where('id', $id)->first();

    // Public University approval rows recorded this cycle.
    $data = Incentive_Approve::where('uid', $id)
        ->where('purpose', 'Public University Incentive')
        ->whereMonth('created_at', $now->month)
        ->whereYear('created_at', $now->year)
        ->get();

    // Flat stored amount - approved (non-adjusted) rows only, same as the
    // registration invoice.
    $total = 0;
    foreach ($data as $d) {
        if ($d->adj_amount < 0) {
            $total += $d->inc_amt;
        }
    }

    $pdf = App::make('dompdf.wrapper');
    $view = view('invoices.monthly_approved_inc', compact(
        'user',
        'data',
        'lastmonth',
        'total'
        ))->render();
    $pdf->loadHTML($view);
    $pdfData = $pdf->output();
    $pdfsData[0]['pdf'] = $pdfData;
    $pdfsData[0]['name'] = $user->name;
    $username = "$user->name $user->sur_name";

    Mail::to([
        $user->email,
        'hs.mahakhan@gmail.com',
    ])->send(new ApprovePInvoice($username, $pdfsData, $lastmonth));
   }

   /**
    * Registration-incentive policy result for a counselor over a two-month window.
    * Mirrors PagesController@monthly_inc_link so the approved invoice matches the
    * figures shown on the monthly incentive portal.
    *
    * @return array{total_registrations:int, students_50k_count:int, rate:int, status:string}
    */
   private function registrationIncentiveRate($userId, $twoMonthStart, $twoMonthEnd)
   {
       $incentives = Incentive::with([
           'enquiry' => function ($query) use ($twoMonthStart, $twoMonthEnd) {
               $query->select('id', 'user_id', 'total_fees');
               $query->withSum([
                   'payments as period_payment_total' => function ($paymentQuery) use ($twoMonthStart, $twoMonthEnd) {
                       $paymentQuery->whereBetween('payments.created_at', [$twoMonthStart, $twoMonthEnd]);
                   }
               ], 'amount');
           },
       ])
       ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
       ->where('user_id', $userId)
       ->where('type', 'Student Incentive')
       ->where('purpose', '!=', 'Public University Incentive')
       ->get();

       $totalRegistrations = $incentives->count();

       $students50k = $incentives->filter(function ($incentive) {
           return (float) (optional($incentive->enquiry)->period_payment_total ?? 0) >= 50000;
       })->count();

       $rate = 0;
       if ($totalRegistrations >= 5) {
           $rate = 10000;
           if ($totalRegistrations >= 8 && $students50k >= 5) {
               $rate = 12500;
           }
       }

       return [
           'total_registrations' => $totalRegistrations,
           'students_50k_count'  => $students50k,
           'rate'                => $rate,
           'status'              => $rate > 0 ? 'Eligible' : 'Not Eligible',
       ];
   }

   public function vIncinvoice($id){
    $now = \Carbon\Carbon::now();

    /*
    | New policy: the visa incentive is evaluated over the previous TWO
    | calendar months (e.g. current month September -> July + August), the
    | same window shown on the monthly incentive portal.
    */
    $twoMonthStart = $now->copy()->subMonths(2)->startOfMonth();
    $twoMonthEnd   = $now->copy()->subMonth()->endOfMonth();

    $lastmonth = $twoMonthStart->translatedFormat('F')
        . ' - '
        . $twoMonthEnd->translatedFormat('F, Y');

    $data = VisaIncentive::where('user_id', $id)
        ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
        ->get();
    $user=User::where('id',$id)->first();
    $total=0;
    foreach($data as $d){

        $total=$total+$d->amount;
    }


    // return response()->json([
    //     'status'=>200,
    //     'message'=>$data." ".$lastmonth.$total
    // ]);
    $pdf = App::make('dompdf.wrapper');
    $view = view('invoices.monthly_approved_vinc', compact(
        'user',
        'data',
        'lastmonth',
        'total'
        ))->render();
        $pdf->loadHTML($view);
        $pdfData = $pdf->output();
        $pdfsData[0]['pdf'] = $pdfData;
        $pdfsData[0]['name'] = $user->name;
    $username="$user->name $user->sur_name";
        
     
    Mail::to([
        $user->email,
        // 'contact@hsconsultants.net',
        // 'contact@hsconsultants.net',
        // 'karachi4@hsconsultants.net',
        'hs.mahakhan@gmail.com',
        // 'maha.proficient@gmail.com',
        // 'humail@hsconsultants.net',
    ])->send(new ApprovevInvoice($username,$pdfsData,$lastmonth));
   }

   /**
    * Generate a registration-underperformance Warning Letter for a counselor
    * and email it (with the PDF attached) to hs.mahakhan@gmail.com.
    */
   public function warningLetter($id)
   {
       return $this->issueDisciplinaryLetter($id, 'warning');
   }

   /**
    * Generate a registration-underperformance Termination Warning Letter for a
    * counselor and email it (with the PDF attached) to hs.mahakhan@gmail.com.
    */
   public function terminationLetter($id)
   {
       return $this->issueDisciplinaryLetter($id, 'termination');
   }

   /**
    * Shared builder for the warning / termination letters shown on the
    * Registration Incentive Summary section of the monthly incentive portal.
    */
   private function issueDisciplinaryLetter($id, $type)
   {
       $user = User::where('id', $id)->first();

       if (!$user) {
           return response()->json([
               'status'  => 404,
               'message' => 'Counselor not found',
           ], 404);
       }

       $now = \Carbon\Carbon::now();

       // Same two-month evaluation window used across the incentive portal.
       $twoMonthStart = $now->copy()->subMonths(2)->startOfMonth();
       $twoMonthEnd   = $now->copy()->subMonth()->endOfMonth();

       $period = $twoMonthStart->translatedFormat('F')
           . ' - '
           . $twoMonthEnd->translatedFormat('F, Y');

       $summary = $this->registrationBreakdown($id, $twoMonthStart, $twoMonthEnd);

       $counselorName = trim($user->name . ' ' . $user->sur_name);
       $letterType = $type === 'termination' ? 'Termination Warning Letter' : 'Warning Letter';

       $pdf = App::make('dompdf.wrapper');
       $view = view('invoices.disciplinary_letter', compact(
           'user',
           'counselorName',
           'summary',
           'period',
           'type',
           'letterType'
       ))->render();
       $pdf->loadHTML($view);

       $pdfsData = [];
       $pdfsData[0]['pdf']  = $pdf->output();
       $pdfsData[0]['name'] = $counselorName;

       Mail::to([
        $user->email,
           'hs.mahakhan@gmail.com',
       ])->send(new DisciplinaryLetter($counselorName, $pdfsData, $period, $type, $letterType, $summary));

       return response()->json([
           'status'  => 200,
           'message' => $letterType . ' generated and emailed for ' . $counselorName,
       ]);
   }

   /**
    * Registration counts / eligibility breakdown for a counselor over the
    * two-month evaluation window. Mirrors PagesController@monthly_inc_link so
    * the letter matches the figures shown on the portal.
    */
   private function registrationBreakdown($userId, $twoMonthStart, $twoMonthEnd)
   {
       $incentives = Incentive::with([
           'enquiry' => function ($query) use ($twoMonthStart, $twoMonthEnd) {
               $query->select('id', 'user_id', 'total_fees');
               $query->withSum([
                   'payments as period_payment_total' => function ($paymentQuery) use ($twoMonthStart, $twoMonthEnd) {
                       $paymentQuery->whereBetween('payments.created_at', [$twoMonthStart, $twoMonthEnd]);
                   }
               ], 'amount');
           },
       ])
       ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
       ->where('user_id', $userId)
       ->where('type', 'Student Incentive')
       ->where('purpose', '!=', 'Public University Incentive')
       ->get();

       $total = $incentives->count();

       $firstMonth  = $twoMonthStart->month;
       $secondMonth = $twoMonthEnd->month;

       $firstMonthRegistrations = $incentives->filter(function ($incentive) use ($firstMonth) {
           return \Carbon\Carbon::parse($incentive->created_at)->month == $firstMonth;
       })->count();

       $secondMonthRegistrations = $incentives->filter(function ($incentive) use ($secondMonth) {
           return \Carbon\Carbon::parse($incentive->created_at)->month == $secondMonth;
       })->count();

       $students35k = $incentives->filter(function ($incentive) {
           return (float) (optional($incentive->enquiry)->period_payment_total ?? 0) >= 35000;
       })->count();

       $students50k = $incentives->filter(function ($incentive) {
           return (float) (optional($incentive->enquiry)->period_payment_total ?? 0) >= 50000;
       })->count();

       $rate = 0;
       if ($total >= 5) {
           $rate = 10000;
           if ($total >= 8 && $students50k >= 5) {
               $rate = 12500;
           }
       }

       return [
           'total_registrations'        => $total,
           'first_month_label'          => $twoMonthStart->translatedFormat('F'),
           'second_month_label'         => $twoMonthEnd->translatedFormat('F'),
           'first_month_registrations'  => $firstMonthRegistrations,
           'second_month_registrations' => $secondMonthRegistrations,
           'students_35k_count'         => $students35k,
           'students_50k_count'         => $students50k,
           'minimum_required'           => 5,
           'shortfall'                  => max(0, 5 - $total),
           'incentive_rate'             => $rate,
           'status'                     => $rate > 0 ? 'Eligible' : 'Not Eligible',
       ];
   }

   public function disaaprove($id){
    $date = \Carbon\Carbon::now();
    $dateArray= $date->toArray();
    $finalDate=$dateArray['formatted'];
    Incentive::where('id',$id)->update([
        'created_at'=>$finalDate
    ]);
    return response()->json([
        'status'=>200,
        'message'=>"Updated"
    ]);
   }

   public function IncTotal($uid){
    $incs=Incentive::where('user_id',$uid)->get();
    $inc=Incentive::where('user_id',$uid)->whereMonth('created_at','3')->get();
    if(isset($incs)){
        $incsTotal=0;
        $incTotal=0;
        foreach($incs as $i ){
            $incsTotal=$incsTotal+$i->amount;
        }
        foreach($inc as $n){
            $incTotal=$incTotal+$n->amount;
        }
        return response()->json([
            'status'=>200,
           'data'=> $incTotal,
           'data2'=>$incsTotal
        ]);
    }

   }
   public function VisaIncentive(Request $request){
       $file = $request->file('file');
       if($request->enquiry_id != ""){
        if ($file !== null) {
                    $filename = $file->getClientOriginalName();
                    Storage::disk('public')->put('visa_copy/'.$filename, file_get_contents($file));
                    $enquiry = Enquiry::find($request->enquiry_id);
                    $enquiry->visa_copy =$filename;
                    $enquiry->save();
                    // Enquiry::where('id',$request->enquiry_id)->update([
                    //     'visa_copy'=>$filename,
                    // ]);
                        
                    // $count=0;
                    $incRec=VisaIncentive::where('enquiry_id',$request->enquiry_id)->get();
                    // foreach($incRec as $inc){
                    //     // return $inc->image;
                    //     if($inc->image === "not required"){
                    //         $count=1;
                    //     }
                    // }
                    if($incRec->isEmpty()){
                        // return $count;
            
                        VisaIncentive::create( [
                            'country_id' => $enquiry->country_id,
                            'user_id' => auth()->id(),
                            'enquiry_id' => $request->enquiry_id,
                            'purpose' => 'Student Incentive',
                            'amount' =>25000,
                            'incentive_month_year' => $request->incentive_month_year,
                            'image'=>$filename
                        ]);
                        return response()->json(['status' => true, 'message' => 'Incentive request successfully created.']);
                        
                    }else{
                    return response()->json(['status' => false, 'message' => 'You have already claimed for it!', 'data'=>$incRec]);
                    }
                }else{
                    return response()->json([
                        "status"=>403,
                        "message"=>"Attachment should be provided"
                    ]);  
                }
            }else{
                return response()->json(['status' => false, 'message' => 'Enquiry ID should be provided!']);
                
            }
    
   }

//    public function UserIncTotal($id){
//     if ($id != "") {
//         $now = \Carbon\Carbon::now();

//         // Evaluate over the previous TWO calendar months, the same window used
//         // across the incentive portal (e.g. September -> July 1 .. August 31).
//         $twoMonthStart = $now->copy()->subMonths(2)->startOfMonth();
//         $twoMonthEnd   = $now->copy()->subMonth()->endOfMonth();

//         $periodLabel = $twoMonthStart->translatedFormat('F')
//             . ' - '
//             . $twoMonthEnd->translatedFormat('F, Y');

//         $Uincentives = Incentive::with([
//             'user:id,name,sur_name',
//             'enquiry' => function ($query) {
//                 $query->select('id', 'first_name', 'last_name', 'is_agent_enquiry', 'agent_details', 'user_id', 'total_fees', 'status', 'created_at');
//                 $query->withSum('payments', 'amount');
//             },
//             'enquiry.user:id,name',
//             'payment.country:id,name',
//             'payment',
//             'payment.bank',
//         ])
//         ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
//         ->where([
//             'user_id' => $id,
//             'type' => 'Student Incentive',
//             'status' => 1
//         ])
//         ->latest()
//         ->get();

//         // Eligible per-registration rate under the new policy
//         // (base Rs.10,000, Rs.12,500 once 8+ registrations and 5+ students reached Rs.50,000).
//         $policy = $this->registrationIncentiveRate($id, $twoMonthStart, $twoMonthEnd);
//         $eligibleRate = $policy['rate'] > 0 ? $policy['rate'] : 10000;

//         $Uvincentives = VisaIncentive::where('user_id', $id)
//             ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
//             ->get();

//         $incsTotal = 0;         // amount payable (registration incentives valued at the eligible rate)
//         $baseTotal = 0;         // raw stored amounts, kept for reference
//         $registrationCount = 0;

//         foreach ($Uincentives as $i) {
//             $baseTotal += $i->amount;

//             if ($i->purpose === 'Public University Incentive') {
//                 // Public University incentives keep their own stored amount.
//                 $incsTotal += $i->amount;
//                 continue;
//             }

//             // Registration incentives are paid at the eligible rate.
//             $registrationCount++;
//             $incsTotal += $eligibleRate;
//         }

//         foreach ($Uvincentives as $v) {
//             $incsTotal += $v->amount;
//             $baseTotal += $v->amount;
//         }

//         return response()->json([
//             'status'             => 200,
//             'data'               => 0,
//             // 'data'               => $incsTotal,
//             'base_total'         => $baseTotal,
//             'eligible_rate'      => $eligibleRate,
//             'eligibility_status' => $policy['status'],
//             'registration_count' => $registrationCount,
//             'period'             => $periodLabel,
//             'period_start'       => $twoMonthStart->toDateString(),
//             'period_end'         => $twoMonthEnd->toDateString(),
//             'my'                 => $twoMonthStart->format('m') . '-' . $twoMonthEnd->format('m'),
//         ]);
//     } else {
//         return response()->json([
//             'status' => 403,
//             'message' => 'ID should be provided!'
//         ]);
//     }

//    }
public function UserIncTotal($id){
    if ($id != "") {
        $now = \Carbon\Carbon::now();

        // Previous TWO calendar months (e.g. September -> July 1 .. August 31).
        $twoMonthStart = $now->copy()->subMonths(2)->startOfMonth();
        $twoMonthEnd   = $now->copy()->subMonth()->endOfMonth();

        $periodLabel = $twoMonthStart->translatedFormat('F')
            . ' - '
            . $twoMonthEnd->translatedFormat('F, Y');

        $Uincentives = Incentive::where([
                'user_id' => $id,
                'type'    => 'Student Incentive',
                'status'  => 1,
            ])
            ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
            ->get();

        $Uvincentives = VisaIncentive::where('user_id', $id)
            ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
            ->get();

        // Total = sum of the stored amounts (student + visa incentives)
        $incsTotal = $Uincentives->sum('amount') + $Uvincentives->sum('amount');

        return response()->json([
            'status'       => 200,
            'data'         => 0,
            'period'       => $periodLabel,
            'period_start' => $twoMonthStart->toDateString(),
            'period_end'   => $twoMonthEnd->toDateString(),
            'my'           => $twoMonthStart->format('m') . '-' . $twoMonthEnd->format('m'),
        ]);
    } else {
        return response()->json([
            'status'  => 403,
            'message' => 'ID should be provided!'
        ]);
    }
}
   public function claimFloorInc(Request $request){
       if($request->inc_id != ""){
        $incentFound=FloorIncentive::where('enquiry_id',$request->enquiry_id)->first();
        if(!isset($incentFound)){ 

            FloorIncentive::create([
                'inc_id'=>$request->inc_id,
                'enquiry_id'=>$request->enquiry_id,
                'payment_id'=>$request->payment_id,
                'incentive_claimed_on'=>$request->incentive_month_year,
                'claimed_user_id'=>$request->user['id'],
               'claimed_user_name'=>$request->user['name'],
               'floor_inc_amount'=>$request->floor_inc_amount,
               'fl_inc_claimed_by_uid'=>$request->fl_inc_claimed_by['id'],
               'fl_inc_claimed_by_uname'=>$request->fl_inc_claimed_by['name'],
            ]);
            return response()->json([
                'status' => 200, 
                'message' => 'Incentive claimed successfully'
            ]);
        }else{
            return response()->json([
                'status' => 403, 
                'message' => 'You have already claim this incentive'
            ]);
        }
        }else{
            return response()->json([
                'status' => 403, 
                'message' => 'ID should be provided!'
            ]);
        }
            // return response()->json([
                //         'claimed_user_id'=>$request->user['id'],
                //         'claimed_user_name'=>$request->user['name'],
                //         'fl_inc_claimed_by_uid'=>$request->fl_inc_claimed_by['id'],
                //         'fl_inc_claimed_by_uname'=>$request->fl_inc_claimed_by['name'],
                // ]);
    }

    public function getFloorInc(Request $request){
        $floor_incen=FloorIncentive::with([
            'enquiry.user:id,name'])
            ->applyFilters($request)->get();
        return response()->json([
            'status' => 200, 
            'data' => $floor_incen,
        ]);
    }
    public function getFloorCom($id){
        $previousMonth =\Carbon\Carbon::now()->month;
        $currentYear =\Carbon\Carbon::now()->year;
    
       $floor_com= FloorIncentive::where('fl_inc_claimed_by_uid',$id)
       ->whereMonth('created_at', $previousMonth)
       ->whereYear('created_at', $currentYear)
       ->get();
        $sum=0;
        if(isset($floor_com)){
            foreach($floor_com as $com){
                $sum+=$com->floor_inc_amount;
               }
        }
       
       return response()->json([
        'status'=>200,
        'data'=>$sum,
        'floor_com'=> $floor_com
       ]);
    }

    public function claimRefund(Request $request){
        $std_ref=StdRefund::create([
            'emp_id'=>$request->uid,
            'emp_name'=>$request->uname,
            'amount'=>$request->amount,
            'incentive_date'=>$request->incentive_month_year,
            'std_id'=>$request->enquiry_id,
            'std_name'=>$request->std_name,
            'inc_id'=>$request->inc_id,
            'audit_date'=>$request->audit_date
        ]);
        if(isset($std_ref)){
            Incentive::where('id',$request->inc_id)->update([
                'refund_status'=>1
            ]);
        }
        return response()->json([
            'status'=>200,
            'message'=>"Added Successfully",
           ]);
       
    }

    public function getStdRefund(Request $request){
        $std_refund=StdRefund::with([
            'enquiry.user:id,name'])
            ->applyFilters($request)->get();
        return response()->json([
            'status' => 200, 
            'data' => $std_refund
        ]);
    }

    public function getVisaInc(Request $request){
  $visaincentives = VisaIncentive::with([
            'user:id,name,sur_name',
            'enquiry.user:id,name',
            'payment.country',
            'enquiry' => function($query){
                $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
                $query->withSum('payments', 'amount');
            },
        ])
        ->applyFilters($request)
        ->latest()
        ->get();

        return response()->json(['visainc' => $visaincentives]);


    
        // $visaInc=VisaIncentive::with([
        //     'user:id,name,sur_name', 
        //     'enquiry.user:id,name',
        //     'payment.country', 
        //     'enquiry' => function($query){
        //         $query->select('id','first_name','last_name','is_agent_enquiry','agent_details','user_id','total_fees');
        //         $query->withSum('payments', 'amount');
        //     },
        // ])
        // ->applyFilters($request)
        // ->get();
        // return response()->json([
        //     'status' => 200, 
        //     'data' => $visaInc
        // ]);
    }

    public function approveVInc($id){
        VisaIncentive::where('vi_id',$id)->update([
            'status'=>1
        ]);
        return response()->json([
            'status' => 200, 
            'message' => "Updated Successfully"
        ]);
    }
    public function visaIncDisaaprove(Request $request,$id){
        VisaIncentive::where('vi_id',$id)->update([
            'status'=>2,
            'reason'=>$request->reason
        ]);
        return response()->json([
            'status' => 200,
            'message' => "Updated Successfully"
        ]);
    }

     public function VisaCenterStatusEnq($status, $userId){

        $enquries = Enquiry::query()
        ->with([
            'country:id,name',
        ])
        ->where([
            'user_id'=> $userId,
            'process_status' => 'visa-center',
        ])
        ->withSum('payments', 'amount')
        ->whereHas('activities')
        ->visaStatus($status)
        ->latest()
        ->get()->filter(function($enquiry){
            if($enquiry->is_payment_cleared){
                // if($enquiry->total_fees == 0 && $enquiry->is_payment_cleared){
            
                return false;
            } elseif($enquiry->is_payment_waived){
                return false;
            }elseif($enquiry->waveoff){
                return false;
            }else{
                if($enquiry->payments_sum_amount != null){
                    $remainingAmount = $enquiry->total_fees - $enquiry->payments_sum_amount - $enquiry->discount;
                    if($remainingAmount > 0){
                        return true;
                    }
                }else{
                    return true;
                }
            }
        });
        return $enquries;
    }
}
