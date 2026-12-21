<?php

namespace App\Http\Controllers\Admin;

use App\QuizQues;
use App\QuizUser;
use App\QuizResponse;
use Illuminate\Http\Request;
use App\Mail\QuizAnnouncementMail;
use App\Mail\QuizChecklistMail;
use App\Mail\QuizRegisMail;
use App\Mail\receiptMail;
use App\MentorshipRegis;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
class HSController extends Controller
{
    public function getQuestions(){
        $allQues=QuizQues::inRandomOrder()->limit(6)->get();
        return response()->json([
            'status'=>200,
            'data'=>$allQues

        ]);
    }
    public function storeResponse(Request $request){
		if($request->token != ""){

			$decoded = base64_decode($request->token);
			[$userId, $email] = explode('|', $decoded);
			QuizResponse::create([
				'ques_1'=>$request->ques_1 ?? "None",
				'ans_1'=>$request->ans_1 ?? "None",
				'time_taken1'=>$request->time_1 ?? "None",
				'ques_2'=>$request->ques_2 ?? "None",
				'ans_2'=>$request->ans_2 ?? "None",
				'time_taken2'=>$request->time_2 ?? "None",
				'ques_3'=>$request->ques_3 ?? "None",
				'ans_3'=>$request->ans_3 ?? "None",
				'time_taken3'=>$request->time_3 ?? "None",
				'ques_4'=>$request->ques_4 ?? "None",
				'ans_4'=>$request->ans_4 ?? "None",
				'time_taken4'=>$request->time_4 ?? "None",
				'ques_5'=>$request->ques_5 ?? "None",
				'ans_5'=>$request->ans_5 ?? "None",
				'time_taken5'=>$request->time_5 ?? "None",
				'ques_6'=>$request->ques_6 ?? "None",
				'ans_6'=>$request->ans_6 ?? "None",
				'time_taken6'=>$request->time_6 ?? "None",
				'total_time'=>"$request->total_time",
				'token'=>$request->token,
				'user_id'=>$userId,
			]);
			return response()->json([
				'status'=>200,
			]);
			}else{
				return response()->json([
					'status'=>403,
					'message'=>"Token should be provided"
				]);
			}

    }

	public function storeUser(Request $request){
		$quser=QuizUser::where('email',$request->email)->first();

		if(!$quser){
			try {
					QuizUser::create([
						'full_name'=>$request->fullname,
						'phone'=>$request->phone,
						'email'=>$request->email,
						'nic'=>$request->nic,
						'city'=>$request->city,
						'last_qualification'=>$request->lasteducation,
						'institute'=>$request->institute,
						'instagram_handle'=>$request->instaacc,
				]);
			$uname=$request->fullname;
			Mail::to($request->email)->send(new QuizRegisMail($uname));

				return response()->json([
						'status'=>200,
						'message'=>"Record saved successfully"
					]);
			  } catch (\Exception $e) {
		return response()->json(['status' => 403, 'message' => $e->getMessage()]);
		}
		}else{
			return response()->json([
				  'status'=>403,
				  'message'=>"Email Already Exists"
			  ]);
		}
	}
	public function sendQuizAnnouncement(Request $request)
	{
	// 	$quizTitle = "Attention!! the quiz is Live Now - HS Consultants (Pvt) Ltd.";

    // // Fetch all active or all users (customize this if needed)
    // $quizUsers = QuizUser::all();

    // foreach ($quizUsers as $user) {
    //     // Create token
    //     $data = $user->u_id . '|' . $user->email;
    //     $token = base64_encode($data);

    //     // Create quiz link
    //     $quizLink = "https://hsconsultants.pk/quiz?token=" . $token;

    //     // Send email
    //     Mail::to($user->email)->send(new QuizAnnouncementMail($quizTitle, $quizLink));
    // }

    // return response()->json(['status' => 'Emails sent successfully to all users!']);

		if($request->email != ""){
			$quser=QuizUser::where('email',$request->email)->first();
			$userId = $quser->u_id;
			$email = $quser->email;

			// Combine them with a separator
			$data = $userId . '|' . $email; 

			// Encode in base64
			$token = base64_encode($data);
			$quizTitle = "Attention!! the quiz is Live Now - HS Consultants (Pvt) Ltd.";
			$quizLink = "https://hsconsultants.pk/quiz?token=".$token;
			
			// $users = User::where('status', 'active')->get();
			
			// foreach ($users as $user) {
			Mail::to($request->email)->send(new QuizAnnouncementMail($quizTitle, $quizLink));
			
			
			return response()->json(['status' => 'Emails sent successfully!']);
		}

	}

