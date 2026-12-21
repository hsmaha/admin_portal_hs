<?php

namespace App\Http\Controllers;

use App\Enquiry;
use App\Notifications\EnquiryCounselorAssigned;
use App\User;
use App\MentorshipRegis;
use App\Mail\MentorshipMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
class FormsController extends Controller
{
    //

    public function ucasFormSubmit(Request $request)
    {

        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => ['required', 'email', 'max:100', 'unique:enquiries'],
            'mobile_number' => ['required', 'unique:enquiries'],
            // 'counselling_mode' => 'required',
            // 'program' => 'required',
            'province_id' => 'required',
            'branch_id' => 'required_if:province_id,3',
            'event_id' => 'required',
            'last_qualification' => 'required|max:100',
            'source_of_visit' => 'required|max:50',
            'user_id' => 'required_if:source_of_visit,Any Referral',
        ], [
            'source_of_visit.required' => 'How did hear about us? field is required.',
            'province_id.required' => 'Select Nearest HS Location.',
            'branch_id.required_if' => 'Select Branch.',
            'email.unique' => 'Email is already registered.',
            'mobile_number.unique' => 'Thank You for filling out the form. It seems we have your contact number in our database already. If you feel this is a mistake or want to request a new appointment, please reach out on WhatsApp at 0300 0342925',
            'user_id.required_if' => 'Referral selection is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first(), 'errors' => $validator->errors()]);
        }

        // validate request

        $captchaResponce = $this->validateRecaptchaRequest($request);
        if ($captchaResponce->success != true) {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again.']);
        }

