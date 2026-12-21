<?php

namespace App\Http\Controllers\Admin;

use App\Target;
use App\Enquiry;
use App\TargetEnquiry;
use App\EnquiryActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\TargetResource;
use App\Http\Requests\TargetStoreRequest;

class TargetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return TargetResource::collection(Target::with('province')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(TargetStoreRequest $request)
    {
        $validatedData = $request->validated();
        Target::create($validatedData);
        return response()->json(['status' => true, 'message' => 'Target successfully created.']);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Target $target)
    {
        return new TargetResource($target);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(TargetStoreRequest $request, $targetId)
    {
        $target = Target::findOrFail($targetId);
        $validatedData = $request->validated();
        $target->update($validatedData);

        return response()->json(['status' => true, 'message' => 'Target successfully updated.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Target $target)
    {
    }

    public function newTarget(Request $request){

        $validatedData = $request->validate([
            'intake_year' => ['required'],
            'intake_month' => ['required'],
            'enquiry_id' => ['required'],
            'target_id' => ['required'],
        ]);

        TargetEnquiry::create(array_merge($validatedData, ['user_id' => auth()->id()]));

        $enquiry = Enquiry::findOrFail($request->enquiry_id);
        $enquiry->process_status = 'target';
        $enquiry->target_status = 'Application Processing';
        $enquiry->save();
        $this->saveActivity('Application Processing', $request->enquiry_id, 'target');

        return response()->json(['status' => true, 'message' => 'Target successfully created.']);
    }

    public function updateTarget(Request $request){

        $validatedData = $request->validate([
            'intake_year' => ['required'],
            'intake_month' => ['required'],
            'target_id' => ['required'],
        ]);
        $targetEnquiry = TargetEnquiry::find($request->id);
        $targetEnquiry->update(array_merge($validatedData, ['user_id' => auth()->id()]));

        return response()->json(['status' => true, 'message' => 'Target successfully update.']);
    }

    public function enquiryTargetSave(Request $request){


        $validatedData = $request->validate([
            'intake_year' => ['required'],
            'intake_month' => ['required'],
            'enquiry_id' => ['required'],
            'target_id' => ['required'],
        ]);
        TargetEnquiry::create($validatedData);

        return response()->json(['status' => true, 'message' => 'Enquiry Target successfully saved.']);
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

    
    public function fetchEditTarget(Request $request)
    {
        $targetEnquiry = TargetEnquiry::with('target')->find($request->id);

        return new TargetResource($targetEnquiry);
    }

    public function fetchTarget(Request $request)
    {
        $targets = Target::where([
            'province_id' => $request->province,
            'year' => $request->year,
        ])->orderBy('title', 'asc')->get();

        return TargetResource::collection($targets);
    }

    public function enquiryTargetDetails(Request $request)
    {
        $targetEnquiry = TargetEnquiry::with('target')->where('enquiry_id', $request->id)->first();
        if(!$targetEnquiry){
            return response('Not Found', 404);
        }
        return new TargetResource($targetEnquiry);
    }
}