	public function sendQuizChecklist(Request $request){
		$decoded = base64_decode($request->token);
	
		[$userId, $email] = explode('|', $decoded);
		$quser=QuizUser::where('u_id',$userId)->first();
				
		Mail::to($email)->send(new QuizChecklistMail($quser));
	}

	public function VerifyToken(Request $request){
		if($request->token != ""){
			$decoded = base64_decode($request->token, true); 
			if ($decoded === false) {
						return response()->json([
							'status' => 400,
							'message' => 'Invalid token format',
						]);
					}
					$parts = explode('|', $decoded);

			if (count($parts) !== 2) {
						return response()->json([
							'status' => 200,
							'message' => 'Invalid token structure',
						]);
					}
			[$userId, $email] = $parts;
			$quser = QuizUser::where('u_id', $userId)->first();

				if ($quser) {
					$uresp=QuizResponse::where('user_id', $userId)->first();
					if ($uresp) {
						return response()->json([
							'status' => 200,
							'message' => "response found",
						]);
					}else{
						return response()->json([
							'status' => 200,
							'message' => "Response not found",
						]);
					}
				} else {
						return response()->json([
							'status' => 403,
							'message' => "Email not found!",
						]);
				}
			// $decoded = base64_decode($request->token);
			// [$userId, $email] = explode('|', $decoded);
			// $quser=QuizUser::where('u_id',$userId)->first();
			// if($quser){
			// 	return response()->json([
			// 		  'status'=>403,
			// 		  'message'=>"Email Already Exists"
			// 	  ]);
			// }else{
			// 	return response()->json([
			// 		  'status'=>403,
			// 		  'message'=>"Email not found!"
			// 	  ]);
			// }
		}else{
			return response()->json([
					  'status'=>403,
					  'message'=>"Invalid token!"
				  ]);
		}
	}

	public function getQuizUser(){
		$quizUsers=QuizUser::get();

		return response()->json([
			"status"=>200,
			"data"=>$quizUsers
		]);
	}

	public function getQues(){
	 $allResponses = QuizResponse::with('user:u_id,full_name')->get();
		
        if ($allResponses->isEmpty()) {
            return response()->json(['message' => 'No quiz responses found.'], 200);
        }

        // 2. Identify all unique question IDs across all responses (efficient method)
        $allQuestionIds = [];
        foreach ($allResponses as $response) {
            for ($i = 1; $i <= 6; $i++) {
                $questionId = $response->{'ques_' . $i};
                if ($questionId) {
                    $allQuestionIds[] = $questionId;
                }
            }
        }

        // 3. Fetch ALL necessary QuizQues records in a single database query
        $uniqueQuestionIds = array_unique($allQuestionIds);
        $questions = QuizQues::whereIn('id', $uniqueQuestionIds)
                                ->get()
                                ->keyBy('id'); // Keying by ID allows for O(1) lookup

        // 4. Transform the response collection, now including user data
        $transformedResponses = $allResponses->map(function ($response) use ($questions) {
            $currentScore = 0;
            $maxScore = 0;
            $detailedResults = [];

            // Determine user name safely using the eager-loaded 'user' relationship
            // Access the 'user' relationship defined in QuizResponse.php
            $userName = $response->user->full_name ?? 'User Not Found'; 

            // Iterate over the 6 potential questions in the response row
            for ($i = 1; $i <= 6; $i++) {
                $questionId = $response->{'ques_' . $i};
                $userAnswerIndex = (int)$response->{'ans_' . $i};

                if ($questionId && $questions->has($questionId)) {
                    $maxScore++;
                    $question = $questions->get($questionId);
                    $options = $question->options; // Assumed to be cast to array in QuizQues model

                 $userAnswerText = $options[$userAnswerIndex] ?? 'N/A (Invalid Index)';
					$correctAnswerText = $question->correct_answer; // stored as text in DB

					// Compare text directly (case-insensitive)
					$isCorrect = strcasecmp(trim($userAnswerText), trim($correctAnswerText)) === 0;
										if ($isCorrect) {
                        $currentScore++;
                    }

                    $detailedResults[] = [
                        'question_id' => $questionId,
                        'question_text' => $question->text,
                        'user_answer_chosen' => $userAnswerText,
                        'correct_answer' => $correctAnswerText,
                        'is_correct' => $isCorrect,
                        'time_taken_seconds' => $response->{'time_taken' . $i},
                    ];
                }
            }

            // Return the full, transformed response object, now including user_name
            return [
                'id' => $response->id,
                'user_id' => $response->user_id,
                'user_name' => $userName, // <-- User's full name is included here
                'token' => $response->token,
                'total_time_seconds' => $response->total_time,
                'total_score' => $currentScore,
                'max_score' => $maxScore,
                'date' => $response->created_at->format('Y-m-d H:i:s'),
                'results' => $detailedResults,
            ];
        });

        // 5. Return the final JSON response
        return response()->json([
            "status" => 200,
            "total_responses" => $transformedResponses->count(),
            "data" => $transformedResponses,
        ]);
	}

