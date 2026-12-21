<?php

namespace App\Http\Controllers\Admin;

use Mail;
use App\User;
use App\Enquiry;
use App\CallLead;
use App\Payment;
use App\Target;
use App\Application;
use App\Agent;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\TargetEnquiry;
use App\EnquiryActivityLog;
use App\Imports\LeadsImport;
use App\Imports\CallCenterLeadsImport;
use App\Mail\SendinvoicePDF;
use Illuminate\Http\Request;
use App\Mail\CounselorProfile;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\EnquiriesResources;
use Illuminate\Support\Facades\Notification;
use App\Notifications\EnquiryCounselorAssigned;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use App\Mail\WelcomeEmail;
use App\Mail\InterviewReview;
use App\WalkinLead;
use App\InterviewHistory;
use App\WhatsappLead;
use App\HsEmployee;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\SendNextInvoice;
use Illuminate\Support\Facades\URL;

class EnquiriesController extends Controller
{
    public function index(Request $request)
    {
        
        $perPage = $request->input('per_page', 50); // Default items per page
             $en = Enquiry::query()
            ->with([
                'branch',
                'province',
                'event:id,name',
                'country:id,name',
                'user:id,name',
            ])
            ->where(function ($query) {
                $query->where('user_id', '!=', 34)
                      ->orWhereNull('user_id');
            })
            ->applyFilters($request)
            ->latest()
            ->paginate($perPage);
            // ->get();
            return response()->json($en);
        // return  new EnquiriesResources($en);

    } 

    public function exportEnq(Request $request){
         $en = Enquiry::query()
            ->with([
                'branch',
                'province',
                'event:id,name',
                'country:id,name',
                'user:id,name',
            ])
            ->where(function ($query) {
                $query->where('user_id', '!=', 34)
                      ->orWhereNull('user_id');
            })
            ->applyFilters($request)
            ->latest()
            ->get();
            return response()->json($en);
    }

