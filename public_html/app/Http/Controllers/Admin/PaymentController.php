<?php

namespace App\Http\Controllers\Admin;

use App\Bank;
use App\Enquiry;
use App\EnquiryRemark;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnquiriesResources;
use App\Http\Resources\PaymentsResources;
use App\Mail\FeesRecieved;
use App\Payment;
use App\User;
use Storage;
use Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $payments = Payment::with([
                'enquiry.user:id,name',
                'enquiry' => function($query){
                    $query->select('id','first_name','last_name','user_id','total_fees','waveoff','discount','reason','after_discount','social_source','source_of_visit');
                    $query->withSum('payments', 'amount');
                },
                'user:id,name',
                'bank',
                'country',
            ])
            ->ApplyFilter($request)
            ->latest()
            ->get()->each(function ($item) {
                $item->enquiry->append(['remaining_fees']);

                // Use whichever source field has data (columns default to '0')
                $source = collect([$item->enquiry->social_source, $item->enquiry->source_of_visit])
                    ->first(function ($value) {
                        return !empty($value) && $value !== '0';
                    });
                $item->enquiry->social_source = $source;
            });
            
        return new PaymentsResources($payments);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required',
            'enquiry_id' => 'required',
            'country_id' => 'required',
            'date' => 'nullable|date',
            'purpose' => 'required',

        ]);
        if($request->country_id == 5){
            $request->validate([
                'university_cat' => 'required',
            ]);
            if($request->university_cat === "pub"){
                $request->validate([
                     'uni_cat_paymode' => 'required',
                ]);
            }
             
        }
        $enquiry = Enquiry::with('province')->findOrFail($request->enquiry_id);
        $counselor = User::find($enquiry->user_id);
        $user = auth()->user();
        if ($request->total_fees != '') {
            $request->request->add(['user_id' => $user->id]);
            $payment= Payment::create($request->all());
            if(isset($payment->id)){
                $enquiry->total_fees = $request->total_fees;
                $enquiry->save();
                EnquiryRemark::create([
                    'remarks' => 'Fees Collected on this ' . $request->date,
                    'remarks_action_id' => 3,
                    'enquiry_id' => $request->enquiry_id,
                    'user_id' => $enquiry->user_id,
                ]);
        
                $bankName = optional(Bank::find($request->bank_id))->title;

                Mail::to([
                    // config('app.noman_email'),
                    config('app.director_email'),
                    'karachi4@hsconsultants.net',
                    'hasnain@hsconsultants.net'
                ])->send(new FeesRecieved($enquiry, $request->amount, $counselor->name, $user->name, $bankName));
        
                $director_to = '923332284119';
                // $ahmad_to = '923000342925';
                $mohsin_to = '923022751104';
                // $other_to = '923332491993';
                $message = 'Collection of Service Charges PKR:' . $request->amount . ' via ' . $request->payment_mode . ', Student Name:' . $enquiry->first_name . ' ' . $enquiry->last_name . ', Student Number: ' . $enquiry->mobile_number . ', Counselor: ' . $counselor->name . ', Added By: ' . $user->name;
        
                sendMessage($director_to, $message);
                // sendMessage($ahmad_to, $message);
                // sendMessage($mohsin_to, $message);
                // sendMessage($other_to, $message);
        
                $student_to = '92' . $enquiry->mobile_number;
                $message = 'We have received PKR:' . $request->amount . ' as our service charges.If you believe this information is incorrect please call 0300 0342925. Regards, HR Department HS Consultants Pvt Ltd.
                ';
                sendMessage($student_to, $message);
                Mail::raw('Collection of Service Charges PKR:' . $request->amount . ' via ' . $request->payment_mode . ', Student Name:' . $enquiry->first_name . ' ' . $enquiry->last_name . ', Student Number: ' . $enquiry->mobile_number . ', Counselor: ' . $counselor->name . ', Added By: ' . $user->name, function ($message) {
                    $message->from('contact@hsconsultants.net', 'Collection of Service Charges');
                    // $message->to('nomanmeo@gmail.com');
                    $message->to('hasnain@hsconsultants.net');
                    $message->subject('Collection of Service Charges');
                });
                return response()->json(['status' => true, 'message' => 'Payment successfully added.']);
        
            }
        }
        return response()->json([
        'status' => false,
        'message' => 'Payment could not be processed. Missing or invalid total_fees.'
    ], 400);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $enquiryId)
    {
        return Payment::with('user:id,name', 'enquiry.user:id,name')->where('enquiry_id', $enquiryId)->get();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Payment $enquiryPayment)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $enquiryPaymentId)
    {
        $request->validate([
            'amount' => 'required',
            'enquiry_id' => 'required',
            'country_id' => 'required',
            'date' => 'nullable|date',
            'purpose' => 'required',
        ]);
        $enquiryPayment = Payment::findOrFail($enquiryPaymentId);
        $enquiryPayment->update($request->all());

        $enquiry = Enquiry::with('province')->findOrFail($request->enquiry_id);
        if ($request->total_fees != '') {
            $enquiry->total_fees = $request->total_fees;
            $enquiry->save();
        }

        return response()->json(['status' => true, 'message' => 'Payment successfully updated.']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $enquiryPaymentId)
    {
        $enquiryPayment = Payment::findOrFail($enquiryPaymentId);
        $enquiryId = $enquiryPayment->enquiry_id;
        $enquiryPayment->delete();

        $enquiryLastFee = $this->checkEnquiryLastFees($enquiryId);
        if (empty($enquiryLastFee)) {
            $enquiry = Enquiry::findOrFail($enquiryId);
            $enquiry->total_fees = 0;
            $enquiry->discount=null;
            $enquiry->waveoff=null;
            $enquiry->reason=null;
            $enquiry->save();
        }

        return response()->json(['status' => true, 'message' => 'Payment successfully deleted.']);
    }

    public function checkEnquiryLastFees($enquiryId)
    {
        return Payment::where(['enquiry_id' => $enquiryId])->first();
    }

    public function paymentEnquiries(Request $request)
    {
      
    }
     public function addiscount(Request $request){
        if($request->payment_action != ""){
            if($request->payment_action == "Discount"){
                if($request->dis_amount != ""){
                    if($request->dis_amount == "Other amount"){
                        if($request->disamount != ""){
                            if($request->disamount <= $request->dues){
                                Enquiry::where('id',$request->id)->update([
                                    'discount'=>$request->disamount,
                                    'reason'=>$request->dreason
                                ]);
                                return response()->json([
                                    'status'=>200,
                                    'message'=>"Discount applied"
                                ]);
                            }else{
                                return response()->json([
                                    'status'=>403,
                                    'message'=>"The amount should be less than dues"
                                ]);
                            }
                        }else{
                            return response()->json([
                                'status'=>403,
                                'message'=>"Please enter desired amount"
                            ]);
                        }
                    }else{
                        Enquiry::where('id',$request->id)->update([
                            'discount'=>$request->dis_amount,
                            'reason'=>$request->dreason
                        ]);
                        return response()->json([
                            'status'=>200,
                            'message'=>"Discount applied"
                        ]);
                    }
                }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Please select one of the amount"
                    ]);
                }
            }else{
                if($request->dreason != ""){
                    Enquiry::where('id',$request->id)->update([
                        'waveoff'=>$request->payment_action,
                        'reason'=>$request->dreason
                    ]);
                    return response()->json([
                        'status'=>200,
                        'message'=>"Successfully applied"
                    ]);
                }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Please provide any reason"
                    ]);
                }
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"Please select one of the type"
            ]);
        }
        
     }
     public function test(){
        $payments = Payment::with([
            'enquiry.user'=> function($q){
                $q->select('id','name')->where('name','Mohsin');
            },
            'enquiry' => function($query){
                
                $query->withSum('payments', 'amount');
            }
        ])->get();
        return response()->json([
            'status'=>200,
            'message'=>$payments
        ]);
     }
     public function removedis($id){
        if($id != ""){
            $enquiry=Enquiry::where('id',$id)->update([
                'waveoff' => null,
                'discount'=> null,
                'reason'=> null
            ]);
            if($enquiry == 1){
                return response()->json([
                    'status'=>200,
                    'message'=>"Successfully removed",
                    'data'=>$enquiry
                ]);
            }else{
                return response()->json([
                    'status'=>403,
                    'message'=>"Something went wrong",
                    'data'=>$enquiry
                ]);
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"Please provide enquiry ID"
            ]);
        }

     }
     public function addmore(Request $request,$id){
        if($id != ""){
        if($request->dis_amount != ""){
            if($request->dis_amount == "Other amount"){
                if($request->disamount != ""){
                    if($request->disamount <= $request->dues){
                        $addenquiry=Enquiry::where('id',$request->id)->first();
                        if(isset($addenquiry->discount)){
                            $finaldiscount=$addenquiry->discount + $request->disamount;
                            Enquiry::where('id',$request->id)->update([
                                'discount'=>$finaldiscount,
                                'reason'=>$request->dreason
                            ]);
                            return response()->json([
                                'status'=>200,
                                'message'=>"Discount applied"
                            ]);
                        }else{
                            return response()->json([
                                'status'=>403,
                                'message'=>"Invalid ID"
                            ]);
                        }
                        
                    }else{
                        return response()->json([
                            'status'=>403,
                            'message'=>"The amount should be less than dues"
                        ]);
                    }
                }else{
                    return response()->json([
                        'status'=>403,
                        'message'=>"Please enter desired amount"
                    ]);
                }
            }else{
                $addenquiry=Enquiry::where('id',$request->id)->first();
                        if(isset($addenquiry->discount)){
                            $finaldiscount=$addenquiry->discount + $request->dis_amount;
                            Enquiry::where('id',$request->id)->update([
                                'discount'=>$finaldiscount,
                                'reason'=>$request->dreason
                            ]);
                            return response()->json([
                                'status'=>200,
                                'message'=>"Discount applied"
                            ]);
                        }else{
                            return response()->json([
                                'status'=>403,
                                'message'=>"Invalid ID"
                            ]);
                        }
                
            }
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"Please select one of the amount"
            ]);
        }
    }else{
        return response()->json([
            'status'=>403,
            'message'=>"Please provide enquiry ID"
        ]);
    }
     }
     public function payinstallment($id){
        $payenquiry=Payment::where('enquiry_id',$id)->get();
        $total=$payenquiry->count();
        return response()->json([
            'status'=>200,
            'data'=>$total
        ]);
     } 

     public function payEvidence(Request $request,$id)
    {
        // $image = $request->image;
        // $image = str_replace('data:image/png;base64,', '', $image);
        // $image = str_replace('data:image/jpeg;base64,', '', $image);
        // $image = str_replace('data:image/jpg;base64,', '', $image);
        // $image = str_replace(' ', '+', $image);
        // $image =imagecreatefromwebp($image);
        // $imageName = str_random(10).'.'.'jpg';
        // $photo = Image::make(base64_decode($image))->encode();
        // $image_path = $request->file('image')->store('images','public');
        if($id != ""){
            $file = $request->file('image');
            $fileName = time().rand(111, 9999).".".$file->getClientOriginalExtension();
            Storage::disk('public')->put('payments/'.$fileName, file_get_contents($file));
            // $path=Storage::disk('public')->get('/storage/app/public/'.$image_path);
            // Storage::disk('public')->put('admin/'.$imageName, $photo);
            Payment::where('id',$id)->update([
                'img'=>$fileName
            ]);

            return response()->json([
                   'status'=>200,
                   'message'=>"Uploaded"
            ]);
        }
        // return $imageName;
    }
    
}
