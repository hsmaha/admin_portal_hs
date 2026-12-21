<?php

namespace App\Http\Controllers;
use App\QuizQues;
use App\Branch;
use App\Category;
use App\Country;
use App\Course; 
use App\Enquiry;
use App\Mail\TestEmail;
use App\Notifications\EnquiryCounselorAssigned;
use App\Province;
use App\QRCode;
use App\StaticContent;
use App\Payment;
use App\StudyLevel;
use App\University;
use App\Incentive;
use App\Incentive_Approve;
use App\VisaIncentive;
use App\User;
use App\WinkPost;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Mail;
use App\Mail\StdCon;
use Illuminate\Support\Facades\App;
use App\Mail\LeaveApprove;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Mail\InterviewConfirmationRecord;
use App\InterviewHistory;

class PagesController extends Controller
{
    public function index()
    {
        $provinces = Province::all();

        $posts = WinkPost::live()
            ->orderBy('created_at', 'DESC')
            ->paginate(4);
        $site_content = $this->staticContent('home');
        $ranked_universities = json_decode($site_content['ranked_universities'], true);
        $top_educations = json_decode($site_content['top_education'], true);
        $main_boxes = json_decode($site_content['main-boxes'], true);

        return view('index', compact('provinces', 'posts', 'site_content', 'ranked_universities', 'top_educations','main_boxes'));
    }

    public function staticContent($section)
    {
        $data = [];
        $site_content = StaticContent::where('section', $section)->get()->toArray();
        foreach ($site_content as $key => $value) {
            $data[$value['key']] = $value['value'];
        }

        return $data;
    }

    public function sendTestEmail()
    {
        Mail::to('mshoaibdev@gmail.com')->send(new TestEmail());
    }

    public function searchCourseAutocomplete(Request $request)
    {
        $categories = Category::where('title', 'LIKE', '%'.$request->term.'%')->get();
        // $courses = Course::with('university')->where('title', 'LIKE', '%' . $request->term . '%')->get();
        $universities = University::where('title', 'LIKE', '%'.$request->term.'%')->get();

        $categoriesArr = [];
        foreach ($categories as $key => $category) {
            $categoriesArr[$key]['name'] = $category['title'];
            $categoriesArr[$key]['url'] = '/courses/search?category='.$category['slug'];
        }

        $categoriesArr = array_map('unserialize', array_unique(array_map('serialize', $categoriesArr)));
        $categoriesArr = array_values($categoriesArr);

        $universitiesArr = [];
        foreach ($universities as $key => $university) {
            $universitiesArr[$key]['name'] = $university['title'];
            $universitiesArr[$key]['url'] = route('university.deatils', [$university->slug]);
        }

        return [
            'areasOfStudy' => $categoriesArr,
            'institutions' => $universitiesArr,
        ];
    }

    public function coursesSearch(Request $request)
    {
        // dd($request->all());
        $coursesall = Course::with(['university', 'country', 'category']);

        if (!empty($request->q)) {
            $keyword = $request->q;
            $coursesall->where('title', 'LIKE', '%'.$keyword.'%');
        }
        if (!empty($request->study)) {
            $studySlugs = explode(',', $request->study);
            $studyLevelIds = StudyLevel::whereIn('slug', $studySlugs)->select('id')->get()->map(function ($item, $key) {
                return $item->id;
            })->toArray();
            $coursesall->whereIn('study_level_id', $studyLevelIds);
        }
        if (!empty($request->category)) {
            $filterCategory = Category::where('slug', $request->category)->first();
            $coursesall->where('category_id', $filterCategory->id);
        }
        if (!empty($request->destination)) {
            $filterCountry = Country::where('slug', $request->destination)->first();
            $coursesall->where('country_id', $filterCountry->id);
        }
        if (!empty($request->university)) {
            $filterUniversity = University::where('slug', $request->university)->first();
            $coursesall->where('university_id', $filterUniversity->id);
        }

        // $coursesall->whereDate('start_date', '>=', date('Y-m-d'));
        $coursesData = $coursesall->get();
        $courses = $coursesall->paginate(10);
        // dd($courses);
        $courseStudyLevelIds = [];
        $courseCountryIds = [];
        $universityIds = [];
        foreach ($coursesData as $key => $courseData) {
            $courseCountryIds[$key] = $courseData->country_id;
            $courseStudyLevelIds[$key] = $courseData->study_level_id;
            $universityIds[$key] = $courseData->university_id;
        }

        $study_levels = StudyLevel::whereIn('id', array_values(array_unique($courseStudyLevelIds)))->get();
        $countries = Country::whereIn('id', array_values(array_unique($courseCountryIds)))->get();
        $universities = University::whereIn('id', array_values(array_unique($universityIds)))->get();

        // $study_levels = StudyLevel::get();
        // $countries = Country::get();
        // $universities = University::get();

        $provinces = Province::all();

        return view('pages.courses', compact('courses', 'countries', 'study_levels', 'universities', 'provinces'));
    }

    public function courseDetails(Request $request)
    {
        if (!$request->slug) {
            abort(404);
        }

        $provinces = Province::all();
        $course = Course::with(['university', 'country', 'category'])->where('slug', $request->slug)->first();
        // views($course)->record();

        return view('pages.course_details', compact('course', 'provinces'));
    }

    public function universityDetails(Request $request)
    {
        if (!$request->slug) {
            abort(404);
        }
        $university = University::where('slug', $request->slug)->first();
        if (empty($university)) {
            abort(404);
        }
        // views($university)->record();
        $university->save();

        $provinces = Province::all();
        if (view()->exists('universities.'.$university->slug.'.index')) {
            return view('universities.'.$university->slug.'.index', compact('provinces'));
        }
        abort(404);
    }

    public function findCourses(Request $request)
    {
        $categories = Category::all();

        $provinces = Province::all();

        return view('pages.find-courses', compact('categories', 'provinces'));
    }

    public function whatWeDoIndex(Request $request)
    {
        $provinces = Province::all();

        return view('what-we-do.index', compact('provinces'));
    }

    public function whatWeDo(Request $request)
    {
        if (!$request->slug) {
            abort(404);
        }

        $provinces = Province::all();
        if (view()->exists('what-we-do.'.$request->slug.'.index')) {
            return view('what-we-do.'.$request->slug.'.index', compact('provinces'));
        }
        abort(404);
    }

    public function aboutIndex(Request $request)
    {
        $provinces = Province::all();

        return view('about.index', compact('provinces'));
    }

    public function about(Request $request)
    {
        if (!$request->slug) {
            abort(404);
        }

        $provinces = Province::all();
        if (view()->exists('about.'.$request->slug.'.index')) {
            return view('about.'.$request->slug.'.index', compact('provinces'));
        }
        abort(404);
    }

    public function ieltsIndex(Request $request)
    {
        $provinces = Province::all();

        return view('ielts.index', compact('provinces'));
    }

    public function ielts(Request $request)
    {
        if (!$request->slug) {
            abort(404);
        }

        $provinces = Province::all();
        if (view()->exists('ielts.'.$request->slug.'.index')) {
            return view('ielts.'.$request->slug.'.index', compact('provinces'));
        }
        abort(404);
    }

    public function studyInTheAustraliaIndex(Request $request)
    {
        $provinces = Province::all();

        return view('study-in-the-australia.index', compact('provinces'));
    }

    public function studyDestinations(Request $request)
    {
        // dd($request->page);

        if (!$request->page) {
            abort(404);
        }

        $provinces = Province::all();
        $path = 'study-destination';
        if (!empty($request->page)) {
            $path .= '.'.$request->page;
        }
        if (!empty($request->page2)) {
            $path .= '.'.$request->page2;
        }
        $path .= '.index';
        if (view()->exists($path)) {
            return view($path, compact('provinces'));
        }
        abort(404);
    }

    public function studyAbroad(Request $request)
    {
        if (!$request->slug) {
            abort(404);
        }

        if (view()->exists('study-abroad.'.$request->slug.'.index')) {
            return view('study-abroad.'.$request->slug.'.index');
        }
        abort(404);
    }