    public function visaCenterEnquiries(Request $request)
    {
        $enquiries = Enquiry::query()
            ->with([
                'branch',
                'province',
                'country:id,name',
                'user:id,name',
                'target_enquiry.target',
            ])
            ->withSum('payments', 'amount')
            ->applyFilters($request)
            ->latest()
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });

        return new EnquiriesResources($enquiries);
    }

    public function targetEnquiries(Request $request)
    {
        $enquiries = Enquiry::query()
            ->with([
                'province',
                'user:id,name',
                'branch',
                'target_enquiry.target',
            ])
            ->withSum('payments', 'amount')
            ->when($request->process_status, function ($query) {
                $query->where('process_status', "target");
            })
            ->when($request->agent_targets, function ($query) {
                $query->where('is_agent_enquiry', 1);
            })
            ->unless($request->agent_targets, function ($query) {
                $query->where('is_agent_enquiry', 0);
            })
            ->applyFilters($request)
            ->latest()
            ->get();

        return new EnquiriesResources($enquiries);
    }

    public function viewEnquiry(Request $request)
    {
        Storage::disk('public')->makeDirectory('./applications/' . $request->id);

        $enquiry = Enquiry::query()
            ->with([
                'user',
                'target_enquiry.target', 
                'province',
                'qrcode',
                'qrcode.branch',
                'remarks.action',
                'remarks' => function ($remark) {
                    return $remark->latest();
                }])
            ->findOrFail($request->id);
        $enquiry->append(['remaining_fees', 'total_collected_fees']);

        return $enquiry;
    }

    public function users()
    {
        return User::select('id', 'name')->get();
    }

    public function operationsManager()
    {
        return Role::with('users')->where('name', 'Operations Manager')->get()->first();
    }

    public function assignCounselor(Request $request)
    {
       
        $request->validate([
            'enquiry_id' => 'required',
            'counselor_id' => 'required',
        ]);
        $usercheck=User::where('id',$request->counselor_id)->first();
       
        if($usercheck->is_assigned != 1){
            $enquiry = Enquiry::findOrFail($request->enquiry_id);
            $enquiry->user_id = $request->counselor_id;
            $enquiry->save();
            $this->sendNotifications($request->counselor_id, $enquiry);
    
            return response()->json(['status' => true, 'message' => 'Counselor successfully assigned.', 'data'=>$usercheck->branch_id ]);
        }else{
            return response()->json(['status' => false, 'message' => 'The Counselor '.$usercheck->name.' has already been assigned a query. Please try another!']);
        }
    }

    public function enquieryDelete(Request $request)
    {
        Enquiry::find($request->id)->delete();

        return response()->json(['status' => true, 'message' => 'Enquiry successfully deleted.']);
    }

    public function closeEnquiry(Request $request)
    {
        $request->validate([
            'remarks' => 'required|max:200', 
            'enquiry_id' => 'required',
        ]);
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->status_remarks = $request->remarks;
        $enquiry->status = 'Closed';
        $enquiry->save();

        $this->saveActivity('Closed', $request->enquiry_id, 'trashed');

        return response()->json(['status' => true, 'message' => 'Enquiry successfully closed.']);
    }

    public function openEnquiry(Request $request)
    {
        $request->validate([
            'enquiry_id' => 'required',
        ]);
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->status = 'Open';
        $enquiry->save();

        $this->saveActivity('ReOpened', $request->enquiry_id, 'None');

        return response()->json(['status' => true, 'message' => 'Enquiry successfully opened.']);
    }

    public function addNewEnquiry(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'max:100'],
            'last_name' => ['required', 'max:100'],
            'last_qualification'=>['required', 'max:100'],
            'province_id' => ['required'],
            'email' => ['nullable', 'email', 'max:100', 'unique:enquiries'],
            'mobile_number' => ['required', 'unique:enquiries', 'max:30'],
            'user_id' => ['required'],
        ]);

        $user = auth()->user();
        $assign_user=User::where('id',$request->user_id)->first();
        $branch_id=$assign_user->branch_id;
        $enquiry = Enquiry::create($request->all());
        $enquiry->branch_id = $branch_id; 
        $enquiry->save(); 
        if ($request->process_status == 'None') {
            // $request->request->add(['target_status' => 'Application Processing']);
            $this->sendNotifications($request->user_id, $enquiry);
        }

        return response()->json(['status' => true, 'message' => 'Enquiry successfully saved.']);
    }

    public function storeTargetEnquiry(Request $request)
    {

        $validatedData = $request->validate([
            'enquiry.first_name' => ['required', 'max:100'],
            'enquiry.last_name' => ['required', 'max:100'],
            'enquiry.province_id' => ['required'],
            'enquiry.email' => ['nullable', 'email', 'max:100', 'unique:enquiries,email'],
            'enquiry.mobile_number' => ['required', 'unique:enquiries,mobile_number', 'max:30'],
            'enquiry.user_id' => ['required'],
            'enquiry.agent_details' => ['required_if:enquiry.is_agent_enquiry,true'],
            'target.intake_year' => ['required_if:enquiry.is_agent_enquiry,false'],
            'target.intake_month' => ['required_if:enquiry.is_agent_enquiry,false'],
        ]);

        $enquiryData = $request->all()['enquiry'];
        // $enquiry = Enquiry::create(array_merge($enquiryData, ['process_status' => 'target']));
        if($enquiryData['branch_id'] != null){
            $branchId=$enquiryData['branch_id'];

        }else{
            $assignedUser = User::find($enquiryData['user_id']);
            $branchId = $assignedUser ? $assignedUser->branch_id : null;

        }
        $enquiry = Enquiry::create(array_merge(
            $enquiryData,
            [
                'process_status' => 'target',
                'branch_id' => $branchId,
            ]
        ));
        if (!$enquiryData['is_agent_enquiry']) {
            $target = $request->all()['target'];
            TargetEnquiry::create(array_merge($target, [
                'enquiry_id' => $enquiry->id,
                'user_id' => auth()->id()
            ]));
        }

        return response()->json(['status' => true, 'message' => 'Enquiry successfully saved.']);
    }

    public function updateTargetEnquiry(Request $request, $enquiryId)
    {

        $validatedData = $request->validate([
            'enquiry.first_name' => ['required', 'max:100'],
            'enquiry.last_name' => ['required', 'max:100'],
            'enquiry.province_id' => ['required'],
            'enquiry.email' => ['nullable', 'email', 'max:100', 'unique:enquiries,email,' . $enquiryId],
            'enquiry.mobile_number' => ['required', 'max:30', 'unique:enquiries,mobile_number,' . $enquiryId],
            'enquiry.user_id' => ['required'],
            'target.target_id' => ['required_if:enquiry.is_agent_enquiry,false'],
            'target.intake_year' => ['required_if:enquiry.is_agent_enquiry,false'],
            'target.intake_month' => ['required_if:enquiry.is_agent_enquiry,false'],
        ],
        [
            'enquiry.source_of_visit.required' => 'How did hear about us? field is required.',
            'enquiry.email.unique' => 'Email is already registered.',
            'enquiry.mobile_number.unique' => 'Mobile number is already registered.',
            'enquiry.user_id.required_if' => 'Referral selection is required.',
        ]);

        // Updating Lead Informaiton
        $enquiryData = $request->all()['enquiry'];
        $enquiry = Enquiry::findOrFail($enquiryId);

        $enquiryTarget = TargetEnquiry::where(['enquiry_id' => $enquiry->id])->first();
        $target = $request->all()['target'];

        // check if enquiry target is empty and enquiry is not agent, create enquiry target
        if (empty($enquiryTarget) && !$enquiryData['is_agent_enquiry']) {
            $target['enquiry_id'] = $enquiry->id;
            $target['user_id']= $enquiry->user_id;
            TargetEnquiry::create($target);
        } elseif (!empty($enquiryTarget) && !$enquiryData['is_agent_enquiry']) {
            $enquiryData['agent_details'] = '';
            $enquiryTarget->update($target);
        } elseif (!empty($enquiryTarget) && $enquiryData['is_agent_enquiry']) {
            $enquiryData['agent_details'] = '';
            $enquiryTarget->delete();
        }
        $enquiry->update($enquiryData);

        return response()->json(['status' => true, 'message' => 'Enquiry successfully saved.']);
    }

    public function updateEnquiry(Request $request, $enquiryId)
    {

        $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => ['nullable', 'email', 'max:100', 'unique:enquiries,email,' . $enquiryId],
            'mobile_number' => ['required', 'max:30', 'unique:enquiries,mobile_number,' . $enquiryId],
            'study_destination.*' => 'required',
            'last_qualification' => 'required|max:100',
            'year_completion' => 'required|max:20',
            'is_done_ielts' => 'required|max:30',
            'study_sponsor' => 'required|max:50',
            'source_of_visit' => 'required|max:50',
            'user_id' => 'required_if:source_of_visit,Any Referral',
        ], [
            'source_of_visit.required' => 'How did hear about us? field is required.',
            'is_done_ielts.required' => 'Have you done IELTS? field is required.',
            'study_sponsor.required' => 'Who will sponsor your studies? field is required.',
            'study_destination.*.required' => 'Your preferred study destination field is required.',
            'email.unique' => 'Email is already registered.',
            'mobile_number.unique' => 'Mobile number is already registered.',
            'user_id.required_if' => 'Referral selection is required.',
        ]);

        $studies = '';
        foreach ($request->study_destination as $study) {
            $studies .= $study . ',';
        }

        $request->request->add(['study_destination' => rtrim($studies, ',')]);
        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->update($request->all());

        return response()->json(['status' => true, 'message' => 'Enquiry successfully saved.']);
    }

    public function sendInvoice(Request $request)
    {
         try {
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $payments = Payment::where('enquiry_id', $request->enquiry_id)->get();
        $count = Payment::where('enquiry_id', $request->enquiry_id)->count();

        $name = 'public/invoice-' . $enquiry->id . '.pdf';
        $data = [
            'id' => $enquiry->id,
            'email' =>  $enquiry->email,
            'name' => $enquiry->first_name." ".$enquiry->last_name,
        ];

        $token = base64_encode(json_encode($data));
        $invoice = [];
        $invoice['remaining_fees'] = $enquiry->remaining_fees;
        $invoice['total_collected_fees'] = $enquiry->total_collected_fees;
        $invoice['total_fees'] = $enquiry->total_fees;
        $invoice['business_details'] = $this->invoiceBusiness();
        $invoice['customer_details'] = $this->customerBusiness($enquiry);
        $invoice['items'] = $this->addItems($payments);
        $invoice['name'] = 'Invoice';
        $invoice['date'] = date('Y-m-d');
        $invoice['number'] = $enquiry->id;
        $invoice['notes'] = $this->notes();
        $invoice['footnote'] = $this->footnote();
        $invoice['logo'] = asset('assets/images/hs-logo-50.png');
        
        $this->generate('invoices.default', $invoice, $name, $token);
        // $request->email

       if ($count === 1) {
           Mail::to($request->email)->send(new SendinvoicePDF($name, $enquiry,$token));
           Mail::to(['registrations@hsconsultants.net','karachi4@hsconsultants.net'])->send(new SendinvoicePDF($name, $enquiry,$token));
           
           Storage::delete($name);
           return response()->json(['status' => true, 'message' => 'Invoice successfully sent.']);

       } else{
            Mail::to($request->email)->send(new SendNextInvoice($name, $enquiry));
            Mail::to(['registrations@hsconsultants.net','karachi4@hsconsultants.net'])->send(new SendNextInvoice($name, $enquiry));

            Storage::delete($name);
            return response()->json(['status' => true, 'message' => 'Invoice successfully sent.']);
        }
      }catch (\Exception $e) {
        // Log the error
        Log::error('Login Error: '.$e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        // Return safe response
        return response()->json([
            'message' => 'Something went wrong. Please try again later.',
            'error' => $e->getMessage(), // Remove in production if sensitive
        ], 500);
    } 
    }
    public static function generate($template, $invoice, $name)
    {
        $template = strtolower($template);

        $options = new Options();

        $options->set('isRemoteEnabled', true);
        $options->set('isPhpEnabled', true);

        $pdf = new Dompdf($options);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ]);

        $pdf->setHttpContext($context);

        $pdf->loadHtml(View::make($template, ['invoice' => $invoice]));
        $pdf->render();

        Storage::put($name, $pdf->output());
    }

    public function formatCurrency()
    {
        $currencies = json_decode(file_get_contents('/../Currencies.json'));
        $currency = $this->currency;

        return $currencies->$currency;
    }

    public function notes()
    {
        return 'This is a computer generated receipt. Amount received is non-refundable, the information contain in this documents computer generated with no legal validity.';
    }
    public function footnote()
    {
        return 'Thank you for acquiring our services. For any feedback and query write us at info@hsconsultants.net';
    }
    public function addItems($payments)
    {
        $items = [];
        $ammount = 1;
        foreach ($payments as $key => $payment) {
            $name = $payment->purpose . '(' . $payment->date . ')';
            $price = $payment->amount;
            $item = [
                'name' => $name,
                'price' => $price,
                'ammount' => $ammount,
                'totalPrice' => number_format(bcmul($price, $ammount, 2), 2),
            ];
            $items[$key] = $item;
        }
        return $items;
    }

    public function invoiceBusiness()
    {

        return [
            'name' => ' (Pvt) Ltd.',
            'phone' => '(021) 35317836',
            'location' => '92-C, Mezzanine Floor, Phase-II, Extension Khayaban-e-Ithehad، Karachi',
            'city' => 'Karachi',
            'country' => 'Pakistan',
        ];
    }

    public function customerBusiness($enquiry)
    {

        return [
            'name' => $enquiry->first_name . ' ' . $enquiry->last_name,
            'phone' => $enquiry->mobile_number,
            'zip' => $enquiry->postal_code,
            'city' => $enquiry->city,
            'country' => $enquiry->country,
        ];
    }
    public function chagneStatus(Request $request)
    {
        $request->validate([
            'status' => 'required',
            'enquiry_id' => 'required',
        ]);
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->status = $request->status;
        $enquiry->save();
        $this->saveActivity($request->status, $request->enquiry_id, 'None');

        return response()->json(['status' => true, 'message' => 'Enquiry status successfully updated.']);
    }

    public function changeTargetStatus(Request $request)
    {
        $request->validate([
            'target_status' => 'required',
            'enquiry_id' => 'required', 
        ]);
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->target_status = $request->target_status;
        $enquiry->save();

        $this->saveActivity($request->target_status, $request->enquiry_id, 'target');

        return response()->json(['status' => true, 'message' => 'Target status successfully updated.']);
    }

    public function changeVisaStatus(Request $request)
    {
        $request->validate([
            'visa_status' => 'required',
            'enquiry_id' => 'required',
        ]);
        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->visa_status = $request->visa_status;
        $enquiry->save();

        $this->saveActivity($request->visa_status, $request->enquiry_id, 'visa-center');

        return response()->json(['status' => true, 'message' => 'Visa status successfully updated.']);
    }

    public function updateProcessStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'process_status' => 'required',
        ]);
        $enquiry = Enquiry::findOrFail($request->id);
        $enquiry->process_status = $request->process_status;
        $enquiry->save();

        return response()->json(['status' => true, 'message' => 'Enquiry status successfully updated.']);
    }

    public function visaCenterUpdate(Request $request, $enquiryId)
    {
        $request->validate([
            'program' => ['required'],
            'program_study' => ['required'],
            'university_id' => ['required'],
            'country_id' => ['required'],
            'pathway' => ['required'],
        ]);

        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->update($request->all());

        return response()->json(['status' => true, 'message' => 'Enquiry successfully saved.']);
    }

    public function moveToVisaCenter(Request $request, $enquiryId)
    {
        $request->validate([
            'program' => ['required'],
            'program_study' => ['required'],
            'university_id' => ['required'],
            'other_university' => ['required_if:university_id,202', 'nullable', 'string', 'max:255'],
            'country_id' => ['required'],
            'pathway' => ['required'],
            'student_id'=> ['required'],
            'pasport_number'=> ['required'],
            'date_of_birth'=> ['required']
        ]);
     
        $request->request->add(['visa_status' => 'Deposit Paid', 'process_status' => 'visa-center']);
        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->update($request->all());

        // Deleteing lead from the target
        // TargetEnquiry::where([
        //     'enquiry_id' => $enquiry->id,
        // ])->delete();

        $this->saveActivity('Deposit Paid', $enquiryId, 'visa-center');

        return response()->json(['status' => true, 'message' => 'Enquiry successfully moved.']);
    }

    public function visaCenterLeadRevertBackToTarget(Request $request)
    {

        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->process_status = 'target';
        $enquiry->target_status = 'Application Processing';
        $enquiry->save();

        $this->saveActivity('Application Processing', $request->enquiry_id, 'target');

        return response()->json(['status' => true, 'message' => 'Enquiry successfully reverted back to target']);
    }

    public function sendNotifications($counselorId, $enquiry)
    {
        $counselor = User::find($counselorId);
        $counselor->notify(new EnquiryCounselorAssigned($enquiry, $counselor));

        if ($enquiry->email != null) {
            Mail::to($enquiry->email)
                ->send(new CounselorProfile($counselor, $enquiry));
        }

        $message = 'Hi, We have appointed a dedicated counselor ' . $counselor->name . ' ' . $counselor->hs_mobile . ' to assist you with your query.Regards,HS Consultants';
        sendMessage($enquiry->mobile_number, $message);

        $counselr_number = substr($counselor->hs_mobile, 1);
        $counselor_to = '92' . $counselr_number;
        $message = 'You have been assigned a new lead on the portal. Student Name: ' . $enquiry->first_name . ' ' . $enquiry->last_name . '  Student Number: ' . $enquiry->mobile_number . ' Contact the lead immediately';
        $status = sendMessage($counselor_to, $message);
        Notification::route('mail', config('app.hs_email'))->notify(new EnquiryCounselorAssigned($enquiry, $counselor));
    }

    public function saveActivity($activity, $enquiryId, $processStatus)
    {
        EnquiryActivityLog::updateOrCreate([
            'enquiry_id' => $enquiryId,
        ], [
            'enquiry_id' => $enquiryId,
            'activity' => $activity,
            'process_status' => $processStatus,
            'user_id' => auth()->id(),
            'date' => date('Y-m-d'),
        ]);
    }

    public function selectionEnquriries(Request $request)
    {
        $user = auth()->user();
        $isCounselor = $user->hasRole('Counselor');
        $enquiries = Enquiry::query()
            ->with('user:id,name,sur_name')
            ->select('id', 'user_id','first_name', 'last_name','agent_details','is_agent_enquiry','total_fees','process_status','discount','waveoff')
            ->withSum('payments', 'amount')
            ->where('target_status', '!=', 'Withdraw')
            ->applyFilters($request)
            ->latest()
            ->get()->each(function ($item) { 
                $item->append(['remaining_fees']);
            });
        return new EnquiriesResources($enquiries);
    }

    public function enquiryDetails(Request $request, $enquiryId){

        return Enquiry::with([
            'user:id,name,sur_name', 'university:id,title','country:id,name',
        ])->findOrFail($request->id);
    }

    public function importEnquiries(Request $request){

        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'mimes:xlsx, xls']
            ]);
            Excel::import(new LeadsImport($request->event_id), $request->file('file'), null, \Maatwebsite\Excel\Excel::XLSX);

            return response()->json([
                'status' => true,
                'message' => 'Leads Successfully imported.',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Please upload Excel file',
        ], 500);
    }

    public function updatePaymentStatus(Request $request){

        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        if($request->status == 'waived'){
            $enquiry->is_payment_waived = 1;
        }else if($request->status == 'cleared'){
            $enquiry->is_payment_cleared = 1;
        }
        $enquiry->save();
        return response()->json(['status' => true, 'message' => 'Enquiry payment status successfully updated.']);
    }
    public function pathwayVisaHolder(Request $request,$id){
        $enquiries = Enquiry::query()
        ->with([
            'province',
            'country:id,name',
            'user:id,name',
            'target_enquiry.target',
        ])
        ->where('pathway','!=',"NO")
        ->where('pathway','!=',"")
        ->where('user_id',$id)
        ->withSum('payments', 'amount')
        // ->applyFilters($request)
        ->latest()
        ->get()->each(function ($item) {
            $item->append(['dues_status','payment_clear_status']);
        });

    return new EnquiriesResources($enquiries);
    }
    public function UniversityVisaHolder(Request $request,$id){
        $enquiries = Enquiry::query()
        ->with([
            'province',
            'country:id,name',
            'user:id,name',
            'target_enquiry.target',
        ])
        // ->where('pathway',"NO")
        // ->orWhere('pathway',"")
        // ->where('user_id',$id)
        ->withSum('payments', 'amount')
        ->where('user_id',$id)
        ->where('visa_status','visa Grant')
        ->where(function($query) {
            $query->where('pathway',"NO")
            ->orWhere('pathway', NULL);
            })
        // ->applyFilters($request)
        ->latest()
        ->get()->each(function ($item) {
            $item->append(['dues_status','payment_clear_status']);
        });

    return new EnquiriesResources($enquiries);
    }
    public function movetoVisaGrant(Request $request, $enquiryId){
        $request->validate([
            'visa_date' => ['required'],
            // 'reference_number' => ['required'],
        ]);

        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->update([
            'enrollment_number'=>$request->enrollment_number,
            'visa_date'=>$request->visa_date,
            'reference_number'=>$request->reference_number
        ]);
        // $enquiry->update($request->all());
        return response()->json([
            'status'=>200,
            'message'=>"Records updated successfully"
        ]);
    }

    public function testleads(Request $request){
        $enq = Enquiry::query()
        ->with([
            'event:id,name',
            'country:id,name',
            'user:id,name',
        ])
        ->applyFilters($request)
        ->latest()
        ->get();

    return response()->json([
        'status'=>200,
        'data'=>$enq
    ]);
    }
     public function ApproveCommission(Request $request,$id){
        $approve=Enquiry::where('id',$id)->update([
            'councelor_commission'=> 'true' , 
            'commission_amount' => $request->amount
        ]);
        return response()->json([
            'status'=>200,
            'message'=>"Commission Approved"
        ]);
     }

     public function UpdateRecord(Request $request,$id){
        
        if($request->intake_month != ""){
            $update=Enquiry::where('id',$id)->update([
                'reference_number'=>$request->ref,
                'visa_date'=>$request->visa,
                'date_of_birth'=>$request->dob,
                'student_id'=>$request->std_id
            ]);
            if($update == 1){
            $data=TargetEnquiry::where('enquiry_id',$id)->first();
            if(isset($data->enquiry_id)){
                $intake_month=$request->intake_month+1;
                $targett=Target::where('province_id',$request->province)
                ->whereMonth('start_month','<=', $intake_month)
                ->whereMonth('end_month','>=',$intake_month)
                ->where('year',$request->intake_year)->first();
                $updatetarget=TargetEnquiry::where('enquiry_id',$id)->update([
                    'intake_month'=>$request->intake_month,
                    'intake_year'=>$request->intake_year,
                    'target_id'=>$targett->id
                ]);
        
                return response()->json([
                    'status'=>200,
                    'message'=>"Data has been updated"
                ]);
            }else{
                $intake_month=$request->intake_month+1;
                $target=Target::where('province_id',$request->province)
                ->whereMonth('start_month','<=', $intake_month)
                ->whereMonth('end_month','>=',$intake_month)
                ->where('year',$request->intake_year)->first();
                $updatetarget=TargetEnquiry::create([
                    'province_id'=>$request->province,
                    'target_id'=>$target->id,
                    'enquiry_id'=>$id,
                    'intake_month'=>$request->intake_month,
                    'intake_year'=>$request->intake_year,
                    'user_id'=>$request->uid
                ]);
        
                return response()->json([
                    'status'=>200,
                    'message'=>"Data has been updated",
                    'data'=>$target,
                    'id'=>$target->id
                ]);
            }
            
            }else{
                return response()->json([
                    'status'=>403,
                    'message'=>"Something went wrong, can't update enquiry record"
                ]);
            }
        }else{
            $update=Enquiry::where('id',$id)->update([
                'reference_number'=>$request->ref,
                'visa_date'=>$request->visa,
                'date_of_birth'=>$request->dob,
                'student_id'=>$request->std_id
            ]);
            if($update == 1){
                $updatetarget=TargetEnquiry::where('enquiry_id',$id)->update([
                    'intake_month'=>$request->intake_month,
                    'intake_year'=>$request->intake_year,
                ]);
        
                return response()->json([
                    'status'=>200,
                    'message'=>"Data has been updated"
                ]);
            }else{
                return response()->json([
                    'status'=>403,
                    'message'=>"Something went wrong, can't update enquiry record"
                ]);
            }
        }
       
     }
     public function CommiApproved(){
        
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
            ->where('councelor_commission','true')
            ->orderBy('id','DESC')
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });
     
     return new EnquiriesResources($enquiries);

    }

    public function bondAgent(Request $request){
        if($request->id != ""){
            $ag=Agent::where('ag_id',$request->uid)->first();
            Enquiry::where('id',$request->id)->update([
                'agent_id'=>$request->uid,
                'agent_details'=>$ag->company_name
            ]);
            Application::where('enquiry_id',$request->id)->update([
                'agent_details'=>$ag->company_name,
                // 'fnut'=>
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Data has been updated"
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
            ]);
        }
    }

    public function staff_commission(Request $request){
         $enquiries = Enquiry::query()
            ->with([
                'province',
                'country:id,name',
                'university:id,title',
                'user:id,name',
                'target_enquiry.target',
            ]) 
            ->withSum('payments', 'amount')
            ->where('process_status','visa-center')
            ->where('visa_status','visa Grant')
            ->where('user_id','!=',34)
            // ->where('councelor_commission','true')
            ->orderBy('id','DESC')
            ->applyFilters($request)
            ->latest()
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });
     
     return new EnquiriesResources($enquiries);
    }

    public function callCenterLeads(Request $request){
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'mimes:xlsx, xls']
            ]);
            Excel::import(new CallCenterLeadsImport($request->event_id), $request->file('file'), null, \Maatwebsite\Excel\Excel::XLSX);

            return response()->json([
                'status' => true,
                'message' => 'Leads Successfully imported.',
            ]);
        }
        return response()->json([
            'status' => false,
            'message' => 'Please upload Excel file',
        ], 500);
    }
    public function getcall_leads(Request $request){
        $userIds = User::where('branch_manager_id', 58)->pluck('id')->toArray();

        $en = Enquiry::query()
        ->with([
            'province',
            'event:id,name',
            'country:id,name',
            'user:id,name',
        ])
        ->whereIn('user_id', $userIds) 
        ->applyFilters($request)
        ->latest()
        ->get();
        return response()->json([
            'status' => 200,
            'data' => $en,
        ]);

        $call_leads=CallLead::with([
            'province',
            'event:id,name',
            'country:id,name',
            'user:id,name',
        ])->get();
        // return new EnquiriesResources($call_leads);
        return response()->json([
            'status' => 200,
            'data' => $call_leads,
        ]);
    }

    public function otherLeads(Request $request,$branchManagerId)
    {
        $userIds = User::where('branch_manager_id', $branchManagerId)->pluck('id')->toArray();

            $en = Enquiry::query()
            ->with([
                'province',
                'event:id,name',
                'country:id,name',
                'user:id,name',
            ])
            ->whereIn('user_id', $userIds) 
            ->applyFilters($request) 
            ->latest()
            ->get();
            return response()->json([
                'status' => 200,
                'data' => $en,
                'data2'=>$userIds
            ]);
    }

    public function moveToAgentVisaGrant(Request $request, $enquiryId)
    {
        $request->validate([
            'program' => ['required'],
            'program_study' => ['required'],
            'university_id' => ['required'],
            'country_id' => ['required'],
            'pathway' => ['required'],
            'student_id'=> ['required'],
            'pasport_number'=> ['required'],
            'date_of_birth'=> ['required']
        ]);

        $request->request->add(['visa_status' => 'Visa Grant', 'process_status' => 'visa-center']);
        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->update($request->all());

        // Deleteing lead from the target
        // TargetEnquiry::where([
        //     'enquiry_id' => $enquiry->id,
        // ])->delete();

        $this->saveActivity('Visa Grant', $enquiryId, 'visa-center');

        return response()->json(['status' => true, 'message' => 'Enquiry successfully moved.']);
    }

    public function AddLead(Request $request){

        $name   = $request->name;
        $region = $request->region;

        // Region -> reception contact number + counsellor pool (user ids).
        // round_robin = false  ->  no one-by-one rotation for that region;
        //                          any pool counsellor can be assigned any number of times.
        $regionMap = [
            1 => ['number' => '03000342918', 'userIds' => [18, 43],     'round_robin' => true],
            2 => ['number' => '03000909222', 'userIds' => [23, 49, 73], 'round_robin' => true],
            3 => ['number' => '03000342998', 'userIds' => [61, 70],     'round_robin' => false],
            4 => ['number' => '03000342911', 'userIds' => [71, 72],     'round_robin' => true],
        ];

        if (empty($request->first_name) || !isset($regionMap[$region])) {
            return response()->json([
                "status"  => 403,
                "message" => "Please fill required fields",
            ]);
        }

        $number        = $regionMap[$region]['number'];
        $userIds       = $regionMap[$region]['userIds'];
        $useRoundRobin = $regionMap[$region]['round_robin'];

        // Counsellor the front desk explicitly selected (may be null).
        $selectedUserId = $request->username !== null ? (int) $request->username : null;

        $enquiryExists = $request->email
            ? Enquiry::where('email', $request->email)->exists()
            : false;
        $leadExists = $request->email
            ? WalkinLead::where('email', $request->email)->exists()
            : false;

        if ($enquiryExists || $leadExists) {
            return response()->json([
                "status"  => 403,
                "message" => "Email Already Exists",
            ]);
        }

        /*
         * Assignment rules:
         *
         *  - If the front desk selected a counsellor who is NOT in this region's
         *    pool, honour that pick directly. Those users are outside the rotation
         *    ("the race") and can receive any number of leads.
         *
         *  - If the region is not round-robin (e.g. region 3), there is no
         *    one-by-one condition: honour the selected counsellor if given,
         *    otherwise pick any pool counsellor. The `assign_check` flag is
         *    never touched, so every counsellor stays freely assignable.
         *
         *  - Otherwise the lead goes through the region's round-robin pool. Each
         *    pool counsellor carries an `assign_check` flag; a lead goes to the
         *    next counsellor in the configured order whose flag is still 0. Once
         *    every pool member has been used (all flags = 1) the pool is reset to
         *    0 and the next round starts again from the first id. Within a round
         *    no pool id is used twice.
         */
        if ($selectedUserId !== null && (!$useRoundRobin || !in_array($selectedUserId, $userIds, true))) {
            $assignToUserId = $selectedUserId;
        } elseif (!$useRoundRobin) {
            $assignToUserId = $userIds[array_rand($userIds)];
        } else {
            $assignedUserIds = HsEmployee::whereIn('user_id', $userIds)
                ->where('assign_check', 1)
                ->pluck('user_id')
                ->map(function ($id) { return (int) $id; })
                ->all();

            // Safety net: pool already fully assigned (or left inconsistent) -> new round.
            if (count($assignedUserIds) >= count($userIds)) {
                HsEmployee::whereIn('user_id', $userIds)->update(['assign_check' => 0]);
                $assignedUserIds = [];
            }

            // Pick the next free counsellor, preserving the configured order.
            $assignToUserId = null;
            foreach ($userIds as $uid) {
                if (!in_array($uid, $assignedUserIds, true)) {
                    $assignToUserId = $uid;
                    break;
                }
            }

            if ($assignToUserId === null) {
                return response()->json([
                    "status"  => 403,
                    "message" => "No counsellor available for this region",
                ]);
            }

            // Mark this counsellor as used for the current round.
            HsEmployee::where('user_id', $assignToUserId)->update(['assign_check' => 1]);

            // If that was the last free counsellor, reset the pool for the next round.
            $assignedCount = HsEmployee::whereIn('user_id', $userIds)
                ->where('assign_check', 1)
                ->count();
            if ($assignedCount >= count($userIds)) {
                HsEmployee::whereIn('user_id', $userIds)->update(['assign_check' => 0]);
            }
        }

        $createLead = WalkinLead::create([
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'mobile'          => $request->mobile,
            'email'           => $request->email,
            'qualification'   => $request->qualification,
            'destination'     => $request->country,
            'source_of_visit' => $request->social_source,
            'region'          => $region,
            'user_id'         => $assignToUserId,
            'added_by'        => $request->user_id,
        ]);

        if (!$createLead) {
            return response()->json([
                'status'  => 403,
                'message' => 'Lead could not be created',
            ]);
        }

        $pdf  = App::make('dompdf.wrapper');
        $view = view('invoices.welcome_email', compact('name'))->render();
        $pdf->loadHTML($view);
        $pdfData = $pdf->output();
        $pdfsData[0]['pdf']  = $pdfData;
        $pdfsData[0]['name'] = $name;

        if ($request->email) {
            Mail::to([$request->email])->send(new WelcomeEmail($pdfsData, $name, $number));
            Mail::to(['hs.mahakhan@gmail.com'])->send(new WelcomeEmail($pdfsData, $name, $number));
        }

        $message = "Hi ".$name.",Thank you for visiting HS Consultants Pvt Ltd today! It was great meeting you and discussing your study abroad goals. We're excited to assist you in achieving your academic dreams. you can visit our website www.hsconsultants.net.Feel free to contact us directly at ".$number.". Best regards,HS Consultants Pvt Ltd";
        $userTo2     = '923022751104';
        $user_number = substr($request->mobile, 1);
        $user_to     = '92'.$user_number;
        sendMessage($userTo2, $message);

        return response()->json([
            "status"  => 200,
            "message" => "Email Sent",
        ]);
    }