	public function MentorshipRegis(){
	$mentorUsers=MentorshipRegis::get();

			return response()->json([
				"status"=>200,
				"data"=>$mentorUsers
			]);

	}

	public function receiptEmail(Request $request){
		$date=$request->date;
		$name=$request->name;
		$details = [
        'event_name' => 'Mentorship ICE 2025',
        'name' => $name,
        'registration_id' => 'REG-' . strtoupper(uniqid()),
        'registered_on' => $date,
        'payment_status' => 'Paid',
        'event_date' => '22nd Dec 2025 - 27th Dec 2025',
        'support_email' => 'sara@hsconsultants.net',
        'organization_name' => 'HS Consultants (Pvt.) Ltd.',
    ];
		$pdf = App::make('dompdf.wrapper');
                $view = view('invoices.mentorshipice', compact(
					'name',
					'date',
					'details'
                ))->render();
                $pdf->loadHTML($view);
                $pdfData = $pdf->output();
                $pdfsData[0]['pdf'] = $pdfData;
                $pdfsData[0]['name'] = $name;
				Mail::to($request->email)->cc('sara@hsconsultants.net')->send(new receiptMail($date, $pdfsData,$name,$details));
	}

	public function contactUs(Request $request){
		return response()->json([
			"status"=>200,
		]);
		// if($request != ""){
		// 	MentorshipContact::create()

		// }

	}

	public function getInternships(Request $request)
	{
		$query = \App\Internship::orderBy('created_at', 'desc');

		if ($request->filled('status')) {
			$query->where('status', $request->status);
		}
		if ($request->filled('department')) {
			$query->where('department', $request->department);
		}

		return response()->json([
			'status' => true,
			'data'   => $query->get(),
		]);
	}

