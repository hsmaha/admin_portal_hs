<?php

namespace App\Http\Controllers\Admin;

use App\Application;
use App\Enquiry;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Http\Resources\ApplicationsResources;
use App\Mail\ApplicationAssigned;
use App\University;
use App\User;
use App\Pathway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator; 

class ApplicationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 50); 
        $searchTerm = $request->input('search');

        $applications = Application::with([
            'enquiry:id,first_name,last_name,user_id,email,mobile_number',
            'university:id,title',
            'enquiry.user:id,name,email',
            'operation:id,name,email',
            'country',
            'province',
        ])
            ->applyFilters($request) 
            ->search($searchTerm)
            ->latest()
            ->paginate($perPage);
            
            return new ApplicationsResources($applications);
        }
        // $Vapplications=Application::with([
        //     'enquiry:id,first_name,last_name,user_id,email,mobile_number',
        // 'university:id,title',
        // 'enquiry.user:id,name,email',
        // 'operation:id,name,email',
        // 'country',
        // 'province',
        // ])
        // ->applyFilters($request) // Apply filters from request
        // ->latest()
        // ->get();
        // return response()->json(['data'=>$applications,'userapp'=>$Vapplications]);
        // $Vapplications="";
        // $applications = Application::with([
            //     'enquiry:id,first_name,last_name,user_id,email,mobile_number',
            //     'university:id,title',
            //     'enquiry.user:id,name,email',
            //     'operation:id,name,email',
            //     // 'user:id,name,email',
            //     'country',
            //     'province',
            // ])
            //     ->applyFilters($request)
            //     ->latest()
            //     ->get();
            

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
    public function store(StoreApplicationRequest $request)
    {

        $requestValidated = $request->validated();

        $application = $requestValidated['application'];
        $application['user_id'] = auth()->id();
        Application::create($application);

        $enquiryData = $requestValidated['enquiry'];
        $enquiry = Enquiry::findOrFail($application['enquiry_id']);
        $enquiry->update($enquiryData);

        $operation_manager = User::Query()
            ->where('id', $application['operation_manager_id'])
            ->firstOrFail();

        Mail::mailer('application')
            ->to($operation_manager->email)
            ->send(
                new ApplicationAssigned($enquiry, $operation_manager->name)
            );

        return response()->json(['status' => true, 'message' => 'Application successfully created.']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Application $application)
    {
        return $application;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Application $application)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateApplicationRequest $request, Application $application)
    {
        $requestValidated = $request->validated();

        $applicationData = $requestValidated['application'];
        $applicationData['user_id'] = auth()->id();
        $application->update($applicationData);

        $enquiryData = $requestValidated['enquiry'];
        $enquiry = Enquiry::findOrFail($applicationData['enquiry_id']);
        $enquiry->update($enquiryData);

        return response()->json(['status' => true, 'message' => 'Application successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Application $application)
    {
        $application->delete();

        return response()->json(['status' => true, 'message' => 'Application successfully deleted']);
    }

    public function applicationStatus(Request $request)
    {
        $request->validate([
            'status' => 'required',
            'id' => 'required',
        ]);
        $application = Application::findOrFail($request->id);
        $application->status = $request->status;
        $application->save();

        return response()->json(['status' => true, 'message' => 'Application status successfully updated.']);
    }

    public function applicationUniversities(Request $request)
    {
        return University::Query()
            ->when($request->country_id, function ($query, $countryId) {
                $query->where('country_id', $countryId);
            })
            ->select(['id', 'title'])
            ->latest()
            ->get();
    }

    public function applicationEnquiries(Request $request)
    {
        if($request->user_id == 34){
            return Enquiry::query()
            ->with('user:id,name,sur_name')
                ->whereIn('process_status', $request->process_status)
                ->select(['id', 'first_name', 'last_name','process_status','user_id'])
                ->when($request->user_id, function ($query, $userId) {
                    $query->where('user_id', $userId);
                })
                ->when($request->search, function ($query, $search) {
                    $query->search($search);
                })
                ->where('agent_id',$request->ag_id)
                ->latest()
                ->get();
        }else{
            return Enquiry::query()
            ->with('user:id,name,sur_name')
                ->whereIn('process_status', $request->process_status)
                ->select(['id', 'first_name', 'last_name','process_status','user_id'])
                ->when($request->user_id, function ($query, $userId) {
                    $query->where('user_id', $userId);
                })
                ->when($request->search, function ($query, $search) {
                    $query->search($search);
                })
                ->where('user_id',$request->user_id)
                ->latest()
                ->get();
        }
            
        

        // return Enquiry::Query()
        //     ->whereIn('process_status', $request->process_status)
        //     ->select(['id', 'first_name', 'last_name','process_status'])
        //     ->when($request->user_id, function ($query, $userId) {
        //         $query->where('user_id', $userId);
        //     })
        //     ->when($request->search, function ($query, $search) {
        //         $query->search($search);
        //     })
        //     ->latest()
        //     ->get();
    }

    public function applicationSendEmail(Request $request)
    {
        // dd($request->all());
        $requestData = json_decode($request->data, true);
        $validator = Validator::make($requestData, [
            'to' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);
        if (!$validator->passes()) {
            return response()->json(['message' => 'Validation Errors', 'errors' => $validator->errors()], 422);
        }

        Mail::mailer('application')->html($requestData['message'], function ($message) use ($requestData, $request) {
            if (isset($request->all()['files'])) {
                $files = $request->all()['files'];
                foreach ($files as $key => $file) {
                    $message->attach($file->getRealPath(), [
                        'as' => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType(),
                    ]);
                }
            }

            $message->to($requestData['to']);

            if (!empty($requestData['cc'])) {
                $ccEmailsFiltered = collect($requestData['cc'])->reject(function ($email) {
                    return empty($email);
                })->toArray();
                $message->cc($ccEmailsFiltered);
            }
            $message->subject($requestData['subject']);
            $message->from('contact@hsconsultants.net'); 
        });

        return response()->json(['status' => true, 'message' => 'Email successfully sent.']);
    }

    public function getPathway(){
        $pathways=Pathway::get();

        return response()->json([
            "status"=>200,
            "data"=>$pathways
        ]);
    }
}