public function WalkInLead(Request $request)
{
    $filters = $request->all();

    $leads = WalkinLead::with(['branch','user'])
        ->applyFilters($filters)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        "status" => 200,
        "data" => $leads,
    ]);
}


    public function UpdateLeadStatus(Request $request,$id){
        WalkinLead::where('id',$id)->update([
            'status'=>$request->status
        ]);

        return response()->json([
            "status"=>200,
            "message"=>"Updated Successfully"
        ]);
    }
    public function uploadSwift(Request $request){
        $file = $request->file('file');
        if ($file !== null) {
                    $filename = $file->getClientOriginalName();
                    Storage::disk('public')->put('swift_copy/'.$filename, file_get_contents($file));
                    Enquiry::where('id',$request->enquiry_id)->update([
                        'swift_copy'=>$filename,
                        'payment_date'=>$request->pay_date,
                    ]);
                    return response()->json([
                        "status"=>200,
                        "message"=>"Updated Successfully"
                    ]);      
        }else{
            return response()->json([
                "status"=>403,
                "message"=>"Data cam't be null"
            ]);  
        }
    }

    public function updateStatus(Request $request){
        
        Enquiry::where('id',$request->enquiry_id)->update([
            'target_update'=>$request->target_status
        ]);
        return response()->json([
            "status"=>200,
            "message"=>"Updated Successfully"
        ]);  
    }
    public function addWhatsappLead(Request $request){
        $email = $request->email;
        $token=0;
        $province_id=0;
        $enquiryExists = Enquiry::where('email', $email)->exists();
        $leadExists = WhatsappLead::where('email', $email)->exists();
        if($email){
            if($request->branch_id == 4){
                $province_id=3;
            }else{
                $province_id=$request->branch_id;
            }
            $token= Str::random(16);
            if (!$enquiryExists && !$leadExists) {
                
                WhatsappLead::create([
                    'first_name'=> $request->first_name,
                    'last_name'=> $request->last_name,
                    'email'=> $request->email,
                    'mobile_number'=> $request->mobile_number,
                    'last_qualification'=> $request->last_qualification,
                    'study_destination'=> $request->study_destination,
                    'user_id'=> $request->user_id,
                    'province_id'=> $province_id,
                    'branch_id'=> $request->branch_id,
                    'social_source'=> $request->social_source,
                    'type'=> $request->leadtype,
                    'reason'=> $request->description,
                    'token'=>$token
                ]);
                if($request->leadtype ==="Potential" || $request->leadtype === "Average"){
                    $enquiry = Enquiry::create([
                        'first_name'=>$request->first_name,
                        'last_name'=>$request->last_name,
                        'user_id'=>$request->user_id,
                        'mobile_number'=>$request->mobile_number,
                        'email'=>$request->email,
                        'process_status'=>"None",
                        'social_source'=>$request->social_source,
                        'source_of_visit'=>$request->social_source, 
                        'province_id'=>$province_id,
                        'branch_id'=>$request->branch_id,
                        'study_destination'=>$request->study_destination,
                        'last_qualification'=>$request->last_qualification,
                        'token'=>$token
                    ]);
                    $this->sendNotifications($request->user_id, $enquiry);
                    
                }
                return response()->json([
                    "status"=>200,
                    "message"=>"Added Successfully",
                    "data"=>$request->all()
                ]);  
            }else{
                return response()->json([
                    "status"=>403,
                    "message"=>"Email is already registered",
                    "data"=>$email." ". $enquiryExists." ".$leadExists,
                ]); 
            }
        }else{
            WhatsappLead::create([
                'first_name'=> $request->first_name,
                'last_name'=> $request->last_name,
                'email'=> $request->email,
                'mobile_number'=> $request->mobile_number,
                'last_qualification'=> $request->last_qualification,
                'study_destination'=> $request->study_destination,
                'user_id'=> $request->user_id,
                'province_id'=> $request->province_id,
                'branch_id'=> $request->branch_id,
                'social_source'=> $request->social_source,
                'type'=> $request->leadtype,
                'reason'=> $request->description,
                'token'=>$token
            ]);
            return response()->json([
                "status"=>200,
                "message"=>"Added Successfully",
                "data"=>$request->all()
            ]);
        }
    }

    public function updateWhatsappLead(Request $request, $id){
        $lead = WhatsappLead::find($id);
        if (!$lead) {
            return response()->json([
                "status"=>404,
                "message"=>"Lead not found",
            ]);
        }

        $province_id = $lead->province_id;
        if ($request->has('branch_id')) {
            $province_id = $request->branch_id == 4 ? 3 : $request->branch_id;
        }

        $lead->update([
            'first_name'=> $request->first_name,
            'last_name'=> $request->last_name,
            'email'=> $request->email,
            'mobile_number'=> $request->mobile_number,
            'last_qualification'=> $request->last_qualification,
            'study_destination'=> $request->study_destination,
            'user_id'=> $request->user_id,
            'province_id'=> $province_id,
            'branch_id'=> $request->branch_id,
            'social_source'=> $request->social_source,
            'type'=> $request->leadtype,
            'reason'=> $request->description,
        ]);

        return response()->json([
            "status"=>200,
            "message"=>"Updated Successfully",
            "data"=>$lead,
        ]);
    }

    public function whatsappLeads(Request $request){
        $perPage = $request->input('per_page', 50);
            $baseQuery = WhatsappLead::with([
                'branch',
                'province',
                'user:id,name',
            ])->applyFilters($request);

            // Clone for counts (no pagination here)
            $countsQuery = (clone $baseQuery);

            // Get counts for each type
            $typeCounts = $countsQuery
                ->selectRaw("type, COUNT(*) as count")
                ->groupBy('type')
                ->pluck('count', 'type');

            // Get total filtered records (before pagination)
            $totalFiltered = (clone $baseQuery)->count();

            // Now paginate
            $whatsapp_leads = $baseQuery->latest()->paginate($perPage);

            // Attach extra meta info to response
            return response()->json([
                'data' => $whatsapp_leads->items(),
                'meta' => [
                    'current_page' => $whatsapp_leads->currentPage(),
                    'last_page' => $whatsapp_leads->lastPage(),
                    'per_page' => $whatsapp_leads->perPage(),
                    'total_paginated' => $whatsapp_leads->total(),
                    'total_filtered' => $totalFiltered,
                    'type_counts' => $typeCounts,
                ],
            ]);
        }
        public function MoveLead(Request $request){
            
        }
        public function getInstaLeads(){
            $en = Enquiry::query()
                ->with([
                    'branch',
                    'province',
                    'event:id,name',
                    'country:id,name',
                    'user:id,name',
                ])
                ->where(function ($query) {
                    $query->where('user_id', '!=', 34)
                        ->orWhereNull('user_id');
                })
                ->where(function ($query) {
                    $query->where('social_source',"Instagram*")
                        ->orWhere('source_of_visit',"Instagram*");
                })
                ->latest()
                ->get();

        return $en;
        }

        public function enquirySummary(Request $request)
        {
            $list = [
                    'Digital Social Media',
                    'Referral',
                    'Instagram',
                    'Instagram*',
                    'Facebook',
                    'Facebook*',
                    'Linkedin',
                    'Youtube',
                    'Google',
                    'Friends and Family',
                    'SMS',
                    'Sign Board',
                    'HS Website',
                    'Visit Visa',
                    'Family & Friends',
                    'Any Referral',
                    'Others',
                    'Social Media/Facebook/Instagram/Tiktok'
                ];

            $socialSources =  Enquiry::query()
            ->where('process_status',"None")
            ->where('created_at', '>=', '2022-01-01 00:00:00')
            ->where(function ($query) {
                $query->where('user_id', '!=', 34)
                    ->orWhereNull('user_id');
            })
            ->selectRaw("
            CASE 
            " . collect($list)->map(function ($item) {
                return "WHEN (social_source = '{$item}' OR source_of_visit = '{$item}') THEN '{$item}'";
            })->implode(' ') . "
            ELSE 'Extra'
            END as category,
            COUNT(*) as total
            ")
            ->applyFilters($request)
            ->groupBy('category')
            ->pluck('total', 'category');

         
            $statuses = Enquiry::select('status', DB::raw('count(*) as total'))
            // ->whereIn('status', ['Follow Up','Closed', 'Open', 'Registered','WhatsApp Follow Up','Important','Not Attend Call','Mobile Off','Most Urgent','No Response','Future Student','Visited'])
            ->where('process_status',"None")
             ->where('created_at', '>=', '2022-01-01 00:00:00')
             ->where(function ($query) {
                $query->where('user_id', '!=', 34)
                      ->orWhereNull('user_id');
            })
            ->applyFilters($request)
            ->groupBy('status')
            ->pluck('total', 'status');
            

            return response()->json([
                'social_sources' => $socialSources,
                'status_counts' => $statuses,
            ]);
        }

        public function targetSummary(Request $request){
            $targetStatusCounts = Enquiry::select('target_status', DB::raw('COUNT(*) as total'))->applyFilters($request)
            ->where('process_status', 'target')
            ->groupBy('target_status')
            ->pluck('total', 'target_status');

            
            return response()->json([
                'targets' => $targetStatusCounts,
            ]);
        }

        public function registrationAudit(){
        $data=Enquiry::query()
                ->with([
                    'branch',
                    'province',
                     'user:id,name',
                     'payment'
                ]);
                
         return response()->json([
                'status' => 200,
                "data"=> $data
            ]);
    }

    public function getInterviewHistory(Request $request){
        // $data=InterviewHistory::get();
        // return response()->json([
        //     'status' => 200,
        //     "data"=> $data
        // ]);
        $targetId = $id ?? $request->query('id');

    if (!$targetId) {
        return response()->json(['message' => 'ID is missing'], 400);
    }
            $data = InterviewHistory::where('enquiry_id', $targetId)
                ->with([
                    'enquiry:id,first_name,last_name',
                ])
                ->applyFilters($request)
                ->latest()
                ->get();
        return response()->json([
            'status' => 200,
            "data"=> $data
            ]);
            }
            
    public function addInterviewHistory(Request $request){ 
                $request->validate([
                    'meeting_date' => ['required'],
                    'attended_date' => ['required'],
                    'meeting_mode' => ['required'],
                    'meeting_details' => ['required'],
                    'duration' => ['required']
                    ]);
        $session = Enquiry::findOrFail($request->enquiry_id);
        $counselor = User::find($session->user_id);
       
      $data = [
                'meeting_date'=>$request->meeting_date,
                'attended_date'=>$request->attended_date,
                'meeting_mode'=>$request->meeting_mode,
                'meeting_details'=>$request->meeting_details,
                'duration'=>$request->duration,
            ];
        if($request->selectedFile != null){
            try {
            $file = $request->file('selectedFile');
            $filename = $file->getClientOriginalName();
            Storage::disk('public')->put('interview_history/'.$filename, file_get_contents($file));
           $history= InterviewHistory::create([
                "enquiry_id"=>$request->enquiry_id,
                'meeting_date'=>$request->meeting_date,
                'attended_date'=>$request->attended_date,
                'meeting_mode'=>$request->meeting_mode,
                'meeting_details'=>$request->meeting_details,
                'duration'=>$request->duration,
                'attachment'=>$filename
            ]);
            $dataEnc = [
                    'interview_id' => $history->id,
                    'enquiry_id' => $session->id,
                    "counselor" =>$counselor
            ];
             $tokenId = base64_encode(json_encode($dataEnc));
                $url = URL::temporarySignedRoute(
                'interview.confirm', 
                now()->addDays(1), 
                ['id' => $tokenId]);
        // Generate a secure signed URL valid for 3 days

        Mail::to($session->email)->send(new InterviewReview($session, $url, $data, $counselor,$dataEnc));
        Mail::to("karachi4@hsconsultants.net")->send(new InterviewReview($session, $url,$data, $counselor,$dataEnc));

        Log::info('Interview confirmation email sent successfully', [
            'interview_id' => $history->id,
            'student_email' => $session->email,
            'student_name'  => $session->first_name, 
            'counselor'     => $session->user_id,
            'sent_at'       => now()->toDateTimeString(),
        ]);
        
        return response()->json([
            'status' => 200,
            "message"=> "Interview history added successfully"
        ]);
         } catch (\Exception $e) {
        // Log the error specifically if it fails
        Log::error('Failed to send interview email', [
            'interview_id' => $history->id,
            'error' => $e->getMessage()
        ]);
            return response()->json([
                'status' => 403,
                "message"=> $e->getMessage()
            ]);
        }
        }else{
             try {
            $history= InterviewHistory::create([
                "enquiry_id"=>$request->enquiry_id,
                'meeting_date'=>$request->meeting_date,
                'attended_date'=>$request->attended_date,
                'meeting_mode'=>$request->meeting_mode,
                'meeting_details'=>$request->meeting_details,
                'duration'=>$request->duration,
                'attachment'=>"No Attachment"
            ]);
            $dataEnc = [
                    'interview_id' => $history->id,
                    'enquiry_id' => $session->id,
                    "counselor" =>$counselor
            ];
             $tokenId = base64_encode(json_encode($dataEnc));
             $url = URL::temporarySignedRoute(
         'interview.confirm', 
         now()->addDays(1), 
         ['id' => $tokenId]
     );
        Mail::to($session->email)->send(new InterviewReview($session, $url, $data, $counselor,$dataEnc));
        
        Mail::to("karachi4@hsconsultants.net")->send(new InterviewReview($session, $url, $data, $counselor,$dataEnc));
        Log::info('Interview confirmation email sent successfully', [
            'interview_id' => $history->id,
            'student_email' => $session->email,
            'student_name'  => $session->first_name,
            'counselor'     => $session->user_id,
            'sent_at'       => now()->toDateTimeString(),
        ]);
         return response()->json([
                'status' => 200,
                "message"=> "Interview history added successfully"
            ]);
        } catch (\Exception $e) {
        // Log the error specifically if it fails
        Log::error('Failed to send interview email', [
            'interview_id' => $history->id,
            'error' => $e->getMessage()
        ]);
            return response()->json([
                'status' => 403,
                "message"=> $e->getMessage()
            ]);
        }
        }
        
    }
}