	public function updateInternshipStatus(Request $request, $id)
	{
		if (!is_numeric($id) || (int)$id <= 0) {
			return response()->json(['status' => false, 'message' => 'Invalid application ID.'], 400);
		}

		$validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
			'status' => 'required|in:pending,shortlisted,rejected',
		]);

		if ($validator->fails()) {
			return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
		}

		$internship = \App\Internship::find((int)$id);
		if (!$internship) {
			return response()->json(['status' => false, 'message' => 'Application not found.'], 404);
		}

		$internship->status = $request->status;
		$internship->save();

		return response()->json(['status' => true, 'message' => 'Status updated.']);
	}

	public function applyInternship(Request $request)
	{
		$validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
			'first_name'             => 'required|string|max:100',
			'last_name'              => 'required|string|max:100',
			'email'                  => 'required|email|max:100|unique:internships,email',
			'mobile_number'          => 'required|string|max:30|unique:internships,mobile_number',
			'city'                   => 'required',
			'university'             => 'required|string|max:255',
			'degree_program'         => 'required|string|max:255',
			'year_of_study'          => 'required|string',
			'department'             => 'required|string',
			'days_per_week'          => 'required|string',
			'why_hs'                 => 'required|string',
			'learning_goals'         => 'required|string',
			'cv_file'                => 'required|file|mimes:pdf,doc,docx|max:5120',
			'experience_description' => 'required_if:has_experience,yes|nullable|string',
			'portfolio_file'         => 'nullable|file|mimes:pdf,doc,docx,zip,png,jpg,jpeg|max:10240',
			'skills'                 => 'nullable|array',
			'skills.*'               => 'nullable|string',
		], [
			'email.unique'         => 'An application with this email address has already been submitted.',
			'mobile_number.unique' => 'An application with this phone number has already been submitted.',
		]);

		if ($validator->fails()) {
			return response()->json([
				'status'  => false,
				'message' => $validator->errors()->first(),
				'errors'  => $validator->errors(),
			], 422);
		}

		$cvDir = public_path('uploads/internships/cv');
		$pfDir = public_path('uploads/internships/portfolio');
		if (!file_exists($cvDir)) mkdir($cvDir, 0755, true);
		if (!file_exists($pfDir)) mkdir($pfDir, 0755, true);

		// Step 1: upload documents
		$cvPath        = null;
		$portfolioPath = null;

		try {
			if ($request->hasFile('cv_file')) {
				$cvFile = $request->file('cv_file');
				$cvName = time() . '_' . preg_replace('/\s+/', '_', $cvFile->getClientOriginalName());
				$cvFile->move($cvDir, $cvName);
				$cvPath = 'uploads/internships/cv/' . $cvName;
			}

			if ($request->hasFile('portfolio_file')) {
				$pfFile = $request->file('portfolio_file');
				$pfName = time() . '_' . preg_replace('/\s+/', '_', $pfFile->getClientOriginalName());
				$pfFile->move($pfDir, $pfName);
				$portfolioPath = 'uploads/internships/portfolio/' . $pfName;
			}
		} catch (\Exception $e) {
			return response()->json([
				'status'  => false,
				'message' => 'Document upload failed: ' . $e->getMessage(),
			], 500);
		}

		// Step 2: save to database — rollback files if it fails
		try {
			\App\Internship::create([
				'first_name'             => $request->first_name,
				'last_name'              => $request->last_name,
				'email'                  => $request->email,
				'mobile_number'          => $request->mobile_number,
				'city'                   => $request->city,
				'university'             => $request->university,
				'degree_program'         => $request->degree_program,
				'year_of_study'          => $request->year_of_study,
				'cgpa'                   => $request->cgpa ?: null,
				'graduation_date'        => $request->graduation_date ?: null,
				'department'             => $request->department,
				'days_per_week'          => $request->days_per_week,
				'has_experience'         => $request->has_experience,
				'experience_description' => $request->has_experience === 'yes' ? $request->experience_description : null,
				'skills'                 => $request->skills ?? [],
				'skills_other'           => $request->skills_other ?: null,
				'languages'              => $request->languages ?: null,
				'why_hs'                 => $request->why_hs,
				'learning_goals'         => $request->learning_goals,
				'initiative_example'     => $request->initiative_example ?: null,
				'cv_file'                => $cvPath,
				'portfolio_file'         => $portfolioPath,
				'source_of_visit'        => $request->source_of_visit ?: null,
				'status'                 => 'pending',
			]);
		} catch (\Exception $e) {
			// Delete uploaded files so no orphaned files remain
			if ($cvPath && file_exists(public_path($cvPath))) {
				@unlink(public_path($cvPath));
			}
			if ($portfolioPath && file_exists(public_path($portfolioPath))) {
				@unlink(public_path($portfolioPath));
			}
			return response()->json([
				'status'  => false,
				'message' => 'Application could not be saved: ' . $e->getMessage(),
			], 500);
		}

		return response()->json([
			'status'  => true,
			'message' => 'Application submitted successfully.',
		]);
	}

	// public function registerEmail(Request $request){
	// 	if($request->email != ""){
	// 		$quser=QuizUser::where('u_id',$userId)->first();
	// 		if($quser){
				
	// 		}
	// 		Mail::to($request->email)->send(new QuizAnnouncementMail($quizTitle, $quizLink));
			
	// 		return response()->json(['status' => 'Emails sent successfully!']);
	// 	}else{
	// 		return response()->json([
	// 				  'status'=>403,
	// 				  'message'=>"Token should be provided"
	// 			  ]);
	// 	}
	// }
}