        if ($captchaResponce->score >= 0.3) {
            $data = $validator->validated();
            $data['branch_id'] = \App\Helpers\BranchMapper::resolve($request->province_id, $request->branch_id);
            $data['social_source'] = $data['source_of_visit'];
            $enquiry = Enquiry::create($data);

            if ($request->user_id != null) {
                $counselor = User::find($request->user_id);
                if (strpos($request->mobile_number, '0') !== false) {
                    $student_number = substr($request->mobile_number, 1);
                } else {
                    $student_number = $request->mobile_number;
                }
                $student_to = '92' . $student_number;
                $message = 'Hi, We have appointed a dedicated counselor ' . $counselor->name . ' ' . $counselor->hs_mobile . ' to assist you with your query.Regards,HS Consultants';
                sendMessage($student_to, $message);

                $counselr_number = substr($counselor->hs_mobile, 1);
                $counselor_to = '92' . $counselr_number;
                $message = 'You have been assigned a new lead on the portal. Student Name: ' . $enquiry->first_name . ' ' . $enquiry->last_name . '  Student Number: ' . $enquiry->mobile_number . ' Contact the lead immediately';
                $status = sendMessage($counselor_to, $message);
                Notification::route('mail', config('app.hs_email'))
                    ->notify(new EnquiryCounselorAssigned($enquiry, $counselor));
            }
            return response()->json(['status' => true, 'message' => 'Your enquiry successfully submitted, Our team will get back to your shortly.', 'is_redirect' => $request->is_redirect]);
        } else {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again..']);
        }
    }

    public function ukFormSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => ['required', 'email', 'max:100', 'unique:enquiries'],
            'mobile_number' => ['required', 'unique:enquiries'],
            'province_id' => 'required',
            'branch_id' => 'required_if:province_id,3',
            'event_id' => 'required',
            'last_qualification' => 'required|max:100',
            'other_university' => 'required|max:150',
            'study_destination.*' => 'required',
            'source_of_visit' => 'required|max:50',
        ], [
            'source_of_visit.required' => 'How did hear about us? field is required.',
            'province_id.required' => 'Select Nearest HS Location.',
            'branch_id.required_if' => 'Select Branch.',
            'other_university.required' => 'Last/Current Institution is required.',
            'study_destination.*.required' => 'Your preferred study destination field is required.',
            'email.unique' => 'Email is already registered.',
            'mobile_number.unique' => 'Thank You for filling out the form. It seems we have your contact number in our database already. If you feel this is a mistake or want to request a new appointment, please reach out on WhatsApp at 0300 0342925',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first(), 'errors' => $validator->errors()]);
        }

        $captchaResponce = $this->validateRecaptchaRequest($request);
        if ($captchaResponce->success != true) {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again.']);
        }

        if ($captchaResponce->score >= 0.3) {
            $studies = '';
            foreach ($request->study_destination as $study) {
                $studies .= $study . ',';
            }

            $enquiry = new Enquiry();
            $enquiry->event_id = $request->event_id;
            $enquiry->first_name = $request->first_name;
            $enquiry->last_name = $request->last_name;
            $enquiry->email = $request->email;
            $enquiry->mobile_number = $request->mobile_number;
            $enquiry->last_qualification = $request->last_qualification;
            $enquiry->other_university = $request->other_university;
            $enquiry->study_destination = rtrim($studies, ',');
            $enquiry->source_of_visit = $request->source_of_visit;
            $enquiry->source_link = $request->source_link;
            $enquiry->province_id = $request->province_id;
            $enquiry->branch_id = \App\Helpers\BranchMapper::resolve($request->province_id, $request->branch_id);
            $enquiry->social_source = $request->source_of_visit;
            $enquiry->save();

            return response()->json(['status' => true, 'message' => 'Your enquiry successfully submitted, Our team will get back to your shortly.', 'is_redirect' => $request->is_redirect]);
        } else {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again..']);
        }
    }

    public function sendMessage($mobile, $message)
    {
        $ch = curl_init();

        $msg = urlencode($message);
        curl_setopt($ch, CURLOPT_URL, 'http://csms.dotklick.com/api_sms/api.php?key=' . config('app.sms_key') . '&receiver=' . $mobile . '&sender=HSConsult&msgdata=' . $msg);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch);
        $response = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $response;
    }

    public function validateRecaptchaRequest(Request $request)
    {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $remoteip = $_SERVER['REMOTE_ADDR'];
        $data = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $request->get('recaptcha'),
            'remoteip' => $remoteip,
        ];
        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data),
            ],
        ];
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $resultJson = json_decode($result);

        return $resultJson;
    }

    public function mentorshipFormSubmit(Request $request){
        $validator = Validator::make($request->all(), [
        'first_name'      => 'required|string|max:100',
        'last_name'       => 'required|string|max:100',
        'email'           => 'required|email|max:100|unique:mentorship_regis,email',
        'mobile_number'   => 'required|string|max:20|unique:mentorship_regis,mobile_number',
        'province_id'     => 'required|string|max:50',
        'NIC'             => ['required', 'digits:13', 'unique:mentorship_regis,NIC'], 
        'study_level'     => 'required|string|max:50',
        'address'         => 'required|string|max:255',
        'DOB'             => 'required|date',
        'source_of_visit' => 'required|string|max:50',
        // 'institute'      => 'required|string|max:100',
    ], [
        'first_name.required' => 'First name is required.',
        'last_name.required'  => 'Last name is required.',
        'email.required'      => 'Email address is required.',
        'email.unique'        => 'Email is already registered.',
        'mobile_number.required' => 'Mobile number is required.',
        'mobile_number.unique'   => 'Thank you for filling out the form. We already have your contact number in our database. If this is a mistake, please reach out on WhatsApp at 0300 0342925.',
        'NIC.required'        => 'NIC is required.',
        'NIC.digits'          => 'NIC must be exactly 11 digits.',
        'NIC.unique'          => 'This NIC is already registered.',
        'address.required'    => 'Address is required.',
        'DOB.required'        => 'Date of birth is required.',
        'source_of_visit.required' => 'How did you hear about us? field is required.',
    ]);
    if($request->institute){
        $institute=$request->institute;
    }else if($request->institute2){
        $institute=$request->institute2;
    }
    if ($validator->fails()) {
    return response()->json([
        'status' => 422,
        'errors' => $validator->errors()
    ]);
    }else{

        MentorshipRegis::create([
            "first_name"=>$request->first_name,
            "last_name"=>$request->last_name,
            "email"=>$request->email,
            "mobile_number"=>$request->mobile_number,
            "province_id"=>$request->province_id,
            "NIC"=>$request->NIC,
            "institute"=>$institute,
            "semester"=>$request->semester,
            "address"=>$request->address,
            "source_of_visit"=>$request->source_of_visit,
            "study_level"=>$request->study_level,
            "date_of_birth"=>$request->DOB,
        ]);
        $name=$request->first_name." ".$request->last_name;
        $message="Registration confirmation - HS Consultants' Mentorship program 
            Thank you for registering for the Mentorship ICE 2025 powered by HS Consultants (Pvt) Ltd

            - Please note that final selection is based on a screening interview. 
            - Our representative will contact you with details
            - On selection, you will receive a confirmation email with account details to deposit your fee.

            for more information contact sara@hsconsultants.net or 0300-0342998";
        sendMessage($request->mobile_number, $message);
        Mail::to($request->email)->send(new MentorshipMail($name));
        return response()->json([
            'status' => 200,
            'message', 'Form submitted successfully!']);
        }

    }
}