    public function termOfUse()
    {
        return view('pages.term-of-use');
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    public function displayQRCode($name)
    {
        return  response()->file(asset('codes/'.$name));
    }

    public function enquirySubmit(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => ['required', 'email', 'max:100', 'unique:enquiries'],
            'mobile_number' => ['required', 'unique:enquiries'],
            'study_destination.*' => 'required',
            'province_id' => 'required',
            'branch_id' => 'required_if:province_id,3',
            // 'last_qualification' => 'required_if:province_id,!3|max:100',
            'last_qualif' => [
                    'max:100',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->province_id != 3 && empty($value)) {
                            $fail("The $attribute field is required");
                        }
                    },
                ],
            'last_qualification' => 'required_if:province_id,3|max:100',
            // 'year_completion' => 'required|max:20',
            // 'is_done_ielts' => 'required|max:30',
            // 'study_sponsor' => 'required|max:50',
            'source_of_visit' => 'required|max:50',
            'user_id' => 'required_if:source_of_visit,Any Referral',
        ], [
            'source_of_visit.required' => 'How did hear about us? field is required.',
            // 'is_done_ielts.required' => 'Have you done IELTS? field is required.',
            // 'study_sponsor.required' => 'Who will sponsor your studies? field is required.',
            'province_id.required' => 'Select Nearest HS Location.',
            'last_qualification.required_if' => 'Last Qualification is required',
            'last_qualif.required_if' => 'Last Qualification is required',
            // 'location.required' => 'Where are you located? field is required.',
            'branch_id.required_if' => 'Branch selection is required for Karachi.',
            'study_destination.*.required' => 'Your preferred study destination field is required.',
            'email.unique' => 'Email is already registered.',
            'mobile_number.unique' => 'Thank You for filling out the form. It seems we have your contact number in our database already. If you feel this is a mistake or want to request a new appointment, please reach out on WhatsApp at 0300 0342925',
            'user_id.required_if' => 'Referral selection is required.',
        ]);

        $captchaResponce = $this->validateRecaptchaRequest($request);
        if ($captchaResponce->success != true) {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Errorrrr, Please refresh your page. and try again.']);
        }
        if ($captchaResponce->score >= 0.3) {
            if($request->province_id == 1){
                $last_qualification=$request->last_qualif;
                $branch_id=1;
            }else if($request->province_id == 2){
                $last_qualification=$request->last_qualif;
                $branch_id=2;
            }else if($request->province_id == 3){
                $last_qualification=$request->last_qualification;
                $branch_id=$request->branch_id;
            }
            $studies = '';
            foreach ($request->study_destination as $study) {
                $studies .= $study.',';
            }
            $enquiry = new Enquiry();
            $enquiry->event_id = $request->event_id;
            $enquiry->first_name = $request->first_name;
            $enquiry->last_name = $request->last_name;
            $enquiry->email = $request->email;
            $enquiry->mobile_number = $request->mobile_number;
            $enquiry->study_destination = rtrim($studies, ',');
            $enquiry->last_qualification = $last_qualification;
            // $enquiry->year_completion = $request->year_completion;
            // $enquiry->is_done_ielts = $request->is_done_ielts;
            // $enquiry->study_sponsor = $request->study_sponsor;
            $enquiry->source_of_visit = $request->source_of_visit;
            $enquiry->source_link = $request->source_link;
            $enquiry->user_id = $request->user_id;
            $enquiry->province_id = $request->province_id;
            $enquiry->branch_id = $branch_id;
            $enquiry->social_source = $request->social_source;
            $enquiry->save();

            if ($request->user_id != null) {
                $counselor = User::find($request->user_id);
                if (strpos($request->mobile_number, '0') !== false) {
                    $student_number = substr($request->mobile_number, 1);
                } else {
                    $student_number = $request->mobile_number;
                }
                $student_to = '92'.$student_number;
                $message = 'Hi, We have appointed a dedicated counselor '.$counselor->name.' '.$counselor->hs_mobile.' to assist you with your query.Regards,HS Consultants';
                sendMessage($student_to, $message);

                $counselr_number = substr($counselor->hs_mobile, 1);
                $counselor_to = '92'.$counselr_number;
                $message = 'You have been assigned a new lead on the portal. Student Name: '.$enquiry->first_name.' '.$enquiry->last_name.'  Student Number: '.$enquiry->mobile_number.' Contact the lead immediately';
                $status = sendMessage($counselor_to, $message);
                Notification::route('mail', config('app.ahmed_email'))
                     ->notify(new EnquiryCounselorAssigned($enquiry, $counselor));
            }

            if ($request->page == 'ukadmission') {
                $msg = "Thank you for Registering! Our team will get back to you shortly. If you've any urgent enquiry please drop your message on WhatsApp at 0330-2888880.";
            } else {
                $msg = 'Your enquiry successfully submitted, Our team will get back to your shortly.';
            }

            return response()->json(['status' => true, 'message' => $msg, 'is_redirect' => $request->is_redirect]);
        } else {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again.']);
        }
    }

    public function enquiryEvent(Request $request)
    {
        $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => ['nullable', 'email', 'max:100', Rule::unique('enquiries')->where(function ($query) use ($request) {
                return $query->where('event_id', $request->event_id);
            })],
            'mobile_number' => ['required',  Rule::unique('enquiries')->where(function ($query) use ($request) {
                return $query->where('event_id', $request->event_id);
            })],
            'study_destination.*' => 'required',
            'province_id' => 'required',
            'branch_id' => 'required_if:province_id,3',
            // 'last_qualification' => 'required_if:province_id,!3|max:100',
            'last_qualif' => [
                    'max:100',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->province_id != 3 && empty($value)) {
                            $fail("The $attribute field is required");
                        }
                    },
                ],
            'last_qualification' => 'required_if:province_id,3|max:100',
            'year_completion' => 'max:20',
            'is_done_ielts' => 'max:30',
            'study_sponsor' => 'max:50',
            'source_of_visit' => 'required|max:50',
            'user_id' => 'required_if:source_of_visit,Any Referral',
        ], [
            'source_of_visit.required' => 'How did hear about us? field is required.',
            'is_done_ielts.required' => 'Have you done IELTS? field is required.',
            'study_sponsor.required' => 'Who will sponsor your studies? field is required.',
            'province_id.required' => 'Select Nearest HS Location.',
            'last_qualification.required_if' => 'Last Qualification is required',
            'last_qualif.required_if' => 'Last Qualification is required',
            // 'location.required' => 'Where are you located? field is required.',
            'branch_id.required_if' => 'Branch selection is required for Karachi.',
            // 'location.required' => 'Where are you located? field is required.',
            'study_destination.*.required' => 'Your preferred study destination field is required.',
            'email.unique' => 'Email is already registered.',
            'mobile_number.unique' => 'Thank You for filling out the form. It seems we have your contact number in our database already. If you feel this is a mistake or want to request a new appointment, please reach out on WhatsApp at 0300 0342925',
            'user_id.required_if' => 'Referral selection is required.',
        ]);

        $captchaResponce = $this->validateRecaptchaRequest($request);
        if ($captchaResponce->success != true) {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again.']);
        }
        if ($captchaResponce->score >= 0.3) {
            if($request->province_id == 1){
                $last_qualification=$request->last_qualif;
                $branch_id=1;
            }else if($request->province_id == 2){
                $last_qualification=$request->last_qualif;
                $branch_id=2;
            }else if($request->province_id == 3){
                $last_qualification=$request->last_qualification;
                $branch_id=$request->branch_id;
            }
            $studies = '';
            if(!empty($request->study_destination)){
                foreach ($request->study_destination as $study) {
                    $studies .= $study.',';
                }
            }
            $enquiry = new Enquiry();
            $enquiry->event_id = $request->event_id;
            $enquiry->qrcode_id = $request->qrcode_id;
            $enquiry->type = $request->type;
            $enquiry->first_name = $request->first_name;
            $enquiry->last_name = $request->last_name;
            $enquiry->email = $request->email;
            $enquiry->mobile_number = $request->mobile_number;
            $enquiry->study_destination = rtrim($studies, ',');
            $enquiry->last_qualification = $request->last_qualification;
            $enquiry->year_completion = $request->year_completion;
            $enquiry->is_done_ielts = $request->is_done_ielts;
            $enquiry->study_sponsor = $request->study_sponsor;
            $enquiry->source_of_visit = $request->source_of_visit;
            $enquiry->user_id = $request->user_id;
            $enquiry->province_id = $request->province_id;
            $enquiry->branch_id = $branch_id;
            $enquiry->social_source = $request->social_source;
            $enquiry->source_link = $request->source_link;
            $enquiry->save();

            if ($request->user_id != null) {
                $counselor = User::find($request->user_id);
                if (strpos($request->mobile_number, '0') !== false) {
                    $student_number = substr($request->mobile_number, 1);
                } else {
                    $student_number = $request->mobile_number;
                }
                $student_to = '92'.$student_number;
                $message = 'Hi, We have appointed a dedicated counselor '.$counselor->name.' '.$counselor->hs_mobile.' to assist you with your query.Regards,HS Consultants';
                sendMessage($student_to, $message);

                $counselr_number = substr($counselor->hs_mobile, 1);
                $counselor_to = '92'.$counselr_number;
                $message = 'You have been assigned a new lead on the portal. Student Name: '.$enquiry->first_name.' '.$enquiry->last_name.'  Student Number: '.$enquiry->mobile_number.' Contact the lead immediately';
                $status = sendMessage($counselor_to, $message);
                Notification::route('mail', config('app.ahmed_email'))
                     ->notify(new EnquiryCounselorAssigned($enquiry, $counselor));
            }

            if ($request->page == 'ukadmission') {
                $msg = "Thank you for Registering! Our team will get back to you shortly. If you've any urgent enquiry please drop your message on WhatsApp at 0330-2888880.";
            } else {
                $msg = 'Thank you for Registering! Our team will get back to your shortly.';
            }

            return response()->json(['status' => true, 'message' => $msg, 'is_redirect' => $request->is_redirect]);
        } else {
            return response()->json(['status' => false, 'message' => 'ReCaptcha Error, Please refresh your page. and try again..']);
        }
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

    public function contact(Request $request)
    {
        return view('pages.contact');
    }

    public function sign(Request $request)
    {
        $provinces = Province::all();

        return view('pages.sign', compact('provinces'));
    }

    public function ukadmission(Request $request)
    {
        $provinces = Province::all();

        return view('pages.ukadmission', compact('provinces'));
    }

    public function signup(Request $request, $location)
    {
        $branch = Branch::where('title', $location)->firstOrFail();
        $counselors = User::role('Counselor')->where('city', 'like', '%'.$location.'%')->get();

        $qrcode = QRCode::where(['branch_id' => $branch->id, 'is_active' => 1])->firstOrFail();
        $provinces = Province::all();

        return view('pages.signup', compact('qrcode', 'location', 'counselors', 'provinces'));
    }

    public function signUpByCity(Request $request, $location)
    {
        $provinces = Province::all();
        // StaticContent::where('section', $section)->get();
        $home_content = $this->staticContent('home');
        $reviews = json_decode($home_content['reviews'], true);

        if (view()->exists('sign-up.'.$location)) {
            return view('sign-up.'.$location, compact('provinces', 'reviews'));
        }
        abort(404);
    }


    public function signUpByCityRegistration(Request $request)
    {
        $provinces = Province::all();
        $home_content = $this->staticContent('home');
        $reviews = json_decode($home_content['reviews'], true);

        if (view()->exists('sign-up.registration.'.$request->city)) {
            return view('sign-up.registration.'.$request->city, compact('provinces', 'reviews'));
        }
        abort(404);
    }

    public function ipInfo()
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->get('https://ipinfo.io/'.$this->getClientIP().'/?token=bad6206ba753ad', [
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                ],
            ]);

        if ($res->getStatusCode() === 200) {
            return \json_decode($res->getBody()->getContents(), true);
        }
    }

    public function getClientIP()
    {
        if (isset($_SERVER)) {
            if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
                return $_SERVER['HTTP_CF_CONNECTING_IP'];
            }
            if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                return $_SERVER['HTTP_X_FORWARDED_FOR'];
            }
            if (isset($_SERVER['HTTP_CLIENT_IP'])) {
                return $_SERVER['HTTP_CLIENT_IP'];
            }

            return $_SERVER['REMOTE_ADDR'];
        }

        if (getenv('HTTP_X_FORWARDED_FOR')) {
            return getenv('HTTP_X_FORWARDED_FOR');
        }

        if (getenv('HTTP_CLIENT_IP')) {
            return getenv('HTTP_CLIENT_IP');
        }

        return getenv('REMOTE_ADDR');
    }

    public function sendMessage($mobile, $message)
    {
        $ch = curl_init();

        $msg = urlencode($message);
        curl_setopt($ch, CURLOPT_URL, 'http://csms.dotklick.com/api_sms/api.php?key='.config('app.sms_key').'&receiver='.$mobile.'&sender=HSConsult&msgdata='.$msg);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_output = curl_exec($ch);
        $response = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $response;
    }

    public function getCounselors(Request $request)
    {
        return User::role(['Counselor','Branch Manager','Operations Manager'])
        ->where(['status' => 1])
        ->when($request->id, function ($query, $province) {
            return $query->whereRaw('JSON_CONTAINS(province_id, ?)', [$province]);
        })
        ->select('id', 'avatar', 'name', 'province_id')
        ->get();
    }

    public function uaeadmission(Request $request)
    {
        $provinces = Province::all();

        return view('pages.uaeadmission', compact('provinces'));
    }

    public function university_rankings(Request $request)
    {
        $provinces = Province::all();

        return view('pages.university_rankings', compact('provinces'));
    }

    public function how_to_choose_a_course(Request $request)
    {
        $provinces = Province::all();

        return view('pages.how_to_choose_a_course', compact('provinces'));
    }

    public function uowcollege(Request $request)
    {
        $provinces = Province::all();

        return view('pages.uowcollege', compact('provinces'));
    }

    public function diploma_of_business(Request $request)
    {
        $provinces = Province::all();

        return view('pages.diploma_of_business', compact('provinces'));
    }

    public function diploma_of_engineering(Request $request)
    {
        $provinces = Province::all();

        return view('pages.diploma_of_engineering', compact('provinces'));
    }

    public function diploma_of_information_technology(Request $request)
    {
        $provinces = Province::all();

        return view('pages.diploma_of_information_technology', compact('provinces'));
    }

    public function diploma_of_science(Request $request)
    {
        $provinces = Province::all();

        return view('pages.diploma_of_science', compact('provinces'));
    }

    public function refund_policy(Request $request)
    {
        $provinces = Province::all();

        return view('pages.refund_policy', compact('provinces'));
    }

    public function australia_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.australia_universities', compact('provinces'));
    }

    public function newlanding(Request $request)
    {
        $provinces = Province::all();

        return view('pages.newlanding', compact('provinces'));
    }

    public function uk_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.uk_universities', compact('provinces'));
    }

    public function usa_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.usa_universities', compact('provinces'));
    }

    public function destinations(Request $request)
    {
        $provinces = Province::all();

        return view('pages.destinations', compact('provinces'));
    }

    public function professional_training(Request $request)
    {
        $provinces = Province::all();

        return view('pages.professional_training', compact('provinces'));
    }

    public function personal_statement_assistance(Request $request)
    {
        $provinces = Province::all();

        return view('pages.personal_statement_assistance', compact('provinces'));
    }

    public function post_study_work(Request $request)
    {
        $provinces = Province::all();

        return view('pages.post_study_work', compact('provinces'));
    }

    public function scholarships(Request $request)
    {
        $provinces = Province::all();

        return view('pages.scholarships', compact('provinces'));
    }

    public function malaysia_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.malaysia_universities', compact('provinces'));
    }

    public function canada_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.canada_universities', compact('provinces'));
    }

    public function new_zealand_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.new_zealand_universities', compact('provinces'));
    }


  

    public function dubai_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.dubai_universities', compact('provinces'));
    }

     public function ireland_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.ireland_universities', compact('provinces'));
    }

     public function germany_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.germany_universities', compact('provinces'));
    }

     public function sweden_universities(Request $request)
    {
        $provinces = Province::all();

        return view('pages.sweden_universities', compact('provinces'));
    }


    public function about_uow(Request $request)
    {
        $provinces = Province::all();

        return view('pages.about_uow', compact('provinces'));
    }

    public function uow(Request $request)
    {
        $provinces = Province::all();

        return view('uow.index', compact('provinces'));
    }

    public function karachi(Request $request)
    {
        $provinces = Province::all();

        return view('karachi.index', compact('provinces'));
    }

    public function lahore(Request $request)
    {
        $provinces = Province::all();

        return view('lahore.index', compact('provinces'));
    }

    public function islamabad(Request $request)
    {
        $provinces = Province::all();

        return view('islamabad.index', compact('provinces'));
    }

    public function scu(Request $request)
    {
        $provinces = Province::all();

        return view('scu.index', compact('provinces'));
    }


    public function ucas(Request $request)
    {
        $provinces = Province::all();

        return view('ucas.index', compact('provinces'));
    }

    public function australia(Request $request)
    {
        $provinces = Province::all();

        return view('australia.index', compact('provinces'));
    }

        public function expolahore(Request $request)
    {
        $provinces = Province::all();

        return view('expolahore.index', compact('provinces'));
    }

        public function internship(Request $request)
    {
        $provinces = Province::all();

        return view('internship.index', compact('provinces'));
    }

    public function hyderabad(Request $request)
    {
        $provinces = Province::all();

        return view('hyderabad.index', compact('provinces'));
    }

    public function mentorship(Request $request)
    {
        $provinces = Province::all();

        return view('mentorship.index', compact('provinces'));
    }

    public function europeexpo(Request $request)
    {
        $provinces = Province::all();

        return view('europeexpo.index', compact('provinces'));
    }

        public function expokarachi(Request $request)
    {
        $provinces = Province::all();

        return view('expokarachi.index', compact('provinces'));
    }

    public function expo(Request $request)
    {
        $provinces = Province::all();

        return view('expo.index', compact('provinces'));
    }

        public function signuplahore(Request $request)
    {
        $provinces = Province::all();

        return view('signuplahore.index', compact('provinces'));
    }

        public function germany(Request $request)
    {
        $provinces = Province::all();

        return view('germany.index', compact('provinces'));
    }

        public function ireland(Request $request)
    {
        $provinces = Province::all();

        return view('ireland.index', compact('provinces'));
    }

        public function uk(Request $request)
    {
        $provinces = Province::all();

        return view('uk.index', compact('provinces'));
    } 

       public function expoislamabad(Request $request)
    {
        $provinces = Province::all();

        return view('expoislamabad.index', compact('provinces'));
    }
        
        public function isbfair(Request $request)
    {
        $provinces = Province::all();

        return view('isbfair.index', compact('provinces'));
    }

        public function auslahore(Request $request)
    {
        $provinces = Province::all();

        return view('auslahore.index', compact('provinces'));
    }
    

    public function usa(Request $request)
    {
        $provinces = Province::all();

        return view('usa.index', compact('provinces'));
    }


    public function covid19(Request $request)
    {
        $provinces = Province::all();

        return view('pages.covid19', compact('provinces'));
    }

    public function storeFinder(Request $request)
    {
        $stores = collect($this->stores());
        $lat = $request->latitude;
        $lng = $request->longitude;
        if ($lat !== null && $lng !== null) {
            // $cityName = $this->decodeLocation();
            // $query = $cityName;
            $locations = $this->calculateDistance($stores, $lat, $lng);

            $filtered = collect($locations)->sortBy('formattedDistance');
        } else {
            $query = request()->q;
            $filtered = collect($stores)->when($query, function ($collection) use ($query) {
                $filtered = $collection->filter(function ($item) use ($query) {
                    return false !== stristr($item['name'], $query);
                });

                return $filtered;
            });
        }

        return response()->json(['total' => $filtered->count(), 'data' => $filtered->values()]);
    }

    public function calculateDistance(Collection $collections, $fromlat, $fromlng)
    {
        $data = [];
        foreach ($collections as $key => $item) {
            $distance = $this->distance($fromlat, $fromlng, $item['latitude'], $item['longitude'], 'K');
            $data[$key] = $item;
            $data[$key]['formattedDistance'] = round($distance, 2);
        }

        return $data;
    }

    public function distance($lat1, $lon1, $lat2, $lon2, $unit)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        $unit = strtoupper($unit);

        if ($unit == 'K') {
            return $miles * 1.609344;
        } elseif ($unit == 'N') {
            return $miles * 0.8684;
        } else {
            return $miles;
        }
    }

    public function stores()
    {
        $stores = [[
            'displayName' => 'Head Office Karachi',
            'name' => 'Head Office Karachi',
            'url' => '',
            'phone1' => '+92-21-35317836',
            'phone2' => '+92-21-35317837',
            'mobile1' => '+92300-0342998',
            'mobile2' => '+92330-2888880',
            'formattedDistance' => '',
            'line1' => 'Plot # 92-C, Mezzanine Floor, Phase-II, extension main Khayaban-e-Ittehad, DHA, Karachi - 75500',
            'line2' => '',
            'town' => 'Karachi',
            'postalCode' => '',
            'email' => 'karachi@hsconsultants.net',
            'representative' => '',
            'latitude' => '24.8326436',
            'longitude' => '67.0714202',
            'officeId' => '',
            'homePageUrl' => '',
            'openings' => [
                'Sun' => 'Closed',
                'Mon' => '10:30 AM - 7:00 PM',
                'Tue' => '10:30 AM - 7:00 PM',
                'Wed' => '10:30 AM - 7:00 PM',
                'Thu' => '10:30 AM - 7:00 PM',
                'Fri' => '10:30 AM - 7:00 PM',
                'Sat' => '11:00 AM - 4:30 PM',
            ],
            'image' => '',
        ],

        [
                'displayName' => 'Gulshan-e-Iqbal Branch Office Karachi',
                'name' => 'Gulshan-e-Iqbal Branch Office Karachi',
                'url' => '',
                'phone1' => '+92-330-2888880',
                'phone2' => '+92-300-0342911',
                'mobile' => '',
                'mobile2' => '',
                'formattedDistance' => '',
                'line1' => 'L-17/4, 2nd Floor, Main Rashid Minhas Road, Block 5, Gulshan-e-Iqbal Karachi - 75300',
                'line2' => '',
                'town' => 'Karachi',
                'postalCode' => '',
                'email' => 'karachi@hsconsultants.net',
                'representative' => '',
                'latitude' => '24.9203434',
                'longitude' => '67.0944406',
                'officeId' => '',
                'homePageUrl' => '',
                'openings' => [
                    'Sun' => 'Closed',
                    'Mon' => '10:30 AM - 7:00 PM',
                    'Tue' => '10:30 AM - 7:00 PM',
                    'Wed' => '10:30 AM - 7:00 PM',
                    'Thu' => '10:30 AM - 7:00 PM',
                    'Fri' => '10:30 AM - 7:00 PM',
                    'Sat' => '11:00 AM - 4:30 PM',
                ],
                'image' => '',
            ],
            [
                'displayName' => 'Branch Office Islamabad',
                'name' => 'Branch Office Islamabad',
                'url' => '',
                'phone1' => '+92-330-2888880',
                'phone2' => '+92 300 8229992, +92 301 1167469, +92 300 0342970',
                'mobile' => '',
                'mobile2' => '',
                'formattedDistance' => '',
                'line1' => 'Office, 7,8,9, 6th Floor, Amazon Mall, DHA Phase II, G.T Road, Islamabad - 44000',
                'line2' => '',
                'town' => 'Islamabad',
                'postalCode' => '',
                'email' => 'islamabad@hsconsultants.net',
                'representative' => '',
                'latitude' => '33.5353536',
                'longitude' => '73.0455678',
                'officeId' => '',
                'homePageUrl' => '',
                'openings' => [
                    'Sun' => 'Closed',
                    'Mon' => '10:30 AM - 7:00 PM',
                    'Tue' => '10:30 AM - 7:00 PM',
                    'Wed' => '10:30 AM - 7:00 PM',
                    'Thu' => '10:30 AM - 7:00 PM',
                    'Fri' => '10:30 AM - 7:00 PM',
                    'Sat' => '11:00 AM - 4:30 PM',
                ],
                'image' => '',
            ],
            [
                'displayName' => 'Branch Office Lahore',
                'name' => 'Branch Office Lahore',
                'url' => '',
                'phone1' => '+92-42-35771782',
                'phone2' => '+92-42-35771788',
                'mobile1' => '+92-330-2888880',
                'mobile2' => '+92-300-0909222',
                'formattedDistance' => '',
                'line1' => 'Office # 1 Lower Ground Floor, Adjacent to McDonald’s, Ali Tower, M.M Alam Road Gulberg, Lahore - 54660',
                'line2' => '',
                'town' => 'Lahore',
                'postalCode' => '',
                'email' => 'lahore@hsconsultants.net',
                'representative' => '',
                'latitude' => '31.5110749',
                'longitude' => '74.3488541',
                'officeId' => '',
                'homePageUrl' => '',
                'openings' => [
                    'Sun' => 'Closed',
                    'Mon' => '10:30 AM - 7:00 PM',
                    'Tue' => '10:30 AM - 7:00 PM',
                    'Wed' => '10:30 AM - 7:00 PM',
                    'Thu' => '10:30 AM - 7:00 PM',
                    'Fri' => '10:30 AM - 7:00 PM',
                    'Sat' => '11:00 AM - 4:30 PM',
                ],
                'image' => '',
            ],

           
        ];

        return $stores;
    }

    public function visa_grant_karachi(){
        $users = User::where('status', 1)->get();
        $counselor= [];
        $combo=[];
        $ids=[];
        $enquiry=[];
        $counselor_id=[];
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
            ->where('councelor_commission','false')
            // ->where('process_status','visa-center')
            ->where('user_id',$user->id)
            ->where('province_id','3')
            ->orderBy('id','DESC')
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });

             $ids[]=$user->id;
            if(count($enquiries) > 0){
              
                $enquiry[]=$enquiries;
                $combo[]=['id'=>$user->id,'name'=>$user->name];
                $counselor[]=$user->name;
                $counselor_id[]=$user->id;
            }
            $counter ++;
            // return $enquiry;
        }

        return view('pages.karachicommission',['counselor'=>$counselor,'counselor_id'=>$counselor_id,'ids'=>$ids,'combo'=>$combo,'enquiry'=> $enquiry]);
    }

    public function visa_grant_lahore(){
        $users = User::where('status', 1)->get();
        $counselor= [];
        $combo=[];
        $ids=[];
        $enquiry=[];
        $counselor_id=[];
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
            ->where('councelor_commission','false')
            // ->where('process_status','visa-center')
            ->where('user_id',$user->id)
            ->where('province_id','2')
            ->orderBy('id','DESC')
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });

             $ids[]=$user->id;
            if(count($enquiries) > 0){
              
                $enquiry[]=$enquiries;
                $combo[]=['id'=>$user->id,'name'=>$user->name];
                $counselor[]=$user->name;
                $counselor_id[]=$user->id;
            }
            $counter ++;
            // return $enquiry;
        }

        return view('pages.lahorecommission',['counselor'=>$counselor,'counselor_id'=>$counselor_id,'ids'=>$ids,'combo'=>$combo,'enquiry'=> $enquiry]);
    
    }

    public function visa_grant_isl(){
        $users = User::where('status', 1)->get();
        $counselor= [];
        $combo=[];
        $ids=[];
        $enquiry=[];
        $counselor_id=[];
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
            ->where('province_id','1')
            ->orderBy('id','DESC')
            ->get()->each(function ($item) {
                $item->append(['dues_status','payment_clear_status']);
            });

             $ids[]=$user->id;
            if(count($enquiries) > 0){
              
                $enquiry[]=$enquiries;
                $combo[]=['id'=>$user->id,'name'=>$user->name];
                $counselor[]=$user->name;
                $counselor_id[]=$user->id;
            }
            $counter ++;
            // return $enquiry;
        }

        return view('pages.islamabadcommission',['counselor'=>$counselor,'counselor_id'=>$counselor_id,'ids'=>$ids,'combo'=>$combo,'enquiry'=> $enquiry]);
    
    }
public function monthly_inc_link()
{
    $users = User::where('status', 1)
        ->where('id', '!=', 26)
        ->get();

    $inc = [];
    $visainc = [];
    $combo = [];
    $combo1 = [];
    $visaCenterEnq = [];
    $visaCenterGrantEnq = [];
    $publicIncs = [];
    $Publiccombo = [];
    $oldInc = [];
    $registrationSummary = [];

    $ids = [];

    $now = \Carbon\Carbon::now();

    /*
    |--------------------------------------------------------------------------
    | EVALUATION PERIOD = LAST TWO COMPLETED MONTHS
    |--------------------------------------------------------------------------
    | Example (today = Oct 30, 2026):
    | First month  = Aug 1, 2026 -> Aug 31, 2026
    | Second month = Sep 1, 2026 -> Sep 30, 2026
    | Evaluation   = Aug 1, 2026 -> Sep 30, 2026
    */
    $firstMonthStart = $now->copy()->subMonthsNoOverflow(2)->startOfMonth();
    $firstMonthEnd   = $firstMonthStart->copy()->endOfMonth();

    $secondMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
    $secondMonthEnd   = $secondMonthStart->copy()->endOfMonth();

    // Whole evaluation window (used by all queries below)
    $twoMonthStart = $firstMonthStart->copy();
    $twoMonthEnd   = $secondMonthEnd->copy();

    $firstMonthLabel  = $firstMonthStart->translatedFormat('F');
    $secondMonthLabel = $secondMonthStart->translatedFormat('F');

    $lastmonth =
        $firstMonthStart->translatedFormat('F')
        . ' - ' .
        $secondMonthStart->translatedFormat('F Y');


    /*
    |--------------------------------------------------------------------------
    | FOUR MONTH PERIOD (unchanged)
    |--------------------------------------------------------------------------
    */
    $fourMonthStart = $now->copy()
        ->subMonths(6)
        ->startOfMonth();

    $fourMonthEnd = $now->copy()
        ->subMonths(3)
        ->endOfMonth();

    $oldIncMonthLabel =
        $fourMonthStart->translatedFormat('F')
        . ' - ' .
        $fourMonthEnd->translatedFormat('F Y');


    /*
    |--------------------------------------------------------------------------
    | REGISTRATION / STUDENT INCENTIVE
    |--------------------------------------------------------------------------
    */
    foreach ($users as $user) {

        $incentives = Incentive::with([
            'user:id,name,sur_name',

            'enquiry' => function ($query) use ($twoMonthStart, $twoMonthEnd) {

                $query->select(
                    'id',
                    'first_name',
                    'last_name',
                    'is_agent_enquiry',
                    'agent_details',
                    'user_id',
                    'total_fees',
                    'status',
                    'created_at'
                );

                // Payments received during the evaluation window.
                // If your payment date column is NOT created_at, change it here.
                $query->withSum([
                    'payments as period_payment_total' => function ($paymentQuery) use ($twoMonthStart, $twoMonthEnd) {
                        $paymentQuery->whereBetween(
                            'payments.created_at',
                            [$twoMonthStart, $twoMonthEnd]
                        );
                    }
                ], 'amount');
            },

            'enquiry.user:id,name',
            'payment.country:id,name',
            'payment',
            'payment.bank',
        ])
        ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
        ->where('user_id', $user->id)
        ->where('type', 'Student Incentive')
        ->where('purpose', '!=', 'Public University Incentive')
        ->latest()
        ->get();


        $oldIncentives = Incentive::with([
            'user:id,name,sur_name',
            'enquiry:id,first_name,last_name,is_agent_enquiry,agent_details,user_id,total_fees,status,created_at',
            'payment.country:id,name',
        ])
        ->whereBetween('created_at', [$fourMonthStart, $fourMonthEnd])
        ->where('user_id', $user->id)
        ->where('type', 'Student Incentive')
        ->where('purpose', '!=', 'Public University Incentive')
        ->latest()
        ->get();


        $hasEverIncentive = Incentive::where('user_id', $user->id)
            ->where('type', 'Student Incentive')
            ->where('purpose', '!=', 'Public University Incentive')
            ->exists();

        if ($hasEverIncentive) {

            $combo[] = [
                'id' => $user->id,
                'name' => $user->name
            ];

            $inc[] = $incentives;

            $visaCenterEnquiries = $this->VisaCenterStatusEnq('all', $user->id);
            $visaCenterGrantEnquiries = $this->VisaCenterStatusEnq('Visa Grant', $user->id);

            $visaCenterEnq[] = $visaCenterEnquiries;
            $visaCenterGrantEnq[] = $visaCenterGrantEnquiries;
        }

        if (count($oldIncentives) > 0) {
            $oldInc[] = $oldIncentives;
        }


        /*
        |--------------------------------------------------------------------------
        | POLICY CALCULATION (last two months)
        |--------------------------------------------------------------------------
        */

        // Every registration in the two-month window counts toward the final multiplication.
        $totalRegistrations = $incentives->count();

        // First month registrations
        $firstMonthRegistrations = $incentives->filter(function ($incentive) use ($firstMonthStart, $firstMonthEnd) {
            return \Carbon\Carbon::parse($incentive->created_at)
                ->between($firstMonthStart, $firstMonthEnd);
        })->count();

        // Second month registrations
        $secondMonthRegistrations = $incentives->filter(function ($incentive) use ($secondMonthStart, $secondMonthEnd) {
            return \Carbon\Carbon::parse($incentive->created_at)
                ->between($secondMonthStart, $secondMonthEnd);
        })->count();

        // Counselor-level: students reaching Rs.35,000
        $students35k = $incentives->filter(function ($incentive) {
            return (float) ($incentive->enquiry->period_payment_total ?? 0) >= 35000;
        })->count();

        // Students reaching Rs.50,000 (needed for the Rs.12,500 rate)
        $students50k = $incentives->filter(function ($incentive) {
            return (float) ($incentive->enquiry->period_payment_total ?? 0) >= 50000;
        })->count();

        $incentiveRate = 0;
        $incentiveStatus = 'Not Eligible';

        if ($totalRegistrations >= 5) {

            // 5-7 registrations => Rs.10,000
            $incentiveRate = 10000;
            $incentiveStatus = 'Eligible';

            // 8+ registrations and 5+ students at Rs.50,000 => Rs.12,500
            if ($totalRegistrations >= 8 && $students50k >= 5) {
                $incentiveRate = 12500;
            }
        }

        // Rate applies to ALL registrations once qualified.
        $finalIncentive = $totalRegistrations * $incentiveRate;

        $warning = $totalRegistrations < 5;

        $registrationSummary[] = [

            'user_id' => $user->id,
            'user_name' => $user->name,
            'sur_name' => $user->sur_name,

            'first_month_registrations' => $firstMonthRegistrations,
            'second_month_registrations' => $secondMonthRegistrations,

            'total_registrations' => $totalRegistrations,

            'students_35k_count' => $students35k,
            'students_50k_count' => $students50k,

            'incentive_rate' => $incentiveRate,
            'final_incentive' => $finalIncentive,

            'status' => $incentiveStatus,
            'warning' => $warning,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | VISA INCENTIVES
    |--------------------------------------------------------------------------
    */
    $grandTotalVisaIncentive = 0;

    foreach ($users as $user) {

        $visaincentives = VisaIncentive::with([
            'user:id,name,sur_name',
            'enquiry.user:id,name',
            'payment.country',
            'enquiry' => function ($query) {

                $query->select(
                    'id',
                    'first_name',
                    'last_name',
                    'is_agent_enquiry',
                    'agent_details',
                    'user_id',
                    'total_fees'
                );

                $query->withSum('payments', 'amount');
            },
        ])
        ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
        ->where('user_id', $user->id)
        ->latest()
        ->get();

        $ids[] = $user->id;

        $hasEverVisaIncentive = VisaIncentive::where('user_id', $user->id)->exists();

        if ($hasEverVisaIncentive) {

            $combo1[] = [
                'id' => $user->id,
                'name' => $user->name
            ];

            $grandTotalVisaIncentive += $visaincentives->sum('amount');

            $visainc[] = $visaincentives;
        }


        /*
        |--------------------------------------------------------------------------
        | PUBLIC UNIVERSITY INCENTIVE
        |--------------------------------------------------------------------------
        */
        $publicInc = Incentive::with([
            'user:id,name,sur_name',
            'enquiry' => function ($query) {

                $query->select(
                    'id',
                    'first_name',
                    'last_name',
                    'is_agent_enquiry',
                    'agent_details',
                    'user_id',
                    'total_fees',
                    'status',
                    'created_at'
                );

                $query->withSum('payments', 'amount');
            },
            'enquiry.user:id,name',
            'payment.country:id,name',
            'payment',
            'payment.bank',
        ])
        ->whereBetween('created_at', [$twoMonthStart, $twoMonthEnd])
        ->where([
            'user_id' => $user->id,
            'purpose' => 'Public University Incentive'
        ])
        ->latest()
        ->get();

        if (count($publicInc) > 0) {

            $Publiccombo[] = [
                'id' => $user->id,
                'name' => $user->name
            ];

            $publicIncs[] = $publicInc;
        }
    }


    return view(
        'pages.monthly_incentive_link',
        [
            'ids' => $ids,

            'combo' => $combo,
            'inc' => $inc,
            'oldInc' => $oldInc,

            'oldIncMonthLabel' => $oldIncMonthLabel,

            'visaCenterEnq' => $visaCenterEnq,
            'visaCenterGrantEnquiries' => $visaCenterGrantEnq,

            'lastmonth' => $lastmonth,
            'firstMonthLabel' => $firstMonthLabel,
            'secondMonthLabel' => $secondMonthLabel,

            'visainc' => $visainc,
            'grandTotalVisaIncentive' => $grandTotalVisaIncentive,

            'combo1' => $combo1,

            'Publiccombo' => $Publiccombo,
            'publicIncs' => $publicIncs,

            'registrationSummary' => $registrationSummary,
        ]
    );
}
   
     
//    public function monthly_inc_link()
// {
//     $users = User::where('status', 1)
//         ->where('id', '!=', 26)
//         ->get();

//     $inc = [];
//     $visainc = [];
//     $combo = [];
//     $combo1 = [];
//     $visaCenterEnq = [];
//     $visaCenterGrantEnq = [];
//     $publicIncs = [];
//     $Publiccombo = [];
//     $oldInc = [];
//     $registrationSummary = [];

//     $ids = [];

//     $now = \Carbon\Carbon::now();

//     /*
//     |--------------------------------------------------------------------------
//     | TWO MONTH EVALUATION PERIOD
//     |--------------------------------------------------------------------------
//     | Example:
//     | Current month = September
//     | Evaluation period = July + August
//     */
//     $twoMonthStart = $now->copy()
//         ->subMonths(2)
//         ->startOfMonth();

//     $twoMonthEnd = $now->copy()
//         ->subMonth()
//         ->endOfMonth();

//     $lastmonth =
//         $twoMonthStart->translatedFormat('F')
//         . ' - ' .
//         $twoMonthEnd->translatedFormat('F Y');


//     /*
//     |--------------------------------------------------------------------------
//     | FOUR MONTH PERIOD
//     |--------------------------------------------------------------------------
//     */
//     $fourMonthStart = $now->copy()
//         ->subMonths(6)
//         ->startOfMonth();

//     $fourMonthEnd = $now->copy()
//         ->subMonths(3)
//         ->endOfMonth();

//     $oldIncMonthLabel =
//         $fourMonthStart->translatedFormat('F')
//         . ' - ' .
//         $fourMonthEnd->translatedFormat('F Y');


//     /*
//     |--------------------------------------------------------------------------
//     | REGISTRATION / STUDENT INCENTIVE
//     |--------------------------------------------------------------------------
//     */
//     foreach ($users as $user) {

//         /*
//         |--------------------------------------------------------------------------
//         | Current two-month incentives
//         |--------------------------------------------------------------------------
//         */
//         $incentives = Incentive::with([
//             'user:id,name,sur_name',

//             'enquiry' => function ($query) use ($twoMonthStart, $twoMonthEnd) {

//                 $query->select(
//                     'id',
//                     'first_name',
//                     'last_name',
//                     'is_agent_enquiry',
//                     'agent_details',
//                     'user_id',
//                     'total_fees',
//                     'status',
//                     'created_at'
//                 );

//                 /*
//                 | We calculate payments during the evaluation period.
//                 | If your payment date column is NOT created_at,
//                 | replace payments.created_at accordingly.
//                 */
//                 $query->withSum([
//                     'payments as period_payment_total' => function ($paymentQuery) use ($twoMonthStart, $twoMonthEnd) {
//                         $paymentQuery->whereBetween(
//                             'payments.created_at',
//                             [$twoMonthStart, $twoMonthEnd]
//                         );
//                     }
//                 ], 'amount');
//             },

//             'enquiry.user:id,name',
//             'payment.country:id,name',
//             'payment',
//             'payment.bank',
//         ])
//         ->whereBetween('created_at', [
//             $twoMonthStart,
//             $twoMonthEnd
//         ])
//         ->where('user_id', $user->id)
//         ->where('type', 'Student Incentive')
//         ->where('purpose', '!=', 'Public University Incentive')
//         ->latest()
//         ->get();


//         /*
//         |--------------------------------------------------------------------------
//         | Existing four-month data
//         |--------------------------------------------------------------------------
//         */
//         $oldIncentives = Incentive::with([
//             'user:id,name,sur_name',
//             'enquiry:id,first_name,last_name,is_agent_enquiry,agent_details,user_id,total_fees,status,created_at',
//             'payment.country:id,name',
//         ])
//         ->whereBetween('created_at', [
//             $fourMonthStart,
//             $fourMonthEnd
//         ])
//         ->where('user_id', $user->id)
//         ->where('type', 'Student Incentive')
//         ->where('purpose', '!=', 'Public University Incentive')
//         ->latest()
//         ->get();


//         /*
//         |--------------------------------------------------------------------------
//         | Existing incentive display logic
//         |--------------------------------------------------------------------------
//         */
//         $hasEverIncentive = Incentive::where('user_id', $user->id)
//             ->where('type', 'Student Incentive')
//             ->where('purpose', '!=', 'Public University Incentive')
//             ->exists();

//         if ($hasEverIncentive) {

//             $combo[] = [
//                 'id' => $user->id,
//                 'name' => $user->name
//             ];

//             $inc[] = $incentives;

//             $visaCenterEnquiries =
//                 $this->VisaCenterStatusEnq('all', $user->id);

//             $visaCenterGrantEnquiries =
//                 $this->VisaCenterStatusEnq('Visa Grant', $user->id);

//             $visaCenterEnq[] = $visaCenterEnquiries;
//             $visaCenterGrantEnq[] = $visaCenterGrantEnquiries;
//         }


//         if (count($oldIncentives) > 0) {
//             $oldInc[] = $oldIncentives;
//         }


//         /*
//         |--------------------------------------------------------------------------
//         | NEW POLICY CALCULATION
//         |--------------------------------------------------------------------------
//         */

//         // Number of registrations in the two-month period.
//         //
//         // IMPORTANT:
//         // Every registration counts toward the final multiplication.
//         $totalRegistrations = $incentives->count();


//         /*
//         |--------------------------------------------------------------------------
//         | July / August registration count
//         |--------------------------------------------------------------------------
//         */
//         $julyRegistrations = $incentives->filter(function ($incentive) {

//             return \Carbon\Carbon::parse($incentive->created_at)->month == 7;

//         })->count();


//         $augustRegistrations = $incentives->filter(function ($incentive) {

//             return \Carbon\Carbon::parse($incentive->created_at)->month == 8;

//         })->count();


//         /*
//         |--------------------------------------------------------------------------
//         | Count students reaching Rs.35,000
//         |--------------------------------------------------------------------------
//         |
//         | This is a COUNSELLOR LEVEL qualification.
//         |
//         | We are NOT removing students individually from the final
//         | incentive calculation.
//         */
//         $students35k = $incentives->filter(function ($incentive) {

//             $paymentTotal = (float) (
//                 $incentive->enquiry->period_payment_total ?? 0
//             );

//             return $paymentTotal >= 35000;

//         })->count();


//         /*
//         |--------------------------------------------------------------------------
//         | Count students reaching Rs.50,000
//         |--------------------------------------------------------------------------
//         |
//         | This determines whether the counselor gets Rs.12,500
//         | instead of Rs.10,000 when registrations >= 8.
//         */
//         $students50k = $incentives->filter(function ($incentive) {

//             $paymentTotal = (float) (
//                 $incentive->enquiry->period_payment_total ?? 0
//             );

//             return $paymentTotal >= 50000;

//         })->count();


//         /*
//         |--------------------------------------------------------------------------
//         | DETERMINE INCENTIVE RATE
//         |--------------------------------------------------------------------------
//         */

//         $incentiveRate = 0;
//         $incentiveStatus = 'Not Eligible';


//         /*
//         | Minimum two-month registration requirement
//         */
//         if ($totalRegistrations >= 5) {

//             /*
//             | 5-7 registrations
//             |
//             | Base rate = Rs.10,000
//             */
//             $incentiveRate = 10000;
//             $incentiveStatus = 'Eligible';


//             /*
//             | 8+ registrations
//             |
//             | Need at least 5 students reaching Rs.50,000
//             | for Rs.12,500 rate.
//             */
//             if (
//                 $totalRegistrations >= 8 &&
//                 $students50k >= 5
//             ) {
//                 $incentiveRate = 12500;
//             }
//         }


//         /*
//         |--------------------------------------------------------------------------
//         | FINAL INCENTIVE
//         |--------------------------------------------------------------------------
//         |
//         | IMPORTANT:
//         | Once the counselor qualifies for the rate,
//         | the rate applies to ALL registrations.
//         */
//         $finalIncentive =
//             $totalRegistrations * $incentiveRate;


//         /*
//         |--------------------------------------------------------------------------
//         | WARNING
//         |--------------------------------------------------------------------------
//         */
//         $warning = $totalRegistrations < 5;


//         /*
//         |--------------------------------------------------------------------------
//         | SEND POLICY SUMMARY TO FRONTEND
//         |--------------------------------------------------------------------------
//         */
//         $registrationSummary[] = [

//             'user_id' => $user->id,

//             'user_name' => $user->name,
//             'sur_name' => $user->sur_name,

//             'july_registrations' => $julyRegistrations,
//             'august_registrations' => $augustRegistrations,

//             'total_registrations' => $totalRegistrations,

//             'students_35k_count' => $students35k,
//             'students_50k_count' => $students50k,

//             'incentive_rate' => $incentiveRate,

//             'final_incentive' => $finalIncentive,

//             'status' => $incentiveStatus,

//             'warning' => $warning,
//         ];
//     }


//     /*
//     |--------------------------------------------------------------------------
//     | VISA INCENTIVES
//     |--------------------------------------------------------------------------
//     */
//     $grandTotalVisaIncentive = 0;

//     foreach ($users as $user) {

//         $visaincentives = VisaIncentive::with([
//             'user:id,name,sur_name',
//             'enquiry.user:id,name',
//             'payment.country',
//             'enquiry' => function ($query) {

//                 $query->select(
//                     'id',
//                     'first_name',
//                     'last_name',
//                     'is_agent_enquiry',
//                     'agent_details',
//                     'user_id',
//                     'total_fees'
//                 );

//                 $query->withSum('payments', 'amount');
//             },
//         ])
//         ->whereBetween('created_at', [
//             $twoMonthStart,
//             $twoMonthEnd
//         ])
//         ->where('user_id', $user->id)
//         ->latest()
//         ->get();

//         $ids[] = $user->id;

//         $hasEverVisaIncentive =
//             VisaIncentive::where('user_id', $user->id)->exists();

//         if ($hasEverVisaIncentive) {

//             $combo1[] = [
//                 'id' => $user->id,
//                 'name' => $user->name
//             ];

//             $grandTotalVisaIncentive +=
//                 $visaincentives->sum('amount');

//             $visainc[] = $visaincentives;
//         }


//         /*
//         |--------------------------------------------------------------------------
//         | PUBLIC UNIVERSITY INCENTIVE
//         |--------------------------------------------------------------------------
//         */
//         $publicInc = Incentive::with([
//             'user:id,name,sur_name',
//             'enquiry' => function ($query) {

//                 $query->select(
//                     'id',
//                     'first_name',
//                     'last_name',
//                     'is_agent_enquiry',
//                     'agent_details',
//                     'user_id',
//                     'total_fees',
//                     'status',
//                     'created_at'
//                 );

//                 $query->withSum('payments', 'amount');
//             },
//             'enquiry.user:id,name',
//             'payment.country:id,name',
//             'payment',
//             'payment.bank',
//         ])
//         ->whereBetween('created_at', [
//             $twoMonthStart,
//             $twoMonthEnd
//         ])
//         ->where([
//             'user_id' => $user->id,
//             'purpose' => 'Public University Incentive'
//         ])
//         ->latest()
//         ->get();


//         if (count($publicInc) > 0) {

//             $Publiccombo[] = [
//                 'id' => $user->id,
//                 'name' => $user->name
//             ];

//             $publicIncs[] = $publicInc;
//         }
//     }


//     /*
//     |--------------------------------------------------------------------------
//     | RETURN VIEW
//     |--------------------------------------------------------------------------
//     */
//     return view(
//         'pages.monthly_incentive_link',
//         [
//             'ids' => $ids,

//             'combo' => $combo,
//             'inc' => $inc,
//             'oldInc' => $oldInc,

//             'oldIncMonthLabel' => $oldIncMonthLabel,

//             'visaCenterEnq' => $visaCenterEnq,
//             'visaCenterGrantEnquiries' => $visaCenterGrantEnq,

//             'lastmonth' => $lastmonth,

//             'visainc' => $visainc,
//             'grandTotalVisaIncentive' => $grandTotalVisaIncentive,

//             'combo1' => $combo1,

//             'Publiccombo' => $Publiccombo,
//             'publicIncs' => $publicIncs,

//             /*
//             |--------------------------------------------------------------------------
//             | NEW POLICY DATA
//             |--------------------------------------------------------------------------
//             */
//             'registrationSummary' => $registrationSummary,
//         ]
//     );
// }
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
 public function ApproveInc(){
    $date = \Carbon\Carbon::now();
    $d=$date->startOfMonth()->subMonth()->toDateTimeString(); // 2021-08-01 00:00:00
    $p=\Carbon\Carbon::parse($d)->translatedFormat('F');
    // $data=Incentive_Approve::where('uid','16')->get();
    return $p;
 }
   public function welcome(){
    return view('pages.welcome');
   }
   public function thank_you(){
    return view('pages.thank_you');
   }
    public function ConfirmAccount(Request $request){
        $token = $request->query('token');
        $date=\Carbon\Carbon::now()->format('jS F Y');
        if (!$token) {
            abort(400, 'Token is missing');
        }
        
        // Decode token
        $decoded = json_decode(base64_decode($token), true);
        
        if (!isset($decoded['email'], $decoded['name'])) {
            abort(400, 'Invalid token');
        }
        
        $id = $decoded['id'];
        $email = $decoded['email'];
        $name = $decoded['name'];
        $payment=Payment::where('enquiry_id',$id)->where('installment',"1st Installment")->first();
        if($payment->consent_confirm != 1){
            Payment::where('enquiry_id',$id)->update([
                "consent_confirm"=>1
            ]);
            $pdf = App::make('dompdf.wrapper');
            $view = view('pages.student_consent', compact(
                'email',
                'name',
                'date'
                ))->render();
                $pdf->loadHTML($view);
                $pdfData = $pdf->output();
                $pdfsData[0]['pdf'] = $pdfData;
                $pdfsData[0]['name'] = $name;
                Mail::to($email)->send(new StdCon($name,$pdfsData));
                Mail::to(['registrations@hsconsultants.net','karachi4@hsconsultants.net'])->send(new StdCon($name,$pdfsData));
                return view('pages.email_thanks', compact('name', 'email'));
            }else{
                 return view('pages.email_again_click', compact('name', 'email'));
            }
                // Generate PDF
                // $pdf = Pdf::loadView('pdf.confirmation', compact('name', 'email'));
        
                // Option 1: Stream PDF
                // return $pdf->stream("confirmation.pdf");
        
                // Option 2: Email PDF (optional)
                // Mail::to($email)->send(new ConfirmationMail($pdf->output()));
        
                // Option 3: Save PDF on server (optional)
                // Storage::put("pdfs/$email-confirmation.pdf", $pdf->output());
        
                // Show confirmation view
    }

     public function getQuestions(){
        $allQues=QuizQues::inRandomOrder()->limit(6)->get();
        return response()->json([
            'status'=>200,
            'data'=>$allQues

        ]);
    }
    public function leave_approve(Request $request){
    $token = $request->query('token');
    if (!$token) {
            abort(400, 'Token is missing');
        }
        
    $decoded = json_decode(base64_decode($token), true);
        
    if (!isset($decoded['email'], $decoded['name'])) {
            abort(400, 'Invalid token');
        }
        
        $id = $decoded['id'];
        $email = $decoded['email'];
        $name = $decoded['name'];
        $day = $decoded['day'];
        $date = $decoded['date'];
        // $bemail=$decoded['bemail'];
    try {
    Mail::to([$email,'hasnain@hsconsultants.net'])->send(new LeaveApprove($name,$day,$date));
    Log::info("Leave Approval Sent Successfully", [
        'applicant' => $email,
        // 'branch_manager' => $bemail,
        'dates' => $date
    ]);

    } catch (Exception $e) {
        
        Log::error("Leave System Mail Error", [
            'user' => $email,
            'error' => $e->getMessage()
        ]);
        return response()->json(['message' => 'System error: Could not send email'], 500);
    }
    return view('pages.leave_thankyou');

   }

    public function confirmAttendance(Request $request, $id)
    {
        $decoded = json_decode(base64_decode($id), true);
       
         if (!$decoded) {
            abort(400, 'Token is missing or invalid');
        }

        $interview_id = $decoded['interview_id'];
        $enquiry_id = $decoded['enquiry_id'];
        $counselor = $decoded['counselor'];
        $enquiry = Enquiry::find($enquiry_id);

       
        InterviewHistory::where('rec_id', $interview_id)->update([
            'confirmation' => 1,
            'confirmed_at' => now(),
            ]);
            Mail::to([$enquiry->email,$counselor['email']])->send(new InterviewConfirmationRecord($interview_id,$enquiry,$counselor));
         
            Mail::to("karachi4@hsconsultants.net")->send(new InterviewConfirmationRecord($interview_id,$enquiry,$counselor));
            
            return view('pages.success_interview_confirmation');
        // return view('interviews.success_page');

    }
   
}
